<?php
/**
 * D-109 (owner, 2026-12-27): product "Sponsor a Family": one ration kit a month to the same home for 3, 6 or 12 months.
 * Paid once. Price = kits x the kit price setting, always worked out on the server.
 * Switch: option daan_family_plan = yes. Product id: option daan_family_product. Page: tpl-family.php.
 * Rollback: ~/backups-daan/e1227l/family.sh off (product to draft, switch off).
 * The names used on orders must not contain "ration kit": donor-updates.php would send its day 2/4/7 mails.
 * The family's name, number and address are never stored here and never sent by this code.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

function daan_fam_id() {
	return 'yes' === get_option( 'daan_family_plan', 'no' ) ? (int) get_option( 'daan_family_product', 0 ) : 0;
}
function daan_fam_is( $id ) {
	return $id && (int) $id === daan_fam_id();
}
function daan_fam_plans() {
	return array( 3 => '3 months', 6 => '6 months', 12 => '1 year' );
}
/** A valid plan, or 0. */
function daan_fam_plan( $raw ) {
	$n = is_scalar( $raw ) && preg_match( '/^\d{1,2}$/', (string) $raw ) ? (int) $raw : 0;
	return isset( daan_fam_plans()[ $n ] ) ? $n : 0;
}
function daan_fam_unit() {
	return function_exists( 'daan_kit_price' ) ? daan_kit_price() : 1586;
}
function daan_fam_money( $n ) {
	return '₹' . number_format_i18n( $n );
}

/* ---------- Price, cart and order ---------- */

foreach ( array( 'woocommerce_product_get_price', 'woocommerce_product_get_regular_price' ) as $daan_fam_hook ) {
	add_filter( $daan_fam_hook, function ( $price, $product ) {
		if ( ! daan_fam_is( $product->get_id() ) ) {
			return $price;
		}
		$plan = daan_fam_plan( $product->get_meta( '_daan_fam_cart_plan' ) );
		return (string) ( daan_fam_unit() * ( $plan ? $plan : 3 ) );
	}, 30, 2 );
}
add_filter( 'woocommerce_get_price_html', function ( $html, $product ) {
	return daan_fam_is( $product->get_id() ) ? 'From ' . daan_fam_money( daan_fam_unit() * 3 ) : $html;
}, 30, 2 );

// In lists the button opens the page, where the donor chooses the months.
add_filter( 'woocommerce_product_add_to_cart_url', function ( $url, $product ) {
	return daan_fam_is( $product->get_id() ) ? get_permalink( $product->get_id() ) : $url;
}, 30, 2 );
add_filter( 'woocommerce_product_supports', function ( $ok, $feature, $product ) {
	return 'ajax_add_to_cart' === $feature && daan_fam_is( $product->get_id() ) ? false : $ok;
}, 30, 3 );
add_filter( 'woocommerce_product_add_to_cart_text', function ( $t, $product = null ) {
	return $product instanceof WC_Product && daan_fam_is( $product->get_id() ) ? 'Choose the months' : $t;
}, 30, 2 );

add_filter( 'woocommerce_add_to_cart_validation', function ( $ok, $product_id ) {
	if ( ! $ok || ! daan_fam_is( $product_id ) ) {
		return $ok;
	}
	if ( ! daan_fam_plan( wp_unslash( $_REQUEST['daan_plan'] ?? '' ) ) ) { // phpcs:ignore WordPress.Security
		wc_add_notice( 'Please choose 3, 6 or 12 months.', 'error' );
		return false;
	}
	foreach ( WC()->cart ? WC()->cart->get_cart() : array() as $key => $item ) { // One plan in a donation: the newest choice.
		if ( daan_fam_is( $item['product_id'] ) ) {
			WC()->cart->remove_cart_item( $key );
		}
	}
	return $ok;
}, 30, 2 );
add_filter( 'woocommerce_add_cart_item_data', function ( $data, $product_id ) {
	if ( daan_fam_is( $product_id ) ) {
		$plan                  = daan_fam_plan( wp_unslash( $_REQUEST['daan_plan'] ?? '' ) ); // phpcs:ignore WordPress.Security
		$data['daan_fam_plan'] = $plan ? $plan : 3;
	}
	return $data;
}, 10, 2 );
$daan_fam_cart = function ( $item ) {
	if ( isset( $item['daan_fam_plan'], $item['data'] ) && daan_fam_is( $item['product_id'] ?? 0 ) ) {
		$item['data']->update_meta_data( '_daan_fam_cart_plan', daan_fam_plan( $item['daan_fam_plan'] ) ); // In memory only.
	}
	return $item;
};
add_filter( 'woocommerce_add_cart_item', $daan_fam_cart, 20 );
add_filter( 'woocommerce_get_cart_item_from_session', $daan_fam_cart, 20 );

