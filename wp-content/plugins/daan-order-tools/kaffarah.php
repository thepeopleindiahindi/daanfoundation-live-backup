<?php
/**
 * D-093 / D-093b (owner, 2026-12-25): Kaffarah (Qasam), product 6812, as its own hidden segment.
 *
 * - One switch: option daan_kf_live ('yes' = open to everyone). While it is off, the segment works only in preview:
 *   a browser that opened ?kf_preview=<key> (key in option daan_kf_preview_key) or a test process with DAAN_KF_TEST.
 *   Preview pages are never cached. With the switch off the public site is exactly as before.
 * - Price: ₹120 × 20 meals = ₹2,400 per kaffarah, server side (kit system in daan-order-tools.php, type 'kaffarah').
 * - The cart holds a kaffarah alone.
 * - Sunday: order placed by Friday 23:59 IST → the coming Sunday (Saturday/Sunday orders → the Sunday after), and the
 *   payment must be confirmed (order Completed) by the Saturday night before it, else the Sunday after the payment.
 * - D-093b: a staff button "Is Itwar ka kaffarah bat gaya" per Sunday. The 9 PM IST run mails only batches whose button
 *   was pressed; each order once (meta _kf_delivered_on). Not pressed by 8:30 PM: Telegram + mail alert to the owner.
 *   The site never says "ada ho gaya" before the food was really given.
 *
 * @package daan-order-tools
 */

defined( 'ABSPATH' ) || exit;

const DAAN_KF_PRODUCT   = 6812;
const DAAN_KF_LIVE      = 'daan_kf_live';
const DAAN_KF_PV_KEY    = 'daan_kf_preview_key';
const DAAN_KF_PV_COOKIE = 'daan_kf_pv';
const DAAN_KF_MEAL      = 120;
const DAAN_KF_MEALS     = 20;
const DAAN_KF_PEOPLE    = 10;
const DAAN_KF_NAME      = 'Kaffarah (Qasam)';
const DAAN_KF_SUNDAY    = '_kf_sunday';
const DAAN_KF_DELIVERED = '_kf_delivered_on';
const DAAN_KF_DONE      = 'daan_kf_done_'; // + Y-m-d of the Sunday: array( given => Y-m-d, by => user id, at => time )
const DAAN_KF_TERMS     = '/kaffarah-terms/';

function daan_kf_live() {
	return 'yes' === get_option( DAAN_KF_LIVE, 'no' );
}

function daan_kf_preview() {
	if ( defined( 'DAAN_KF_TEST' ) && DAAN_KF_TEST ) {
		return true;
	}
	$key = (string) get_option( DAAN_KF_PV_KEY, '' );
	return strlen( $key ) >= 20 && isset( $_COOKIE[ DAAN_KF_PV_COOKIE ] ) && hash_equals( $key, (string) $_COOKIE[ DAAN_KF_PV_COOKIE ] );
}

/** True when the Kaffarah segment is open for this request. */
/** D-093h: food name. "non-veg biryani" once daan_kf_body=v3 (or in preview); before that the old words. */
function daan_kf_v3() {
	return 'v3' === get_option( 'daan_kf_body', '' ) || daan_kf_preview();
}
function daan_kf_food() {
	return daan_kf_v3() ? 'non-veg biryani' : 'chicken biryani';
}

function daan_kf_on() {
	return daan_kf_live() || daan_kf_preview();
}

