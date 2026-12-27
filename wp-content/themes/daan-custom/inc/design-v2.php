<?php
/**
 * E-1226-Q (owner 2026-12-25, D-104): home redesign + design fixes A-E, all behind ONE switch.
 * Switch: option daan_design_v2 = yes (new for everyone); missing/no = the old design, unchanged.
 * Rollback: docs/drafts/ROLLBACK-DESIGN-V2.md. The old home, footer and CSS stay in their files.
 * Preview: ?dv2_preview=<key in option daan_design_v2_key> sets a 2-hour cookie; ?dv2_preview=off clears it.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

const DAAN_DV2_COOKIE = 'daan_dv2';

function daan_dv2_preview() {
	$key = (string) get_option( 'daan_design_v2_key', '' );
	return strlen( $key ) >= 20 && isset( $_COOKIE[ DAAN_DV2_COOKIE ] ) && hash_equals( $key, (string) $_COOKIE[ DAAN_DV2_COOKIE ] );
}

/** E-1226-T (D-104a): old look + new content. Option daan_design_t = yes wins over v2; preview ?dt_preview=<key in daan_design_t_key>. */
function daan_dt_preview() {
	$key = (string) get_option( 'daan_design_t_key', '' );
	return strlen( $key ) >= 20 && isset( $_COOKIE['daan_dt'] ) && hash_equals( $key, (string) $_COOKIE['daan_dt'] );
}

function daan_dt_on() {
	return 'yes' === get_option( 'daan_design_t', 'no' ) || daan_dt_preview();
}

function daan_design_v2_on() {
	if ( daan_dt_on() ) {
		return false;
	}
	return 'yes' === get_option( 'daan_design_v2', 'no' ) || daan_dv2_preview();
}