add_filter( 'woocommerce_get_item_data', function ( $rows, $item ) {
	$plan = daan_fam_plan( $item['daan_fam_plan'] ?? 0 );
	if ( $plan ) {
		$rows[] = array( 'key' => 'Plan', 'value' => daan_fam_plans()[ $plan ] . ', ' . $plan . ' kits, one every month' );
	}
	return $rows;
}, 10, 2 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $item, $key, $values, $order ) {
	$plan = daan_fam_plan( $values['daan_fam_plan'] ?? 0 );
	if ( ! $plan || ! daan_fam_is( $values['product_id'] ?? 0 ) ) {
		return;
	}
	$name = 'Sponsor a Family (' . daan_fam_plans()[ $plan ] . ')';
	$item->set_name( $name );
	$item->add_meta_data( 'Plan', $plan . ' kits, one every month', true );
	$order->update_meta_data( '_daan_donation_cause', $name );
	$order->update_meta_data( '_daan_family_plan', $plan );
}, 20, 4 );

/* ---------- Team: "kit given" on the order page (Order actions), one mail to the donor for each kit ---------- */

add_filter( 'woocommerce_order_actions', function ( $actions, $order = null ) {
	$plan = $order instanceof WC_Order ? daan_fam_plan( $order->get_meta( '_daan_family_plan' ) ) : 0;
	$done = $plan ? (int) $order->get_meta( '_daan_family_given' ) : 0;
	if ( $plan && $done < $plan && $order->has_status( 'completed' ) ) {
		$actions['daan_family_kit'] = 'Family plan: kit ' . ( $done + 1 ) . ' of ' . $plan . ' given, email the donor';
	}
	return $actions;
}, 10, 2 );

function daan_fam_kit_given( $order ) {
	$plan = daan_fam_plan( $order->get_meta( '_daan_family_plan' ) );
	$n    = (int) $order->get_meta( '_daan_family_given' ) + 1;
	if ( ! $plan || $n > $plan || ! $order->has_status( 'completed' ) || $order->get_total_refunded() > 0 ) {
		return false;
	}
	if ( time() - (int) $order->get_meta( '_daan_family_given_at' ) < DAY_IN_SECONDS ) {
		$order->add_order_note( 'Family plan: nothing sent. A kit was already marked as given in the last 24 hours.' );
		return false;
	}
	$left  = $plan - $n;
	$no    = $order->get_order_number();
	$sub   = 'Kit ' . $n . ' of ' . $plan . ' has been given – Donation #' . $no;
	$lines = array(
		'Kit ' . $n . ' of ' . $plan . ' has been given to the family you sponsor (Donation #' . $no . ').',
		$left ? ( 1 === $left ? 'One kit is left. We will write to you when it has been given.' : $left . ' kits are left, one every month. We will write to you after each one.' ) : 'This was the last kit of your plan. Thank you for standing by this family all the way.',
		'If you have a question, just reply to this email.',
	);
	$first = trim( $order->get_billing_first_name() );
	$p     = '<p style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#1F2937;margin:0 0 14px;">';
	$html  = $p . 'Dear ' . esc_html( '' !== $first ? $first : 'Donor' ) . ',</p>';
	foreach ( $lines as $l ) {
		$html .= $p . esc_html( $l ) . '</p>';
	}
	$html .= $p . 'Team Daan Foundation</p>';
	if ( ! is_email( $order->get_billing_email() ) || ! wp_mail( $order->get_billing_email(), $sub, $html, array( 'Content-Type: text/html; charset=UTF-8' ) ) ) {
		$order->add_order_note( 'Family plan: the email for kit ' . $n . ' of ' . $plan . ' could not be sent. The kit is not counted yet; please try again.' );
		return false;
	}
	$order->update_meta_data( '_daan_family_given', $n );
	$order->update_meta_data( '_daan_family_given_at', time() );
	$order->save_meta_data();
	$order->add_order_note( 'Family plan: kit ' . $n . ' of ' . $plan . ' marked as given, donor emailed.' );
	return true;
}
add_action( 'woocommerce_order_action_daan_family_kit', 'daan_fam_kit_given' );

