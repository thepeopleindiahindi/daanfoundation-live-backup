<?php
/**
 * E-1226-I (owner 2026-12-25, D-093t): kaffarah on our own /donate/ form (/donate/?cause=kaffarah&qty=N).
 * Switch: daan_kf_own_form_on() in daan-order-tools/kaffarah.php (option daan_kf_ownform, or the kaffarah preview).
 * Kaffarah is never in the general cause list: only that link opens it, alone, with a fixed price checked on the server.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

/** Is this /donate/ request the kaffarah link? */
function daan_kfd_requested() {
	return isset( $_GET['cause'] ) && is_scalar( $_GET['cause'] ) && function_exists( 'daan_kf_own_form_on' ) && daan_kf_own_form_on() // phpcs:ignore WordPress.Security.NonceVerification
		&& daan_kf_is_link( sanitize_text_field( wp_unslash( $_GET['cause'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

/** Same shape as one entry of daan_fixed_causes(). */
function daan_kfd_fixed() {
	return array( 'unit' => daan_kf_unit(), 'one' => 'kaffarah', 'many' => 'kaffarahs', 'kit' => 'kaffarah', 'fund' => false, 'max' => daan_kit_max_qty( 'kaffarah' ), 'meals' => DAAN_KF_MEALS );
}

function daan_kfd_texts() {
	return array(
		'h1'   => 'Give Kaffarah',
		'lead' => 'One kaffarah gives 2 full meals to each of 10 people in need. You can give by UPI from within India, and every confirmed kaffarah gets a receipt by email.',
	);
}

/** The planned Sunday, same rule and words as the order mail. */
function daan_kfd_sunday_html() {
	return '<style>.daan-kf-sunday{margin:0 0 16px;color:#334155;font-size:.9375rem;line-height:1.6}@media(min-width:768px){.daan-kf-sunday{padding:10px 14px;border-left:4px solid #EA580C;border-radius:8px;background:#FFF7ED}}</style>' // D-093o: flat on mobile
		. '<p class="daan-kf-sunday">Planned day, once your payment is confirmed by Saturday night: <b>'
		. esc_html( daan_kf_date_text( daan_kf_due_sunday( time() ) ) ) . '</b>.</p>';
}

function daan_kfd_note_html() {
	return '<div style="margin-bottom:24px;">'
		. '<label for="donor-note" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">Anything you want to tell us? (optional)</label>'
		. '<textarea id="donor-note" rows="3" maxlength="300" placeholder="For example: a question, or a request about your kaffarah" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;resize:vertical;"></textarea></div>';
}

function daan_kfd_terms_label() {
	$a = '<a href="%s" target="_blank" rel="noopener" style="color:#C2410C;text-decoration:underline;">%s</a>';
	return 'I have read and agree to the ' . sprintf( $a, esc_url( daan_kf_terms_url() ), 'Kaffarah Terms' ) . ', '
		. sprintf( $a, esc_url( get_permalink( DAAN_D055_TERMS_PAGE ) ?: home_url( '/terms-conditions/' ) ), 'Terms &amp; Conditions' ) . ' and '
		. sprintf( $a, esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ), 'Privacy Policy' ) . '.';
}

/** What the checkout hooks did for a kaffarah: the planned Sunday; plus the note and the Terms consent. Caller saves. */
function daan_kfd_prepare_order( $order, $note ) {
	$order->update_meta_data( DAAN_KF_SUNDAY, daan_kf_order_sunday( $order ) );
	$order->update_meta_data( '_daan_kf_terms_agreed', 'yes' );
	$note = daan_kf_clean_note( $note );
	if ( '' !== $note ) {
		$order->set_customer_note( $note );
	}
}

/** The donate card on /kaffarah/, 6812 and the articles: our stepper, then our form. Works without JavaScript too. */
function daan_kfd_card_html() {
	$f = daan_kfd_fixed();
	ob_start();
	?>
	<form class="kf-form" method="get" action="<?php echo esc_url( home_url( '/donate/' ) ); ?>">
		<input type="hidden" name="cause" value="kaffarah">
		<div class="kf-step">
			<label class="kf-calc"><span>Number of kaffarahs</span>
				<input type="number" name="qty" value="1" min="1" max="<?php echo (int) $f['max']; ?>" step="1" inputmode="numeric">
			</label>
		</div>
		<button type="submit" class="btn">Give Kaffarah</button>
	</form>
	<script>(function(){var f=document.currentScript.previousElementSibling,s=f&&f.querySelector('.kf-step'),i=s&&s.querySelector('input');if(!i||!window.daanStepper){return;}
	var w=window.daanStepper({label:'Number of kaffarahs',unit:<?php echo (int) $f['unit']; ?>,meals:<?php echo (int) $f['meals']; ?>,max:<?php echo (int) $f['max']; ?>,value:parseInt(i.value,10)||1,input:i});s.innerHTML='';s.appendChild(w);})();</script>
	<?php
	return ob_get_clean();
}
