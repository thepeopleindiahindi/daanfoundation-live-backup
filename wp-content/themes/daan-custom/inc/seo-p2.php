<?php
/**
 * SEO Phase 2 (owner 2026-12-15): money pages.
 *
 * Six URLs only: ration hub (post), /community-kitchen/, /winter-appeal/ and the products
 * blanket-daan, lihaf-daan, ration-kit-donation. For each: a lead (first 100 words: what,
 * price from settings, who, where, the primary keyword once), a "What your ₹X does" box,
 * "How it reaches" in 4 steps, a 5–6 question FAQ (FAQPage schema = the same text),
 * links to 2 related money pages + 1 trust page, title/meta without price, Product +
 * BreadcrumbList schema. Only facts already on the site. No religious heads (D-060), no 80G.
 *
 * URL, slug and H1 unchanged. Uses the existing components (d046 block/list, page-data sections).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function daan_p2_money( $fn, $fallback ) {
	return '₹' . number_format_i18n( function_exists( $fn ) ? (float) call_user_func( $fn ) : $fallback );
}

/** Which of the six pages is being shown: hub, kitchen, winter, blanket, lihaf, ration (or ''). */
function daan_p2_key() {
	static $key = null;
	if ( null !== $key ) {
		return $key;
	}
	$key = '';
	if ( is_admin() ) {
		return $key;
	}
	$id   = get_queried_object_id();
	$slug = $id ? get_post_field( 'post_name', $id ) : '';
	if ( is_singular( 'post' ) && 'ration-kit-distribution-india' === $slug ) {
		$key = 'hub';
	} elseif ( is_page( 'community-kitchen' ) ) {
		$key = 'kitchen';
	} elseif ( is_page( 'winter-appeal' ) ) {
		$key = 'winter';
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		$map = array( 'blanket-daan' => 'blanket', 'lihaf-daan' => 'lihaf', 'ration-kit-donation' => 'ration' );
		$key = $map[ $slug ] ?? '';
	}
	return $key;
}

