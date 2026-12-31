<?php
/**
 * D-119 (owner, 2026-12-31): full donor address on both donation forms (/donate/ and the checkout).
 *
 * House and street are the normal WooCommerce lines (billing_address_1 / billing_address_2); landmark and
 * district are order meta. Labels, rules and messages are here once, for both forms. The full address is
 * built in one place (the address format below), so the order screen, mails and the order-received page agree.
 * Never sent to Telegram, the monthly report, Google or logs.
 */

defined( 'ABSPATH' ) || exit;

const DAAN_ADDR_LANDMARK = '_daan_landmark';
const DAAN_ADDR_DISTRICT = '_daan_district';
const DAAN_ADDR_TITLE    = 'Your Address';
const DAAN_ADDR_NOTE     = 'Please give your full address, so that our donor records are complete.';

/** The address fields that are new on the forms: label, example, length limit, error message. */
function daan_addr_fields() {
	return array(
		'house'    => array( 'label' => 'House / Flat No., Building', 'placeholder' => 'H.No. 12, 2nd Floor', 'max' => 100, 'error' => 'Please enter your house or flat number.' ),
		'street'   => array( 'label' => 'Street, Mohalla or Colony', 'placeholder' => 'Gali No. 3, Gandhi Colony', 'max' => 150, 'error' => 'Please enter your street, mohalla or colony.' ),
		'landmark' => array( 'label' => 'Landmark', 'placeholder' => 'Near the post office', 'max' => 100, 'error' => 'Please keep the landmark under 100 characters.' ),
		'district' => array( 'label' => 'District', 'placeholder' => '', 'max' => 60, 'error' => 'Please enter your district.' ),
	);
}

/** Plain one-line text from a form value (already unslashed). */
function daan_addr_clean( $value ) {
	return is_scalar( $value ) ? trim( preg_replace( '/\s+/u', ' ', sanitize_text_field( (string) $value ) ) ) : '';
}

/** Checks cleaned values; returns field => message for each wrong one that was passed in. */
function daan_addr_errors( $values ) {
	$patterns = array(
		'house'    => '/^(?=.*[\p{L}\p{N}]).{1,100}$/u',
		'street'   => '/^(?=.*[\p{L}\p{N}]).{3,150}$/u',
		'landmark' => '/^.{0,100}$/u',
		// Letters in any script. Digits too: "North 24 Parganas" is a real district.
		'district' => "/^(?=.*\\p{L})[\\p{L}\\p{N}][\\p{L}\\p{M}\\p{N}\\x{200C}\\x{200D} .,'&()\\/-]{1,59}$/u",
	);
	$errors = array();
	foreach ( daan_addr_fields() as $key => $f ) {
		if ( isset( $values[ $key ] ) && ! preg_match( $patterns[ $key ], $values[ $key ] ) ) {
			$errors[ $key ] = $f['error'];
		}
	}
	return $errors;
}

/** Saves landmark and district on an order (house and street are WooCommerce's own fields). */
function daan_addr_save( $order, $landmark, $district ) {
	foreach ( array( DAAN_ADDR_LANDMARK => $landmark, DAAN_ADDR_DISTRICT => $district ) as $meta => $value ) {
		if ( '' !== $value ) {
			$order->update_meta_data( $meta, $value );
		}
	}
}

/* ---- The full address, in one order, wherever WooCommerce prints it ---- */

add_filter( 'woocommerce_order_formatted_billing_address', function ( $address, $order ) {
	if ( is_array( $address ) ) {
		$address['daan_landmark'] = (string) $order->get_meta( DAAN_ADDR_LANDMARK );
		$address['daan_district'] = (string) $order->get_meta( DAAN_ADDR_DISTRICT );
	}
	return $address;
}, 10, 2 );

add_filter( 'woocommerce_localisation_address_formats', function ( $formats ) {
	$formats['IN'] = "{name}\n{company}\n{address_1}\n{address_2}\n{daan_landmark}\n{city}\n{daan_district}\n{state}\n{postcode}\n{country}";
	return $formats;
} );

