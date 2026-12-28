<?php
/**
 * E-1226-A (owner, 2026-12-25).
 * 1. Draft-link filter: in post content, an internal link to a post that is not published (draft, pending,
 *    private, future or trashed) is shown as plain text (the <a> is dropped, the text stays). It turns into a
 *    link again as soon as that post is published. Display only: no stored text changes.
 * 2. Kaffarah hub: "Read more about kaffarah" list for /kaffarah/ (published kaffarah-articles + post 6946).
 */

defined( 'ABSPATH' ) || exit;

/** Status of the post an internal URL points to: 'publish', another status, or '' when it is not a post URL. */
function daan_dl_status( $url ) {
	static $cache = array();
	$home = wp_parse_url( home_url() );
	$u    = wp_parse_url( $url );
	if ( ! $u || ( isset( $u['host'] ) && strtolower( $u['host'] ) !== strtolower( $home['host'] ) ) ) {
		return '';
	}
	$path = trim( (string) ( $u['path'] ?? '' ), '/' );
	if ( '' === $path || isset( $u['query'] ) || preg_match( '#^(wp-|product/|category/|tag/|our-work/|cart|checkout|my-account|feed)#', $path ) ) {
		return '';
	}
	if ( isset( $cache[ $path ] ) ) {
		return $cache[ $path ];
	}
	$slug = basename( $path );
	$ids  = get_posts( array(
		'name'             => $slug,
		'post_type'        => array( 'post', 'page' ),
		'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
		'numberposts'      => 2,
		'fields'           => 'ids',
		'suppress_filters' => true,
	) );
	$st = '';
	foreach ( $ids as $id ) {
		$s  = get_post_status( $id );
		$st = ( 'publish' === $s || '' === $st ) ? $s : $st;
	}
	$cache[ $path ] = (string) $st;
	return $cache[ $path ];
}

add_filter( 'the_content', function ( $html ) {
	if ( is_admin() || false === stripos( $html, '<a ' ) ) {
		return $html;
	}
	return preg_replace_callback( '#<a\s[^>]*href=(["\'])([^"\']+)\1[^>]*>(.*?)</a>#is', function ( $m ) {
		$href = html_entity_decode( $m[2] );
		if ( 0 === strpos( $href, '/' ) && 0 !== strpos( $href, '//' ) ) {
			$href = home_url( $href );
		}
		$st = daan_dl_status( $href );
		return ( '' !== $st && 'publish' !== $st ) ? $m[3] : $m[0];
	}, $html );
}, 20 );