add_action( 'init', function () {
	if ( isset( $_GET['dv2_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v   = sanitize_text_field( wp_unslash( $_GET['dv2_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$key = (string) get_option( 'daan_design_v2_key', '' );
		if ( 'off' === $v ) {
			setcookie( DAAN_DV2_COOKIE, '', time() - 3600, '/', '', true, true );
			unset( $_COOKIE[ DAAN_DV2_COOKIE ] );
		} elseif ( strlen( $key ) >= 20 && hash_equals( $key, $v ) ) {
			setcookie( DAAN_DV2_COOKIE, $v, time() + 2 * HOUR_IN_SECONDS, '/', '', true, true );
			$_COOKIE[ DAAN_DV2_COOKIE ] = $v;
		}
	}
	if ( isset( $_GET['dt_preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$v   = sanitize_text_field( wp_unslash( $_GET['dt_preview'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		$key = (string) get_option( 'daan_design_t_key', '' );
		if ( 'off' === $v ) {
			setcookie( 'daan_dt', '', time() - 3600, '/', '', true, true );
			unset( $_COOKIE['daan_dt'] );
		} elseif ( strlen( $key ) >= 20 && hash_equals( $key, $v ) ) {
			setcookie( 'daan_dt', $v, time() + 2 * HOUR_IN_SECONDS, '/', '', true, true );
			$_COOKIE['daan_dt'] = $v;
		}
	}
	if ( daan_dv2_preview() || daan_dt_preview() ) { // preview pages are never cached
		do_action( 'litespeed_control_set_nocache', 'design v2 preview' );
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
	}
}, 1 );

/** E-1227-E: home "Why Trust Us" as three cards. Option daan_why3 = yes shows it to everyone; preview: /?wt_preview=<key in option daan_why3_key> (that one page view only, never cached). */
function daan_wt_preview() {
	$key = (string) get_option( 'daan_why3_key', '' );
	return strlen( $key ) >= 20 && isset( $_GET['wt_preview'] ) && hash_equals( $key, sanitize_text_field( wp_unslash( $_GET['wt_preview'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

function daan_wt_on() {
	return 'yes' === get_option( 'daan_why3', 'no' ) || daan_wt_preview();
}

add_action( 'init', function () {
	if ( daan_wt_preview() ) {
		do_action( 'litespeed_control_set_nocache', 'why trust us preview' );
		if ( ! headers_sent() ) {
			nocache_headers();
			header( 'X-LiteSpeed-Cache-Control: no-cache' );
		}
	}
}, 1 );

/** Pages where the design layer runs: everything public except cart, checkout and account. */
function daan_dv2_here() {
	return ( daan_design_v2_on() || daan_dt_on() ) && ! is_admin() && ! is_feed() && ! ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) );
}

add_filter( 'body_class', function ( $c ) {
	if ( daan_dv2_here() ) {
		$c[] = daan_dt_on() ? 'dt' : 'dv2';
	}
	return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( daan_dt_on() ) {
		if ( daan_dv2_here() ) {
			$f = '/assets/css/design-t.css';
			wp_enqueue_style( 'daan-design-t', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
		}
		return;
	}
	if ( daan_dv2_here() ) {
		$f = '/assets/css/design-v2.css';
		// Same typography rules, three text colours, nothing under 14px (E2-E4). Made from content-type.css by scripts/make-content-type-v2.py.
		if ( isset( wp_styles()->registered['daan-content-type'] ) ) {
			$ct = '/assets/css/content-type-v2.css';
			wp_styles()->registered['daan-content-type']->src = get_template_directory_uri() . $ct;
			wp_styles()->registered['daan-content-type']->ver = filemtime( get_template_directory() . $ct );
		}
		wp_enqueue_style( 'daan-design-v2', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}
}, 120 );

/** Trust pages that get "On this page" links and shorter lists (fix D). */
function daan_dv2_long_page() {
	if ( is_page( array( 'about', 'where-we-work' ) ) ) {
		return true;
	}
	$parent = is_page() ? wp_get_post_parent_id( get_queried_object_id() ) : 0;
	return $parent && 'our-work' === get_post_field( 'post_name', $parent );
}

/** E2/E3: three text colours. Values on dark backgrounds (white, light greys) are not in the map. */
function daan_dv2_colour( $css ) {
	static $map = null;
	if ( null === $map ) {
		$map = array();
		foreach ( array(
			'#1F2937' => '#111 #222 #333 #111827 #0F172A #1E293B #334155 #374151 #065F46 #166534 #075985 #0369A1',
			'#475569' => '#555 #64748B #6B7280 #4B5563',
			'#C2410C' => '#9A3412 #EA580C #F97316 #7C2D12 #92400E #047857',
		) as $to => $list ) {
			foreach ( explode( ' ', $list ) as $c ) {
				$map[ $c ] = $to;
			}
		}
	}
	// Orange text on a strong orange chip would be too weak: dark there.
	$chip = (bool) preg_match( '/background(?:-color)?:\s*#(?:FED7AA|FDE68A)/i', $css ) && false === strpos( $css, '{' );
	return preg_replace_callback( '/(?<![-\w])color:\s*(#[0-9a-f]{3}(?:[0-9a-f]{3})?)\b/i', function ( $m ) use ( $map, $chip ) {
		$c = strtoupper( $m[1] );
		if ( ! isset( $map[ $c ] ) ) {
			return $m[0];
		}
		return 'color:' . ( $chip ? '#1F2937' : $map[ $c ] );
	}, $css );
}

function daan_dv2_html( $html ) {
	$a = strpos( $html, '<main' );
	$b = strpos( $html, '</main>' );
	if ( false === $a || false === $b ) {
		return $html;
	}
	$main = substr( $html, $a, $b - $a );
	$out  = preg_replace_callback( '/\sstyle="([^"]*)"/', function ( $m ) {
		$s = daan_dt_on() ? $m[1] : daan_dv2_colour( $m[1] ); // E-1226-T keeps the old colours
		// E4: no text under 14px in the content.
		$s = preg_replace( '/font-size:\s*(?:0?\.(?:6|7|80|81|82|83|84|85|86)\d*rem|0?\.8rem|1[0-3](?:\.\d+)?px)/', 'font-size:0.875rem', $s );
		return ' style="' . $s . '"';
	}, $main );
	$out = null === $out || daan_dt_on() ? $out : preg_replace_callback( '#(<style[^>]*>)(.*?)(</style>)#s', function ( $m ) {
		return $m[1] . daan_dv2_colour( $m[2] ) . $m[3];
	}, $out );
	if ( null === $out ) {
		return $html;
	}
	if ( daan_dv2_long_page() ) {
		$out = daan_dv2_jump( $out );
	}
	if ( daan_dt_on() ) {
		$out = daan_dt_content( $out );
	}
	$out = daan_dt_faces( $out ); // D-104c: in every design
	$html = substr( $html, 0, $a ) . $out . substr( $html, $b );
	if ( false !== strpos( $html, 'preload' ) ) { // the preloaded photo must be the same file as the shown one
		$html = preg_replace_callback( '#<link[^>]*rel=["\']preload["\'][^>]*>#', function ( $m ) {
			return daan_dt_faces( $m[0] );
		}, $html ) ?? $html;
	}
	$pv = daan_dt_preview() ? 'dt=1' : ( daan_dv2_preview() ? 'dv2=1' : ( daan_hg_preview() ? 'hg=1' : '' ) );
	if ( '' !== $pv ) { // links inside the preview skip the public page cache
		$html = preg_replace_callback( '#(<a\b[^>]*\shref=")((?:' . preg_quote( home_url(), '#' ) . ')?/(?!wp-|images/)[^"\#?]*)((?:\?[^"\#]*)?)((?:\#[^"]*)?")#', function ( $m ) use ( $pv ) {
			return $m[1] . $m[2] . ( '' === $m[3] ? '?' . $pv : $m[3] . '&amp;' . $pv ) . $m[4];
		}, $html ) ?? $html;
	}
	return $html;
}

/** E-1227-C (D-104d): photos with the givers' faces open + phone sizes. Option daan_photos = old -> the 26 Dec files ("rollback photos", ROLLBACK-DESIGN-V2.md part F). */
function daan_photos_new() {
	return 'old' !== get_option( 'daan_photos', 'new' );
}

/** E-1226-T: photos with recipients' or children's faces -> the copy with blurred faces in /images/fb/ (made by scripts/photo/blur-faces.py). The files at the old addresses are blurred too (D-104c); the new address only gets round old browser caches. */
function daan_dt_faces( $html ) {
	$html = preg_replace( '#(/community-kitchen-rain-queue(?:-\d+x\d+)?\.webp)(?!\?)#', '$1?b=' . ( daan_photos_new() ? '2' : '3' ), $html ) ?? $html;
	$html = preg_replace( '#/images/((?:about-hero|aid-distribution-elderly|campaign-[123]|community-queue|extra-[123567]|food-distribution-ramadan|hero-[12]|hero-p-ck-handover|hero-p-community-kitchen|hero-p-fitrana-kit|hero-p-iftar-kit|hero-p-ramadan-iftar|hero-r27|iftaar-distribution|impact-[12]|impact-story-[123]|news-[123]|ration-kit-front)(?:-(?:480|640|768|1024|1536))?\.(?:jpg|webp))#', '/images/fb/$1', $html ) ?? $html;
	// E-1227-C: images are cached for a year, so a changed photo needs a new address.
	$v    = daan_photos_new() ? '2' : '3';
	$html = preg_replace( '#(/images/fb/[a-z0-9-]+\.(?:jpg|webp))(?!\?|\.webp)#', '$1?v=' . $v, $html ) ?? $html;
	if ( ! daan_photos_new() ) {
		return $html;
	}
	$html = preg_replace( '#(url\([^)]*/images/fb/hero-1)\.jpg#', '$1-800.webp', $html ) ?? $html; // background under a dark layer
	return preg_replace_callback( '#<img\b(?![^>]*\ssrcset=)[^>]*\ssrc="([^"]*/images/fb/)((?:about-hero|aid-distribution-elderly|campaign-[123]|community-queue|extra-[123567]|food-distribution-ramadan|hero-[12]|iftaar-distribution|impact-[12]|impact-story-[123]|news-[123]|ration-kit-front))\.jpg\?v=2"[^>]*>#', function ( $m ) {
		$b = $m[1] . $m[2];
		$w = preg_match( '#\swidth="(\d+)"#', $m[0], $x ) ? (int) $x[1] : 800;
		return '<img srcset="' . $b . '-480.webp?v=2 480w, ' . $b . '-800.webp?v=2 800w, ' . $b . '-1200.webp?v=2 1200w, ' . $b . '.jpg?v=2 1600w" sizes="(max-width: 767px) calc(100vw - 32px), ' . $w . 'px"' . substr( $m[0], 4 );
	}, $html ) ?? $html;
}

/** E-1226-T changes inside <main>. Runs in the output buffer, so no ob_*() here. */
function daan_dt_content( $main ) {
	if ( is_page( 'our-work' ) ) {
		$main .= daan_dt_more_photos();
	}
	return $main;
}

/** The photos that left the home gallery, on /our-work/ ("See more of our work"). */
function daan_dt_more_photos() {
	$h = '';
	foreach ( array(
		array( '/images/campaign-1.jpg', 'Eggs and dates being handed out at our free food and iftar stall, Ramadan 2026' ),
		array( '/images/campaign-3.jpg', 'A pot of food being handed to a woman at our free food stall, Ramadan 2026' ),
		array( '/images/impact-1.jpg', 'Women receiving iftar food at our stall under a tree, Ramadan 2026' ),
		array( '/images/news-2.jpg', 'A woman in front of the Daan Foundation Ramadan 2026 banner' ),
		array( '/images/news-3.jpg', 'Iftar food being handed out in a lane, Ramadan 2026' ),
		array( '/images/extra-6.jpg', 'People gathered at a Daan Foundation distribution' ),
		array( '/images/hero-p-ration-warehouse-crop-640.webp', daan_ration_photo()['alt'] ),
		array( '/images/extra-7.jpg', 'People seated at a Daan Foundation distribution' ),
		array( '/images/hero-p-lihaf-man-640.webp', 'Lihaf (quilt) distribution by Daan Foundation, December 2026' ),
		array( '/images/hero-p-lihaf-daan-640.webp', 'A folded cotton lihaf (quilt) with a floral cover' ),
	) as $g ) {
		$h .= '<img src="' . esc_url( $g[0] ) . '" alt="' . esc_attr( $g[1] ) . '" width="640" height="480" loading="lazy" decoding="async">';
	}
	return '<section class="section section-alt" id="photos"><div class="container"><h2>More Photos From Our Work</h2><div class="dt-photos dt-photos-5">' . $h . '</div></div></section>';
}

/** Fix D: "On this page" links from the page's own H2 headings. */
function daan_dv2_jump( $main ) {
	$start = false;
	foreach ( array( '<!-- 1. Hero Image -->', '<div class="lg:col-span-2 space-y-10">' ) as $mark ) {
		$p = strpos( $main, $mark );
		if ( false !== $p ) {
			$start = $p + strlen( $mark );
			break;
		}
	}
	if ( false === $start ) {
		return $main;
	}
	$end  = strpos( $main, '<aside', $start );
	$end  = false === $end ? strlen( $main ) : $end;
	$body = substr( $main, $start, $end - $start );
	$list = array();
	$used = array();
	$new  = preg_replace_callback( '#<h2(\s[^>]*)?>(.*?)</h2>#s', function ( $m ) use ( &$list, &$used ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $m[2] ), ENT_QUOTES, 'UTF-8' ) );
		$attr = $m[1] ?? '';
		if ( '' === $text ) {
			return $m[0];
		}
		if ( preg_match( '/\sid="([^"]+)"/', $attr, $i ) ) {
			$id = $i[1];
		} else {
			$id = sanitize_title( $text );
			while ( isset( $used[ $id ] ) ) {
				$id .= '-2';
			}
			$attr .= ' id="' . esc_attr( $id ) . '"';
		}
		$used[ $id ] = true;
		$list[]      = '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $text ) . '</a></li>';
		return '<h2' . $attr . '>' . $m[2] . '</h2>';
	}, $body );
	if ( null === $new || count( $list ) < 5 ) {
		return $main;
	}
	$nav = '<nav class="dv2-jump" aria-label="On this page"><details open><summary>On this page</summary><ul class="dv2-jump-list">' . implode( '', $list ) . '</ul></details></nav>'
		. '<script>(function(){var d=document.querySelector(".dv2-jump details");if(d&&matchMedia("(max-width:767px)").matches){d.removeAttribute("open");}})();</script>';
	return substr( $main, 0, $start ) . $nav . $new . substr( $main, $end );
}

add_action( 'template_redirect', function () {
	if ( daan_dv2_here() ) {
		ob_start( 'daan_dv2_html' );
	}
}, 99 );

// Fix D: long lists on the trust pages show the first items; one button opens the rest (text unchanged, all of it stays in the page).
add_action( 'wp_footer', function () {
	if ( ! daan_dv2_here() || ! daan_dv2_long_page() ) {
		return;
	}
	?>
<script>(function(){document.querySelectorAll('#content section ul,#content section .grid,#content section .space-y-4').forEach(function(l){if(l.closest('.dv2-jump,aside,nav')){return;}var k=[].slice.call(l.children),n=3;if(k.length<n+2){return;}k.slice(n).forEach(function(e){e.hidden=true;e.classList.add('dv2-hid');});var b=document.createElement('button');b.type='button';b.className='dv2-more';b.setAttribute('aria-expanded','false');b.textContent='Show '+(k.length-n)+' more';b.addEventListener('click',function(){k.slice(n).forEach(function(e){e.hidden=false;e.classList.remove('dv2-hid');});var f=k[n];b.remove();f.tabIndex=-1;f.focus({preventScroll:true});});l.after(b);});})();</script>
	<?php
}, 60 );

/** Cause cards of the home (fix A: one style). Prices from the settings. */
function daan_dv2_causes() {
	$b_r = daan_ep_btn( 'ration' );
	$c   = array(
		array(
			'title' => 'Ration Kit',
			'text'  => 'For a family that has a stove but little to cook: 18 essentials, from aata and dal to oil and spices.',
			'price' => daan_k_price( 'daan_kit_price', 1586 ),
			'per'   => 'one full kit',
			'img'   => '/images/hero-p-ration-warehouse-crop.webp',
			'alt'   => function_exists( 'daan_ration_photo' ) ? daan_ration_photo()['alt'] : 'Ration kits packed and ready for distribution',
			'more'  => '/ration-kit-distribution-india/',
			'url'   => $b_r[1],
			'btn'   => 'Give a Ration Kit',
		),
	);
	if ( ! daan_k_ramadan() ) { // while kitchen donations are not accepted, no kitchen card
		$c[] = array(
			'title' => 'Community Kitchen',
			'text'  => 'For anyone who comes hungry in the evening: a full, hot meal. 100–120 people eat with us every day.',
			'price' => daan_k_price( 'daan_meal_price', 60 ),
			'per'   => 'one hot meal',
			'img'   => '/images/hero-p-ck-serving.webp',
			'alt'   => 'Hot rice being served from the pot at Daan Foundation\'s Community Kitchen, December 2026',
			'more'  => '/community-kitchen/',
			'url'   => daan_ep_btn( 'meal' )[1],
			'btn'   => 'Give a Hot Meal',
		);
	}
	if ( daan_k_winter() ) {
		$c[] = array(
			'title' => 'Winter Relief',
			'tag'   => 'This winter',
			'text'  => 'For someone facing a cold night: a warm blanket, or a thick cotton lihaf (quilt) for harsh cold.',
			'price' => daan_k_price( 'daan_blanket_price', 385 ),
			'per'   => 'a blanket · ' . daan_k_price( 'daan_lihaf_price', 450 ) . ' a lihaf',
			'img'   => '/images/hero-p-lihaf-standee.webp',
			'alt'   => 'Lihaf (quilt) distribution by Daan Foundation, December 2026',
			'more'  => '/winter-appeal/',
			'url'   => '/winter-appeal/',
			'btn'   => 'Give a Blanket or Lihaf',
		);
	}
	if ( daan_k_ramadan() ) {
		$c[] = array(
			'title' => 'Ramadan Iftar',
			'text'  => 'For a person who is fasting: a full iftar kit, given after Asr. Around 300 people a day in Ramadan.',
			'price' => daan_k_price( 'daan_iftar_kit_price', 91 ),
			'per'   => 'one iftar kit',
			'img'   => '/images/hero-p-ramadan-iftar.webp',
			'alt'   => 'Iftar food being given out by Daan Foundation in Ramadan',
			'more'  => '/ramadan/',
			'url'   => daan_ep_btn( 'iftar' )[1],
			'btn'   => 'Give an Iftar Kit',
		);
	}
	return $c;
}

/** Three stories from /community-kitchen/, words unchanged, read from the page itself (one source). */
function daan_dv2_stories() {
	$d   = function_exists( 'daan_get_page_data' ) ? daan_get_page_data( 'community-kitchen' ) : null;
	$out = array();
	foreach ( $d['sections'] ?? array() as $s ) {
		if ( 'testimonials' !== ( $s['type'] ?? '' ) ) {
			continue;
		}
		foreach ( $s['items'] as $i ) {
			if ( in_array( $i['name'], array( 'Rafiq', 'Salman Khan', 'Chhoti Aapa' ), true ) ) {
				$out[] = $i;
			}
		}
	}
	return $out;
}
