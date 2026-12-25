<?php
/**
 * Template Name: Where We Work
 *
 * Where We Work page — hero, global stats, regions grid, featured project, CTA.
 */
get_header();
?>

<!-- Breadcrumbs -->
<div style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
	<div style="max-width:1280px;margin:0 auto;padding:12px 16px;">
		<nav style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#64748B;">
			<a href="/" style="color:#64748B;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#64748B'">Home</a>
			<span>/</span>
			<span style="color:#111827;font-weight:600;">Where We Work</span>
		</nav>
	</div>
</div>

<!-- Hero -->
<section style="background:linear-gradient(135deg,#1E293B,#334155);padding:64px 16px;text-align:center;">
	<div style="max-width:768px;margin:0 auto;">
		<div style="width:64px;height:64px;border-radius:16px;background:rgba(249,115,22,0.2);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
			<svg width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="#FB923C" stroke-width="2">
				<circle cx="12" cy="12" r="10"/>
				<ellipse cx="12" cy="12" rx="4" ry="10"/>
				<path stroke-linecap="round" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
			</svg>
		</div>
		<h1 style="font-size:2.25rem;font-weight:800;color:#fff;line-height:1.1;margin:0 0 16px;">Where We Work</h1>
		<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);margin:0;">Our base, our daily work and our aim</p>
	</div>
</section>

<!-- Global Stats -->
<section style="background:#C2410C;padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;text-align:center;">
			<style>@media (min-width:640px){.ww-stats-grid{grid-template-columns:repeat(4,1fr)!important;}}</style>
			<div class="ww-stats-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
				<div>
					<div style="font-size:2.5rem;font-weight:800;color:#fff;margin:0 0 4px;">India</div>
					<div style="font-size:0.9375rem;color:#fff;">We Work Only in India</div>
				</div>
				<div>
					<div style="font-size:2.5rem;font-weight:800;color:#fff;margin:0 0 4px;">~300</div>
					<div style="font-size:0.9375rem;color:#fff;">Around 300 People Served Iftar a Day in Ramadan</div>
				</div>
				<div>
					<div style="font-size:2.5rem;font-weight:800;color:#fff;margin:0 0 4px;">6+</div>
					<div style="font-size:0.9375rem;color:#fff;">Years of Service</div>
				</div>
				<div>
					<div style="font-size:2.5rem;font-weight:800;color:#fff;margin:0 0 4px;">100–120</div>
					<div style="font-size:0.9375rem;color:#fff;">People Fed Every Day · Since 2020</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Base and reach (owner's text, 2026-12-25, E-1226-P) -->
<section style="padding:48px 16px;">
	<div style="max-width:768px;margin:0 auto;">
		<h2 style="font-size:1.875rem;font-weight:700;color:#111827;margin:0 0 20px;text-align:center;">Our Base and Our Reach</h2>
		<p style="font-size:1.125rem;color:#334155;line-height:1.7;margin:0 0 16px;">Our base and daily work: Amroha, Uttar Pradesh. We work across North India, and have run iftar pilot projects in other states, including Odisha and Bihar. Our aim is to serve across India.</p>
		<p style="font-size:1rem;color:#475569;line-height:1.7;margin:0 0 16px;">Ration kits can go to other places when there is a need and we can arrange it.</p>
		<p style="font-size:1rem;color:#475569;line-height:1.7;margin:0;">Our address is Katkoi Plot No. 145, Amroha District, Uttar Pradesh, India 244221. Phone and WhatsApp: +91 95282 06525.</p>
	</div>
</section>

<!-- Featured Project -->
<section style="background:#F3F4F6;padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<h2 style="font-size:1.875rem;font-weight:700;color:#111827;margin:0 0 32px;text-align:center;">Featured Project</h2>
		<div style="display:grid;grid-template-columns:1fr;gap:32px;align-items:center;">
			<style>@media (min-width:1024px){.featured-grid{grid-template-columns:1fr 1fr!important;}}</style>
			<div class="featured-grid" style="display:grid;grid-template-columns:1fr;gap:32px;align-items:center;">
				<div>
					<img src="<?php echo esc_url( home_url( '/images/iftaar-distribution.jpg' ) ); ?>" alt="Ramadan Iftar Distribution" width="800" height="600" loading="lazy" style="width:100%;border-radius:16px;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);" onerror="this.style.display='none'">
				</div>
				<div>
					<span style="display:inline-block;background:#FFF7ED;color:#9A3412;border-radius:9999px;padding:4px 12px;font-size:0.8125rem;font-weight:600;margin-bottom:12px;">Uttar Pradesh</span>
					<h3 style="font-size:1.5rem;font-weight:700;color:#111827;margin:0 0 12px;">Ramadan Iftar Distribution</h3>
					<p style="font-size:1rem;color:#475569;line-height:1.625;margin:0 0 24px;">What began as a 15-day iftar effort in 2020 now serves iftar to around 300 people a day in Ramadan, powered by generous donors.</p>
					<a href="/ramadan/" style="display:inline-flex;align-items:center;gap:8px;font-weight:600;color:#C2410C;text-decoration:none;transition:gap 0.2s;" onmouseover="this.style.gap='12px'" onmouseout="this.style.gap='8px'">Learn More →</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- CTA -->
<section style="padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;text-align:center;">
		<p style="font-size:1.125rem;color:#334155;margin:0 0 20px;"><?php echo esc_html( daan_k_price( 'daan_meal_price', 60 ) ); ?> gives one person a hot meal.</p>
		<?php $daan_ep = daan_ep_btn( 'meal' ); ?><a href="<?php echo esc_url( home_url( $daan_ep[1] ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#C2410C;padding:16px 32px;font-weight:700;color:#fff;text-decoration:none;box-shadow:0 20px 25px -5px rgba(249,115,22,0.3);transition:background 0.2s;"><?php echo esc_html( $daan_ep[0] ); ?> →</a>
		<?php echo daan_k_trust_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>

<?php
get_footer();
