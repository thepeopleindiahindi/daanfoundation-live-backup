<?php
/**
 * D-044 (owner, 2026-11-30): NGO Darpan ID in the Organization schema.
 * IDs come from daan_org_ids() (mu-plugin daan-email-layout.php), the one place for them.
 */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! function_exists( 'daan_org_ids' ) || ! is_array( $data ) ) {
		return $data;
	}
	$o  = daan_org_ids();
	$id = array(
		array( '@type' => 'PropertyValue', 'propertyID' => 'NGO Darpan ID (NITI Aayog)', 'value' => $o['darpan'] ),
		array( '@type' => 'PropertyValue', 'propertyID' => 'Trust Registration No.', 'value' => $o['reg'] ),
	);
	foreach ( $data as $k => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'Organization', 'NGO', 'NonprofitOrganization' ) ) ) {
			$data[ $k ]['identifier'] = $id;
		}
	}
	return $data;
}, 99 );

/*
 * /ramadan/ mobile LCP (owner, 2026-11-30): the page uses no WordPress blocks and no WooCommerce
 * markup (custom stepper + sidebar widget), so drop those render-blocking stylesheets, as on
 * product pages and single posts (inc/performance-fixes.php).
 */
function daan_ramadan_drop_css() {
	if ( ! is_page( 'ramadan' ) ) {
		return;
	}
	foreach ( array( 'wp-block-library', 'hm-wcdon-frontend-styles', 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wc-blocks-style', 'brands-styles' ) as $h ) {
		wp_dequeue_style( $h );
	}
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'daan_ramadan_drop_css', 101 );
add_action( 'wp_print_styles', 'daan_ramadan_drop_css', 101 );
