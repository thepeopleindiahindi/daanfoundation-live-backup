<?php
/**
 * D-042 (owner, 2026-11-27): automatic progress e-mails to donors.
 *
 * Rule A (general): order total up to the "Auto update limit" (default ₹9,999), any head:
 *   one "execution" mail 72 hours after the order became Completed.
 * Rule B (Ration Kit / Ration Kit (Interest Money)), same limit: three mails, day 2 / 4 / 7 after Completed
 *   (packed, scheduled, delivered). No distribution date or day is ever named in a mail.
 * Rule C (D-072, owner 2026-12-20): Lihaf / Blanket orders completed from option daan_upd_winter_from on: three mails
 *   0 / 24 / 48 hours after Completed (received, ready, delivered). Earlier ones keep rule B's days and their old text.
 *   Switch "Hold lihaf/blanket delivered mails" stops only the automatic delivered mail; it goes out on the next run after OFF.
 * Exceptions: Iftar outside the Ramadan dates = one "reserved for Ramadan 2027" mail at 72h (inside = rule A);
 *   Fitrana Ration Kit, Eid Gifts, Fidyah/Kaffarah: no automatic mail; over the limit: no automatic mail,
 *   admin buttons "Send update" on the order page (each once).
 * Safety: only orders completed after this rule went live (option daan_upd_live_at); per-order "Pause updates";
 *   only while Completed and not refunded; one mail per step (flag + order note); copy to the Foundation;
 *   failure = no flag, retried next hourly run, admin alert at most once a day per order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const DAAN_UPD_LIVE_OPTION  = 'daan_upd_live_at';
const DAAN_UPD_LIMIT_OPTION = 'daan_upd_limit';
const DAAN_UPD_DAYS_OPTION  = 'daan_upd_ration_days';
const DAAN_UPD_RAM_START    = 'daan_ramadan_start';
const DAAN_UPD_RAM_END      = 'daan_ramadan_end';
const DAAN_UPD_PAUSE_META   = '_daan_updates_paused';
const DAAN_UPD_ALERT_META   = '_daan_upd_alert_at';
const DAAN_UPD_STEP_META    = '_daan_rk_step_'; // + 1 / 2 / 3
const DAAN_UPD_WINTER_HOURS = 'daan_upd_winter_hours'; // D-072
const DAAN_UPD_WINTER_FROM  = 'daan_upd_winter_from';
const DAAN_UPD_WINTER_HOLD  = 'daan_upd_winter_hold';
const DAAN_UPD_RATION_IDS   = array( 7357, 7349 );
const DAAN_UPD_FITRANA_IDS  = array( 7350 );
const DAAN_UPD_IFTAR_IDS    = array( 6808, 5920 );

/** The moment the new rule went live: set once, never moved. */
function daan_upd_live_at() {
	$t = (int) get_option( DAAN_UPD_LIVE_OPTION, 0 );
	if ( ! $t ) {
		$t = time();
		add_option( DAAN_UPD_LIVE_OPTION, $t, '', 'no' );
	}
	return (int) apply_filters( 'daan_upd_live_at', $t ); // filter used only by the test script
}
add_action( 'init', 'daan_upd_live_at' );

function daan_upd_limit() {
	$v = get_option( DAAN_UPD_LIMIT_OPTION, '' );
	return '' === $v ? 9999.0 : max( 0.0, (float) $v );
}

/** Ration kit mail days after Completed, e.g. [2, 4, 7]. */
function daan_upd_ration_days() {
	$parts = array_map( 'intval', explode( ',', (string) get_option( DAAN_UPD_DAYS_OPTION, '2,4,7' ) ) );
	$parts = array_values( array_filter( $parts, function ( $d ) { return $d >= 1 && $d <= 60; } ) );
	if ( 3 !== count( $parts ) ) {
		$parts = array( 2, 4, 7 );
	}
	sort( $parts );
	return $parts;
}

/** D-072: the moment the lihaf/blanket hours went live: set once, never moved. */
function daan_upd_winter_from() {
	$t = (int) get_option( DAAN_UPD_WINTER_FROM, 0 );
	if ( ! $t ) {
		$t = time();
		add_option( DAAN_UPD_WINTER_FROM, $t, '', 'no' );
		$t = (int) get_option( DAAN_UPD_WINTER_FROM, $t );
	}
	return (int) apply_filters( 'daan_upd_winter_from', $t ); // filter used only by the test script
}
add_action( 'init', 'daan_upd_winter_from' );

