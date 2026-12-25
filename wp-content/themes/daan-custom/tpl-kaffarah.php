<?php
/**
 * D-093 Kaffarah (Qasam) section: /kaffarah/, product 6812, kaffarah articles (and, in the old look, /kaffarah-terms/
 * and the kaffarah cart/checkout/thank-you). Chosen by inc/d093.php (template_include); not a page template.
 * D-093f: daan_kf_look_v2() = the site's normal header/footer, hero banner and sidebar layout (as /community-kitchen/),
 * with the ₹2,400 box in the sidebar instead of the general donation form. Text unchanged.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

$daan_kf_view = daan_kf_view();

if ( daan_kf_look_v2() ) :
	get_header();
	?>
	<style>
	.kf2 h2{font-size:1.5rem;line-height:1.25;font-weight:700;color:#111827;margin:0 0 1rem}
	@media(min-width:768px){.kf2 h2{font-size:1.875rem}}
	.kf2 p{color:#374151;line-height:1.7;margin:0 0 .75rem}
	.kf2 ul{margin:0 0 1rem 1.25rem;list-style:disc;color:#374151;line-height:1.7}.kf2 li{margin:0 0 .4rem}
	.kf2 .kf-lead{font-size:1.125rem;color:#1F2937}
	.kf2 .kf-facts{background:#FFF7ED;border:1px solid #FED7AA;border-radius:.75rem;padding:1rem 1.25rem;margin:1rem 0 0}
	.kf2 .kf-facts p:last-child{margin:0}
	.kf2 ol{margin:0 0 1rem 1.25rem;list-style:decimal;color:#374151;line-height:1.7}
	.kf2 details{border:1px solid #FED7AA;border-radius:.75rem;padding:.75rem 1rem;background:#fff}
	.kf2 summary{cursor:pointer;color:#C2410C;padding:.25rem 0}
	.kf2 details[open] summary{margin-bottom:.75rem}
	.kf2 details h2{font-size:1.25rem}
	.kf2 a{color:#047857;text-decoration:underline;text-underline-offset:2px}
	.kf2 .kf-sec{background:#fff;border:1px solid #F1F5F9;border-radius:.75rem;padding:1.5rem;box-shadow:0 1px 2px rgba(0,0,0,.04)}
	.kf2 .kf-sec:nth-child(even){background:#FFF7ED;border-color:#FED7AA}
	.kf2 .steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:8px 0 0}
	.kf2 .steps div{background:#fff;border:1px solid #E5E7EB;border-radius:.75rem;padding:14px;color:#374151;line-height:1.5}
	.kf2 .steps b{display:block;color:#EA580C;font-size:1.375rem;margin-bottom:4px}
	.kf2 .week{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px;margin:12px 0;font-size:13px;text-align:center}
	.kf2 .week div{padding:10px 2px;border-radius:8px;background:#F1F5F9;color:#1F2937}.kf2 .week .cut{background:#FDE68A}.kf2 .week .sun{background:#047857;color:#fff;font-weight:800}
	.kf-card{background:#fff;border:1px solid #E2E8F0;border-radius:1rem;box-shadow:0 10px 15px -3px rgba(0,0,0,.08);padding:1.5rem}
	.kf-card .small{font-size:.875rem;color:#475569;margin:0 0 .5rem}
	.kf-card .price{font-size:2.5rem;font-weight:800;color:#C2410C;line-height:1;margin:.25rem 0 1rem}
	.kf-calc{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-weight:600;margin:0 0 8px;color:#111827}
	.kf-calc input{width:90px;border:2px solid #CBD5E1;border-radius:.5rem;padding:8px 10px;font-size:18px}
	.kf-card .btn{display:block;width:100%;background:#C2410C;color:#fff;border:none;border-radius:12px;padding:16px 0;font-weight:700;font-size:1.125rem;cursor:pointer;text-align:center;text-decoration:none;box-shadow:0 4px 6px -1px rgba(249,115,22,0.3);transition:background 0.2s}
	.kf-card .btn:hover{background:#9A3412}
	#kf-donate,#donate{scroll-margin-top:96px}
	.kf2 .kf-hindi{font-family:'Open Sans','Noto Sans Devanagari','Nirmala UI','Mangal',sans-serif;line-height:1.8}
	.kf2 .kf-hindi-btn{display:inline-block;background:#C2410C;color:#fff;border-radius:12px;padding:14px 22px;font-weight:700;font-size:1.0625rem;text-decoration:none;box-shadow:0 4px 6px -1px rgba(249,115,22,0.3);transition:background 0.2s}
	.kf2 .kf-hindi-btn:hover{background:#9A3412;color:#fff}
	@media(max-width:700px){.kf2 .steps{grid-template-columns:1fr 1fr}}
	/* E-1226-F (D-093o): donate card first on mobile; no card inside a card on mobile. */
	@media(max-width:1023px){.kf2 .kf-top{display:flex;flex-direction:column}.kf2 .kf-top>aside{order:-1;margin-top:0;margin-bottom:2rem}}
	@media(max-width:767px){.kf2 .kf-sec,.kf2 .kf-sec:nth-child(even){background:none;border:0;box-shadow:none;padding:0;border-radius:0}}
	</style>
	<?php
	if ( 'page' === $daan_kf_view ) {
		$p = daan_kf_v2_parts();
		get_template_part( 'template-parts/hero-banner', null, array(
			'title'       => wp_strip_all_tags( $p['h1'] ),
			'subtitle'    => wp_strip_all_tags( $p['lead'] ),
			'gradient'    => 'from-orange-600 to-amber-600',
			'button_text' => 'Give Kaffarah',
			'button_url'  => function_exists( 'daan_kf_own_form_on' ) && daan_kf_own_form_on() ? daan_kf_donate_url( 1 ) : '#donate', // D-093t
		) );
		$main  = '<section class="kf-sec">' . $p['intro'] . '</section>';
		foreach ( $p['sections'] as $sec ) {
			$main .= '<section class="kf-sec">' . $sec . '</section>';
		}
		$aside = $p['box'];
	} elseif ( 'product' === $daan_kf_view ) {
		$p = daan_kf_product_parts();
		get_template_part( 'template-parts/hero-banner', null, array(
			'title'       => DAAN_KF_NAME,
			'subtitle'    => $p['lead'],
			'gradient'    => 'from-orange-600 to-amber-600',
			'button_text' => 'Give Kaffarah',
			'button_url'  => function_exists( 'daan_kf_own_form_on' ) && daan_kf_own_form_on() ? daan_kf_donate_url( 1 ) : '#donate', // D-093t
		) );
		$main  = '<section class="kf-sec">' . $p['list'] . $p['links'] . '</section>';
		$aside = $p['box'];
	} else { // kaffarah article
		the_post();
		$p     = daan_kf_product_parts();
		$main  = '<article><h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight mb-6">' . esc_html( get_the_title() ) . '</h1>' . apply_filters( 'the_content', get_the_content() ) // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			. '<div class="kf-sec" style="margin-top:28px;"><p style="margin:0 0 10px;"><b>Want to give your kaffarah?</b> Daan Foundation gives 2 full meals to each of 10 needy people.</p><a href="' . esc_url( home_url( '/kaffarah/' ) ) . '">Kaffarah: how it works</a></div></article>';
		$aside = $p['box'];
	}
	?>
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8 md:py-12 kf2">
		<?php if ( function_exists( 'wc_print_notices' ) ) { wc_print_notices(); } ?>
		<div class="lg:grid lg:grid-cols-3 lg:gap-10 kf-grid<?php echo in_array( $daan_kf_view, array( 'page', 'product' ), true ) ? ' kf-top' : ''; ?>">
			<div class="lg:col-span-2 space-y-10"><?php echo $main; // phpcs:ignore WordPress.Security.EscapeOutput -- theme file + shortcodes ?></div>
			<aside class="lg:col-span-1 mt-8 lg:mt-0" id="donate">
				<div class="lg:sticky lg:top-24"><div class="kf-card" id="kf-donate"><?php echo $aside; // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
			</aside>
		</div>
	</div>
	<?php
	get_footer();
	return;
endif;

get_header( 'kaffarah' );
?>
<main id="content" class="kf-main">
	<?php
	if ( function_exists( 'wc_print_notices' ) && in_array( $daan_kf_view, array( 'page', 'product' ), true ) ) {
		wc_print_notices();
	}
	if ( 'page' === $daan_kf_view ) {
		echo daan_kf_page_body(); // phpcs:ignore WordPress.Security.EscapeOutput -- theme file + shortcodes
	} elseif ( 'product' === $daan_kf_view ) {
		echo '<h1>' . esc_html( DAAN_KF_NAME ) . '</h1>' . daan_kf_product_body(); // phpcs:ignore WordPress.Security.EscapeOutput
	} else {
		while ( have_posts() ) {
			the_post();
			echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
			the_content();
			if ( 'post' === $daan_kf_view ) {
				echo '<div class="box" style="margin-top:28px;"><p style="margin:0 0 10px;"><b>Want to give your kaffarah?</b> Daan Foundation gives 2 full meals to each of 10 needy people.</p><a class="btn" href="' . esc_url( home_url( '/kaffarah/' ) ) . '">Kaffarah: how it works</a></div>';
			}
		}
	}
	?>
</main>
<?php
get_footer( 'kaffarah' );
