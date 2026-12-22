<?php
/**
 * D-064 (owner 2026-12-16): entity clarity — who Daan Foundation is (Amroha, Uttar Pradesh; daanfoundation.in).
 * One Organization node (Rank Math's own, edited in place), WebSite alternateName, /about/ line, /llms.txt.
 * No other organisation's name or URL anywhere. Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

const DAAN_ENTITY_DISAMBIG = 'Daan Foundation is a registered NGO based in Amroha, Uttar Pradesh, India (daanfoundation.in) providing ration kits, community kitchen meals and winter blankets to families in need.';

function daan_entity_address() {
	return array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => 'Katkoi Plot No. 145',
		'addressLocality' => 'Amroha',
		'addressRegion'   => 'Uttar Pradesh',
		'postalCode'      => '244221',
		'addressCountry'  => 'IN',
	);
}

add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	$org_done = false;
	foreach ( $data as $k => $node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'Organization', 'NGO', 'NonprofitOrganization' ) ) ) {
			if ( $org_done ) { // Never two Organization nodes.
				unset( $data[ $k ] );
				continue;
			}
			$org_done = true;
			$n                              = $node;
			$n['@type']                     = array( 'Organization', 'NGO' );
			$n['@id']                       = 'https://daanfoundation.in/#organization';
			$n['name']                      = 'Daan Foundation';
			$n['legalName']                 = 'Daan Foundation';
			$n['alternateName']             = array( 'Daan Foundation Amroha', 'दान फाउंडेशन', 'Daan Foundation India' );
			$n['url']                       = 'https://daanfoundation.in/';
			$n['foundingDate']              = '2020';
			$n['address']                   = daan_entity_address();
			$n['telephone']                 = '+91 95282 06525';
			$n['email']                     = 'daanfoundationindia@gmail.com';
			$n['identifier']                = array(
				array( '@type' => 'PropertyValue', 'propertyID' => 'Trust Registration No.', 'value' => '149/11-20/302 (Tehsil Amroha)' ),
				array( '@type' => 'PropertyValue', 'propertyID' => 'NGO Darpan ID (NITI Aayog)', 'value' => 'UP/2024/0462835' ),
			);
			$n['areaServed']                = array( '@type' => 'Country', 'name' => 'India' );
			$n['disambiguatingDescription'] = DAAN_ENTITY_DISAMBIG;
			$n['slogan']                    = 'Daan — insaan se insaan tak'; // D-087 (owner: Roman, one wording)
			$same                           = isset( $n['sameAs'] ) ? (array) $n['sameAs'] : array();
			array_unshift( $same, 'https://www.facebook.com/profile.php?id=61572036906613' );
			$n['sameAs']                    = array_values( array_unique( $same ) );
			$data[ $k ]                     = $n;
		} elseif ( in_array( 'Place', $t, true ) && isset( $node['address'] ) ) {
			$data[ $k ]['address'] = daan_entity_address();
		} elseif ( in_array( 'WebSite', $t, true ) ) {
			$data[ $k ]['name']          = 'Daan Foundation';
			$data[ $k ]['alternateName'] = 'daanfoundation.in';
			$data[ $k ]['url']           = 'https://daanfoundation.in/';
			$data[ $k ]['publisher']     = array( '@id' => 'https://daanfoundation.in/#organization' );
		}
	}
	return $data;
}, 300 );

/** /about/: one line at the top (existing text style). */
function daan_entity_about_line() {
	return '<p class="daan-entity-line" style="font-size:1rem;color:#475569;line-height:1.625;margin:0;">Daan Foundation is a registered NGO in Amroha, Uttar Pradesh. Official website: <a href="' . esc_url( home_url( '/' ) ) . '" style="color:#C2410C;font-weight:600;">daanfoundation.in</a>.</p>';
}

/* ---------- /llms.txt (plain markdown; prices from settings) ---------- */

function daan_entity_llms() {
	$r   = function ( $fn, $d ) {
		return 'Rs ' . number_format( function_exists( $fn ) ? (int) call_user_func( $fn ) : $d );
	};
	$u   = function ( $p ) {
		return home_url( $p );
	};
	$sea = function_exists( 'daan_winter_season_text' ) ? daan_winter_season_text() : '1 November to 15 February';
	$l   = array();
	$l[] = '# Daan Foundation';
	$l[] = '';
	$l[] = '> ' . DAAN_ENTITY_DISAMBIG;
	$l[] = '';
	$l[] = function_exists( 'daan_tagline_text' ) ? daan_tagline_text() : ''; // D-087
	$l[] = '';
	$l[] = 'Official website: daanfoundation.in · Amroha, Uttar Pradesh, India.';
	$l[] = '';
	$l[] = '## Who we are';
	$l[] = '- Name: Daan Foundation (registered trust, founded 2020)';
	$l[] = '- Head office: Katkoi Plot No. 145, Amroha, Uttar Pradesh 244221, India';
	$l[] = '- Trust Registration No.: 149/11-20/302 (Tehsil Amroha)';
	$l[] = '- NGO Darpan ID (NITI Aayog): UP/2024/0462835';
	$l[] = '- Works only in India and accepts donations only from donors in India, by Indian UPI.';
	$l[] = '- Contact: +91 95282 06525 · daanfoundationindia@gmail.com';
	$l[] = '';
	$l[] = '## Our work and how to donate';
	$l[] = '- [Ration kit for a family](' . $u( '/product/ration-kit-donation/' ) . '): ' . $r( 'daan_kit_price', 1536 ) . ' per kit. About ration kits: ' . $u( '/ration-kit-distribution-india/' );
	$l[] = '- [Community Kitchen](' . $u( '/community-kitchen/' ) . '): a hot meal for ' . $r( 'daan_meal_price', 60 ) . ', served every day in Amroha outside Ramadan. Donate meals: ' . $u( '/donate/?cause=community-kitchen' );
	$l[] = '- [Blanket](' . $u( '/product/blanket-daan/' ) . '): ' . $r( 'daan_blanket_price', 450 ) . ' per blanket, in the winter season (' . $sea . ').';
	$l[] = '- [Lihaf (cotton quilt)](' . $u( '/product/lihaf-daan/' ) . '): ' . $r( 'daan_lihaf_price', 1000 ) . ' per lihaf, in the winter season (' . $sea . '). Winter relief: ' . $u( '/winter-appeal/' );
	$l[] = '- [Ramadan Iftar](' . $u( '/ramadan/' ) . '): Iftar kits in Ramadan.';
	$l[] = '- [Donate (any cause)](' . $u( '/donate/' ) . ')';
	$l[] = '';
	$l[] = '## More';
	$l[] = '- [About us](' . $u( '/about/' ) . ')';
	$l[] = '- [Press & Media](' . $u( '/press/' ) . ')';
	$l[] = '- [Contact](' . $u( '/contact/' ) . ')';
	$l[] = '- [FAQ](' . $u( '/faq/' ) . ')';
	$l[] = '- [Sitemap](' . $u( '/sitemap_index.xml' ) . ')';
	return implode( "\n", $l ) . "\n";
}
add_action( 'parse_request', function () {
	$path = strtok( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), '?' );
	if ( '/llms.txt' !== $path ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );
	echo daan_entity_llms(); // phpcs:ignore WordPress.Security.EscapeOutput -- plain text built from fixed strings and settings.
	exit;
}, 0 );
