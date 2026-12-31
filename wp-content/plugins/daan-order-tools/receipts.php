<?php
/**
 * D-120 (owner, 2026-12-31): receipt records for the trust's accounts.
 *
 * Every donation whose payment is accepted (order Completed) gets ONE frozen record with its own number,
 * "2026-27/1": it starts again at 1 with the first payment accepted on or after 1 April (India time).
 * Own table; numbers are given under a database lock, so there is no double number and no gap. Records are never
 * deleted: a cancelled or refunded donation is marked CANCELLED and keeps its number.
 * Staff: WooCommerce > Receipts, and a box on the order page. PDF: receipts-pdf.php.
 * Switch: option daan_rc_on = yes. Off = no new records, no screens, web receipt as before; the table stays.
 * A fault here never stops the acceptance or a mail; the daily check adds what is missing and tells the team.
 */

defined( 'ABSPATH' ) || exit;

const DAAN_RC_SWITCH = 'daan_rc_on';
const DAAN_RC_START  = '2026-04-01 00:00:00';
const DAAN_RC_CRON   = 'daan_rc_daily';
const DAAN_RC_MAX    = 200; // receipts in one PDF of ticked rows or a filter; the year file has no limit

require_once __DIR__ . '/receipts-pdf.php';

function daan_rc_on() {
	return 'yes' === get_option( DAAN_RC_SWITCH, 'no' );
}

function daan_rc_table() {
	global $wpdb;
	return $GLOBALS['daan_rc_test_table'] ?? $wpdb->prefix . 'daan_receipts';
}

function daan_rc_tz() {
	return new DateTimeZone( 'Asia/Kolkata' );
}

/** "31 Dec 2026, 4:35 PM", India time; '' when there is no time. */
function daan_rc_time( $ts ) {
	return $ts ? wp_date( 'j M Y, g:i A', (int) $ts, daan_rc_tz() ) : '';
}

/** Financial year of a time: "2026-27" (1 April to 31 March, India time). */
function daan_rc_year( $ts ) {
	$d = ( new DateTimeImmutable( '@' . (int) $ts ) )->setTimezone( daan_rc_tz() );
	$y = (int) $d->format( 'Y' ) - ( (int) $d->format( 'n' ) < 4 ? 1 : 0 );
	return $y . '-' . substr( (string) ( $y + 1 ), -2 );
}

function daan_rc_no( $r ) {
	return $r->fy . '/' . (int) $r->number;
}

function daan_rc_install() {
	global $wpdb;
	$t = daan_rc_table();
	return false !== $wpdb->query( // phpcs:ignore WordPress.DB
		"CREATE TABLE IF NOT EXISTS `$t` (
		id bigint unsigned NOT NULL AUTO_INCREMENT,
		fy char(7) NOT NULL,
		number int unsigned NOT NULL,
		order_id bigint unsigned NOT NULL,
		order_number varchar(40) NOT NULL,
		status varchar(10) NOT NULL DEFAULT 'valid',
		donated_at bigint unsigned NOT NULL,
		utr_at bigint unsigned NOT NULL DEFAULT 0,
		accepted_at bigint unsigned NOT NULL,
		cancelled_at bigint unsigned NOT NULL DEFAULT 0,
		made_at bigint unsigned NOT NULL,
		name varchar(255) NOT NULL DEFAULT '',
		mobile varchar(40) NOT NULL DEFAULT '',
		email varchar(255) NOT NULL DEFAULT '',
		house varchar(255) NOT NULL DEFAULT '',
		street varchar(255) NOT NULL DEFAULT '',
		landmark varchar(255) NOT NULL DEFAULT '',
		city varchar(255) NOT NULL DEFAULT '',
		district varchar(255) NOT NULL DEFAULT '',
		state varchar(100) NOT NULL DEFAULT '',
		pin varchar(20) NOT NULL DEFAULT '',
		pan varchar(20) NOT NULL DEFAULT '',
		cause text NOT NULL,
		qty int unsigned NOT NULL DEFAULT 0,
		amount decimal(14,2) NOT NULL,
		method varchar(255) NOT NULL DEFAULT '',
		utr varchar(100) NOT NULL DEFAULT '',
		log longtext NOT NULL,
		PRIMARY KEY (id),
		UNIQUE KEY year_number (fy, number),
		UNIQUE KEY order_id (order_id),
		KEY accepted_at (accepted_at)
		) ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4"
	);
}

function daan_rc_by_order( $order_id ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM `' . daan_rc_table() . '` WHERE order_id = %d', $order_id ) ); // phpcs:ignore WordPress.DB
}

/** The valid or cancelled record of an order for other code (web receipt); null when off or none. */
function daan_rc_for( $order_id ) {
	return daan_rc_on() ? daan_rc_by_order( $order_id ) : null;
}

/* ---- What is copied from the order ---- */

/** When the team accepted the payment. */
function daan_rc_accepted_ts( $order ) {
	$d = $order->get_date_paid() ?: $order->get_date_completed();
	return $d ? $d->getTimestamp() : time();
}

