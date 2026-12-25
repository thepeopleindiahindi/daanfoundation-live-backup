<?php
/**
 * D-043 (owner, 2026-11-28): Community Kitchen closed in Ramadan; iftar kit component; /ramadan/ hero preload.
 * Ramadan dates: settings "Ramadan start / end" (options daan_ramadan_start / daan_ramadan_end, YYYY-MM-DD, IST).
 * Empty dates = never Ramadan = nothing is closed.
 */

/** True when today (IST) is between the Ramadan start and end settings (both inclusive). */
function daan_ramadan_now() {
	$s = (string) get_option( 'daan_ramadan_start', '' );
	$e = (string) get_option( 'daan_ramadan_end', '' );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $s ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $e ) ) {
		return false;
	}
	$d = wp_date( 'Y-m-d', time(), new DateTimeZone( 'Asia/Kolkata' ) );
	return $d >= $s && $d <= $e;
}

function daan_ck_closed_line() {
	return 'During Ramadan, our Community Kitchen is closed. In its place, we serve iftar to fasting people every day.';
}
function daan_iftar_button_html() {
	$url   = function_exists( 'daan_kit_url' ) ? daan_kit_url( 'iftar' ) : '/product/ramadan-iftar/';
	$price = '₹' . number_format_i18n( function_exists( 'daan_iftar_kit_price' ) ? daan_iftar_kit_price() : 91 );
	return '<a href="' . esc_url( $url ) . '" style="display:inline-block;margin-top:10px;background:#C2410C;color:#fff;font-weight:700;padding:10px 18px;border-radius:10px;text-decoration:none;">Sponsor an Iftar kit (' . esc_html( $price ) . ')</a>';
}
/** Small info line (always shown on kitchen pages). */
function daan_ck_note_html() {
	return '<p class="daan-ck-ramadan" style="border-left:4px solid #7C3AED;background:#F5F3FF;color:#3B0764;padding:10px 14px;border-radius:8px;margin:0 0 18px;">' . esc_html( daan_ck_closed_line() ) . ' <a href="' . esc_url( home_url( '/ramadan/' ) ) . '" style="color:#5B21B6;font-weight:700;text-decoration:underline;">Iftar donation</a></p>';
}
/** Notice while Ramadan is on: Community Kitchen donations are closed; button to Iftar. */
function daan_ck_closed_notice_html() {
	return '<div class="daan-ck-closed" role="status" style="border:2px solid #C4B5FD;background:#F5F3FF;border-radius:14px;padding:16px 18px;margin:0 0 20px;"><p style="margin:0;font-weight:700;color:#3B0764;">' . esc_html( daan_ck_closed_line() ) . '</p><p style="margin:6px 0 0;color:#4C1D95;">Community Kitchen donations are paused until Ramadan ends.</p>' . daan_iftar_button_html() . '</div>';
}

/* ---- Switch: Community Kitchen donations closed during Ramadan ---- */
function daan_is_ck_product( $product ) {
	return $product && 'community-kitchen' === $product->get_slug();
}
add_filter( 'woocommerce_is_purchasable', function ( $ok, $product ) {
	return ( daan_ramadan_now() && daan_is_ck_product( $product ) ) ? false : $ok;
}, 20, 2 );
add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( daan_ramadan_now() && daan_is_ck_product( wc_get_product( $product_id ) ) ) {
		wc_add_notice( daan_ck_closed_line(), 'error' );
		return false;
	}
	return $ok;
}, 20, 2 );
// Product page: line always; notice + Iftar button while Ramadan is on.
add_action( 'woocommerce_single_product_summary', function () {
	if ( ! daan_is_ck_product( wc_get_product( get_queried_object_id() ) ) ) {
		return;
	}
	echo daan_ramadan_now() ? daan_ck_closed_notice_html() : daan_ck_note_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}, 4 );

