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