/** All texts for one page. */
function daan_p2_data( $k ) {
	$kit     = daan_p2_money( 'daan_kit_price', 1586 );
	$meal    = daan_p2_money( 'daan_meal_price', 60 );
	$blanket = daan_p2_money( 'daan_blanket_price', 450 );
	$lihaf   = daan_p2_money( 'daan_lihaf_price', 1000 );
	$season  = function_exists( 'daan_winter_season_text' ) ? daan_winter_season_text() : '1 November to 15 February';
	$groups  = function_exists( 'daan_kit_groups' ) ? daan_kit_groups() : array( 'count' => 18, 'weight' => 'about 20 kg' );
	$n       = (int) $groups['count'];
	$items   = 'aata, chawal, five dals, kala chana, aaloo, refined oil, cheeni, namak, haldi, lal mirch, dhaniya, garam masala, chai patti and surf';
	$receipt = array( 'Receipt by email', 'Once your payment is confirmed, you receive a receipt by email showing our PAN.' );
	$trust_g = array( '/how-to-check-an-ngo-before-you-donate/', 'How to check an NGO before you donate' );
	$trust_a = array( '/about/', 'About Daan Foundation' );
	$where   = daan_k_where_faq(); // E-1226-K
	$winter_upd = 'For most donations, we email you updates when it is received, packed and distributed.';

	$d = array(
		'hub'     => array(
			'name'  => 'Ration Kit Donation for Poor Families in India',
			'lead'  => 'Ration kit donation is a simple way to stand beside one family. ' . $kit . ' fills their kitchen with ' . $n . ' essentials: aata, chawal, five dals, oil, cheeni, spices and more, ' . $groups['weight'] . '. They cook what they like, at home, together. The weight may be up to 2% more or less (±2%). We make every effort to make sure the weight is never less.',
			'box_t' => 'What your ' . $kit . ' does',
			'box'   => array( 'One complete ration kit for one family: ' . $n . ' essential items, ' . $groups['weight'] . '.', 'Packed with care by our team, with the full list on this page.', 'Handed to a family in need as their own.' ),
			'steps' => array(
				array( 'You donate', 'Choose the number of ration kits (' . $kit . ' each) and pay by Indian UPI.' ),
				$receipt,
				array( 'Packed with care', 'Our team packs your kit with all ' . $n . ' items.' ),
				array( 'Delivered, with updates', 'The kit is handed to a family in need. For most donations, we email you updates when your kit is packed, scheduled and delivered.' ),
			),
			'faq'   => array(
				array( 'What is a ration kit?', 'A ration kit is a set of dry food and household items for a family. Our kit has ' . $n . ' essential items: ' . $items . '. It is packed with care and given to a family in need.' ),
				array( 'Rashan kit kitne ka hai?', 'One complete ration kit is ' . $kit . ', including transport.' ),
				array( 'Rashan kit me kya kya milta hai?', $n . ' essential items: ' . $items . '. The full list with quantities is on this page.' ),
				array( 'Rashan kit kaise de?', 'Open the Ration Kit page, choose how many kits, and pay by UPI. We deliver each kit to a family in need.' ),
				array( 'Where does Daan Foundation work?', 'Our ration kits and our Community Kitchen are based in Amroha, Uttar Pradesh, India.' ),
				array( 'How can I check an NGO before I donate?', 'Look for details you can check yourself. Daan Foundation is a registered public charitable trust (Registration No. 149/11-20/302, Tehsil Amroha) with NGO Darpan ID UP/2024/0462835. Our guide lists what else to check.' ),
				$where,
			),
			'links' => array( array( '/product/ration-kit-donation/', 'Donate a ration kit online' ), array( '/community-kitchen/', 'Our Community Kitchen' ), $trust_g ),
			'crumb' => array(),
		),
		'ration'  => array(
			'name'  => 'Ration Kit Donation',
			'lead'  => 'Donate ration kit online and picture one kitchen: a mother opens the kit and finds 5 kg aata, 5 kg chawal, five dals, aaloo, oil, spices and chai patti. She decides what to cook tonight. ' . $kit . ' gives one family all ' . $n . ' items, ' . $groups['weight'] . ', to keep as their own. The weight may be up to 2% more or less (±2%). We make every effort to make sure the weight is never less.',
			'box_t' => 'What your ' . $kit . ' does',
			'box'   => array( 'One complete ration kit for one family: ' . $n . ' essential items, ' . $groups['weight'] . '.', 'Packed with care by our team.', 'Handed to a family in need as their own.' ),
			'steps' => array(
				array( 'You donate', 'Choose the number of kits on this page and pay by Indian UPI.' ),
				$receipt,
				array( 'Packed with care', 'Our team packs your kit with all ' . $n . ' items listed above.' ),
				array( 'You will hear from us', 'First a receipt with our PAN. Then, for most donations, a short mail when your kit is packed, when it is scheduled and when a family has received it.' ),
			),
			'faq'   => array(
				array( 'How do I donate a ration kit online?', 'Choose the number of kits on this page, press Donate a Ration Kit and pay by Indian UPI. You receive a receipt by email.' ),
				array( 'How much is one ration kit?', 'One ration kit is ' . $kit . ', including transport.' ),
				array( 'What is in the ration kit?', $n . ' essential items (' . $groups['weight'] . '): ' . $items . '. Weight may be up to 2% more or less (±2%).' ),
				array( 'Who receives the ration kit?', 'A family in need. Kits are given according to need, and the family receives the kit as their own.' ),
				array( 'Do you give ration kits outside Amroha?', 'Mainly in Amroha, Uttar Pradesh. Where there is need, and the arrangements allow, we can also arrange kits for families in other cities of India.' ), // D-085
				array( 'What is the best way to donate food?', 'A ration kit gives a family dry food to cook at home. A meal at our Community Kitchen gives one person a hot meal for ' . $meal . '. You can choose either.' ),
				array( 'Will I know when my kit is delivered?', 'For most donations, we email you updates when your kit is packed, scheduled and delivered.' ),
				$where,
				array( 'Which family gets my kit?', 'One in need, mainly in and around Amroha, chosen according to need. We respect the family\'s privacy, so we do not routinely send photos of who received a kit (Terms, section 42).' ),
			),
			'links' => array( array( '/ration-kit-distribution-india/', 'Ration kit donation for poor families' ), array( '/community-kitchen/', 'Our Community Kitchen' ), $trust_g ),
			'crumb' => array( '/ration-kit-distribution-india/', 'Ration Kit Donation for Poor Families in India' ),
		),
		'kitchen' => array(
			'name'  => 'Community Kitchen',
			'lead'  => 'Our community kitchen in Amroha, Uttar Pradesh, India, welcomes 100–120 people in need to a hot, freshly cooked meal every day outside Ramadan, and has done so since 2020. With ' . $meal . ', you can give one person a full meal, served with respect. Choose how many meals you would like to give, by Indian UPI.',
			'box_t' => 'What your ' . $meal . ' does',
			'box'   => array( 'One hot, freshly cooked meal for one person in need.', 'Cooked every day in our kitchen in Amroha.', 'Part of the 100–120 meals we serve every day.' ),
			'steps' => array(
				array( 'You donate', 'Choose the number of meals (' . $meal . ' each) and pay by Indian UPI.' ),
				$receipt,
				array( 'Cooked fresh in Amroha', 'Meals are cooked every day at our Community Kitchen in Amroha, Uttar Pradesh.' ),
				array( 'Served, with an update', 'A hot meal is served to people in need. For most donations, we email you a short update once your donation has been used in the kitchen.' ),
			),
			'faq'   => array(
				array( 'What is a community kitchen?', 'A kitchen that cooks and serves free meals to people in need. Ours in Amroha, Uttar Pradesh, serves a hot, freshly cooked meal to 100–120 people every day outside Ramadan.' ),
				array( 'How much is one meal?', $meal . ' feeds one person a full meal.' ),
				array( 'How many people do you feed?', '100–120 people in need every day outside Ramadan, and on special days and occasions, many more.' ),
				array( 'Since when has the kitchen been running?', 'Since 2020. We have kept it running, day after day.' ),
				array( 'Is the kitchen open during Ramadan?', 'No. During Ramadan our Community Kitchen is closed. In its place, we serve iftar to fasting people every day.' ),
				array( 'How can I donate food to poor people in India?', 'You can sponsor meals here: choose the number of meals and pay by Indian UPI. We cook and serve them in Amroha. You can also give a ration kit to a family.' ),
				$where,
				array( 'Will I hear back?', 'You get a receipt by email. For most donations, a short mail also tells you when your gift has been used in the kitchen.' ),
			),
			'links' => array( array( '/ration-kit-distribution-india/', 'Ration kit donation for poor families' ), array( '/winter-appeal/', 'Blanket donation for the poor' ), $trust_a ),
			'crumb' => array(),
		),
		'winter'  => array(
			'name'  => 'Blanket Donation for the Poor',
			'lead'  => 'Blanket donation for poor people can make a cold night gentler. ' . $blanket . ' gives one warm blanket to a person in need, and ' . $lihaf . ' gives a thick cotton lihaf for the harshest cold. Our team hands them over with care and respect. You can give by Indian UPI, and we will email you a receipt.',
			'box_t' => 'What your ' . $blanket . ' or ' . $lihaf . ' does',
			'box'   => array( $blanket . ': one warm blanket for one person in need this winter.', $lihaf . ': one thick cotton lihaf, filled with cotton, about 3 kg including cover, made locally in Amroha. Weight may be up to 5% more or less (±5%).', 'Each family receives at most 2 lihaf.' ),
			'steps' => array(
				array( 'You donate', 'Choose a blanket or a lihaf and the number, and pay by Indian UPI.' ),
				$receipt,
				array( 'Prepared with care', 'Our team gets your blanket or lihaf ready for distribution.' ),
				array( 'Given, with updates', 'It is given to a person or family in need. ' . $winter_upd ),
			),
			'faq'   => array(
				array( 'Where can I donate blankets in India?', 'You can donate a blanket online on this page from anywhere in India, by Indian UPI. Our team gives it to a person in need.' ),
				array( 'How much is one blanket or lihaf?', 'One blanket is ' . $blanket . '. One lihaf is ' . $lihaf . '.' ),
				array( 'Blanket ya lihaf, kya dein?', 'A blanket is a warm blanket for a person in need this winter. A lihaf is a thick cotton quilt for harsh cold, warmer than a blanket. You can give either, or both.' ),
				array( 'When can I donate a blanket or a lihaf?', 'In the winter season, from ' . $season . '. Outside the season this page stays open.' ),
				array( 'Can I donate warm clothes?', 'We do not buy clothes. Donors give clean warm clothes in good condition, and we pass them to people in need. Call or WhatsApp +91 95282 06525.' ),
				array( 'Will I know when my blanket or lihaf is given?', 'You receive a receipt by email. ' . $winter_upd ),
			),
			'links' => array( array( '/product/blanket-daan/', 'Donate a blanket online' ), array( '/product/lihaf-daan/', 'Lihaf Daan (Winter Quilt)' ), $trust_a ),
			'crumb' => array(),
		),
		'blanket' => array(
			'name'  => 'Blanket Daan (Winter Blanket)',
			'lead'  => 'Donate blanket online for someone who feels the cold most after dark. ' . $blanket . ' gives one person a warm blanket, handed over by our team in and around Amroha. It is help they can use from the very first night. Open from ' . $season . '.',
			'box_t' => 'What your ' . $blanket . ' does',
			'box'   => array( 'One blanket, one person, one winter.', 'Our team, which has worked in Amroha since 2020, gives it where the need is.', 'Covering someone in the cold is one of the simplest kindnesses there is.' ),
			'steps' => array(
				array( 'You donate', 'Choose the number of blankets (' . $blanket . ' each) and pay by Indian UPI.' ),
				$receipt,
				array( 'Packed with care', 'Our team gets your blanket ready for distribution.' ),
				array( 'You will hear from us', 'A receipt with our PAN, and for most donations a short mail when your blanket is packed and when it has been given.' ),
			),
			'faq'   => array(
				array( 'How do I donate a blanket online?', 'Choose the number of blankets on this page, press Donate a Blanket and pay by Indian UPI. You receive a receipt by email.' ),
				array( 'How much is one blanket?', 'One blanket is ' . $blanket . '. You can donate 1 to 50 blankets at a time.' ),
				array( 'Who receives the blanket?', 'A person in need this winter.' ),
				array( 'When is Blanket Daan open?', 'In the winter season, from ' . $season . '.' ),
				array( 'Will I know when my blanket is given?', 'You receive a receipt by email. ' . $winter_upd ),
				$where,
				array( 'What if more blankets are given than needed this season?', 'The remaining amount is used for blankets in the next winter distribution (Terms, section 40E-1).' ),
			),
			'links' => array( array( '/winter-appeal/', 'Blanket donation for the poor' ), array( '/product/lihaf-daan/', 'Lihaf Daan (Winter Quilt)' ), $trust_a ),
			'crumb' => array( '/winter-appeal/', 'Blanket Donation for the Poor' ),
		),
		'lihaf'   => array(
			'name'  => 'Lihaf Daan (Winter Quilt)',
			'lead'  => 'Lihaf daan is for the nights when a thin sheet is not enough. ' . $lihaf . ' gives a family one thick cotton lihaf, about 3 kg with its cover, filled by hand and made in Amroha. Weight may be up to 5% more or less (±5%). Open from ' . $season . '.',
			'box_t' => 'What your ' . $lihaf . ' does',
			'box'   => array( 'One lihaf a family can sleep under this winter.', 'Warmer than a blanket and stitched so the cotton stays in place.', 'Each family gets at most 2, so more families are covered.', 'A lihaf made in Amroha, given in Amroha: the work and the warmth both stay close to home.', 'We have worked in Amroha since 2020. The Winter Relief photos on this page are from our own distribution in December 2026.' ),
			'steps' => array(
				array( 'You donate', 'Choose the number of lihaf (' . $lihaf . ' each) and pay by Indian UPI.' ),
				$receipt,
				array( 'Made and packed with care', 'Our team gets your lihaf ready for distribution.' ),
				array( 'You will hear from us', 'A receipt with our PAN, and for most donations a short mail when your lihaf is packed and when a family has received it.' ),
			),
			'faq'   => array(
				array( 'What is lihaf daan?', 'Giving a lihaf, a thick cotton quilt, to a family in need for winter. Ours are filled with mixed cotton, about 3 kg including cover, stitched so the filling stays in place, and made locally in Amroha. Weight may be up to 5% more or less (±5%).' ),
				array( 'How much is one lihaf?', 'One lihaf is ' . $lihaf . '. You can donate 1 to 50 lihaf at a time.' ),
				array( 'How many lihaf does one family get?', 'Each family receives at most 2 lihaf.' ),
				array( 'Is a lihaf warmer than a blanket?', 'Yes. A lihaf filled with cotton is warmer, so we give it for the harshest cold.' ),
				array( 'When can I donate a lihaf?', 'In the winter season, from ' . $season . '.' ),
				$where,
			),
			'links' => array( array( '/winter-appeal/', 'Blanket donation for the poor' ), array( '/product/blanket-daan/', 'Donate a blanket online' ), $trust_a ),
			'crumb' => array( '/winter-appeal/', 'Blanket Donation for the Poor' ),
		),
	);
	return $d[ $k ] ?? null;
}

