<?php
/**
 * Newsletter (owner 2026-12-16): unsubscribe link in every newsletter mail (token, no login),
 * admin-only "Newsletter subscribers" page with CSV export. No double opt-in. Form design unchanged.
 * Every newsletter mail must be sent with the header "X-Daan-Newsletter: 1": the unsubscribe line is added here.
 * Rollback: remove the require in functions.php (the extra columns can stay).
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

function daan_nl_table() {
	global $wpdb;
	return $wpdb->prefix . 'daan_subscribers';
}

// One-time schema: status + unsubscribed_at (existing rows = subscribed).
add_action( 'init', function () {
	if ( '1' === get_option( 'daan_nl_schema' ) ) {
		return;
	}
	global $wpdb;
	$t    = daan_nl_table();
	$cols = $wpdb->get_col( "SHOW COLUMNS FROM $t" ); // phpcs:ignore WordPress.DB.PreparedSQL
	if ( $cols && ! in_array( 'status', $cols, true ) ) {
		$wpdb->query( "ALTER TABLE $t ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'subscribed', ADD COLUMN unsubscribed_at DATETIME NULL DEFAULT NULL" ); // phpcs:ignore WordPress.DB.PreparedSQL
	}
	if ( $cols ) {
		update_option( 'daan_nl_schema', '1', false );
	}
} );

function daan_nl_token( $email ) {
	return substr( hash_hmac( 'sha256', 'daan-unsub|' . strtolower( trim( $email ) ), wp_salt( 'auth' ) ), 0, 32 );
}
/** Unsubscribe link for one address (no login). */
function daan_nl_unsub_url( $email ) {
	return add_query_arg( array( 'daan_unsub' => rawurlencode( strtolower( trim( $email ) ) ), 't' => daan_nl_token( $email ) ), home_url( '/' ) );
}

/** Subscribe or re-subscribe. Returns 'new', 'again' or 'already'. */
function daan_nl_subscribe( $email ) {
	global $wpdb;
	$t   = daan_nl_table();
	$row = $wpdb->get_row( $wpdb->prepare( "SELECT id, status FROM $t WHERE email = %s", $email ) ); // phpcs:ignore WordPress.DB.PreparedSQL
	if ( $row && 'unsubscribed' !== ( $row->status ?? 'subscribed' ) ) {
		return 'already';
	}
	if ( $row ) {
		$wpdb->update( $t, array( 'status' => 'subscribed', 'unsubscribed_at' => null, 'subscribed_at' => current_time( 'mysql' ) ), array( 'id' => $row->id ) );
		return 'again';
	}
	$wpdb->insert( $t, array( 'email' => $email ), array( '%s' ) );
	return 'new';
}

// Every newsletter mail (header X-Daan-Newsletter): unsubscribe line + List-Unsubscribe header.
add_filter( 'wp_mail', function ( $args ) {
	$h = is_array( $args['headers'] ) ? implode( "\n", $args['headers'] ) : (string) $args['headers'];
	if ( false === stripos( $h, 'X-Daan-Newsletter' ) ) {
		return $args;
	}
	$to  = is_array( $args['to'] ) ? reset( $args['to'] ) : $args['to'];
	$url = daan_nl_unsub_url( $to );
	$line = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.5;color:#64748B;margin:18px 0 0;">You are receiving this because you subscribed on daanfoundation.in. <a href="' . esc_url( $url ) . '" style="color:#C2410C;">Unsubscribe</a></p>';
	$args['message'] = false !== stripos( $args['message'], '</body>' ) ? str_ireplace( '</body>', $line . '</body>', $args['message'] ) : $args['message'] . $line;
	$extra           = 'List-Unsubscribe: <' . esc_url_raw( $url ) . '>';
	$args['headers'] = is_array( $args['headers'] ) ? array_merge( $args['headers'], array( $extra ) ) : trim( $h . "\n" . $extra );
	return $args;
}, 5 );