/** Name, contact, address, PAN and UTR: the only parts "Update donor details" may copy again. */
function daan_rc_donor_data( $order ) {
	$utr = trim( (string) $order->get_transaction_id() ); // typed by staff on the order page; else the donor's own
	$utr = '' !== $utr ? $utr : trim( (string) $order->get_meta( '_daan_utr' ) );
	$at  = 0;
	if ( '' !== $utr ) { // The donor's "I have paid" form leaves only a dated order note.
		foreach ( wc_get_order_notes( array( 'order_id' => $order->get_id(), 'order_by' => 'date_created', 'order' => 'DESC' ) ) as $note ) {
			if ( 0 === strpos( $note->content, 'DONOR SAYS PAYMENT IS DONE' ) && false !== strpos( $note->content, $utr ) ) {
				$at = $note->date_created->getTimestamp();
				break;
			}
		}
	}
	$state = (string) $order->get_billing_state();
	return array(
		'name'     => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
		'mobile'   => (string) $order->get_billing_phone(),
		'email'    => (string) $order->get_billing_email(),
		'house'    => (string) $order->get_billing_address_1(),
		'street'   => (string) $order->get_billing_address_2(),
		'landmark' => (string) $order->get_meta( DAAN_ADDR_LANDMARK ),
		'city'     => (string) $order->get_billing_city(),
		'district' => (string) $order->get_meta( DAAN_ADDR_DISTRICT ),
		'state'    => function_exists( 'daan_in_state_name' ) ? daan_in_state_name( $state ) : $state,
		'pin'      => (string) $order->get_billing_postcode(),
		'pan'      => (string) $order->get_meta( DAAN_OT_PAN_META ),
		'utr'      => $utr,
		'utr_at'   => $at,
	);
}

/** array( cause text, quantity ); quantity 0 = a free amount without a number of kits or meals. */
function daan_rc_cause( $order ) {
	$plain = function ( $text ) {
		$text = str_replace( '\u2014', '—', html_entity_decode( (string) $text, ENT_QUOTES, 'UTF-8' ) ); // some old orders hold the dash as "\u2014"
		return trim( preg_replace( '/^Donation\s*[—–-]\s*/u', '', $text ) );
	};
	$saved = $plain( $order->get_meta( '_daan_donation_cause' ) ) ?: 'Donation';
	$lines = array();
	foreach ( $order->get_items( array( 'line_item', 'fee' ) ) as $item ) {
		$name = $plain( $item->get_name() );
		$name = '' !== $name && 'Donation' !== $name ? $name : $saved;
		if ( $item instanceof WC_Order_Item_Product ) {
			$product = $item->get_product();
			$n       = $product && 'donation' === $product->get_type() ? 0 : (int) $item->get_quantity();
		} else {
			$n = (int) $item->get_meta( 'Meals' );
		}
		$lines[ $name ] = ( $lines[ $name ] ?? 0 ) + $n;
	}
	if ( ! $lines ) {
		return array( $saved, 0 );
	}
	if ( 1 === count( $lines ) ) {
		return array( (string) key( $lines ), (int) current( $lines ) );
	}
	$text = array();
	foreach ( $lines as $name => $n ) {
		$text[] = $name . ( $n ? ' × ' . $n : '' );
	}
	return array( implode( ', ', $text ), array_sum( $lines ) );
}

/** Accepted, real, on or after the start date. */
function daan_rc_wanted( $order ) {
	if ( ! $order instanceof WC_Order || 'shop_order' !== $order->get_type() || ! $order->has_status( 'completed' ) || daan_is_test_order( $order ) ) {
		return false;
	}
	$total = (float) $order->get_total();
	return $total > 0 && (float) $order->get_total_refunded() < $total
		&& daan_rc_accepted_ts( $order ) >= ( new DateTimeImmutable( DAAN_RC_START, daan_rc_tz() ) )->getTimestamp();
}

/* ---- Making, cancelling, restoring ---- */

function daan_rc_lock_name() {
	return 'daan_rc_' . substr( md5( DB_NAME . daan_rc_table() ), 0, 20 );
}

function daan_rc_lock( $seconds = 8 ) {
	global $wpdb;
	return '1' === (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, %d)', daan_rc_lock_name(), $seconds ) );
}

function daan_rc_unlock() {
	global $wpdb;
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', daan_rc_lock_name() ) );
}

function daan_rc_log_add( $log, $text ) {
	$log   = json_decode( (string) $log, true );
	$log   = is_array( $log ) ? $log : array();
	$log[] = array( 'at' => time(), 'what' => $text );
	return wp_json_encode( $log );
}

/** The next number of the year. The caller holds the lock. Returns true when a row was written. */
function daan_rc_insert_locked( $order ) {
	global $wpdb;
	$accepted             = daan_rc_accepted_ts( $order );
	$fy                   = daan_rc_year( $accepted );
	list( $cause, $qty )  = daan_rc_cause( $order );
	$row = array(
		'fy'           => $fy,
		'number'       => 1 + (int) $wpdb->get_var( $wpdb->prepare( 'SELECT MAX(number) FROM `' . daan_rc_table() . '` WHERE fy = %s', $fy ) ), // phpcs:ignore WordPress.DB
		'order_id'     => $order->get_id(),
		'order_number' => $order->get_order_number(),
		'donated_at'   => $order->get_date_created() ? $order->get_date_created()->getTimestamp() : $accepted,
		'accepted_at'  => $accepted,
		'made_at'      => time(),
		'cause'        => $cause,
		'qty'          => $qty,
		'amount'       => wc_format_decimal( $order->get_total(), 2 ),
		'method'       => (string) $order->get_payment_method_title() ?: 'Bank Transfer / UPI',
		'log'          => daan_rc_log_add( '', 'Record made' ),
	) + daan_rc_donor_data( $order );
	return 1 === $wpdb->insert( daan_rc_table(), $row );
}

