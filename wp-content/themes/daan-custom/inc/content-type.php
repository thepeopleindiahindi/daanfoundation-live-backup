<?php
/**
 * D-067 (owner, 2026-12-18): content typography (assets/css/content-type.css).
 * Switch: option daan_content_type = 1 (on for everyone) / 0 (off).
 * Turn off: wp option update daan_content_type 0 (cached pages follow within 10 minutes).
 */
defined( 'ABSPATH' ) || exit;

function daan_ct_on() {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return false;
	}
	return '1' === (string) get_option( 'daan_content_type', '0' );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( daan_ct_on() ) {
		$f = '/assets/css/content-type.css';
		wp_enqueue_style( 'daan-content-type', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}
}, 99 );

/* /community-kitchen/ schema: the December 2026 kitchen photo instead of the 2024 one. */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_page( 'community-kitchen' ) || ! daan_ct_on() ) {
		return $data;
	}
	$old = home_url( '/wp-content/uploads/2024/11/community_kitchen.jpg' );
	$new = home_url( '/images/hero-p-ck-serving-1200.webp' );
	$fix = function ( $v ) use ( &$fix, $old, $new ) {
		if ( is_string( $v ) ) {
			return $v === $old ? $new : $v;
		}
		if ( ! is_array( $v ) ) {
			return $v;
		}
		$hit = ( $v['url'] ?? '' ) === $old;
		$v   = array_map( $fix, $v );
		if ( $hit ) {
			$v['width']  = 1200;
			$v['height'] = 900;
		}
		return $v;
	};
	return $fix( $data );
}, 1001 );
