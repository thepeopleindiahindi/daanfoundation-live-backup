<?php
/**
 * D-055 (owner 2026-12-14): Terms & Privacy consent before every donation.
 * A required checkbox (never pre-ticked) right above the pay button on the classic
 * checkout and on /donate/. Checked on the server; each order stores
 * _daan_terms_agreed, _daan_terms_agreed_at (IST) and _daan_terms_version
 * (the Terms page "Last Updated" date). Shown on the admin order screen only.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

const DAAN_D055_TERMS_PAGE = 693;
const DAAN_D055_ERROR      = 'Please tick the box to agree to the Terms & Conditions and Privacy Policy before you donate.';

/** Label HTML (both links open in a new tab). */
function daan_d055_label_html() {
	$t = get_permalink( DAAN_D055_TERMS_PAGE ) ?: home_url( '/terms-conditions/' );
	$p = get_privacy_policy_url() ?: home_url( '/privacy-policy/' );
	return 'I have read and agree to the <a href="' . esc_url( $t ) . '" target="_blank" rel="noopener">Terms &amp; Conditions</a> and <a href="' . esc_url( $p ) . '" target="_blank" rel="noopener">Privacy Policy</a>.';
}

/** "Last Updated" date of the Terms page, e.g. "December 14, 2026" (cached 12 h). */
function daan_d055_terms_version() {
	$v = get_transient( 'daan_d055_terms_version' );
	if ( false === $v ) {
		$txt = wp_strip_all_tags( (string) get_post_field( 'post_content', DAAN_D055_TERMS_PAGE ) );
		$v   = preg_match( '/Last Updated:?\s*([A-Za-z]+ \d{1,2}, \d{4})/u', $txt, $m ) ? $m[1] : get_the_modified_date( 'F j, Y', DAAN_D055_TERMS_PAGE );
		set_transient( 'daan_d055_terms_version', $v, 12 * HOUR_IN_SECONDS );
	}
	return (string) $v;
}

/** Save the consent on an order (caller saves the order). */
function daan_d055_stamp( $order ) {
	$order->update_meta_data( '_daan_terms_agreed', 'yes' );
	$order->update_meta_data( '_daan_terms_agreed_at', wp_date( 'Y-m-d H:i:s', null, new DateTimeZone( 'Asia/Kolkata' ) ) . ' IST' );
	$order->update_meta_data( '_daan_terms_version', daan_d055_terms_version() );
}

/* ---- Classic checkout ---- */

// Standard WooCommerce checkbox markup (same classes as WooCommerce's own terms box), just above "Place order".
// id="terms" lets WooCommerce's checkout.js keep the tick when the order review refreshes.
add_action( 'woocommerce_review_order_before_submit', function () {
	echo '<div class="woocommerce-terms-and-conditions-wrapper daan-terms-consent"><p class="form-row validate-required">'
		. '<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">'
		. '<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="daan_terms_agreed" id="terms" value="yes" required> '
		. '<span class="woocommerce-terms-and-conditions-checkbox-text">' . daan_d055_label_html() . '</span>&nbsp;<abbr class="required" title="required">*</abbr>'
		. '</label></p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 20 );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( 'yes' !== ( $_POST['daan_terms_agreed'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the checkout nonce.
		$errors->add( 'daan_terms', DAAN_D055_ERROR );
	}
}, 30, 2 );

add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	if ( 'yes' === ( $_POST['daan_terms_agreed'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		daan_d055_stamp( $order );
	}
}, 20 );

/* ---- Admin order screen: one line ---- */
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	if ( 'yes' === $order->get_meta( '_daan_terms_agreed' ) ) {
		echo '<p><strong>Terms agreed:</strong> yes, ' . esc_html( $order->get_meta( '_daan_terms_agreed_at' ) ) . ' (Terms version ' . esc_html( $order->get_meta( '_daan_terms_version' ) ) . ')</p>';
	} else {
		echo '<p><strong>Terms agreed:</strong> not recorded</p>';
	}
} );
