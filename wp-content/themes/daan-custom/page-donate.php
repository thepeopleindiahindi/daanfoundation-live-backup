<?php
/**
 * Template Name: Donate
 *
 * 3-step donation form, UPI only (bank transfer closed 2026-10-27).
 * Creates WooCommerce orders via daan_place_order AJAX handler.
 */
$preset_amount = isset($_GET['amount']) ? min( DAAN_MAX_DONATION, max(1, intval($_GET['amount'])) ) : 1000;
// No ?cause= keeps the default. A value we do not recognise selects nothing, and the donor chooses.
$preset_cause  = isset($_GET['cause']) ? daan_cause_from_link( sanitize_text_field( wp_unslash( $_GET['cause'] ) ) ) : ''; // D-086: no cause chosen until the donor chooses
$causes        = daan_donate_form_causes();
// Fidyah & Kaffarah on hold: a link for it shows the notice and the donor chooses a cause themself.
$fk_link_held  = 'Fidyah & Kaffarah' === $preset_cause && daan_fk_hold_on();
if ( $fk_link_held ) {
    $preset_cause = '';
}
// D-043/D-101: kitchen donations not accepted right now: a link for it shows the notice and the donor chooses a cause.
$ck_link_closed = 'Community Kitchen' === $preset_cause && function_exists( 'daan_ramadan_now' ) && daan_ramadan_now();
if ( $ck_link_closed ) {
    $preset_cause = '';
}
// Fixed-price causes (meals, kits): chosen as a number; amount = number × price from the settings (server checks it).
$fixed_causes  = function_exists( 'daan_fixed_causes' ) ? daan_fixed_causes() : array();
unset( $fixed_causes['Fitrana Ration Kit'] ); // D-054: closed cause.
$preset_qty    = isset( $_GET['qty'] ) ? max( 1, min( 100000, intval( $_GET['qty'] ) ) ) : 1;
if ( '' !== $preset_cause && ! in_array( $preset_cause, $causes, true ) && in_array( $preset_cause, daan_donation_causes(), true ) ) {
    $causes[] = $preset_cause; // A valid cause without its own line on the form, reached from a link.
}
// D-093t: ?cause=kaffarah shows the kaffarah alone on this form (inc/e1226i.php); it is never in the general list.
$kf = function_exists( 'daan_kfd_requested' ) && daan_kfd_requested();
if ( $kf ) {
    $preset_cause = DAAN_KF_NAME;
    $causes       = array( DAAN_KF_NAME );
    $fixed_causes = array( DAAN_KF_NAME => daan_kfd_fixed() );
    $preset_qty   = daan_kf_clamp_qty( $preset_qty );
    $fk_link_held = false;
}
$kf_t = $kf ? daan_kfd_texts() : array();
/** D-119: one address field of step 2. */
function daan_donate_addr_field( $key, $autocomplete ) {
	if ( ! function_exists( 'daan_addr_fields' ) ) {
		return;
	}
	$f  = daan_addr_fields()[ $key ];
	$id = 'donor-' . $key;
	printf(
		'<div><label for="%1$s" style="%6$s">%2$s</label><input type="text" id="%1$s" maxlength="%3$d" placeholder="%4$s" autocomplete="%5$s" aria-describedby="%1$s-error" style="%7$s"><div id="%1$s-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div></div>' . "\n",
		esc_attr( $id ),
		esc_html( $f['label'] . ( 'landmark' === $key ? ' (Optional)' : ' *' ) ),
		(int) $f['max'],
		esc_attr( $f['placeholder'] ),
		esc_attr( $autocomplete ),
		'display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;',
		'width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;'
	);
}

get_header();
?>

<!-- Breadcrumbs -->
<div style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
	<div style="max-width:1280px;margin:0 auto;padding:12px 16px;">
		<nav style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#64748B;">
			<a href="/" style="color:#64748B;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#EA580C'" onmouseout="this.style.color='#64748B'">Home</a>
			<span>/</span>
			<span style="color:#111827;font-weight:600;">Donate</span>
		</nav>
	</div>
</div>

<!-- Hero Banner -->
<section style="background:linear-gradient(135deg, #EA580C, #F97316);position:relative;overflow:hidden;">
	<div style="position:relative;max-width:1280px;margin:0 auto;padding:48px 16px;">
		<div style="max-width:768px;">
			<h1 style="font-size:2.25rem;font-weight:800;color:#fff;line-height:1.1;margin:0 0 16px;"><?php echo esc_html( $kf ? $kf_t['h1'] : 'Make a Donation' ); ?></h1>
			<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);line-height:1.625;max-width:576px;margin:0;"><?php echo esc_html( $kf ? $kf_t['lead'] : 'Thank you for thinking of someone in need. Your gift could be a hot meal, a family\'s ration or a warm blanket. Choose below and give by UPI from within India.' ); ?></p>
		</div>
	</div>
</section>


