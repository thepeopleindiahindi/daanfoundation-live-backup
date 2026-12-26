<?php
/**
 * E-1226-K (owner "haan" 2026-12-25, D-098 / D-098a / D-098b): the convincing text on the donation products,
 * named buttons, the trust line under the button, and "your kaffarah" wording for the donor of a kaffarah.
 * Texts of ration / blanket / lihaf / hub / /community-kitchen/ are in inc/seo-p2.php; iftar FAQ in inc/d043.php.
 * Rules kept here: prices from settings, no counts, no "month", kitchen "every day", never linked to Ramadan (D-101).
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

const DAAN_K_TRUST    = 'Registered Trust, Reg. No. 149/11-20/302 · NGO Darpan UP/2024/0462835 · Receipt by email';
const DAAN_K_TRUST_KF = 'Registered Trust · NGO Darpan UP/2024/0462835 · Serving since 2020';

function daan_k_trust_html( $text = DAAN_K_TRUST, $style = '' ) {
	return '<p class="daan-k-trust" style="margin:10px 0 0;font-size:.875rem;line-height:1.5;color:#475569;overflow-wrap:anywhere;' . esc_attr( $style ) . '">' . esc_html( $text ) . '</p>';
}

/** "Where does my money go?" for a named cause (Terms 20.2 and 30, D-105). */
function daan_k_where_faq( $more = '' ) {
	return array( 'Where does my money go?', 'To the cause you choose. A fixed price already includes all costs, such as buying, cooking, packing and delivery. If you give an amount of your own, at least 80% goes to the work itself and up to 20% meets running costs. This is written in our Terms, sections 20.2 and 30.' . $more );
}

function daan_k_price( $fn, $fallback ) {
	return function_exists( 'daan_menu_price' ) ? daan_menu_price( $fn, $fallback ) : '₹' . number_format_i18n( $fallback );
}
function daan_k_winter() {
	return function_exists( 'daan_winter_now' ) && daan_winter_now();
}
function daan_k_ramadan() {
	return function_exists( 'daan_ramadan_now' ) && daan_ramadan_now();
}

/** Texts of the four products that are not in seo-p2.php. */
function daan_k_data( $slug ) {
	$meal  = daan_k_price( 'daan_meal_price', 60 );
	$kit   = daan_k_price( 'daan_kit_price', 1586 );
	$iftar = daan_k_price( 'daan_iftar_kit_price', 91 );
	$lihaf = daan_k_winter() ? daan_k_price( 'daan_lihaf_price', 1000 ) . ' is one lihaf, ' : '';
	$mail  = 'You get a receipt by email with our PAN, and for most donations a short mail about your gift.';
	$d     = array(
		'community-kitchen'  => array(
			'lead'  => '', // The product's short description (database).
			'value' => 'In Indian homes, a guest is never sent away hungry. The kitchen keeps that habit for anyone who comes.',
			'hear'  => 'You get a receipt by email with our PAN. For most donations, a short mail also tells you when your gift has been used in the kitchen.',
			'faq'   => array(
				daan_k_where_faq(),
			),
		),
		'ramadan-iftar'      => array(
			'lead'  => 'A long fast is about to end. Someone who has worked all day comes to us after Asr and can take a full iftar home. ' . $iftar . ' gives one such kit. In Ramadan we serve iftar to around 300 people a day.',
			'value' => 'Sharing iftar is one of the oldest kindnesses of Ramadan. You can share yours with someone you may never meet.',
			'hear'  => 'You will hear from us. A receipt by email with our PAN, and for most donations a short mail when your kits are reserved for Ramadan or put to use.',
			'faq'   => array(), // In the page's own FAQ (inc/d043.php).
		),
		'where-most-needed'  => array(
			'lead'  => 'Some days it is a hot meal. Some days it is a ration kit for a family whose kitchen is empty, or warmth on a cold night. Our team decides where the need is greatest. Your gift goes there.',
			'idea'  => 'To give you an idea: ' . $meal . ' is one hot meal, ' . $lihaf . $kit . ' is one full ration kit. Any amount helps.',
			'value' => 'To give without choosing is its own kind of trust. We take it seriously.',
			'hear'  => $mail,
			'faq'   => array(
				array( 'Who decides, and how?', 'Our team, according to the needs at that time: food, ration kits, winter help or help for a family. Terms, section 20.3 explains this in full.' ),
				array( 'Can I choose the cause myself?', 'Yes. Pick a cause on the donation form, and your gift is used for that. Terms, sections 20.2 and 30 explain how.' ),
			),
		),
		'donation-general-2' => array(
			'lead'  => 'A general donation joins all our work. One day it may be part of someone\'s hot meal. Another day it may help a family fill its kitchen. Our Community Kitchen feeds 100–120 people every day.',
			'idea'  => $meal . ' is one hot meal, ' . $iftar . ' is one iftar kit, ' . $kit . ' is one full ration kit. Any amount helps.',
			'value' => 'Small gifts, given by many people, are how a kitchen stays open.',
			'hear'  => $mail,
			'faq'   => array(
				array( 'Where does my money go?', 'To our charitable work, where our team sees the need: meals, ration kits, winter help or help for a family (Terms, section 20.3).' ),
			),
		),
	);
	return $d[ $slug ] ?? null;
}

