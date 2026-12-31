<?php
/**
 * D-046 (owner, 2026-12-07): India-only donations.
 * Checkout and the /donate/ form accept only India: country IN, a valid Indian mobile
 * (10 digits, first 6-9), an Indian state (code saved, name shown) and a 6-digit PIN
 * (first digit 1-9) that fits the state (PIN-prefix map; unknown prefix = not blocked).
 * Browser checks help the donor; the server checks are the real gate.
 */

const DAAN_IN_COUNTRY_ERROR = 'Sorry, we accept donations from India only.';
const DAAN_IN_STATE_ERROR   = 'Please select your state.';
const DAAN_IN_PIN_ERROR     = 'Please enter a valid 6-digit Indian PIN code.';
const DAAN_IN_PIN_STATE_ERR = 'This PIN code does not match the selected state. Please check both.';
const DAAN_IN_STANDARD_LINE = 'Daan Foundation is an India-only charity. We work only in India, serve people in India, and accept donations only from donors in India through Indian payment methods. We do not accept foreign contributions.';
const DAAN_IN_NOTICE        = 'Daan Foundation accepts donations from donors in India only. A valid Indian mobile number and an Indian address are required, and payments are made via Indian UPI only.';

/** WooCommerce's India states: code => name. */
function daan_in_states() {
	$s = ( function_exists( 'WC' ) && WC()->countries ) ? WC()->countries->get_states( 'IN' ) : array();
	return is_array( $s ) ? $s : array();
}

/** State code from a code or a name (the /donate/ form sends names); '' when not an Indian state. */
function daan_in_state_code( $value ) {
	$value  = trim( (string) $value );
	$states = daan_in_states();
	if ( isset( $states[ strtoupper( $value ) ] ) ) {
		return strtoupper( $value );
	}
	$key     = strtolower( remove_accents( $value ) );
	$aliases = array(
		'puducherry'                                => 'PY',
		'pondicherry'                               => 'PY',
		'dadra and nagar haveli and daman and diu'  => 'DH',
		'orissa'                                    => 'OD',
		'uttaranchal'                               => 'UK',
		'chhattisgarh'                              => 'CT',
		'new delhi'                                 => 'DL',
	);
	if ( isset( $aliases[ $key ] ) ) {
		return $aliases[ $key ];
	}
	foreach ( $states as $code => $name ) {
		if ( strtolower( remove_accents( html_entity_decode( $name ) ) ) === $key ) {
			return $code;
		}
	}
	return '';
}

/** State name for display (receipt, export); unknown values are shown as saved. */
function daan_in_state_name( $value ) {
	$states = daan_in_states();
	$code   = strtoupper( trim( (string) $value ) );
	return isset( $states[ $code ] ) ? html_entity_decode( $states[ $code ] ) : (string) $value;
}

/** India Post PIN: first 2 digits => states that use them. A prefix not in the map is not blocked. */
function daan_in_pin_map() {
	$m = array(
		'11' => 'DL', '12' => 'HR', '13' => 'HR,PB', '14' => 'PB', '15' => 'PB', '16' => 'PB,CH,HR',
		'17' => 'HP', '18' => 'JK', '19' => 'JK,LA',
		'20' => 'UP', '21' => 'UP', '22' => 'UP', '23' => 'UP', '24' => 'UP,UK', '25' => 'UP', '26' => 'UK,UP', '27' => 'UP', '28' => 'UP',
		'30' => 'RJ', '31' => 'RJ', '32' => 'RJ', '33' => 'RJ', '34' => 'RJ',
		'36' => 'GJ', '37' => 'GJ', '38' => 'GJ', '39' => 'GJ,DH,DD,DN',
		'40' => 'MH,GA', '41' => 'MH', '42' => 'MH', '43' => 'MH', '44' => 'MH',
		'45' => 'MP', '46' => 'MP', '47' => 'MP', '48' => 'MP', '49' => 'CT',
		'50' => 'TS,AP', '51' => 'AP,TS', '52' => 'AP', '53' => 'AP,PY',
		'56' => 'KA', '57' => 'KA', '58' => 'KA', '59' => 'KA',
		'60' => 'TN,PY', '61' => 'TN', '62' => 'TN', '63' => 'TN', '64' => 'TN',
		'67' => 'KL', '68' => 'KL,LD', '69' => 'KL',
		'70' => 'WB', '71' => 'WB', '72' => 'WB', '73' => 'WB,SK', '74' => 'WB,AN',
		'75' => 'OD', '76' => 'OD', '77' => 'OD',
		'78' => 'AS', '79' => 'AR,MN,ML,MZ,NL,TR,AS',
		'80' => 'BR', '81' => 'BR,JH', '82' => 'JH,BR', '83' => 'JH', '84' => 'BR', '85' => 'BR,JH',
	);
	return array_map( function ( $v ) { return explode( ',', $v ); }, $m );
}