/** One order = one record for ever. Returns 'made', 'restored', 'same' or '' (not wanted, or a fault). */
function daan_rc_make( $order ) {
	global $wpdb;
	if ( ! $order instanceof WC_Order || ! $order->has_status( 'completed' ) ) {
		return '';
	}
	$old = daan_rc_by_order( $order->get_id() );
	if ( ! $old ) {
		if ( ! daan_rc_wanted( $order ) || ! daan_rc_lock() ) {
			return '';
		}
		try {
			$old  = daan_rc_by_order( $order->get_id() );
			$made = ! $old && daan_rc_insert_locked( $order );
		} finally {
			daan_rc_unlock();
		}
		if ( ! $old ) {
			return $made ? 'made' : '';
		}
	}
	if ( 'cancelled' === $old->status ) {
		$wpdb->update( daan_rc_table(), array( 'status' => 'valid', 'cancelled_at' => 0, 'log' => daan_rc_log_add( $old->log, 'Valid again (order completed again)' ) ), array( 'id' => $old->id ) );
		return 'restored';
	}
	return 'same';
}

/** The acceptance was taken back: the record stays, marked CANCELLED. */
function daan_rc_cancel( $order_id, $status ) {
	global $wpdb;
	$old = daan_rc_by_order( $order_id );
	if ( $old && 'valid' === $old->status ) {
		$wpdb->update( daan_rc_table(), array( 'status' => 'cancelled', 'cancelled_at' => time(), 'log' => daan_rc_log_add( $old->log, 'Cancelled (order: ' . $status . ')' ) ), array( 'id' => $old->id ) );
	}
}

const DAAN_RC_NOT_ACCEPTED = array( 'cancelled', 'refunded', 'failed', 'on-hold', 'pending' );

/** Runs $work; whatever goes wrong stays here (the daily check repairs it). */
function daan_rc_quietly( $work ) {
	global $wpdb;
	if ( ! daan_rc_on() ) {
		return;
	}
	$was = $wpdb->suppress_errors( true );
	try {
		$work();
	} catch ( Throwable $e ) {
		error_log( 'Daan receipts: ' . get_class( $e ) . ' at line ' . $e->getLine() ); // no order or donor data
	}
	$wpdb->suppress_errors( $was );
}

add_action( 'woocommerce_order_status_completed', function ( $id, $order = null ) {
	daan_rc_quietly( function () use ( $id, $order ) {
		daan_rc_make( $order instanceof WC_Order ? $order : wc_get_order( $id ) );
	} );
}, 5, 2 );
add_action( 'woocommerce_order_status_changed', function ( $id, $from, $to ) {
	if ( in_array( $to, DAAN_RC_NOT_ACCEPTED, true ) ) {
		daan_rc_quietly( function () use ( $id, $to ) {
			daan_rc_cancel( $id, $to );
		} );
	}
}, 5, 3 );

/** Accepted orders since the start date, oldest acceptance first. */
function daan_rc_orders() {
	$orders = array_filter(
		wc_get_orders( array( 'type' => 'shop_order', 'status' => array( 'wc-completed' ), 'limit' => -1 ) ),
		'daan_rc_wanted'
	);
	usort( $orders, function ( $a, $b ) {
		return array( daan_rc_accepted_ts( $a ), $a->get_id() ) <=> array( daan_rc_accepted_ts( $b ), $b->get_id() );
	} );
	return $orders;
}

/**
 * Section G: the donations already accepted, under one lock, then the feature goes on.
 * Returns array( made, highest number of the current table ). A second run changes nothing.
 */
function daan_rc_backfill( $switch_on = true ) {
	global $wpdb;
	if ( ! daan_rc_lock( 30 ) ) {
		return array( -1, 0 );
	}
	$made = 0;
	try {
		foreach ( daan_rc_orders() as $order ) {
			if ( ! daan_rc_by_order( $order->get_id() ) ) {
				if ( ! daan_rc_insert_locked( $order ) ) {
					return array( -1, $made );
				}
				$made++;
			}
		}
		if ( $switch_on ) {
			update_option( DAAN_RC_SWITCH, 'yes' );
		}
	} finally {
		daan_rc_unlock();
	}
	return array( $made, (int) $wpdb->get_var( 'SELECT MAX(number) FROM `' . daan_rc_table() . '`' ) ); // phpcs:ignore WordPress.DB
}

/** Daily: missing records are made, records and orders agree again; the team gets the order numbers only. */
function daan_rc_daily_check() {
	global $wpdb;
	if ( ! daan_rc_on() ) {
		return array();
	}
	$done = array();
	$have = array_map( 'intval', $wpdb->get_col( 'SELECT order_id FROM `' . daan_rc_table() . "` WHERE status = 'valid'" ) ); // phpcs:ignore WordPress.DB
	foreach ( daan_rc_orders() as $order ) {
		if ( ! in_array( $order->get_id(), $have, true ) ) {
			$result = daan_rc_make( $order );
			$done[] = '#' . $order->get_order_number() . ': ' . ( $result ? 'receipt record ' . $result : 'receipt record could NOT be made' );
		}
	}
	foreach ( $have as $id ) {
		$order = wc_get_order( $id );
		if ( $order && $order->has_status( DAAN_RC_NOT_ACCEPTED ) ) {
			daan_rc_cancel( $id, $order->get_status() );
			$done[] = '#' . $order->get_order_number() . ': receipt record marked cancelled';
		}
	}
	if ( $done ) {
		wp_mail( DAAN_OT_ALERT_TO, '[Daan] Receipt records: ' . count( $done ) . ' corrected by the daily check', "The daily check of the receipt records found and corrected these orders:\n\n" . implode( "\n", $done ) . "\n\nSee WooCommerce > Receipts." );
	}
	return $done;
}
add_action( DAAN_RC_CRON, 'daan_rc_daily_check' );
add_action( 'init', function () {
	if ( daan_rc_on() && ! wp_next_scheduled( DAAN_RC_CRON ) ) {
		wp_schedule_event( ( new DateTimeImmutable( 'tomorrow 06:10', daan_rc_tz() ) )->getTimestamp(), 'daily', DAAN_RC_CRON );
	}
} );