/** "0,24,48" => [0, 24, 48]; null unless exactly three whole numbers (0 to 720) in rising order. */
function daan_upd_parse_hours( $v ) {
	if ( ! preg_match( '/^\s*(\d{1,3})\s*,\s*(\d{1,3})\s*,\s*(\d{1,3})\s*$/', (string) $v, $m ) ) {
		return null;
	}
	$h = array( (int) $m[1], (int) $m[2], (int) $m[3] );
	return $h[0] < $h[1] && $h[1] < $h[2] && $h[2] <= 720 ? $h : null;
}

/** Lihaf / Blanket mail hours after Completed, e.g. [0, 24, 48]. */
function daan_upd_winter_hours() {
	return daan_upd_parse_hours( get_option( DAAN_UPD_WINTER_HOURS, '0,24,48' ) ) ?? array( 0, 24, 48 );
}

function daan_upd_is_winter( $order ) {
	return in_array( daan_upd_kind( $order ), array( 'lihaf', 'blanket' ), true );
}

/** True when this lihaf/blanket order follows the hours. An order whose mails began on the old days stays on them, even if completed again. */
function daan_upd_winter_new( $order ) {
	$from = daan_upd_winter_from();
	if ( ! daan_upd_is_winter( $order ) || daan_upd_completed_at( $order ) < $from ) {
		return false;
	}
	foreach ( array( 1, 2, 3 ) as $i ) {
		$sent = (int) $order->get_meta( DAAN_UPD_STEP_META . $i );
		if ( $sent && $sent < $from ) {
			return false;
		}
	}
	return true;
}

/** True when the automatic delivered mail of this order is held by the switch. */
function daan_upd_held( $order, $key ) {
	return 'rk3' === $key && 'yes' === get_option( DAAN_UPD_WINTER_HOLD, 'no' ) && daan_upd_is_winter( $order );
}

/** True when the order was created inside the Ramadan dates set in the settings (empty = never). */
function daan_upd_in_ramadan( $order ) {
	$s = (string) get_option( DAAN_UPD_RAM_START, '' );
	$e = (string) get_option( DAAN_UPD_RAM_END, '' );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $s ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $e ) || ! $order->get_date_created() ) {
		return false;
	}
	$day = wp_date( 'Y-m-d', $order->get_date_created()->getTimestamp(), new DateTimeZone( 'Asia/Kolkata' ) );
	return $day >= $s && $day <= $e;
}

/** Cause label of the order, as on the receipt. */
function daan_upd_cause( $order ) {
	$c = trim( (string) $order->get_meta( '_daan_donation_cause' ) );
	if ( '' === $c ) {
		foreach ( $order->get_items() as $item ) {
			$c = trim( preg_replace( '/^Donation\s*[—–-]\s*/u', '', html_entity_decode( $item->get_name(), ENT_QUOTES, 'UTF-8' ) ) );
			break;
		}
	}
	return '' !== $c ? $c : 'Daan Foundation';
}

/**
 * Kind of update this order gets: 'none' | 'ration' | 'iftar' | 'general'.
 * Mixed orders: an excluded line (Fitrana kit, Eid Gifts, Fidyah/Kaffarah) wins, then ration, then iftar.
 */
function daan_upd_kind( $order ) {
	$ids   = array();
	$names = array( strtolower( (string) $order->get_meta( '_daan_donation_cause' ) ) );
	foreach ( $order->get_items() as $item ) {
		$ids[]   = (int) $item->get_product_id();
		$names[] = strtolower( html_entity_decode( $item->get_name(), ENT_QUOTES, 'UTF-8' ) );
	}
	$blob = implode( ' | ', $names );
	$family = (int) get_option( 'daan_family_product', 0 );
	if ( ( $family && in_array( $family, $ids, true ) ) || false !== strpos( $blob, 'sponsor a family' ) ) {
		return 'none'; // D-109: only the "kit given" mail from the order page (theme inc/family-plan.php).
	}
	if ( array_intersect( $ids, DAAN_UPD_FITRANA_IDS ) || false !== strpos( $blob, 'fitr' ) || false !== strpos( $blob, 'eid gift' ) || preg_match( '/fid[iy]a|kaff?ara/', $blob ) ) {
		return 'none';
	}
	$blanket = (int) get_option( 'daan_kit_blanket_product', 0 );
	if ( ( $blanket && in_array( $blanket, $ids, true ) ) || false !== strpos( $blob, 'blanket daan' ) ) {
		return 'blanket'; // D-057: three mails like Lihaf Daan.
	}
	$lihaf = (int) get_option( 'daan_kit_lihaf_product', 0 );
	if ( ( $lihaf && in_array( $lihaf, $ids, true ) ) || false !== strpos( $blob, 'lihaf' ) ) {
		return 'lihaf'; // D-053: three mails like the ration kit.
	}
	if ( array_intersect( $ids, DAAN_UPD_RATION_IDS ) || false !== strpos( $blob, 'ration kit' ) ) {
		return 'ration';
	}
	if ( array_intersect( $ids, DAAN_UPD_IFTAR_IDS ) || false !== strpos( $blob, 'iftar' ) ) {
		return 'iftar';
	}
	return 'general';
}

