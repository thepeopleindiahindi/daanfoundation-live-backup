<?php
/**
 * Plugin Name: Daan Alerts (Telegram + Google Sheet)
 * Description: Sends each new donation to the team's Telegram group with buttons, a ready WhatsApp text and a row in the Google Sheet. Rollback: deactivate this plugin; donations and e-mails keep working.
 * Version: 1.1.0
 * Requires Plugins: woocommerce
 *
 * This plugin decides nothing itself. State, allowed buttons and actions come from upi-qr-payment
 * (upq_actions_allowed / upq_run_action); reminders, auto-cancel and donor e-mails stay where they are.
 * Every message and sheet row is rebuilt from the live order, so an old button cannot undo a newer decision.
 *
 * wp-config.php only (never git or chat): DAAN_SHEET_URL, DAAN_SHEET_SECRET, DAAN_TG_BOT_TOKEN.
 * A part whose constants are missing stays off. Never sent out: PAN, address, UTR, screenshot, order notes.
 * The WhatsApp button of a paid donation carries the donor's own receipt link (theme: daan_receipt_url).
 */

defined( 'ABSPATH' ) || exit;

const DAAN_AL_SINCE        = 'daan_al_since';  // only donations created after this moment
const DAAN_AL_CHAT         = 'daan_al_chat';   // the one Telegram group
const DAAN_AL_WINDOW       = 'daan_al_window'; // until when /start may store the group
const DAAN_AL_MSGS         = '_daan_al_msgs';  // order meta: message id => hash of what it shows
const DAAN_AL_SHEET        = '_daan_al_sheet'; // order meta: hash of the last row sent
const DAAN_AL_RECEIPT      = '_daan_al_receipt_at'; // order meta: last "Send receipt again"
const DAAN_AL_RECEIPT_GAP  = 10 * MINUTE_IN_SECONDS;
const DAAN_AL_EXPIRY       = 30 * DAY_IN_SECONDS;
const DAAN_AL_CANCEL_AFTER = 7 * DAY_IN_SECONDS; // the Cancel button appears after this

register_activation_hook( __FILE__, function () {
	add_option( DAAN_AL_SINCE, time(), '', false );
} );
register_deactivation_hook( __FILE__, function () {
	if ( function_exists( 'as_unschedule_all_actions' ) ) {
		as_unschedule_all_actions( 'daan_al_sync' );
		as_unschedule_all_actions( 'daan_al_unpaid' );
	}
} );

/** An error here must never break a donation, an e-mail or a page. */
function daan_al_safe( $fn ) {
	return function ( ...$args ) use ( $fn ) {
		try {
			$fn( ...$args );
		} catch ( Throwable $e ) {
			error_log( 'daan-alerts: ' . $e->getMessage() . ' at line ' . $e->getLine() ); // phpcs:ignore
		}
	};
}

/** A wp-config.php value; '' when it is missing or still the "...-YAHAN" placeholder. */
function daan_al_const( $name ) {
	$v = defined( $name ) ? trim( (string) constant( $name ) ) : '';
	return '-YAHAN' === substr( $v, -6 ) ? '' : $v;
}

function daan_al_h( $s ) {
	return htmlspecialchars( html_entity_decode( (string) $s, ENT_QUOTES, 'UTF-8' ), ENT_NOQUOTES, 'UTF-8' );
}

function daan_al_in_scope( $order ) {
	$since = (int) get_option( DAAN_AL_SINCE, 0 );
	return $order instanceof WC_Order && 'shop_order' === $order->get_type() && $since && $order->get_date_created()
		&& $order->get_date_created()->getTimestamp() >= $since
		&& in_array( $order->get_status(), array( 'on-hold', 'processing', 'completed', 'cancelled', 'refunded', 'failed' ), true );
}

/* ---- What an order looks like ---- */

function daan_al_name( $order ) {
	return trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
}

/** 10-digit Indian mobile, or ''. */
function daan_al_phone( $order ) {
	$p = substr( preg_replace( '/\D+/', '', (string) $order->get_billing_phone() ), -10 );
	return preg_match( '/^[6-9]\d{9}$/', $p ) ? $p : '';
}

function daan_al_amount( $order ) {
	$n = (float) $order->get_total();
	return '₹' . number_format_i18n( $n, floor( $n ) === $n ? 0 : 2 );
}

/** Cause with the quantity: "Ration Kit × 2". */
function daan_al_cause( $order ) {
	$out = array();
	foreach ( $order->get_items( array( 'line_item', 'fee' ) ) as $item ) {
		$name  = trim( preg_replace( '/^Donation\s*[—–-]\s*/u', '', html_entity_decode( $item->get_name(), ENT_QUOTES, 'UTF-8' ) ) );
		$meals = (int) $item->get_meta( 'Meals' );
		$qty   = 'line_item' === $item->get_type() ? (int) $item->get_quantity() : 0;
		$out[] = $name . ( $meals ? ' (' . $meals . ' meals)' : ( $qty > 1 ? ' × ' . $qty : '' ) );
	}
	return $out ? implode( ', ', $out ) : 'Donation';
}

/** One status text for Telegram and the sheet. */
function daan_al_status( $order ) {
	switch ( $order->get_status() ) {
		case 'completed':
			return 'Payment received';
		case 'on-hold':
			return $order->get_meta( '_upq_pay_not_received_at' ) ? 'Payment not received' : 'Payment pending';
		case 'cancelled':
			return $order->get_meta( '_daan_auto_cancelled_at' ) ? 'Cancelled automatically (no payment)' : 'Cancelled';
	}
	return ucfirst( $order->get_status() );
}

