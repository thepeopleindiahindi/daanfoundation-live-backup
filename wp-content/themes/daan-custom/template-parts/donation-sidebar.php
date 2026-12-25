<?php
/**
 * Donation Sidebar Template Part
 *
 * Shown on sidebar-layout pages: About, Community Kitchen, etc.
 */
?>
<aside data-daan-donate style="background: #fff; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); padding: 24px; position: sticky; top: 104px;">
	<h2 style="font-size: 1.25rem; font-weight: 700; color: #111827; text-align: center; margin-bottom: 4px;">Make a Donation</h2>
	<p style="text-align: center; font-size: 0.875rem; color: #64748B; margin-bottom: 20px;">Who would you like to help today?</p>

	<style>[data-daan-donate] .amount-btn.active{background:#C2410C !important;color:#fff !important}</style>
	<div data-daan-free>
	<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px;">
		<?php foreach ( array( 500, 1000, 2500, 5000 ) as $amt ) : ?>
			<button type="button" data-amount="<?php echo $amt; ?>" onclick="selectAmount(this, <?php echo $amt; ?>)" class="amount-btn <?php echo $amt === 1000 ? 'active' : ''; ?>" style="padding:10px 0;border-radius:12px;font-size:0.875rem;font-weight:700;border:none;cursor:pointer;transition:all 0.2s;background:<?php echo $amt === 1000 ? '#C2410C' : '#F1F5F9'; ?>;color:<?php echo $amt === 1000 ? '#fff' : '#334155'; ?>">₹<?php echo $amt; ?></button>
		<?php endforeach; ?>
	</div>
	<p class="daan-impact" style="margin:-4px 0 14px;font-size:.8125rem;line-height:1.5;color:#475569;text-align:center;"><?php echo esc_html( daan_k_impact_text() ); // E-1226-P ?></p>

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

	<button type="button" onclick="daanWidgetGo(this)" style="width:100%;border-radius:12px;background:#B45309;color:#fff;padding:14px 0;font-size:1.125rem;font-weight:700;border:none;cursor:pointer;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);transition:background 0.2s,box-shadow 0.2s;">Continue to Donate</button>

	<?php echo daan_k_trust_html( 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email · Since 2020, 100–120 people fed every day.', 'text-align:center;margin-top:14px;' ); // E-1226-P phpcs:ignore WordPress.Security.EscapeOutput ?>
</aside>
