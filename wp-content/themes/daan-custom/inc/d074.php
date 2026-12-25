<?php
/**
 * D-074 (owner, 2026-12-21): one small note on the cause pages and donation products, with a link to the
 * matching section of the Terms. On /donate/ and in the donation widgets the "Where Most Needed" note shows
 * only while that cause is chosen. Nothing on cart/checkout, nothing in mails.
 * Own file on purpose: seo-p2.php, p9.php, page-content.php and donation-stepper.php set the "Last updated" date.
 * Rollback: remove the require in functions.php.
 *
 * @package Daan
 */

defined( 'ABSPATH' ) || exit;

/** key => (text, Terms section number, anchor on the Terms page). Text is the owner's, verbatim. */
function daan_d074_notes() {
	return array(
		'wmn'     => array( 'With Where Most Needed, you let our team decide where your donation helps most, for example food, ration kits, medical needs or help for a family in need.', '20.3', 'where-most-needed' ),
		'ration'  => array( 'Our team weighs and checks every kit. The weight may be up to 2% more or less (±2%). We make every effort to make sure the weight is never less. An item that is not available may be replaced with one of equivalent value or weight.', '28', '28-ration-kit-distribution-policy' ),
		'kitchen' => array( 'One meal is approximately equal to two plates of food for one person. The quantity may vary slightly from day to day.', '26', '26-serving-variation-policy' ),
		'iftar'   => array( 'We make every reasonable effort to give Iftar kits to people who are fasting. We cannot confirm this for every person, and we do not turn anyone away.', '23', '23-priority-to-fasting-individuals' ),
	);
}

function daan_d074_note_html( $key ) {
	$n = daan_d074_notes()[ $key ];
	return '<p class="daan-terms-note" data-note="' . esc_attr( $key ) . '" style="margin:12px 0 16px;padding:10px 14px;border-left:4px solid #EA580C;border-radius:8px;background:#FFF7ED;color:#475569;font-size:0.875rem!important;line-height:1.55!important;overflow-wrap:anywhere;">'
		. esc_html( $n[0] ) . ' <a href="' . esc_url( home_url( '/terms-conditions/#' . $n[2] ) ) . '" target="_blank" rel="noopener" style="color:#9A3412;font-weight:600;text-decoration:underline;">Terms, section ' . esc_html( $n[1] ) . '</a></p>';
}

/** The note this page shows itself ('' = none). */
function daan_d074_page_key() {
	$slug = (string) get_post_field( 'post_name', get_queried_object_id() );
	if ( is_singular( 'product' ) ) {
		return array( 'where-most-needed' => 'wmn', 'ration-kit-donation' => 'ration', 'community-kitchen' => 'kitchen', 'ramadan-iftar' => 'iftar' )[ $slug ] ?? '';
	}
	if ( is_page() ) {
		return array( 'where-most-needed' => 'wmn', 'community-kitchen' => 'kitchen', 'ramadan' => 'iftar' )[ $slug ] ?? '';
	}
	return is_singular( 'post' ) && 'ration-kit-distribution-india' === $slug ? 'ration' : '';
}

// Structured pages: right after the first block (answer box, buy box or first text).
add_filter( 'daan_page_data', function ( $data, $slug ) {
	$key = is_admin() || ! is_page( $slug ) ? '' : daan_d074_page_key();
	if ( $key && is_array( $data ) && ! empty( $data['sections'] ) ) {
		array_splice( $data['sections'], 1, 0, array( array( 'type' => 'shortcode', 'heading' => '', 'code' => daan_d074_note_html( $key ) ) ) );
	}
	return $data;
}, 20, 2 );

// Ration hub (post): right after the answer box at the top.
add_filter( 'the_content', function ( $c ) {
	if ( 'ration' !== daan_d074_page_key() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $c;
	}
	$box = function_exists( 'daan_p9_answer_html' ) ? daan_p9_answer_html( 'hub' ) : '';
	$pos = '' !== $box ? strpos( $c, $box ) : false;
	return false === $pos ? daan_d074_note_html( 'ration' ) . $c : substr_replace( $c, $box . daan_d074_note_html( 'ration' ), $pos, strlen( $box ) );
}, 1001 );

// Products: under the amount/number form.
add_action( 'woocommerce_single_product_summary', function () {
	$key = daan_d074_page_key();
	if ( $key ) {
		echo daan_d074_note_html( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}, 35 );

// /donate/ and the donation widgets: the note follows the chosen cause. Not where the page itself already shows it.
add_action( 'wp_footer', function () {
	if ( 'wmn' === daan_d074_page_key() || ( function_exists( 'is_checkout' ) && is_checkout() ) || ( function_exists( 'daan_is_cart_page' ) && daan_is_cart_page() ) ) {
		return;
	}
	?>
	<script>
	(function () {
		var cause = 'Where Most Needed', html = <?php echo wp_json_encode( daan_d074_note_html( 'wmn' ), JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
		function note(after) {
			var d = document.createElement('div');
			d.setAttribute('aria-live', 'polite');
			after.parentNode.insertBefore(d, after.nextSibling);
			return function (on) { d.innerHTML = on ? html : ''; };
		}
		var radios = document.querySelectorAll('input[type="radio"][name="cause"]');
		if (radios.length) {
			var list = radios[0].closest('label').parentNode, show = note(list);
			var run = function () { var c = document.querySelector('input[name="cause"]:checked'); var on = !!c && c.value === cause; list.style.marginBottom = on ? '12px' : '32px'; show(on); };
			list.addEventListener('change', run);
			run();
			return;
		}
		var root = document.querySelector('[data-daan-donate]'), sel = root ? root.querySelector('select') : null;
		if (sel) {
			var showW = note(sel), runW = function () { showW(sel.value === cause); };
			sel.addEventListener('change', runW);
			runW();
		}
	})();
	</script>
	<?php
} );