/* ---- "Outside Ramadan" on the kitchen figure (one rule for theme + DB text, meta and schema) ---- */
function daan_outside_ramadan_text( $html ) {
	$rules = array(
		'/(100[–-]120 (?:people|persons)(?: in need)?(?: fed)?) every day of the year/iu' => '$1 every day outside Ramadan',
		'/(100[–-]120 (?:people|persons)(?: in need)?(?: fed)? (?:every day|daily|a day))(?! outside Ramadan| \(outside Ramadan\))/u' => '$1 outside Ramadan',
		'/(100[–-]120 People(?: Fed)? Every Day)(?! \(outside)/u' => '$1 (outside Ramadan)',
		'/(?<=>)(People Fed Every Day)(?! \(outside)/u' => '$1 (outside Ramadan)',
		"/(100[–-]120 Daily)(?! \(outside)/u" => '$1 (outside Ramadan)',
		'/\bEvery day, our Community Kitchen\b/u' => 'Every day outside Ramadan, our Community Kitchen',
		'/(People Fed Every Day) · Since 2020/u' => '$1 (outside Ramadan) · Since 2020',
		'/\bEvery day, (100[–-]120 people)/u' => 'Every day outside Ramadan, $1',
		'#(100[–-]120 people(?: in need)?</strong>) every day(?! outside Ramadan)#u' => '$1 every day outside Ramadan',
		'/(for 100[–-]120 people),(?= distributed)/u' => '$1 (outside Ramadan),',
	);
	return preg_replace( array_keys( $rules ), array_values( $rules ), $html );
}
add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	ob_start( function ( $html ) {
		return ( false === strpos( $html, '120' ) && false === strpos( $html, 'Every day, our Community Kitchen' ) ) ? $html : daan_outside_ramadan_text( $html );
	} );
}, 1 );

/* ---- "Closed in Ramadan" line on kitchen and ration posts ---- */
add_filter( 'the_content', function ( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() || ! function_exists( 'daan_related_groups' ) ) {
		return $content;
	}
	$slug = get_post_field( 'post_name', get_the_ID() );
	$g    = daan_related_groups();
	$all  = array_merge( $g['kitchen']['slugs'], $g['ration']['slugs'], array( 'ration-kit-distribution-india' ) );
	if ( in_array( $slug, $all, true ) && false !== stripos( wp_strip_all_tags( $content ), 'community kitchen' ) ) {
		$content .= daan_ck_note_html();
	}
	return $content;
}, 29 );

/* ---- Iftar kit component [daan_iftar_kit_list] (D-012 items setting; prices from settings) ---- */
function daan_iftar_items_list() {
	$t = function_exists( 'daan_iftar_kit_items_text' ) ? daan_iftar_kit_items_text() : '';
	return array_values( array_filter( array_map( 'trim', explode( '·', $t ) ) ) );
}
function daan_iftar_item_icon( $name ) {
	$n = strtolower( $name );
	foreach ( array( 'biryani' => '🍛', 'date' => '🌴', 'banana' => '🍌', 'fruit' => '🍌', 'egg' => '🥚', 'drink' => '🥤' ) as $k => $i ) {
		if ( false !== strpos( $n, $k ) ) {
			return $i;
		}
	}
	return '🍽️';
}
add_shortcode( 'daan_iftar_kit_list', function () {
	$items = daan_iftar_items_list();
	if ( count( $items ) < 2 ) { // setting is a plain sentence: show it as text
		return '<p>' . esc_html( function_exists( 'daan_iftar_kit_items_text' ) ? daan_iftar_kit_items_text() : '' ) . '</p>';
	}
	$price = '₹' . number_format_i18n( function_exists( 'daan_iftar_kit_price' ) ? daan_iftar_kit_price() : 91 );
	$h  = '<style id="daan-iftar-kit-css">.daan-ik{margin:12px 0 20px}.daan-ik-hl{display:flex;flex-wrap:wrap;gap:6px 10px;align-items:center;margin:0 0 14px;padding:12px 16px;border-radius:14px;background:#FFF7ED;border:2px solid #FDBA74;color:#9A3412;font-weight:800;font-size:1.0625rem}.daan-ik-grid{display:grid;grid-template-columns:1fr;gap:10px}@media(min-width:640px){.daan-ik-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(min-width:1100px){.daan-ik-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}.daan-ik-card{display:flex;gap:12px;align-items:flex-start;background:#fff;border:1px solid #E2E8F0;border-radius:14px;padding:12px 14px}.daan-ik-icon{flex:0 0 40px;height:40px;border-radius:10px;background:#FFF7ED;display:flex;align-items:center;justify-content:center;font-size:1.375rem}.daan-ik-name{font-weight:700;color:#111827}.daan-ik-sub{display:block;font-size:.875rem;color:#64748B;margin-top:2px}.daan-ik-when{margin:12px 0 0;color:#334155}@media(max-width:767px){.daan-ik-hl,.daan-ik-when{padding-right:48px}.daan-ik-card{padding-right:44px}}</style>';
	$h .= '<div class="daan-ik"><div class="daan-ik-hl"><span>' . esc_html( $price ) . ' per kit</span><span aria-hidden="true">·</span><span>200–300 fasting people every day in Ramadan</span></div><div class="daan-ik-grid">';
	foreach ( $items as $it ) {
		$main = $it;
		$sub  = '';
		if ( preg_match( '/^(.*?)\s*\((.+)\)\s*$/u', $it, $m ) ) {
			$main = $m[1];
			$sub  = $m[2];
		}
		$h .= '<div class="daan-ik-card"><span class="daan-ik-icon" aria-hidden="true">' . daan_iftar_item_icon( $main ) . '</span><span><span class="daan-ik-name">' . esc_html( $main ) . '</span>' . ( '' !== $sub ? '<span class="daan-ik-sub">' . esc_html( ucfirst( $sub ) ) . '</span>' : '' ) . '</span></div>';
	}
	return $h . '</div><p class="daan-ik-when"><strong>When and where:</strong> served after Asr at our Community Kitchen in Amroha; people may take the kit home. We do not provide Sehri.</p></div>';
} );

