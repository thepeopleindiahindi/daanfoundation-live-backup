<?php
/**
 * D-093 Kaffarah (Qasam) section footer: registration line + one small link home.
 *
 * @package daan-custom
 */
?>
<footer class="kf-foot">
	<p style="margin:0 0 8px;"><?php echo esc_html( function_exists( 'daan_org_line' ) ? daan_org_line() : 'Daan Foundation (Registered Trust) | Reg. No. 149/11-20/302 (Tehsil Amroha) | NGO Darpan ID: UP/2024/0462835 | PAN: AAETD5465E' ); ?></p>
	<p style="margin:0;"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Daan Foundation home</a> · <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy</a></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
