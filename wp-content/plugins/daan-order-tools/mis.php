<?php
/**
 * D-095 (owner, 2026-12-25): monthly closing MIS.
 *
 * On the 1st of each month ~09:00 IST: the previous month's paid donations (Completed, date paid/completed inside the
 * month, IST) by e-mail to DAAN_OT_ALERT_TO with a CSV (built in memory, never stored), and a short Telegram summary
 * (counts and amounts only). Kaffarah orders are included. The Saturday kaffarah count (D-093c) is separate.
 * Not counted (D-095a): orders with "test" in name/company/e-mail or named "Daan Foundation", on-hold/unpaid, cancelled, refunded (shown as counts only), trash.
 * Once per month (option daan_mis_last). Mail failure: Telegram alert + hourly retry that day.
 * Manual: wp eval 'daan_mis_run( "2026-11", true );' (mail only, no Telegram, does not mark the month as done).
 *
 * @package daan-order-tools
 */

defined( 'ABSPATH' ) || exit;

const DAAN_MIS_LAST = 'daan_mis_last';

function daan_mis_tz() {
	return new DateTimeZone( 'Asia/Kolkata' );
}

/** @return int[] [start, end] timestamps of the month 'YYYY-MM' in IST. */
function daan_mis_range( $ym ) {
	$s = new DateTimeImmutable( $ym . '-01 00:00:00', daan_mis_tz() );
	return array( $s->getTimestamp(), $s->modify( 'first day of next month' )->getTimestamp() - 1 );
}

function daan_mis_month_label( $ym ) {
	return ( new DateTimeImmutable( $ym . '-01', daan_mis_tz() ) )->format( 'F Y' );
}

function daan_mis_is_test( $o ) {
	// D-095a (owner, PERMANENT): never count "test" or own "Daan Foundation" orders (MIS, Saturday kaffarah count, Step N).
	$first = (string) $o->get_billing_first_name();
	$last  = (string) $o->get_billing_last_name();
	$comp  = (string) $o->get_billing_company();
	foreach ( array( $first, $last, $comp, (string) $o->get_billing_email() ) as $f ) {
		if ( false !== stripos( $f, 'test' ) ) {
			return true;
		}
	}
	$norm = function ( $x ) {
		return strtolower( trim( preg_replace( '/\s+/u', ' ', $x ) ) );
	};
	return 'daan foundation' === $norm( $first . ' ' . $last ) || 'daan foundation' === $norm( $comp );
}

function daan_mis_paid_ts( $o ) {
	$d = $o->get_date_paid() ? $o->get_date_paid() : $o->get_date_completed();
	return $d ? $d->getTimestamp() : 0;
}

function daan_mis_cause( $o ) {
	if ( function_exists( 'daan_kf_is_order' ) && daan_kf_is_order( $o ) ) {
		return 'Kaffarah (Qasam)';
	}
	$c = trim( html_entity_decode( (string) $o->get_meta( '_daan_donation_cause' ), ENT_QUOTES, 'UTF-8' ) );
	if ( '' !== $c ) {
		return $c;
	}
	foreach ( $o->get_items( array( 'line_item', 'fee' ) ) as $item ) {
		return trim( preg_replace( '/^Donation\s*[—–-]\s*/u', '', html_entity_decode( $item->get_name(), ENT_QUOTES, 'UTF-8' ) ) );
	}
	return 'Donation';
}

function daan_mis_qty( $o ) {
	$n = 0;
	foreach ( $o->get_items() as $item ) {
		$n += (int) $item->get_quantity();
	}
	return max( 1, $n );
}

function daan_mis_method( $o ) {
	$m = (string) $o->get_payment_method();
	if ( 'upq_manual_qr' === $m ) {
		return 'UPI QR';
	}
	return 0 === strpos( $m, 'razorpay' ) ? 'Razorpay' : 'Other';
}

function daan_mis_donor_key( $o ) {
	$e = strtolower( trim( $o->get_billing_email() ) );
	$p = preg_replace( '/\D/', '', (string) $o->get_billing_phone() );
	return array( $e, strlen( $p ) >= 10 ? substr( $p, -10 ) : '' );
}

