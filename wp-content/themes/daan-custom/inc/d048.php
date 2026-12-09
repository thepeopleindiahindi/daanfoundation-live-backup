<?php
/**
 * D-048 (owner, 2026-12-09): Zakat, Sadaqah, Sadaqah Jariyah, Fidyah/Kaffarah, Fitrana and Eid Gifts are closed for good.
 * Their product URLs stay live (no redirect/draft), but they cannot be bought; the product page points to /donate/.
 * Old orders are not touched (digest buttons, auto-cancel and mails keep working on them).
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

/** Slugs of closed products. */
function daan_d048_closed_slugs() {
	return array( 'zakat', 'sadaqah', 'sadaqah-jariyah', 'fitrana-ration-kit', 'fidyah-kaffarah', 'fidya-and-kaffara', 'sadqah' );
}

function daan_d048_is_closed( $product ) {
	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}
	return $product && in_array( $product->get_slug(), daan_d048_closed_slugs(), true );
}

define( 'DAAN_D048_CLOSED_MSG', 'This cause is closed. We receive every donation as general charity — you can give through our Donate page.' );

add_filter( 'woocommerce_is_purchasable', function ( $ok, $product ) {
	return daan_d048_is_closed( $product ) ? false : $ok;
}, 30, 2 );

add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( daan_d048_is_closed( $product_id ) ) {
		wc_add_notice( DAAN_D048_CLOSED_MSG, 'error' );
		return false;
	}
	return $ok;
}, 30, 2 );

// Safety net: a closed product already sitting in a cart is removed before checkout.
add_action( 'woocommerce_check_cart_items', function () {
	if ( ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		if ( daan_d048_is_closed( $item['product_id'] ) ) {
			WC()->cart->remove_cart_item( $key );
			wc_add_notice( DAAN_D048_CLOSED_MSG, 'error' );
		}
	}
} );

// Link styled like the sidebar's existing Donate button (same inline style).
function daan_d048_button() {
	return '<p style="margin:0 0 16px;"><a href="' . esc_url( home_url( '/donate/' ) ) . '" style="display:block;width:100%;text-align:center;border-radius:12px;background:#B45309;color:#fff;padding:14px 0;font-size:1.125rem;font-weight:700;text-decoration:none;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);">Donate to our current causes</a></p>';
}

// Product page of a closed cause: the site's existing WooCommerce info notice + a link to /donate/.
add_action( 'woocommerce_single_product_summary', function () {
	if ( daan_d048_is_closed( get_queried_object_id() ) ) {
		echo '<div class="woocommerce-info">' . esc_html( DAAN_D048_CLOSED_MSG ) . '</div>' . daan_d048_button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 3 );

// Donate buttons on the closed pages that point to a closed product go to /donate/ (pages stay live).
add_filter( 'the_content', function ( $html ) {
	if ( false === strpos( $html, '/product/' ) ) {
		return $html;
	}
	return preg_replace( '#(href=["\'])(?:https?://(?:www\.)?daanfoundation\.in)?/product/(?:zakat|sadaqah|sadaqah-jariyah|fitrana-ration-kit|fidyah-kaffarah|fidya-and-kaffara|sadqah)/?(["\'])#', '$1' . home_url( '/donate/' ) . '$2', $html );
}, 99 );

/** A9: posts kept out of the homepage lists (Zakat/Sadaqah/Fidya/Kaffarah/Fitrana titles). Pages stay live. */
function daan_d048_skip_post_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$ids = array_map( 'intval', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_title REGEXP 'zakat|sadaq|sadqa|fidy|fidya|kaffar|fitra|eid gift'" ) );
	}
	return $ids;
}

/** Closed products are left out of product lists (shop loop, [products] shortcodes such as the empty cart). URLs and sitemap unchanged. */
function daan_d048_closed_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$in  = "'" . implode( "','", array_map( 'esc_sql', daan_d048_closed_slugs() ) ) . "'";
		$ids = array_map( 'intval', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='product' AND post_name IN ($in)" ) );
	}
	return $ids;
}
add_action( 'woocommerce_product_query', function ( $q ) {
	$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), daan_d048_closed_ids() ) );
} );
add_filter( 'woocommerce_shortcode_products_query', function ( $args ) {
	$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), daan_d048_closed_ids() );
	return $args;
} );
