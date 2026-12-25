<?php
/**
 * D-048 (owner, 2026-12-09): Zakat, Sadaqah, Sadaqah Jariyah, Fidyah/Kaffarah, Fitrana and Eid Gifts are closed for good.
 * Their product URLs stay live (no redirect/draft), but they cannot be bought; the product page points to /donate/.
 * Old orders are not touched (digest buttons, auto-cancel and mails keep working on them).
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

/** Slugs of closed products. */
// D-054 (owner 2026-12-14): the general-charity / no-Zakat line on /donate/ and checkout was removed (DAAN_D048_GC_LINE no longer defined).
const DAAN_D048_RECEIPT_LINE = 'General Donation'; // D-054: label only.
const DAAN_D048_ZAKAT_PAGE_NOTE = 'Our current work: ration kits for families and meals at our Community Kitchen.'; // D-060: neutral
const DAAN_D058_NOTE = 'Our current work: ration kits for families and meals at our Community Kitchen.'; // D-058, D-060: neutral

function daan_d048_closed_slugs() {
	// D-058 (owner 2026-12-14): bank interest closed too (ration-kit-interest-money, bank-interest).
	return array( 'zakat', 'sadaqah', 'sadaqah-jariyah', 'fitrana-ration-kit', 'fidyah-kaffarah', 'fidya-and-kaffara', 'sadqah', 'ration-kit-interest-money', 'bank-interest' );
}

function daan_d048_is_closed( $product ) {
	if ( is_numeric( $product ) ) {
		$product = wc_get_product( $product );
	}
	if ( $product && function_exists( 'daan_kf_on' ) && daan_kf_is_product_id( $product->get_id() ) && daan_kf_on() ) {
		return false; // D-093: 6812 is the open Kaffarah (Qasam) product.
	}
	return $product && in_array( $product->get_slug(), daan_d048_closed_slugs(), true );
}

define( 'DAAN_D048_CLOSED_MSG', 'This cause is closed. You can give through our Donate page.' );

add_filter( 'woocommerce_is_purchasable', function ( $ok, $product ) {
	return daan_d048_is_closed( $product ) ? false : $ok;
}, 30, 2 );

add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( daan_d048_is_closed( $product_id ) ) {
		wc_add_notice( DAAN_D048_CLOSED_MSG, 'error' );
		return false;
	}
	return $ok;
}, 30, 2 );

// Safety net: a closed product already sitting in a cart is removed before checkout.
add_action( 'woocommerce_check_cart_items', function () {
	if ( ! WC()->cart ) {
		return;
	}
	foreach ( WC()->cart->get_cart() as $key => $item ) {
		if ( daan_d048_is_closed( $item['product_id'] ) ) {
			WC()->cart->remove_cart_item( $key );
			wc_add_notice( DAAN_D048_CLOSED_MSG, 'error' );
		}
	}
} );

// Link styled like the sidebar's existing Donate button (same inline style).
function daan_d048_button() {
	return '<p style="margin:0 0 16px;"><a href="' . esc_url( home_url( '/donate/' ) ) . '" style="display:block;width:100%;text-align:center;border-radius:12px;background:#B45309;color:#fff;padding:14px 0;font-size:1.125rem;font-weight:700;text-decoration:none;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);">Donate to our current causes</a></p>';
}