// Iftar product: component, steps, FAQ under the price/stepper.
add_action( 'woocommerce_after_single_product_summary', function () {
	if ( 'ramadan-iftar' !== get_post_field( 'post_name', get_queried_object_id() ) ) {
		return;
	}
	$price = '₹' . number_format_i18n( function_exists( 'daan_iftar_kit_price' ) ? daan_iftar_kit_price() : 91 );
	$faq   = array(
		array( 'Iftar kit kitne ka hai?', 'One Iftar kit is ' . $price . '. Choose any number of kits; the total is worked out for you.' ),
		array( 'Iftar kit me kya milta hai?', function_exists( 'daan_iftar_kit_items_text' ) ? daan_iftar_kit_items_text() : '' ),
		array( 'Iftar kab aur kahan diya jata hai?', 'After Asr during Ramadan, at our Community Kitchen in Amroha, Uttar Pradesh. People may take the kit home. We do not provide Sehri.' ),
		array( 'Kya ye iftar kit fidya ya fitrana hai?', 'No. An Iftar kit is not Fidyah or Fitrana.' ),
		array( 'Ramadan se pehle donate karein to?', 'Your kits are kept for Ramadan 2027 (expected around February 2027, by moon sighting).' ),
		daan_k_where_faq( ' What happens to any iftar money left after Ramadan is explained in section 29.' ), // E-1226-K
	);
	echo '<section class="daan-iftar-more" style="max-width:1280px;margin:32px auto 0;padding:0 16px;"><h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 12px;">What Is in One Iftar Kit</h2>' . do_shortcode( '[daan_iftar_kit_list]' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		. '<h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:28px 0 12px;">How Your Iftar Donation Reaches a Fasting Person</h2>' . do_shortcode( '[daan_hub_steps type="iftar"]' )
		. '<h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:28px 0 12px;">Aapke sawaal (FAQ)</h2>';
	foreach ( $faq as $q ) {
		echo '<details style="border:1px solid #E2E8F0;border-radius:12px;padding:12px 16px;margin:0 0 10px;background:#fff;"><summary style="font-weight:700;color:#111827;cursor:pointer;">' . esc_html( $q[0] ) . '</summary><p style="margin:8px 0 0;color:#334155;">' . esc_html( $q[1] ) . '</p></details>';
	}
	echo '</section>';
}, 8 );

// /ramadan/ hero: preload the WebP LCP image (same srcset as the hero).
add_action( 'wp_head', function () {
	if ( is_page( array( 'ramadan', 'zakat-al-fitr' ) ) && function_exists( 'daan_hero_srcset' ) ) {
		$set = daan_hero_srcset( '/images/hero-p-ramadan-iftar.webp' );
		echo '<link rel="preload" as="image" type="image/webp" fetchpriority="high" imagesrcset="' . esc_attr( $set ) . '" imagesizes="(min-width: 768px) 448px, calc(100vw - 32px)">' . "\n";
	}
}, 2 );

/* ---- Shorter SEO titles (owner, 2026-11-28): only where key words were cut (> 65 chars). H1/slug unchanged. ---- */
function daan_d043_titles() {
	$m  = function_exists( 'daan_meal_price' ) ? '₹' . number_format_i18n( daan_meal_price() ) : '₹60';
	$k  = function_exists( 'daan_kit_price' ) ? '₹' . number_format_i18n( daan_kit_price() ) : '₹1,586';
	$i  = function_exists( 'daan_iftar_kit_price' ) ? '₹' . number_format_i18n( daan_iftar_kit_price() ) : '₹91';
	$f  = function_exists( 'daan_fitrana_rate' ) ? '₹' . number_format_i18n( daan_fitrana_rate() ) : '₹90';
	return array(
		'page:home'              => 'Daan Foundation Amroha – Iftar, Ration Kits & Community Kitchen',
		'page:ramadan'           => 'Iftar Donation India – Sponsor Ramadan 2027 Iftar Kits (' . $i . ')',
		'page:community-kitchen' => 'Community Kitchen in Amroha: Free Meals, ' . $m . ' a Meal',
		'post:cooked-meal-or-ration-kit-how-to-help' => 'Cooked Meal (' . $m . ') ya Ration Kit (' . $k . '): Kaise Madad Karein',
		'post:lillah-sadaqah-zakat-me-farq' => 'Lillah, Sadaqah aur Zakat me Farq (Difference Explained)',
		'post:how-to-give-zakat-online-india-upi' => 'How to Give Zakat Online in India (UPI) – Step by Step',
		'post:iftar-ki-dua-roza-kholne-ki-dua' => 'Iftar Ki Dua (Roza Kholne Ki Dua): Arabic, Meaning, Sunnah',
		'post:fitrana-2027-india-amount' => 'Fitrana 2027 in India: Amount (from ' . $f . ') & How to Give',
		'post:whats-inside-iftar-kit' => "What's Inside an Iftar Kit (" . $i . ')? Ramadan 2027 Iftar Kit',
		'post:ration-kit-list-price' => 'Ration Kit List & Price 2027 (' . $k . '): What a Family Gets',
		'post:sood-ka-paisa-kahan-de-bank-interest-ration-kit' => 'Sood ka Paisa Kahan De? Bank Interest to Ration Kits',
		'post:roza-iftar-karane-ka-sawab' => 'Roza Iftar Karane ka Sawab – Hadith (Tirmidhi 807)',
		'post:inside-amroha-community-kitchen' => 'Inside Our Amroha Community Kitchen | Daan Foundation',
		'post:behind-the-scenes-how-we-cook-1000-meals-a-day' => 'How Our Amroha Community Kitchen Cooks for 100–120 People',
		'post:kaffara-missed-ramadan-fast' => 'Kaffara for a Missed Ramadan Fast: Meaning, Amount & Rules',
		'post:ration-kit-distribution-india' => 'Ration Kit Donation for Poor Families in India (' . $k . ')',
		'post:how-%e2%82%b955-can-feed-a-hungry-person-for-a-day-a-ground-reality-from-the-daan-foundations-community-kitchen' => 'How ' . $m . ' Feeds a Hungry Person a Full Meal – Amroha Kitchen',
		'post:reliable-ramadan-iftar-donation-websites' => 'Is a Ramadan Donation Website Genuine? A Checklist',
		'post:where-does-your-iftar-donation-go' => 'From Payment to Plate: How an Iftar Kit Reaches a Fasting Person',
		'post:ramadan-2026-iftar-donation-guide-how-to-support-families-in-need' => 'Ramadan 2026 Guide: Zakat, Sadaqah & Families (Archive)',
	);
}
add_filter( 'rank_math/frontend/title', function ( $t ) {
	$k = function_exists( 'daan_seo27_key' ) ? daan_seo27_key() : '';
	if ( is_front_page() ) {
		$k = 'page:home';
	}
	$m = daan_d043_titles();
	return ( $k && isset( $m[ $k ] ) ) ? $m[ $k ] : $t;
}, 100 );