// Preview: ?kf_preview=<key> sets the cookie (2 hours), ?kf_preview=off clears it. Preview pages are never cached.
add_action( 'init', function () {
	if ( isset( $_GET['kf_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v   = sanitize_text_field( wp_unslash( $_GET['kf_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$key = (string) get_option( DAAN_KF_PV_KEY, '' );
		if ( 'off' === $v ) {
			setcookie( DAAN_KF_PV_COOKIE, '', time() - 3600, '/', '', true, true );
			unset( $_COOKIE[ DAAN_KF_PV_COOKIE ] );
		} elseif ( strlen( $key ) >= 20 && hash_equals( $key, $v ) ) {
			setcookie( DAAN_KF_PV_COOKIE, $v, time() + 2 * HOUR_IN_SECONDS, '/', '', true, true );
			$_COOKIE[ DAAN_KF_PV_COOKIE ] = $v;
		}
	}
	if ( daan_kf_preview() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) { // preview pages (also D-093f look preview) are never cached
		do_action( 'litespeed_control_set_nocache', 'kaffarah preview' );
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
	}
}, 1 );

function daan_kf_unit() {
	return DAAN_KF_MEAL * DAAN_KF_MEALS;
}

function daan_kf_is_product_id( $id ) {
	return DAAN_KF_PRODUCT === (int) $id;
}

/** A Kaffarah (Qasam) order: made through the new segment (kit type saved at checkout). Old Fidyah & Kaffarah orders are not. */
function daan_kf_is_order( $order ) {
	$order = is_numeric( $order ) ? wc_get_order( $order ) : $order;
	return $order instanceof WC_Order && 'kaffarah' === $order->get_meta( '_daan_kit_type' );
}

/** Number of kaffarahs in an order. */
function daan_kf_qty( $order ) {
	$n = 0;
	foreach ( $order->get_items() as $item ) {
		if ( daan_kf_is_product_id( $item->get_product_id() ) ) {
			$n += (int) $item->get_quantity();
		}
	}
	return max( 0, $n );
}

/* ---- Sunday ---- */

function daan_kf_tz() {
	return new DateTimeZone( 'Asia/Kolkata' );
}

function daan_kf_day( $ts ) {
	return ( new DateTimeImmutable( '@' . (int) $ts ) )->setTimezone( daan_kf_tz() )->setTime( 0, 0 );
}

/** The Sunday for an order placed at $placed (Mon–Fri → coming Sunday; Sat → 8 days; Sun → next week). */
function daan_kf_base_sunday( $placed ) {
	$d = daan_kf_day( $placed );
	$w = (int) $d->format( 'w' ); // 0 = Sunday … 6 = Saturday
	return $d->modify( '+' . ( 6 === $w ? 8 : 7 - $w ) . ' days' );
}

/** Y-m-d of the Sunday the order is due. $paid = time the payment was confirmed (0 = not yet). */
function daan_kf_due_sunday( $placed, $paid = 0 ) {
	$s = daan_kf_base_sunday( $placed );
	if ( $paid ) {
		$sat_end = $s->modify( '-1 day' )->setTime( 23, 59, 59 );
		if ( (int) $paid > $sat_end->getTimestamp() ) {
			$p = daan_kf_day( $paid );
			$w = (int) $p->format( 'w' );
			$s = $p->modify( '+' . ( 0 === $w ? 7 : 7 - $w ) . ' days' );
		}
	}
	return $s->format( 'Y-m-d' );
}

function daan_kf_paid_at( $order ) {
	if ( ! $order->has_status( 'completed' ) ) {
		return 0;
	}
	$d = $order->get_date_completed() ? $order->get_date_completed() : $order->get_date_paid();
	return $d ? $d->getTimestamp() : time();
}

/** Due Sunday of an order (saved once the payment is confirmed; before that, the planned Sunday). */
function daan_kf_order_sunday( $order ) {
	$saved = (string) $order->get_meta( DAAN_KF_SUNDAY );
	if ( $saved && $order->has_status( 'completed' ) ) {
		return $saved;
	}
	$created = $order->get_date_created() ? $order->get_date_created()->getTimestamp() : time();
	return daan_kf_due_sunday( $created, daan_kf_paid_at( $order ) );
}

function daan_kf_date_text( $ymd ) {
	$d = DateTimeImmutable::createFromFormat( 'Y-m-d', $ymd, daan_kf_tz() );
	return $d ? $d->format( 'l, j F Y' ) : $ymd;
}

function daan_kf_today() {
	return ( new DateTimeImmutable( 'now', daan_kf_tz() ) )->format( 'Y-m-d' );
}

// Save the Sunday on the order: planned at checkout, fixed when the payment is confirmed.
add_action( 'woocommerce_checkout_order_processed', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( $order && daan_kf_is_order( $order ) ) {
		$order->update_meta_data( DAAN_KF_SUNDAY, daan_kf_order_sunday( $order ) );
		$order->save_meta_data();
	}
}, 20 );
add_action( 'woocommerce_order_status_completed', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! daan_kf_is_order( $order ) ) {
		return;
	}
	$created = $order->get_date_created() ? $order->get_date_created()->getTimestamp() : time();
	$sunday  = daan_kf_due_sunday( $created, daan_kf_paid_at( $order ) );
	if ( $sunday !== $order->get_meta( DAAN_KF_SUNDAY ) ) {
		$order->update_meta_data( DAAN_KF_SUNDAY, $sunday );
		$order->save_meta_data();
	}
	$order->add_order_note( 'Kaffarah: payment confirmed. Sunday due: ' . daan_kf_date_text( $sunday ) . '.' );
}, 5 );

/* ---- Product and cart ---- */

// Visible name "Kaffarah (Qasam)" (URL, slug and Rank Math title/meta unchanged).
add_filter( 'woocommerce_product_get_name', function ( $name, $product ) {
	return ( daan_kf_on() && daan_kf_is_product_id( $product->get_id() ) ) ? DAAN_KF_NAME : $name;
}, 20, 2 );
add_filter( 'the_title', function ( $title, $id = 0 ) {
	return ( ! is_admin() && daan_kf_on() && daan_kf_is_product_id( $id ) ) ? DAAN_KF_NAME : $title;
}, 20, 2 );

function daan_kf_mix_message() {
	return 'A kaffarah is given as a separate donation. Please complete it on its own.';
}

// The cart holds a kaffarah alone.
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( ! $ok || ! daan_kf_on() || ! WC()->cart ) {
		return $ok;
	}
	$adding_kf = daan_kf_is_product_id( $product_id );
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( daan_kf_is_product_id( $item['product_id'] ) !== $adding_kf ) {
			wc_add_notice( daan_kf_mix_message(), 'error' );
			return false;
		}
	}
	return $ok;
}, 25, 2 );

add_action( 'woocommerce_check_cart_items', function () {
	if ( ! WC()->cart ) {
		return;
	}
	$kf = 0;
	$other = 0;
	foreach ( WC()->cart->get_cart() as $item ) {
		daan_kf_is_product_id( $item['product_id'] ) ? $kf++ : $other++;
	}
	if ( $kf && ! daan_kf_on() ) {
		wc_add_notice( 'Please choose a cause from the list.', 'error' );
	} elseif ( $kf && $other ) {
		wc_add_notice( daan_kf_mix_message(), 'error' );
	}
	// Fees (for example a typed amount on another form) cannot ride along with a kaffarah.
	if ( $kf && count( WC()->cart->get_fees() ) ) {
		wc_add_notice( daan_kf_mix_message(), 'error' );
	}
}, 30 );

// Last check at order creation (any checkout): kaffarah lines only, amount = qty × ₹2,400.
add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	$kf    = 0;
	$other = 0;
	foreach ( $order->get_items( array( 'line_item', 'fee' ) ) as $item ) {
		if ( 'line_item' === $item->get_type() && daan_kf_is_product_id( $item->get_product_id() ) ) {
			$kf++;
			if ( abs( (float) $item->get_subtotal() - (int) $item->get_quantity() * daan_kf_unit() ) > 0.01 ) {
				throw new Exception( 'The amount is not correct. Each kaffarah is ₹2,400. Please update your donation.' );
			}
		} else {
			$other++;
		}
	}
	if ( $kf && ( $other || ! daan_kf_on() ) ) {
		throw new Exception( daan_kf_on() ? daan_kf_mix_message() : 'Please choose a cause from the list.' );
	}
}, 6 );

