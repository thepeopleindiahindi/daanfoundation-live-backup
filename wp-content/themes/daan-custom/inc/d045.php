<?php
/**
 * D-045 (owner, 2026-12-01): programmes that are not running yet are shown as
 * "Future Projects / Planned". Current work: Community Kitchen,
 * Ramadan Iftar, Ration Kits. Also: official social profile links (footer + schema sameAs).
 */

/** Official social profiles. Empty URL = slot kept, nothing shown. */
function daan_social_urls() {
	return array(
		'facebook'  => 'https://www.facebook.com/profile.php?id=61572036906613',
		'instagram' => 'https://www.instagram.com/daanfoundationindia/', // Owner, 2026-12-27: renamed from @daan_foundation_amroha.
		'youtube'   => 'https://www.youtube.com/@DaanFoundation', // Owner, 2026-12-27.
	);
}

/** Footer social icons (only profiles with a URL). */
function daan_social_icons_html() {
	$icons = array(
		'facebook'  => array( 'Daan Foundation on Facebook', '<path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/>' ),
		'instagram' => array( 'Daan Foundation on Instagram', '<path d="M12 2.2c3.2 0 3.58 0 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s0 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.64.07-4.85.07s-3.58 0-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s0-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16zM12 7.1a4.9 4.9 0 1 0 0 9.8 4.9 4.9 0 0 0 0-9.8zm0 8.1a3.2 3.2 0 1 1 0-6.4 3.2 3.2 0 0 1 0 6.4zm5.1-9.4a1.15 1.15 0 1 0 0 2.3 1.15 1.15 0 0 0 0-2.3z"/>' ),
		'youtube'   => array( 'Daan Foundation on YouTube', '<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8zM9.6 15.6V8.4l6.2 3.6z"/>' ),
	);
	$out = '';
	foreach ( daan_social_urls() as $k => $url ) {
		if ( '' === $url || empty( $icons[ $k ] ) ) {
			continue;
		}
		$out .= '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $icons[ $k ][0] ) . '"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">' . $icons[ $k ][1] . '</svg></a>';
	}
	// 72px free on the right so the WhatsApp button does not cover the last icon (2026-12-27).
	return $out ? '<style>@media(min-width:768px) and (max-width:1439px){.footer-bottom .footer-social{margin-right:72px}}</style><div class="footer-social">' . $out . '</div>' : '';
}

/** Organization schema: sameAs = official profiles. */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$same = array_values( array_unique( array_merge( array_filter( daan_social_urls() ), function_exists( 'daan_sameas_extra' ) ? daan_sameas_extra() : array() ) ) ); // Phase 6: + extra profiles from Settings → General (inc/press.php)
	if ( ! $same ) {
		return $data;
	}
	foreach ( $data as $k => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'Organization', 'NGO', 'NonprofitOrganization' ) ) ) {
			$data[ $k ]['sameAs'] = $same;
		}
	}
	return $data;
}, 100 );

/** Note box for planned (not active) programme pages. */
function daan_planned_note_html() {
	$links = array(
		'Community Kitchen' => '/community-kitchen/',
		'Ramadan Iftar'     => '/ramadan/',
		'Ration Kits'       => '/ration-kit-distribution-india/',
	);
	$a = array();
	foreach ( $links as $label => $url ) {
		$a[] = '<a href="' . esc_url( home_url( $url ) ) . '" style="color:#9A3412;font-weight:700;text-decoration:underline;">' . esc_html( $label ) . '</a>';
	}
	return '<div class="daan-planned-note" role="note" style="background:#FFF7ED;border:2px solid #FDBA74;border-radius:12px;padding:16px 20px;margin:0 0 24px;color:#7C2D12;font-size:1rem;line-height:1.6;">'
		. '<strong style="display:inline-block;background:#EA580C;color:#fff;border-radius:9999px;padding:2px 12px;font-size:0.8125rem;margin:0 0 8px;">Planned (future project)</strong><br>'
		. 'This is a planned future project of Daan Foundation. It is not active yet, and we are not accepting donations for it. Our current work: '
		. implode( ', ', $a ) . '.</div>';
}

/** Meta descriptions for the planned pages (title/slug unchanged). */
function daan_d045_descs() {
	return array(
		'orphan-sponsorship'     => 'Orphan sponsorship is a planned future project of Daan Foundation, not active yet; no donations are taken for it. Our current work: Community Kitchen, Ration Kits.',
		'empowering-livelihoods' => 'Livelihood support (such as sewing machines) is a planned future project of Daan Foundation, not active yet. Our current work: Community Kitchen, Ration Kits.',
		'supporting-women'       => 'Women support is a planned future project of Daan Foundation, not active yet; no donations are taken for it. Our current work: Community Kitchen, Ration Kits.',
	);
}
function daan_d045_desc_now() {
	if ( ! is_page() ) {
		return '';
	}
	$m    = daan_d045_descs();
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	return isset( $m[ $slug ] ) ? $m[ $slug ] : '';
}
add_filter( 'rank_math/frontend/description', function ( $d ) {
	$n = daan_d045_desc_now();
	return $n ? $n : $d;
}, 101 );
foreach ( array( 'rank_math/opengraph/facebook/og_description', 'rank_math/opengraph/twitter/twitter_description' ) as $daan_h ) {
	add_filter( $daan_h, function ( $d ) {
		$n = daan_d045_desc_now();
		return $n ? $n : $d;
	}, 101 );
}
add_filter( 'rank_math/json_ld', function ( $data ) {
	$n = daan_d045_desc_now();
	if ( ! $n || ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $k => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'WebPage', 'Article', 'BlogPosting' ) ) && isset( $node['description'] ) ) {
			$data[ $k ]['description'] = $n;
		}
	}
	return $data;
}, 101 );