function daan_k_slug() {
	return function_exists( 'is_product' ) && is_product() ? (string) get_post_field( 'post_name', get_queried_object_id() ) : '';
}

/* ---------- Button with the name of the work; trust line right under it ---------- */

add_filter( 'woocommerce_product_single_add_to_cart_text', function ( $t, $product = null ) {
	$map = array(
		'ration-kit-donation' => 'Donate a Ration Kit',
		'community-kitchen'   => 'Give Hot Meals',
		'ramadan-iftar'       => 'Give Iftar Kits',
		'blanket-daan'        => 'Donate a Blanket',
		'lihaf-daan'          => 'Donate a Lihaf',
		'where-most-needed'   => 'Give Where Most Needed',
		'donation-general-2'  => 'Make a General Donation',
	);
	return $product instanceof WC_Product && isset( $map[ $product->get_slug() ] ) ? $map[ $product->get_slug() ] : $t;
}, 20, 2 );

add_action( 'woocommerce_after_add_to_cart_form', function () {
	if ( in_array( daan_k_slug(), array( 'ration-kit-donation', 'community-kitchen', 'ramadan-iftar', 'blanket-daan', 'lihaf-daan', 'where-most-needed', 'donation-general-2' ), true ) ) {
		echo daan_k_trust_html(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
} );

/* ---------- Lead over the button; box and FAQ under it ---------- */

add_action( 'woocommerce_single_product_summary', function () {
	$d = daan_k_data( daan_k_slug() );
	if ( $d && '' !== $d['lead'] ) {
		$p = '<p class="daan-p2-lead" style="font-size:1.0625rem;line-height:1.7;color:#1F2937;margin:0 0 16px;">';
		echo $p . esc_html( $d['lead'] ) . '</p>' . ( empty( $d['idea'] ) ? '' : $p . esc_html( $d['idea'] ) . '</p>' ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 3 );

add_action( 'woocommerce_after_single_product_summary', function () {
	$d = daan_k_data( daan_k_slug() );
	if ( $d ) {
		echo '<section class="daan-k-box" style="max-width:1280px;margin:20px auto 0;padding:0 16px;"><div style="padding:16px 18px;border-radius:14px;background:#FFF7ED;border:2px solid #FDBA74;color:#334155;line-height:1.7;">'
			. '<p style="margin:0 0 8px;">' . esc_html( $d['value'] ) . '</p><p style="margin:0;">' . esc_html( $d['hear'] ) . '</p></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 7 );

add_action( 'woocommerce_after_single_product_summary', function () {
	$d = daan_k_data( daan_k_slug() );
	if ( ! $d || ! $d['faq'] ) {
		return;
	}
	$h = '<section class="daan-p2-faq" style="max-width:1280px;margin:0 auto;padding:0 16px;"><h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:28px 0 12px;">Frequently asked questions</h2><div style="display:grid;gap:10px;">';
	foreach ( $d['faq'] as $q ) {
		$h .= '<div style="background:#fff;border:1px solid #E2E8F0;border-radius:12px;padding:14px 16px;"><h3 style="font-size:1rem;font-weight:700;color:#111827;margin:0 0 4px;">' . esc_html( $q[0] ) . '</h3><p style="margin:0;color:#334155;line-height:1.6;">' . esc_html( $q[1] ) . '</p></div>';
	}
	echo $h . '</div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 13 );

// /community-kitchen/: the trust line in the box right under the hero button.
add_filter( 'daan_p9_answer_after', function ( $h, $k = '' ) {
	return 'kitchen' === $k ? $h . daan_k_trust_html() : $h;
}, 20, 2 );

/* ---------- Money lines (home box, /donate/) ---------- */

/** Home box: what each amount gives. Winter items only in season, meals not in Ramadan. */
function daan_k_impact_text() {
	$p = array();
	if ( ! daan_k_ramadan() ) {
		$p[] = daan_k_price( 'daan_meal_price', 60 ) . ' gives one person a hot meal';
	}
	if ( daan_k_winter() ) {
		$p[] = daan_k_price( 'daan_blanket_price', 450 ) . ( $p ? '' : ' gives' ) . ' a warm blanket';
		$p[] = daan_k_price( 'daan_lihaf_price', 1000 ) . ' a cotton lihaf';
	}
	$p[] = daan_k_price( 'daan_kit_price', 1586 ) . ' fills one family\'s kitchen';
	return implode( ' · ', $p );
}

/** /donate/: cause => [ text for 1, text for more ({n}) ]; {a} = the amount. */
function daan_k_does_map() {
	$n = function_exists( 'daan_kit_groups' ) ? (int) daan_kit_groups()['count'] : 18;
	return array(
		'Ration Kit'            => array( 'Your {a} gives one family ' . $n . ' kitchen essentials.', 'Your {a} gives {n} families ' . $n . ' kitchen essentials each.' ),
		'Community Kitchen'     => array( 'Your {a} gives one person a hot meal.', 'Your {a} gives {n} people a hot meal.' ),
		'Ramadan Iftar'         => array( 'Your {a} gives one person their iftar in Ramadan.', 'Your {a} gives {n} people their iftar in Ramadan.' ),
		'Blanket Daan (Winter)' => array( 'Your {a} gives one person a warm blanket.', 'Your {a} gives {n} people a warm blanket each.' ),
		'Lihaf Daan (Winter)'   => array( 'Your {a} gives a family one thick cotton lihaf.', 'Your {a} gives {n} thick cotton lihaf to families in need.' ),
	);
}

/* ---------- Kaffarah (D-098b): the donor reads "your kaffarah", never "order" or "donation" ---------- */

function daan_k_is_kf( $order ) {
	return $order instanceof WC_Order && function_exists( 'daan_kf_is_order' ) && daan_kf_is_order( $order );
}

/** Donor-facing phrases only; staff screens, staff mails, Telegram and MIS never pass through here. */
function daan_kf_words( $html ) {
	return strtr( (string) $html, array(
		'Thank you for your generous donation.'          => 'May Allah accept it from you.',
		'Thank you for your donation'                    => 'Your kaffarah',
		'Your order has been received.'                  => 'We have received your kaffarah.',
		'the details of your donation made on'           => 'the details of your kaffarah request, made on',
		'payment for donation #'                         => 'payment for kaffarah #',
		'payment — donation #'                           => 'payment: kaffarah #',
		'this donation will be cancelled'                => 'this kaffarah will be cancelled',
		'Donation number:'                               => 'Kaffarah number:',
		'Your donation is greatly appreciated. '         => '',
		'Donation details'                               => 'Kaffarah details',
		'Donation Details'                               => 'Kaffarah Details',
		'Order number:'                                  => 'Kaffarah number:',
		'your donation'                                  => 'your kaffarah',
		'Your donation'                                  => 'Your kaffarah',
		'Donation #'                                     => 'Kaffarah #',
	) );
}

foreach ( array( 'customer_on_hold_order', 'customer_processing_order', 'customer_completed_order', 'customer_refunded_order', 'customer_failed_order', 'customer_cancelled_order', 'customer_invoice', 'customer_invoice_paid', 'customer_note', defined( 'UPQ_NF_EMAIL_ID' ) ? UPQ_NF_EMAIL_ID : 'upq_payment_not_found' ) as $daan_k_id ) {
	add_filter( 'woocommerce_email_subject_' . $daan_k_id, function ( $s, $order = null ) use ( $daan_k_id ) {
		if ( ! daan_k_is_kf( $order ) ) {
			return $s;
		}
		$n = $order->get_order_number();
		if ( 'customer_on_hold_order' === $daan_k_id ) {
			return 'We have received your kaffarah request #' . $n;
		}
		return 'customer_completed_order' === $daan_k_id ? 'Payment received: your kaffarah #' . $n . ' is confirmed' : daan_kf_words( $s );
	}, 40, 2 );
	add_filter( 'woocommerce_email_heading_' . $daan_k_id, function ( $s, $order = null ) {
		return daan_k_is_kf( $order ) ? daan_kf_words( $s ) : $s;
	}, 40, 2 );
}

// Mail body, donor mails of a kaffarah only: from the header hook to the footer hook of the same template.
add_action( 'woocommerce_email_header', function ( $heading = '', $email = null ) {
	$GLOBALS['daan_k_mail'] = false;
	if ( $email instanceof WC_Email && $email->is_customer_email() && daan_k_is_kf( $email->object ) ) {
		$GLOBALS['daan_k_mail'] = ob_start();
	}
}, 0, 2 );
add_action( 'woocommerce_email_footer', function () {
	if ( ! empty( $GLOBALS['daan_k_mail'] ) ) {
		$GLOBALS['daan_k_mail'] = false;
		echo daan_kf_words( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 100 );

/** Thank-you page: the title says it once, so the sentence under it does not repeat it. */
function daan_k_thankyou_words( $html ) {
	return daan_kf_words( strtr( $html, array(
		'Thank you for your donation!' => 'Thank you. We have received your kaffarah request.',
		'Thank you! We have received your donation request. Our team verifies' => 'Our team verifies',
		'Thank you for your donation'  => 'Your kaffarah request',
	) ) );
}
add_action( 'template_redirect', function () {
	if ( function_exists( 'is_order_received_page' ) && is_order_received_page() && daan_k_is_kf( wc_get_order( absint( get_query_var( 'order-received' ) ) ) ) ) {
		ob_start( 'daan_k_thankyou_words' );
	}
}, 2 );