/** Completed time (falls back to paid / created). */
function daan_upd_completed_at( $order ) {
	$d = $order->get_date_completed() ?: ( $order->get_date_paid() ?: $order->get_date_created() );
	return $d ? $d->getTimestamp() : 0;
}

/** Order is under the new rule at all (status, refund, e-mail, live date). Limit/pause checked separately. */
function daan_upd_base_ok( $order ) {
	return $order instanceof WC_Order && 'shop_order' === $order->get_type() && $order->has_status( 'completed' )
		&& $order->get_total_refunded() <= 0 && is_email( $order->get_billing_email() )
		&& daan_upd_completed_at( $order ) >= daan_upd_live_at();
}

function daan_upd_auto_ok( $order ) {
	return daan_upd_base_ok( $order ) && ! $order->get_meta( DAAN_UPD_PAUSE_META ) && (float) $order->get_total() <= daan_upd_limit() && 'none' !== daan_upd_kind( $order );
}

/**
 * Steps of an order: list of [key, flag meta, due timestamp]. Key: 'exec' (one mail) or 'rk1'..'rk3'.
 */
function daan_upd_steps( $order ) {
	$kind = daan_upd_kind( $order );
	$at   = daan_upd_completed_at( $order );
	if ( 'ration' === $kind || 'lihaf' === $kind || 'blanket' === $kind ) {
		$steps = array();
		$new   = daan_upd_winter_new( $order ); // D-072: hours for lihaf/blanket, days for everything else.
		foreach ( $new ? daan_upd_winter_hours() : daan_upd_ration_days() as $i => $n ) {
			$steps[] = array( 'rk' . ( $i + 1 ), DAAN_UPD_STEP_META . ( $i + 1 ), $at + $n * ( $new ? HOUR_IN_SECONDS : DAY_IN_SECONDS ) );
		}
		return $steps;
	}
	if ( 'none' === $kind ) {
		return array();
	}
	return array( array( 'exec', DAAN_OT_EXEC_FLAG, $at + 72 * HOUR_IN_SECONDS ) );
}