/** Ready WhatsApp text for the current state; a person presses Send. */
function daan_al_whatsapp_url( $order ) {
	$phone = daan_al_phone( $order );
	$no    = '#' . $order->get_order_number();
	$what  = daan_al_amount( $order ) . ' for ' . daan_al_cause( $order );
	$text  = array(
		'Payment pending'      => 'thank you for your donation request ' . $no . ' of ' . $what . '. We are checking your payment and will confirm soon.',
		'Payment not received' => 'you made a donation request ' . $no . ' of ' . $what . ' on our website. We have not received the payment yet. If you have already paid, please send us the payment screenshot or UTR here.',
		'Payment received'     => 'we have received your payment of ' . $what . ' (donation ' . $no . '). Thank you. Your donation will be used for this cause. Your receipt has been sent to your email.',
	);
	$status = daan_al_status( $order );
	$link   = $order->has_status( 'completed' ) && function_exists( 'daan_receipt_url' ) ? (string) daan_receipt_url( $order ) : '';
	if ( '' !== $link ) { // only a paid donation gets the link
		$text['Payment received'] = str_replace( ' Your receipt has been sent to your email.', "\n\nYour receipt: " . $link . "\nWe have also sent it to your email.", $text['Payment received'] );
	}
	if ( '' === $phone || ! isset( $text[ $status ] ) ) {
		return '';
	}
	$name = trim( $order->get_billing_first_name() ) ?: 'Donor';
	return 'https://wa.me/91' . $phone . '?text=' . rawurlencode( 'Hello ' . $name . ', ' . $text[ $status ] . "\n\nDaan Foundation\nhttps://daanfoundation.in/" );
}

/** Buttons allowed now: upi-qr-payment decides; Cancel only after 7 days, Not received only once. */
function daan_al_allowed( $order ) {
	if ( ! function_exists( 'upq_actions_allowed' ) ) {
		return array();
	}
	$since = (int) $order->get_meta( '_upq_hold_since' );
	$list  = upq_actions_allowed( $order, $since && time() >= $since + DAAN_AL_CANCEL_AFTER ? 'warning' : '' );
	return $order->get_meta( '_upq_pay_not_received_at' ) ? array_values( array_diff( $list, array( 'pay_no' ) ) ) : $list;
}

/** 'hold' / 'resume' for the "delivered" e-mail of a paid lihaf or blanket, '' when nothing is left to hold. */
function daan_al_hold_button( $order ) {
	if ( ! function_exists( 'daan_upd_is_winter' ) || ! $order->has_status( 'completed' ) || ! daan_upd_is_winter( $order ) || $order->get_meta( DAAN_UPD_STEP_META . '3' ) ) {
		return '';
	}
	return $order->get_meta( DAAN_UPD_PAUSE_META ) ? 'resume' : 'hold';
}

/** Sends WooCommerce's own "Completed order" e-mail (with the receipt) once more. Status, timers and donor updates are not touched. Call it inside the order's lock. */
function daan_al_send_receipt( $order, $who ) {
	if ( ! $order->has_status( 'completed' ) ) {
		return 'Not sent: this donation is not marked as received.';
	}
	$next = (int) $order->get_meta( DAAN_AL_RECEIPT ) + DAAN_AL_RECEIPT_GAP;
	if ( time() < $next ) {
		return 'Not sent: this was already done in the last 10 minutes. Try again after ' . wp_date( 'g:i A', $next + 59 ) . '.';
	}
	$mail = null;
	foreach ( WC()->mailer()->get_emails() as $e ) {
		if ( 'customer_completed_order' === $e->id ) {
			$mail = $e;
		}
	}
	if ( ! $mail || ! $mail->is_enabled() || ! is_email( $order->get_billing_email() ) ) {
		return 'Failed: the receipt e-mail is switched off or the donor\'s address is not valid. Nothing was sent.';
	}
	$order->update_meta_data( DAAN_AL_RECEIPT, time() );
	$order->save_meta_data();
	$ok  = false;
	$got = function ( $sent, $email_id ) use ( &$ok ) {
		if ( 'customer_completed_order' === $email_id ) {
			$ok = (bool) $sent;
		}
	};
	add_action( 'woocommerce_email_sent', $got, 99, 2 );
	try {
		$mail->trigger( $order->get_id(), $order );
	} catch ( Throwable $e ) {
		$ok = false;
		error_log( 'daan-alerts: receipt e-mail: ' . $e->getMessage() ); // phpcs:ignore
	}
	remove_action( 'woocommerce_email_sent', $got, 99 );
	$order->add_order_note( 'Receipt e-mail ' . ( $ok ? 'sent again' : 'could NOT be sent again' ) . ' via ' . $who . '.' );
	if ( $ok ) {
		return '✅ Receipt sent again to the donor\'s e-mail.';
	}
	// The theme (mail-reliability.php) queues a failed order mail and tries it again.
	$now   = wc_get_order( $order->get_id() );
	$retry = $now && defined( 'DAAN_MAIL_QUEUE_META' ) && ! empty( ( (array) $now->get_meta( DAAN_MAIL_QUEUE_META ) )['customer_completed_order'] );
	return '❌ Failed: the receipt e-mail could not be sent now. ' . ( $retry ? 'The website will try it again by itself.' : 'Please check the order notes on the website.' );
}

/* ---- Buttons: order id, action, expiry, signature (Telegram allows 64 bytes) ---- */

/** code => [ action, label, question ]. An upper-case code asks "are you sure?"; the lower-case one acts. */
function daan_al_actions() {
	return array(
		'k' => array( 'pay_ok', '✅ Payment received', 'Is the money in the bank / UPI app? The donor gets the confirmation e-mail.' ),
		'n' => array( 'pay_no', '❌ Not received', 'The donor gets one e-mail, and the donation is cancelled after 24 hours.' ),
		'c' => array( 'cancel', '🚫 Cancel donation', 'Cancel this donation?' ),
		's' => array( 'receipt', '📧 Send receipt again', 'The donor gets the receipt e-mail one more time. Are you sure?' ),
		'h' => array( 'hold', '⏸ Hold donor e-mails', '' ),
		'r' => array( 'resume', '▶️ Resume donor e-mails', '' ),
		'b' => array( 'back', '↩️ Back', '' ),
		'o' => array( 'open', 'Open', '' ),
	);
}

function daan_al_sig( $payload ) {
	return substr( hash_hmac( 'sha256', 'daan-al|' . $payload, wp_salt( 'auth' ) ), 0, 16 );
}

