<?php
/**
 * SEO Phase 3 (owner 2026-12-15): Hindi/Hinglish articles.
 * The articles reuse existing photos; their alt text there is Hindi (scene description),
 * set per post here so the same attachment keeps its English alt elsewhere.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** post slug => alt for its featured image (Hindi for Hindi articles). */
function daan_p3_alts() {
	return array(
		'kambal-daan'      => 'Mota rui bhara lihaf, lapet kar rakha hua, kisi zarooratmand parivar ko dene ke liye taiyar', // 7782
		'razai-daan'       => 'Close-up of lihaf quilts showing the stitching that holds the cotton filling in place', // 7783
		'garibon-ko-razai' => 'Ek lihaf lapet kar rakha hua, sardi me baantne ke liye taiyar', // 7785
		'rashan-kit-daan' => 'अमरोहा में हमारे दफ़्तर में पैक की गई राशन किटें, पीछे राशन किट वितरण कार्यक्रम का बैनर',
	);
}

add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $attachment ) {
	if ( is_singular( 'post' ) && (int) get_post_thumbnail_id( get_queried_object_id() ) === (int) $attachment->ID ) {
		$alt = daan_p3_alts()[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? '';
		if ( $alt ) {
			$attr['alt'] = $alt;
		}
	}
	return $attr;
}, 20, 2 );
