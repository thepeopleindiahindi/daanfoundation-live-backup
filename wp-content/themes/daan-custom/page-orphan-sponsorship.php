<?php
/**
 * Template Name: Sponsor an Orphan
 *
 * Sponsor an Orphan page — full-bleed hero, sponsorship cards, impact stats, CTA.
 */
get_header();
?>

<!-- Breadcrumbs -->
<div style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
	<div style="max-width:1280px;margin:0 auto;padding:12px 16px;">
		<nav style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#64748B;">
			<a href="/" style="color:#64748B;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#64748B'">Home</a>
			<span>/</span>
			<span style="color:#111827;font-weight:600;">Orphan Sponsorship (Planned)</span>
		</nav>
	</div>
</div>

<!-- Full-bleed Hero -->
<section style="position:relative;overflow:hidden;min-height:500px;background:url('<?php echo esc_url( home_url( '/images/hero-p-ration-warehouse-crop.webp' ) ); ?>') center/cover no-repeat;">
	<div style="position:absolute;inset:0;background:linear-gradient(to right,rgba(15,23,42,0.8),rgba(15,23,42,0.6),rgba(15,23,42,0.4));"></div>
	<div style="position:relative;z-index:10;max-width:1280px;margin:0 auto;padding:80px 16px;">
		<div style="max-width:640px;">
			<h1 style="font-size:2.25rem;font-weight:800;color:#fff;line-height:1.1;margin:0 0 16px;">Orphan Sponsorship (Planned)</h1>
			<p style="font-size:1.25rem;color:#fff !important;margin:0 0 16px;">This has not started yet. We take no money for it.</p>
			<a href="/ramadan/" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#fff;padding:16px 32px;font-weight:700;color:#C2410C;text-decoration:none;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transition:transform 0.2s,box-shadow 0.2s;">See Our Current Work →</a>
		</div>
	</div>
</section>

<!-- Planned: what a donor can do today (E-1226-P) -->
<section style="padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<div style="max-width:768px;margin:0 auto;">
			<p style="font-size:1.125rem;color:#334155;line-height:1.7;margin:0 0 16px;">We hope to sponsor children one day, and we will start only when we can do it properly. Until then, a child whose father has died can still eat at our kitchen, and the family can receive a ration kit. You can help with that today.</p>
			<p style="font-size:1rem;color:#475569;line-height:1.7;margin:0;"><?php echo esc_html( daan_k_price( 'daan_meal_price', 60 ) ); ?> gives one person a hot meal. <?php echo esc_html( daan_k_price( 'daan_kit_price', 1586 ) ); ?> gives one family a full ration kit. Our kitchen serves 100–120 people every day. <?php echo esc_html( DAAN_EP_MAIL ); ?></p>
		</div>
	</div>
</section>

<!-- Impact Stats -->
<section style="background:#C2410C;padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<div style="display:grid;grid-template-columns:1fr;gap:24px;text-align:center;">
			<style>@media (min-width:640px){.orphan-stats-grid{grid-template-columns:repeat(3,1fr)!important;}}</style>
			<p style="margin:0;color:#fff;font-size:1.125rem;font-weight:600;">Orphan sponsorship has not started yet. Today, orphaned children and their families can receive meals and ration kits through our current work.</p>
			</div>
		</div>
</section>

<!-- CTA Section -->
<section style="padding:48px 16px;">
	<div style="max-width:1280px;margin:0 auto;">
		<div style="background:linear-gradient(135deg,#F59E0B,#F97316);border-radius:16px;padding:48px 32px;text-align:center;">
			<p style="font-size:1.25rem;font-weight:600;color:#fff;margin:0 0 24px;">A child remembers who fed the family in a hard year.</p>
			<?php $daan_ep = daan_ep_btn( 'ration' ); ?><a href="<?php echo esc_url( home_url( $daan_ep[1] ) ); ?>" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#fff;padding:16px 32px;font-weight:700;color:#C2410C;text-decoration:none;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transition:transform 0.2s,box-shadow 0.2s;"><?php echo esc_html( $daan_ep[0] ); ?> →</a>
<?php echo daan_k_trust_html( DAAN_K_TRUST, 'color:#fff;margin-top:16px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>

<?php
get_footer();
