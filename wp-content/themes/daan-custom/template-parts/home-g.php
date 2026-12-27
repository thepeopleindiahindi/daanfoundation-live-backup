<?php
/**
 * E-1227-G: the new home. Loaded by front-page.php only when daan_hg_on(); the wrapper .g-hero is opened there, before the hero.
 * Every section that stays the same comes from home-t.php (one source); here only the order, the donate box, Why Trust Us and the four tiles.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

ob_start();
get_template_part( 'template-parts/home-t' );
$g_old = ob_get_clean();

/** The part of the old home from one mark up to the next one. */
$g_cut = function ( $from, $to ) use ( $g_old ) {
	$a = strpos( $g_old, $from );
	$b = false === $a ? false : ( '' === $to ? strlen( $g_old ) : strpos( $g_old, $to, $a ) );
	return false === $b ? '' : substr( $g_old, $a, $b - $a );
};
$g_box     = $g_cut( '<div class="donation-widget"', "\t</div>\n</section>" );
$g_causes  = $g_cut( '<section class="section quick-actions-section"', "</div>\n\n<!-- 3." );
$g_impact  = $g_cut( '<!-- 3.', '<!-- 4.' );
$g_stories = $g_cut( '<!-- 5.', '<!-- 6.' );
$g_blog    = $g_cut( '<!-- 6.', '<!-- 7.' );
$g_work    = $g_cut( '<!-- 7.', '<!-- Last call' );
$g_last    = $g_cut( '<!-- Last call', '' );

if ( '' === $g_box || '' === $g_causes || '' === $g_impact || '' === $g_blog || '' === $g_work || '' === $g_last ) { // home-t.php was changed: show it whole
	echo '</div>' . $g_old; // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}
$g_box = str_replace( '<h2>Or Give Any Amount</h2>', '<h2 id="g-h-donate">Make a Donation</h2>', $g_box );
?>
<!-- Donate box: on the hero from 1024px, under it below -->
<section class="hero-donate-section g-donate" aria-labelledby="g-h-donate">
	<div class="container">
		<?php echo $g_box; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
</div><!-- /.g-hero -->
<script>(function(){var h=document.querySelector('.g-hero .daan-hs'),b=document.querySelector('.g-donate');if(!h||!b){return;}
/* the slides wait while the donor uses the box */
[['mouseenter','mouseenter'],['focusin','mouseenter'],['mouseleave','mouseleave'],['focusout','mouseleave']].forEach(function(e){b.addEventListener(e[0],function(){if(e[1]==='mouseleave'&&(e[0]==='mouseleave'?b.contains(document.activeElement):b.matches(':hover'))){return;}h.dispatchEvent(new Event(e[1]));});});})();</script>

<!-- 2. Choose a cause -->
<?php echo $g_causes; // phpcs:ignore WordPress.Security.EscapeOutput ?>

<?php echo function_exists( 'daan_fam_home_html' ) ? daan_fam_home_html() : ''; // D-109, E-1227-M: Sponsor a Family. phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- 3. Why trust us -->
<section class="section section-alt" aria-labelledby="dt-h-trust">
	<div class="container">
		<div class="section-header">
			<h2 id="dt-h-trust">Why Trust Us</h2>
			<p>See who we are and where your gift goes.</p>
		</div>
		<div class="dt-wt">
			<div class="dt-wt-card">
				<div class="dt-wt-top dt-wt-photo">
					<img src="/images/about-hero.jpg" alt="Food being served at a Daan Foundation stall, Ramadan 2026" width="560" height="420" loading="lazy" decoding="async">
					<div class="dt-wt-badge"><strong>2020</strong><span>Serving Since</span></div>
				</div>
				<div class="dt-wt-body">
					<h3>We did not stop on day 15</h3>
					<p>In the 2020 lockdown a small group planned to give food for 15 days. The need did not end, so the work goes on every day.</p>
				</div>
			</div>
			<div class="dt-wt-card">
				<div class="dt-wt-top g-id">
					<div class="g-id-panel">
						<img src="<?php echo esc_url( home_url( '/images/logo-header.png' ) ); ?>" alt="Daan Foundation" width="117" height="40" loading="lazy" decoding="async">
						<dl>
							<div><dt>Status</dt><dd>Registered Trust</dd></div>
							<div><dt>Reg. No.</dt><dd>149/11-20/302</dd></div>
							<div><dt>NGO Darpan ID</dt><dd>UP/2024/0462835</dd></div>
						</dl>
					</div>
				</div>
				<div class="dt-wt-body">
					<h3>You know who you are giving to</h3>
					<p>We are a registered trust, and our numbers are here for you to see. Every confirmed donation gets a receipt by email.</p>
				</div>
			</div>
			<div class="dt-wt-card">
				<div class="dt-wt-top g-split">
					<p>When you choose your own amount</p>
					<p class="g-80"><strong>₹80</strong> or more of every ₹100 goes to the work itself</p>
					<div class="g-blocks" aria-hidden="true"><?php echo str_repeat( '<i></i>', 10 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
					<p>Up to ₹20 keeps the work running: website, payments, accounts and staff.</p>
				</div>
				<div class="dt-wt-body">
					<h3>Your gift goes where you said</h3>
					<p>Choose a ration kit or a meal, and that is what we give. Its price already includes all costs; nothing more is taken (<a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>#30-operational-expenses-policy">Terms, section 30</a>).</p>
				</div>
			</div>
		</div>
		<p class="dt-wt-go"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Read about us</a></p>
	</div>
</section>

<?php echo $g_work; // phpcs:ignore WordPress.Security.EscapeOutput ?>

<!-- How would you like to help: four links; words follow the target pages -->
<section class="section section-alt" aria-labelledby="g-h-help">
	<div class="container">
		<div class="section-header">
			<h2 id="g-h-help">How Would You Like to Help?</h2>
			<p>Pick what suits you.</p>
		</div>
		<div class="g-help">
			<?php
			foreach ( array(
				array( '/monthly-meal-donation/', 'Give every month', 'A small gift each month for meals.', 'M8 2v4 M16 2v4 M3 10h18 M5 4h14a2 2 0 012 2v13a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z' ),
				array( '/community-kitchen-volunteer/', 'Give your time', 'Cut vegetables, serve food or wash up at the Community Kitchen.', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z' ),
				array( '/where-we-work/', 'See where we work', 'Our base, our daily work and our aim.', 'M12 21s-7-6.1-7-11a7 7 0 0114 0c0 4.9-7 11-7 11z M12 7.5a2.5 2.5 0 100 5 2.5 2.5 0 000-5z' ),
				array( '/contact/', 'Ask us anything', 'Call, WhatsApp or write to us.', 'M21 11.5a8.4 8.4 0 01-12.2 7.5L3 21l2-5.8A8.4 8.4 0 1121 11.5z' ),
			) as $t ) :
				?>
			<a class="g-tile" href="<?php echo esc_url( home_url( $t[0] ) ); ?>">
				<svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo esc_attr( $t[3] ); ?>" /></svg>
				<h3><?php echo esc_html( $t[1] ); ?></h3>
				<p><?php echo esc_html( $t[2] ); ?></p>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php
echo $g_impact . $g_stories . $g_blog . $g_last; // phpcs:ignore WordPress.Security.EscapeOutput
