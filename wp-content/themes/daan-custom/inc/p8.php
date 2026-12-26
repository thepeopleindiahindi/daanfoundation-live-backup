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
	$parts[] = $m( 'daan_kit_price', 1586 ) . ' = 1 ration kit';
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
		'hub'     => array( 'daan_kit_price', 1586, true ),
		'ration'  => array( 'daan_kit_price', 1586, true ),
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

/* Step 3 ("In memory of / In honour of") was cancelled by the owner on 2026-12-16 (D-063): our own short form only. */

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
	// D-096 (owner, 2026-12-25): order attribution (sourcebuster) is kept on content pages again, deferred,
	// so the first visit source (Google, utm, social) reaches the order. It was dropped on 2026-12-16 for speed.
	foreach ( array( 'wc-add-to-cart', 'wc-jquery-blockui', 'jquery-blockui', 'woocommerce', 'wc-js-cookie', 'js-cookie' ) as $h ) {
		wp_dequeue_script( $h );
	}
	foreach ( array( 'sourcebuster-js', 'wc-order-attribution' ) as $h ) {
		wp_script_add_data( $h, 'strategy', 'defer' );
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

/* ---------- Step 6: Permissions-Policy (CSP stays report-only; enforce plan in D-063) ---------- */

add_action( 'send_headers', function () {
	if ( ! headers_sent() ) {
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self), usb=(), interest-cohort=()' );
	}
} );

/* ---------- Step 7: DonateAction on the money pages (E-1226-S: + kitchen, iftar, /kaffarah/, and the price) (recipient = the one Organization node, D-064) ---------- */

/** E-1226-S: what one gift costs on this page and where to give it. Empty = not a donation page, or not accepted right now. */
function daan_p8_donate_target() {
	$k = function_exists( 'daan_p2_key' ) ? daan_p2_key() : '';
	if ( $k ) {
		$amt = daan_p8_sticky_amount();
		$to  = array(
			'hub'     => home_url( '/product/ration-kit-donation/' ),
			'kitchen' => home_url( '/donate/?cause=community-kitchen' ),
			'winter'  => home_url( '/product/blanket-daan/' ),
		)[ $k ] ?? get_permalink( get_queried_object_id() );
		return $amt ? array( $to, $amt ) : array();
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		$id  = get_queried_object_id();
		$fn  = array( 'community-kitchen' => 'daan_meal_price', 'ramadan-iftar' => 'daan_iftar_kit_price' )[ get_post_field( 'post_name', $id ) ] ?? '';
		$p   = $fn && function_exists( $fn ) ? wc_get_product( $id ) : null;
		return $p && $p->is_purchasable() && $p->is_in_stock() ? array( get_permalink( $id ), (int) $fn() ) : array();
	}
	if ( function_exists( 'daan_kf_view' ) && 'page' === daan_kf_view() && function_exists( 'daan_kf_on' ) && daan_kf_on() ) {
		return array( home_url( '/kaffarah/' ), 2400 ); // Same amount as the Service offer in inc/e1226.php.
	}
	return array();
}

add_filter( 'rank_math/json_ld', function ( $data ) {
	$give = is_array( $data ) ? daan_p8_donate_target() : array();
	if ( ! $give ) {
		return $data;
	}
	$action = array(
		'@type'         => 'DonateAction',
		'target'        => array( '@type' => 'EntryPoint', 'urlTemplate' => $give[0] ),
		'recipient'     => array( '@id' => 'https://daanfoundation.in/#organization' ),
		'price'         => (string) $give[1],
		'priceCurrency' => 'INR',
	);
	foreach ( $data as $i => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( in_array( 'WebPage', $t, true ) || in_array( 'ItemPage', $t, true ) ) {
			$pa = isset( $node['potentialAction'] ) ? $node['potentialAction'] : array();
			$pa = isset( $pa['@type'] ) ? array( $pa ) : (array) $pa;
			$pa[] = $action;
			$data[ $i ]['potentialAction'] = $pa;
			break;
		}
	}
	return $data;
}, 310 );

/** E-1226-S: Product schema without an image = "invalid" in Google's test. Use the photo already shown on that page. */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) || ! function_exists( 'is_product' ) || ! is_product() ) {
		return $data;
	}
	$img = array(
		'community-kitchen' => '/images/hero-p-ck-handover.webp',
		'ramadan-iftar'     => '/images/hero-p-iftar-kit.webp',
	)[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? '';
	foreach ( $data as $i => $node ) {
		if ( $img && is_array( $node ) && 'Product' === ( $node['@type'] ?? '' ) && empty( $node['image'] ) ) {
			$data[ $i ]['image'] = home_url( $img );
		}
		if ( is_array( $node ) && 'Product' === ( $node['@type'] ?? '' ) && 'community-kitchen' === get_post_field( 'post_name', get_queried_object_id() ) ) {
			$data[ $i ]['name'] = 'Community Kitchen - Daan Foundation'; // E-1226-U: the cause name, not the SEO title.
		}
	}
	return $data;
}, 320 );

/* ---------- Step 8: web app manifest (no service worker), theme-color ---------- */

const DAAN_P8_THEME_COLOR = '#EA580C';
add_action( 'parse_request', function () {
	if ( '/manifest.webmanifest' !== strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' ) ) {
		return;
	}
	$icons = get_template_directory_uri() . '/assets/icons/';
	status_header( 200 );
	header( 'Content-Type: application/manifest+json; charset=utf-8' );
	header( 'Cache-Control: public, max-age=86400' );
	echo wp_json_encode( array(
		'name'             => 'Daan Foundation',
		'short_name'       => 'Daan',
		'start_url'        => '/',
		'scope'            => '/',
		'display'          => 'browser',
		'theme_color'      => DAAN_P8_THEME_COLOR,
		'background_color' => '#ffffff',
		'icons'            => array(
			// D-091: transparent "any" icons + separate white maskable icons (mark in the 80% safe zone).
			// D-091b (2026-12-25): "any" icons = the new white-square set (mark at 72%), same as the favicon.
			array( 'src' => '/favicon-192.png?v=20261225g', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any' ),
			array( 'src' => '/favicon-512.png?v=20261225g', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any' ),
			array( 'src' => $icons . 'icon-maskable-192.png?v=20261223b', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable' ),
			array( 'src' => $icons . 'icon-maskable-512.png?v=20261223b', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable' ),
		),
	), JSON_UNESCAPED_SLASHES );
	exit;
}, 0 );
add_action( 'wp_head', function () {
	echo '<link rel="manifest" href="/manifest.webmanifest">' . "\n" . '<meta name="theme-color" content="' . esc_attr( DAAN_P8_THEME_COLOR ) . '">' . "\n";
}, 3 );