/** Paid orders of the month and the side counts. */
function daan_mis_collect( $ym ) {
	list( $s, $e ) = daan_mis_range( $ym );
	$q    = array( 'limit' => -1, 'type' => 'shop_order' );
	$paid = array();
	// Completed orders created up to the end of the month (paid date may be later than created; filter on paid date).
	foreach ( wc_get_orders( $q + array( 'status' => array( 'completed', 'refunded' ), 'date_created' => '<=' . $e ) ) as $o ) {
		$t = daan_mis_paid_ts( $o );
		if ( $t < $s || $t > $e || daan_mis_is_test( $o ) ) {
			continue;
		}
		$paid[] = $o;
	}
	$side = array( 'hold' => 0, 'cancelled' => 0, 'refunded' => 0 );
	foreach ( wc_get_orders( $q + array( 'status' => array( 'on-hold', 'pending', 'cancelled', 'refunded', 'failed' ), 'date_created' => $s . '...' . $e ) ) as $o ) {
		if ( daan_mis_is_test( $o ) ) {
			continue;
		}
		$k = $o->has_status( 'cancelled' ) || $o->has_status( 'failed' ) ? 'cancelled' : ( $o->has_status( 'refunded' ) ? 'refunded' : 'hold' );
		$side[ $k ]++;
	}
	$out = array();
	foreach ( $paid as $o ) {
		if ( $o->has_status( 'refunded' ) || $o->get_total_refunded() > 0 ) {
			if ( ! $o->has_status( 'refunded' ) || $o->get_date_created()->getTimestamp() < $s ) {
				$side['refunded']++; // refunded orders created in the month are already counted above
			}
			continue;
		}
		$out[] = $o;
	}
	usort( $out, function ( $a, $b ) {
		return daan_mis_paid_ts( $a ) <=> daan_mis_paid_ts( $b );
	} );
	return array( 'paid' => $out, 'side' => $side );
}

/** The numbers for one month. */
function daan_mis_stats( $ym ) {
	$c     = daan_mis_collect( $ym );
	$st    = array( 'count' => 0, 'total' => 0.0, 'causes' => array(), 'methods' => array( 'UPI QR' => array( 0, 0.0 ), 'Razorpay' => array( 0, 0.0 ), 'Other' => array( 0, 0.0 ) ), 'other_ids' => array(), 'kf' => array( 'orders' => 0, 'n' => 0, 'amount' => 0.0 ), 'new' => 0, 'repeat' => 0, 'side' => $c['side'], 'orders' => $c['paid'] );
	list( $s ) = daan_mis_range( $ym );
	$seen_e = array();
	$seen_p = array();
	global $wpdb;
	foreach ( $c['paid'] as $o ) {
		$amt = (float) $o->get_total();
		$st['count']++;
		$st['total'] += $amt;
		$cause = daan_mis_cause( $o );
		$st['causes'][ $cause ] = array( ( $st['causes'][ $cause ][0] ?? 0 ) + 1, ( $st['causes'][ $cause ][1] ?? 0 ) + $amt );
		$m = daan_mis_method( $o );
		$st['methods'][ $m ][0]++;
		$st['methods'][ $m ][1] += $amt;
		if ( 'Other' === $m ) {
			$st['other_ids'][] = '#' . $o->get_order_number();
		}
		if ( 'Kaffarah (Qasam)' === $cause ) {
			$st['kf']['orders']++;
			$st['kf']['n'] += daan_mis_qty( $o );
			$st['kf']['amount'] += $amt;
		}
		// New donor: no Completed order with the same e-mail or mobile before this month (and not earlier in this month).
		list( $em, $ph ) = daan_mis_donor_key( $o );
		$before = ( $em && isset( $seen_e[ $em ] ) ) || ( $ph && isset( $seen_p[ $ph ] ) );
		if ( ! $before ) {
			$real = function ( $orders ) {
				foreach ( $orders as $po ) {
					if ( ! daan_mis_is_test( $po ) ) {
						return true;
					}
				}
				return false;
			};
			$before = $real( wc_get_orders( array( 'limit' => -1, 'status' => array( 'completed' ), 'date_created' => '<' . $s, 'billing_email' => $em ? $em : '-none-' ) ) );
			if ( ! $before && $ph ) {
				$before = $real( wc_get_orders( array( 'limit' => -1, 'status' => array( 'completed' ), 'date_created' => '<' . $s, 'billing_phone' => $ph ) ) );
			}
		}
		$before ? $st['repeat']++ : $st['new']++;
		if ( $em ) {
			$seen_e[ $em ] = 1;
		}
		if ( $ph ) {
			$seen_p[ $ph ] = 1;
		}
	}
	arsort( $st['causes'] );
	return $st;
}

function daan_mis_rs( $v ) {
	return '₹' . number_format_i18n( round( (float) $v ), 0 );
}

function daan_mis_pct( $now, $before ) {
	if ( $before <= 0 ) {
		return $now > 0 ? 'new' : '0%';
	}
	$p = ( $now - $before ) / $before * 100;
	return ( $p >= 0 ? '+' : '' ) . number_format_i18n( $p, 1 ) . '%';
}

