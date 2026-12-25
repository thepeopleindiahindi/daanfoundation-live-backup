<?php
/**
 * D-095a / E-1225-G (owner, 2026-12-25, PERMANENT): in-house test orders.
 *
 * An order is a TEST order if: the billing e-mail is one of DAAN_TEST_EMAILS, or the billing
 * name / company is "Daan Foundation" (any case or spacing), or the name, company or e-mail contains "test".
 * TEST orders are left out of every donation report and count (MIS, Saturday kaffarah count, Step N,
 * daily Telegram summary). New ones get meta _daan_test_order=yes and an order note.
 * Auto-clean (only when option daan_test_clean = on): a daily job moves TEST orders older than 3 days to
 * the WooCommerce trash (never a permanent delete). An order with a UTR or transaction id is never trashed:
 * the owner gets a Telegram alert instead (once per order).
 */

defined( 'ABSPATH' ) || exit;

define( 'DAAN_TEST_EMAILS', array( 'daanfoundationindia@gmail.com', 'qurbanieasy@gmail.com', 'arksuri@gmail.com', 'thepeoplehindi@gmail.com' ) );

function daan_is_test_order( $o ) {
	if ( ! $o instanceof WC_Order ) {
		return false;
	}
	if ( 'yes' === $o->get_meta( '_daan_test_order' ) ) {
		return true;
	}
	$email = strtolower( trim( (string) $o->get_billing_email() ) );
	if ( in_array( $email, DAAN_TEST_EMAILS, true ) ) {
		return true;
	}
	$first = (string) $o->get_billing_first_name();
	$last  = (string) $o->get_billing_last_name();
	$comp  = (string) $o->get_billing_company();
	foreach ( array( $first, $last, $comp, $email ) as $f ) {
		if ( false !== stripos( $f, 'test' ) ) {
			return true;
		}
	}
	$norm = function ( $x ) {
		return strtolower( trim( preg_replace( '/\s+/u', ' ', $x ) ) );
	};
	return 'daan foundation' === $norm( $first . ' ' . $last ) || 'daan foundation' === $norm( $comp );
}

/** True if the order carries a real payment reference (UTR or transaction id). */
function daan_test_has_payref( $o ) {
	return '' !== trim( (string) $o->get_meta( '_daan_utr' ) ) || '' !== trim( (string) $o->get_transaction_id() );
}

function daan_test_mark( $o ) {
	if ( ! $o instanceof WC_Order || 'yes' === $o->get_meta( '_daan_test_order' ) || ! daan_is_test_order( $o ) ) {
		return;
	}
	$o->update_meta_data( '_daan_test_order', 'yes' );
	$o->add_order_note( 'Test order (in-house email/name) – not a donation' );
	$o->save();
}

add_action( 'woocommerce_checkout_order_processed', function ( $id ) {
	daan_test_mark( wc_get_order( $id ) );
}, 20 );
add_action( 'woocommerce_store_api_checkout_order_processed', 'daan_test_mark', 20 );
// /donate/ creates orders with wc_create_order (no checkout hooks): mark them when their status is set.
add_action( 'woocommerce_order_status_changed', function ( $id ) {
	daan_test_mark( wc_get_order( $id ) );
}, 20 );

/** Daily auto-clean. Returns [ trashed ids, held ids ]. */
function daan_test_clean( $dry = false ) {
	$done = array();
	$held = array();
	if ( ! $dry && 'on' !== get_option( 'daan_test_clean', '' ) ) {
		return array( $done, $held );
	}
	$orders = wc_get_orders( array(
		'type'         => 'shop_order',
		'limit'        => -1,
		'status'       => array_diff( array_keys( wc_get_order_statuses() ), array( 'wc-trash', 'trash' ) ),
		'date_created' => '<' . ( time() - 3 * DAY_IN_SECONDS ),
	) );
	$alerted = (array) get_option( 'daan_test_held', array() );
	foreach ( $orders as $o ) {
		if ( ! daan_is_test_order( $o ) ) {
			continue;
		}
		if ( daan_test_has_payref( $o ) ) {
			$held[] = $o->get_id();
			if ( ! $dry && ! in_array( $o->get_id(), $alerted, true ) && function_exists( 'daan_al_tg' ) && daan_al_tg_on() ) {
				daan_al_tg( 'sendMessage', array( 'chat_id' => daan_al_chat(), 'text' => 'Test order #' . $o->get_order_number() . ' has a payment reference (UTR / transaction id), so it was NOT moved to trash. Please check it.' ) );
				$alerted[] = $o->get_id();
			}
			continue;
		}
		$done[] = $o->get_id();
		if ( ! $dry ) {
			daan_test_mark( $o );
			$o->delete( false ); // false = trash, not a permanent delete.
		}
	}
	if ( ! $dry ) {
		update_option( 'daan_test_held', $alerted, false );
	}
	return array( $done, $held );
}

add_action( 'daan_test_clean_daily', 'daan_test_clean' );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'daan_test_clean_daily' ) ) {
		wp_schedule_event( strtotime( 'tomorrow 03:30 Asia/Kolkata' ), 'daily', 'daan_test_clean_daily' );
	}
} );
