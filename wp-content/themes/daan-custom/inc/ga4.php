<?php
/**
 * D-061 (owner 2026-12-14): Google Analytics 4 from the theme (no plugin, no Site Kit).
 *
 * - gtag.js (async) + config for one Measurement ID, in wp_head.
 * - Not loaded for logged-in admins / shop managers (our own traffic is not counted).
 * - Events: add_to_cart (product page Donate, /donate/ Confirm), begin_checkout
 *   (checkout page), purchase (order-received page, once per order: order meta flag).
 * - No personal data ever goes to Google: no name, phone, email, address, UTR or
 *   order key. The order key is stripped from page_location / page_referrer.
 *
 * Does not touch the Search Console verification meta or the India rules (d046.php).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DAAN_GA4_ID', 'G-L5T6XW3M8L' );

/** True when the tag should be printed for this request. */
function daan_ga4_enabled() {
	if ( is_admin() || wp_doing_ajax() || is_feed() || is_robots() || is_trackback() ) {
		return false;
	}
	if ( is_user_logged_in() && ( current_user_can( 'manage_options' ) || current_user_can( 'manage_woocommerce' ) ) ) {
		return false;
	}
	return true;
}

/** Item list for GA4: product name + quantity (+ price), nothing about the donor. */
function daan_ga4_item( $name, $qty, $price ) {
	return array(
		'item_name' => wp_strip_all_tags( (string) $name ),
		'quantity'  => max( 1, (int) $qty ),
		'price'     => round( (float) $price, 2 ),
	);
}

add_action(
	'wp_head',
	function () {
		if ( ! daan_ga4_enabled() ) {
			return;
		}
		$id = DAAN_GA4_ID;
		?>
<!-- D-061 Google Analytics 4 -->
		<?php if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) : ?>
<meta name="referrer" content="origin">
<script>/* The Google tag reads the address bar for its own page_view: hide the order key while it runs, then put it back so a reload still shows the order. */
(function(){var f=location.href;if(!/[?&]key=/.test(f))return;var c=f.split('?')[0],rs=history.replaceState;rs.call(history,history.state,'',c);
/* rs is saved before the Google tag wraps history, so putting the key back does not send a second page_view. */
function back(){if(location.href===c)rs.call(history,history.state,'',f);}try{new PerformanceObserver(function(l){l.getEntries().forEach(function(e){if(/\/g\/collect/.test(e.name))back();});}).observe({type:'resource',buffered:true});}catch(e){}
addEventListener('load',function(){setTimeout(back,6000);});addEventListener('pagehide',back);})();</script>
		<?php endif; ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
gtag('js',new Date());gtag('config','<?php echo esc_js( $id ); ?>',{allow_google_signals:false,allow_ad_personalization_signals:false});
</script>
		<?php
	},
	20
);

add_action(
	'wp_footer',
	function () {
		if ( ! daan_ga4_enabled() || ! function_exists( 'WC' ) ) {
			return;
		}

		$events = array();

		// purchase: thank-you page only, once per order.
		if ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
			$order_id = absint( get_query_var( 'order-received' ) );
			$key      = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			$order    = $order_id ? wc_get_order( $order_id ) : false;
			if ( $order && $key && hash_equals( $order->get_order_key(), $key ) && ! $order->get_meta( '_daan_ga4_purchase_sent' ) ) {
				$items = array();
				foreach ( $order->get_items( array( 'line_item', 'fee' ) ) as $item ) { // /donate/ orders use fee lines.
					$qty     = max( 1, (int) $item->get_quantity() );
					$items[] = daan_ga4_item( $item->get_name(), $qty, $qty ? (float) $item->get_total() / $qty : 0 );
				}
				$events[] = array(
					'purchase',
					array(
						'transaction_id' => (string) $order->get_order_number(),
						'value'          => round( (float) $order->get_total(), 2 ),
						'currency'       => 'INR',
						'items'          => $items,
					),
				);
				$order->update_meta_data( '_daan_ga4_purchase_sent', gmdate( 'c' ) );
				$order->save_meta_data();
			}
		} elseif ( function_exists( 'is_checkout' ) && is_checkout() && WC()->cart && ! WC()->cart->is_empty() ) {
			// begin_checkout: checkout page with a cart.
			$items = array();
			foreach ( WC()->cart->get_cart() as $line ) {
				$product = $line['data'];
				$qty     = (int) $line['quantity'];
				$items[] = daan_ga4_item( $product ? $product->get_name() : '', $qty, $qty ? (float) $line['line_total'] / $qty : 0 );
			}
			$events[] = array(
				'begin_checkout',
				array(
					'value'    => round( (float) WC()->cart->get_total( 'edit' ), 2 ),
					'currency' => 'INR',
					'items'    => $items,
				),
			);
		}

		// add_to_cart on a product page: fired when the Donate form is submitted.
		$product_js = '';
		if ( is_product() ) {
			$product = wc_get_product( get_queried_object_id() );
			if ( $product && $product->is_purchasable() ) {
				$product_js = wp_json_encode(
					array(
						'name'  => wp_strip_all_tags( $product->get_name() ),
						'price' => round( (float) wc_get_price_to_display( $product ), 2 ),
					)
				);
			}
		}

		$donate_page = is_page( 'donate' );

		if ( ! $events && ! $product_js && ! $donate_page ) {
			return;
		}
		?>
<script>
(function(){if(typeof gtag!=='function')return;
var here=location.origin+location.pathname;
<?php foreach ( $events as $e ) : ?>gtag('event',<?php echo wp_json_encode( $e[0] ); ?>,Object.assign(<?php echo wp_json_encode( $e[1] ); ?>,{page_location:here}));
<?php endforeach; ?>
<?php if ( $product_js ) : ?>var p=<?php echo $product_js; // phpcs:ignore WordPress.Security.EscapeOutput -- wp_json_encode ?>;var sent=false;
document.addEventListener('submit',function(ev){var f=ev.target;if(sent||!f||!f.matches||!f.matches('form.cart'))return;var q=parseInt((f.querySelector('input.qty')||{}).value,10)||1;sent=true;
gtag('event','add_to_cart',{currency:'INR',value:Math.round(p.price*q*100)/100,items:[{item_name:p.name,quantity:q,price:p.price}]});},true);
<?php endif; ?>
<?php if ( $donate_page ) : ?>var dsent=false;
document.addEventListener('click',function(ev){var b=ev.target&&ev.target.closest&&ev.target.closest('#confirm-btn');if(!b||dsent)return;var t=document.getElementById('donate-terms');if(t&&!t.checked)return;
var c=document.querySelector('input[name="cause"]:checked');var a=parseInt(((document.getElementById('summary-amount')||{}).textContent||'').replace(/[^0-9]/g,''),10)||0;if(!c||a<1)return;dsent=true;
gtag('event','add_to_cart',{currency:'INR',value:a,items:[{item_name:c.value,quantity:1,price:a}]});},true);
<?php endif; ?>
})();
</script>
		<?php
	},
	50
);