/** Copies the donor details of the order into the record; number, dates, times and amount never change. */
function daan_rc_update_donor( $r, $order, $who ) {
	global $wpdb;
	$new     = daan_rc_donor_data( $order );
	$changed = array();
	foreach ( $new as $key => $value ) {
		if ( (string) $r->$key !== (string) $value ) {
			$changed[] = $key;
		}
	}
	if ( $changed ) {
		$wpdb->update( daan_rc_table(), $new + array( 'log' => daan_rc_log_add( $r->log, 'Donor details updated by ' . $who . ': ' . implode( ', ', $changed ) ) ), array( 'id' => $r->id ) );
	}
	return $changed;
}

/** Marks for staff: "Address incomplete", "UTR missing", "Mobile missing". */
function daan_rc_marks( $r ) {
	$marks = array();
	foreach ( array( 'house', 'street', 'city', 'district', 'state', 'pin' ) as $part ) {
		if ( '' === $r->$part ) {
			$marks[] = 'Address incomplete';
			break;
		}
	}
	if ( '' === $r->utr ) {
		$marks[] = 'UTR missing';
	}
	if ( '' === $r->mobile ) {
		$marks[] = 'Mobile missing';
	}
	return $marks;
}

/* ---- Finding records ---- */

/** Filter from the form: year, month (YYYY-MM, by acceptance), status, search text. */
function daan_rc_filter( $in ) {
	$get = function ( $key ) use ( $in ) {
		return isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? trim( sanitize_text_field( wp_unslash( $in[ $key ] ) ) ) : '';
	};
	return array(
		'fy'     => preg_match( '/^\d{4}-\d{2}$/', $get( 'rc_fy' ) ) ? $get( 'rc_fy' ) : '',
		'month'  => preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $get( 'rc_month' ) ) ? $get( 'rc_month' ) : '',
		'status' => in_array( $get( 'rc_status' ), array( 'valid', 'cancelled' ), true ) ? $get( 'rc_status' ) : '',
		'q'      => $get( 'rc_q' ),
	);
}

/** Rows for a filter. $order: 'DESC' for the list, 'ASC' (receipt number order) for print and register. */
function daan_rc_find( $f, $order = 'DESC', $limit = 0, $offset = 0, $count = false ) {
	global $wpdb;
	$where = array( '1=1' );
	$args  = array();
	if ( $f['fy'] ) {
		$where[] = 'fy = %s';
		$args[]  = $f['fy'];
	}
	if ( $f['month'] ) {
		$start   = new DateTimeImmutable( $f['month'] . '-01 00:00:00', daan_rc_tz() );
		$where[] = 'accepted_at >= %d AND accepted_at < %d';
		$args[]  = $start->getTimestamp();
		$args[]  = $start->modify( '+1 month' )->getTimestamp();
	}
	if ( $f['status'] ) {
		$where[] = 'status = %s';
		$args[]  = $f['status'];
	}
	if ( '' !== $f['q'] ) {
		$q = ltrim( $f['q'], '#' );
		if ( preg_match( '#^(\d{4}-\d{2})/(\d+)$#', $q, $m ) ) {
			$where[] = 'fy = %s AND number = %d';
			array_push( $args, $m[1], $m[2] );
		} else {
			$like = '%' . $wpdb->esc_like( $q ) . '%';
			$any  = array( 'name LIKE %s', 'utr LIKE %s', 'order_number = %s' );
			array_push( $args, $like, $like, $q );
			$n = str_replace( array( ',', '₹', ' ' ), '', $q );
			if ( is_numeric( $n ) ) {
				$any[] = 'amount = %f';
				$any[] = 'number = %d';
				array_push( $args, (float) $n, (int) $n );
			}
			$where[] = '(' . implode( ' OR ', $any ) . ')';
		}
	}
	$sql = ' FROM `' . daan_rc_table() . '` WHERE ' . implode( ' AND ', $where );
	if ( $count ) {
		$sql = 'SELECT COUNT(*) AS n, COALESCE(SUM(CASE WHEN status = "valid" THEN amount ELSE 0 END),0) AS total' . $sql;
		return $wpdb->get_row( $args ? $wpdb->prepare( $sql, $args ) : $sql ); // phpcs:ignore WordPress.DB
	}
	$sql = 'SELECT *' . $sql . ( 'ASC' === $order ? ' ORDER BY fy ASC, number ASC' : ' ORDER BY fy DESC, number DESC' );
	if ( $limit ) {
		$sql   .= ' LIMIT %d OFFSET %d';
		$args[] = $limit;
		$args[] = $offset;
	}
	return $wpdb->get_results( $args ? $wpdb->prepare( $sql, $args ) : $sql ); // phpcs:ignore WordPress.DB
}

function daan_rc_by_ids( $ids ) {
	global $wpdb;
	$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );
	if ( ! $ids ) {
		return array();
	}
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM `' . daan_rc_table() . '` WHERE id IN (' . implode( ',', array_fill( 0, count( $ids ), '%d' ) ) . ') ORDER BY fy ASC, number ASC', $ids ) ); // phpcs:ignore WordPress.DB
}

/* ---- The year file: one per financial year, built from the records each time it is opened, never stored ---- */

/** Years with receipts, newest first: fy, n (receipts), last (highest number). */
function daan_rc_years() {
	global $wpdb;
	return $wpdb->get_results( 'SELECT fy, COUNT(*) AS n, MAX(number) AS last FROM `' . daan_rc_table() . '` GROUP BY fy ORDER BY fy DESC' ); // phpcs:ignore WordPress.DB
}