function daan_al_button( $order, $code, $label = '' ) {
	$p = $order->get_id() . '.' . $code . '.' . ( time() + DAAN_AL_EXPIRY );
	return array(
		'text'          => $label ?: daan_al_actions()[ strtolower( $code ) ][1],
		'callback_data' => $p . '.' . daan_al_sig( $p ),
	);
}

/** @return array|null [ order id, code ] */
function daan_al_parse( $data ) {
	if ( ! preg_match( '/^((\d+)\.([kncshrboKNCS])\.(\d+))\.([a-f0-9]{16})$/', (string) $data, $m )
		|| ! hash_equals( daan_al_sig( $m[1] ), $m[5] ) || (int) $m[4] < time() ) {
		return null;
	}
	return array( (int) $m[2], $m[3] );
}

/** Message text and buttons from the live order. $ask = code whose confirmation is open. */
function daan_al_card( $order, $ask = '' ) {
	$defs   = daan_al_actions();
	$status = daan_al_status( $order );
	$icons  = array( 'Payment pending' => '🆕', 'Payment not received' => '⏳', 'Payment received' => '✅' );
	$phone  = daan_al_phone( $order );
	$lines  = array(
		( $icons[ $status ] ?? '⛔' ) . ' <b>Donation #' . daan_al_h( $order->get_order_number() ) . '</b> · <b>' . daan_al_h( daan_al_amount( $order ) ) . '</b>',
		daan_al_h( daan_al_cause( $order ) ),
		daan_al_h( daan_al_name( $order ) ) . ( $phone ? ' · +91' . $phone : '' ),
		daan_al_h( $order->get_payment_method_title() ) . ' · ' . daan_al_h( wp_date( 'j M, g:i A', $order->get_date_created()->getTimestamp() ) ),
		'<b>' . daan_al_h( $status ) . '</b>',
	);
	$last = $order->get_meta( '_upq_last_action' );
	if ( is_array( $last ) && ! empty( $last['by'] ) ) {
		$lines[] = 'By ' . daan_al_h( $last['by'] ) . ', ' . daan_al_h( wp_date( 'j M, g:i A', (int) $last['at'] ) );
	}
	$allowed = daan_al_allowed( $order );
	if ( $order->has_status( 'completed' ) ) {
		$allowed[] = 'receipt';
	}
	if ( $ask && in_array( $defs[ $ask ][0], $allowed, true ) ) {
		$lines[] = "\n❓ " . daan_al_h( $defs[ $ask ][2] );
		return array(
			'text' => implode( "\n", $lines ),
			'rows' => array( array( daan_al_button( $order, $ask, 'Yes: ' . $defs[ $ask ][1] ) ), array( daan_al_button( $order, 'b' ) ) ),
		);
	}
	$row = array();
	foreach ( array( 'k', 'n', 'c', 's' ) as $code ) {
		if ( in_array( $defs[ $code ][0], $allowed, true ) ) {
			$row[] = daan_al_button( $order, strtoupper( $code ) );
		}
	}
	$rows = array_chunk( $row, 2 );
	$hold = daan_al_hold_button( $order );
	if ( $hold ) {
		$lines[] = 'hold' === $hold ? 'The "delivered" e-mail goes to the donor automatically.' : '⏸ Donor e-mails are on hold.';
		$rows[]  = array( daan_al_button( $order, 'hold' === $hold ? 'h' : 'r' ) );
	}
	$wa = daan_al_whatsapp_url( $order );
	if ( $wa ) {
		$rows[] = array( array( 'text' => '💬 WhatsApp: ' . $status, 'url' => $wa ) );
	}
	return array( 'text' => implode( "\n", $lines ), 'rows' => $rows );
}

/** Changes only when something a person can see changes (button expiry times are left out). */
function daan_al_card_hash( $card ) {
	$b = array();
	foreach ( $card['rows'] as $row ) {
		foreach ( $row as $x ) {
			$b[] = $x['text'] . ( $x['url'] ?? '' );
		}
	}
	return md5( $card['text'] . '|' . implode( '|', $b ) );
}

/* ---- Telegram ---- */

function daan_al_chat() {
	return (string) get_option( DAAN_AL_CHAT, '' );
}

function daan_al_tg_on() {
	return '' !== daan_al_const( 'DAAN_TG_BOT_TOKEN' );
}

/** Proves that a webhook call comes from Telegram. If the salts in wp-config.php change, press "Connect the bot" again. */
function daan_al_hook_secret() {
	return hash_hmac( 'sha256', 'daan-al-hook', wp_salt( 'auth' ) );
}

