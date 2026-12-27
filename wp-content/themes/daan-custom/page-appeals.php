<?php
/**
 * Template Name: Emergency Appeals
 *
 * Appeals page — urgent causes, appeal cards with progress bars, seasonal campaigns, CTA.
 */
get_header();
?>

<!-- Breadcrumbs -->
<div style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
	<div style="max-width:1280px;margin:0 auto;padding:12px 16px;">
		<nav style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#64748B;">
			<a href="/" style="color:#64748B;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#64748B'">Home</a>
			<span>/</span>
			<span style="color:#111827;font-weight:600;">Current Appeals</span>
		</nav>
	</div>
</div>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#EA580C,#F97316);padding:48px 16px;text-align:center;">
	<div style="max-width:768px;margin:0 auto;">
		<h1 style="font-size:2.25rem;font-weight:800;color:#fff;line-height:1.1;margin:0 0 16px;">Current Appeals</h1>
		<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);margin:0;">A hot meal, a full kitchen, a warm night. Choose what you would like to give someone today.</p>
	</div>
</section>

<!-- E-1226-K: trust line -->
<div style="background:#FFF7ED;border-bottom:1px solid #FED7AA;padding:10px 16px;text-align:center;"><?php echo daan_k_trust_html( DAAN_K_TRUST, 'margin:0;color:#7C2D12;font-weight:600;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>

<!-- Current Emergency Appeals -->
<div style="max-width:1280px;margin:0 auto;padding:48px 16px;">
	<h2 style="font-size:1.875rem;font-weight:700;color:#111827;margin:0 0 32px;text-align:center;">Our Appeals</h2>
	<div style="display:grid;grid-template-columns:1fr;gap:24px;">
		<style>@media (min-width:768px){.appeals-grid{grid-template-columns:repeat(3,1fr)!important;}}</style>
		<?php
		// Config-flag driven — set 'active' => false to pause an appeal without
		// deleting its data (title/image/raised/target all stay right here,
		// ready to re-enable by flipping the flag back to true). Nothing here
		// reads from a CMS/status field; this array *is* the source of truth.
		$daan_rk = function_exists( 'daan_ration_appeal' ) ? daan_ration_appeal() : null;
		// D-059 (owner, 2026-12-14): Emergency = Winter Relief (in season only) + Ration Kit; then Community Kitchen; Iftar last.
		$daan_winter_on = function_exists( 'daan_winter_now' ) && daan_winter_now() && function_exists( 'daan_blanket_price' );
		$emergency_appeals = array(
			array(
				'active' => $daan_winter_on,
				'title'  => 'Winter Relief',
				'image'  => '/images/hero-p-lihaf-standee-640.webp', // D-066: lihaf distribution photo, no faces
				'srcset' => daan_hero_srcset( '/images/hero-p-lihaf-standee.webp' ),
				'alt'    => 'Lihaf distribution by Daan Foundation, December 2026 — Winter Relief standee',
				'urgent' => true,
				'desc'   => 'For someone who feels the cold most after dark: a warm blanket, or a thick cotton lihaf.',
				'price'  => $daan_winter_on ? 'Blanket ' . daan_menu_price( 'daan_blanket_price', 450 ) . ' · Lihaf ' . daan_menu_price( 'daan_lihaf_price', 1000 ) : '',
				'href'   => '/winter-appeal/',
				'button' => 'Donate a Blanket or Lihaf',
			),
			array(
				'active' => (bool) $daan_rk,
				'title'  => $daan_rk ? $daan_rk['title'] : '',
				'image'  => '/images/hero-p-ration-warehouse-crop-640.webp',
				'srcset' => daan_hero_srcset( '/images/hero-p-ration-warehouse-crop.webp' ),
				'alt'    => daan_ration_photo()['alt'],
				'urgent' => true,
				'desc'   => 'Aata, chawal, five dals, oil, spices and more: ' . ( function_exists( 'daan_kit_groups' ) ? (int) daan_kit_groups()['count'] : 18 ) . ' essentials for one family to cook at home. About 20 kg; weight may be up to 2% more or less (±2%).',
				'price'  => $daan_rk ? $daan_rk['price'] : '',
				'href'   => '/product/ration-kit-donation/',
				'button' => 'Donate Ration Kit',
				'family' => function_exists( 'daan_fam_id' ) && daan_fam_id(), // D-109
			),
		);
		$more_appeals = array(
			array(
				'active' => true,
				'title'  => 'Community Kitchen Daily Meals',
				'desc'   => daan_menu_price( 'daan_meal_price', 60 ) . ' gives someone a hot dinner. We serve 100–120 people every day.',
				'price'  => daan_menu_price( 'daan_meal_price', 60 ) . ' per meal',
				'href'   => '/product/community-kitchen/',
				'button' => 'Give Hot Meals',
				'image'  => '/images/hero-p-ck-serving-640.webp', // owner, 2026-12-18
				'srcset' => function_exists( 'daan_hero_srcset' ) ? daan_hero_srcset( '/images/hero-p-ck-serving.webp' ) : '',
				'alt'    => 'Hot rice being served from the pot at Daan Foundation\'s Community Kitchen, December 2026',
				'urgent' => false,
			),
			array(
				'active' => true,
				'title'  => 'Ramadan Iftar',
				'desc'   => 'Around 300 people a day in Ramadan, after Asr.',
				'price'  => daan_menu_price( 'daan_iftar_kit_price', 91 ) . ' per kit',
				'href'   => '/ramadan/',
				'image'  => '/images/iftaar-distribution.jpg',
				'alt'    => 'Iftar being served at Daan Foundation in Ramadan',
				'urgent' => false,
				'button' => 'Donate Iftar',
			),
		);
		?>
		<?php $daan_appeal_card = function ( $appeal ) { ?>
				<div style="background:#fff;border-radius:16px;box-shadow:0 10px 15px -3px rgba(0,0,0,0.1);overflow:hidden;">
					<div style="position:relative;height:200px;overflow:hidden;">
						<?php if ( ! empty( $appeal['panel'] ) ) : ?><div aria-hidden="true" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#1E40AF,#4F46E5);color:#fff;font-size:2rem;font-weight:800;"><?php echo esc_html( $appeal['panel'] ); ?></div><?php else : ?>
						<img src="<?php echo esc_url( $appeal['image'] ); ?>"<?php if ( ! empty( $appeal['srcset'] ) ) : ?> srcset="<?php echo esc_attr( $appeal['srcset'] ); ?>" sizes="(min-width: 768px) 50vw, calc(100vw - 32px)"<?php endif; ?> alt="<?php echo esc_attr( $appeal['alt'] ); ?>" width="800" height="600" loading="lazy" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'"><?php endif; ?>
						<?php if ( ! empty( $appeal['urgent'] ) ) : ?>
							
						<?php endif; ?>
					</div>
					<div style="padding:20px;">
						<h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 12px;"><?php echo esc_html( $appeal['title'] ); ?></h3>
						<?php // No raised/target amounts or progress bars (owner, 2026-11-23, D-037). ?>
						<?php if ( ! empty( $appeal['desc'] ) ) : ?><p style="font-size:0.9375rem;color:#475569;line-height:1.6;margin:0 0 10px;"><?php echo esc_html( $appeal['desc'] ); ?></p><?php endif; ?>
						<?php if ( ! empty( $appeal['price'] ) ) : ?><p style="font-size:1.0625rem;font-weight:800;color:#C2410C;margin:0 0 14px;"><?php echo esc_html( $appeal['price'] ); ?></p><?php endif; ?>
						<a href="<?php echo esc_url( $appeal['href'] ?? '/donate/' ); ?>" style="display:inline-flex;align-items:center;gap:6px;border-radius:9999px;background:#C2410C;padding:10px 24px;font-weight:700;color:#fff;text-decoration:none;font-size:0.875rem;transition:background 0.2s;" onmouseover="this.style.background='#9A3412'" onmouseout="this.style.background='#C2410C'"><?php echo esc_html( $appeal['button'] ?? 'Donate Now' ); ?></a>
						<?php if ( ! empty( $appeal['family'] ) ) : ?><a href="/product/sponsor-a-family/" style="display:inline-flex;align-items:center;min-height:44px;margin-left:4px;padding:0 12px;font-weight:600;color:#C2410C;text-decoration:underline;font-size:0.9375rem;">Sponsor a Family</a><?php endif; ?>
					</div>
				</div>
		<?php }; ?>
		<div class="appeals-grid" style="display:grid;grid-template-columns:1fr;gap:24px;">
			<?php foreach ( $emergency_appeals as $appeal ) {
				if ( ! empty( $appeal['active'] ) ) {
					$daan_appeal_card( $appeal );
				}
			} ?>
		</div>
		<h2 style="font-size:1.875rem;font-weight:700;color:#111827;margin:24px 0 8px;text-align:center;">More Appeals</h2>
		<div class="appeals-grid" style="display:grid;grid-template-columns:1fr;gap:24px;">
			<?php foreach ( $more_appeals as $appeal ) {
				if ( ! empty( $appeal['active'] ) ) {
					$daan_appeal_card( $appeal );
				}
			} ?>
		</div>
	</div>
</div>

<!-- Seasonal Campaigns -->
<section style="background:#F3F4F6;padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<h2 style="font-size:1.875rem;font-weight:700;color:#111827;margin:0 0 32px;text-align:center;">Seasonal Campaigns</h2>
		<div style="display:grid;grid-template-columns:1fr;gap:24px;">
			<style>@media (min-width:640px){.seasonal-grid{grid-template-columns:repeat(3,1fr)!important;}}</style>
			<div class="seasonal-grid" style="display:grid;grid-template-columns:1fr;gap:24px;">
				<div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 1px 2px 0 rgba(0,0,0,0.05);">
					<div style="width:56px;height:56px;border-radius:9999px;background:linear-gradient(135deg,#F97316,#EA580C);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
						<svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
							<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
						</svg>
					</div>
					<h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 8px;">Winter Relief</h3>
					<p style="font-size:0.9375rem;color:#475569;margin:0 0 16px;">A warm blanket for a person in need, or a cotton lihaf for harsh cold.</p>
					<a href="/product/blanket-daan/" style="display:inline-flex;align-items:center;gap:6px;font-weight:600;color:#C2410C;text-decoration:none;font-size:0.875rem;">Donate a Blanket →</a>
					<a href="/product/lihaf-daan/" style="display:inline-flex;align-items:center;gap:6px;font-weight:600;color:#C2410C;text-decoration:none;font-size:0.875rem;margin-left:12px;">Donate a Lihaf →</a>
				</div>
<?php if ( ! ( function_exists( 'daan_dt_on' ) && daan_dt_on() ) ) : // E-1226-T: owner removed Health ?>
				<div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 1px 2px 0 rgba(0,0,0,0.05);">
					<div style="width:56px;height:56px;border-radius:9999px;background:linear-gradient(135deg,#F97316,#EA580C);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
						<svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
							<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zM12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
						</svg>
					</div>
					<h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 8px;">Health (Starting soon)</h3>
					<p style="font-size:0.9375rem;color:#475569;margin:0 0 16px;">Health camps, eye check-ups and glasses, help with treatment, and hygiene kits for women. Not active yet; no donations are taken for it.</p>
				</div>
<?php endif; ?>
				<div style="background:#fff;border-radius:16px;padding:24px;text-align:center;box-shadow:0 1px 2px 0 rgba(0,0,0,0.05);">
					<div style="width:56px;height:56px;border-radius:9999px;background:linear-gradient(135deg,#F97316,#EA580C);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
						<svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2">
							<path stroke-linecap="round" stroke-linejoin="round" d="M12 2v4M6 6h12M8 10h8M7 18l1 4h8l1-4M5 10v8a2 2 0 002 2h10a2 2 0 002-2v-8M12 14v2"/>
						</svg>
					</div>
					<h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:0 0 8px;">Community Kitchen</h3>
					<p style="font-size:0.9375rem;color:#475569;margin:0 0 16px;">Free hot meals for 100–120 people in need every day.</p>
					<a href="/community-kitchen/" style="display:inline-flex;align-items:center;gap:6px;font-weight:600;color:#C2410C;text-decoration:none;font-size:0.875rem;">Learn More →</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- E-1226-K: what the donor gets back -->
<p style="max-width:768px;margin:0 auto;padding:40px 16px 0;text-align:center;color:#334155;line-height:1.7;"><strong>What you get back:</strong> a receipt by email with our PAN and, for most donations, a short mail when your gift is put to use. <?php echo esc_html( DAAN_EP_MONEY_SHORT ); ?></p>

<!-- CTA -->
<section style="padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<div style="background:linear-gradient(135deg,#F59E0B,#F97316);border-radius:16px;padding:48px 32px;text-align:center;">
			<h2 style="font-size:1.875rem;font-weight:700;color:#fff;margin:0 0 16px;">Not Sure Where to Give?</h2>
			<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);margin:0 0 32px;">Let us direct your donation where it's needed most.</p>
			<a href="/where-most-needed/" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#fff;padding:16px 32px;font-weight:700;color:#C2410C;text-decoration:none;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transition:transform 0.2s,box-shadow 0.2s;">Let us decide →</a>
		</div>
	</div>
</section>

<?php
get_footer();