/**
 * Receipts of a year in number order, cancelled ones included. With $from and $to: the whole sheets that hold them,
 * so the sheets are the same as in the year file. A string back = what is wrong with the input.
 */
function daan_rc_year_rows( $fy, $from = null, $to = null ) {
	global $wpdb;
	$last = 0;
	foreach ( daan_rc_years() as $y ) {
		if ( $y->fy === $fy ) {
			$last = (int) $y->last;
		}
	}
	if ( ! $last ) {
		return 'There are no receipts for this year.';
	}
	if ( null === $from ) {
		list( $from, $to ) = array( 1, $last );
	} else {
		foreach ( array( $from, $to ) as $n ) {
			if ( ! is_string( $n ) || ! preg_match( '/^\d{1,9}$/', trim( $n ) ) || (int) $n < 1 ) {
				return 'Please enter two receipt numbers, for example from 1 to ' . $last . '.';
			}
		}
		$from = (int) $from;
		$to   = (int) $to;
		if ( $from > $last ) {
			return "There is no receipt $fy/$from yet. The last receipt is $fy/$last.";
		}
		if ( $from > $to ) {
			return "The first number ($from) is larger than the last number ($to).";
		}
		if ( $to > $last ) {
			return "There is no receipt $fy/$to yet. The last receipt is $fy/$last.";
		}
		$from -= 1 - $from % 2; // an even number stands below its odd neighbour
		$to   += $to % 2;       // and an odd one above its even neighbour, when that exists
	}
	return $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM `' . daan_rc_table() . '` WHERE fy = %s AND number BETWEEN %d AND %d ORDER BY number ASC', $fy, $from, $to ) ); // phpcs:ignore WordPress.DB
}

/** The register for the accountant, to an open stream. */
function daan_rc_register( $out, $rows ) {
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'Receipt no.', 'Financial year', 'Number', 'Status', 'Cancelled on', 'Donation no.', 'Donation made (IST)', 'Payment details sent (IST)', 'Payment accepted (IST)', 'Name', 'Mobile', 'Email', 'House / Building', 'Street / Mohalla', 'Landmark', 'City', 'District', 'State', 'PIN code', 'PAN', 'Cause', 'Quantity', 'Amount', 'Payment method', 'UTR / Transaction ID', 'To complete', 'Record made on (IST)' ), ',', '"', '' );
	foreach ( $rows as $r ) {
		fputcsv( $out, array_map( 'daan_ot_csv_cell', array( daan_rc_no( $r ), $r->fy, $r->number, 'valid' === $r->status ? 'Valid' : 'CANCELLED', daan_rc_time( $r->cancelled_at ), $r->order_number, daan_rc_time( $r->donated_at ), daan_rc_time( $r->utr_at ), daan_rc_time( $r->accepted_at ), $r->name, $r->mobile, $r->email, $r->house, $r->street, $r->landmark, $r->city, $r->district, $r->state, $r->pin, $r->pan, $r->cause, $r->qty ? $r->qty : '', $r->amount, $r->method, $r->utr, implode( ', ', daan_rc_marks( $r ) ), daan_rc_time( $r->made_at ) ) ), ',', '"', '' );
	}
}

/* ---- Staff screens: only for users who manage WooCommerce, every action with a nonce ---- */

function daan_rc_guard() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'You are not allowed to open receipts.', 'Forbidden', array( 'response' => 403 ) );
	}
	check_admin_referer( 'daan_rc' );
	if ( ! daan_rc_on() ) {
		wp_die( 'Receipts are switched off.', 'Receipts', array( 'response' => 403 ) );
	}
}