/* ---------- HTML parts (existing look: d046 list/block, orange note box) ---------- */

function daan_p2_lead_html( $k ) {
	$d = daan_p2_data( $k );
	return '<p class="daan-p2-lead" style="font-size:1.0625rem;line-height:1.7;color:#1F2937;margin:0 0 16px;">' . esc_html( $d['lead'] ) . '</p>';
}
function daan_p2_box_html( $k ) {
	$d = daan_p2_data( $k );
	return '<section class="daan-p2-box" style="margin:20px 0;padding:16px 18px;border-radius:14px;background:#FFF7ED;border:2px solid #FDBA74;">'
		. '<h2 style="font-size:1.25rem;font-weight:800;color:#9A3412;margin:0 0 8px;">' . esc_html( $d['box_t'] ) . '</h2>'
		. daan_d046_list( $d['box'], false ) . '</section>';
}
function daan_p2_steps_html( $k ) {
	$d = daan_p2_data( $k );
	$t = in_array( $k, array( 'kitchen' ), true ) ? 'How your meal reaches a person' : ( in_array( $k, array( 'hub', 'ration' ), true ) ? 'How your ration kit reaches a family' : 'How it reaches a family' );
	return daan_d046_block( $t, daan_d046_list( $d['steps'], true ) );
}
function daan_p2_faq_html( $k ) {
	$d = daan_p2_data( $k );
	$h = '<section class="daan-p2-faq"><h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:28px 0 12px;">Frequently asked questions</h2><div style="display:grid;gap:10px;">';
	foreach ( $d['faq'] as $p ) {
		$h .= '<div style="background:#fff;border:1px solid #E2E8F0;border-radius:12px;padding:14px 16px;"><h3 style="font-size:1rem;font-weight:700;color:#111827;margin:0 0 4px;">' . esc_html( $p[0] ) . '</h3><p style="margin:0;color:#334155;line-height:1.6;">' . esc_html( $p[1] ) . '</p></div>';
	}
	return $h . '</div></section>';
}
function daan_p2_links_html( $k ) {
	$d = daan_p2_data( $k );
	$a = array();
	foreach ( $d['links'] as $l ) {
		$a[] = '<a href="' . esc_url( home_url( $l[0] ) ) . '" style="color:#C2410C;font-weight:600;">' . esc_html( $l[1] ) . '</a>';
	}
	return '<p class="daan-p2-links" style="margin:20px 0;color:#334155;">See also: ' . implode( ' · ', $a ) . '</p>';
}