/** HTML of the kaffarah hub list (newest first). Empty when nothing is published. */
function daan_kf_hub_html() {
	$ids = array();
	if ( function_exists( 'daan_kf_articles' ) ) {
		foreach ( daan_kf_articles( 50 ) as $p ) {
			$ids[] = $p->ID;
		}
	}
	if ( 'publish' === get_post_status( 6946 ) ) {
		$ids[] = 6946;
	}
	if ( ! $ids ) {
		return '';
	}
	$posts = get_posts( array( 'post__in' => array_unique( $ids ), 'post_type' => 'post', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC', 'suppress_filters' => true ) );
	$h     = '<h2 id="read-more">Read more about kaffarah</h2><aside class="daan-related" style="border:1px solid #E2E8F0;border-radius:14px;padding:16px 18px;margin:8px 0 0;background:#F8FAFC;"><ul style="margin:0;padding-left:20px;">';
	foreach ( $posts as $p ) {
		$h .= '<li style="margin:0 0 6px;"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
	}
	return $h . '</ul></aside>';
}

/**
 * 5. CTR titles (owner named these pages, D-082 exception, 2026-12-25). Title + meta only; slug, focus keyword
 *    and body unchanged. Old values: log.md 2026-12-25 / ~/backups-daan/e1226a/ctr-before.txt. Recheck CTR after 28 days.
 */
function daan_ctr_seo() {
	return array(
		'home' => array( 'Daan Foundation: Daan Karein – Ration Kit, Community Kitchen', 'Daan karein: India ke zaroorat-mand parivaron ko ration kit, aur Community Kitchen se roz 100–120 logon ko khana. Registered trust, Indian UPI.' ),
		7445   => array( 'Iftar Ki Dua Hindi Mein: Roza Kholne Ki Dua (Arabic, Matlab)', 'Roza kholne ki dua Arabic, Hindi aur English mein, hasan hadith (Abu Dawud 2357) ke saath. Kab aur kaise padhein, aasaan tareeqe se.' ),
		6790   => array( 'Pay Kaffarah in India Online: ₹2,400 Feeds 10 People', 'Pay your kaffarah for a broken oath (qasam) online in India. ₹2,400 gives 2 full meals to each of 10 people in need, cooked and delivered on Sunday. Indian UPI.' ), // D-093k (E-1226-B)
		6530   => array( 'Community Kitchen Meaning (Hindi & English): How It Works', 'Community kitchen ka matlab: zaroorat-mand logon ko muft khana dene wali rasoi. Hamari Amroha kitchen roz 100–120 logon ko khilati hai.' ),
	);
}
foreach ( array( 'rank_math/frontend/title' => 0, 'rank_math/opengraph/facebook/og_title' => 0, 'rank_math/opengraph/twitter/twitter_title' => 0, 'rank_math/frontend/description' => 1, 'rank_math/opengraph/facebook/og_description' => 1, 'rank_math/opengraph/twitter/twitter_description' => 1 ) as $daan_h => $daan_i ) {
	add_filter( $daan_h, function ( $v ) use ( $daan_i ) {
		$m = daan_ctr_seo();
		$k = is_front_page() ? 'home' : ( is_singular() ? (int) get_queried_object_id() : 0 );
		return ( $k && isset( $m[ $k ][ $daan_i ] ) ) ? $m[ $k ][ $daan_i ] : $v;
	}, 300 );
}

/** 7. Orphan pages (owner, 2026-12-25): links in NEW blocks only; old text unchanged (D-082). */
function daan_orphan_blocks() {
	return array(
		6796 => array( 'More of our work', array( '/our-work/empowering-livelihoods/', '/our-work/supporting-women/', '/water/' ) ),
		5856 => array( 'Related reading', array( '/sood-ka-paisa-kahan-de-bank-interest-ration-kit/' ) ),
	);
}
function daan_orphan_block_html( $id ) {
	$m = daan_orphan_blocks();
	if ( ! isset( $m[ $id ] ) ) {
		return '';
	}
	$li = '';
	foreach ( $m[ $id ][1] as $path ) {
		$pid = url_to_postid( home_url( $path ) );
		if ( ! $pid || 'publish' !== get_post_status( $pid ) ) {
			continue;
		}
		$li .= '<li style="margin:0 0 6px;"><a href="' . esc_url( home_url( $path ) ) . '">' . esc_html( get_the_title( $pid ) ) . '</a></li>';
	}
	return '' === $li ? '' : '<aside class="daan-related" style="border:1px solid #E2E8F0;border-radius:14px;padding:16px 18px;margin:28px 0;background:#F8FAFC;"><p style="margin:0 0 8px;font-weight:700;color:#111827;">' . esc_html( $m[ $id ][0] ) . '</p><ul style="margin:0;padding-left:20px;">' . $li . '</ul></aside>';
}
add_action( 'daan_sidebar_main_end', function () {
	if ( is_singular() ) {
		echo daan_orphan_block_html( (int) get_queried_object_id() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
	}
} );

/**
 * E-1226-B (D-093k): schema on /kaffarah/: a Service with its price, and FAQPage from the page's "Common questions".
 */
function daan_kf_faq_items() {
	$html = (string) @file_get_contents( __DIR__ . '/d093/kaffarah-v3.html' ); // phpcs:ignore
	$html = function_exists( 'daan_kf_why_apply' ) ? daan_kf_why_apply( $html ) : $html; // E-1226-H: FAQ schema
	$p    = strpos( $html, '<h2>Common questions</h2>' );
	if ( false === $p ) {
		return array();
	}
	$sec = substr( $html, $p );
	$end = strpos( $sec, '<h2', 5 );
	$sec = false === $end ? $sec : substr( $sec, 0, $end );
	$out = array();
	if ( preg_match_all( '#<p><strong>(.*?)</strong>(.*?)</p>#s', $sec, $m, PREG_SET_ORDER ) ) {
		foreach ( $m as $x ) {
			$q = trim( wp_strip_all_tags( $x[1] ) );
			$a = trim( wp_strip_all_tags( $x[2] ) );
			if ( $q && $a ) {
				$out[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) );
			}
		}
	}
	return $out;
}
add_action( 'wp_head', function () {
	if ( ! function_exists( 'daan_kf_view' ) || 'page' !== daan_kf_view() || ! function_exists( 'daan_kf_on' ) || ! daan_kf_on() ) {
		return;
	}
	$url   = home_url( '/kaffarah/' );
	$graph = array(
		array(
			'@type'       => 'Service',
			'@id'         => $url . '#service',
			'name'        => 'Kaffarah (Qasam) meals',
			'serviceType' => 'Kaffarah for a broken oath: 2 full meals for each of 10 people in need',
			'description' => 'One kaffarah = 10 people in need × 2 full meals each = 20 meals of non-veg biryani, cooked and delivered on Sunday in Amroha, Uttar Pradesh.',
			'url'         => $url,
			'provider'    => array( '@type' => 'NGO', 'name' => 'Daan Foundation', 'url' => home_url( '/' ) ),
			'areaServed'  => array( '@type' => 'Country', 'name' => 'India' ),
			'offers'      => array( '@type' => 'Offer', 'price' => '2400', 'priceCurrency' => 'INR', 'url' => $url, 'availability' => 'https://schema.org/InStock' ),
		),
	);
	$faq = daan_kf_faq_items();
	if ( $faq ) {
		$graph[] = array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $faq );
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n"; // phpcs:ignore
}, 30 );

/**
 * E-1228-C: dateModified on /kaffarah/ = the last real change of its text. The text lives in theme files (the post itself is empty),
 * so it is the newest of those files and the post. Upload or restore them with their old time kept (cp -p) when the text did not change.
 */
function daan_kf_modified() {
	$t = (int) get_post_modified_time( 'U', true, DAAN_KF_PAGE );
	foreach ( array( 'body', 'v3', 'why2400', 'terms-box' ) as $f ) {
		$p = __DIR__ . '/d093/kaffarah-' . $f . '.html';
		$t = file_exists( $p ) ? max( $t, (int) filemtime( $p ) ) : $t;
	}
	return $t;
}
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) || ! function_exists( 'daan_kf_view' ) || 'page' !== daan_kf_view() ) {
		return $data;
	}
	$iso = wp_date( 'c', daan_kf_modified() );
	foreach ( $data as $i => $node ) {
		if ( is_array( $node ) && array_intersect( (array) ( $node['@type'] ?? array() ), array( 'WebPage', 'Article' ) ) ) {
			$data[ $i ]['dateModified'] = $iso;
		}
	}
	return $data;
}, 320 );