function daan_rc_headers( $type, $file, $inline ) {
	while ( ob_get_level() ) {
		ob_end_clean();
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'X-LiteSpeed-Cache-Control: no-cache' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Type: ' . $type );
	header( 'Content-Disposition: ' . ( $inline ? 'inline' : 'attachment' ) . '; filename="' . $file . '"' );
}

function daan_rc_file_name( $rows ) {
	$a = str_replace( '/', '-', daan_rc_no( $rows[0] ) );
	$b = str_replace( '/', '-', daan_rc_no( end( $rows ) ) );
	return $a === $b ? "receipt-$a.pdf" : "receipts-$a-to-$b.pdf";
}

add_action( 'admin_post_daan_rc_pdf', function () {
	daan_rc_guard();
	// phpcs:disable WordPress.Security.NonceVerification -- checked in daan_rc_guard().
	if ( isset( $_GET['id'] ) ) {
		$rows = daan_rc_by_ids( array( $_GET['id'] ) );
	} elseif ( 'filter' === ( $_POST['rc_what'] ?? '' ) ) {
		$rows = daan_rc_find( daan_rc_filter( $_POST ), 'ASC', DAAN_RC_MAX + 1 );
	} else {
		$rows = daan_rc_by_ids( $_POST['ids'] ?? array() );
	}
	// phpcs:enable
	if ( ! $rows ) {
		wp_die( 'No receipt was chosen. Please go back and tick at least one row.', 'Receipts', array( 'response' => 400, 'back_link' => true ) );
	}
	if ( count( $rows ) > DAAN_RC_MAX ) {
		wp_die( 'One file can hold at most ' . (int) DAAN_RC_MAX . ' receipts. Please go back and choose a month.', 'Receipts', array( 'response' => 400, 'back_link' => true ) );
	}
	try {
		$pdf = daan_rc_pdf( $rows );
	} catch ( Throwable $e ) {
		error_log( 'Daan receipts PDF: ' . get_class( $e ) . ' at ' . basename( $e->getFile() ) . ':' . $e->getLine() );
		wp_die( 'The PDF could not be made. Please try again, or tell the website team.', 'Receipts', array( 'response' => 500, 'back_link' => true ) );
	}
	daan_rc_headers( 'application/pdf', daan_rc_file_name( $rows ), true );
	echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
} );

add_action( 'admin_post_daan_rc_year', function () {
	daan_rc_guard();
	// phpcs:disable WordPress.Security.NonceVerification -- checked in daan_rc_guard().
	$fy    = daan_rc_filter( $_POST )['fy'];
	$range = isset( $_POST['rc_from'] ) || isset( $_POST['rc_to'] );
	$rows  = $range ? daan_rc_year_rows( $fy, wp_unslash( $_POST['rc_from'] ?? '' ), wp_unslash( $_POST['rc_to'] ?? '' ) ) : daan_rc_year_rows( $fy );
	// phpcs:enable
	if ( ! is_array( $rows ) || ! $rows ) {
		wp_die( esc_html( is_string( $rows ) ? $rows : 'No receipts found.' ) . ' Please close this tab and try again.', 'Receipts', array( 'response' => 400 ) );
	}
	wp_raise_memory_limit( 'admin' );
	try {
		$pdf = daan_rc_pdf( $rows, $fy );
	} catch ( Throwable $e ) {
		error_log( 'Daan receipts year file: ' . get_class( $e ) . ' at ' . basename( $e->getFile() ) . ':' . $e->getLine() );
		wp_die( 'The PDF could not be made. Please try again, or tell the website team.', 'Receipts', array( 'response' => 500 ) );
	}
	$part = $range ? '-from-' . (int) $rows[0]->number . '-to-' . (int) end( $rows )->number : '';
	daan_rc_headers( 'application/pdf', "Daan-Receipts-$fy$part.pdf", true );
	echo $pdf; // phpcs:ignore WordPress.Security.EscapeOutput
	exit;
} );

add_action( 'admin_post_daan_rc_csv', function () {
	daan_rc_guard();
	$rows = daan_rc_find( daan_rc_filter( $_POST ), 'ASC' ); // phpcs:ignore WordPress.Security.NonceVerification
	daan_rc_headers( 'text/csv; charset=UTF-8', 'receipt-register-' . wp_date( 'Y-m-d' ) . '.csv', false );
	$out = fopen( 'php://output', 'w' );
	daan_rc_register( $out, $rows );
	fclose( $out );
	exit;
} );

add_action( 'admin_post_daan_rc_update', function () {
	daan_rc_guard();
	$r     = daan_rc_by_ids( array( $_GET['id'] ?? 0 ) )[0] ?? null; // phpcs:ignore WordPress.Security.NonceVerification
	$order = $r ? wc_get_order( $r->order_id ) : null;
	if ( ! $order ) {
		wp_die( 'This receipt or its order was not found.', 'Receipts', array( 'response' => 404, 'back_link' => true ) );
	}
	$changed = daan_rc_update_donor( $r, $order, wp_get_current_user()->user_login );
	wp_safe_redirect( add_query_arg( 'daan_rc_done', $changed ? '1' : '0', $order->get_edit_order_url() ) );
	exit;
} );

function daan_rc_link( $action, $id ) {
	return wp_nonce_url( admin_url( 'admin-post.php?action=daan_rc_' . $action . '&id=' . (int) $id ), 'daan_rc' );
}

add_action( 'admin_menu', function () {
	if ( daan_rc_on() ) {
		add_submenu_page( 'woocommerce', 'Receipts', 'Receipts', 'manage_woocommerce', 'daan-receipts', 'daan_rc_page' );
	}
}, 98 );

function daan_rc_page() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	// The filter is sent by POST, so that no donor name stands in an address or a server log.
	$sent = 'POST' === ( $_SERVER['REQUEST_METHOD'] ?? '' ) && check_admin_referer( 'daan_rc' ) ? $_POST : array();
	$f    = daan_rc_filter( $sent );
	$sum  = daan_rc_find( $f, 'DESC', 0, 0, true );
	$per  = 50;
	$last = max( 1, (int) ceil( $sum->n / $per ) );
	$page = min( $last, max( 1, absint( $sent['rc_go'] ?? 1 ) ) );
	$rows = daan_rc_find( $f, 'DESC', $per, ( $page - 1 ) * $per );
	$t    = daan_rc_table();
	$fys  = $wpdb->get_col( "SELECT DISTINCT fy FROM `$t` ORDER BY fy DESC" ); // phpcs:ignore WordPress.DB
	$post = esc_url( admin_url( 'admin-post.php' ) );
	$opt  = function ( $value, $label, $now ) {
		return '<option value="' . esc_attr( $value ) . '"' . selected( $value, $now, false ) . '>' . esc_html( $label ) . '</option>';
	};
	?>
	<div class="wrap">
		<h1>Receipts</h1>
		<p>One receipt for every accepted donation. The number starts again at 1 every 1 April. These are the trust's records: they contain personal data, so please keep the files safe.</p>
		<?php foreach ( daan_rc_years() as $y ) : $id = 'rc-' . $y->fy; ?>
		<div class="card" style="max-width:760px;margin:0 0 16px;">
			<h2 style="margin-top:0">Receipts <?php echo esc_html( $y->fy ); ?>: <?php echo (int) $y->n; ?> <?php echo 1 === (int) $y->n ? 'receipt' : 'receipts'; ?>, <?php echo (int) ceil( $y->last / 2 ); ?> <?php echo $y->last < 3 ? 'sheet' : 'sheets'; ?>, last receipt <?php echo esc_html( $y->fy . '/' . $y->last ); ?></h2>
			<form method="post" target="_blank" action="<?php echo $post; // phpcs:ignore ?>">
				<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'daan_rc' ) ); ?>">
				<input type="hidden" name="rc_fy" value="<?php echo esc_attr( $y->fy ); ?>">
				<p><button class="button button-primary" name="action" value="daan_rc_year">Open year file</button></p>
			</form>
			<form method="post" target="_blank" action="<?php echo $post; // phpcs:ignore ?>">
				<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'daan_rc' ) ); ?>">
				<input type="hidden" name="rc_fy" value="<?php echo esc_attr( $y->fy ); ?>">
				<p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:4px;">
					<label for="<?php echo esc_attr( $id ); ?>-a">Print receipts from</label>
					<input type="number" id="<?php echo esc_attr( $id ); ?>-a" name="rc_from" min="1" max="<?php echo (int) $y->last; ?>" required style="width:90px">
					<label for="<?php echo esc_attr( $id ); ?>-b">to</label>
					<input type="number" id="<?php echo esc_attr( $id ); ?>-b" name="rc_to" min="1" max="<?php echo (int) $y->last; ?>" value="<?php echo (int) $y->last; ?>" required style="width:90px">
					<button class="button" name="action" value="daan_rc_year">Print these</button>
				</p>
				<p class="description" style="margin-top:0">Already printed up to 78? Enter 79 as the first number.</p>
			</form>
		</div>
		<?php endforeach; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=daan-receipts' ) ); ?>">
			<?php wp_nonce_field( 'daan_rc' ); ?>
			<p style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
				<label>Year <select name="rc_fy"><?php echo $opt( '', 'All years', $f['fy'] ); foreach ( $fys as $fy ) { echo $opt( $fy, $fy, $f['fy'] ); } // phpcs:ignore WordPress.Security.EscapeOutput ?></select></label>
				<label>Month <input type="month" name="rc_month" value="<?php echo esc_attr( $f['month'] ); ?>"></label>
				<label>Status <select name="rc_status"><?php echo $opt( '', 'All', $f['status'] ) . $opt( 'valid', 'Valid', $f['status'] ) . $opt( 'cancelled', 'Cancelled', $f['status'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></select></label>
				<label>Search <input type="search" name="rc_q" value="<?php echo esc_attr( $f['q'] ); ?>" placeholder="Name, order, receipt, UTR or amount" size="34"></label>
				<button class="button button-primary">Show</button>
			</p>
			<p style="display:flex;flex-wrap:wrap;gap:8px;">
				<button class="button" formaction="<?php echo $post; // phpcs:ignore ?>" formtarget="_blank" name="action" value="daan_rc_pdf">Print PDF of ticked rows (2 per sheet)</button>
				<button class="button" formaction="<?php echo $post; // phpcs:ignore ?>" formtarget="_blank" name="action" value="daan_rc_pdf" onclick="this.form.rc_what.value='filter';setTimeout(()=>{this.form.rc_what.value='';},0)">Print PDF of all <?php echo (int) $sum->n; ?> shown by the filter (2 per sheet)</button>
				<button class="button" formaction="<?php echo $post; // phpcs:ignore ?>" name="action" value="daan_rc_csv">Download register (CSV)</button>
				<input type="hidden" name="rc_what" value="">
			</p>
			<p><strong><?php echo (int) $sum->n; ?></strong> receipts, valid total <strong><?php echo esc_html( daan_rc_money( $sum->total ) ); ?></strong>. At most <?php echo (int) DAAN_RC_MAX; ?> receipts in one PDF of ticked rows or the filter.</p>
			<div style="overflow-x:auto;">
			<table class="widefat striped">
				<thead><tr><td class="check-column"><input type="checkbox" aria-label="Tick all rows" onclick="this.closest('table').querySelectorAll('tbody input[type=checkbox]').forEach(b=>{b.checked=this.checked})"></td><th>Receipt no.</th><th>Donation made</th><th>Payment accepted</th><th>Order</th><th>Name</th><th style="text-align:right">Amount</th><th>UTR</th><th>Cause</th><th>Status</th><th></th></tr></thead>
				<tbody>
				<?php if ( ! $rows ) : ?><tr><td colspan="11">No receipts found.</td></tr><?php endif; ?>
				<?php foreach ( $rows as $r ) : ?>
					<tr>
						<th class="check-column"><input type="checkbox" name="ids[]" value="<?php echo (int) $r->id; ?>" aria-label="Receipt <?php echo esc_attr( daan_rc_no( $r ) ); ?>"></th>
						<td><strong><?php echo esc_html( daan_rc_no( $r ) ); ?></strong></td>
						<td><?php echo esc_html( daan_rc_time( $r->donated_at ) ); ?></td>
						<td><?php echo esc_html( daan_rc_time( $r->accepted_at ) ); ?></td>
						<td><a href="<?php echo esc_url( admin_url( 'admin.php?page=wc-orders&action=edit&id=' . (int) $r->order_id ) ); ?>">#<?php echo esc_html( $r->order_number ); ?></a></td>
						<td><?php echo esc_html( $r->name ); ?></td>
						<td style="text-align:right;white-space:nowrap"><?php echo esc_html( daan_rc_money( $r->amount ) ); ?></td>
						<td><?php echo esc_html( $r->utr ); ?></td>
						<td><?php echo esc_html( $r->cause . ( $r->qty ? ' (' . $r->qty . ')' : '' ) ); ?></td>
						<td><?php echo 'valid' === $r->status ? 'Valid' : '<strong style="color:#B91C1C">CANCELLED</strong><br>' . esc_html( daan_rc_time( $r->cancelled_at ) ); ?>
							<?php foreach ( daan_rc_marks( $r ) as $mark ) : ?><br><span style="color:#92400E"><?php echo esc_html( $mark ); ?></span><?php endforeach; ?></td>
						<td><a class="button button-small" target="_blank" href="<?php echo esc_url( daan_rc_link( 'pdf', $r->id ) ); ?>">PDF</a></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			</div>
			<?php if ( $last > 1 ) : ?>
				<p>Page <?php for ( $i = 1; $i <= $last; $i++ ) : ?><button class="button<?php echo $i === $page ? ' button-primary' : ''; ?>" name="rc_go" value="<?php echo (int) $i; ?>"><?php echo (int) $i; ?></button> <?php endfor; ?></p>
			<?php endif; ?>
		</form>
	</div>
	<?php
}

/* ---- Order page box ---- */

add_action( 'add_meta_boxes', function () {
	if ( daan_rc_on() && current_user_can( 'manage_woocommerce' ) && function_exists( 'wc_get_page_screen_id' ) ) {
		add_meta_box( 'daan-receipt', 'Donation receipt', 'daan_rc_box', wc_get_page_screen_id( 'shop-order' ), 'side', 'high' );
	}
} );

function daan_rc_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID ?? 0 );
	$r     = $order ? daan_rc_by_order( $order->get_id() ) : null;
	if ( ! $r ) {
		echo '<p>No receipt yet. It is made when the payment is accepted (Completed).</p>';
		return;
	}
	echo '<p>Receipt No. <strong>' . esc_html( daan_rc_no( $r ) ) . '</strong>' . ( 'valid' === $r->status ? '' : ' <strong style="color:#B91C1C">CANCELLED</strong>' ) . '<br>Accepted: ' . esc_html( daan_rc_time( $r->accepted_at ) ) . '</p>';
	if ( isset( $_GET['daan_rc_done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<p><strong>' . ( '1' === $_GET['daan_rc_done'] ? 'The receipt now has the donor details of this order.' : 'Nothing to change: the receipt already has these details.' ) . '</strong></p>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
	$marks = daan_rc_marks( $r );
	if ( $marks ) {
		echo '<p style="color:#92400E">' . esc_html( implode( ', ', $marks ) ) . '</p>';
	}
	echo '<p><a class="button button-primary" target="_blank" href="' . esc_url( daan_rc_link( 'pdf', $r->id ) ) . '">PDF</a> <a class="button" href="' . esc_url( daan_rc_link( 'update', $r->id ) ) . '">Update donor details</a></p>';
	echo '<p class="description">Changed the name, address, mobile, e-mail or PAN of this order, or added the UTR (field "Transaction ID" under Billing)? Save the order first, then press "Update donor details". Number, dates and amount stay as they are.</p>';
	$log = json_decode( (string) $r->log, true );
	if ( is_array( $log ) && count( $log ) > 1 ) {
		echo '<ul style="margin:0;font-size:12px;">';
		foreach ( $log as $line ) {
			echo '<li>' . esc_html( daan_rc_time( $line['at'] ) . ': ' . $line['what'] ) . '</li>';
		}
		echo '</ul>';
	}
}

/* ---- WordPress personal data export and erase ---- */

function daan_rc_by_email( $email ) {
	global $wpdb;
	return daan_rc_on() ? $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM `' . daan_rc_table() . '` WHERE email = %s ORDER BY id', $email ) ) : array(); // phpcs:ignore WordPress.DB
}

add_filter( 'wp_privacy_personal_data_exporters', function ( $exporters ) {
	$exporters['daan-receipts'] = array(
		'exporter_friendly_name' => 'Daan donation receipts',
		'callback'               => function ( $email ) {
			$data = array();
			foreach ( daan_rc_by_email( $email ) as $r ) {
				$rows = array( 'Receipt No.' => daan_rc_no( $r ), 'Donation No.' => $r->order_number, 'Status' => $r->status, 'Donation made' => daan_rc_time( $r->donated_at ), 'Payment details sent' => daan_rc_time( $r->utr_at ), 'Payment accepted' => daan_rc_time( $r->accepted_at ), 'Name' => $r->name, 'Mobile' => $r->mobile, 'E-mail' => $r->email, 'Address' => daan_rc_address( $r ), 'PAN' => $r->pan, 'Cause' => $r->cause, 'Quantity' => $r->qty ? $r->qty : '', 'Amount' => daan_rc_money( $r->amount ), 'Payment method' => $r->method, 'UTR / Transaction ID' => $r->utr );
				$item = array();
				foreach ( $rows as $name => $value ) {
					if ( '' !== (string) $value ) {
						$item[] = array( 'name' => $name, 'value' => $value );
					}
				}
				$data[] = array( 'group_id' => 'daan-receipts', 'group_label' => 'Donation receipts', 'item_id' => 'daan-receipt-' . $r->id, 'data' => $item );
			}
			return array( 'data' => $data, 'done' => true );
		},
	);
	return $exporters;
} );

add_filter( 'wp_privacy_personal_data_erasers', function ( $erasers ) {
	$erasers['daan-receipts'] = array(
		'eraser_friendly_name' => 'Daan donation receipts',
		'callback'             => function ( $email ) {
			$kept = (bool) daan_rc_by_email( $email );
			return array( 'items_removed' => false, 'items_retained' => $kept, 'messages' => $kept ? array( 'Donation receipts are kept: financial records are retained for statutory compliance and audit (Privacy Policy, section 6).' ) : array(), 'done' => true );
		},
	);
	return $erasers;
} );
