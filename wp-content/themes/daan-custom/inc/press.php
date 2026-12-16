<?php
/**
 * Phase 6 (owner 2026-12-16): /press/ page parts, and Organization schema "sameAs" from a setting.
 * [daan_press part="reg|photos|contact"] — used only by the 'press' entry in inc/page-content.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Photos for media: real photos, no faces (checked 2026-12-15). Attachment IDs only. */
function daan_press_photo_ids() {
	return array(
		7791 => 'Ration kits packed at our office in Amroha', // crop of 7454 without the Ramadan 2026 banner (owner 2026-12-16)
		7782 => 'Lihaf (quilt), rolled',
		7783 => 'Lihaf stitching, close-up',
		7784 => 'Thick lihaf, folded',
		7785 => 'One lihaf for winter distribution',
		7815 => 'Lihaf distribution, Amroha, December 2026', // D-066, no faces
	);
}

add_shortcode( 'daan_press', function ( $atts ) {
	$part = sanitize_key( $atts['part'] ?? '' );
	$li   = 'style="margin:0 0 6px;"';
	if ( 'reg' === $part ) {
		return '<ul class="text-gray-700 leading-relaxed" style="list-style:disc;padding-left:1.25rem;margin:0;">'
			. '<li ' . $li . '><strong>Name:</strong> Daan Foundation</li>'
			. '<li ' . $li . '><strong>Type:</strong> Registered public charitable trust, Reg. No. 149/11-20/302 (Tehsil Amroha)</li>'
			. '<li ' . $li . '><strong>NGO Darpan ID:</strong> UP/2024/0462835</li>'
			. '<li ' . $li . '><strong>Working since:</strong> 2020</li>'
			. '<li ' . $li . '><strong>Where we work:</strong> Amroha, Uttar Pradesh, India (<a href="' . esc_url( home_url( '/where-we-work/' ) ) . '" style="color:#C2410C;">more</a>)</li>'
			. '</ul>';
	}
	if ( 'photos' === $part ) {
		$h = '<p class="text-gray-700 leading-relaxed mb-3">Real photos from our work. Click a link to download the full-size photo. Please credit "Daan Foundation".</p>'
			. '<div class="daan-press-photos" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));gap:16px;">';
		foreach ( daan_press_photo_ids() as $id => $cap ) {
			$full = wp_get_attachment_image_src( $id, 'full' );
			if ( ! $full ) {
				continue;
			}
			$img = wp_get_attachment_image( $id, 'medium_large', false, array(
				'loading'  => 'lazy',
				'decoding' => 'async',
				'sizes'    => '(min-width: 1024px) 260px, (min-width: 640px) 45vw, calc(100vw - 32px)',
				'style'    => 'display:block;width:100%;height:auto;aspect-ratio:4/3;object-fit:cover;border-radius:12px;',
			) );
			$h  .= '<figure style="margin:0;">' . $img . '<figcaption class="text-sm text-gray-600" style="margin-top:6px;">' . esc_html( $cap )
				. ' · <a href="' . esc_url( $full[0] ) . '" download style="color:#C2410C;font-weight:600;">Download (' . (int) $full[1] . '×' . (int) $full[2] . ')</a></figcaption></figure>';
		}
		return $h . '</div>';
	}
	if ( 'contact' === $part ) {
		return '<ul class="text-gray-700 leading-relaxed" style="list-style:disc;padding-left:1.25rem;margin:0 0 12px;">'
			. '<li ' . $li . '><strong>Phone / WhatsApp:</strong> <a href="tel:+919528206525" style="color:#C2410C;">+91 95282 06525</a></li>'
			. '<li ' . $li . '><strong>Email:</strong> <a href="mailto:daanfoundationindia@gmail.com" style="color:#C2410C;">daanfoundationindia@gmail.com</a></li>'
			. '<li ' . $li . '><strong>Address:</strong> Katkoi Plot No. 145, Amroha District, Uttar Pradesh, India 244221</li>'
			. '</ul><p class="text-gray-700 leading-relaxed">For other questions, see our <a href="' . esc_url( home_url( '/contact/' ) ) . '" style="color:#C2410C;">contact page</a> or <a href="' . esc_url( home_url( '/about/' ) ) . '" style="color:#C2410C;">about us</a>.</p>';
	}
	return '';
} );

/**
 * Organization schema "sameAs": extra official profiles (Justdial, LinkedIn, NGO Darpan page …) from a setting.
 * Settings → General → "Organization sameAs (extra profiles)": one https URL per line. Empty = nothing added.
 * Merged with the Facebook/Instagram list in inc/d045.php (schema only; footer icons unchanged).
 */
function daan_sameas_extra() {
	$out = array();
	foreach ( preg_split( '/\R/', (string) get_option( 'daan_sameas_extra', '' ) ) as $u ) {
		$u = esc_url_raw( trim( $u ), array( 'https' ) );
		if ( $u && wp_parse_url( $u, PHP_URL_HOST ) ) {
			$out[] = $u;
		}
	}
	return array_values( array_unique( $out ) );
}

add_action( 'admin_init', function () {
	register_setting( 'general', 'daan_sameas_extra', array(
		'type'              => 'string',
		'default'           => '',
		'sanitize_callback' => function ( $v ) {
			$keep = array();
			foreach ( preg_split( '/\R/', (string) $v ) as $u ) {
				$u = esc_url_raw( trim( $u ), array( 'https' ) );
				if ( $u && wp_parse_url( $u, PHP_URL_HOST ) ) {
					$keep[] = $u;
				}
			}
			return implode( "\n", array_unique( $keep ) );
		},
	) );
	add_settings_field( 'daan_sameas_extra', 'Organization sameAs (extra profiles)', function () {
		echo '<textarea name="daan_sameas_extra" rows="4" cols="60" class="large-text code">' . esc_textarea( (string) get_option( 'daan_sameas_extra', '' ) ) . '</textarea>'
			. '<p class="description">Official profiles of Daan Foundation only (e.g. Justdial, LinkedIn, NGO Darpan page). One https link per line. Added to the Organization schema "sameAs" with Facebook and Instagram.</p>';
	}, 'general' );
} );
