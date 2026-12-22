<?php
/**
 * D-085 (owner, 2026-12-22): reach outside Amroha, told honestly, on 3 product pages only.
 * One short note per page, right after the Donate area. No claim that a service already runs
 * across India. Title, meta, focus keyword, slug and the D-074/D-078 lines are not touched.
 * The ration kit FAQ question is in inc/seo-p2.php (FAQ schema = visible FAQ).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function daan_d085_text( $id ) {
	$t = array(
		7357 => 'Our ration kits are packed and given mainly in Amroha, Uttar Pradesh. Where there is need, and the arrangements allow, we can also arrange kits for families in other cities of India. We plan to grow this work across India, step by step.',
		6813 => 'Daan Foundation can arrange food packets, relief material and other help for people in need in different parts of India, according to need. Our Community Kitchen runs in Amroha.',
		7695 => 'We run blanket distribution as pilot drives at selected places, according to need. It is not yet a regular service across India.',
	);
	return $t[ (int) $id ] ?? '';
}

add_action( 'woocommerce_after_single_product_summary', function () {
	$txt = daan_d085_text( get_the_ID() );
	if ( '' === $txt ) {
		return;
	}
	echo '<section class="daan-d085" style="max-width:1280px;margin:16px auto 0;padding:0 16px;"><p style="margin:0;padding:12px 16px;border-left:4px solid #FDBA74;background:#FFF7ED;border-radius:8px;color:#334155;line-height:1.6;">' . esc_html( $txt ) . '</p></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 10 );