/* ---- D-093t (owner, 2026-12-25): kaffarah through our own /donate/ form, not the WooCommerce cart/checkout ---- */

/** Switch: option daan_kf_ownform = yes (or the kaffarah preview). Off = the cart and checkout as before. */
function daan_kf_own_form_on() {
	return daan_kf_on() && ( 'yes' === get_option( 'daan_kf_ownform', '' ) || daan_kf_preview() );
}

function daan_kf_clamp_qty( $n ) {
	return max( 1, min( daan_kit_max_qty( 'kaffarah' ), (int) $n ) );
}

function daan_kf_donate_url( $qty = 1 ) {
	return add_query_arg( array( 'cause' => 'kaffarah', 'qty' => daan_kf_clamp_qty( $qty ) ), home_url( '/donate/' ) );
}

/** True for ?cause=kaffarah (and the full cause name); nothing about fidya. */
function daan_kf_is_link( $raw ) {
	$key = strtolower( trim( preg_replace( '/[\s+_\-()]+/', ' ', (string) $raw ) ) );
	return in_array( $key, array( 'kaffarah', 'kaffara', 'kaffarah qasam' ), true );
}

/** The donor's optional note: plain text, no HTML, no links, 300 characters at most. */
function daan_kf_clean_note( $raw ) {
	$t = is_string( $raw ) ? mb_substr( wp_check_invalid_utf8( $raw, true ), 0, 5000, 'UTF-8' ) : '';
	$t = sanitize_textarea_field( html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ) );
	$t = preg_replace( '~(?:\b[a-z][a-z0-9+.\-]*://|\bwww\.)\S*~iu', '', $t );
	$t = preg_replace( '~(?<![@\w.\-])(?:[a-z0-9\-]+\.)+(?:com|in|org|net|info|co|io|ly|me|xyz|site|online|shop|top|link)\b(?:[/?\#]\S*)?~iu', '', $t );
	$t = preg_replace( array( '/[ \t]+/u', '/\n{3,}/' ), array( ' ', "\n\n" ), str_replace( "\r", '', (string) $t ) );
	return trim( mb_substr( trim( (string) $t ), 0, 300, 'UTF-8' ) );
}

/** Number of kaffarahs in the cart; $remove = take them out. */
function daan_kf_cart_qty( $remove = false ) {
	$n = 0;
	if ( function_exists( 'WC' ) && WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $key => $item ) {
			if ( daan_kf_is_product_id( $item['product_id'] ) ) {
				$n += (int) $item['quantity'];
				if ( $remove ) {
					WC()->cart->remove_cart_item( $key );
				}
			}
		}
	}
	return $n;
}

function daan_kf_go_own_form( $qty ) {
	nocache_headers();
	wp_safe_redirect( daan_kf_donate_url( $qty ), 302 );
	exit;
}

// Safety net 1: add-to-cart of 6812 by link or an old open page (before WooCommerce's own handler at 20).
add_action( 'wp_loaded', function () {
	// phpcs:disable WordPress.Security.NonceVerification
	if ( isset( $_REQUEST['add-to-cart'] ) && is_scalar( $_REQUEST['add-to-cart'] ) && daan_kf_is_product_id( $_REQUEST['add-to-cart'] ) && daan_kf_own_form_on() ) {
		$q = $_REQUEST['quantity'] ?? 1;
		daan_kf_go_own_form( is_scalar( $q ) ? $q : 1 );
	}
	// phpcs:enable
}, 15 );
// Safety net 2: any other add-to-cart (AJAX, Store API).
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	return ( daan_kf_is_product_id( $product_id ) && daan_kf_own_form_on() ) ? false : $ok;
}, 30, 2 );
add_action( 'woocommerce_store_api_validate_add_to_cart', function ( $product ) {
	if ( daan_kf_is_product_id( $product->get_id() ) && daan_kf_own_form_on() ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'daan_kf_own_form', 'Please use the kaffarah form.', 400 );
	}
} );
// Safety net 3: a cart that already holds a kaffarah goes to our form with the same number (paying an existing order is not touched).
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'is_checkout' ) || ! ( is_cart() || is_checkout() ) || is_wc_endpoint_url( 'order-received' ) || is_wc_endpoint_url( 'order-pay' ) || ! daan_kf_own_form_on() ) {
		return;
	}
	if ( daan_kf_cart_qty() ) {
		daan_kf_go_own_form( daan_kf_cart_qty( true ) );
	}
}, 5 );

/* ---- Mails ---- */

function daan_kf_terms_url() {
	return home_url( DAAN_KF_TERMS );
}