/** @return array Telegram's answer; 'ok' => false with a description when it failed. The token never reaches a log. */
function daan_al_tg( $method, $params = array() ) {
	$r = wp_remote_post( 'https://api.telegram.org/bot' . daan_al_const( 'DAAN_TG_BOT_TOKEN' ) . '/' . $method, array(
		'timeout' => 8,
		'headers' => array( 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( (object) $params ),
	) );
	if ( is_wp_error( $r ) ) {
		return array( 'ok' => false, 'description' => 'connection failed' );
	}
	$j   = json_decode( wp_remote_retrieve_body( $r ), true );
	$j   = is_array( $j ) ? $j : array( 'ok' => false, 'description' => 'http ' . wp_remote_retrieve_response_code( $r ) );
	$new = (string) ( $j['parameters']['migrate_to_chat_id'] ?? '' );
	if ( '' !== $new && isset( $params['chat_id'] ) && $new !== (string) $params['chat_id'] && daan_al_chat() === (string) $params['chat_id'] ) {
		update_option( DAAN_AL_CHAT, $new, false ); // the group became a supergroup
		return daan_al_tg( $method, array( 'chat_id' => $new ) + $params );
	}
	return $j;
}

function daan_al_message( $text, $rows ) {
	return array(
		'chat_id'                  => daan_al_chat(),
		'text'                     => $text,
		'parse_mode'               => 'HTML',
		'disable_web_page_preview' => true,
		'reply_markup'             => array( 'inline_keyboard' => $rows ),
	);
}

function daan_al_say( $text, $rows = array() ) {
	if ( ! daan_al_tg_on() || '' === daan_al_chat() ) {
		return array( 'ok' => false, 'description' => 'not set up' );
	}
	return daan_al_tg( 'sendMessage', daan_al_message( $text, $rows ) );
}

function daan_al_edit( $message_id, $card ) {
	return daan_al_tg( 'editMessageText', array( 'message_id' => (int) $message_id ) + daan_al_message( $card['text'], $card['rows'] ) );
}

function daan_al_msgs( $order ) {
	$m = $order->get_meta( DAAN_AL_MSGS );
	return is_array( $m ) ? $m : array();
}

function daan_al_save_msgs( $order, $msgs ) {
	$order->update_meta_data( DAAN_AL_MSGS, array_slice( $msgs, -5, null, true ) );
	$order->save_meta_data();
}

/** Sends the donation once, or redraws every message that shows it. True = nothing left to do. */
function daan_al_sync_telegram( $order, $force_new = false ) {
	if ( ! daan_al_tg_on() || '' === daan_al_chat() ) {
		return true;
	}
	$card = daan_al_card( $order );
	$hash = daan_al_card_hash( $card );
	$msgs = daan_al_msgs( $order );
	$was  = $msgs;
	$ok   = true;
	foreach ( $was as $id => $old ) {
		if ( $old === $hash || ! $id ) { // id 0 = sent once, later deleted by somebody
			continue;
		}
		$r   = daan_al_edit( $id, $card );
		$why = strtolower( (string) ( $r['description'] ?? '' ) );
		if ( ! empty( $r['ok'] ) || false !== strpos( $why, 'not modified' ) ) {
			$msgs[ $id ] = $hash;
		} elseif ( preg_match( '/message to edit not found|message can\'t be edited/', $why ) ) {
			unset( $msgs[ $id ] );
			$msgs = $msgs ?: array( 0 => $hash );
		} else {
			$ok = false;
		}
	}
	if ( ! $msgs || $force_new ) {
		$r = daan_al_say( $card['text'], $card['rows'] );
		if ( ! empty( $r['ok'] ) ) {
			unset( $msgs[0] );
			$msgs[ (int) $r['result']['message_id'] ] = $hash;
		} else {
			$ok = false;
		}
	}
	if ( $msgs !== $was ) {
		daan_al_save_msgs( $order, $msgs );
	}
	return $ok;
}

/* ---- Google Sheet ---- */

function daan_al_sheet_on() {
	return '' !== daan_al_const( 'DAAN_SHEET_URL' ) && '' !== daan_al_const( 'DAAN_SHEET_SECRET' );
}

/** @return string 'ok' or a short reason without donor data. */
function daan_al_sheet_post( $row ) {
	$r = wp_remote_post( daan_al_const( 'DAAN_SHEET_URL' ), array(
		'timeout'     => 12,
		'redirection' => 0,
		'headers'     => array( 'Content-Type' => 'application/json' ),
		'body'        => wp_json_encode( array( 'secret' => daan_al_const( 'DAAN_SHEET_SECRET' ) ) + $row ),
	) );
	// Apps Script runs the POST, then redirects to its answer, which must be read with GET.
	$next = is_wp_error( $r ) ? '' : (string) wp_remote_retrieve_header( $r, 'location' );
	if ( 'script.googleusercontent.com' === wp_parse_url( $next, PHP_URL_HOST ) ) {
		$r = wp_remote_get( $next, array( 'timeout' => 12 ) );
	}
	if ( is_wp_error( $r ) ) {
		return 'connection failed';
	}
	$code = (int) wp_remote_retrieve_response_code( $r );
	$body = trim( (string) wp_remote_retrieve_body( $r ) );
	if ( 200 !== $code ) {
		return 'http ' . $code;
	}
	$known = array( 'ok' => 'ok', 'forbidden' => 'wrong secret', 'error bad request' => 'bad request', 'error busy' => 'busy' );
	return $known[ $body ] ?? 'unexpected answer';
}

function daan_al_sheet_row( $order ) {
	$phone = daan_al_phone( $order );
	return array(
		'type'   => 'donation',
		'id'     => (string) $order->get_order_number(),
		'name'   => daan_al_name( $order ),
		'phone'  => $phone ? '+91' . $phone : '',
		'email'  => (string) $order->get_billing_email(),
		'cause'  => daan_al_cause( $order ),
		'amount' => daan_al_amount( $order ),
		'method' => (string) $order->get_payment_method_title(),
		'status' => daan_al_status( $order ),
	);
}

/** E-1222-E: sheet off or a failed send: one warning a day in the Telegram group (no donor data). */
function daan_al_sheet_warn() {
	if ( get_transient( 'daan_al_sheet_warned' ) ) {
		return;
	}
	if ( ! empty( daan_al_say( '⚠️ Google Sheet me entry nahi ja rahi' )['ok'] ) ) {
		set_transient( 'daan_al_sheet_warned', 1, DAY_IN_SECONDS );
	}
}

function daan_al_sync_sheet( $order ) {
	if ( ! daan_al_sheet_on() ) {
		daan_al_sheet_warn();
		return true;
	}
	$row  = daan_al_sheet_row( $order );
	$hash = md5( wp_json_encode( $row ) );
	if ( $hash === $order->get_meta( DAAN_AL_SHEET ) ) {
		return true;
	}
	if ( 'ok' !== daan_al_sheet_post( $row ) ) {
		daan_al_sheet_warn();
		return false;
	}
	$order->update_meta_data( DAAN_AL_SHEET, $hash );
	$order->save_meta_data();
	return true;
}

/* ---- One sync for both, from the live order ---- */

function daan_al_lock( $name ) {
	global $wpdb;
	return 1 === (int) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 20)', $wpdb->prefix . 'daan_al_' . $name ) );
}

function daan_al_unlock( $name ) {
	global $wpdb;
	$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $wpdb->prefix . 'daan_al_' . $name ) );
}

