<?php
/**
 * Donation Sidebar Template Part
 *
 * Shown on sidebar-layout pages: About, Community Kitchen, etc.
 */
?>
<aside data-daan-donate style="background: #fff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); padding: 24px; position: sticky; top: 104px;">
	<h2 style="font-size: 1.25rem; font-weight: 700; color: #111827; text-align: center; margin-bottom: 4px;">Make a Donation</h2>
	<p style="text-align: center; font-size: 0.875rem; color: #64748B; margin-bottom: 20px;">Your kindness, big or small, helps someone today</p>

	<style>[data-daan-donate] .amount-btn.active{background:#C2410C !important;color:#fff !important}</style>
	<div data-daan-free>
	<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px;">
		<?php foreach ( array( 500, 1000, 2500, 5000 ) as $amt ) : ?>
			<button type="button" data-amount="<?php echo $amt; ?>" onclick="selectAmount(this, <?php echo $amt; ?>)" class="amount-btn <?php echo $amt === 1000 ? 'active' : ''; ?>" style="padding:10px 0;border-radius:12px;font-size:0.875rem;font-weight:700;border:none;cursor:pointer;transition:all 0.2s;background:<?php echo $amt === 1000 ? '#C2410C' : '#F1F5F9'; ?>;color:<?php echo $amt === 1000 ? '#fff' : '#334155'; ?>">₹<?php echo $amt; ?></button>
		<?php endforeach; ?>
	</div>
	<?php if ( function_exists( 'daan_p8_impact_html' ) ) { echo daan_p8_impact_html( 'margin-top:-4px;' ); } // phpcs:ignore WordPress.Security.EscapeOutput -- D-086 ?>

	<div style="position: relative; margin-bottom: 20px;">
		<span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #475569; font-weight: 500;">₹</span>
		<input type="number" class="custom-amount" aria-label="Other amount" placeholder="Other amount" oninput="clearAmounts(this)" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:10px 12px 10px 28px;font-size:1rem;font-weight:500;color:#111;transition:border-color 0.2s,box-shadow 0.2s;">
	</div>
	</div>

	<div style="margin-bottom: 20px;">
		<label for="sidebar-cause" style="display:block;font-size:0.875rem;font-weight:600;color:#334155;margin-bottom:8px;">Choose a Cause</label>
		<select id="sidebar-cause" style="width:100%;border-radius:12px;border:2px solid #E2E8F0;padding:10px 12px;font-size:1rem;color:#111;background:#fff;">
			<?php echo daan_widget_cause_options( $GLOBALS['daan_sidebar_cause'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</select>
	</div>

	<button type="button" onclick="daanWidgetGo(this)" style="width:100%;border-radius:12px;background:#B45309;color:#fff;padding:14px 0;font-size:1.125rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);transition:background 0.2s,box-shadow 0.2s;">Donate Now</button>

	<div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-top:16px;font-size:0.75rem;color:#64748B;">
		<span style="display:flex;align-items:center;gap:4px;">
			<svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
			Secure
		</span>
	</div>
</aside>
