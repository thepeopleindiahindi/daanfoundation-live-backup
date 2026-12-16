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