/** Block in the donor's order mails (placed, on-hold, completed): amount, Sunday, meals, Terms. */
add_action( 'woocommerce_email_before_order_table', function ( $order, $sent_to_admin ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order || ! daan_kf_is_order( $order ) ) {
		return;
	}
	$n      = max( 1, daan_kf_qty( $order ) );
	$sunday = daan_kf_order_sunday( $order );
	$p      = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;margin:0 0 10px;">';
	echo '<div style="border:1px solid #FED7AA;background:#FFF7ED;border-radius:8px;padding:14px 16px;margin:0 0 18px;">'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo $p . '<b>Your kaffarah:</b> ' . esc_html( $n . ' × ₹2,400 = ₹' . number_format_i18n( $n * daan_kf_unit() ) ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo $p . esc_html( '2 full meals to each of ' . ( $n * DAAN_KF_PEOPLE ) . ' people in need (' . ( $n * DAAN_KF_MEALS ) . ' meals, ' . daan_kf_food() . ').' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo $p . esc_html( ( $order->has_status( 'completed' ) ? 'Planned day: ' : 'Planned day, once your payment is confirmed by Saturday night: ' ) . daan_kf_date_text( $sunday ) . '. We will e-mail you again when your kaffarah has been given.' ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo $p . 'Please see our <a href="' . esc_url( daan_kf_terms_url() ) . '" style="color:#047857;">Kaffarah Terms</a>.</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 5, 2 );

/** D-093b message, in English only (D-112). $given = Y-m-d the food was really given (from the staff button). */
function daan_kf_done_message( $order, $given ) {
	$n     = max( 1, daan_kf_qty( $order ) );
	$d     = DateTimeImmutable::createFromFormat( 'Y-m-d', $given, daan_kf_tz() );
	$date  = $d ? $d->format( 'j F Y' ) : $given;
	$en    = 'Your kaffarah (reference number ' . $order->get_order_number() . ') was given on ' . ( $d ? $d->format( 'l' ) : '' ) . ', ' . $date . ': '
		. ( $n * DAAN_KF_PEOPLE ) . ' people in need each received 2 full meals (' . ( $n * DAAN_KF_MEALS ) . ' meals, ' . daan_kf_food() . '). May Allah accept it.';
	return array( 'Your kaffarah has been given (#' . $order->get_order_number() . ')', array( $en ) );
}

function daan_kf_done_html( $order, $lines ) {
	$p     = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;margin:0 0 14px;">';
	$h     = $p . esc_html( daan_mail_greeting( $order ) ) . '</p>';
	foreach ( $lines as $l ) {
		$h .= $p . esc_html( $l ) . '</p>';
	}
	return $h . $p . '<a href="' . esc_url( daan_kf_terms_url() ) . '" style="color:#047857;">Kaffarah Terms</a></p>' . $p . 'Team Daan Foundation</p>';
}

/** Sends the "ada ho gaya" mail once and records it. */
function daan_kf_send_done( $order, $given ) {
	if ( $order->get_meta( DAAN_KF_DELIVERED ) || ! $order->has_status( 'completed' ) || $order->get_total_refunded() > 0 || ! is_email( $order->get_billing_email() ) ) {
		return false;
	}
	list( $subject, $lines ) = daan_kf_done_message( $order, $given );
	$html    = daan_kf_done_html( $order, $lines );
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( ! wp_mail( $order->get_billing_email(), $subject, $html, $headers ) ) {
		$order->add_order_note( 'Kaffarah "ada ho gaya" e-mail failed; it will be tried again at the next 9 PM run.' );
		return false;
	}
	$order->update_meta_data( DAAN_KF_DELIVERED, $given );
	$order->save_meta_data();
	$order->add_order_note( 'Kaffarah given on ' . daan_kf_date_text( $given ) . '; "ada ho gaya" e-mail sent ' . wp_date( 'j M Y, g:i A' ) . '.' );
	$copy = wp_mail( DAAN_OT_BCC, '[Copy] #' . $order->get_order_number() . ' ' . $subject, $html, $headers );
	$order->add_order_note( $copy ? 'Copy sent to the Foundation.' : 'Copy to the Foundation failed (donor mail was sent).' );
	return true;
}

/* ---- Batches ---- */

/** D-095a: "test" / "Daan Foundation" orders are never counted or mailed. A test process may switch this off with DAAN_KF_TEST_COUNT. */
function daan_kf_excluded( $o ) {
	if ( defined( 'DAAN_KF_TEST_COUNT' ) && DAAN_KF_TEST_COUNT ) {
		return false;
	}
	return function_exists( 'daan_mis_is_test' ) && daan_mis_is_test( $o );
}

/** Completed kaffarah orders, newest first (last 120 days). */
function daan_kf_orders( $days = 120 ) {
	$ids = wc_get_orders( array(
		'limit'        => -1,
		'return'       => 'ids',
		'status'       => array( 'completed' ),
		'date_created' => '>' . ( time() - $days * DAY_IN_SECONDS ),
		'meta_key'     => '_daan_kit_type', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'   => 'kaffarah', // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	return array_filter( array_map( 'wc_get_order', $ids ) );
}

/** @return array Sunday Y-m-d => orders (completed, not refunded). */
function daan_kf_batches() {
	$out = array();
	foreach ( daan_kf_orders() as $o ) {
		if ( $o->get_total_refunded() > 0 || daan_kf_excluded( $o ) ) {
			continue;
		}
		$out[ daan_kf_order_sunday( $o ) ][] = $o;
	}
	ksort( $out );
	return $out;
}

function daan_kf_batch_count( $orders ) {
	$n = 0;
	foreach ( $orders as $o ) {
		$n += daan_kf_qty( $o );
	}
	return $n;
}

/** Due Sundays up to today with orders still waiting for their mail. */
function daan_kf_open_batches() {
	$out   = array();
	$today = daan_kf_today();
	foreach ( daan_kf_batches() as $sunday => $orders ) {
		if ( $sunday > $today ) {
			continue;
		}
		$wait = array_filter( $orders, function ( $o ) {
			return ! $o->get_meta( DAAN_KF_DELIVERED );
		} );
		if ( $wait ) {
			$out[ $sunday ] = $wait;
		}
	}
	return $out;
}

function daan_kf_done( $sunday ) {
	$d = get_option( DAAN_KF_DONE . $sunday );
	return is_array( $d ) && ! empty( $d['given'] ) ? $d : null;
}

/** 9 PM IST run: mails every pressed batch; unpressed batches wait. */
function daan_kf_run_9pm() {
	$sent = 0;
	foreach ( daan_kf_open_batches() as $sunday => $orders ) {
		$done = daan_kf_done( $sunday );
		if ( ! $done ) {
			continue;
		}
		foreach ( $orders as $o ) {
			$sent += daan_kf_send_done( $o, $done['given'] ) ? 1 : 0;
		}
	}
	update_option( 'daan_kf_last_9pm', array( 'at' => time(), 'sent' => $sent ), false );
	return $sent;
}

/** 8:30 PM IST run: owner alert for every due batch whose button was not pressed. */
function daan_kf_run_830pm() {
	$late = array();
	foreach ( daan_kf_open_batches() as $sunday => $orders ) {
		if ( ! daan_kf_done( $sunday ) ) {
			$late[ $sunday ] = daan_kf_batch_count( $orders );
		}
	}
	if ( ! $late ) {
		return 0;
	}
	$lines = array();
	foreach ( $late as $s => $n ) {
		$lines[] = daan_kf_date_text( $s ) . ': ' . $n . ' kaffarah = ' . ( $n * DAAN_KF_MEALS ) . ' meals';
	}
	$text = "Kaffarah: \"Is Itwar ka kaffarah bat gaya\" button abhi tak nahi dabaya gaya. Koi mail nahi jayega jab tak button na dabe.\n" . implode( "\n", $lines );
	if ( function_exists( 'daan_al_say' ) ) {
		daan_al_say( esc_html( $text ) );
	}
	wp_mail( DAAN_OT_ALERT_TO, 'Kaffarah: button not pressed', '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;">' . nl2br( esc_html( $text ) ) . '<br><a href="' . esc_url( admin_url( 'admin.php?page=daan-kaffarah' ) ) . '">Open the Kaffarah page</a></p>', array( 'Content-Type: text/html; charset=UTF-8' ) );
	return count( $late );
}

/** Next time today/tomorrow at H:M IST, as a timestamp. */
function daan_kf_next_at( $h, $m ) {
	$now = new DateTimeImmutable( 'now', daan_kf_tz() );
	$t   = $now->setTime( $h, $m );
	return ( $t <= $now ? $t->modify( '+1 day' ) : $t )->getTimestamp();
}

add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'daan_kf_9pm' ) ) {
		wp_schedule_event( daan_kf_next_at( 21, 0 ), 'daily', 'daan_kf_9pm' );
	}
	if ( ! wp_next_scheduled( 'daan_kf_830pm' ) ) {
		wp_schedule_event( daan_kf_next_at( 20, 30 ), 'daily', 'daan_kf_830pm' );
	}
} );
add_action( 'daan_kf_9pm', 'daan_kf_run_9pm' );
add_action( 'daan_kf_830pm', 'daan_kf_run_830pm' );

/* ---- D-093c (owner, 2026-12-25): Saturday kaffarah count on Telegram. Counts and order numbers only. ---- */

/** Tomorrow's batch when $today is Saturday: paid (Completed, due that Sunday) and unpaid (on-hold/pending, planned for it). */
function daan_kf_sat_count( $sunday ) {
	$paid   = array();
	$unpaid = array();
	$ids    = wc_get_orders( array(
		'limit'        => -1,
		'return'       => 'ids',
		'status'       => array( 'completed', 'on-hold', 'pending', 'processing' ),
		'date_created' => '>' . ( time() - 60 * DAY_IN_SECONDS ),
		'meta_key'     => '_daan_kit_type', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'   => 'kaffarah', // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	foreach ( array_filter( array_map( 'wc_get_order', $ids ) ) as $o ) {
		if ( $o->get_total_refunded() > 0 || daan_kf_excluded( $o ) ) {
			continue;
		}
		if ( $o->has_status( 'completed' ) ) {
			if ( daan_kf_order_sunday( $o ) === $sunday ) {
				$paid[] = $o;
			}
		} elseif ( daan_kf_base_sunday( $o->get_date_created()->getTimestamp() )->format( 'Y-m-d' ) === $sunday ) {
			$unpaid[] = $o;
		}
	}
	return array( 'paid' => $paid, 'unpaid' => $unpaid, 'n' => daan_kf_batch_count( $paid ) );
}

function daan_kf_nums( $orders ) {
	return implode( ', ', array_map( function ( $o ) {
		return '#' . $o->get_order_number();
	}, $orders ) );
}

/** The Telegram text (plain; escaped by the caller). $final = Saturday-night line. */
function daan_kf_sat_text( $sunday, $c, $final = false ) {
	$d    = DateTimeImmutable::createFromFormat( 'Y-m-d', $sunday, daan_kf_tz() );
	$date = $d ? $d->format( 'j F' ) : $sunday;
	$k    = count( $c['paid'] );
	$p    = count( $c['unpaid'] );
	if ( ! $k && ! $p ) {
		return ( $final ? 'Final ginti: ' : '' ) . 'Kal kaffarah: 0 order';
	}
	$n    = (int) $c['n'];
	$text = ( $final ? 'Final ginti: ' : '' ) . 'Kal Itwar ' . $date . ' kaffarah: ' . $k . ' order paid (' . $n . ' kaffarah) = ' . ( $n * DAAN_KF_PEOPLE ) . ' log, ' . ( $n * DAAN_KF_MEALS ) . ' diet (' . daan_kf_food() . '). Payment baaki: ' . $p . ' order.';
	if ( $k ) {
		$text .= "\nPaid: " . daan_kf_nums( $c['paid'] );
	}
	if ( $p ) {
		$text .= "\nBaaki: " . daan_kf_nums( $c['unpaid'] );
	}
	return $text;
}

function daan_kf_sat_sig( $c ) {
	return count( $c['paid'] ) . '|' . (int) $c['n'] . '|' . count( $c['unpaid'] );
}

/** Tomorrow's Sunday if today (IST) is Saturday, else ''. */
function daan_kf_sat_sunday() {
	$d = daan_kf_day( time() );
	return 6 === (int) $d->format( 'w' ) ? $d->modify( '+1 day' )->format( 'Y-m-d' ) : '';
}

/** Block for the 9 AM summary (Saturdays, segment live). */
function daan_kf_morning_block() {
	$sunday = daan_kf_sat_sunday();
	if ( '' === $sunday || ! daan_kf_live() ) {
		return '';
	}
	$c = daan_kf_sat_count( $sunday );
	update_option( 'daan_kf_sat_sig_' . $sunday, daan_kf_sat_sig( $c ), false );
	return '🍛 ' . esc_html( daan_kf_sat_text( $sunday, $c ) );
}
add_filter( 'daan_al_morning_extra', function ( $extra ) {
	$b = daan_kf_morning_block();
	return '' === $b ? $extra : trim( $extra . "\n\n" . $b );
} );

/** Saturday ~10 PM IST: final line, only if the count changed since the morning. Returns the text sent or ''. */
function daan_kf_run_10pm( $force_sunday = '' ) {
	$sunday = '' !== $force_sunday ? $force_sunday : daan_kf_sat_sunday();
	if ( '' === $sunday || ( '' === $force_sunday && ! daan_kf_live() ) ) {
		return '';
	}
	$c = daan_kf_sat_count( $sunday );
	if ( daan_kf_sat_sig( $c ) === (string) get_option( 'daan_kf_sat_sig_' . $sunday, '' ) ) {
		return '';
	}
	update_option( 'daan_kf_sat_sig_' . $sunday, daan_kf_sat_sig( $c ), false );
	$text = daan_kf_sat_text( $sunday, $c, true );
	if ( function_exists( 'daan_al_say' ) ) {
		daan_al_say( '🍛 ' . esc_html( $text ) );
	}
	return $text;
}
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'daan_kf_10pm' ) ) {
		wp_schedule_event( daan_kf_next_at( 22, 0 ), 'daily', 'daan_kf_10pm' );
	}
} );
add_action( 'daan_kf_10pm', function () {
	daan_kf_run_10pm();
} );

