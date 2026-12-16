<?php
/**
 * CSP report collection (owner 2026-12-16, D-063 plan). The Report-Only header in .htaccess sends reports to
 * /wp-json/daan/v1/csp-report. Saved per report: blocked URI (no query), directive, page URL (no query), date.
 * No IP, no user agent, no personal data. At most 500 rows (oldest dropped). Enforce: NOT yet.
 * Rollback: remove report-uri from .htaccess and the require in functions.php; delete option daan_csp_reports.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

const DAAN_CSP_MAX = 500;

function daan_csp_clean_url( $u ) {
	$u = (string) $u;
	if ( '' === $u || ! preg_match( '#^https?://#i', $u ) ) {
		return substr( preg_replace( '/[^a-z0-9:_\-]/i', '', $u ), 0, 40 ); // inline, eval, data, blob, self...
	}
	$p = wp_parse_url( $u );
	return substr( ( $p['scheme'] ?? 'https' ) . '://' . ( $p['host'] ?? '' ) . ( $p['path'] ?? '' ), 0, 200 );
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'daan/v1', '/csp-report', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $req ) {
			$body = json_decode( (string) $req->get_body(), true );
			$list = array();
			if ( isset( $body['csp-report'] ) ) {
				$list[] = $body['csp-report'];
			} elseif ( is_array( $body ) ) { // Reporting API: array of {type, body}.
				foreach ( $body as $r ) {
					if ( isset( $r['body'] ) && is_array( $r['body'] ) ) {
						$list[] = array( 'blocked-uri' => $r['body']['blockedURL'] ?? '', 'effective-directive' => $r['body']['effectiveDirective'] ?? '', 'document-uri' => $r['body']['documentURL'] ?? '' );
					}
				}
			}
			if ( ! $list ) {
				return new WP_REST_Response( null, 204 );
			}
			$rows = get_option( 'daan_csp_reports', array() );
			$rows = is_array( $rows ) ? $rows : array();
			foreach ( array_slice( $list, 0, 10 ) as $r ) {
				$doc = daan_csp_clean_url( $r['document-uri'] ?? '' );
				if ( 0 !== strpos( $doc, home_url() ) ) {
					continue; // Only our own pages.
				}
				$rows[] = array(
					'b' => daan_csp_clean_url( $r['blocked-uri'] ?? '' ),
					'd' => substr( sanitize_key( $r['effective-directive'] ?? ( $r['violated-directive'] ?? '' ) ), 0, 40 ),
					'p' => $doc,
					't' => gmdate( 'Y-m-d H:i' ),
				);
			}
			if ( count( $rows ) > DAAN_CSP_MAX ) {
				$rows = array_slice( $rows, -DAAN_CSP_MAX );
			}
			update_option( 'daan_csp_reports', $rows, false );
			return new WP_REST_Response( null, 204 );
		},
	) );
} );

// Admin (Tools → CSP reports): count + blocked sources by directive. Admins only.
add_action( 'admin_menu', function () {
	add_management_page( 'CSP reports', 'CSP reports', 'manage_options', 'daan-csp', function () {
		$rows = get_option( 'daan_csp_reports', array() );
		$rows = is_array( $rows ) ? $rows : array();
		$g    = array();
		foreach ( $rows as $r ) {
			$k       = $r['d'] . ' | ' . preg_replace( '#^(https?://[^/]+).*#', '$1', $r['b'] );
			$g[ $k ] = ( $g[ $k ] ?? 0 ) + 1;
		}
		arsort( $g );
		echo '<div class="wrap"><h1>CSP reports (report-only)</h1><p>' . esc_html( count( $rows ) . ' reports saved (max ' . DAAN_CSP_MAX . ')' . ( $rows ? ', from ' . $rows[0]['t'] . ' to ' . end( $rows )['t'] . ' UTC' : '' ) ) . '</p>';
		echo '<table class="widefat striped"><thead><tr><th>Directive | blocked source</th><th>Count</th></tr></thead><tbody>';
		foreach ( $g as $k => $n ) {
			echo '<tr><td>' . esc_html( $k ) . '</td><td>' . (int) $n . '</td></tr>';
		}
		echo '</tbody></table></div>';
	} );
} );
