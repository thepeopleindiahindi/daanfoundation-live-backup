<?php
/**
 * E-1226-H (owner 2026-12-25, D-093r): "Why ₹2,400?" section + FAQ on /kaffarah/ (page + 6790 FAQ schema),
 * and one line near the donate card on /community-kitchen/ and the kitchen product.
 * Shown only when option daan_kf_why2400 = yes (or in the kaffarah preview), so it can be checked before going live.
 * Text: inc/d093/kaffarah-why2400.html ({MEAL} = the kitchen meal price from the setting).
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

function daan_kf_why_on() {
	return 'yes' === get_option( 'daan_kf_why2400', '' ) || ( function_exists( 'daan_kf_preview' ) && daan_kf_preview() );
}

/** [0] = section HTML, [1] = FAQ paragraph. */
function daan_kf_why_parts() {
	$html = (string) @file_get_contents( __DIR__ . '/d093/kaffarah-why2400.html' ); // phpcs:ignore
	$meal = '₹' . number_format_i18n( function_exists( 'daan_meal_price' ) ? daan_meal_price() : 60 );
	$html = str_replace( '{MEAL}', $meal, $html );
	$p    = explode( '<!--FAQ-->', $html );
	return array( trim( $p[0] ), trim( $p[1] ?? '' ) );
}

/** Insert into the v3 page HTML: section after "kept apart from our Community Kitchen", FAQ as the first common question. */
function daan_kf_why_apply( $html ) {
	if ( ! daan_kf_why_on() ) {
		return $html;
	}
	list( $sec, $faq ) = daan_kf_why_parts();
	$after = strpos( $html, '<h2>Who receives the meals?</h2>' );
	if ( false !== $after && '' !== $sec ) {
		$html = substr( $html, 0, $after ) . $sec . "\n\n" . substr( $html, $after );
	}
	$cq = '<h2>Common questions</h2>';
	if ( false !== strpos( $html, $cq ) && '' !== $faq ) {
		$html = str_replace( $cq, $cq . "\n" . $faq, $html );
	}
	return $html;
}

function daan_kf_kitchen_line_html() {
	return '<p class="daan-roza-note" style="margin:12px 0 16px;padding:10px 14px;border-left:4px solid #EA580C;border-radius:8px;background:#FFF7ED;color:#334155;font-size:0.9rem;line-height:1.6;">'
		. 'Kitchen meals are sadaqah, not kaffarah. For an oath kaffarah, see <a href="' . esc_url( home_url( '/kaffarah/' ) ) . '">Pay kaffarah in India</a>.</p>';
}

// /community-kitchen/ page: right after the terms note (d074 puts it at position 1).
add_filter( 'daan_page_data', function ( $data, $slug ) {
	if ( ! is_admin() && 'community-kitchen' === $slug && is_page( $slug ) && daan_kf_why_on() && is_array( $data ) && ! empty( $data['sections'] ) ) {
		array_splice( $data['sections'], 2, 0, array( array( 'type' => 'shortcode', 'heading' => '', 'code' => daan_kf_kitchen_line_html() ) ) );
	}
	return $data;
}, 21, 2 );

// Kitchen product: under the donate form and the terms note.
add_action( 'woocommerce_single_product_summary', function () {
	if ( 'community-kitchen' === get_post_field( 'post_name', get_queried_object_id() ) && daan_kf_why_on() ) {
		echo daan_kf_kitchen_line_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 36 );
