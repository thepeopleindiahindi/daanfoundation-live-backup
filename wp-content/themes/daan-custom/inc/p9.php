<?php
/**
 * SEO Phase 9 (owner 2026-12-16, D-065): AI/answer readiness on the 6 money pages.
 * Step 5: short "answer box" at the top (prices/season from settings, existing orange box style).
 * Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

/** Rows (label, text) for one money page. */
function daan_p9_answer_rows( $k ) {
	$r      = function ( $fn, $d ) {
		return '₹' . number_format_i18n( function_exists( $fn ) ? (int) call_user_func( $fn ) : $d );
	};
	$season = function_exists( 'daan_winter_season_text' ) ? daan_winter_season_text() : '1 November to 15 February';
	$open   = function_exists( 'daan_p8_sticky_amount' ) ? (bool) daan_p8_sticky_amount() : true;
	$where  = 'Families in need in and around Amroha, Uttar Pradesh, India';
	switch ( $k ) {
		case 'hub':
		case 'ration':
			$rows = array(
				array( 'What', 'One complete ration kit for one family' ),
				array( 'Cost', $r( 'daan_kit_price', 1536 ) . ' per kit' ),
				array( 'Where', $where ),
				array( 'How', 'hub' === $k ? 'Choose the number of kits on the ration kit page and pay by Indian UPI' : 'Choose the number of kits on this page and pay by Indian UPI' ),
			);
			break;
		case 'kitchen':
			$rows = array(
				array( 'What', 'A hot, freshly cooked meal for one person' ),
				array( 'Cost', $r( 'daan_meal_price', 60 ) . ' per meal' ),
				array( 'Where', 'Our Community Kitchen in Amroha, Uttar Pradesh (every day outside Ramadan)' ),
				array( 'How', 'Choose the number of meals and pay by Indian UPI' ),
			);
			break;
		case 'winter':
			$rows = array(
				array( 'What', 'A warm blanket or a thick cotton lihaf for winter' ),
				array( 'Cost', $r( 'daan_blanket_price', 450 ) . ' per blanket · ' . $r( 'daan_lihaf_price', 1000 ) . ' per lihaf' ),
				array( 'Where', $where ),
				array( 'How', $open ? 'Choose blanket or lihaf on this page and pay by Indian UPI' : 'Open in the winter season, ' . $season ),
			);
			break;
		case 'blanket':
		case 'lihaf':
			$rows = array(
				array( 'What', 'blanket' === $k ? 'One warm blanket for one person in need' : 'One thick cotton lihaf (quilt) for a family in need' ),
				array( 'Cost', 'blanket' === $k ? $r( 'daan_blanket_price', 450 ) . ' per blanket' : $r( 'daan_lihaf_price', 1000 ) . ' per lihaf' ),
				array( 'Where', $where ),
				array( 'How', $open ? 'Choose the number on this page and pay by Indian UPI' : 'Open in the winter season, ' . $season ),
			);
			break;
		default:
			return array();
	}
	return $rows;
}
function daan_p9_answer_html( $k ) {
	$rows = daan_p9_answer_rows( $k );
	if ( ! $rows ) {
		return '';
	}
	$h = '<div class="daan-answer" style="margin:0 0 18px;padding:12px 16px;border-radius:14px;background:#FFF7ED;border:2px solid #FDBA74;color:#1F2937;font-size:.9375rem;line-height:1.6;">';
	foreach ( $rows as $row ) {
		$h .= '<div><strong style="color:#9A3412;">' . esc_html( $row[0] ) . ':</strong> ' . esc_html( $row[1] ) . '</div>';
	}
	return $h . apply_filters( 'daan_p9_answer_after', '', $k ) . '</div>';
}

// Ration hub (post): right after the lead paragraph.
add_filter( 'the_content', function ( $c ) {
	if ( function_exists( 'daan_p2_key' ) && 'hub' === daan_p2_key() && in_the_loop() && is_main_query() ) {
		$box = daan_p9_answer_html( 'hub' );
		$new = preg_replace( '#(<p class="daan-p2-lead".*?</p>)#s', '$1' . str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $box ), $c, 1, $n );
		$c   = $n ? $new : $box . $c;
	}
	return $c;
}, 1000 );
// Products: right under the lead (lead is at priority 3).
add_action( 'woocommerce_single_product_summary', function () {
	$k = function_exists( 'daan_p2_key' ) ? daan_p2_key() : '';
	if ( in_array( $k, array( 'blanket', 'lihaf', 'ration' ), true ) ) {
		echo daan_p9_answer_html( $k ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 4 );
// Community Kitchen + Winter appeal (structured pages): first section.
add_filter( 'daan_page_data', function ( $data, $slug ) {
	$k = array( 'community-kitchen' => 'kitchen', 'winter-appeal' => 'winter' )[ $slug ] ?? '';
	if ( ! $k || ! is_array( $data ) || is_admin() || empty( $data['sections'] ) ) {
		return $data;
	}
	array_unshift( $data['sections'], array( 'type' => 'shortcode', 'heading' => '', 'code' => daan_p9_answer_html( $k ) ) );
	return $data;
}, 11, 2 );
