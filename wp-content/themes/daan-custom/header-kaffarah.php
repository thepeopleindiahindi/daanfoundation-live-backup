<?php
/**
 * D-093 Kaffarah (Qasam) section header: same logo and name, own small menu. wp_head as on every page (Rank Math unchanged).
 *
 * @package daan-custom
 */
$daan_kf_menu = array( 'How it works' => home_url( '/kaffarah/#how-it-works' ) );
if ( function_exists( 'daan_kf_articles' ) && daan_kf_articles( 1 ) ) {
	$daan_kf_menu['Articles'] = home_url( '/kaffarah/#articles' );
}
$daan_kf_menu += array(
	'About'   => home_url( '/about/' ),
	'Contact' => home_url( '/contact/' ),
	'Terms'   => home_url( '/kaffarah-terms/' ),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="icon" href="/favicon.ico?v=20261225g" sizes="48x48">
	<link rel="icon" type="image/png" sizes="48x48" href="/favicon-48.png?v=20261225g">
	<link rel="icon" type="image/png" sizes="96x96" href="/favicon-96.png?v=20261225g">
	<link rel="icon" type="image/png" sizes="144x144" href="/favicon-144.png?v=20261225g">
	<link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png?v=20261225g">
	<link rel="icon" type="image/png" sizes="512x512" href="/favicon-512.png?v=20261225g">
	<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=20261225g">
	<?php wp_head(); ?>
	<style>
	.kf-head{background:#fff;border-bottom:1px solid #E2E8F0}
	.kf-head-in{max-width:1000px;margin:0 auto;padding:10px 16px;display:flex;flex-wrap:wrap;align-items:center;gap:8px 20px}
	.kf-logo{display:flex;align-items:center;gap:10px;text-decoration:none;color:#1E293B}
	.kf-logo img{height:40px;width:auto}
	.kf-logo b{display:block;font-size:18px;line-height:1.2}.kf-logo small{display:block;font-size:13px;color:#475569}
	.kf-nav{display:flex;flex-wrap:wrap;gap:4px 16px;margin-left:auto;font-size:15px}
	.kf-nav a{color:#1E293B;text-decoration:none;font-weight:600;padding:6px 0}.kf-nav a:hover{color:#C2410C}
	.kf-main{max-width:1000px;margin:0 auto;padding:0 16px 40px;color:#1E293B;font-size:16px;line-height:1.65}
	.kf-main h1{font-size:clamp(28px,5vw,42px);line-height:1.12;margin:24px 0 12px}
	.kf-main h2{font-size:24px;line-height:1.25;margin:32px 0 10px}
	.kf-main ul,.kf-main ol{margin:0 0 14px 1.3em}.kf-main li{margin:0 0 6px}
	.kf-main a{color:#047857;text-decoration:underline}
	.kf-main .hero{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,1fr);gap:28px;padding:8px 0}
	.kf-main .lead{font-size:18px;color:#475569}
	.kf-main .box{background:#FFF7ED;border:1px solid #FED7AA;border-radius:14px;padding:22px;align-self:start}
	.kf-main .price{font-size:44px;font-weight:800;color:#C2410C;line-height:1;margin:4px 0 12px}
	.kf-main .small{font-size:14px;color:#475569}
	.kf-calc{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-weight:600;margin:0 0 8px}
	.kf-calc input{width:90px;border:2px solid #CBD5E1;border-radius:8px;padding:8px 10px;font-size:18px}
	.kf-main .btn{display:block;width:100%;background:#047857;color:#fff;border:0;border-radius:10px;padding:14px;font-weight:800;font-size:17px;cursor:pointer;text-align:center;text-decoration:none}
	.kf-main .steps{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:14px 0}
	.kf-main .steps div{border:1px solid #E2E8F0;border-radius:12px;padding:14px}.kf-main .steps b{display:block;color:#C2410C;font-size:22px}
	.kf-main .week{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px;margin:12px 0;font-size:13px;text-align:center}
	.kf-main .week div{padding:10px 2px;border-radius:8px;background:#F1F5F9}.kf-main .week .cut{background:#FDE68A}.kf-main .week .sun{background:#047857;color:#fff;font-weight:800}
	.kf-main ol.t{list-style:none;margin:0;padding:0;counter-reset:c}.kf-main ol.t li{counter-increment:c;padding:10px 0 10px 2.4em;position:relative;border-top:1px solid #E2E8F0}
	.kf-main ol.t li::before{content:counter(c) ".";position:absolute;left:0;top:10px;font-weight:800;color:#C2410C}
	.kf-main .woocommerce{margin-top:16px}
	.kf-foot{background:#1E293B;color:#CBD5E1;padding:20px 16px;font-size:14px;text-align:center}.kf-foot a{color:#fff}
	@media(max-width:760px){.kf-main .hero{grid-template-columns:1fr}.kf-nav{margin-left:0;width:100%}}
	@media(max-width:700px){.kf-main .steps{grid-template-columns:1fr 1fr}}
	</style>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to content</a>
<header class="kf-head">
	<div class="kf-head-in">
		<a class="kf-logo" href="<?php echo esc_url( home_url( '/kaffarah/' ) ); ?>">
			<img src="<?php echo esc_url( home_url( '/images/logo-header.png' ) ); ?>" alt="" width="117" height="40">
			<span><b>Daan Foundation</b><small>Kaffarah (Qasam)</small></span>
		</a>
		<nav class="kf-nav" aria-label="Kaffarah">
			<?php foreach ( $daan_kf_menu as $daan_kf_label => $daan_kf_url ) : ?>
				<a href="<?php echo esc_url( $daan_kf_url ); ?>"><?php echo esc_html( $daan_kf_label ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</header>