/** Subject + body lines for one step. */
function daan_upd_message( $order, $key ) {
	$no     = $order->get_order_number();
	$amount = wp_strip_all_tags( wc_price( $order->get_total(), array( 'currency' => $order->get_currency() ) ) );
	$cause  = daan_upd_cause( $order );
	$lead   = 'Thank you for your donation of ' . $amount . ' to ' . $cause . ' (Donation #' . $no . ').';
	if ( 'rk1' !== $key && daan_upd_winter_new( $order ) ) { // D-072
		$w = daan_upd_kind( $order );
		if ( 'rk2' === $key ) {
			return array( 'Your ' . $w . ' is ready – Donation #' . $no, array( $lead, 'Your ' . $w . ' is packed with care and ready for distribution.' ) );
		}
		return array( 'Your ' . $w . ' has been delivered – Donation #' . $no, array( $lead, 'lihaf' === $w ? 'Thank you for your kindness. Your lihaf has reached a family in need and will keep them warm on cold winter nights.' : 'Thank you for your kindness. Your blanket has reached a person in need and will keep them warm this winter.' ) );
	}
	if ( 'blanket' === daan_upd_kind( $order ) ) { // D-057
		switch ( $key ) {
			case 'rk1':
				return array( 'Your Blanket Daan has been received – Donation #' . $no, array( $lead, 'We have received your Blanket Daan. Your blanket will be given to a person in need this winter.' ) );
			case 'rk2':
				return array( 'Your blanket is packed – Donation #' . $no, array( $lead, 'Your blanket has been packed with care and is ready for distribution.' ) );
			case 'rk3':
				return array( 'Your blanket has been distributed – Donation #' . $no, array( $lead, 'Thank you for your kindness. Your blanket has reached a person in need and will keep them warm this winter.' ) );
		}
	}
	if ( 'lihaf' === daan_upd_kind( $order ) ) { // D-053
		switch ( $key ) {
			case 'rk1':
				return array( 'Your Lihaf Daan has been received – Donation #' . $no, array( $lead, 'We have received your Lihaf Daan. Your lihaf will be made locally.' ) );
			case 'rk2':
				return array( 'Your lihaf is being made and packed – Donation #' . $no, array( $lead, 'Your lihaf is being made and packed with care for distribution.' ) );
			case 'rk3':
				return array( 'Your lihaf has been distributed – Donation #' . $no, array( $lead, 'Thank you for your kindness. Your lihaf has reached a family in need and will keep them warm on cold winter nights.' ) );
		}
	}
	switch ( $key ) {
		case 'rk1':
			return array( 'Your ration kit is packed – Donation #' . $no, array( $lead, 'Your ration kit has been packed with care and is ready for distribution.' ) );
		case 'rk2':
			return array( 'Your ration kit is scheduled for distribution – Donation #' . $no, array( $lead, 'Your ration kit has been scheduled for distribution to a family in need.' ) );
		case 'rk3':
			return array( 'Your ration kit has been delivered – Donation #' . $no, array( $lead, 'Thank you for your kindness. Your ration kit has reached a family in need. It holds 18 essentials for their kitchen.' ) );
	}
	if ( 'iftar' === daan_upd_kind( $order ) && ! daan_upd_in_ramadan( $order ) ) {
		return array( 'Your iftar kits are reserved for Ramadan 2027 – Donation #' . $no, array( $lead, "Your iftar kits are reserved for Ramadan 2027. We will serve them to fasting people during Ramadan. Thank you for your kindness." ) );
	}
	if ( 0 === stripos( $cause, 'community kitchen' ) ) { // unchanged Community Kitchen text
		return array( 'Your donation has reached those in need', array( $lead, 'Thank you for your kindness. Your contribution has been used in our Community Kitchen, helping provide hot meals to people in need.', 'Your support means a warm meal for someone who needed it.' ) );
	}
	return array( 'Your donation has reached those in need', array( $lead, 'Thank you for your kindness. Your contribution has been put to use for people in need.' ) );
}

/**
 * D-110b (owner, 2026-12-28): donor mails of a kaffarah or an iftar (Ramadan) donation open with the salaam; every other mail with "Dear".
 * An order that also holds another cause counts as soon as one line is kaffarah or iftar.
 */
function daan_is_salaam_order( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return false;
	}
	if ( function_exists( 'daan_kf_is_order' ) && daan_kf_is_order( $order ) ) {
		return true;
	}
	$names = array( (string) $order->get_meta( '_daan_donation_cause' ) );
	foreach ( $order->get_items( array( 'line_item', 'fee' ) ) as $item ) {
		if ( $item instanceof WC_Order_Item_Product && in_array( (int) $item->get_product_id(), DAAN_UPD_IFTAR_IDS, true ) ) {
			return true;
		}
		$names[] = $item->get_name();
	}
	return (bool) preg_match( '/kaff?ara|iftar/i', implode( ' | ', $names ) );
}

/** First line of a donor mail (plain text; escape it). */
function daan_mail_greeting( $order ) {
	$first = trim( (string) $order->get_billing_first_name() );
	if ( daan_is_salaam_order( $order ) ) {
		return 'Assalamu alaikum' . ( '' !== $first ? ' ' . $first : '' ) . ',';
	}
	return 'Dear ' . ( '' !== $first ? $first : 'Donor' ) . ',';
}

/** Same design as the execution mail (the site-wide e-mail layout wraps it). */
function daan_upd_html( $order, $lines ) {
	$p     = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;margin:0 0 14px;">';
	$h     = $p . esc_html( daan_mail_greeting( $order ) ) . '</p>';
	foreach ( $lines as $l ) {
		$h .= $p . esc_html( $l ) . '</p>';
	}
	return $h . $p . 'Team Daan Foundation</p>';
}