function daan_al_sync( $order_id, $attempt = 1, $force_new = false ) {
	$tg    = false;
	$sheet = false;
	if ( daan_al_lock( 's' . $order_id ) ) {
		try {
			$order = wc_get_order( $order_id ); // read inside the lock
			if ( ! daan_al_in_scope( $order ) ) {
				return;
			}
			$tg    = daan_al_sync_telegram( $order, $force_new );
			$sheet = daan_al_sync_sheet( $order );
		} finally {
			daan_al_unlock( 's' . $order_id );
		}
	}
	if ( $tg && $sheet ) {
		return;
	}
	if ( $attempt < 3 && function_exists( 'as_schedule_single_action' ) ) {
		as_schedule_single_action( time() + 120 * $attempt, 'daan_al_sync', array( (int) $order_id, $attempt + 1 ), 'daan-alerts' );
		return;
	}
	daan_al_problem( $order_id, $tg, $sheet );
}
add_action( 'daan_al_sync', daan_al_safe( 'daan_al_sync' ), 10, 2 );

/** Three failed tries: at most one alert a day for each part. */
function daan_al_problem( $order_id, $tg, $sheet ) {
	foreach ( array( 'Telegram' => $tg, 'Google Sheet' => $sheet ) as $part => $ok ) {
		$key = 'daan_al_alerted_' . md5( $part );
		if ( $ok || get_transient( $key ) ) {
			continue;
		}
		set_transient( $key, 1, DAY_IN_SECONDS );
		$text = $part . ' update failed 3 times (donation #' . (int) $order_id . '). The website and donations are not affected.';
		if ( 'Telegram' === $part || empty( daan_al_say( '⚠️ ' . $text )['ok'] ) ) {
			wp_mail( defined( 'DAAN_OT_ALERT_TO' ) ? DAAN_OT_ALERT_TO : get_option( 'admin_email' ), 'Donation alerts: ' . $part . ' update failed', $text );
		}
	}
}

/** With an id: remember it. Without: return the remembered ids and forget them. */
function daan_al_queue( $order_id = 0 ) {
	static $ids = array();
	if ( $order_id ) {
		$ids[ (int) $order_id ] = 1;
		return array();
	}
	$out = array_keys( $ids );
	$ids = array();
	return $out;
}

// /donate/ creates orders with wc_create_order, so only the status hooks see every donation.
add_action( 'woocommerce_order_status_changed', daan_al_safe( 'daan_al_queue' ), 99, 1 );
add_action( 'woocommerce_order_status_on-hold', daan_al_safe( 'daan_al_queue' ), 99, 1 );
add_action( 'upq_state_changed', daan_al_safe( function ( $order ) {
	daan_al_queue( $order->get_id() );
} ), 99, 1 );

// Sent after the visitor has the answer, so checkout does not wait for Telegram or Google.
add_action( 'shutdown', daan_al_safe( function () {
	$ids = daan_al_queue();
	if ( ! $ids ) {
		return;
	}
	ignore_user_abort( true );
	if ( function_exists( 'litespeed_finish_request' ) ) {
		litespeed_finish_request();
	} elseif ( function_exists( 'fastcgi_finish_request' ) ) {
		fastcgi_finish_request();
	}
	foreach ( $ids as $id ) {
		daan_al_sync( $id );
	}
} ), 100, 0 );

/* ---- Webhook: button presses and commands ---- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'daan-alerts/v1', '/hook', array(
		'methods'             => 'POST',
		'permission_callback' => function ( $req ) {
			return daan_al_tg_on() && hash_equals( daan_al_hook_secret(), (string) $req->get_header( 'x_telegram_bot_api_secret_token' ) );
		},
		'callback'            => function ( $req ) {
			nocache_headers();
			daan_al_safe( 'daan_al_update' )( (array) $req->get_json_params() );
			return new WP_REST_Response( array( 'ok' => true ), 200 ); // always 200, or Telegram repeats the update
		},
	) );
} );

/** Still in the group? Asked at most every 5 minutes per person. */
function daan_al_is_member( $user_id ) {
	$key = 'daan_al_m_' . (int) $user_id;
	if ( get_transient( $key ) ) {
		return true;
	}
	$r  = daan_al_tg( 'getChatMember', array( 'chat_id' => daan_al_chat(), 'user_id' => (int) $user_id ) );
	$m  = $r['result'] ?? array();
	$st = $m['status'] ?? '';
	$ok = in_array( $st, array( 'creator', 'administrator', 'member' ), true ) || ( 'restricted' === $st && ! empty( $m['is_member'] ) );
	if ( $ok ) {
		set_transient( $key, 1, 5 * MINUTE_IN_SECONDS );
	}
	return $ok;
}

function daan_al_update( $u ) {
	if ( isset( $u['callback_query'] ) ) {
		$q     = $u['callback_query'];
		$reply = 'Something went wrong. Please open the donation on the website.';
		try {
			$reply = daan_al_press( $q );
		} finally {
			daan_al_tg( 'answerCallbackQuery', array(
				'callback_query_id' => (string) ( $q['id'] ?? '' ),
				'text'              => mb_substr( $reply, 0, 190 ),
				'show_alert'        => mb_strlen( $reply ) > 60,
			) );
		}
		return;
	}
	$m    = $u['message'] ?? array();
	$chat = (string) ( $m['chat']['id'] ?? '' );
	if ( ! empty( $m['migrate_to_chat_id'] ) && '' !== $chat && $chat === daan_al_chat() ) {
		update_option( DAAN_AL_CHAT, (string) $m['migrate_to_chat_id'], false );
		return;
	}
	if ( ! preg_match( '#^/([a-z]+)(?:@\w+)?(?:\s+(.*))?$#s', trim( (string) ( $m['text'] ?? '' ) ), $c ) ) {
		return;
	}
	if ( 'start' === $c[1] && time() < (int) get_option( DAAN_AL_WINDOW, 0 ) && in_array( $m['chat']['type'] ?? '', array( 'group', 'supergroup' ), true ) ) {
		update_option( DAAN_AL_CHAT, $chat, false );
		delete_option( DAAN_AL_WINDOW );
		daan_al_say( '✅ This group will now get the donation alerts. Every member can press every button. Send /help for the commands.' );
		return;
	}
	if ( '' === $chat || $chat !== daan_al_chat() ) {
		return; // another group or a private chat: no answer
	}
	daan_al_command( $c[1], trim( $c[2] ?? '' ) );
}