add_filter( 'woocommerce_formatted_address_replacements', function ( $replace, $args ) {
	$landmark = $args['daan_landmark'] ?? '';
	$district = $args['daan_district'] ?? '';

	$replace['{daan_landmark}'] = '' !== $landmark ? 'Landmark: ' . $landmark : '';
	$replace['{daan_district}'] = '' !== $district ? 'District: ' . $district : '';
	return $replace;
}, 10, 2 );

/* ---- Classic checkout ---- */

// After the Checkout Field Editor (1000) and d046.php (10000), so neither can drop or rename these.
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
	if ( empty( $fields['billing'] ) ) {
		return $fields;
	}
	$b    = $fields['billing'];
	$make = function ( $key, $priority, $side, $autocomplete, $old = array() ) {
		$f = daan_addr_fields()[ $key ];
		return array_merge( $old, array(
			'type'         => 'text',
			'label'        => $f['label'],
			'label_class'  => array(),
			'placeholder'  => $f['placeholder'],
			'required'     => 'landmark' !== $key,
			'class'        => array( 'form-row-' . $side, 'daan-addr' ),
			'autocomplete' => $autocomplete,
			'maxlength'    => $f['max'],
			'priority'     => $priority,
		) );
	};
	$b['billing_address_1'] = $make( 'house', 40, 'first', 'address-line1', $b['billing_address_1'] ?? array() );
	$b['billing_address_2'] = $make( 'street', 42, 'last', 'address-line2', $b['billing_address_2'] ?? array() );
	$b['daan_landmark']     = $make( 'landmark', 44, 'first', 'off' );
	$b['daan_district']     = $make( 'district', 52, 'first', 'off' );
	$b['daan_pan_slot']     = array( 'type' => 'daan_pan_slot', 'required' => false, 'priority' => 36 );
	$b['daan_addr_head']    = array( 'type' => 'daan_addr_head', 'required' => false, 'priority' => 38 );
	foreach ( array( 'billing_email' => 32, 'billing_phone' => 34, 'billing_city' => 50, 'billing_state' => 60, 'billing_postcode' => 70 ) as $key => $priority ) {
		if ( isset( $b[ $key ] ) ) {
			$b[ $key ]['priority'] = $priority;
		}
	}
	foreach ( array( 'billing_city' => 'last', 'billing_state' => 'last', 'billing_postcode' => 'first' ) as $key => $side ) {
		if ( isset( $b[ $key ] ) ) {
			$b[ $key ]['class'] = array( 'form-row-' . $side, 'address-field', 'daan-addr' );
		}
	}
	if ( isset( $b['billing_city'] ) ) {
		$b['billing_city']['label'] = 'City / Town / Village';
	}
	uasort( $b, function ( $x, $y ) {
		return (int) ( $x['priority'] ?? 0 ) <=> (int) ( $y['priority'] ?? 0 );
	} );
	$fields['billing'] = $b;
	return $fields;
}, 10010 );

// WooCommerce's address script re-labels and re-sorts the fields in the browser: give it the same values.
add_filter( 'woocommerce_get_country_locale', function ( $locale ) {
	$f  = daan_addr_fields();
	$in = array(
		'address_1' => array( 'label' => $f['house']['label'], 'placeholder' => $f['house']['placeholder'], 'required' => true, 'hidden' => false, 'priority' => 40 ),
		'address_2' => array( 'label' => $f['street']['label'], 'placeholder' => $f['street']['placeholder'], 'required' => true, 'hidden' => false, 'priority' => 42 ),
		'city'      => array( 'label' => 'City / Town / Village', 'required' => true, 'priority' => 50 ),
		'state'     => array( 'label' => 'State', 'required' => true, 'priority' => 60 ),
		'postcode'  => array( 'label' => 'PIN code', 'required' => true, 'priority' => 70 ),
	);
	$locale['IN'] = array_replace_recursive( isset( $locale['IN'] ) && is_array( $locale['IN'] ) ? $locale['IN'] : array(), $in );
	return $locale;
}, 100 );

