<?php
/**
 * D-067 (owner, 2026-12-18): content typography.
 * PREVIEW ONLY until the owner says yes: loads assets/css/content-type.css on URLs with ?daan_type=1,
 * which are noindex and never cached. Ordinary visitors get nothing from this file.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', function () {
	if ( '1' !== ( $_GET['daan_type'] ?? '' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		return;
	}
	nocache_headers();
	header( 'X-LiteSpeed-Cache-Control: no-cache' );
	header( 'X-Robots-Tag: noindex, nofollow' );
	add_filter( 'wp_robots', function () {
		return array( 'noindex' => true, 'nofollow' => true );
	}, 999 );
	add_filter( 'rank_math/frontend/robots', function () {
		return array( 'index' => 'noindex', 'follow' => 'nofollow' );
	}, 999 );
	add_action( 'wp_enqueue_scripts', function () {
		$f = '/assets/css/content-type.css';
		wp_enqueue_style( 'daan-content-type', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}, 99 );
}, 1 );
