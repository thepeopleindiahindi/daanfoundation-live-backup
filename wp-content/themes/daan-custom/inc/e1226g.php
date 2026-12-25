<?php
/**
 * E-1226-G (owner 2026-12-25, D-093q / D-093s): short roza-kaffarah note on the Ramadan Iftar product only.
 * Wording as in Darul Uloom Deoband fatwa 18726 (60 fasts in a row; feeding 60 poor people only for someone who cannot fast).
 * The guard (D-047) skips this file's own words; the product title and meta are not changed.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

function daan_iftar_roza_note_html() {
	return '<div class="daan-roza-note" style="margin:12px 0 16px;padding:12px 14px;border-left:4px solid #EA580C;border-radius:8px;background:#FFF7ED;color:#334155;font-size:0.9rem;line-height:1.6;">'
		. '<p style="margin:0 0 6px;"><strong>Iftar meals are not kaffarah.</strong> Daan Foundation does not take the kaffarah or fidya of a Ramadan fast.</p>'
		. '<p style="margin:0 0 6px;">If a Ramadan fast was broken on purpose, its kaffarah is 60 fasts in a row; feeding 60 poor people is only for someone who cannot fast (<a href="https://darulifta-deoband.com/home/en/qa/18726" target="_blank" rel="noopener">Darul Uloom Deoband, 18726</a>).</p>'
		. '<p style="margin:0;">For a broken oath (qasam), see <a href="' . esc_url( home_url( '/kaffarah/' ) ) . '">Pay kaffarah in India</a>.</p>'
		. '</div>';
}

add_action( 'woocommerce_single_product_summary', function () {
	if ( 'ramadan-iftar' === get_post_field( 'post_name', get_queried_object_id() ) ) {
		echo daan_iftar_roza_note_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 36 ); // under the donate form and the terms note (d074, 35)