/* ---------- Ration hub (post): lead on top; box, steps, FAQ, links replace the old blocks ---------- */

add_filter( 'the_content', function ( $c ) {
	if ( 'hub' === daan_p2_key() && in_the_loop() && is_main_query() ) {
		$c = daan_p2_lead_html( 'hub' ) . $c;
	}
	return $c;
}, 999 );

/* ---------- Pages with structured data: hero line = lead; sections swapped in place ---------- */

add_filter( 'daan_page_data', function ( $data, $slug ) {
	$k = array( 'community-kitchen' => 'kitchen', 'winter-appeal' => 'winter' )[ $slug ] ?? '';
	if ( ! $k || ! is_array( $data ) || is_admin() ) {
		return $data;
	}
	$d                         = daan_p2_data( $k );
	$data['hero_description']  = $d['lead'];
	$raw                       = function ( $html ) {
		return array( 'type' => 'shortcode', 'code' => $html );
	};
	$out     = array();
	$stories = null;
	if ( 'kitchen' === $k ) {
		foreach ( $data['sections'] as $i => $s ) {
			if ( 'testimonials' === ( $s['type'] ?? '' ) ) {
				$stories = $s;
				unset( $data['sections'][ $i ] );
			}
		}
	}
	foreach ( $data['sections'] as $s ) {
		$h = $s['heading'] ?? '';
		// Old "how it works" sections and the old FAQ are replaced by the new ones.
		if ( 'How It Works' === $h || 'How your lihaf reaches a family' === $h || 'faq' === ( $s['type'] ?? '' ) || 'Donate warm clothes' === $h ) {
			continue;
		}
		if ( 'cta' === ( $s['type'] ?? '' ) ) {
			$out[] = $raw( daan_p2_faq_html( $k ) . daan_p2_links_html( $k ) );
		}
		$out[] = $s;
		// Box and steps right after the first real section (kitchen: after "A Daily Mission"; winter: after the cards).
		if ( empty( $placed ) && ( ( 'kitchen' === $k && 'A Daily Mission Against Hunger' === $h ) || ( 'winter' === $k && 'Blanket Daan and Lihaf Daan' === $h ) ) ) {
			if ( $stories ) { // E-1226-K: the five real stories (words unchanged) right after the box.
				$out[] = $raw( daan_p2_box_html( $k ) );
				$out[] = $stories;
				$out[] = $raw( daan_p2_steps_html( $k ) );
			} else {
				$out[] = $raw( daan_p2_box_html( $k ) . daan_p2_steps_html( $k ) );
			}
			$placed = true;
		}
	}
	$data['sections'] = $out;
	return $data;
}, 10, 2 );

