<?php
/**
 * 404 template. Phase 8 step 9 (D-063): search box + main ways to give + home link. Status stays 404.
 */
get_header();
$daan_404_links = array( array( '/product/ration-kit-donation/', 'Ration Kit' ), array( '/community-kitchen/', 'Community Kitchen' ) );
if ( ! function_exists( 'daan_winter_now' ) || daan_winter_now() ) {
	$daan_404_links[] = array( '/winter-appeal/', 'Winter Relief' );
}
?>
<section class="error-404" style="max-width:640px;margin:0 auto;padding:48px 16px;text-align:center;">
    <h1 style="font-size:3rem;font-weight:800;color:#111827;margin:0 0 8px;text-align:center;">404</h1>
    <p style="font-size:1.125rem;color:#475569;margin:0 0 8px;text-align:center;"><?php esc_html_e( 'Page not found.', 'daan-custom' ); ?></p>
    <?php echo function_exists( 'daan_tagline_line_html' ) ? daan_tagline_line_html( 'font-size:0.875rem;font-weight:600;color:#9A3412;margin:0 0 8px;text-align:center;' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput -- D-087 ?>
    <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display:flex;gap:8px;max-width:420px;margin:16px auto;">
        <label for="daan-404-s" class="screen-reader-text" style="position:absolute;left:-9999px;">Search</label>
        <input type="search" id="daan-404-s" name="s" placeholder="Search this site" style="flex:1;min-width:0;border-radius:12px;border:2px solid #E2E8F0;padding:10px 14px;font-size:1rem;color:#111;">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
    <div style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:16px 0;">
        <?php foreach ( $daan_404_links as $daan_l ) : ?>
            <a href="<?php echo esc_url( home_url( $daan_l[0] ) ); ?>" class="btn btn-primary"><?php echo esc_html( $daan_l[1] ); ?></a>
        <?php endforeach; ?>
    </div>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#C2410C;font-weight:600;text-decoration:underline;">
        <?php esc_html_e( 'Back to Home', 'daan-custom' ); ?>
    </a>
</section>
<?php
get_footer();