/** One button press. Returns the short text Telegram shows to the person who pressed. */
function daan_al_press( $q ) {
	$p    = daan_al_parse( $q['data'] ?? '' );
	$chat = (string) ( $q['message']['chat']['id'] ?? '' );
	if ( ! $p || '' === $chat || $chat !== daan_al_chat() ) {
		return 'This button is no longer valid. Nothing was changed.';
	}
	if ( ! daan_al_is_member( $q['from']['id'] ?? 0 ) ) {
		return 'Only members of the group can do this.';
	}
	list( $id, $code ) = $p;
	$order = wc_get_order( $id );
	if ( ! daan_al_in_scope( $order ) ) {
		return 'Donation not found.';
	}
	$action = daan_al_actions()[ strtolower( $code ) ][0];

	if ( 'open' === $action ) {
		daan_al_sync( $id, 1, true );
		return '';
	}
	if ( 'back' === $action || ctype_upper( $code ) ) {
		$mid  = (int) $q['message']['message_id'];
		$ask  = 'back' === $action ? '' : strtolower( $code );
		$card = daan_al_card( $order, $ask );
		daan_al_edit( $mid, $card );
		$msgs         = daan_al_msgs( $order ); // a stored hash that differs makes the next sync redraw the message
		$msgs[ $mid ] = daan_al_card_hash( $card );
		daan_al_save_msgs( $order, $msgs );
		return '';
	}

	$name = trim( sanitize_text_field( ( $q['from']['first_name'] ?? '' ) . ' ' . ( $q['from']['last_name'] ?? '' ) ) );
	$who  = 'Telegram, ' . ( $name ?: 'member' );
	if ( ! daan_al_lock( 'a' . $id ) ) {
		return 'Someone else is working on this donation. Please try again.';
	}
	try {
		$order = wc_get_order( $id ); // read again inside the lock
		if ( in_array( $action, array( 'hold', 'resume' ), true ) ) {
			$reply = 'No change: this is already done.';
			if ( daan_al_hold_button( $order ) === $action ) {
				'hold' === $action ? $order->update_meta_data( DAAN_UPD_PAUSE_META, time() ) : $order->delete_meta_data( DAAN_UPD_PAUSE_META );
				$order->save_meta_data();
				$order->add_order_note( ( 'hold' === $action ? 'Donor update e-mails put on hold' : 'Donor update e-mails resumed' ) . ' via ' . $who . '.' );
				$reply = 'hold' === $action ? 'Donor e-mails are on hold.' : 'Donor e-mails will continue.';
			}
		} elseif ( 'receipt' === $action ) {
			$reply = daan_al_send_receipt( $order, $who );
		} else {
			$reply = in_array( $action, daan_al_allowed( $order ), true ) ? upq_run_action( $order, $action, $who )[1] : upq_already_text( $order );
		}
	} finally {
		daan_al_unlock( 'a' . $id );
	}
	daan_al_queue( $id ); // redraw after the answer
	return $reply;
}

/* ---- Commands and the daily summary ---- */

function daan_al_orders( $statuses, $args = array() ) {
	$orders = wc_get_orders( $args + array(
		'type'         => 'shop_order',
		'status'       => $statuses,
		'limit'        => -1,
		'orderby'      => 'date',
		'order'        => 'ASC',
		'date_created' => '>=' . (int) get_option( DAAN_AL_SINCE, time() ),
	) );
	// D-095a / E-1225-G: in-house test orders are never counted.
	return function_exists( 'daan_is_test_order' ) ? array_values( array_filter( $orders, function ( $o ) {
		return ! daan_is_test_order( $o );
	} ) ) : $orders;
}

function daan_al_sum( $orders ) {
	$sum = 0;
	foreach ( $orders as $o ) {
		$sum += (float) $o->get_total();
	}
	return '₹' . number_format_i18n( $sum );
}

/** @return array [ text, rows ] */
function daan_al_pending_message( $title ) {
	$orders = daan_al_orders( array( 'wc-on-hold' ) );
	if ( ! $orders ) {
		return array( $title . "\nNo donation is waiting for a payment check.", array() );
	}
	$rows = array();
	foreach ( array_slice( $orders, 0, 20 ) as $o ) {
		$rows[] = array( daan_al_button( $o, 'o', '#' . $o->get_order_number() . ' · ' . daan_al_amount( $o ) . ' · ' . trim( $o->get_billing_first_name() ) ) );
	}
	$text = $title . "\n<b>" . count( $orders ) . '</b> waiting for a payment check, total <b>' . daan_al_sum( $orders ) . '</b>. Tap one to open it.';
	return array( $text . ( count( $orders ) > 20 ? "\nThe 20 oldest are shown." : '' ), $rows );
}

function daan_al_today_text() {
	$start = ( new DateTime( 'today', new DateTimeZone( 'Asia/Kolkata' ) ) )->getTimestamp();
	$from  = max( $start, (int) get_option( DAAN_AL_SINCE, time() ) );
	$new   = daan_al_orders( array( 'wc-on-hold', 'wc-completed', 'wc-cancelled', 'wc-refunded' ), array( 'date_created' => '>=' . $from ) );
	$paid  = daan_al_orders( array( 'wc-completed' ), array( 'date_completed' => '>=' . $start ) );
	return "📅 <b>Today</b>\nNew: <b>" . count( $new ) . '</b> (' . daan_al_sum( $new ) . ")\nPayment received: <b>" . count( $paid ) . '</b> (' . daan_al_sum( $paid ) . ')';
}