/* ---- D-113 (owner, 2026-12-30): Saturday 10 AM IST, the donor's "scheduled for tomorrow" mail. ---- */

const DAAN_KF_SAT_MAIL  = '_kf_sat_mail';     // order meta: the Sunday (Y-m-d) this mail was sent for
const DAAN_KF_SAT_STATE = 'daan_kf_sat_mail'; // option: array( sunday => Y-m-d, pending => order ids still to mail, at, sent )

/** @return array( subject, html ). $sunday = Y-m-d, the day after the mail goes. */
function daan_kf_sat_message( $order, $sunday ) {
	$no   = $order->get_order_number();
	$n    = max( 1, daan_kf_qty( $order ) );
	$d    = DateTimeImmutable::createFromFormat( 'Y-m-d', $sunday, daan_kf_tz() );
	$date = $d ? $d->format( 'j F Y' ) : $sunday;
	$wa   = 'https://wa.me/' . ( defined( 'DAAN_WHATSAPP_NUMBER' ) ? DAAN_WHATSAPP_NUMBER : '919528206525' );
	$font = 'font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;';
	$p    = '<p style="' . $font . 'margin:0 0 14px;">';
	$b    = '<p style="' . $font . 'margin:0 0 10px;">';
	$html = $p . esc_html( daan_mail_greeting( $order ) ) . '</p>'
		. $p . esc_html( 'Thank you for trusting us with your kaffarah. We are writing to let you know that it is scheduled for tomorrow, Sunday, ' . $date . '.' ) . '</p>'
		. '<div style="border:1px solid #FED7AA;background:#FFF7ED;border-radius:8px;padding:14px 16px;margin:0 0 18px;">'
		. $b . '<b>Your kaffarah</b></p>'
		. $b . '<b>Reference number:</b> ' . esc_html( $no ) . '</p>'
		. $b . '<b>Number of kaffarah:</b> ' . $n . '</p>'
		. '<p style="' . $font . 'margin:0;"><b>Tomorrow&#039;s plan:</b> ' . esc_html( '2 full meals each for ' . ( $n * DAAN_KF_PEOPLE ) . ' people in need (' . ( $n * DAAN_KF_MEALS ) . ' meals, ' . daan_kf_food() . ')' ) . '</p></div>'
		. $p . 'Our team will cook the meals and give them to people in need. You do not need to do anything more.</p>'
		. $p . 'Once your kaffarah has been given, we will send you another e-mail to confirm it. If weather, supply or any other reason changes the day, we will tell you by e-mail.</p>'
		. $p . 'If you have a question or need to correct any detail, please reply to this e-mail today, or message us on WhatsApp: <a href="' . esc_url( $wa ) . '" style="color:#047857;">WhatsApp us</a>.</p>'
		. $p . 'May Allah accept it from you.</p>'
		. $p . '<a href="' . esc_url( daan_kf_terms_url() ) . '" style="color:#047857;">Kaffarah Terms</a></p>' . $p . 'Team Daan Foundation</p>';
	return array( 'Your kaffarah is scheduled for tomorrow, Sunday (#' . $no . ')', $html );
}