// Product page of a closed cause: the site's existing WooCommerce info notice + a link to /donate/.
add_action( 'woocommerce_single_product_summary', function () {
	if ( daan_d048_is_closed( get_queried_object_id() ) && ! daan_fk_page_open() ) { // D-073: not on /product/fidyah-kaffarah/
		$daan_slug = get_post_field( 'post_name', get_queried_object_id() );
		echo '<div class="woocommerce-info">' . esc_html( 'zakat' === $daan_slug ? DAAN_D048_ZAKAT_PAGE_NOTE : ( in_array( $daan_slug, array( 'ration-kit-interest-money', 'bank-interest' ), true ) ? DAAN_D058_NOTE : DAAN_D048_CLOSED_MSG ) ) . '</div>' . daan_d048_button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 3 );

// Donate buttons on the closed pages that point to a closed product go to /donate/ (pages stay live).
add_filter( 'the_content', function ( $html ) {
	if ( false === strpos( $html, '/product/' ) ) {
		return $html;
	}
	$kf = function_exists( 'daan_kf_on' ) && daan_kf_on() ? '' : 'fidyah-kaffarah|'; // D-093: Kaffarah links stay when open
	return preg_replace( '#(href=["\'])(?:https?://(?:www\.)?daanfoundation\.in)?/product/(?:zakat|sadaqah|sadaqah-jariyah|fitrana-ration-kit|' . $kf . 'fidya-and-kaffara|sadqah|ration-kit-interest-money|bank-interest)/?(["\'])#', '$1' . home_url( '/donate/' ) . '$2', $html );
}, 99 );

/** A9: posts kept out of the homepage lists (Zakat/Sadaqah/Fidya/Kaffarah/Fitrana titles). Pages stay live. */
function daan_d048_skip_post_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$ids = array_map( 'intval', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='post' AND post_status='publish' AND post_title REGEXP 'zakat|sadaq|sadqa|fidy|fidya|kaffar|fitra|eid gift|sood|bank interest'" ) );
	}
	return $ids;
}

/** Closed products are left out of product lists (shop loop, [products] shortcodes such as the empty cart). URLs and sitemap unchanged. */
function daan_d048_closed_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$in  = "'" . implode( "','", array_map( 'esc_sql', daan_d048_closed_slugs() ) ) . "'";
		$ids = array_map( 'intval', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type='product' AND post_name IN ($in)" ) );
	}
	return $ids;
}
add_action( 'woocommerce_product_query', function ( $q ) {
	$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), daan_d048_closed_ids() ) );
} );
add_filter( 'woocommerce_shortcode_products_query', function ( $args ) {
	$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), daan_d048_closed_ids() );
	return $args;
} );

// Batch 2: no links to closed-cause posts from blog lists, recent-posts sidebar, or Previous/Next (posts stay live + in sitemap).
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || is_feed() ) {
		return;
	}
	$is_list  = $q->is_main_query() && ( $q->is_home() || $q->is_category() || $q->is_tag() || $q->is_date() || $q->is_author() );
	$is_recent = ! $q->is_main_query() && 5 === (int) $q->get( 'posts_per_page' ) && $q->get( 'post__not_in' ) && is_singular( 'post' );
	if ( ( $is_list || $is_recent ) && ! $q->is_search() ) {
		$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), daan_d048_skip_post_ids() ) );
	}
} );
foreach ( array( 'get_previous_post_where', 'get_next_post_where' ) as $daan_hook ) {
	add_filter( $daan_hook, function ( $where ) {
		$ids = array_map( 'intval', daan_d048_skip_post_ids() );
		return $ids ? $where . ' AND p.ID NOT IN (' . implode( ',', $ids ) . ')' : $where;
	} );
}

