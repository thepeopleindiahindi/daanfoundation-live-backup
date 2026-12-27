<?php
/**
 * E-1227-G (owner 2026-12-27): ten improvements of the home page behind ONE switch.
 * Switch: option daan_home_g = yes (everyone); missing/no = the home of 27 December 2026, unchanged.
 * Rollback: "rollback home", docs/drafts/ROLLBACK-DESIGN-V2.md part I. Works only on top of design T.
 * Preview: /?hg_preview=<key in option daan_home_g_key> sets a 2-hour cookie; =off clears it.
 * In the preview only, &hg_season=ramadan shows the home as it looks in Ramadan (one page view, nothing saved).
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

function daan_hg_preview() {
	$key = (string) get_option( 'daan_home_g_key', '' );
	return strlen( $key ) >= 20 && isset( $_COOKIE['daan_hg'] ) && hash_equals( $key, (string) $_COOKIE['daan_hg'] );
}

function daan_hg_on() {
	return is_front_page() && daan_dt_on() && ( 'yes' === get_option( 'daan_home_g', 'no' ) || daan_hg_preview() );
}

/** The Ramadan hero photo has text inside, so nothing may lie on it: that hero keeps the photo | text split. */
function daan_hg_split() {
	return function_exists( 'daan_ramadan_now' ) && daan_ramadan_now();
}

/** Width of the hero photo for the browser: the whole screen in the new home, 62% before. Used by the photo and its preload. */
function daan_hero_sizes() {
	return daan_hg_on() && ! daan_hg_split() ? '100vw' : '(min-width: 1024px) 62vw, 100vw';
}

add_action( 'init', function () {
	if ( isset( $_GET['hg_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v   = sanitize_text_field( wp_unslash( $_GET['hg_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$key = (string) get_option( 'daan_home_g_key', '' );
		if ( 'off' === $v ) {
			setcookie( 'daan_hg', '', time() - 3600, '/', '', true, true );
			unset( $_COOKIE['daan_hg'] );
		} elseif ( strlen( $key ) >= 20 && hash_equals( $key, $v ) ) {
			setcookie( 'daan_hg', $v, time() + 2 * HOUR_IN_SECONDS, '/', '', true, true );
			$_COOKIE['daan_hg'] = $v;
		}
	}
	if ( ! daan_hg_preview() ) {
		return;
	}
	do_action( 'litespeed_control_set_nocache', 'home g preview' ); // preview pages are never cached
	if ( ! headers_sent() ) {
		nocache_headers();
		header( 'X-LiteSpeed-Cache-Control: no-cache' );
	}
	if ( isset( $_GET['hg_season'] ) && 'ramadan' === $_GET['hg_season'] ) { // phpcs:ignore WordPress.Security.NonceVerification
		$today = function () {
			return wp_date( 'Y-m-d', time(), new DateTimeZone( 'Asia/Kolkata' ) );
		};
		add_filter( 'pre_option_daan_ramadan_start', $today );
		add_filter( 'pre_option_daan_ramadan_end', $today );
	}
}, 1 );

add_filter( 'body_class', function ( $c ) {
	if ( daan_hg_on() ) {
		$c[] = 'hg';
	}
	return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( daan_hg_on() ) {
		$f = '/assets/css/home-g.css';
		wp_enqueue_style( 'daan-home-g', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}
}, 140 );