// Unsubscribe page (noindex): /?daan_unsub=<email>&t=<token>.
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['daan_unsub'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$email = sanitize_email( wp_unslash( rawurldecode( (string) $_GET['daan_unsub'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$tok   = sanitize_text_field( wp_unslash( (string) ( $_GET['t'] ?? '' ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
	$ok    = $email && hash_equals( daan_nl_token( $email ), $tok );
	if ( $ok ) {
		global $wpdb;
		$wpdb->update( daan_nl_table(), array( 'status' => 'unsubscribed', 'unsubscribed_at' => current_time( 'mysql' ) ), array( 'email' => $email ) );
	}
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	add_filter( 'wp_robots', function () {
		return array( 'noindex' => true, 'nofollow' => true );
	}, 999 );
	add_filter( 'rank_math/frontend/robots', function () {
		return array( 'index' => 'noindex', 'follow' => 'nofollow' );
	}, 999 );
	add_filter( 'pre_get_document_title', function () {
		return 'Newsletter | Daan Foundation';
	}, 999 );
	status_header( $ok ? 200 : 400 );
	get_header();
	echo '<section style="max-width:640px;margin:0 auto;padding:56px 16px;text-align:center;">'
		. '<h1 style="font-size:2rem;font-weight:800;color:#111827;margin:0 0 12px;text-align:center;">' . ( $ok ? 'You have been unsubscribed' : 'This link is not valid' ) . '</h1>'
		. '<p style="font-size:1.0625rem;color:#475569;line-height:1.6;margin:0 0 20px;text-align:center;">' . ( $ok ? 'You will not receive our newsletter any more. You can subscribe again at any time from the form at the bottom of our website.' : 'Please use the Unsubscribe link from your newsletter e-mail, or write to us from the Contact page.' ) . '</p>'
		. '<a href="' . esc_url( home_url( '/' ) ) . '" class="btn btn-primary">Back to Home</a></section>';
	get_footer();
	exit;
} );

/* ---------- Admin: Newsletter subscribers (admins only) + CSV ---------- */

add_action( 'admin_menu', function () {
	add_menu_page( 'Newsletter subscribers', 'Newsletter subscribers', 'manage_options', 'daan-newsletter', 'daan_nl_admin_page', 'dashicons-email-alt', 58 );
} );
function daan_nl_rows() {
	global $wpdb;
	return $wpdb->get_results( 'SELECT email, subscribed_at, status, unsubscribed_at FROM ' . daan_nl_table() . ' ORDER BY subscribed_at DESC' ); // phpcs:ignore WordPress.DB.PreparedSQL
}
function daan_nl_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$rows = daan_nl_rows();
	$subs = count( array_filter( $rows, function ( $r ) {
		return 'unsubscribed' !== $r->status;
	} ) );
	$csv  = wp_nonce_url( admin_url( 'admin-post.php?action=daan_nl_csv' ), 'daan_nl_csv' );
	echo '<div class="wrap"><h1>Newsletter subscribers</h1><p>' . esc_html( $subs . ' subscribed · ' . ( count( $rows ) - $subs ) . ' unsubscribed' ) . ' &nbsp; <a class="button" href="' . esc_url( $csv ) . '">Download CSV</a></p>';
	echo '<table class="widefat striped"><thead><tr><th>Email</th><th>Subscribed on</th><th>Status</th></tr></thead><tbody>';
	foreach ( $rows as $r ) {
		$st = 'unsubscribed' === $r->status ? 'Unsubscribed' . ( $r->unsubscribed_at ? ' (' . $r->unsubscribed_at . ')' : '' ) : 'Subscribed';
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $r->subscribed_at ) . '</td><td>' . esc_html( $st ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}
add_action( 'admin_post_daan_nl_csv', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'daan_nl_csv' ) ) {
		wp_die( 'Not allowed.' );
	}
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=newsletter-subscribers-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'subscribed_at', 'status', 'unsubscribed_at' ) );
	foreach ( daan_nl_rows() as $r ) {
		$e = (string) $r->email;
		if ( preg_match( '/^[=+\-@]/', $e ) ) {
			$e = "'" . $e; // CSV formula guard.
		}
		fputcsv( $out, array( $e, $r->subscribed_at, $r->status, $r->unsubscribed_at ) );
	}
	fclose( $out );
	exit;
} );
