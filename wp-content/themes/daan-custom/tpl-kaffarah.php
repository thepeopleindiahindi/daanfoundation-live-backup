<?php
/**
 * D-093 Kaffarah (Qasam) section: one wrapper for /kaffarah/, product 6812, /kaffarah-terms/, kaffarah articles,
 * and the kaffarah cart/checkout/thank-you. Chosen by inc/d093.php (template_include); not a page template.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

get_header( 'kaffarah' );
$daan_kf_view = daan_kf_view();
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