function daan_in_pin_ok( $pin ) {
	return (bool) preg_match( '/^[1-9]\d{5}$/', (string) $pin );
}

/** True when the PIN prefix fits the state, or the prefix is not in the map. */
function daan_in_pin_fits_state( $pin, $state_code ) {
	$map = daan_in_pin_map();
	$p   = substr( (string) $pin, 0, 2 );
	return ! isset( $map[ $p ] ) || in_array( $state_code, $map[ $p ], true );
}

/** All India rules for one address; returns '' or the first error message. */
function daan_in_address_error( $country, $state, $pin ) {
	if ( 'IN' !== strtoupper( trim( (string) $country ) ) ) {
		return DAAN_IN_COUNTRY_ERROR;
	}
	$code = daan_in_state_code( $state );
	if ( ! $code ) {
		return DAAN_IN_STATE_ERROR;
	}
	$pin = preg_replace( '/\s+/', '', (string) $pin );
	if ( ! daan_in_pin_ok( $pin ) ) {
		return DAAN_IN_PIN_ERROR;
	}
	if ( ! daan_in_pin_fits_state( $pin, $code ) ) {
		return DAAN_IN_PIN_STATE_ERR;
	}
	return '';
}

/* ---- WooCommerce checkout ---- */

// Only India can be chosen (WooCommerce then shows "India" as fixed text).
add_filter( 'woocommerce_countries_allowed_countries', function () {
	return array( 'IN' => __( 'India', 'woocommerce' ) );
}, 999 );
add_filter( 'default_checkout_billing_country', function () {
	return 'IN';
}, 999 );

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	if ( isset( $fields['billing']['billing_country'] ) ) {
		$fields['billing']['billing_country']['default'] = 'IN';
		$fields['billing']['billing_country']['label']   = 'Country';
	}
	if ( isset( $fields['billing']['billing_state'] ) ) {
		$fields['billing']['billing_state']['required'] = true;
		$fields['billing']['billing_state']['label']    = 'State';
	}
	if ( isset( $fields['billing']['billing_postcode'] ) ) {
		$fields['billing']['billing_postcode']['label']             = 'PIN code';
		$fields['billing']['billing_postcode']['custom_attributes'] = array( 'inputmode' => 'numeric', 'maxlength' => '6', 'pattern' => '[1-9][0-9]{5}' );
	}
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['type']              = 'tel';
		$fields['billing']['billing_phone']['label']             = 'Mobile Number (+91)';
		$fields['billing']['billing_phone']['placeholder']       = '10-digit mobile number';
		$fields['billing']['billing_phone']['custom_attributes'] = array( 'inputmode' => 'numeric', 'maxlength' => '14', 'autocomplete' => 'tel-national' );
	}
	return $fields;
}, 10000 );

add_filter( 'woocommerce_checkout_posted_data', function ( $data ) {
	if ( isset( $data['billing_postcode'] ) ) {
		$data['billing_postcode'] = preg_replace( '/\s+/', '', (string) $data['billing_postcode'] );
	}
	return $data;
}, 20 );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	$err = daan_in_address_error( $data['billing_country'] ?? '', $data['billing_state'] ?? '', $data['billing_postcode'] ?? '' );
	if ( $err && ! in_array( $err, $errors->get_error_messages(), true ) ) { // An empty field already has this message (D-119).
		$ids = array( DAAN_IN_STATE_ERROR => 'billing_state', DAAN_IN_PIN_ERROR => 'billing_postcode', DAAN_IN_PIN_STATE_ERR => 'billing_postcode' );
		$errors->add( 'daan_india_only', $err, isset( $ids[ $err ] ) ? array( 'id' => $ids[ $err ] ) : '' );
	}
}, 20, 2 );

