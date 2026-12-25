<?php
/**
 * Template Name: FAQ
 *
 * Frequently Asked Questions.
 */
get_header();
?>

<!-- Breadcrumbs -->
<div style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;">
	<div style="max-width:1280px;margin:0 auto;padding:12px 16px;">
		<nav style="display:flex;align-items:center;gap:8px;font-size:0.875rem;color:#64748B;">
			<a href="/" style="color:#64748B;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='#C2410C'" onmouseout="this.style.color='#64748B'">Home</a>
			<span>/</span>
			<span style="color:#111827;font-weight:600;">FAQ</span>
		</nav>
	</div>
</div>

<!-- Hero Banner -->
<section style="background:linear-gradient(135deg, #EA580C, #F97316);position:relative;overflow:hidden;">
	<div style="position:relative;max-width:1280px;margin:0 auto;padding:48px 16px;">
		<div style="max-width:768px;">
			<h1 style="font-size:2.25rem;font-weight:800;color:#fff;line-height:1.1;margin:0 0 16px;">Frequently Asked Questions</h1>
			<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);line-height:1.625;max-width:576px;margin:0;">Straight answers, before you give. If yours is not here, ask us on WhatsApp.</p>
		</div>
	</div>
</section>

<!-- FAQ Categories -->
<div style="max-width:896px;margin:0 auto;padding:48px 16px;">
	<style>
		.faq-item { background:#fff;border-radius:16px;box-shadow:0 1px 2px 0 rgba(0,0,0,0.05);border:1px solid #E2E8F0;margin-bottom:12px;overflow:hidden; }
		.faq-item summary { list-style:none;cursor:pointer;padding:20px 24px;font-size:1.0625rem;font-weight:700;color:#111827;display:flex;align-items:center;justify-content:space-between;gap:16px; }
		.faq-item summary::-webkit-details-marker { display:none; }
		.faq-item summary .faq-chevron { flex-shrink:0;width:20px;height:20px;color:#C2410C;transition:transform 0.2s; }
		.faq-item[open] summary .faq-chevron { transform:rotate(180deg); }
		.faq-item summary:hover { color:#C2410C; }
		.faq-answer { padding:0 24px 20px;font-size:0.9375rem;color:#475569;line-height:1.625; }
		.faq-category-title { font-size:1.5rem;font-weight:800;color:#111827;margin:40px 0 20px; }
		.faq-category-title:first-child { margin-top:0; }
	</style>

	<?php foreach ( daan_get_faq_data() as $category ) : ?>
		<h2 class="faq-category-title"><?php echo esc_html( $category['topic'] ); ?></h2>
		<?php foreach ( $category['faqs'] as $i => $faq ) : ?>
			<details class="faq-item"<?php echo ( 0 === $i ) ? ' open' : ''; ?>>
				<summary>
					<span><?php echo esc_html( $faq[0] ); ?></span>
					<svg class="faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
					</svg>
				</summary>
				<div class="faq-answer"><?php
					// D-054: an optional link on the words "Terms & Conditions" (the schema keeps the same plain text).
					$daan_a = esc_html( $faq[1] );
					if ( ! empty( $faq[2] ) ) {
						$daan_a = str_replace( esc_html( 'Terms & Conditions' ), '<a href="' . esc_url( home_url( $faq[2] ) ) . '" style="color:#C2410C;text-decoration:underline;">' . esc_html( 'Terms & Conditions' ) . '</a>', $daan_a );
					}
					echo $daan_a; // phpcs:ignore WordPress.Security.EscapeOutput
				?></div>
			</details>
		<?php endforeach; ?>
	<?php endforeach; ?>
</div>

<!-- CTA Section -->
<div style="max-width:1280px;margin:0 auto;padding:0 16px 48px;">
	<div style="background:linear-gradient(135deg,#EA580C,#F97316);border-radius:16px;padding:48px 32px;text-align:center;">
		<h2 style="font-size:1.875rem;font-weight:700;color:#fff;margin:0 0 16px;">Still Have Questions?</h2>
		<p style="font-size:1.125rem;color:rgba(255,255,255,0.9);margin:0 0 32px;max-width:576px;margin-left:auto;margin-right:auto;">A clear answer matters more to us than a quick donation.</p>
		<span style="display:inline-flex;flex-wrap:wrap;gap:12px;justify-content:center;"><a href="<?php echo esc_url( daan_whatsapp_url() ); ?>" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#fff;padding:16px 32px;font-weight:700;color:#C2410C;text-decoration:none;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transition:transform 0.2s,box-shadow 0.2s;">Ask Us on WhatsApp →</a><a href="/donate/" style="display:inline-flex;align-items:center;gap:8px;border-radius:9999px;background:#fff;padding:16px 32px;font-weight:700;color:#C2410C;text-decoration:none;box-shadow:0 20px 25px -5px rgba(0,0,0,0.1);transition:transform 0.2s,box-shadow 0.2s;">Choose What to Give →</a></span>
	</div>
</div>

<?php
get_footer();