add_filter( 'woocommerce_form_field_daan_addr_head', function () {
	return '<div class="form-row form-row-wide daan-addr-head" data-priority="38"><h3>' . esc_html( DAAN_ADDR_TITLE ) . '</h3><p>' . esc_html( DAAN_ADDR_NOTE ) . '</p></div>';
} );
add_filter( 'woocommerce_form_field_daan_pan_slot', function () {
	ob_start();
	daan_ot_pan_field( WC()->checkout() );
	return ob_get_clean();
} );

// Our own words instead of "Billing ... is a required field."
add_filter( 'woocommerce_checkout_required_field_notice', function ( $notice, $label, $key = '' ) {
	$f   = daan_addr_fields();
	$own = array(
		'billing_address_1' => $f['house']['error'],
		'billing_address_2' => $f['street']['error'],
		'daan_district'     => $f['district']['error'],
		'billing_city'      => 'Please enter your city, town or village.',
		'billing_state'     => 'Please select your state.',
		'billing_postcode'  => 'Please enter a valid 6-digit Indian PIN code.',
	);
	return $own[ $key ] ?? $notice;
}, 10, 3 );

add_filter( 'woocommerce_checkout_posted_data', function ( $data ) {
	foreach ( array( 'billing_address_1', 'billing_address_2', 'daan_landmark', 'daan_district' ) as $key ) {
		$data[ $key ] = daan_addr_clean( $data[ $key ] ?? '' );
	}
	return $data;
}, 20 );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	$ids   = array( 'house' => 'billing_address_1', 'street' => 'billing_address_2', 'landmark' => 'daan_landmark', 'district' => 'daan_district' );
	$wrong = daan_addr_errors( array_map( function ( $id ) use ( $data ) { return (string) ( $data[ $id ] ?? '' ); }, $ids ) );
	foreach ( $wrong as $key => $message ) {
		if ( ! in_array( $message, $errors->get_error_messages(), true ) ) { // An empty field already has its message.
			$errors->add( $ids[ $key ] . '_validation', $message, array( 'id' => $ids[ $key ] ) );
		}
	}
}, 15, 2 );

add_action( 'woocommerce_checkout_create_order', function ( $order, $data ) {
	daan_addr_save( $order, (string) ( $data['daan_landmark'] ?? '' ), (string) ( $data['daan_district'] ?? '' ) );
}, 10, 2 );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_order_received_page() ) {
		return;
	}
	?>
	<style>
	.woocommerce form.checkout .daan-addr-head{clear:both;float:none;width:100%;padding-top:10px}
	.woocommerce form.checkout .daan-addr-head h3{margin:0 0 4px}
	.woocommerce form.checkout .daan-addr-head p{margin:0;font-size:15px;line-height:1.5;color:#475569}
	#daan_landmark_field .optional{text-transform:capitalize}
	.woocommerce form.checkout .daan-addr.form-row-first{clear:left}
	.form-row:has(.checkout-inline-error-message) #daan-pin-error{display:none}
	@media (max-width:767px){.woocommerce form.checkout .form-row.daan-addr{float:none;width:100%;clear:both}}
	</style>
	<script>
	// After a refused checkout: go to the first wrong field (its message is under it).
	jQuery(function ($) {
		$(document.body).on('checkout_error', function () {
			setTimeout(function () {
				var ids = $('.woocommerce-NoticeGroup-checkout li[data-id]').map(function () { return this.getAttribute('data-id'); }).get();
				var first = $('form.checkout').find('input,select,textarea').filter(function () { return this.id && ids.indexOf(this.id) !== -1; }).get(0);
				if (!first) { return; }
				$('html, body').stop(true);
				var s2 = $(first).next('.select2-container').find('.select2-selection').get(0);
				var el = s2 || first;
				el.focus({ preventScroll: true });
				el.scrollIntoView({ block: 'center' });
			}, 60);
		});
	});
	</script>
	<?php
}, 40 );