/** True when nothing is left to do for this order (sent now, or not to be mailed); false when sending failed. */
function daan_kf_send_sat( $order, $sunday, &$sent ) {
	if ( $sunday === $order->get_meta( DAAN_KF_SAT_MAIL ) || $order->get_meta( DAAN_KF_DELIVERED ) || ! is_email( $order->get_billing_email() ) ) {
		return true;
	}
	list( $subject, $html ) = daan_kf_sat_message( $order, $sunday );
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	if ( ! wp_mail( $order->get_billing_email(), $subject, $html, $headers ) ) {
		$order->add_order_note( 'Kaffarah "scheduled for tomorrow" e-mail failed; it is tried again every hour until 8 PM today.' );
		return false;
	}
	$order->update_meta_data( DAAN_KF_SAT_MAIL, $sunday );
	$order->save_meta_data();
	++$sent;
	$order->add_order_note( 'Kaffarah "scheduled for tomorrow" e-mail sent for ' . daan_kf_date_text( $sunday ) . '.' );
	$copy = wp_mail( DAAN_OT_BCC, '[Copy] #' . $order->get_order_number() . ' ' . $subject, $html, $headers );
	$order->add_order_note( $copy ? 'Copy sent to the Foundation.' : 'Copy to the Foundation failed (donor mail was sent).' );
	return true;
}