/** Sends one step once. $manual = admin button. Returns true when sent. */
function daan_upd_send( $order, $step, $manual = false ) {
	list( $key, $flag ) = $step;
	if ( $order->get_meta( $flag ) ) {
		return false;
	}
	list( $subject, $lines ) = daan_upd_message( $order, $key );
	$html    = daan_upd_html( $order, $lines );
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	$label   = 'exec' === $key ? 'Update email' : ( 'lihaf' === daan_upd_kind( $order ) ? 'Lihaf update ' : ( 'blanket' === daan_upd_kind( $order ) ? 'Blanket update ' : 'Ration kit update ' ) ) . substr( $key, 2 ) . '/3';
	if ( wp_mail( $order->get_billing_email(), $subject, $html, $headers ) ) {
		$order->update_meta_data( $flag, time() );
		$order->save_meta_data();
		$order->add_order_note( $label . ' sent' . ( $manual ? ' (button)' : '' ) . ' ' . wp_date( 'j M Y, g:i A' ) . ': "' . $subject . '"' );
		$copy = wp_mail( DAAN_OT_BCC, '[Copy] #' . $order->get_order_number() . ' ' . $subject, $html, $headers );
		$order->add_order_note( $copy ? $label . ' copy sent to the Foundation.' : $label . ' copy to the Foundation failed (donor mail was sent).' );
		$day = 'daan_upd_sent_' . daan_ot_today();
		update_option( $day, (int) get_option( $day, 0 ) + 1, false );
		return true;
	}
	if ( time() - (int) $order->get_meta( DAAN_UPD_ALERT_META ) >= DAY_IN_SECONDS ) {
		$order->update_meta_data( DAAN_UPD_ALERT_META, time() );
		$order->save_meta_data();
		$order->add_order_note( $label . ' failed; it will be tried again on the next run.' );
		wp_mail( DAAN_OT_ALERT_TO, 'Donor update email failed – donation #' . $order->get_order_number(), '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;">The update email (' . esc_html( $label ) . ') for donation <b>#' . esc_html( $order->get_order_number() ) . '</b> could not be sent. It will be tried again every hour.</p>', $headers );
	}
	return false;
}

/** Next due, unsent step of an order (only one per run, in order), or null. */
function daan_upd_next_due( $order, $now = null ) {
	$now = $now ?? time();
	foreach ( daan_upd_steps( $order ) as $step ) {
		if ( $order->get_meta( $step[1] ) ) {
			continue;
		}
		return $now >= $step[2] ? $step : null;
	}
	return null;
}

function daan_upd_candidates() {
	return wc_get_orders( array( 'type' => 'shop_order', 'limit' => -1, 'status' => array( 'wc-completed' ), 'date_completed' => '>=' . daan_upd_live_at() ) );
}

/** One hourly run. Returns the number of mails sent. */
function daan_upd_run() {
	$sent = 0;
	foreach ( daan_upd_candidates() as $order ) {
		$sent += daan_upd_process_order( wc_get_order( $order->get_id() ) ) ? 1 : 0;
	}
	return $sent;
}

/** One order: sends its next due step (at most one per run). */
function daan_upd_process_order( $order ) {
	if ( ! daan_upd_auto_ok( $order ) ) {
		return false;
	}
	$step = daan_upd_next_due( $order );
	return $step && ! daan_upd_held( $order, $step[0] ) && 'completed' === daan_ot_status_in_db( $order->get_id() ) && daan_upd_send( $order, $step );
}

add_action( 'daan_ot_hourly', function () {
	if ( ! daan_ot_automation_on() || ! daan_ot_lock_take( 'daan_upd_lock' ) ) {
		return;
	}
	try {
		daan_upd_run();
	} finally {
		daan_ot_lock_release( 'daan_upd_lock' );
	}
}, 20 );

/** For the digest: "Donor updates: X sent today · Y pending". */
function daan_upd_digest_line() {
	$pending = 0;
	foreach ( daan_upd_candidates() as $order ) {
		if ( ! daan_upd_auto_ok( $order ) ) {
			continue;
		}
		foreach ( daan_upd_steps( $order ) as $step ) {
			if ( ! $order->get_meta( $step[1] ) ) {
				$pending++;
			}
		}
	}
	return '<p style="background:#F0FDF4;padding:10px 12px;border-radius:6px;">Donor update emails: <strong>' . (int) get_option( 'daan_upd_sent_' . daan_ot_today(), 0 ) . '</strong> sent today · <strong>' . $pending . '</strong> pending (scheduled).</p>';
}

