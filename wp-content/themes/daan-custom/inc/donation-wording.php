<?php
/**
 * Donor-facing WooCommerce wording on product, cart and checkout pages: donation words, not shop words.
 * Only labels change; fields, totals and the payment flow do not. Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_product_single_add_to_cart_text', function () { return 'Donate'; } );
add_filter( 'woocommerce_product_add_to_cart_text', function () { return 'Donate'; } );
add_filter( 'woocommerce_order_button_text', function () { return 'Complete donation'; } );

add_filter(
	'gettext_woocommerce',
	function ( $translation, $text ) {
		static $map = array(
			'Billing details'                        => 'Donor details',
			'Billing &amp; Shipping'                 => 'Donor details',
			'Your order'                             => 'Your donation',
			'Product'                                => 'Cause',
			'Subtotal'                               => 'Amount',
			'Order notes'                            => 'Donation notes',
			'Notes about your order, e.g. special notes for delivery.' => 'Any note about your donation.',
			'Cart totals'                            => 'Donation total',
			'Proceed to checkout'                    => 'Continue to donate',
			'Update cart'                            => 'Update donation',
			'Your cart is currently empty.'          => 'You have not selected a donation yet.',
			'Return to shop'                         => 'Choose a cause',
			'Related products'                       => 'Other causes',
			'You may also like&hellip;'              => 'Other causes',
			// D-068 (owner, 2026-12-18): notices.
			'Continue shopping'                      => 'Add another donation',
			'View cart'                              => 'View donation',
			'Cart updated.'                          => 'Donation updated.',
			'Add to cart: &ldquo;%s&rdquo;'          => 'Donate: &ldquo;%s&rdquo;',
			'&ldquo;%s&rdquo; has been added to your cart' => '&ldquo;%s&rdquo; added to your donation',
			'You cannot add another "%s" to your cart.' => '"%s" is already in your donation.',
			'Checkout is not available whilst your cart is empty.' => 'You have not selected a donation yet.',
		);
		return ( ! is_admin() && isset( $map[ $text ] ) ) ? $map[ $text ] : $translation;
	},
	20,
	2
);

// D-068: "… added to your donation" (singular and plural) and the button next to it.
add_filter(
	'ngettext_woocommerce',
	function ( $translation, $single ) {
		return ( ! is_admin() && '%s has been added to your cart.' === $single ) ? '%s added to your donation.' : $translation;
	},
	20,
	2
);
add_filter(
	'woocommerce_continue_shopping_redirect',
	function () {
		return home_url( '/appeals/' );
	}
);

// D-068: checkout H1 (page.php prints the page title). The page title itself, its slug and menus stay.
add_filter(
	'the_title',
	function ( $title, $id = 0 ) {
		if ( ! is_admin() && in_the_loop() && function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() && (int) $id === (int) wc_get_page_id( 'checkout' ) ) {
			return 'Complete Your Donation';
		}
		return $title;
	},
	20,
	2
);
/** The cart page. It is also set as WooCommerce's shop page, so is_cart() alone is false there. */
function daan_is_cart_page() {
	return function_exists( 'is_cart' ) && ( is_cart() || ( is_shop() && wc_get_page_id( 'shop' ) === wc_get_page_id( 'cart' ) ) );
}
add_filter(
	'woocommerce_page_title',
	function ( $title ) {
		return daan_is_cart_page() ? 'Your donation' : $title;
	}
);
add_filter(
	'body_class',
	function ( $classes ) {
		if ( daan_is_cart_page() ) {
			$classes[] = 'daan-cart';
		}
		return $classes;
	}
);
// D-068: look of the cart and checkout pages only (not the order-received page).
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( function_exists( 'is_checkout' ) && ( daan_is_cart_page() || ( is_checkout() && ! is_wc_endpoint_url() ) ) ) {
			$f = '/assets/css/checkout.css';
			wp_enqueue_style( 'daan-checkout', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
		}
	},
	99
);

/* D-069: the list of donations (cart page, product category and product search pages): equal cards. Products, prices and logic stay. */
function daan_is_donation_list() {
	return function_exists( 'is_shop' ) && ( daan_is_cart_page() || is_shop() || is_product_taxonomy() );
}
add_action(
	'wp',
	function () {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
	}
);
// Every card has a photo: the product's own, or the one used at the top of its donation page.
add_action(
	'woocommerce_before_shop_loop_item_title',
	function () {
		global $product;
		$id = $product ? $product->get_id() : 0;
		if ( $id && has_post_thumbnail( $id ) ) {
			echo get_the_post_thumbnail( $id, 'woocommerce_single', array( 'sizes' => '(min-width: 1024px) 260px, (min-width: 768px) 33vw, 50vw' ) );
		} elseif ( $id && function_exists( 'daan_product_hero' ) ) {
			$h   = daan_product_hero( $id );
			$set = function_exists( 'daan_hero_srcset' ) ? daan_hero_srcset( $h['image'] ) : '';
			printf( '<img src="%s"%s alt="%s" loading="lazy" decoding="async">', esc_url( $h['image'] ), $set ? ' srcset="' . esc_attr( $set ) . '" sizes="(min-width: 1024px) 260px, (min-width: 768px) 33vw, 50vw"' : '', esc_attr( $h['alt'] ) );
		}
	},
	10
);
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( daan_is_donation_list() ) {
			$f = '/assets/css/donation-list.css';
			wp_enqueue_style( 'daan-donation-list', get_template_directory_uri() . $f, array( 'daan-theme' ), filemtime( get_template_directory() . $f ) );
		}
	},
	99
);