function daan_al_command( $cmd, $arg ) {
	if ( 'pending' === $cmd ) {
		daan_al_say( ...daan_al_pending_message( '⏳ <b>Pending donations</b>' ) );
	} elseif ( 'today' === $cmd ) {
		daan_al_say( daan_al_today_text() );
	} elseif ( 'order' === $cmd ) {
		$o = wc_get_order( absint( ltrim( $arg, '#' ) ) );
		if ( daan_al_in_scope( $o ) ) {
			daan_al_sync( $o->get_id(), 1, true );
		} else {
			daan_al_say( 'Donation not found, or it is older than these alerts.' );
		}
	} elseif ( in_array( $cmd, array( 'help', 'start' ), true ) ) {
		daan_al_say( "/pending – donations waiting for a payment check\n/today – today's numbers\n/order 123 – open one donation" );
	}
}

// Same moment as the 9 AM digest e-mail; that e-mail and its auto-cancel counting are not touched.
add_action( 'daan_pending_digest', daan_al_safe( function () {
	$m     = daan_al_pending_message( '☀️ <b>Daily summary</b>' );
	$extra = (string) apply_filters( 'daan_al_morning_extra', '' ); // D-093c: Saturday kaffarah count (daan-order-tools/kaffarah.php)
	if ( '' !== $extra ) {
		$m[0] .= "\n\n" . $extra;
	}
	daan_al_say( ...$m );
} ), 20, 0 );

/* ---- WooCommerce > Donation Alerts ---- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Donation Alerts', 'Donation Alerts', 'manage_options', 'daan-alerts', 'daan_al_page' );
}, 99 );

function daan_al_page() {
	$note = get_transient( 'daan_al_note' );
	delete_transient( 'daan_al_note' );
	$state = array(
		'Telegram token in wp-config.php'    => daan_al_tg_on(),
		'Telegram group connected'           => '' !== daan_al_chat(),
		'Google Sheet keys in wp-config.php' => daan_al_sheet_on(),
	);
	$buttons = array(
		'webhook'    => '1. Connect the bot to this website',
		'window'     => '2. Let /start connect a group (15 minutes)',
		'test_tg'    => '3. Send a test message to the group',
		'test_sheet' => '4. Check the Google Sheet connection',
	);
	echo '<div class="wrap"><h1>Donation Alerts</h1>';
	if ( $note ) {
		echo '<div class="notice notice-info"><p>' . esc_html( $note ) . '</p></div>';
	}
	echo '<p>Only donations made after ' . esc_html( wp_date( 'j M Y, g:i A', (int) get_option( DAAN_AL_SINCE ) ) ) . ' are sent.</p><table class="form-table">';
	foreach ( $state as $label => $yes ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . ( $yes ? '✅ Yes' : '❌ No' ) . '</td></tr>';
	}
	echo '</table>';
	foreach ( $buttons as $do => $label ) {
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="margin:0 0 10px"><input type="hidden" name="action" value="daan_al"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
		wp_nonce_field( 'daan_al' );
		echo '<button class="button">' . esc_html( $label ) . '</button></form>';
	}
	echo '</div>';
}

add_action( 'admin_post_daan_al', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'daan_al' ) ) {
		wp_die( 'Not allowed.', '', array( 'response' => 403 ) );
	}
	$do  = sanitize_key( $_POST['do'] ?? '' );
	$msg = '';
	if ( in_array( $do, array( 'webhook', 'window', 'test_tg' ), true ) && ! daan_al_tg_on() ) {
		$msg = 'The Telegram token is missing in wp-config.php.';
	} elseif ( 'webhook' === $do ) {
		$r   = daan_al_tg( 'setWebhook', array(
			'url'                  => rest_url( 'daan-alerts/v1/hook' ),
			'secret_token'         => daan_al_hook_secret(),
			'allowed_updates'      => array( 'message', 'callback_query' ),
			'drop_pending_updates' => true,
		) );
		$msg = ! empty( $r['ok'] ) ? 'The bot is connected to this website.' : 'Not connected: ' . ( $r['description'] ?? 'unknown error' );
	} elseif ( 'window' === $do ) {
		update_option( DAAN_AL_WINDOW, time() + 15 * MINUTE_IN_SECONDS, false );
		$msg = 'Now send /start in the Telegram group within 15 minutes.';
	} elseif ( 'test_tg' === $do ) {
		$r   = daan_al_say( '👋 Test message from daanfoundation.in' );
		$msg = ! empty( $r['ok'] ) ? 'Test message sent.' : 'Not sent: ' . ( $r['description'] ?? 'unknown error' );
	} elseif ( 'test_sheet' === $do ) {
		// No id and no known type: the right secret answers "bad request" and writes no row; a wrong one is refused.
		$r   = daan_al_sheet_on() ? daan_al_sheet_post( array( 'type' => 'check' ) ) : 'the keys are missing in wp-config.php';
		// The script does not know the type "check": with the right secret it answers "bad request" (a wrong one: "forbidden").
		$msg = in_array( $r, array( 'ok', 'bad request' ), true ) ? 'ok: the Google Sheet is connected.' : 'Not connected: ' . $r;
	}
	set_transient( 'daan_al_note', $msg, 60 );
	wp_safe_redirect( admin_url( 'admin.php?page=daan-alerts' ) );
	exit;
} );

/* ---- D-088: "Someone tried to donate" (20 minutes, no payment), with one WhatsApp reminder by hand ---- */

const DAAN_AL_UNPAID_AFTER = 20 * MINUTE_IN_SECONDS;
const DAAN_AL_UNPAID_META  = '_daan_al_unpaid_at'; // order meta: the alert was sent (max once)
const DAAN_AL_WA_META      = '_daan_al_wa_at';     // order meta: the WhatsApp reminder was opened

/** Started on /donate/, still waiting, nobody has reported or checked a payment. */
function daan_al_unpaid_due( $order ) {
	return daan_al_in_scope( $order ) && $order->has_status( array( 'pending', 'on-hold' ) )
		&& 'custom_form' === $order->get_meta( '_daan_donation_type' )
		&& ! $order->get_meta( '_daan_utr' ) && ! $order->get_meta( '_upq_pay_not_received_at' ) && ! $order->get_meta( '_upq_last_action' )
		&& ! $order->get_meta( DAAN_AL_UNPAID_META );
}

