<?php
/**
 * SEO Phase 8 (owner 2026-12-16, D-063): technical strength. One block per step.
 * No new look: only existing colours/components. Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Step 1: price → impact line (all figures from settings; winter items only in season) ---------- */

function daan_p8_impact_html( $extra_style = '' ) {
	$m     = function ( $fn, $d ) {
		return '₹' . number_format_i18n( function_exists( $fn ) ? (int) call_user_func( $fn ) : $d );
	};
	$parts = array();
	if ( ! function_exists( 'daan_winter_now' ) || daan_winter_now() ) {
		$parts[] = $m( 'daan_blanket_price', 450 ) . ' = 1 blanket';
		$parts[] = $m( 'daan_lihaf_price', 1000 ) . ' = 1 lihaf';
	}
	$parts[] = $m( 'daan_kit_price', 1536 ) . ' = 1 ration kit';
	$parts[] = $m( 'daan_meal_price', 60 ) . ' = 1 meal';
	return '<p class="daan-impact" style="margin:0 0 14px;font-size:.8125rem;line-height:1.5;color:#475569;text-align:center;' . esc_attr( $extra_style ) . '">' . esc_html( implode( ' · ', $parts ) ) . '</p>';
}
add_shortcode( 'daan_impact', function () {
	return daan_p8_impact_html();
} );

/* ---------- Step 2: mobile sticky Donate bar (≤768px, 6 money pages; existing button colour) ---------- */

function daan_p8_sticky_amount() {
	$k = function_exists( 'daan_p2_key' ) ? daan_p2_key() : '';
	if ( ! $k ) {
		return 0;
	}
	$winter = ! function_exists( 'daan_winter_now' ) || daan_winter_now();
	$map    = array(
		'hub'     => array( 'daan_kit_price', 1536, true ),
		'ration'  => array( 'daan_kit_price', 1536, true ),
		'kitchen' => array( 'daan_meal_price', 60, ! ( function_exists( 'daan_ramadan_now' ) && daan_ramadan_now() ) ),
		'winter'  => array( 'daan_blanket_price', 450, $winter ),
		'blanket' => array( 'daan_blanket_price', 450, $winter ),
		'lihaf'   => array( 'daan_lihaf_price', 1000, $winter ),
	);
	if ( empty( $map[ $k ] ) || ! $map[ $k ][2] ) {
		return 0; // Closed out of season: no bar.
	}
	return function_exists( $map[ $k ][0] ) ? (int) call_user_func( $map[ $k ][0] ) : $map[ $k ][1];
}
add_action( 'wp_footer', function () {
	$amt = daan_p8_sticky_amount();
	if ( ! $amt ) {
		return;
	}
	?>
<div id="daan-sticky-donate" aria-hidden="false"><a href="#" role="button">Donate · ₹<?php echo esc_html( number_format_i18n( $amt ) ); ?></a></div>
<style>#daan-sticky-donate{display:none}@media (max-width:768px){#daan-sticky-donate{display:block;position:fixed;left:0;right:0;bottom:0;z-index:9989;background:#fff;border-top:1px solid #E2E8F0;box-shadow:0 -4px 12px rgba(0,0,0,.08);padding:8px 64px 8px 12px;padding-bottom:calc(8px + env(safe-area-inset-bottom));transition:transform .2s}#daan-sticky-donate.is-off{transform:translateY(110%)}#daan-sticky-donate a{display:block;text-align:center;border-radius:12px;background:#C2410C;color:#fff;padding:12px 0;font-size:1.0625rem;font-weight:700;text-decoration:none;box-shadow:0 4px 6px -1px rgba(249,115,22,.3)}#daan-sticky-donate a:focus-visible{outline:3px solid #111;outline-offset:2px}body{padding-bottom:64px}}@media print{#daan-sticky-donate{display:none!important}}</style>
<script>(function(){var b=document.getElementById('daan-sticky-donate');if(!b){return;}var t=document.querySelector('form.cart')||document.querySelector('aside[data-daan-donate]');if(!t){b.parentNode.removeChild(b);return;}b.firstChild.addEventListener('click',function(e){e.preventDefault();t.scrollIntoView({behavior:'smooth',block:'center'});setTimeout(function(){t.scrollIntoView({block:'center'});var f=t.querySelector('input,button,select,a');if(f){f.focus({preventScroll:true});}},450);});if('IntersectionObserver' in window){new IntersectionObserver(function(es){es.forEach(function(e){b.classList.toggle('is-off',e.isIntersecting);b.setAttribute('aria-hidden',e.isIntersecting?'true':'false');});}).observe(t);}})();</script>
	<?php
}, 49 );

/* ---------- Step 3: optional "In memory of / In honour of" (order meta; admin + donor mail only, never public) ---------- */

const DAAN_P8_TRIB_TYPE = '_daan_tribute_type';
const DAAN_P8_TRIB_NAME = '_daan_tribute_name';