// Block checkout / Store API safety net (the site uses the classic checkout).
add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	$a   = is_array( $request['billing_address'] ) ? $request['billing_address'] : array();
	$err = daan_in_address_error( $a['country'] ?? $order->get_billing_country(), $a['state'] ?? $order->get_billing_state(), $a['postcode'] ?? $order->get_billing_postcode() );
	if ( $err ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'daan_india_only', $err, 400 );
	}
}, 11, 2 );

/** The India-only notice box (theme orange tokens, wraps on mobile). */
function daan_in_notice_html() {
	return '<div class="daan-india-notice" role="note" style="background:#FFF7ED;border:1px solid #FED7AA;border-left:4px solid #EA580C;border-radius:12px;padding:12px 16px;margin:0 0 16px;color:#7C2D12;font-size:0.9375rem;line-height:1.55;overflow-wrap:anywhere;">' . esc_html( DAAN_IN_NOTICE ) . ( defined( 'DAAN_D048_GC_LINE' ) ? '<br>' . esc_html( DAAN_D048_GC_LINE ) : '' ) . '</div>'; // D-048: general-charity line
}
add_action( 'woocommerce_before_checkout_billing_form', function () {
	echo daan_in_notice_html(); // phpcs:ignore WordPress.Security.EscapeOutput
}, 5 );

// Browser help on checkout: mobile to 10 digits, PIN to 6 digits, PIN-state hint.
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
		return;
	}
	?>
	<script>
	(function () {
		var map = <?php echo wp_json_encode( daan_in_pin_map() ); ?>;
		function box(input, id, text) {
			if (!input) { return; }
			var b = document.getElementById(id);
			if (!text) { if (b) { b.remove(); } return; }
			if (!b) { b = document.createElement('div'); b.id = id; b.setAttribute('role', 'alert'); b.style.color = '#B91C1C'; b.style.fontSize = '0.875rem'; input.parentNode.appendChild(b); }
			b.textContent = text;
		}
		var phone = document.getElementById('billing_phone');
		if (phone) {
			phone.addEventListener('blur', function () {
				var d = phone.value.replace(/\D/g, '');
				if (d.length === 12 && d.indexOf('91') === 0) { d = d.slice(2); }
				else if (d.length === 11 && d.charAt(0) === '0') { d = d.slice(1); }
				else if (d.length === 14 && d.indexOf('0091') === 0) { d = d.slice(4); }
				if (/^[6-9]\d{9}$/.test(d)) { phone.value = d; }
			});
		}
		var pin = document.getElementById('billing_postcode');
		function checkPin() {
			if (!pin) { return; }
			pin.value = pin.value.replace(/\D/g, '').slice(0, 6);
			var st = document.getElementById('billing_state');
			var v = pin.value, msg = '';
			if (v && !/^[1-9]\d{5}$/.test(v)) { msg = <?php echo wp_json_encode( DAAN_IN_PIN_ERROR ); ?>; }
			else if (v && st && st.value && map[v.slice(0, 2)] && map[v.slice(0, 2)].indexOf(st.value) === -1) { msg = <?php echo wp_json_encode( DAAN_IN_PIN_STATE_ERR ); ?>; }
			box(pin, 'daan-pin-error', msg);
		}
		if (pin) { pin.addEventListener('blur', checkPin); }
		if (window.jQuery) { jQuery(document.body).on('change', '#billing_state', checkPin); }
	})();
	</script>
	<?php
}, 30 );

/* ---- Schema: the organisation serves India only ---- */
add_filter( 'rank_math/json_ld', function ( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}
	foreach ( $data as $k => $node ) {
		$t = isset( $node['@type'] ) ? (array) $node['@type'] : array();
		if ( array_intersect( $t, array( 'Organization', 'NGO', 'NonprofitOrganization' ) ) ) {
			$data[ $k ]['areaServed'] = array( '@type' => 'Country', 'name' => 'India' );
		}
	}
	return $data;
}, 100 );

