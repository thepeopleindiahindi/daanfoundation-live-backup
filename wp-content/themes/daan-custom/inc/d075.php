<?php
/**
 * D-075 (owner, 2026-12-21): the owner's lihaf photos of December 2026.
 * /winter-appeal/: a small photo section "Lihaf distribution in Amroha" (media 7915, 7917, 7919).
 * /product/lihaf-daan/: 7916 and 7918 are the last two in the product gallery (post meta); here only loading="lazy".
 * Own file on purpose: page-content.php and seo-p2.php set the "Last updated" date.
 * These photos show a lihaf, not a blanket: not for /product/blanket-daan/.
 * Rollback: remove the require in functions.php; set _product_image_gallery of 7653 back to 7814,7813,7783,7784,7785.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

function daan_d075_photos_html() {
	$h = '';
	foreach ( array( 7915, 7917, 7919 ) as $i => $id ) {
		$h .= wp_get_attachment_image(
			$id,
			'daan-480',
			false,
			array(
				'class'    => 'daan-lihaf-photo',
				'loading'  => 'lazy',
				'decoding' => 'async',
				// Phone: the first photo is full width, the other two share a row. From 640 px: three in a row.
				'sizes'    => '(min-width: 1024px) 260px, (min-width: 640px) 31vw, ' . ( $i ? '46vw' : 'calc(100vw - 32px)' ),
			)
		);
	}
	if ( '' === $h ) {
		return '';
	}
	return '<style>.daan-lihaf-photos{display:grid;grid-template-columns:1fr 1fr;gap:12px}.daan-lihaf-photos img{display:block;width:100%;height:auto;margin:0;border-radius:12px}.daan-lihaf-photos img:first-child{grid-column:1/-1}@media (min-width:640px){.daan-lihaf-photos{grid-template-columns:repeat(3,1fr)}.daan-lihaf-photos img:first-child{grid-column:auto}}</style>'
		. '<div class="daan-lihaf-photos">' . $h . '</div>';
}

// After "What the lihaf is like".
add_filter( 'daan_page_data', function ( $data, $slug ) {
	if ( 'winter-appeal' !== $slug || is_admin() || ! is_array( $data ) || empty( $data['sections'] ) ) {
		return $data;
	}
	$html = daan_d075_photos_html();
	$pos  = array_search( 'What the lihaf is like', array_map( function ( $s ) {
		return $s['heading'] ?? '';
	}, array_values( $data['sections'] ) ), true );
	if ( $html && false !== $pos ) {
		array_splice( $data['sections'], $pos + 1, 0, array( array( 'type' => 'shortcode', 'heading' => 'Lihaf distribution in Amroha', 'code' => $html ) ) );
	}
	return $data;
}, 20, 2 );

add_filter( 'woocommerce_gallery_image_html_attachment_image_params', function ( $attr, $id ) {
	if ( in_array( (int) $id, array( 7916, 7918 ), true ) ) {
		$attr['loading'] = 'lazy';
	}
	return $attr;
}, 10, 2 );