function daan_mis_csv( $st ) {
	$fh = fopen( 'php://temp', 'w+' ); // in memory, never stored
	fputcsv( $fh, array( 'order no', 'date paid (IST)', 'cause', 'qty', 'amount ₹', 'payment method', 'UTR / ref', 'donor name', 'state' ) );
	foreach ( $st['orders'] as $o ) {
		$ref = (string) $o->get_meta( '_daan_utr' );
		$ref = '' !== $ref ? $ref : (string) $o->get_transaction_id();
		$row = array( $o->get_order_number(), wp_date( 'Y-m-d H:i', daan_mis_paid_ts( $o ), daan_mis_tz() ), daan_mis_cause( $o ), daan_mis_qty( $o ), round( (float) $o->get_total(), 2 ), daan_mis_method( $o ), $ref, trim( $o->get_billing_first_name() . ' ' . $o->get_billing_last_name() ), $o->get_billing_state() );
		fputcsv( $fh, array_map( function ( $v ) {
			$v = (string) $v;
			return preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v; // no spreadsheet formulas
		}, $row ) );
	}
	rewind( $fh );
	$csv = stream_get_contents( $fh );
	fclose( $fh );
	return "\xEF\xBB\xBF" . $csv; // BOM so Excel shows ₹ and Hindi names
}

function daan_mis_html( $ym, $st, $prev ) {
	$td = 'style="border:1px solid #E2E8F0;padding:6px 10px;font-family:Arial,Helvetica,sans-serif;font-size:14px;"';
	$p  = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;margin:0 0 12px;">';
	$h  = $p . '<b>Monthly closing – ' . esc_html( daan_mis_month_label( $ym ) ) . '</b> (payment received in the month, IST).</p>';
	$h .= $p . 'Paid donations: <b>' . (int) $st['count'] . '</b> · Total: <b>' . esc_html( daan_mis_rs( $st['total'] ) ) . '</b><br>Compared with ' . esc_html( daan_mis_month_label( $prev['ym'] ) ) . ': count ' . (int) $prev['count'] . ' → ' . (int) $st['count'] . ' (' . esc_html( daan_mis_pct( $st['count'], $prev['count'] ) ) . '), amount ' . esc_html( daan_mis_rs( $prev['total'] ) ) . ' → ' . esc_html( daan_mis_rs( $st['total'] ) ) . ' (' . esc_html( daan_mis_pct( $st['total'], $prev['total'] ) ) . ')</p>';
	$h .= '<table style="border-collapse:collapse;margin:0 0 14px;"><tr><th ' . $td . '>Cause</th><th ' . $td . '>Count</th><th ' . $td . '>Amount</th></tr>';
	foreach ( $st['causes'] as $c => $v ) {
		$h .= '<tr><td ' . $td . '>' . esc_html( $c ) . '</td><td ' . $td . '>' . (int) $v[0] . '</td><td ' . $td . '>' . esc_html( daan_mis_rs( $v[1] ) ) . '</td></tr>';
	}
	$h .= '</table>';
	$k  = $st['kf'];
	$h .= $p . '<b>Kaffarah (Qasam):</b> ' . (int) $k['orders'] . ' orders · ' . (int) $k['n'] . ' kaffarah · ' . (int) ( $k['n'] * 10 ) . ' people · ' . (int) ( $k['n'] * 20 ) . ' diets · ' . esc_html( daan_mis_rs( $k['amount'] ) ) . '</p>';
	$h .= '<table style="border-collapse:collapse;margin:0 0 14px;"><tr><th ' . $td . '>Payment method</th><th ' . $td . '>Count</th><th ' . $td . '>Amount</th></tr>';
	foreach ( $st['methods'] as $m => $v ) {
		$h .= '<tr><td ' . $td . '>' . esc_html( $m ) . '</td><td ' . $td . '>' . (int) $v[0] . '</td><td ' . $td . '>' . esc_html( daan_mis_rs( $v[1] ) ) . '</td></tr>';
	}
	$h .= '</table>';
	if ( $st['other_ids'] ) {
		$h .= $p . 'Other (no payment method on the order): ' . esc_html( implode( ', ', $st['other_ids'] ) ) . '</p>';
	}
	$h .= $p . 'New donors: <b>' . (int) $st['new'] . '</b> · Repeat donors: <b>' . (int) $st['repeat'] . '</b> (by e-mail or mobile, against earlier paid donations)</p>';
	$h .= $p . 'Not counted (orders created in the month): on-hold/unpaid ' . (int) $st['side']['hold'] . ' · cancelled ' . (int) $st['side']['cancelled'] . ' · refunded ' . (int) $st['side']['refunded'] . '</p>';
	$h .= $p . 'The attached CSV lists every paid donation (no phone, e-mail or address). Open an order in WP Admin for more.</p>';
	return $h;
}