/* ---------- Order page: "Pause updates" + manual buttons (over the limit) ---------- */

add_action( 'add_meta_boxes', function () {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'daan-donor-updates', 'Donor update emails', 'daan_upd_metabox', $screen, 'side', 'default' );
} );

function daan_upd_metabox( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! $order ) {
		return;
	}
	$kind = daan_upd_kind( $order );
	echo '<p><label><input type="checkbox" name="daan_updates_paused" value="1" ' . checked( (bool) $order->get_meta( DAAN_UPD_PAUSE_META ), true, false ) . '> Pause updates</label></p>';
	wp_nonce_field( 'daan_upd_pause', 'daan_upd_pause_nonce' );
	if ( 'none' === $kind ) {
		echo '<p class="description">No automatic update for this cause (Fitrana, Eid Gifts, Fidyah/Kaffarah).</p>';
		return;
	}
	$names = daan_upd_winter_new( $order ) ? array( 'rk1' => '1. Received', 'rk2' => '2. Ready', 'rk3' => '3. Delivered' ) : array( 'rk1' => '1. Packed', 'rk2' => '2. Scheduled', 'rk3' => '3. Delivered' );
	foreach ( daan_upd_steps( $order ) as $step ) {
		list( $key, $flag, $due ) = $step;
		$label = 'exec' === $key ? 'Update' : $names[ $key ];
		$sent  = (int) $order->get_meta( $flag );
		echo '<p style="margin:6px 0;">' . esc_html( $label ) . ': ';
		if ( $sent ) {
			echo '<b>sent</b> ' . esc_html( wp_date( 'j M, g:i A', $sent ) );
		} elseif ( ! daan_upd_base_ok( $order ) ) {
			echo '—';
		} elseif ( (float) $order->get_total() > daan_upd_limit() ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=daan_upd_send&order=' . $order->get_id() . '&step=' . $key ), 'daan_upd_send_' . $order->get_id() . '_' . $key );
			echo '<a class="button button-small" href="' . esc_url( $url ) . '">Send update</a>';
		} elseif ( daan_upd_held( $order, $key ) ) {
			echo 'on hold (Order Automation setting)';
		} else {
			echo 'automatic, ' . esc_html( wp_date( 'j M, g:i A', $due ) );
		}
		echo '</p>';
	}
}