/** Homes sponsored: confirmed (completed) orders with a plan, without test orders. */
function daan_fam_homes() {
	$n = get_transient( 'daan_fam_homes' );
	if ( false === $n ) {
		$n = 0;
		foreach ( wc_get_orders( array( 'type' => 'shop_order', 'limit' => -1, 'status' => array( 'wc-completed' ), 'meta_key' => '_daan_family_plan', 'meta_compare' => 'EXISTS' ) ) as $o ) { // phpcs:ignore WordPress.DB.SlowDBQuery
			$n += ( function_exists( 'daan_is_test_order' ) && daan_is_test_order( $o ) ) || ! daan_fam_plan( $o->get_meta( '_daan_family_plan' ) ) ? 0 : 1;
		}
		set_transient( 'daan_fam_homes', $n, HOUR_IN_SECONDS );
	}
	return (int) $n;
}
add_action( 'woocommerce_order_status_changed', function () {
	delete_transient( 'daan_fam_homes' );
} );

/* ---------- Page ---------- */

function daan_fam_page() {
	return daan_fam_id() && is_singular( 'product' ) && daan_fam_is( get_queried_object_id() );
}
add_filter( 'template_include', function ( $t ) {
	return daan_fam_page() ? get_template_directory() . '/tpl-family.php' : $t;
}, 99 );
add_action( 'wp_enqueue_scripts', function () {
	if ( daan_fam_page() ) {
		$f = '/assets/css/family-plan.css';
		wp_enqueue_style( 'daan-family-plan', get_template_directory_uri() . $f, array(), filemtime( get_template_directory() . $f ) );
	}
}, 120 );

/** Questions on the page; the same list goes into the FAQ schema. Answers may hold one link. */
function daan_fam_faq() {
	$one = '<a class="l" href="' . esc_url( home_url( '/product/ration-kit-donation/' ) ) . '">give one ration kit</a>';
	return array(
		array( 'How do I sponsor a family in India?', 'Choose 3, 6 or 12 months on this page and pay by Indian UPI. We find a family in need and bring one ration kit to that home every month.' ),
		array( 'Is this the same as “adopt a family”?', 'Some people search for “adopt a family in India”. The idea is close, but we say “sponsor”. The family runs its own home, and you stand by them.' ),
		array( 'Will every kit go to the same family?', 'Yes, for the months you choose. If the family moves away or no longer needs help, we tell you and give the remaining kits to another family in need.' ),
		array( 'Will money be taken from my account every month?', 'No. You pay once. There is no auto-pay.' ),
		array( 'Can I meet the family?', 'Yes, with the 1 year plan. We give you the name, mobile number and address of a family that has agreed, so you can call or visit. We do not send photos of the family.' ),
		array( 'Does one kit last a full month?', 'It depends on how many people live in the home. We promise one kit every month, not a full month of food.' ),
		array( 'Can I give just one kit?', 'Yes. You can ' . $one . ' for ' . daan_fam_money( daan_fam_unit() ) . '.' ),
	);
}
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) || ! daan_fam_page() ) {
		return $data;
	}
	$q = array();
	foreach ( daan_fam_faq() as $f ) {
		$q[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $f[1] ) ) );
	}
	$data['daanFamilyFaq'] = array( '@type' => 'FAQPage', '@id' => get_permalink( daan_fam_id() ) . '#faq', 'mainEntity' => $q );
	return $data;
}, 330 );