/* ---------- Products: lead under the heading; box + steps under the Donate box; FAQ + links after the description ---------- */

add_action( 'woocommerce_single_product_summary', function () {
	$k = daan_p2_key();
	if ( in_array( $k, array( 'blanket', 'lihaf', 'ration' ), true ) ) {
		echo daan_p2_lead_html( $k ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 3 );
add_action( 'woocommerce_after_single_product_summary', function () {
	$k = daan_p2_key();
	if ( in_array( $k, array( 'blanket', 'lihaf', 'ration' ), true ) ) {
		echo '<section class="daan-p2" style="max-width:1280px;margin:24px auto 0;padding:0 16px;">' . ( 'ration' === $k ? '' : daan_p2_box_html( $k ) ) . daan_p2_steps_html( $k ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 9 );
add_action( 'woocommerce_after_single_product_summary', function () {
	$k = daan_p2_key();
	if ( in_array( $k, array( 'blanket', 'lihaf', 'ration' ), true ) ) {
		echo '<section class="daan-p2" style="max-width:1280px;margin:0 auto;padding:0 16px;">' . daan_p2_faq_html( $k ) . daan_p2_links_html( $k ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 11 );

/* ---------- Title / meta (no price) and focus keyword map ---------- */

function daan_p2_meta() {
	return array(
		'ration'  => array( 'Donate Ration Kit Online for a Family in Need | Daan', 'Donate ration kit online: one complete kit of 18 essential items, given with care to a family in need. Pay by Indian UPI, get a receipt by email.' ),
		'kitchen' => array( 'Community Kitchen: Free Hot Meals for People in Need', 'Our community kitchen in Amroha, India, serves a hot meal to 100–120 people in need every day outside Ramadan, since 2020. Sponsor meals by Indian UPI.' ),
		'blanket' => array( 'Donate Blanket Online for the Poor This Winter | Daan', 'Donate blanket online: a warm blanket for a person in need this winter, given with care by our team. Pay by Indian UPI and get a receipt by email.' ),
		'hub'     => array( 'Ration Kit Donation for Poor Families in India | Daan', 'Ration kit donation for poor families in India: a complete kit of 18 essential items, given with care and respect. Pay by Indian UPI, get a receipt.' ),
		'winter'  => array( 'Blanket Donation for the Poor | Winter Relief | Daan', 'Blanket donation for poor people this winter: a warm blanket or a thick cotton lihaf, given with care. Pay by Indian UPI, get a receipt by email.' ),
		'lihaf'   => array( 'Lihaf Daan: Donate a Winter Quilt for the Poor', 'Lihaf daan: a thick cotton quilt filled with cotton, about 3 kg including cover, made locally in Amroha, for a family facing cold winter nights. Pay by Indian UPI.' ),
	);
}
add_filter( 'rank_math/frontend/title', function ( $t ) {
	$m = daan_p2_meta()[ daan_p2_key() ] ?? null;
	return $m ? $m[0] : $t;
}, 999 );
add_filter( 'rank_math/frontend/description', function ( $t ) {
	$m = daan_p2_meta()[ daan_p2_key() ] ?? null;
	return $m ? $m[1] : $t;
}, 999 );
foreach ( array( 'rank_math/opengraph/facebook/og_title', 'rank_math/opengraph/twitter/title' ) as $daan_p2_f ) {
	add_filter( $daan_p2_f, function ( $t ) {
		$m = daan_p2_meta()[ daan_p2_key() ] ?? null;
		return $m ? $m[0] : $t;
	}, 999 );
}
foreach ( array( 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/description' ) as $daan_p2_f ) {
	add_filter( $daan_p2_f, function ( $t ) {
		$m = daan_p2_meta()[ daan_p2_key() ] ?? null;
		return $m ? $m[1] : $t;
	}, 999 );
}

/* ---------- Schema: FAQPage = visible FAQ; BreadcrumbList; Product cleaned (price from settings, season) ---------- */

add_filter( 'rank_math/json_ld', function ( $data ) {
	$k = daan_p2_key();
	if ( ! $k ) {
		return $data;
	}
	$d   = daan_p2_data( $k );
	$url = get_permalink( get_queried_object_id() );
	if ( function_exists( 'daan_seo27_faq' ) ) {
		$data['faqPage'] = daan_seo27_faq( $url, $d['faq'] );
	}
	$crumbs = array( array( home_url( '/' ), 'Home' ) );
	if ( $d['crumb'] ) {
		$crumbs[] = array( home_url( $d['crumb'][0] ), $d['crumb'][1] );
	}
	$crumbs[] = array( $url, $d['name'] );
	$list     = array();
	foreach ( $crumbs as $i => $c ) {
		$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[1], 'item' => $c[0] );
	}
	$data['daanBreadcrumb'] = array( '@type' => 'BreadcrumbList', '@id' => $url . '#breadcrumb', 'itemListElement' => $list );

	if ( in_array( $k, array( 'blanket', 'lihaf', 'ration' ), true ) ) {
		$fn    = array( 'blanket' => 'daan_blanket_price', 'lihaf' => 'daan_lihaf_price', 'ration' => 'daan_kit_price' )[ $k ];
		$price = function_exists( $fn ) ? (float) call_user_func( $fn ) : 0;
		$open  = 'ration' === $k || ! function_exists( 'daan_winter_now' ) || daan_winter_now();
		foreach ( $data as $key => $node ) {
			if ( is_array( $node ) && 'Product' === ( $node['@type'] ?? '' ) ) {
				$data[ $key ]['name']        = $d['name'];
				$data[ $key ]['description'] = $d['lead'];
				$data[ $key ]['category']    = 'Donations';
				if ( isset( $data[ $key ]['offers'] ) && is_array( $data[ $key ]['offers'] ) ) {
					if ( $price > 0 ) {
						$data[ $key ]['offers']['price'] = number_format( $price, 2, '.', '' );
					}
					$data[ $key ]['offers']['priceCurrency'] = 'INR';
					$data[ $key ]['offers']['availability']  = $open ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';
				}
			}
		}
	}
	return $data;
}, 200 );

/* ---------- Speed (mobile LCP): drop stylesheets these two pages never use ---------- */
// Ration hub (post): no block markup, so wp-block-library is not needed.
// Community Kitchen: rendered from the theme template, not Elementor (same as legal pages, see
// performance-fixes.php), and has no WooCommerce markup: Elementor CSS, Font Awesome, Roboto and WooCommerce CSS go.
function daan_p2_drop_css() {
	$k = daan_p2_key();
	if ( 'hub' === $k ) {
		foreach ( array( 'wp-block-library', 'wc-blocks-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	} elseif ( 'kitchen' === $k ) {
		foreach ( array( 'elementor-frontend', 'elementor-gf-roboto', 'elementor-gf-robotoslab', 'elementor-post-3049', 'elementor-post-' . get_queried_object_id(), 'font-awesome-4-shim', 'font-awesome-5-all', 'elementor-icons', 'widget-heading', 'widget-image', 'widget-divider', 'widget-social-icons', 'e-apple-webkit', 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'wp-block-library', 'wc-blocks-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
		foreach ( array( 'font-awesome-4-shim' ) as $h ) {
			wp_dequeue_script( $h );
		}
	} elseif ( 'ration' === $k ) { // 2026-12-15: simple product, no gallery/tabs/reviews — variation, swatch and single-product scripts (+ underscore, wp-util) are not used here.
		foreach ( array( 'cfvsw_swatches_product', 'wc-add-to-cart-variation', 'wc-single-product' ) as $h ) {
			wp_dequeue_script( $h );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'daan_p2_drop_css', 999 );
add_action( 'wp_print_styles', 'daan_p2_drop_css', 999 );
add_action( 'wp_print_footer_scripts', 'daan_p2_drop_css', 1 );
// Ration product (2026-12-15): jQuery no longer blocks the first paint. WooCommerce's own scripts here are already
// deferred, deferred scripts run in order, and no inline script on this page needs jQuery before load.
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	if ( in_array( $handle, array( 'jquery-core', 'jquery-migrate' ), true ) && 'ration' === daan_p2_key() && false === strpos( $tag, ' defer' ) ) {
		$tag = str_replace( '<script ', '<script defer ', $tag );
	}
	return $tag;
}, 10, 2 );

// Mobile LCP: the first layout of these long pages was the main cost (trace, 2026-12-15). Sections below the
// first screen are laid out when they scroll into view (content-visibility); nothing changes on screen.
// Community Kitchen: preload its hero photo (the LCP image), same srcset/sizes as the <img>.
add_action( 'wp_head', function () {
	$k = daan_p2_key();
	if ( 'kitchen' === $k && function_exists( 'daan_hero_srcset' ) ) {
		echo '<link rel="preload" as="image" type="image/webp" fetchpriority="high" imagesrcset="' . esc_attr( daan_hero_srcset( '/images/hero-p-ck-serving.webp' ) ) . '" imagesizes="(min-width: 768px) 448px, calc(100vw - 32px)">' . "\n";
	}
	if ( 'winter' === $k && function_exists( 'daan_hero_srcset' ) ) { // 2026-12-17: /winter-appeal/ hero photo is the mobile LCP element.
		echo '<link rel="preload" as="image" type="image/webp" fetchpriority="high" imagesrcset="' . esc_attr( daan_hero_srcset( '/images/hero-p-lihaf-dist.webp' ) ) . '" imagesizes="(min-width: 768px) 448px, calc(100vw - 32px)">' . "\n";
	}
	if ( 'hub' === $k || 'kitchen' === $k ) {
		echo '<style id="daan-p2-cv">@media (max-width:1023px){.post-article .prose>:nth-child(n+8),.lg\:col-span-2.space-y-10>:nth-child(n+4),aside.lg\:col-span-1,footer.site-footer{content-visibility:auto;contain-intrinsic-size:auto 600px}}</style>' . "\n";
	}
	if ( 'ration' === $k ) { // 2026-12-15: same as hub/CK — sections below the summary are laid out when scrolled to (mobile only).
		echo '<style id="daan-p2-cv">@media (max-width:1023px){.daan-product-main div.product>section,aside.lg\:col-span-1,footer.site-footer{content-visibility:auto;contain-intrinsic-size:auto 600px}}</style>' . "\n";
	}
}, 2 );