add_action( 'woocommerce_process_shop_order_meta', function ( $order_id ) {
	if ( ! isset( $_POST['daan_upd_pause_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['daan_upd_pause_nonce'] ) ), 'daan_upd_pause' ) ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order ) {
		return;
	}
	if ( ! empty( $_POST['daan_updates_paused'] ) ) {
		$order->update_meta_data( DAAN_UPD_PAUSE_META, time() );
	} else {
		$order->delete_meta_data( DAAN_UPD_PAUSE_META );
	}
	$order->save_meta_data();
}, 50 );

add_action( 'admin_post_daan_upd_send', function () {
	$id  = isset( $_GET['order'] ) ? absint( $_GET['order'] ) : 0;
	$key = isset( $_GET['step'] ) ? sanitize_key( wp_unslash( $_GET['step'] ) ) : '';
	if ( ! current_user_can( 'edit_shop_orders' ) || ! check_admin_referer( 'daan_upd_send_' . $id . '_' . $key ) ) {
		wp_die( 'Not allowed.' );
	}
	$order = wc_get_order( $id );
	if ( $order && daan_upd_base_ok( $order ) ) {
		foreach ( daan_upd_steps( $order ) as $step ) {
			if ( $step[0] === $key ) {
				daan_upd_send( $order, $step, true );
			}
		}
	}
	wp_safe_redirect( $order ? $order->get_edit_order_url() : admin_url() );
	exit;
} );

/* ---------- Settings (WooCommerce > Order Automation) ---------- */

add_action( 'admin_init', function () {
	register_setting( 'daan_ot_automation', DAAN_UPD_LIMIT_OPTION, array( 'type' => 'string', 'sanitize_callback' => function ( $v ) { return '' === trim( (string) $v ) ? '9999' : (string) max( 0, (float) $v ); } ) );
	register_setting( 'daan_ot_automation', DAAN_UPD_DAYS_OPTION, array( 'type' => 'string', 'sanitize_callback' => function ( $v ) {
		$d = array_values( array_filter( array_map( 'intval', explode( ',', (string) $v ) ), function ( $x ) { return $x >= 1 && $x <= 60; } ) );
		sort( $d );
		return 3 === count( $d ) ? implode( ',', $d ) : '2,4,7';
	} ) );
	register_setting( 'daan_ot_automation', DAAN_UPD_WINTER_HOURS, array( 'type' => 'string', 'sanitize_callback' => function ( $v ) {
		$h = daan_upd_parse_hours( $v );
		if ( null === $h ) {
			add_settings_error( DAAN_UPD_WINTER_HOURS, 'daan_upd_winter_hours', 'Lihaf / Blanket mail hours not changed: enter three whole numbers in rising order (0 to 720), for example 0,24,48.' );
			$h = daan_upd_winter_hours();
		}
		return implode( ',', $h );
	} ) );
	register_setting( 'daan_ot_automation', DAAN_UPD_WINTER_HOLD, array( 'type' => 'string', 'default' => 'no', 'sanitize_callback' => function ( $v ) { return 'yes' === $v ? 'yes' : 'no'; } ) );
	foreach ( array( DAAN_UPD_RAM_START, DAAN_UPD_RAM_END ) as $opt ) {
		register_setting( 'daan_ot_automation', $opt, array( 'type' => 'string', 'sanitize_callback' => function ( $v ) { return preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? (string) $v : ''; } ) );
	}
}, 20 );

/** Rows printed inside the Order Automation form (called from the settings page). */
function daan_upd_settings_rows() {
	?>
	<h2>Donor update emails (D-042)</h2>
	<?php settings_errors( DAAN_UPD_WINTER_HOURS ); // not shown by itself on a WooCommerce submenu page ?>
	<p class="description">Only for orders completed after <?php echo esc_html( wp_date( 'j M Y, g:i A', daan_upd_live_at() ) ); ?>. Per order: "Pause updates" box on the order page. No mail ever names a distribution date.</p>
	<table class="form-table" role="presentation">
		<tr><th>Auto update limit (₹)</th><td><input type="number" min="0" step="1" style="width:110px" name="<?php echo esc_attr( DAAN_UPD_LIMIT_OPTION ); ?>" value="<?php echo esc_attr( (string) daan_upd_limit() ); ?>"> <span class="description">Orders up to this total get automatic updates; above it, use the "Send update" buttons on the order.</span></td></tr>
		<tr><th>Ration kit mail days</th><td><input type="text" style="width:110px" name="<?php echo esc_attr( DAAN_UPD_DAYS_OPTION ); ?>" value="<?php echo esc_attr( implode( ',', daan_upd_ration_days() ) ); ?>"> <span class="description">Three numbers: days after Completed for "packed", "scheduled", "delivered" (default 2,4,7).</span></td></tr>
		<tr><th>Lihaf / Blanket mail hours</th><td><input type="text" style="width:110px" name="<?php echo esc_attr( DAAN_UPD_WINTER_HOURS ); ?>" value="<?php echo esc_attr( implode( ',', daan_upd_winter_hours() ) ); ?>"> <span class="description">Three numbers in rising order: hours after Completed for "received", "ready", "delivered" (default 0,24,48). Mails go out with the hourly run. Only for orders completed from <?php echo esc_html( wp_date( 'j M Y, g:i A', daan_upd_winter_from() ) ); ?> on; earlier ones keep the ration kit days.</span></td></tr>
		<tr><th>Hold lihaf/blanket delivered mails</th><td><label><input type="checkbox" name="<?php echo esc_attr( DAAN_UPD_WINTER_HOLD ); ?>" value="yes" <?php checked( get_option( DAAN_UPD_WINTER_HOLD, 'no' ), 'yes' ); ?>> Hold</label> <span class="description">While ticked, only the automatic "delivered" mail waits; due ones go out on the next run after you untick it. The "Send update" buttons still work.</span></td></tr>
		<tr><th>Ramadan start / end</th><td><input type="date" name="<?php echo esc_attr( DAAN_UPD_RAM_START ); ?>" value="<?php echo esc_attr( (string) get_option( DAAN_UPD_RAM_START, '' ) ); ?>"> – <input type="date" name="<?php echo esc_attr( DAAN_UPD_RAM_END ); ?>" value="<?php echo esc_attr( (string) get_option( DAAN_UPD_RAM_END, '' ) ); ?>"> <span class="description">Iftar orders made between these dates get the normal 72-hour mail; outside (or while empty), the "reserved for Ramadan 2027" mail.</span></td></tr>
	</table>
	<?php
}
