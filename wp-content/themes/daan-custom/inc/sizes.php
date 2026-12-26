<?php
/**
 * E-1227-B (owner 2026-12-27): sizes only (tap areas, text sizes, spacing, widths). No colour, font family, order or text change.
 * Switch: option daan_sizes = yes (everyone); missing/no = as before. Rollback: docs/drafts/ROLLBACK-DESIGN-V2.md, part E.
 * Preview: ?sz_preview=<key in option daan_sizes_key> sets a 2-hour cookie; ?sz_preview=off clears it.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

function daan_sz_preview() {
	$key = (string) get_option( 'daan_sizes_key', '' );
	return strlen( $key ) >= 20 && isset( $_COOKIE['daan_sz'] ) && hash_equals( $key, (string) $_COOKIE['daan_sz'] );
}

function daan_sz_on() {
	return ! is_admin() && ( 'yes' === get_option( 'daan_sizes', 'no' ) || daan_sz_preview() );
}

add_action( 'init', function () {
	if ( isset( $_GET['sz_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v   = sanitize_text_field( wp_unslash( $_GET['sz_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$key = (string) get_option( 'daan_sizes_key', '' );
		if ( 'off' === $v ) {
			setcookie( 'daan_sz', '', time() - 3600, '/', '', true, true );
			unset( $_COOKIE['daan_sz'] );
		} elseif ( strlen( $key ) >= 20 && hash_equals( $key, $v ) ) {
			setcookie( 'daan_sz', $v, time() + 2 * HOUR_IN_SECONDS, '/', '', true, true );
			$_COOKIE['daan_sz'] = $v;
		}
	}
	if ( daan_sz_preview() ) { // preview pages are never cached
		do_action( 'litespeed_control_set_nocache', 'sizes preview' );
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
	}
}, 1 );

add_filter( 'body_class', function ( $c ) {
	if ( daan_sz_on() ) {
		$c[] = 'sz';
	}
	return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( daan_sz_on() ) {
		$f = '/assets/css/sizes.css';
		wp_enqueue_style( 'daan-sizes', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}
}, 130 );