/* ---- Block checkout safety net: it carries house and street, but has no district field ---- */

add_action( 'woocommerce_store_api_checkout_update_order_from_request', function ( $order, $request ) {
	$a     = is_array( $request['billing_address'] ) ? $request['billing_address'] : array();
	$wrong = daan_addr_errors( array(
		'house'  => daan_addr_clean( $a['address_1'] ?? $order->get_billing_address_1() ),
		'street' => daan_addr_clean( $a['address_2'] ?? $order->get_billing_address_2() ),
	) );
	if ( $wrong ) {
		throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'daan_address', reset( $wrong ), 400 );
	}
}, 12, 2 );

/* ---- Order screen: staff can edit landmark and district with the address ---- */

// The value is given here: without it the box is empty and a save would wipe the saved text.
add_filter( 'woocommerce_admin_billing_fields', function ( $fields, $order = null ) {
	$value = function ( $meta ) use ( $order ) {
		return $order instanceof WC_Order ? (string) $order->get_meta( $meta ) : '';
	};
	$out = array();
	foreach ( $fields as $key => $field ) {
		$out[ $key ] = $field;
		if ( 'address_2' === $key ) {
			$out['daan_landmark'] = array( 'id' => DAAN_ADDR_LANDMARK, 'label' => 'Landmark', 'show' => false, 'value' => $value( DAAN_ADDR_LANDMARK ) );
		} elseif ( 'city' === $key ) {
			$out['daan_district'] = array( 'id' => DAAN_ADDR_DISTRICT, 'label' => 'District', 'show' => false, 'value' => $value( DAAN_ADDR_DISTRICT ) );
		}
	}
	return $out;
}, 10, 2 );

/* ---- WordPress personal data export and erase ---- */

function daan_addr_orders( $email ) {
	return array_filter(
		wc_get_orders( array(
			'type'          => 'shop_order',
			'billing_email' => $email,
			'status'        => array_merge( array_keys( wc_get_order_statuses() ), array( 'trash' ) ),
			'limit'         => -1,
		) ),
		function ( $order ) {
			return '' !== $order->get_meta( DAAN_ADDR_LANDMARK ) . $order->get_meta( DAAN_ADDR_DISTRICT );
		}
	);
}

add_filter( 'wp_privacy_personal_data_exporters', function ( $exporters ) {
	$exporters['daan-order-address'] = array(
		'exporter_friendly_name' => 'Daan donor landmark and district',
		'callback'               => function ( $email ) {
			$data = array();
			foreach ( daan_addr_orders( $email ) as $order ) {
				$data[] = array(
					'group_id'    => 'daan-order-address',
					'group_label' => 'Donor address: landmark and district',
					'item_id'     => 'daan-address-' . $order->get_id(),
					'data'        => array(
						array( 'name' => 'Donation number', 'value' => $order->get_order_number() ),
						array( 'name' => 'Landmark', 'value' => $order->get_meta( DAAN_ADDR_LANDMARK ) ),
						array( 'name' => 'District', 'value' => $order->get_meta( DAAN_ADDR_DISTRICT ) ),
					),
				);
			}
			return array( 'data' => $data, 'done' => true );
		},
	);
	return $exporters;
} );

// First in the list: WooCommerce's own eraser may remove the e-mail that finds the orders.
add_filter( 'wp_privacy_personal_data_erasers', function ( $erasers ) {
	return array(
		'daan-order-address' => array(
			'eraser_friendly_name' => 'Daan donor landmark and district',
			'callback'             => function ( $email ) {
				$removed = false;
				foreach ( daan_addr_orders( $email ) as $order ) {
					$order->delete_meta_data( DAAN_ADDR_LANDMARK );
					$order->delete_meta_data( DAAN_ADDR_DISTRICT );
					$order->save_meta_data();
					$removed = true;
				}
				return array( 'items_removed' => $removed, 'items_retained' => false, 'messages' => array(), 'done' => true );
			},
		),
	) + $erasers;
}, 100 );
