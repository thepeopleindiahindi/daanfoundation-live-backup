<?php
/**
 * E-1226-A (owner, 2026-12-25).
 * 1. Draft-link filter: in post content, an internal link to a post that is not published (draft, pending,
 *    private, future or trashed) is shown as plain text (the <a> is dropped, the text stays). It turns into a
 *    link again as soon as that post is published. Display only: no stored text changes.
 * 2. Kaffarah hub: "Read more about kaffarah" list for /kaffarah/ (published kaffarah-articles + post 6946).
 */

defined( 'ABSPATH' ) || exit;

/** Status of the post an internal URL points to: 'publish', another status, or '' when it is not a post URL. */
function daan_dl_status( $url ) {
	static $cache = array();
	$home = wp_parse_url( home_url() );
	$u    = wp_parse_url( $url );
	if ( ! $u || ( isset( $u['host'] ) && strtolower( $u['host'] ) !== strtolower( $home['host'] ) ) ) {
		return '';
	}
	$path = trim( (string) ( $u['path'] ?? '' ), '/' );
	if ( '' === $path || isset( $u['query'] ) || preg_match( '#^(wp-|product/|category/|tag/|our-work/|cart|checkout|my-account|feed)#', $path ) ) {
		return '';
	}
	if ( isset( $cache[ $path ] ) ) {
		return $cache[ $path ];
	}
	$slug = basename( $path );
	$ids  = get_posts( array(
		'name'             => $slug,
		'post_type'        => array( 'post', 'page' ),
		'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
		'numberposts'      => 2,
		'fields'           => 'ids',
		'suppress_filters' => true,
	) );
	$st = '';
	foreach ( $ids as $id ) {
		$s  = get_post_status( $id );
		$st = ( 'publish' === $s || '' === $st ) ? $s : $st;
	}
	$cache[ $path ] = (string) $st;
	return $cache[ $path ];
}

add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || false === stripos( $html, '<a ' ) ) {
		return $html;
	}
	return preg_replace_callback( '#<a\s[^>]*href=(["\'])([^"\']+)\1[^>]*>(.*?)</a>#is', function ( $m ) {
		$href = html_entity_decode( $m[2] );
		if ( 0 === strpos( $href, '/' ) && 0 !== strpos( $href, '//' ) ) {
			$href = home_url( $href );
		}
		$st = daan_dl_status( $href );
		return ( '' !== $st && 'publish' !== $st ) ? $m[3] : $m[0];
	}, $html );
}, 20 );

/** HTML of the kaffarah hub list (newest first). Empty when nothing is published. */
function daan_kf_hub_html() {
	$ids = array();
	if ( function_exists( 'daan_kf_articles' ) ) {
		foreach ( daan_kf_articles( 50 ) as $p ) {
			$ids[] = $p->ID;
		}
	}
	if ( 'publish' === get_post_status( 6946 ) ) {
		$ids[] = 6946;
	}
	if ( ! $ids ) {
		return '';
	}
	$posts = get_posts( array( 'post__in' => array_unique( $ids ), 'post_type' => 'post', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true ) );
	$h     = '<h2 id="read-more">Read more about kaffarah</h2><aside class="daan-related" style="border:1px solid #E2E8F0;border-radius:14px;padding:16px 18px;margin:8px 0 0;background:#F8FAFC;"><ul style="margin:0;padding-left:20px;">';
	foreach ( $posts as $p ) {
		$h .= '<li style="margin:0 0 6px;"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return $h . '</ul></aside>';
}