function daan_mis_tg_text( $ym, $st ) {
	$k = $st['kf'];
	$m = ( new DateTimeImmutable( $ym . '-01', daan_mis_tz() ) )->format( 'M Y' );
	return $m . ' closing: ' . (int) $st['count'] . ' paid donations, ' . daan_mis_rs( $st['total'] ) . '. Kaffarah: ' . (int) $k['orders'] . ' order / ' . (int) $k['n'] . ' kaffarah (' . (int) ( $k['n'] * 10 ) . ' log, ' . (int) ( $k['n'] * 20 ) . ' diet). On-hold/unpaid ' . (int) $st['side']['hold'] . ', cancelled ' . (int) $st['side']['cancelled'] . '. Full list e-mail me.';
}

/**
 * Builds and sends the MIS for 'YYYY-MM'. $manual: mail only (no Telegram), month not marked as done.
 * @return array{sent: bool, subject: string, html: string, csv: string, tg: string, stats: array}
 */
function daan_mis_run( $ym, $manual = false ) {
	if ( ! preg_match( '/^\d{4}-\d{2}$/', (string) $ym ) ) {
		return array( 'sent' => false );
	}
	$st          = daan_mis_stats( $ym );
	$pym         = ( new DateTimeImmutable( $ym . '-01', daan_mis_tz() ) )->modify( '-1 month' )->format( 'Y-m' );
	$pst         = daan_mis_stats( $pym );
	$prev        = array( 'ym' => $pym, 'count' => $pst['count'], 'total' => $pst['total'] );
	$subject     = 'Monthly closing – ' . daan_mis_month_label( $ym ) . ' – daanfoundation.in';
	$html        = daan_mis_html( $ym, $st, $prev );
	$csv         = daan_mis_csv( $st );
	$tg          = daan_mis_tg_text( $ym, $st );
	$name        = 'daan-mis-' . $ym . '.csv';
	$attach_hook = function ( $phpmailer ) use ( $csv, $name ) {
		$phpmailer->addStringAttachment( $csv, $name, 'base64', 'text/csv' );
	};
	add_action( 'phpmailer_init', $attach_hook, 50 );
	$sent = wp_mail( DAAN_OT_ALERT_TO, $subject, $html, array( 'Content-Type: text/html; charset=UTF-8' ) );
	remove_action( 'phpmailer_init', $attach_hook, 50 );
	if ( ! $manual ) {
		if ( $sent ) {
			update_option( DAAN_MIS_LAST, $ym, false );
			if ( function_exists( 'daan_al_say' ) ) {
				daan_al_say( '📊 ' . esc_html( $tg ) );
			}
		} elseif ( function_exists( 'daan_al_say' ) ) {
			daan_al_say( esc_html( 'Monthly closing ' . daan_mis_month_label( $ym ) . ': e-mail failed, trying again every hour today.' ) );
		}
	}
	return array( 'sent' => $sent, 'subject' => $subject, 'html' => $html, 'csv' => $csv, 'tg' => $tg, 'stats' => $st );
}

/** Cron: on the 1st (IST) from 09:00, close the previous month once; failures retry on the hourly job the same day. */
function daan_mis_maybe_run() {
	$now = new DateTimeImmutable( 'now', daan_mis_tz() );
	if ( '01' !== $now->format( 'd' ) || (int) $now->format( 'G' ) < 9 ) {
		return;
	}
	$ym = $now->modify( '-1 month' )->format( 'Y-m' );
	if ( get_option( DAAN_MIS_LAST ) === $ym ) {
		return;
	}
	daan_mis_run( $ym, false );
}

function daan_mis_next_first() {
	$now = new DateTimeImmutable( 'now', daan_mis_tz() );
	$t   = $now->modify( 'first day of this month' )->setTime( 9, 0 );
	return ( $t <= $now ? $t->modify( 'first day of next month' )->setTime( 9, 0 ) : $t )->getTimestamp();
}

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'daan_mis_monthly' ) ) {
		wp_schedule_single_event( daan_mis_next_first(), 'daan_mis_monthly' );
	}
} );
add_action( 'daan_mis_monthly', function () {
	daan_mis_maybe_run();
	wp_schedule_single_event( daan_mis_next_first(), 'daan_mis_monthly' ); // next month
} );
add_action( 'daan_ot_hourly', 'daan_mis_maybe_run', 30 ); // retry on the 1st if the 09:00 run did not send