/**
 * Saturday 10:00 AM to 8:00 PM IST only. The first run of a Saturday fixes the list (paid, due tomorrow); later runs that day
 * only retry what failed, so a payment confirmed after it gets no extra mail. $now is for tests. Returns the number sent.
 */
function daan_kf_run_10am( $now = 0 ) {
	global $wpdb;
	$now = $now ? (int) $now : time();
	$t   = ( new DateTimeImmutable( '@' . $now ) )->setTimezone( daan_kf_tz() );
	if ( ! daan_kf_live() || '6' !== $t->format( 'w' ) || $t < $t->setTime( 10, 0 ) || $t > $t->setTime( 20, 0 ) ) {
		return 0;
	}
	if ( ! $wpdb->get_var( "SELECT GET_LOCK('daan_kf_10am', 0)" ) ) { // phpcs:ignore WordPress.DB -- two runs at once must not mail twice
		return 0;
	}
	$sent = 0;
	try {
		$sunday = $t->modify( '+1 day' )->format( 'Y-m-d' );
		$paid   = array();
		foreach ( daan_kf_sat_count( $sunday )['paid'] as $o ) {
			$paid[ $o->get_id() ] = $o;
		}
		wp_cache_delete( DAAN_KF_SAT_STATE, 'options' );
		$state = get_option( DAAN_KF_SAT_STATE );
		if ( ! is_array( $state ) || ( $state['sunday'] ?? '' ) !== $sunday ) {
			$state = array( 'sunday' => $sunday, 'pending' => array_keys( $paid ), 'at' => $now, 'sent' => 0 );
		}
		if ( ! $state['pending'] ) {
			update_option( DAAN_KF_SAT_STATE, $state, false );
			return 0;
		}
		// The retry is booked before sending, so a run that breaks off is also continued; it is removed when all is sent.
		$retry = $now + HOUR_IN_SECONDS;
		$book  = $retry <= $t->setTime( 20, 0 )->getTimestamp();
		if ( $book ) {
			wp_schedule_single_event( $retry, 'daan_kf_10am' );
		}
		update_option( DAAN_KF_SAT_STATE, $state, false );
		foreach ( $state['pending'] as $i => $id ) {
			if ( ! isset( $paid[ $id ] ) || daan_kf_send_sat( $paid[ $id ], $sunday, $sent ) ) {
				unset( $state['pending'][ $i ] );
				update_option( DAAN_KF_SAT_STATE, $state, false );
			}
		}
		$state['sent'] += $sent;
		update_option( DAAN_KF_SAT_STATE, $state, false );
		if ( $book && ! $state['pending'] ) {
			wp_unschedule_event( $retry, 'daan_kf_10am' );
		}
	} finally {
		$wpdb->query( "SELECT RELEASE_LOCK('daan_kf_10am')" ); // phpcs:ignore WordPress.DB
	}
	return $sent;
}
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'daan_kf_10am' ) ) {
		wp_schedule_event( daan_kf_next_at( 10, 0 ), 'daily', 'daan_kf_10am' );
	}
} );
add_action( 'daan_kf_10am', function () {
	daan_kf_run_10am();
} );

/* ---- Admin: WooCommerce > Kaffarah ---- */

add_action( 'admin_menu', function () {
	add_submenu_page( 'woocommerce', 'Kaffarah', 'Kaffarah', 'manage_woocommerce', 'daan-kaffarah', 'daan_kf_admin_page' );
} );

add_action( 'admin_post_daan_kf_done', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		wp_die( 'Not allowed.' );
	}
	$sunday = sanitize_text_field( wp_unslash( $_POST['sunday'] ?? '' ) );
	check_admin_referer( 'daan_kf_done_' . $sunday );
	$given = sanitize_text_field( wp_unslash( $_POST['given'] ?? '' ) );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $sunday ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $given ) || $given > daan_kf_today() ) {
		wp_die( 'Wrong date. The day the food was given cannot be in the future.' );
	}
	update_option( DAAN_KF_DONE . $sunday, array( 'given' => $given, 'by' => get_current_user_id(), 'at' => time() ), false );
	wp_safe_redirect( admin_url( 'admin.php?page=daan-kaffarah&done=1' ) );
	exit;
} );

add_action( 'admin_post_daan_kf_settings', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'daan_kf_settings' );
	update_option( DAAN_KF_LIVE, empty( $_POST['live'] ) ? 'no' : 'yes', true );
	if ( ! empty( $_POST['new_key'] ) ) {
		update_option( DAAN_KF_PV_KEY, wp_generate_password( 32, false, false ), false );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=daan-kaffarah&saved=1' ) );
	exit;
} );

