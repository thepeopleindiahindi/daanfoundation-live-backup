<?php
/**
 * Survey fixes (owner 2026-12-14): titles/meta without prices, "Planned" pages clear.
 * Runs last (priority 240) so older title maps (d043, d048, seo-2027, seo-fixes) do not win.
 * URL, slug and H1 are unchanged; focus keywords unchanged.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function daan_survey_seo() {
	return array(
		7432 => array( 'Ration Kit List & Price 2027: What a Family Gets', 'Ration kit list for one family: 18 essential items such as aata, rice, dal, oil and spices. See the full list, what to compare and how to donate by UPI.' ),
		7431 => array( "What's Inside an Iftar Kit? Ramadan 2027 Iftar Kit", 'See exactly what one Daan Foundation Iftar kit contains, who receives it and how it is handed out in Amroha. Sponsor an Iftar kit this Ramadan.' ),
		7525 => array( 'Sponsor Iftar for a Fasting Person: How It Works', 'Sponsor iftar for a fasting person in Amroha, UP. See what one kit includes, how many kits to choose and how to donate by UPI with a receipt.' ),
		6544 => array( 'How One Meal Feeds a Hungry Person at Our Amroha Kitchen', 'How one donated meal feeds a hungry person at our Community Kitchen in Amroha, where 100–120 people get a hot meal every day outside Ramadan.' ),
		7449 => array( 'Cooked Meal ya Ration Kit: Kaise Madad Karein', 'Cooked meal or ration kit? A meal feeds one person today; a ration kit gives a family 18 essential items. How to choose, and how to give by UPI.' ),
		7436 => array( 'Inside Our Amroha Community Kitchen | Daan Foundation', 'Inside Daan Foundation\'s Community Kitchen in Amroha, UP: a hot meal for 100–120 people every day outside Ramadan. See how each meal is cooked and served.' ),
		7446 => array( 'Winter Ration Kits for Families in Amroha | Daan Foundation', 'Winter ration kits for families in need: 18 essential items in every kit. What is in the kit and how to give one this winter, from Daan Foundation, Amroha.' ),
		7450 => array( 'Ramadan 2027 in India: When It Starts & How to Plan Giving', 'Ramadan 2027 in India is expected around February 2027, by moon sighting. A simple plan for your iftar giving and ration kits before the month begins.' ),
		6967 => array( 'Payment to Plate: How an Iftar Kit Reaches a Fasting Person', 'Follow one Iftar kit from your UPI payment to a fasting person after Asr at our Community Kitchen in Amroha, step by step, with what happens at each stage.' ),
		6555 => array( 'Ramadan 2026 Guide (Archive) | Daan Foundation', 'Our archived Ramadan 2026 guide. Our current work is ration kits for families, meals at our Community Kitchen and iftar for fasting people in Ramadan.' ),
		6803 => array( 'Supporting Women (Planned) - Daan Foundation', 'Planned: support for women is a future project of Daan Foundation, not active yet, and no donations are taken for it. Current work: kitchen, iftar, ration kit.' ),
		6805 => array( 'Empowering Livelihoods (Planned) - Daan Foundation', 'Planned: livelihood support is a future project of Daan Foundation, not active yet, and no donations are taken for it. Current work: kitchen, iftar, ration kit.' ),
		6783 => array( 'Orphan Sponsorship (Planned) - Daan Foundation', 'Planned: orphan sponsorship is a future project of Daan Foundation, not active yet, and no donations are taken for it. Current work: kitchen, iftar, ration kit.' ),
	);
}

function daan_survey_seo_row() {
	$id = is_singular() ? (int) get_queried_object_id() : 0;
	$m  = daan_survey_seo();
	return isset( $m[ $id ] ) ? $m[ $id ] : null;
}
foreach ( array( 'rank_math/frontend/title', 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/title' ) as $daan_f ) {
	add_filter( $daan_f, function ( $t ) {
		$r = daan_survey_seo_row();
		return $r ? $r[0] : $t;
	}, 240 );
}
foreach ( array( 'rank_math/frontend/description', 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/description' ) as $daan_f ) {
	add_filter( $daan_f, function ( $d ) {
		$r = daan_survey_seo_row();
		return $r ? $r[1] : $d;
	}, 240 );
}

/**
 * Survey item 8 (owner 2026-12-14): two links on closed-cause pages (inside the D-060 "Our current work" box),
 * two links in the site's existing button style. Text, URL and title of those pages unchanged.
 */
function daan_band_links_html() {
	$b = 'display:inline-flex;align-items:center;justify-content:center;min-height:44px;padding:10px 20px;border-radius:12px;font-weight:700;text-decoration:none;';
	return '<p class="daan-band-links" style="margin:12px 0 0;display:flex;flex-wrap:wrap;gap:10px;">'
		. '<a href="' . esc_url( home_url( '/ration-kit-distribution-india/' ) ) . '" style="' . $b . 'background:#C2410C;color:#fff;">Donate a Ration Kit</a>'
		. '<a href="' . esc_url( home_url( '/community-kitchen/' ) ) . '" style="' . $b . 'border:2px solid #C2410C;color:#C2410C;">Support our Community Kitchen</a>'
		. '</p>';
}

/**
 * D-060 (owner 2026-12-14): silence on religious heads. Closed-cause pages show this neutral box
 * (site's existing notice component) instead of any "no longer accepts" line.
 */
function daan_current_work_box() {
	return '<section class="bg-orange-50 rounded-xl p-6 border border-orange-200 daan-current-work" style="margin:0 0 24px;">'
		. '<h3 class="font-bold text-orange-800 mb-1">Our current work</h3>'
		. '<p class="text-sm text-orange-700" style="margin:0;">Ration kits for families in need, and hot meals at our Community Kitchen in Amroha.</p>'
		. daan_band_links_html()
		. '</section>';
}
add_shortcode( 'daan_current_work', 'daan_current_work_box' );