add_action( 'woocommerce_order_status_on-hold', daan_al_safe( function ( $order_id ) {
	$args = array( (int) $order_id, 1 );
	if ( function_exists( 'as_schedule_single_action' ) && ! as_has_scheduled_action( 'daan_al_unpaid', $args, 'daan-alerts' ) ) {
		as_schedule_single_action( time() + DAAN_AL_UNPAID_AFTER, 'daan_al_unpaid', $args, 'daan-alerts' );
	}
} ), 100, 1 );

function daan_al_wa_link( $order ) {
	$p = $order->get_id() . '.' . ( time() + DAAN_AL_EXPIRY );
	return add_query_arg( 'k', $p . '.' . daan_al_sig( 'wa|' . $p ), rest_url( 'daan-alerts/v1/wa' ) );
}

/** The ready text for the donor; a team member presses Send in WhatsApp. */
function daan_al_unpaid_wa_url( $order ) {
	$phone = daan_al_phone( $order );
	if ( '' === $phone ) {
		return '';
	}
	$n    = (float) $order->get_total();
	$name = trim( $order->get_billing_first_name() );
	// D-112: donor messages are in simple English.
	$text = 'Hello' . ( '' !== $name ? ' ' . $name : '' ) . ', this is Daan Foundation. You started a donation of ₹' . number_format_i18n( $n, floor( $n ) === $n ? 0 : 2 )
		. ' for ' . daan_al_cause( $order ) . ' on our website, but the payment was not completed. If you would like to complete it, here is the link: ' . $order->get_checkout_order_received_url()
		. "\nIf you had any difficulty, please tell us here and we will help.\nThank you,\nDaan Foundation";
	return 'https://wa.me/91' . $phone . '?text=' . rawurlencode( $text );
}

function daan_al_unpaid( $order_id, $attempt = 1 ) {
	if ( ! daan_al_tg_on() || '' === daan_al_chat() || ! daan_al_lock( 'u' . $order_id ) ) {
		return;
	}
	$ok = true;
	try {
		$order = wc_get_order( $order_id ); // read inside the lock
		if ( ! daan_al_unpaid_due( $order ) ) {
			return;
		}
		$phone = daan_al_phone( $order );
		$text  = "⏳ <b>Someone tried to donate</b>\n"
			. daan_al_h( trim( $order->get_billing_first_name() ) ?: 'Donor' ) . ' · <b>' . daan_al_h( daan_al_amount( $order ) ) . '</b> · ' . daan_al_h( daan_al_cause( $order ) ) . "\n"
			. 'Started ' . daan_al_h( wp_date( 'j M, g:i A', $order->get_date_created()->getTimestamp() ) ) . ( $phone ? ' · phone ending ' . substr( $phone, -4 ) : '' ) . "\n"
			. "No payment yet after 20 minutes.\n"
			. '<a href="' . esc_url( $order->get_edit_order_url() ) . '">Donation #' . daan_al_h( $order->get_order_number() ) . '</a>';
		$rows  = $phone ? array( array( array( 'text' => '💬 WhatsApp', 'url' => daan_al_wa_link( $order ) ) ) ) : array();
		$ok    = ! empty( daan_al_say( $text, $rows )['ok'] );
		if ( $ok ) {
			$order->update_meta_data( DAAN_AL_UNPAID_META, time() );
			$order->save_meta_data();
		}
	} finally {
		daan_al_unlock( 'u' . $order_id );
	}
	if ( ! $ok && $attempt < 3 && function_exists( 'as_schedule_single_action' ) ) {
		as_schedule_single_action( time() + 300, 'daan_al_unpaid', array( (int) $order_id, $attempt + 1 ), 'daan-alerts' );
	}
}
add_action( 'daan_al_unpaid', daan_al_safe( 'daan_al_unpaid' ), 10, 2 );

/** WhatsApp button: first open writes an order note and opens WhatsApp; later opens warn first. */
function daan_al_wa_open() {
	nocache_headers();
	$k = sanitize_text_field( wp_unslash( $_GET['k'] ?? '' ) );
	if ( ! preg_match( '/^((\d+)\.(\d+))\.([a-f0-9]{16})$/', $k, $m ) || ! hash_equals( daan_al_sig( 'wa|' . $m[1] ), $m[4] ) || (int) $m[3] < time() ) {
		daan_al_wa_page( 'This link is not valid any more.', 403 );
	}
	$order = wc_get_order( (int) $m[2] );
	$url   = $order ? daan_al_unpaid_wa_url( $order ) : '';
	if ( '' === $url ) {
		daan_al_wa_page( 'No valid mobile number for this donation.', 404 );
	}
	$was = (int) $order->get_meta( DAAN_AL_WA_META );
	if ( ! $was ) {
		$order->update_meta_data( DAAN_AL_WA_META, time() );
		$order->save_meta_data();
		$order->add_order_note( 'WhatsApp reminder opened' );
		status_header( 302 );
		header( 'Location: ' . $url ); // wa.me; wp_redirect() would drop the %0A line breaks of the text
		exit;
	}
	daan_al_wa_page( '<p>⚠️ A WhatsApp reminder for this donation was already opened on ' . esc_html( wp_date( 'j M, g:i A', $was ) ) . '. Please do not send the message again.</p><p><a href="' . esc_url( $url ) . '">Open WhatsApp anyway</a></p>', 200 );
}
function daan_al_wa_page( $html, $code ) {
	status_header( $code );
	header( 'Content-Type: text/html; charset=utf-8' );
	echo '<!DOCTYPE html><meta name="viewport" content="width=device-width"><meta name="robots" content="noindex"><body style="font:16px sans-serif;padding:24px">' . wp_kses_post( $html ) . '</body>'; // phpcs:ignore
	exit;
}
add_action( 'rest_api_init', function () {
	register_rest_route( 'daan-alerts/v1', '/wa', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true', // the signed k decides
		'callback'            => 'daan_al_wa_open',
	) );
} );