// "Choose a cause" goes to the donate page, not the empty shop page.
add_filter(
	'woocommerce_return_to_shop_redirect',
	function () {
		return home_url( '/donate/' );
	}
);

// The same upper limit as the /donate/ form.
add_action(
	'woocommerce_after_checkout_validation',
	function ( $data, $errors ) {
		if ( WC()->cart && (float) WC()->cart->get_total( 'edit' ) > DAAN_MAX_DONATION ) {
			$errors->add( 'daan_max_donation', daan_max_donation_message() );
		}
		foreach ( WC()->cart ? WC()->cart->get_cart() : array() as $item ) {
			if ( 'donation' === $item['data']->get_type() && (float) $item['data']->get_price( 'edit' ) < 1 ) {
				$errors->add( 'daan_min_donation', daan_donation_amount_message() );
				break;
			}
		}
	},
	10,
	2
);

/** A typed donation amount is a number from Rs 1 up to the limit. */
function daan_donation_amount_ok( $value ) {
	return is_numeric( $value ) && (float) $value >= 1 && (float) $value <= DAAN_MAX_DONATION;
}

function daan_donation_amount_message() {
	return 'Please enter an amount of at least ₹1. ' . daan_max_donation_message();
}

// Amount box on donation products: whole rupees from 1 up to the limit, in the browser and on the server.
add_filter(
	'get_post_metadata',
	function ( $value, $object_id, $meta_key ) {
		return '_donation_amount_increment' === $meta_key ? array( 1 ) : $value;
	},
	10,
	3
);
add_action( 'woocommerce_before_add_to_cart_button', 'ob_start', 9, 0 );
add_action(
	'woocommerce_before_add_to_cart_button',
	function () {
		echo str_replace( 'min="0"', 'min="1" max="' . (int) DAAN_MAX_DONATION . '"', (string) ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	},
	11,
	0
);
add_filter(
	'woocommerce_cart_item_price',
	function ( $price ) {
		return str_replace( 'min="0"', 'min="1" max="' . (int) DAAN_MAX_DONATION . '"', $price );
	},
	20
);
add_filter(
	'woocommerce_add_to_cart_validation',
	function ( $passed, $product_id ) {
		$product = wc_get_product( $product_id );
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- only read to refuse a bad amount.
		if ( $product && 'donation' === $product->get_type() && isset( $_POST['donation_amount'] ) && ! daan_donation_amount_ok( wp_unslash( $_POST['donation_amount'] ) ) ) {
			wc_add_notice( daan_donation_amount_message(), 'error' );
			return false;
		}
		return $passed;
	},
	10,
	2
);
add_filter(
	'woocommerce_update_cart_action_cart_updated',
	function ( $updated ) {
		foreach ( WC()->cart->get_cart() as $key => $item ) {
			$field = 'donation_amount_' . $key;
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce checked the cart nonce.
			if ( isset( $_POST[ $field ] ) && ! daan_donation_amount_ok( wp_unslash( $_POST[ $field ] ) ) ) {
				unset( $_POST[ $field ] );
				wc_add_notice( daan_donation_amount_message(), 'error' );
			}
		}
		return $updated;
	},
	1
);

// The same checkout sent twice (double click, retry on a slow network) goes to the order already made.
add_action(
	'woocommerce_checkout_before_customer_details',
	function () {
		echo '<input type="hidden" name="daan_token" value="' . esc_attr( wp_generate_uuid4() ) . '">';
	}
);
function daan_checkout_idem_key() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce checked the checkout nonce.
	return daan_idem_key( $_POST['daan_token'] ?? '', array( sanitize_email( wp_unslash( $_POST['billing_email'] ?? '' ) ) ) );
}
add_action(
	'woocommerce_before_checkout_process',
	function () {
		$existing = daan_idem_begin( daan_checkout_idem_key() );
		if ( $existing ) {
			wp_send_json( array( 'result' => 'success', 'redirect' => $existing->get_checkout_order_received_url() ) );
		}
	}
);
add_action(
	'woocommerce_checkout_order_created',
	function ( $order ) {
		daan_idem_finish( daan_checkout_idem_key(), $order );
	}
);
// The button says it is working, and comes back if the checkout fails.
add_action(
	'wp_footer',
	function () {
		if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
			return;
		}
		?>
		<script>
		jQuery(function ($) {
			var label = '';
			$('form.checkout').on('checkout_place_order', function () {
				var b = $('#place_order');
				label = b.text();
				b.prop('disabled', true).text('Processing...');
				return true;
			});
			$(document.body).on('checkout_error', function () {
				if (label) { $('#place_order').prop('disabled', false).text(label); }
			});
		});
		</script>
		<?php
	}
);

// An account e-mail with no name greets the donor.
add_filter(
	'woocommerce_mail_content',
	function ( $content ) {
		return str_replace( 'Dear ,', 'Dear Donor,', $content );
	}
);

// One of each cause: no quantity box on product or cart; the value stays 1, and donating again keeps it at 1.
add_filter( 'woocommerce_is_sold_individually', '__return_true' );
add_filter( 'woocommerce_add_to_cart_sold_individually_found_in_cart', '__return_false' );
add_filter(
	'option_woocommerce_checkout_privacy_policy_text',
	function ( $text ) {
		return str_replace( 'process your order', 'process your donation', (string) $text );
	}
);