/* ---- Key pages (Phase 6): titles/meta without price, <= 60 chars; one main keyword per page ---- */
function daan_d046_seo() {
	return array(
		'post:ration-kit-distribution-india' => array( 'Ration Kit Donation for Poor Families in India | Daan', 'Donate a ration kit for a poor family in India: atta, rice, dal, oil and more, 18 essentials, given with care. Registered trust, UPI receipt.' ),
		'product:ration-kit-donation'        => array( 'Donate Ration Kit Online in India, ' . daan_d046_money( 'daan_kit_price', 1586 ) . ' | Daan Foundation', 'Donate a ration kit online in India: 18 essentials, about 20 kg (±2%), for one family for ' . daan_d046_money( 'daan_kit_price', 1586 ) . '. Pay by Indian UPI and get a receipt by email.' ),
		'page:ramadan'                       => array( 'Iftar Donation India: Sponsor Ramadan 2027 Iftar Kits', 'Donate iftar in India this Ramadan: sponsor iftar kits (veg biryani, dates, fruit, egg) for fasting people in Amroha, around 300 served a day.' ),
		'product:ramadan-iftar'              => array( 'Sponsor an Iftar Kit for a Fasting Person | Daan', 'Sponsor iftar for a fasting person in India: each iftar kit has veg biryani, dates, fruit and an egg, handed out in Amroha after Asr.' ),
		'page:community-kitchen'             => array( 'Community Kitchen in Amroha: Free Meals for the Poor', 'Our community kitchen in Amroha serves a hot, freshly cooked meal to 100–120 people every day, since 2020, for people of every faith.' ),
		'product:community-kitchen'          => array( 'Donate Food Online in India: Sponsor a Meal, ' . daan_d046_money( 'daan_meal_price', 60 ) . ' | Daan', 'Donate food online in India: ' . daan_d046_money( 'daan_meal_price', 60 ) . ' gives one person a hot, freshly cooked meal at our Community Kitchen, every day. Pay by Indian UPI, receipt by email.' ),
	);
}
function daan_d046_seo_now( $i ) {
	$k = function_exists( 'daan_seo27_key' ) ? daan_seo27_key() : '';
	$m = daan_d046_seo();
	return ( $k && isset( $m[ $k ][ $i ] ) ) ? $m[ $k ][ $i ] : '';
}
add_filter( 'rank_math/frontend/title', function ( $t ) {
	$n = daan_d046_seo_now( 0 );
	return $n ? $n : $t;
}, 200 );
add_filter( 'rank_math/frontend/description', function ( $d ) {
	$n = daan_d046_seo_now( 1 );
	return $n ? $n : $d;
}, 200 );
foreach ( array( 'rank_math/opengraph/facebook/og_title' => 0, 'rank_math/opengraph/twitter/twitter_title' => 0, 'rank_math/opengraph/facebook/og_description' => 1, 'rank_math/opengraph/twitter/twitter_description' => 1 ) as $daan_h => $daan_i ) {
	add_filter( $daan_h, function ( $v ) use ( $daan_i ) {
		$n = daan_d046_seo_now( $daan_i );
		return $n ? $n : $v;
	}, 200 );
}