<?php if ( ! $kf ) : ?>
<!-- E-1226-K: trust line -->
<div style="background:#FFF7ED;border-bottom:1px solid #FED7AA;padding:10px 16px;text-align:center;"><?php echo daan_k_trust_html( DAAN_K_TRUST, 'margin:0;color:#7C2D12;font-weight:600;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
<?php endif; ?>

<!-- Step Progress Bar -->
<div style="max-width:800px;margin:0 auto;padding:40px 16px 0;">
	<div class="donation-progress" style="display:flex;align-items:center;justify-content:center;gap:0;margin-bottom:40px;">
		<?php
		$steps = array( 'Amount', 'Details', 'Payment' );
		foreach ( $steps as $i => $label ) :
			$num    = $i + 1;
			$is_last = $i === count( $steps ) - 1;
		?>
			<div style="display:flex;align-items:center;">
				<div style="display:flex;flex-direction:column;align-items:center;gap:8px;">
					<div id="step-circle-<?php echo $num; ?>" style="width:40px;height:40px;border-radius:9999px;background:#C2410C;color:#fff;display:flex;align-items:center;justify-content:center;font-size:0.875rem;font-weight:700;transition:background 0.3s;"><?php echo $num; ?></div>
					<span id="step-label-<?php echo $num; ?>" style="font-size:0.8125rem;font-weight:600;color:#111827;"><?php echo esc_html( $label ); ?></span>
				</div>
				<?php if ( ! $is_last ) : ?>
					<div id="step-line-<?php echo $num; ?>" style="width:80px;height:3px;background:#E5E7EB;margin:0 12px;margin-bottom:28px;border-radius:9999px;transition:background 0.3s;"></div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</div>

<!-- Donation Form -->
<div style="max-width:640px;margin:0 auto;padding:0 16px 64px;">

	<!-- STEP 1: Amount -->
	<div id="step-1">
		<div style="background:#fff;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);padding:32px;">
			<div<?php echo $kf ? ' hidden' : ''; // D-093t: one cause, one-time ?>>
			<h2 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 24px;">Choose Your Giving Type</h2>
			<div style="display:flex;gap:12px;margin-bottom:32px;">
				<button type="button" id="giving-onetime" onclick="setGivingType('one-time')" style="flex:1;padding:12px 0;border-radius:12px;border:2px solid #F97316;background:#FFF7ED;color:#C2410C;font-weight:700;font-size:0.9375rem;cursor:pointer;transition:all 0.2s;">One-Time</button>
				<button type="button" id="giving-monthly" onclick="setGivingType('monthly')" style="flex:1;padding:12px 0;border-radius:12px;border:2px solid #E2E8F0;background:#fff;color:#64748B;font-weight:600;font-size:0.9375rem;cursor:pointer;transition:all 0.2s;">Monthly</button>
			</div>

			<p id="giving-monthly-note" style="margin:-20px 0 28px;color:#475569;font-size:0.875rem;line-height:1.5;">Monthly: nothing is taken automatically, and we do not send reminders yet. You give each month yourself, by UPI.</p>
			<fieldset style="border:0;margin:0;padding:0;min-width:0;"><legend style="display:block;width:100%;padding:0;font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 16px;">Choose a Cause</legend>
			<?php if ( $fk_link_held ) { echo daan_fk_notice_html(); } // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( $ck_link_closed ) { echo daan_ck_closed_notice_html(); } // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<div style="display:flex;flex-direction:column;gap:12px;margin-bottom:32px;">
				<?php foreach ( $causes as $cause ) :
					$is_selected = $cause === $preset_cause; ?>
					<label for="cause-<?php echo esc_attr( sanitize_title( $cause ) ); ?>" style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;border:1px solid #E2E8F0;cursor:pointer;transition:border-color 0.2s,background 0.2s;background:<?php echo $is_selected ? '#FFF7ED' : '#fff'; ?>;border-color:<?php echo $is_selected ? '#F97316' : '#E2E8F0'; ?>;">
						<input type="radio" id="cause-<?php echo esc_attr( sanitize_title( $cause ) ); ?>" name="cause" value="<?php echo esc_attr( $cause ); ?>" <?php echo $is_selected ? 'checked' : ''; ?> onchange="selectCause(this)" style="accent-color:#F97316;width:18px;height:18px;">
						<span style="font-size:0.9375rem;font-weight:500;color:#334155;"><?php echo esc_html( $cause ); ?><?php if ( isset( $fixed_causes[ $cause ] ) ) : ?> <span style="color:#C2410C;font-weight:600;white-space:nowrap;">₹<?php echo esc_html( number_format_i18n( $fixed_causes[ $cause ]['unit'] ) ); ?> per <?php echo esc_html( $fixed_causes[ $cause ]['one'] ); ?></span><?php endif; ?></span>
					</label>
				<?php endforeach; ?>
			</div></fieldset>
			<?php if ( function_exists( 'daan_fam_id' ) && daan_fam_id() ) : // D-109 ?><p id="donate-fam-note" style="display:none;margin:-20px 0 28px;color:#475569;font-size:0.9375rem;line-height:1.5;">Same home every month? <a href="/product/sponsor-a-family/" style="color:#9A3412;font-weight:600;text-decoration:underline;">Sponsor a family</a></p><?php endif; ?>
			</div>
			<p id="donate-cause-err" role="alert" style="display:none;margin:-20px 0 24px;color:#B91C1C;font-weight:600;">Please choose a cause.</p>

			<div id="donate-amount-free">
			<h2 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 16px;">Select Amount</h2>
			<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
				<?php foreach ( array( 500, 1000, 2500, 5000 ) as $amt ) : ?>
					<button type="button" onclick="selectDonateAmount(this, <?php echo $amt; ?>)" class="donate-amount-btn" data-amount="<?php echo $amt; ?>" style="padding:16px 0;border-radius:12px;font-size:1.125rem;font-weight:700;border:2px solid <?php echo $amt === 1000 ? '#F97316' : '#E2E8F0'; ?>;background:<?php echo $amt === 1000 ? '#FFF7ED' : '#fff'; ?>;color:<?php echo $amt === 1000 ? '#EA580C' : '#334155'; ?>;cursor:pointer;transition:all 0.2s;">₹<?php echo $amt; ?></button>
				<?php endforeach; ?>
			</div>
			<div style="position:relative;margin-bottom:32px;">
				<span style="position:absolute;left:16px;top:50%;transform:translateY(-50%);color:#475569;font-weight:600;font-size:1.125rem;">₹</span>
				<input type="number" id="custom-donate-amount" aria-label="Other amount" max="<?php echo (int) DAAN_MAX_DONATION; ?>" placeholder="Other amount" oninput="customDonateAmount(this)" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:14px 16px 14px 36px;font-size:1.125rem;font-weight:500;color:#111;transition:border-color 0.2s;">
			</div>

			</div>
			<div id="donate-amount-qty" style="display:none;margin-bottom:32px;">
				<h2 id="donate-qty-title" style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 6px;">How many?</h2>
				<p id="donate-qty-unit" style="margin:0 0 14px;color:#475569;font-size:0.9375rem;"></p>
				<style>#donate-qty-stepper .daan-stepper-label{display:none}</style>
				<div id="donate-qty-stepper"></div>
				<p id="donate-rk-note" style="display:none;margin:10px 0 0;font-size:0.9375rem;"><a href="/product/ration-kit-donation/#ration-kit-note" style="color:#9A3412;font-weight:600;text-decoration:underline;">About this Ration Kit</a></p>
			</div>

			<p id="donate-does" aria-live="polite" style="display:none;margin:0 0 14px;padding:10px 14px;border-radius:10px;background:#FFF7ED;color:#7C2D12;font-weight:600;font-size:0.9375rem;line-height:1.5;text-align:center;"></p>
			<?php echo $kf ? daan_kfd_sunday_html() : ( function_exists( 'daan_p8_impact_html' ) ? daan_p8_impact_html() : '' ); // Phase 8 step 1; D-093t. phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php if ( ! $kf ) : // E-1226-K ?><p style="margin:0 0 14px;color:#475569;font-size:0.875rem;line-height:1.6;text-align:center;">Since 2020 our Community Kitchen has fed 100–120 people every day. <?php echo esc_html( DAAN_EP_MONEY_SHORT ); ?></p><?php endif; ?>
			<button type="button" onclick="goToStep(2)" style="width:100%;border-radius:12px;background:#C2410C;color:#fff;padding:16px 0;font-size:1.125rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 6px -1px rgba(249,115,22,0.3);transition:background 0.2s;">
				Continue with <span id="step1-amount-display">₹<?php echo number_format($preset_amount); ?></span>
			</button>
			<p style="margin:12px 0 0;text-align:center;font-size:0.875rem;color:#475569;">We accept donations only from within India (UPI).</p>
		</div>
	</div>

	<!-- STEP 2: Details -->
	<div id="step-2" style="display:none;">
		<div style="background:#fff;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);padding:32px;">
			<h3 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 16px;">Your Details</h3>
			<?php echo function_exists( 'daan_in_notice_html' ) ? daan_in_notice_html() : ''; // D-046 ?>

			<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
				<div>
					<label for="donor-firstname" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">First Name *</label>
					<input type="text" id="donor-firstname" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
					<div id="donor-firstname-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				</div>
				<div>
					<label for="donor-lastname" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">Last Name *</label>
					<input type="text" id="donor-lastname" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
					<div id="donor-lastname-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				</div>
			</div>

			<div style="margin-bottom:16px;">
				<label for="donor-email" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">Email Address *</label>
				<input type="email" id="donor-email" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
				<div id="donor-email-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
			</div>

			<div style="margin-bottom:16px;">
				<label for="donor-phone" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">Mobile Number (+91) *</label>
				<input type="tel" id="donor-phone" required autocomplete="tel-national" inputmode="numeric" maxlength="14" placeholder="10-digit mobile number" aria-describedby="donor-phone-error" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
				<div id="donor-phone-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
			</div>

			<div style="margin-bottom:16px;">
				<label for="donor-pan" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">PAN Card Number (Optional)</label>
				<input type="text" id="donor-pan" maxlength="10" autocomplete="off" aria-describedby="donor-pan-help donor-pan-error" oninput="this.value=this.value.toUpperCase()" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
				<div id="donor-pan-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				<p id="donor-pan-help" style="font-size:0.8125rem;color:#64748B;margin:6px 0 0;">PAN is not required. Daan Foundation is not registered under Section 80G.</p>
			</div>

			<?php // D-119: full address; labels, examples and messages come from daan-order-tools/address.php. ?>
			<style>.daan-addr-grid{display:grid;grid-template-columns:1fr;gap:16px;margin-bottom:24px}.daan-addr-grid>div{min-width:0}@media(min-width:640px){.daan-addr-grid{grid-template-columns:1fr 1fr}}</style>
			<h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:24px 0 4px;"><?php echo esc_html( defined( 'DAAN_ADDR_TITLE' ) ? DAAN_ADDR_TITLE : 'Your Address' ); ?></h3>
			<?php if ( defined( 'DAAN_ADDR_NOTE' ) ) : ?><p style="margin:0 0 16px;font-size:0.875rem;line-height:1.5;color:#475569;"><?php echo esc_html( DAAN_ADDR_NOTE ); ?></p><?php endif; ?>
			<div class="daan-addr-grid">
				<?php daan_donate_addr_field( 'house', 'address-line1' ); ?>
				<?php daan_donate_addr_field( 'street', 'address-line2' ); ?>
				<?php daan_donate_addr_field( 'landmark', 'off' ); ?>
				<div>
					<label for="donor-city" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">City / Town / Village *</label>
					<input type="text" id="donor-city" autocomplete="address-level2" aria-describedby="donor-city-error" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
					<div id="donor-city-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				</div>
				<?php daan_donate_addr_field( 'district', 'off' ); ?>
				<div>
					<label for="donor-state" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">State *</label>
					<select id="donor-state" autocomplete="address-level1" aria-describedby="donor-state-error" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;background:#fff;transition:border-color 0.2s;">
						<option value="">Select State</option>
						<option value="Andhra Pradesh">Andhra Pradesh</option>
						<option value="Arunachal Pradesh">Arunachal Pradesh</option>
						<option value="Assam">Assam</option>
						<option value="Bihar">Bihar</option>
						<option value="Chhattisgarh">Chhattisgarh</option>
						<option value="Goa">Goa</option>
						<option value="Gujarat">Gujarat</option>
						<option value="Haryana">Haryana</option>
						<option value="Himachal Pradesh">Himachal Pradesh</option>
						<option value="Jharkhand">Jharkhand</option>
						<option value="Karnataka">Karnataka</option>
						<option value="Kerala">Kerala</option>
						<option value="Madhya Pradesh">Madhya Pradesh</option>
						<option value="Maharashtra">Maharashtra</option>
						<option value="Manipur">Manipur</option>
						<option value="Meghalaya">Meghalaya</option>
						<option value="Mizoram">Mizoram</option>
						<option value="Nagaland">Nagaland</option>
						<option value="Odisha">Odisha</option>
						<option value="Punjab">Punjab</option>
						<option value="Rajasthan">Rajasthan</option>
						<option value="Sikkim">Sikkim</option>
						<option value="Tamil Nadu">Tamil Nadu</option>
						<option value="Telangana">Telangana</option>
						<option value="Tripura">Tripura</option>
						<option value="Uttar Pradesh">Uttar Pradesh</option>
						<option value="Uttarakhand">Uttarakhand</option>
						<option value="West Bengal">West Bengal</option>
						<option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
						<option value="Chandigarh">Chandigarh</option>
						<option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
						<option value="Delhi">Delhi</option>
						<option value="Jammu and Kashmir">Jammu and Kashmir</option>
						<option value="Ladakh">Ladakh</option>
						<option value="Lakshadweep">Lakshadweep</option>
						<option value="Puducherry">Puducherry</option>
					</select>
					<div id="donor-state-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				</div>
				<div>
					<label for="donor-pincode" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:6px;">PIN code *</label>
					<input type="text" id="donor-pincode" maxlength="6" inputmode="numeric" pattern="[1-9][0-9]{5}" autocomplete="postal-code" aria-describedby="donor-pincode-error" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:12px 16px;font-size:1rem;color:#111;transition:border-color 0.2s;">
					<div id="donor-pincode-error" role="alert" style="display:none;color:#B91C1C;font-size:0.875rem;margin-top:6px;"></div>
				</div>
			</div>

			<?php echo $kf ? daan_kfd_note_html() : ''; // D-093t. phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="daan-dpdp-note" style="margin:0 0 12px;font-size:0.8125rem;color:#475569;line-height:1.5;">We use your details only for your <?php echo $kf ? 'kaffarah' : 'donation'; ?> receipt and updates. See our <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" style="color:#C2410C;text-decoration:underline;">Privacy Policy</a>.</p>
			<div style="display:flex;gap:12px;">
				<button type="button" onclick="goToStep(1)" style="flex:1;border-radius:12px;border:2px solid #E2E8F0;background:#fff;color:#475569;padding:14px 0;font-size:1rem;font-weight:600;cursor:pointer;transition:border-color 0.2s;">Back</button>
				<button type="button" onclick="validateAndGoToStep3()" style="flex:3;border-radius:12px;background:#C2410C;color:#fff;padding:14px 0;font-size:1.125rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 6px -1px rgba(249,115,22,0.3);transition:background 0.2s;">Continue</button>
			</div>
		</div>
	</div>

	<!-- STEP 3: Payment -->
	<div id="step-3" style="display:none;">
		<div style="background:#fff;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);padding:32px;">
			<h3 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0 0 24px;">Confirm Your <?php echo $kf ? 'Kaffarah' : 'Donation'; ?></h3>

			<div style="background:#F8FAFC;border-radius:12px;padding:16px;margin-bottom:24px;">
				<div style="display:flex;justify-content:space-between;margin-bottom:8px;">
					<span style="font-size:0.9375rem;color:#64748B;">Amount:</span>
					<span id="summary-amount" style="font-size:1.125rem;font-weight:700;color:#111827;">₹<?php echo number_format($preset_amount); ?></span>
				</div>
				<div style="display:flex;justify-content:space-between;">
					<span style="font-size:0.9375rem;color:#64748B;">Cause:</span>
					<span id="summary-cause" style="font-size:1rem;font-weight:600;color:#111827;"><?php echo esc_html($preset_cause); ?></span>
				</div>
				<div style="display:<?php echo $kf ? 'none' : 'flex'; ?>;justify-content:space-between;margin-top:8px;">
					<span style="font-size:0.9375rem;color:#64748B;">Frequency:</span>
					<span id="summary-frequency" style="font-size:1rem;font-weight:600;color:#111827;">One-Time</span>
				</div>
			</div>

			<?php echo $kf ? daan_kfd_sunday_html() : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<fieldset style="border:0;margin:0 0 20px;padding:0;min-width:0;"><legend class="screen-reader-text" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;padding:0;">Payment method</legend>
				<label for="pay-upi" style="display:flex;align-items:flex-start;gap:12px;padding:16px;border-radius:12px;border:2px solid #F97316;background:#FFF7ED;cursor:pointer;" id="payment-upi-label">
					<input type="radio" id="pay-upi" name="payment_method" value="upq_manual_qr" checked onchange="selectPaymentMethod(this)" style="accent-color:#F97316;width:20px;height:20px;margin-top:2px;">
					<div>
						<span style="font-weight:700;font-size:1rem;color:#111827;">Pay via UPI</span>
						<p style="font-size:0.8125rem;color:#64748B;margin:4px 0 0;">Pay using GPay / PhonePe / PayTM</p>
					</div>
				</label>
			</fieldset>

			<div id="payment-upi-details" style="margin-bottom:24px;">
				<?php if ( function_exists( 'upq_box_html' ) && '' !== trim( (string) upq_value( 'qr_url' ) ) ) : ?>
					<?php echo $kf ? daan_kf_words( upq_box_html() ) : upq_box_html(); // phpcs:ignore WordPress.Security.EscapeOutput -- UPI QR plugin box (handover look). ?>
				<?php else : ?>
				<div class="upi-card upi-card--light" style="text-align:center;">
					<h4 class="upi-card-title">Pay with UPI</h4>
					<img class="upi-card-qr" src="https://daanfoundation.in/wp-content/uploads/2026/08/QR-Code-SBI-Payment-Daan-Foundation.jpeg" alt="UPI QR code - Daan Foundation" loading="lazy" decoding="async">
					<p class="upi-card-text">Scan the QR code with any UPI app to donate.</p>
					<p class="upi-card-id"><span class="upi-card-label">UPI ID:</span> <span class="upi-card-value">sbibhim.instant90923460741799790@sbipay</span> <button type="button" class="upi-copy-btn" data-copy="sbibhim.instant90923460741799790@sbipay" aria-label="Copy UPI ID">Copy</button></p>
					<p class="upi-card-contact">Contact: <a href="tel:+919528206525">+91 95282 06525</a></p>
				</div>
				<?php endif; ?>
			</div>

			<label for="donate-terms" style="display:flex;align-items:flex-start;gap:12px;margin-bottom:16px;font-size:0.9375rem;color:#334155;line-height:1.5;cursor:pointer;">
				<input type="checkbox" id="donate-terms" required style="accent-color:#F97316;width:20px;height:20px;margin-top:2px;flex-shrink:0;">
				<span><?php echo $kf ? daan_kfd_terms_label() : ( function_exists( 'daan_d055_label_html' ) ? daan_d055_label_html() : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			</label>
			<p id="donate-terms-error" role="alert" style="display:none;font-size:0.875rem;color:#B91C1C;margin:-8px 0 16px;"></p>

			<button type="button" id="confirm-btn" onclick="confirmDonation()" style="width:100%;border-radius:12px;background:#C2410C;color:#fff;padding:16px 0;font-size:1.125rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 6px -1px rgba(249,115,22,0.3);transition:background 0.2s;margin-bottom:16px;">
				<?php echo $kf ? 'Confirm My Kaffarah' : 'Confirm My Donation of ₹' . esc_html( number_format( $preset_amount ) ); ?>
			</button>

			<div id="donation-processing" style="display:none;text-align:center;padding:16px;background:#F0F9FF;border:1px solid #BAE6FD;border-radius:12px;margin-bottom:24px;">
				<p style="font-size:0.9375rem;color:#0369A1;margin:0;">Preparing your <?php echo $kf ? 'kaffarah' : 'donation'; ?>...</p>
			</div>

			<div style="background:#F0F9FF;border:1px solid #BAE6FD;border-radius:12px;padding:12px 16px;margin-bottom:24px;">
				<p style="font-size:0.875rem;line-height:1.6;color:#075985;margin:0;"><strong>What happens next:</strong> <?php echo $kf ? 'our team checks your payment and emails your receipt. We also mail you when your kaffarah has been given.' : 'our team checks your payment and emails your receipt. For most donations, we also mail you when your gift is put to use.'; ?></p>
			</div>

			<button type="button" onclick="goToStep(2)" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;background:#fff;color:#475569;padding:14px 0;font-size:1rem;font-weight:600;cursor:pointer;transition:border-color 0.2s;">Back</button>
		</div>
	</div>

</div>

<script>
(function() {
	var currentStep = 1;
	var givingType = 'one-time';

	window.setGivingType = function(type) {
		givingType = type;
		var ot = document.getElementById('giving-onetime');
		var mo = document.getElementById('giving-monthly');
		if (type === 'one-time') {
			ot.style.borderColor = '#F97316'; ot.style.background = '#FFF7ED'; ot.style.color = '#C2410C'; ot.style.fontWeight = '700';
			mo.style.borderColor = '#E2E8F0'; mo.style.background = '#fff'; mo.style.color = '#64748B'; mo.style.fontWeight = '600';
		} else {
			mo.style.borderColor = '#F97316'; mo.style.background = '#FFF7ED'; mo.style.color = '#C2410C'; mo.style.fontWeight = '700';
			ot.style.borderColor = '#E2E8F0'; ot.style.background = '#fff'; ot.style.color = '#64748B'; ot.style.fontWeight = '600';
		}
		document.getElementById('summary-frequency').textContent = type === 'one-time' ? 'One-Time' : 'Monthly';
	};

	// Pre-select from URL params or defaults
	var selectedAmount = <?php echo $preset_amount; ?>;
	var freeAmount = selectedAmount;
	var causeText = <?php echo wp_json_encode( $preset_cause ); ?>;
	var FIXED = <?php echo wp_json_encode( (object) $fixed_causes ); ?>;
	var maxDonationAll = <?php echo (int) DAAN_MAX_DONATION; ?>;
	var qty = <?php echo (int) $preset_qty; ?>;
	function inr(n) { return '₹' + n.toLocaleString('en-IN'); }
	function fixedNow() { return Object.prototype.hasOwnProperty.call(FIXED, causeText) ? FIXED[causeText] : null; }
	function maxQty(f) { return f.max ? f.max : Math.max(1, Math.floor(maxDonationAll / f.unit)); }
	var KF = <?php echo $kf ? 'true' : 'false'; ?>;
	var DOES = <?php echo wp_json_encode( $kf ? new stdClass() : daan_k_does_map(), JSON_HEX_TAG | JSON_HEX_APOS ); ?>; // E-1226-K: what this amount gives
	function confirmLabel() { return KF ? 'Confirm My Kaffarah' : 'Confirm My Donation of ' + inr(selectedAmount > 0 ? selectedAmount : 0); }
	function showDoes() {
		var btn = document.getElementById('confirm-btn');
		if (btn && !btn.disabled) btn.textContent = confirmLabel();
		var el = document.getElementById('donate-does'), d = fixedNow() && Object.prototype.hasOwnProperty.call(DOES, causeText) ? DOES[causeText] : null;
		if (!el) return;
		el.textContent = d && qty > 0 ? d[qty === 1 ? 0 : 1].replace('{a}', inr(selectedAmount)).replace('{n}', qty.toLocaleString('en-IN')) : '';
		el.style.display = el.textContent ? 'block' : 'none';
		var im = document.querySelector('#step-1 .daan-impact');
		if (im) im.style.display = el.textContent ? 'none' : '';
	}
	function showTotal() {
		showDoes();
		var f = fixedNow();
		document.getElementById('step1-amount-display').textContent = inr(selectedAmount > 0 ? selectedAmount : 0);
		document.getElementById('summary-amount').textContent = f
			? qty + ' ' + (qty === 1 ? f.one : f.many) + ' × ' + inr(f.unit) + ' = ' + inr(selectedAmount)
			: inr(selectedAmount > 0 ? selectedAmount : 0);
		var sc = document.getElementById('summary-cause');
		if (sc) sc.textContent = causeText;
	}
	function setQty(n, fromInput) {
		var f = fixedNow(); if (!f) return;
		qty = n;
		selectedAmount = n > 0 ? n * f.unit : 0;
		showTotal();
	}
	function applyCauseMode() {
		var f = fixedNow();
		var fam = document.getElementById('donate-fam-note'); if (fam) fam.style.display = causeText === 'Ration Kit' ? 'block' : 'none';
		document.getElementById('donate-amount-free').style.display = f ? 'none' : 'block';
		document.getElementById('donate-amount-qty').style.display = f ? 'block' : 'none';
		if (!f) { selectedAmount = freeAmount; showTotal(); document.getElementById('donate-rk-note').style.display = 'none'; return; }
		var label = window.daanQtyLabel ? window.daanQtyLabel(causeText, f) : 'Number of ' + f.many;
		document.getElementById('donate-qty-title').textContent = label;
		document.getElementById('donate-qty-unit').textContent = inr(f.unit) + ' per ' + f.one + '. The amount is worked out for you.';
		document.getElementById('donate-rk-note').style.display = causeText === 'Ration Kit' ? 'block' : 'none';
		if (qty < 1 || qty > maxQty(f)) qty = 1;
		var box = document.getElementById('donate-qty-stepper');
		box.innerHTML = '';
		// One stepper; the number chosen in a widget arrives as ?qty= and is shown here, still changeable.
		box.appendChild(window.daanStepper({ label: label, unit: f.unit, meals: f.meals || 0, max: maxQty(f), value: qty, onChange: function(n) { setQty(n, true); } }));
	}

	window.selectDonateAmount = function(btn, amt) {
		document.querySelectorAll('.donate-amount-btn').forEach(function(b) {
			b.style.borderColor = '#E2E8F0'; b.style.background = '#fff'; b.style.color = '#334155';
		});
		btn.style.borderColor = '#F97316'; btn.style.background = '#FFF7ED'; btn.style.color = '#C2410C';
		selectedAmount = amt; freeAmount = amt;
		document.getElementById('custom-donate-amount').value = '';
		document.getElementById('step1-amount-display').textContent = '\u20b9' + amt.toLocaleString('en-IN');
		document.getElementById('summary-amount').textContent = '\u20b9' + amt.toLocaleString('en-IN'); showDoes();
	};

	window.customDonateAmount = function(input) {
		document.querySelectorAll('.donate-amount-btn').forEach(function(b) {
			b.style.borderColor = '#E2E8F0'; b.style.background = '#fff'; b.style.color = '#334155';
		});
		var val = parseInt(input.value) || 0;
		selectedAmount = val; freeAmount = val;
		document.getElementById('step1-amount-display').textContent = '\u20b9' + (val > 0 ? val.toLocaleString('en-IN') : '0');
		document.getElementById('summary-amount').textContent = '\u20b9' + (val > 0 ? val.toLocaleString('en-IN') : '0'); showDoes();
	};

	window.selectCause = function(radio) {
		causeText = radio.value;
		document.getElementById('donate-cause-err').style.display = 'none';
		document.querySelectorAll('input[name="cause"]').forEach(function(r) {
			r.closest('label').style.background = '#fff';
			r.closest('label').style.borderColor = '#E2E8F0';
		});
		radio.closest('label').style.background = '#FFF7ED';
		radio.closest('label').style.borderColor = '#F97316';
		document.getElementById('summary-cause').textContent = causeText;
		applyCauseMode();
	};

	var maxDonation = <?php echo (int) DAAN_MAX_DONATION; ?>;
	var maxDonationText = 'The largest donation we accept online is \u20b9' + maxDonation.toLocaleString('en-IN') + '. Please contact us for a larger amount.';

	window.goToStep = function(step) {
		if (step > 1 && selectedAmount > maxDonation) { alert(maxDonationText); return; }
		if (step > 1 && !causeText) { var ce = document.getElementById('donate-cause-err'); ce.style.display = 'block'; ce.scrollIntoView({block: 'center'}); return; }
		var fx = fixedNow();
		if (step > 1 && fx && (qty < 1 || qty > maxQty(fx))) { alert('Please choose between 1 and ' + maxQty(fx) + ' ' + fx.many + '.'); return; }
		[1,2,3].forEach(function(s) {
			var el = document.getElementById('step-' + s);
			if (el) el.style.display = s === step ? 'block' : 'none';
		});
		[1,2,3].forEach(function(s) {
			var circle = document.getElementById('step-circle-' + s);
			var line = document.getElementById('step-line-' + s);
			if (circle) {
				circle.style.background = s <= step ? '#F97316' : '#E5E7EB';
				circle.style.color = s <= step ? '#fff' : '#94A3B8';
			}
			if (line) line.style.background = s < step ? '#F97316' : '#E5E7EB';
		});
		currentStep = step;
	};

	function showFieldError(id, inputId, text) {
		var box = document.getElementById(id);
		box.textContent = text;
		box.style.display = text ? 'block' : 'none';
		document.getElementById(inputId).style.borderColor = text ? '#B91C1C' : '#E2E8F0';
	}

	// D-119: address fields (field => error message) and their values.
	var ADDR = <?php echo wp_json_encode( (object) ( function_exists( 'daan_addr_fields' ) ? wp_list_pluck( daan_addr_fields(), 'error' ) : array() ) ); ?>;
	function addrValue(k) { return document.getElementById('donor-' + k).value.trim().replace(/\s+/g, ' '); }
	function focusField(el) { el.focus({ preventScroll: true }); el.scrollIntoView({ block: 'center' }); }

	window.validateAndGoToStep3 = function() {
		var phone = document.getElementById('donor-phone').value.replace(/[\s\-().]/g, '');
		var pan = document.getElementById('donor-pan').value.trim().toUpperCase();
		var phoneOk = /^(?:\+91|0091|91|0)?[6-9]\d{9}$/.test(phone);
		var panOk = !pan || /^[A-Z]{5}[0-9]{4}[A-Z]$/.test(pan);
		var first = document.getElementById('donor-firstname').value.trim();
		var last = document.getElementById('donor-lastname').value.trim();
		var email = document.getElementById('donor-email').value.trim();
		var city = document.getElementById('donor-city').value.trim();
		var state = document.getElementById('donor-state').value;
		var pincode = document.getElementById('donor-pincode').value.trim();
		var daanPinMap = <?php echo wp_json_encode( function_exists( 'daan_in_pin_map' ) ? daan_in_pin_map() : array() ); ?>;
		var daanStateCode = <?php echo wp_json_encode( function_exists( 'daan_in_state_code' ) ? array_filter( array_combine( $daan_state_names = array( 'Andhra Pradesh','Arunachal Pradesh','Assam','Bihar','Chhattisgarh','Goa','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Manipur','Meghalaya','Mizoram','Nagaland','Odisha','Punjab','Rajasthan','Sikkim','Tamil Nadu','Telangana','Tripura','Uttar Pradesh','Uttarakhand','West Bengal','Andaman and Nicobar Islands','Chandigarh','Dadra and Nagar Haveli and Daman and Diu','Delhi','Jammu and Kashmir','Ladakh','Lakshadweep','Puducherry' ), array_map( 'daan_in_state_code', $daan_state_names ) ) ) : array() ); ?>;
		var pinStates = daanPinMap[pincode.slice(0, 2)];
		// Every message stands under its field; the first wrong field gets the focus (order = order on the page).
		var checks = [
			['firstname', first, 'Please enter your first name.'],
			['lastname', last, 'Please enter your last name.'],
			['email', email && email.includes('@'), 'Please enter a valid email address.'],
			['phone', phoneOk, 'Please enter a valid 10-digit Indian mobile number.'],
			['pan', panOk, 'Please enter a valid PAN, for example ABCDE1234F, or leave this field empty.']
		];
		Object.keys(ADDR).forEach(function(k) {
			var v = addrValue(k), n = v.length;
			var ok = k === 'landmark' ? n <= 100
				: k === 'house' ? n <= 100 && /[\p{L}\p{N}]/u.test(v)
				: k === 'street' ? n >= 3 && n <= 150 && /[\p{L}\p{N}]/u.test(v)
				: n <= 60 && /^[\p{L}\p{N}][\p{L}\p{M}\p{N}\u200C\u200D .,'&()\/-]+$/u.test(v) && /\p{L}/u.test(v);
			checks.push([k, ok, ADDR[k]]);
		});
		checks.push(['city', /^[\p{L}\p{M}][\p{L}\p{M} .,'&()-]{1,99}$/u.test(city), city ? 'Please enter a valid city.' : 'Please enter your city, town or village.']);
		checks.push(['state', state, 'Please select your state.']);
		var pinOk = /^[1-9]\d{5}$/.test(pincode);
		var pinFits = !(pinStates && daanStateCode[state] && pinStates.indexOf(daanStateCode[state]) === -1);
		checks.push(['pincode', pinOk && pinFits, pinOk ? 'This PIN code does not match the selected state. Please check both.' : 'Please enter a valid 6-digit Indian PIN code.']);
		var wrong = null;
		checks.forEach(function(c) {
			var el = document.getElementById('donor-' + c[0]);
			showFieldError('donor-' + c[0] + '-error', 'donor-' + c[0], c[1] ? '' : c[2]);
			if (!c[1] && (!wrong || (el.compareDocumentPosition(wrong) & Node.DOCUMENT_POSITION_FOLLOWING))) { wrong = el; }
		});
		if (wrong) { focusField(wrong); return; }
		goToStep(3);
	};

	window.selectPaymentMethod = function(radio) {
		// Only UPI is offered (bank transfer closed on 2026-10-27); keep the UPI box visible.
		var u = document.getElementById('payment-upi-details'); if (u) { u.style.display = 'block'; }
	};

	window.confirmDonation = function() {
		var first = document.getElementById('donor-firstname').value.trim();
		var last = document.getElementById('donor-lastname').value.trim();
		var email = document.getElementById('donor-email').value.trim();
		var phone = document.getElementById('donor-phone').value.trim();
		var city = document.getElementById('donor-city').value.trim();
		var state = document.getElementById('donor-state').value;
		var pincode = document.getElementById('donor-pincode').value.trim();
		var paymentMethod = document.querySelector('input[name="payment_method"]:checked');

		if (selectedAmount < 1) { alert('Please select a valid donation amount.'); return; }
		if (!causeText) { alert('Please choose a cause.'); return; }
		if (selectedAmount > maxDonation) { alert(maxDonationText); return; }
		if (!paymentMethod) { alert('Please select a payment method.'); return; }
		var terms = document.getElementById('donate-terms');
		var termsErr = document.getElementById('donate-terms-error');
		if (terms && !terms.checked) { termsErr.textContent = 'Please tick the box to agree to the Terms & Conditions and Privacy Policy before you donate.'; termsErr.style.display = 'block'; terms.focus(); return; }
		if (termsErr) { termsErr.style.display = 'none'; }

		var processing = document.getElementById('donation-processing');
		var btn = document.getElementById('confirm-btn');
		processing.style.display = 'block';
		btn.disabled = true;
		btn.textContent = 'Processing...';

		var formData = new FormData();
		formData.append('action', 'daan_place_order');
		formData.append('daan_order_nonce', '<?php echo esc_js( wp_create_nonce( 'daan_place_order' ) ); ?>');
		formData.append('amount', selectedAmount);
		formData.append('cause', causeText);
		var fxc = fixedNow();
		if (fxc) {
			if (qty < 1 || qty > maxQty(fxc)) { alert('Please choose between 1 and ' + maxQty(fxc) + ' ' + fxc.many + '.'); processing.style.display = 'none'; btn.disabled = false; btn.textContent = confirmLabel(); return; }
			formData.append('qty', qty);
		}
		var noteBox = document.getElementById('donor-note');
		if (noteBox) formData.append('donor_note', noteBox.value);
		formData.append('first_name', first);
		formData.append('last_name', last);
		formData.append('email', email);
		formData.append('phone', phone);
		formData.append('pan', document.getElementById('donor-pan').value.trim());
		Object.keys(ADDR).forEach(function(k) { formData.append(k, addrValue(k)); });
		formData.append('city', city);
		formData.append('state', state);
		formData.append('pincode', pincode);
		formData.append('frequency', givingType);
		formData.append('daan_token', '<?php echo esc_js( wp_generate_uuid4() ); ?>');
		formData.append('payment_method', paymentMethod.value);
		formData.append('terms_agreed', terms && terms.checked ? 'yes' : '');
		// E-1226-A step 6: WooCommerce order attribution (source, device), as the normal checkout sends it.
		try {
			if (window.wc_order_attribution && typeof window.wc_order_attribution.getAttributionData === 'function') {
				var att = window.wc_order_attribution.getAttributionData();
				Object.keys(att).forEach(function(k) { formData.append('wc_order_attribution_' + k, (att[k] === null || att[k] === undefined) ? '' : att[k]); });
			}
		} catch (e) {}

		var aborter = new AbortController();
		setTimeout(function() { aborter.abort(); }, 60000);
		fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
			method: 'POST',
			body: formData,
			signal: aborter.signal
		})
		.then(function(r) { return r.json(); })
		.then(function(data) {
			if (data.success && data.data && data.data.redirect_url) {
				window.location.href = data.data.redirect_url;
			} else {
				var bad = data.data && data.data.field ? document.getElementById('donor-' + data.data.field) : null;
				if (bad) { // the server refused one address field: show the message there
					goToStep(2);
					showFieldError('donor-' + data.data.field + '-error', bad.id, data.data.message);
					focusField(bad);
				} else {
					alert(data.data && data.data.message ? data.data.message : 'Failed to place donation. Please try again.');
				}
				processing.style.display = 'none';
				btn.disabled = false;
				btn.textContent = confirmLabel();
			}
		})
		.catch(function(err) {
			alert('We could not confirm your ' + (KF ? 'kaffarah' : 'donation') + ' because of a network problem. No money has been taken. Please check your connection and press the button again.');
			processing.style.display = 'none';
			btn.disabled = false;
			btn.textContent = confirmLabel();
		});
	};

	// Pre-select amount from URL param or default
	var defaultBtn = document.querySelector('.donate-amount-btn[data-amount="<?php echo $preset_amount; ?>"]');
	if (defaultBtn) {
		selectDonateAmount(defaultBtn, <?php echo $preset_amount; ?>);
	} else {
		document.getElementById('custom-donate-amount').value = <?php echo $preset_amount; ?>;
		customDonateAmount(document.getElementById('custom-donate-amount'));
	}
	// Pre-select cause from URL param
	var causeRadio = document.querySelector('input[name="cause"]:checked');
	if (causeRadio) selectCause(causeRadio);
})();
</script>

<?php
get_footer();