function daan_kf_admin_page() {
	$batches = daan_kf_batches();
	$today   = daan_kf_today();
	$now_d   = daan_kf_day( time() );
	$coming  = $now_d->modify( '+' . ( ( 7 - (int) $now_d->format( 'w' ) ) % 7 ) . ' days' )->format( 'Y-m-d' ); // today if Sunday
	echo '<div class="wrap"><h1>Kaffarah (Qasam)</h1>';
	if ( ! empty( $_GET['done'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>Saved. The "ada ho gaya" e-mails go out at the next 9 PM run.</p></div>';
	}
	$this_week = $batches[ $coming ] ?? array();
	$n         = daan_kf_batch_count( $this_week );
	echo '<h2>This Sunday (' . esc_html( daan_kf_date_text( $coming ) ) . '): ' . (int) $n . ' kaffarahs = ' . (int) ( $n * DAAN_KF_MEALS ) . ' meals = ' . (int) ( $n * DAAN_KF_PEOPLE ) . ' people</h2>';
	echo '<p>Only donations with payment confirmed (Completed) are counted. Orders placed by Friday 11:59 PM and confirmed by Saturday night belong to the coming Sunday.</p>';
	echo '<table class="widefat striped" style="max-width:900px"><thead><tr><th>Sunday</th><th>Kaffarahs</th><th>Meals</th><th>Orders</th><th>Status</th><th></th></tr></thead><tbody>';
	if ( ! $batches ) {
		echo '<tr><td colspan="6">No kaffarah donations yet.</td></tr>';
	}
	foreach ( array_reverse( $batches, true ) as $sunday => $orders ) {
		$c     = daan_kf_batch_count( $orders );
		$done  = daan_kf_done( $sunday );
		$sent  = count( array_filter( $orders, function ( $o ) {
			return (bool) $o->get_meta( DAAN_KF_DELIVERED );
		} ) );
		$links = implode( ', ', array_map( function ( $o ) {
			return '<a href="' . esc_url( $o->get_edit_order_url() ) . '">#' . esc_html( $o->get_order_number() ) . '</a>';
		}, $orders ) );
		echo '<tr><td>' . esc_html( daan_kf_date_text( $sunday ) ) . '</td><td>' . (int) $c . '</td><td>' . (int) ( $c * DAAN_KF_MEALS ) . '</td><td>' . $links . '</td><td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo $done ? esc_html( 'Given on ' . daan_kf_date_text( $done['given'] ) . '; e-mails sent ' . $sent . '/' . count( $orders ) ) : ( $sunday <= $today ? '<b style="color:#B3261E">Not marked as given</b>' : 'Coming' ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '</td><td>';
		if ( ! $done && $sunday <= $today ) {
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" onsubmit="return confirm(\'Kya is Itwar ka kaffarah sach me bat gaya? Iske baad donors ko mail jayegi.\');">';
			wp_nonce_field( 'daan_kf_done_' . $sunday );
			echo '<input type="hidden" name="action" value="daan_kf_done"><input type="hidden" name="sunday" value="' . esc_attr( $sunday ) . '">';
			echo '<label>Given on <input type="date" name="given" value="' . esc_attr( $today ) . '" max="' . esc_attr( $today ) . '"></label> ';
			echo '<button class="button button-primary">Is Itwar ka kaffarah bat gaya</button></form>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	$last = get_option( 'daan_kf_last_9pm' );
	echo '<p>9 PM run: next ' . esc_html( wp_date( 'j M Y, g:i A', (int) wp_next_scheduled( 'daan_kf_9pm' ) ) ) . ( is_array( $last ) ? esc_html( '; last ' . wp_date( 'j M Y, g:i A', $last['at'] ) . ', ' . $last['sent'] . ' sent' ) : '' ) . '. If the button is not pressed by 8:30 PM, the owner gets an alert and no mail goes out.</p>';
	echo '<p>Searches sent to /kaffarah/: ' . (int) get_option( 'daan_kf_search_hits', 0 ) . '</p>';
	if ( current_user_can( 'manage_options' ) ) {
		echo '<h2>Settings</h2><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		wp_nonce_field( 'daan_kf_settings' );
		echo '<input type="hidden" name="action" value="daan_kf_settings">';
		echo '<p><label><input type="checkbox" name="live" value="1" ' . checked( daan_kf_live(), true, false ) . '> Kaffarah segment open (untick to close it again)</label></p>';
		echo '<p><label><input type="checkbox" name="new_key" value="1"> New preview key</label></p>';
		submit_button( 'Save' );
		echo '</form>';
	}
	echo '</div>';
}

// Order page: Sunday due.
add_action( 'add_meta_boxes', function () {
	$screen = function_exists( 'wc_get_page_screen_id' ) ? wc_get_page_screen_id( 'shop-order' ) : 'shop_order';
	add_meta_box( 'daan-kaffarah', 'Kaffarah', function ( $post_or_order ) {
		$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
		if ( ! $order || ! daan_kf_is_order( $order ) ) {
			echo '<p>Not a kaffarah donation.</p>';
			return;
		}
		$n = daan_kf_qty( $order );
		echo '<p><b>Sunday due:</b> ' . esc_html( daan_kf_date_text( daan_kf_order_sunday( $order ) ) ) . '</p>';
		echo '<p>' . (int) $n . ' kaffarah = ' . (int) ( $n * DAAN_KF_MEALS ) . ' meals, ' . (int) ( $n * DAAN_KF_PEOPLE ) . ' people</p>';
		$d = $order->get_meta( DAAN_KF_DELIVERED );
		echo '<p>' . ( $d ? esc_html( 'Given on ' . daan_kf_date_text( $d ) . ', e-mail sent.' ) : 'Not given yet.' ) . '</p>';
	}, $screen, 'side', 'high' );
} );