/** Receipt line (owner 2026-12-09). Not shown on old orders made for a closed religious head (A-8: that Zakat stays separate). */
function daan_d048_receipt_line( $cause_text ) {
	if ( preg_match( '/zakat|fitra|fidy|fidya|kaffar/i', (string) $cause_text ) ) {
		return '';
	}
	return DAAN_D048_RECEIPT_LINE;
}
// WooCommerce customer e-mails (thank-you / on-hold / processing / completed): one line under the order table.
add_action( 'woocommerce_email_after_order_table', function ( $order, $sent_to_admin ) {
	if ( $sent_to_admin || ! $order instanceof WC_Order ) {
		return;
	}
	$names = array();
	foreach ( $order->get_items() as $it ) { $names[] = $it->get_name(); }
	$names[] = (string) $order->get_meta( '_daan_donation_cause' );
	$line = daan_d048_receipt_line( implode( ' ', $names ) );
	if ( $line ) {
		echo '<p>' . esc_html( $line ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 20, 2 );

/** The site's existing notice box (same classes as the page-content 'notice' section). */
function daan_d048_notice_html() {
	return function_exists( 'daan_current_work_box' ) ? daan_current_work_box() : ''; // D-060
}
// Zakat posts (title has Zakat) and the Zakat drive post: the notice on top; the rest of the post unchanged.
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$id = get_the_ID();
	if ( preg_match( '/zakat/i', get_the_title( $id ) ) || 'zakat-distribution-drive-2027' === get_post_field( 'post_name', $id ) ) {
		return daan_d048_notice_html() . $html;
	}
	if ( 'sood-ka-paisa-kahan-de-bank-interest-ration-kit' === get_post_field( 'post_name', $id ) ) { // D-058
		return str_replace( esc_html( DAAN_D048_ZAKAT_PAGE_NOTE ), esc_html( DAAN_D058_NOTE ), daan_d048_notice_html() ) . $html;
	}
	return $html;
}, 5 );

// Post tags named after a closed head (Zakat/Sadaqah/…) are not shown on posts. Tags and their archive URLs stay as they are.
add_filter( 'get_the_terms', function ( $terms, $post_id, $taxonomy ) {
	if ( is_admin() || 'post_tag' !== $taxonomy || ! is_array( $terms ) || is_tag() ) {
		return $terms;
	}
	return array_values( array_filter( $terms, function ( $t ) {
		return ! preg_match( '/zakat|sadaq|sadqa|fidy|fidya|kaffar|fitra/i', $t->name );
	} ) );
}, 10, 3 );

/* ---- Batch 3 (owner, 2026-12-10): SEO on kept pages only. No price in titles; band pages and /ramadan/ untouched. ---- */
function daan_d048_seo() {
	return array(
		'page:home'  => array( 'Daan Foundation, Amroha: Ration Kits & Community Kitchen in India', 'Daan Foundation, Amroha: ration kits for poor families and a Community Kitchen feeding 100–120 people a day, for families in need.' ),
		'page:about' => array( 'About Daan Foundation: Food Relief Since 2020', 'Daan Foundation, founded in 2020, gives ration kits to families in need and runs a Community Kitchen for people of every faith and caste, in India.' ),
	);
}
function daan_d048_seo_now( $i ) {
	$k = is_front_page() ? 'page:home' : ( function_exists( 'daan_seo27_key' ) ? daan_seo27_key() : '' );
	$m = daan_d048_seo();
	return ( $k && isset( $m[ $k ][ $i ] ) ) ? $m[ $k ][ $i ] : '';
}
foreach ( array( 'rank_math/frontend/title' => 0, 'rank_math/opengraph/facebook/og_title' => 0, 'rank_math/opengraph/twitter/twitter_title' => 0, 'rank_math/frontend/description' => 1, 'rank_math/opengraph/facebook/og_description' => 1, 'rank_math/opengraph/twitter/twitter_description' => 1 ) as $daan_h => $daan_i ) {
	add_filter( $daan_h, function ( $v ) use ( $daan_i ) {
		$n = daan_d048_seo_now( $daan_i );
		return $n ? $n : $v;
	}, 210 );
}
/* ---- D-048 A-7 exception (owner, 2026-12-10): closed Zakat/Fitrana/Fidyah pages say "Information" in title/meta (D-060: no accept/not-accept words). URL, slug and page text unchanged. ---- */
function daan_d048_closed_seo() {
	return array(
		5833 => array( 'Zakat: Information | Daan Foundation', 'What Zakat is, who must give it, the nisab and the 2.5% rate, and who may receive it, explained simply for donors in India.' ),
		6786 => array( 'Zakat Calculator: Information | Daan Foundation', 'A simple Zakat calculator: add your cash, gold, silver and savings, compare with the nisab and see 2.5% of the eligible amount.' ),
		6795 => array( 'Fitrana: Information | Daan Foundation', 'What Fitrana (Sadaqat al-Fitr) is, who gives it, when it is due before Eid prayer and how the amount is worked out in India.' ),
		6919 => array( 'Zakat 2027: Information | Daan Foundation', 'Information about Zakat in 2027: what it is, the nisab, who may receive it and how Zakat is meant to reach people in need.' ),
		5921 => array( 'Zakat: Information | Daan Foundation', 'What Zakat is, who must give it, the nisab and the 2.5% rate, and who may receive it.' ),
		7350 => array( 'Fitrana Ration Kit: Information | Daan Foundation', 'What Fitrana (Sadaqat al-Fitr) is and when it is due before Eid prayer.' ),
		6768 => array( 'How to Calculate Fidyah: Information | Daan Foundation', 'How Fidyah is worked out for a person who cannot fast because of a lasting illness or old age, step by step, with the rule for each missed fast.' ),
		6767 => array( 'Islamic Charity and Iftar in India | Daan Foundation', 'Islamic charity and iftar in India explained simply: what each kind of giving means, and how iftar reaches fasting people in Amroha.' ),
		6555 => array( 'Ramadan 2026 Guide (Archive) | Daan Foundation', 'Our archived Ramadan 2026 guide. Our current work is ration kits for families and meals at our Community Kitchen.' ),
		7435 => array( 'Can Zakat Be Given as a Ration Kit? | Daan Foundation', 'Can Zakat be given as a ration kit? The rule on ownership (tamleek) and what scholars say, explained simply for donors in India.' ),
		7437 => array( 'Fitrana 2027 in India: Information | Daan Foundation', 'Fitrana 2027 in India: what Sadaqat al-Fitr is, who gives it, when it is due before Eid prayer and how the amount is worked out.' ),
		7447 => array( 'Giving Zakat Online in India: Information | Daan Foundation', 'How Zakat works and what to check before giving it online in India: eligibility, ownership by the receiver and a clear record.' ),
		6810 => array( 'Sadaqah: Information | Daan Foundation', 'What Sadaqah is: voluntary charity, given in any amount at any time, and how it differs from Zakat.' ), // D-054
		6811 => array( 'Sadaqah Jariyah: Information | Daan Foundation', 'What Sadaqah Jariyah is: lasting charity whose benefit continues over time, explained simply.' ), // D-054
		6787 => array( 'Sadaqah: Information | Daan Foundation', 'What Sadaqah is: voluntary charity, given in any amount at any time, and how it differs from Zakat.' ), // D-054 7c
		// D-058 (owner 2026-12-14): bank interest closed; pages live as information.
		5856 => array( 'Bank Interest: Information | Daan Foundation', 'Information about bank interest (riba): why it may not be kept or used, and what scholars say about giving it away without any intention of reward.' ),
		7349 => array( 'Ration Kit (Interest Money): Information | Daan', 'Information about bank interest (riba) and why it may not be kept or used.' ),
		5923 => array( 'Bank Interest: Information | Daan Foundation', 'Information about bank interest (riba) and why it may not be kept or used.' ),
		7433 => array( 'Sood ka Paisa Kahan De? Information | Daan Foundation', 'Sood (bank interest) kya hai, use kyun nahi rakhna chahiye, aur scholars ke mutabiq use bina sawab ki niyat ke kaise diya jata hai.' ),
		6788 => array( 'Sadaqah Jariyah: Information | Daan Foundation', 'What Sadaqah Jariyah is: lasting charity whose benefit continues over time, explained simply.' ), // D-054 7c
	);
}
foreach ( array( 'rank_math/frontend/title' => 0, 'rank_math/opengraph/facebook/og_title' => 0, 'rank_math/opengraph/twitter/twitter_title' => 0, 'rank_math/frontend/description' => 1, 'rank_math/opengraph/facebook/og_description' => 1, 'rank_math/opengraph/twitter/twitter_description' => 1 ) as $daan_h => $daan_i ) {
	add_filter( $daan_h, function ( $v ) use ( $daan_i ) {
		if ( ! is_singular() ) {
			return $v;
		}
		$m = daan_d048_closed_seo();
		$id = (int) get_queried_object_id();
		return isset( $m[ $id ][ $daan_i ] ) ? $m[ $id ][ $daan_i ] : $v;
	}, 220 );
}

/** OG image: an existing ration photo on the main pages (instead of the logo / an old Sadqah photo). */
function daan_d048_og_image() {
	if ( is_page( 'winter-appeal' ) ) { // D-066: lihaf distribution photo
		return home_url( '/images/hero-p-lihaf-dist-1200.webp' );
	}
	if ( is_front_page() || is_page( array( 'about', 'donate', 'faq' ) ) ) {
		return home_url( '/images/hero-p-ration-warehouse-crop-1200.webp' );
	}
	return '';
}
foreach ( array( 'rank_math/opengraph/facebook/image', 'rank_math/opengraph/twitter/image' ) as $daan_h ) {
	add_filter( $daan_h, function ( $v ) {
		$n = daan_d048_og_image();
		return $n ? $n : $v;
	}, 210 );
}
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $k => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'Organization', 'NGO', 'NonprofitOrganization' ) ) ) {
			$data[ $k ]['description'] = 'Daan Foundation is a registered charitable trust in India, founded in 2020. Our work: ration distribution, a community kitchen feeding 100–120 people every day, and food relief.';
			$data[ $k ]['knowsAbout']  = array( 'ration distribution', 'community kitchen', 'food relief' );
		}
	}
	return $data;
}, 110 );