/* ---- "How it works" (our process) and "Rules" (our own rules, not fiqh); prices live from settings ---- */
function daan_d046_list( $items, $ordered ) {
	$h = $ordered ? '<ol style="list-style:none;padding:0;margin:0;display:grid;gap:10px;">' : '<ul style="margin:0;padding:0 0 0 20px;display:grid;gap:6px;color:#334155;line-height:1.6;">';
	foreach ( $items as $i => $x ) {
		$h .= $ordered
			? '<li style="display:flex;gap:12px;align-items:flex-start;border:1px solid #E2E8F0;border-radius:12px;padding:12px 14px;background:#fff;"><span style="flex:0 0 32px;height:32px;border-radius:9999px;background:#C2410C;color:#fff;font-weight:700;display:flex;align-items:center;justify-content:center;">' . ( $i + 1 ) . '</span><span style="min-width:0;overflow-wrap:anywhere;"><strong style="display:block;color:#111827;">' . esc_html( $x[0] ) . '</strong><span style="color:#475569;">' . esc_html( $x[1] ) . '</span></span></li>'
			: '<li style="overflow-wrap:anywhere;">' . esc_html( $x ) . '</li>';
	}
	return $h . ( $ordered ? '</ol>' : '</ul>' );
}
function daan_d046_money( $fn, $fallback ) {
	return '₹' . number_format_i18n( function_exists( $fn ) ? call_user_func( $fn ) : $fallback );
}
add_shortcode( 'daan_kitchen_steps', function () {
	return daan_d046_list( array(
		array( 'Choose and pay', 'Choose the number of meals (' . daan_d046_money( 'daan_meal_price', 60 ) . ' each) and pay by UPI from India.' ),
		array( 'Confirmation and receipt', 'Once your payment is confirmed, you receive a receipt by email showing our PAN.' ),
		array( 'Cooked fresh', 'Meals are cooked every day at our Community Kitchen.' ),
		array( 'Served with dignity', 'A hot meal is served to 100–120 people in need every day.' ),
	), true );
} );
add_shortcode( 'daan_rules', function ( $atts ) {
	$a = shortcode_atts( array( 'type' => 'iftar' ), $atts );
	$common = array( 'Donations are accepted only from donors in India, by Indian UPI.', 'Every confirmed donation gets a receipt by email.' ); // D-086: on /ramadan/ the 80G line stays only in the FAQ
	if ( 'ration' === $a['type'] ) {
		$r = array( 'For ' . daan_d046_money( 'daan_kit_price', 1586 ) . ', we commit to deliver one complete ration kit of 18 items, about 20 kg in total, to one family in need.', 'Every kit follows the same list of 18 essential items. If an item is not available, it may be replaced with one of equivalent value or weight, and the weight may be up to 2% more or less (±2%). We make every effort to make sure the weight is never less.', 'You can give any number of kits; the total is worked out for you.', 'Kits are packed with care and given to families in need as their own.' );
	} elseif ( 'kitchen' === $a['type'] ) {
		$r = array( 'One meal costs ' . daan_d046_money( 'daan_meal_price', 60 ) . '.', 'Meals are cooked and served at our Community Kitchen.' );
	} else {
		$r = array( 'One Iftar kit is ' . daan_d046_money( 'daan_iftar_kit_price', 91 ) . '. You can give any number of kits.', 'Iftar is handed out after Asr during Ramadan; people may take it home.', 'We do not provide Sehri.', 'Kits given before Ramadan are kept for the coming Ramadan.' );
	}
	return daan_d046_list( array_merge( $r, $common ), false );
} );
function daan_d046_block( $title, $html ) {
	return '<h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:28px 0 12px;">' . esc_html( $title ) . '</h2>' . $html;
}
// Products: ration and kitchen get How it works + Rules; iftar already has steps, so Rules only.
add_action( 'woocommerce_after_single_product_summary', function () {
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$map  = array( 'ration-kit-donation' => 'ration', 'community-kitchen' => 'kitchen', 'ramadan-iftar' => 'iftar' );
	if ( ! isset( $map[ $slug ] ) ) {
		return;
	}
	$t = $map[ $slug ];
	$h = '';
	if ( 'ration' === $t && ! function_exists( 'daan_p2_steps_html' ) ) { // SEO P2 shows its own 4 steps
		$h .= daan_d046_block( 'How It Works', do_shortcode( '[daan_hub_steps type="ration"]' ) );
	} elseif ( 'kitchen' === $t ) {
		$h .= daan_d046_block( 'How It Works', do_shortcode( '[daan_kitchen_steps]' ) );
	}
	$h .= daan_d046_block( 'Rules', do_shortcode( '[daan_rules type="' . $t . '"]' ) );
	echo '<section class="daan-how-rules" style="max-width:1280px;margin:24px auto 0;padding:0 16px;">' . $h . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}, 12 );
// Ration hub (DB page): Rules after the content.
add_filter( 'the_content', function ( $c ) {
	if ( is_singular( 'post' ) && 'ration-kit-distribution-india' === get_post_field( 'post_name', get_queried_object_id() ) && in_the_loop() && is_main_query() ) {
		$c .= '<section class="daan-how-rules">' . daan_d046_block( 'Rules', do_shortcode( '[daan_rules type="ration"]' ) ) . '</section>';
	}
	return $c;
}, 30 );
