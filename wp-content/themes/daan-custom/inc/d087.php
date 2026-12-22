<?php
/**
 * D-087 (owner, 2026-12-22, changed same day): tagline "Daan — insaan se insaan tak" in Roman only.
 * Site: header under the logo (header.php, size in theme.css), footer, thank-you page, 404 (E-1222-B).
 * Donor mails: one line near the signature. Schema slogan and /llms.txt line: inc/entity.php.
 * Never in SEO title/meta.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DAAN_TAGLINE', 'Daan — insaan se insaan tak' );

function daan_tagline_text() {
	return DAAN_TAGLINE;
}

/* ---------- Footer, thank-you page, 404: one line each (E-1222-B) ---------- */

function daan_tagline_line_html( $style ) {
	return '<p class="daan-tagline" style="' . esc_attr( $style ) . '">' . esc_html( DAAN_TAGLINE ) . '</p>';
}
function daan_tagline_footer_html() {
	return daan_tagline_line_html( 'margin:10px 0 16px;font-size:0.875rem;line-height:1.5;font-weight:600;color:#FDBA74;' );
}
add_action( 'woocommerce_thankyou', function () {
	echo daan_tagline_line_html( 'margin:20px 0 0;font-size:0.875rem;line-height:1.5;font-weight:600;color:#9A3412;text-align:center;' ); // phpcs:ignore WordPress.Security.EscapeOutput
}, 99 );

/* ---------- Donor mails ---------- */

function daan_tagline_mail_html( $style = 'margin:12px 0 0;font-size:14px;line-height:1.6;color:#9A3412;' ) {
	return '<p class="daan-tagline" style="' . esc_attr( $style ) . '">' . esc_html( DAAN_TAGLINE ) . '</p>';
}

/** True when every recipient is one of our own addresses (alerts, digests, admin): those mails get no tagline. */
function daan_tagline_internal_only( $to ) {
	$own = array_filter( array_map( 'strtolower', array(
		get_option( 'admin_email' ),
		defined( 'DAAN_NOTIFICATION_EMAIL' ) ? DAAN_NOTIFICATION_EMAIL : '',
		defined( 'DAAN_OT_ALERT_TO' ) ? DAAN_OT_ALERT_TO : '',
		defined( 'DAAN_OT_BCC' ) ? DAAN_OT_BCC : '',
		function_exists( 'daan_pay_notify_recipient' ) ? daan_pay_notify_recipient() : '',
	) ) );
	$list = is_array( $to ) ? $to : explode( ',', (string) $to );
	foreach ( $list as $t ) {
		if ( preg_match( '/[^\s<>]+@[^\s<>]+/', (string) $t, $m ) && ! in_array( strtolower( $m[0] ), $own, true ) ) {
			return false;
		}
	}
	return true;
}

add_filter( 'wp_mail', function ( $args ) {
	$msg     = (string) $args['message'];
	$headers = is_array( $args['headers'] ) ? implode( "\n", $args['headers'] ) : (string) $args['headers'];
	if ( false !== strpos( $msg, 'daan-tagline' ) || ( false === stripos( $headers, 'text/html' ) && false === stripos( $msg, '<html' ) ) ) {
		return $args;
	}
	// A "[Copy]" of a donor mail keeps the same text as the donor's mail.
	if ( daan_tagline_internal_only( $args['to'] ) && 0 !== strpos( (string) $args['subject'], '[Copy]' ) ) {
		return $args;
	}
	$line = daan_tagline_mail_html();
	foreach ( array( 'Team Daan Foundation</p>', 'Daan Foundation Team</strong></p>', 'Daan Foundation Team</p>' ) as $sig ) {
		$pos = strrpos( $msg, $sig );
		if ( false !== $pos ) {
			$args['message'] = substr_replace( $msg, $sig . $line, $pos, strlen( $sig ) );
			return $args;
		}
	}
	$foot = strpos( $msg, '</td></tr><tr><td class="daan-foot"' );
	if ( false !== $foot ) {
		$args['message'] = substr_replace( $msg, $line, $foot, 0 );
	}
	return $args;
}, 20 );

// WooCommerce mails to the donor: the line above the footer (no signature in those templates).
add_filter( 'woocommerce_email_footer_text', function ( $text, $email = null ) {
	if ( is_object( $email ) && method_exists( $email, 'is_customer_email' ) && $email->is_customer_email() ) {
		return daan_tagline_mail_html( 'margin:0 0 10px;font-size:14px;line-height:1.6;color:#9A3412;' ) . $text;
	}
	return $text;
}, 31, 2 );