function daan_p8_trib_types() {
	return array( 'memory' => 'In memory of', 'honour' => 'In honour of' );
}
/** Clean pair from raw input: array( type, name ) or null when empty/invalid. Name: plain text, max 60 characters. */
function daan_p8_trib_clean( $type, $name ) {
	$type = sanitize_key( (string) $type );
	$name = trim( preg_replace( '/\s+/u', ' ', sanitize_text_field( (string) $name ) ) );
	$name = mb_substr( $name, 0, 60 );
	if ( ! isset( daan_p8_trib_types()[ $type ] ) || '' === $name ) {
		return null;
	}
	return array( $type, $name );
}
function daan_p8_trib_save( $order, $type, $name ) {
	$t = daan_p8_trib_clean( $type, $name );
	if ( $t && $order ) {
		$order->update_meta_data( DAAN_P8_TRIB_TYPE, $t[0] );
		$order->update_meta_data( DAAN_P8_TRIB_NAME, $t[1] );
	}
}
/** "In memory of Name" for an order, or ''. */
function daan_p8_trib_line( $order ) {
	if ( ! $order || ! is_a( $order, 'WC_Order' ) ) {
		return '';
	}
	$t = daan_p8_trib_clean( $order->get_meta( DAAN_P8_TRIB_TYPE ), $order->get_meta( DAAN_P8_TRIB_NAME ) );
	return $t ? daan_p8_trib_types()[ $t[0] ] . ' ' . $t[1] : '';
}

// Checkout (classic): after the billing form, below PAN.
add_action( 'woocommerce_after_checkout_billing_form', function ( $checkout ) {
	woocommerce_form_field( 'daan_trib_type', array(
		'type'    => 'select',
		'label'   => 'Give in someone\'s name (optional)',
		'options' => array( '' => 'None' ) + daan_p8_trib_types(),
		'class'   => array( 'form-row-wide' ),
	), $checkout->get_value( 'daan_trib_type' ) );
	woocommerce_form_field( 'daan_trib_name', array(
		'type'              => 'text',
		'label'             => 'Name',
		'maxlength'         => 60,
		'class'             => array( 'form-row-wide' ),
		'description'       => 'Shown only to you and to us (in your receipt), never in public.',
		'custom_attributes' => array( 'autocomplete' => 'off' ),
	), $checkout->get_value( 'daan_trib_name' ) );
}, 20 );
add_action( 'woocommerce_checkout_create_order', function ( $order ) {
	daan_p8_trib_save( $order, wp_unslash( $_POST['daan_trib_type'] ?? '' ), wp_unslash( $_POST['daan_trib_name'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification -- WooCommerce checks the checkout nonce.
} );

// Admin order screen.
add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
	$l = daan_p8_trib_line( $order );
	if ( $l ) {
		echo '<p><strong>Tribute:</strong> ' . esc_html( $l ) . '</p>';
	}
}, 20 );

// Order e-mails (donor receipt and the admin copy): one line after the order table.
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin, $plain_text ) {
	$l = daan_p8_trib_line( $order );
	if ( ! $l ) {
		return;
	}
	if ( $plain_text ) {
		echo "\n" . esc_html( 'This donation: ' . $l ) . "\n";
	} else {
		echo '<p style="margin:12px 0;color:#334155;"><strong>This donation:</strong> ' . esc_html( $l ) . '</p>';
	}
}, 15, 3 );

/* ---------- Step 4: speed — WooCommerce/jQuery scripts only where a shop form is ---------- */

/** Pages with cart/checkout/product/account/donate form keep every script. */
function daan_p8_shop_page() {
	if ( is_admin() ) {
		return true;
	}
	if ( is_page( 'donate' ) ) {
		return true;
	}
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		return true;
	}
	return false;
}
add_action( 'wp_enqueue_scripts', function () {
	if ( daan_p8_shop_page() ) {
		return;
	}
	// Order attribution (sourcebuster) is dropped too: GA4 keeps the visit source (owner 2026-12-16).
	foreach ( array( 'wc-add-to-cart', 'wc-jquery-blockui', 'jquery-blockui', 'sourcebuster-js', 'wc-order-attribution', 'woocommerce', 'wc-js-cookie', 'js-cookie' ) as $h ) {
		wp_dequeue_script( $h );
	}
}, 1000 );
// jquery-migrate always goes here; jQuery itself goes only if no queued script still needs it.
add_action( 'wp_print_scripts', function () {
	if ( daan_p8_shop_page() ) {
		return;
	}
	$wp = wp_scripts();
	if ( isset( $wp->registered['jquery'] ) ) {
		$wp->registered['jquery']->deps = array_values( array_diff( $wp->registered['jquery']->deps, array( 'jquery-migrate' ) ) );
	}
	wp_dequeue_script( 'jquery-migrate' );
	$needs = false;
	foreach ( $wp->queue as $h ) {
		if ( in_array( $h, array( 'jquery', 'jquery-core', 'jquery-migrate' ), true ) ) {
			continue;
		}
		$deps = array();
		$stack = array( $h );
		while ( $stack ) {
			$x = array_pop( $stack );
			if ( isset( $deps[ $x ] ) || ! isset( $wp->registered[ $x ] ) ) {
				continue;
			}
			$deps[ $x ] = true;
			foreach ( $wp->registered[ $x ]->deps as $d ) {
				$stack[] = $d;
			}
		}
		if ( isset( $deps['jquery'] ) || isset( $deps['jquery-core'] ) ) {
			$needs = true;
			break;
		}
	}
	if ( ! $needs ) {
		wp_dequeue_script( 'jquery' );
		wp_dequeue_script( 'jquery-core' );
	}
}, 1 );
add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://www.googletagmanager.com">' . "\n";
}, 1 );