/* ---------- E-1227-M: links to the plan on other pages. All of them go away with the switch ("rollback family"). ---------- */

function daan_fam_link( $text, $style = 'color:#9A3412;font-weight:600;text-decoration:underline;' ) {
	return daan_fam_id() ? '<a href="' . esc_url( home_url( '/product/sponsor-a-family/' ) ) . '"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>' . esc_html( $text ) . '</a>' : esc_html( $text );
}
/** [daan_family_link]: used in articles; plain words when the plan is switched off. */
add_shortcode( 'daan_family_link', function () {
	return daan_fam_link( 'Sponsor a Family', '' );
} );

function daan_fam_line() {
	return daan_fam_id() ? '<p class="daan-fam-line" style="margin:16px 0;padding:12px 16px;border-left:4px solid #FDBA74;background:#FFF7ED;border-radius:8px;color:#334155;line-height:1.6;">Want to help the same home every month? ' . daan_fam_link( 'Sponsor a family' ) . ' for 3, 6 or 12 months.</p>' : '';
}
add_action( 'woocommerce_after_add_to_cart_form', function () {
	if ( function_exists( 'is_product' ) && is_product() && 'ration-kit-donation' === get_post_field( 'post_name', get_queried_object_id() ) ) {
		echo daan_fam_line(); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 50 );
// Ration hub: below the first section, that is before the second heading of the stored text.
add_filter( 'the_content', function ( $c ) {
	if ( ! daan_fam_id() || ! is_singular( 'post' ) || 'ration-kit-distribution-india' !== get_post_field( 'post_name', get_queried_object_id() ) || ! in_the_loop() || ! is_main_query() ) {
		return $c;
	}
	$a = strpos( $c, '<h2' );
	$b = false === $a ? false : strpos( $c, '<h2', $a + 3 );
	return false === $b ? $c : substr( $c, 0, $b ) . daan_fam_line() . "\n" . substr( $c, $b );
}, 5 );

/** Home section, between "Choose a Cause" and "Why Trust Us". */
function daan_fam_home_html() {
	if ( ! daan_fam_id() ) {
		return '';
	}
	$url = home_url( '/product/sponsor-a-family/' );
	$h   = '<!-- Sponsor a Family (D-109) --><section class="section daan-fam" aria-labelledby="daan-fam-h"><div class="container"><div class="section-header"><h2 id="daan-fam-h">Sponsor a Family</h2><p>One ration kit every month, to the same home.</p></div><div class="daan-fam-grid">';
	foreach ( daan_fam_plans() as $n => $label ) {
		$h .= '<a class="daan-fam-card" href="' . esc_url( $url . '?plan=' . $n ) . '"><span class="daan-fam-top"><b>' . esc_html( $label ) . '</b> <strong>' . esc_html( daan_fam_money( daan_fam_unit() * $n ) ) . '</strong></span><span class="daan-fam-bar" aria-hidden="true">' . str_repeat( '<i class="on"></i>', $n ) . str_repeat( '<i></i>', 12 - $n ) . '</span><span class="daan-fam-txt">' . (int) $n . ' ration kits, one every month</span></a>';
	}
	return $h . '</div><p class="daan-fam-note">You give once, by UPI. We email you after each kit. Give for 1 year and, when the family agrees, you can call and visit them.</p><p class="daan-fam-go"><a class="btn btn-primary" href="' . esc_url( $url ) . '">Sponsor a Family</a></p></div></section>';
}
add_action( 'wp_enqueue_scripts', function () {
	if ( daan_fam_id() && is_front_page() ) {
		$f = '/assets/css/family-home.css';
		wp_enqueue_style( 'daan-family-home', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
	}
}, 150 );
