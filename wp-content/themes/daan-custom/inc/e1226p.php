<?php
/**
 * E-1226-P (owner "haan" 2026-12-25, D-098c): shared lines, buttons and shortcodes for the donor-path pages.
 * Page texts are in front-page.php, header.php, footer.php, inc/page-content.php, page-*.php; prices always from the settings.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

const DAAN_EP_MAIL  = 'You get a receipt by email. For most donations, a short mail also tells you when your gift has been put to use.';
const DAAN_EP_MONEY = 'Money given for a named cause is used for that cause. A fixed price, such as a ration kit or a meal, already includes all costs. An amount of your own follows an 80:20 structure: at least 80% goes to the work itself, and up to 20% meets running costs (Terms, sections 20.2 and 30).'; // D-105
const DAAN_EP_MONEY_SHORT = 'Your gift is used for the cause you choose. A fixed price already includes all costs. From an amount of your own, up to 20% can meet running costs (Terms, section 30).'; // D-105

/** Button text and link per cause. While kitchen donations are not accepted, the meal button opens the donate page. */
function daan_ep_btn( $type ) {
	switch ( $type ) {
		case 'ration':
			return array( 'Give a Ration Kit (' . daan_k_price( 'daan_kit_price', 1586 ) . ')', '/product/ration-kit-donation/' );
		case 'iftar':
			return array( 'Give an Iftar Kit (' . daan_k_price( 'daan_iftar_kit_price', 91 ) . ')', '/product/ramadan-iftar/' );
		case 'where':
			return array( 'Give Where It Is Needed Most', '/donate/?cause=where-needed' );
	}
	return daan_k_ramadan() ? array( 'Choose What to Give', '/donate/' ) : array( 'Give a Hot Meal (' . daan_k_price( 'daan_meal_price', 60 ) . ')', '/donate/?cause=community-kitchen' );
}

/** "₹60 is one hot meal, ₹385 is one blanket, ..." (winter items only in season). */
function daan_ep_idea() {
	return daan_k_price( 'daan_meal_price', 60 ) . ' is one hot meal, ' . ( daan_k_winter() ? daan_k_price( 'daan_blanket_price', 385 ) . ' is one blanket, ' : '' ) . daan_k_price( 'daan_kit_price', 1586 ) . ' is one full ration kit.';
}

/** Donate block for the first screen of an article: [daan_ep_cta type="meal|ration|iftar" label="..."]text[/daan_ep_cta]. */
add_shortcode( 'daan_ep_cta', function ( $a, $text = '' ) {
	$a = shortcode_atts( array( 'type' => 'meal', 'label' => '' ), $a );
	$b = daan_ep_btn( $a['type'] );
	if ( '' !== $a['label'] && '/donate/' !== $b[1] ) {
		$b[0] = do_shortcode( str_replace( array( '{', '}' ), array( '[', ']' ), $a['label'] ) );
	}
	return '<div class="daan-ep-cta" style="margin:20px 0;padding:16px 18px;border-radius:14px;background:#FFF7ED;border:2px solid #FDBA74;">'
		. '<p style="margin:0 0 12px;color:#334155;">' . esc_html( trim( do_shortcode( $text ) . ' ' . DAAN_EP_MAIL ) ) . '</p>'
		. '<a href="' . esc_url( home_url( $b[1] ) ) . '" style="display:inline-block;border-radius:9999px;background:#C2410C;color:#fff;padding:12px 24px;font-weight:700;text-decoration:none;">' . esc_html( $b[0] ) . '</a>'
		. daan_k_trust_html() . '</div>';
} );

/** [daan_ep_amt item="meal|kit" n="5" div="1"]: a sum from the live price. */
add_shortcode( 'daan_ep_amt', function ( $a ) {
	$a = shortcode_atts( array( 'item' => 'meal', 'n' => 1, 'div' => 1 ), $a );
	$p = 'kit' === $a['item'] ? ( function_exists( 'daan_kit_price' ) ? daan_kit_price() : 1586 ) : ( function_exists( 'daan_meal_price' ) ? daan_meal_price() : 60 );
	return '₹' . number_format_i18n( round( $p * (int) $a['n'] / max( 1, (int) $a['div'] ) ) );
} );
