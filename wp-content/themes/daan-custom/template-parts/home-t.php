<?php
/**
 * E-1226-T (D-104a): home below the hero: the OLD look (colours, photos, dark photo sections, old cards) with the approved new content.
 * Loaded by front-page.php only when daan_dt_on(). Texts and prices come from the same helpers as home-v2.php.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;
$dt_trust = 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email';
$dt_arrow = '<svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>';
$dt_icons = array(
	'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z',
	'M12 2v4 M12 6l-3 3 M12 6l3 3 M4.93 4.93l1.41 1.41 M2 12h4 M18 12h4 M4.93 19.07l1.41-1.41 M17.66 17.66l1.41 1.41 M12 20v2',
	'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 3a4 4 0 100 8 4 4 0 000-8z M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75',
);
?>
<!-- 2. Choose a cause: old photo cards + old donate box -->
<div class="donate-quickactions-row dt-row">
<section class="section hero-donate-section">
	<div class="container" style="display:flex;justify-content:center;">
		<div class="donation-widget" data-daan-donate>
			<h2>Or Give Any Amount</h2>
			<p class="widget-sub">Who would you like to help today?</p>
			<div data-daan-free>
				<div class="amount-grid">
					<?php foreach ( array( 500, 1000, 2500, 5000 ) as $amount ) : ?>
					<button type="button" data-amount="<?php echo (int) $amount; ?>" class="amount-btn <?php echo 1000 === $amount ? 'active' : ''; ?>" onclick="selectAmount(this, <?php echo (int) $amount; ?>)">₹<?php echo (int) $amount; ?></button>
					<?php endforeach; ?>
				</div>
				<div class="custom-amount-wrap">
					<span class="currency">₹</span>
					<input type="number" class="custom-amount" aria-label="Other amount" placeholder="Other amount" oninput="clearAmounts(this)">
				</div>
			</div>
			<div class="cause-select">
				<label for="donate-cause">Select a Cause</label>
				<select id="donate-cause">
					<option value="" selected>Choose a cause</option>
					<?php echo daan_widget_cause_options(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</select>
			</div>
			<button type="button" class="donate-now-btn" onclick="daanWidgetGo(this)">Continue to Donate</button>
			<p class="dt-note">Not sure? Choose “Where Most Needed” and our team will decide.</p>
			<?php echo daan_k_trust_html( $dt_trust, 'text-align:center;margin-top:10px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>
<section class="section quick-actions-section" aria-labelledby="dt-h-causes">
	<div class="container">
		<div class="section-header">
			<h2 id="dt-h-causes">Choose a Cause</h2>
			<p>Each one tells you what your money becomes.</p>
		</div>
		<div class="dt-causes">
			<?php foreach ( daan_dv2_causes() as $c ) : $set = daan_hero_srcset( $c['img'] ); ?>
			<div class="daan-emergency-card">
				<img src="<?php echo esc_url( str_replace( '.webp', '-640.webp', $c['img'] ) ); ?>"<?php if ( $set ) : ?> srcset="<?php echo esc_attr( $set ); ?>" sizes="(min-width: 1024px) 600px, calc(100vw - 32px)"<?php endif; ?> alt="<?php echo esc_attr( $c['alt'] ); ?>" width="800" height="500" loading="lazy" decoding="async">
				<div class="daan-emergency-shade" aria-hidden="true"></div>
				<div class="daan-emergency-body">
					<?php if ( ! empty( $c['tag'] ) ) : ?><span class="daan-emergency-tag"><?php echo esc_html( $c['tag'] ); ?></span><?php endif; ?>
					<h3><a href="<?php echo esc_url( home_url( $c['more'] ) ); ?>"><?php echo esc_html( $c['title'] ); ?></a></h3>
					<p><?php echo esc_html( $c['text'] ); ?></p>
					<p class="daan-emergency-price"><?php echo esc_html( $c['price'] . ' ' . $c['per'] ); ?></p>
					<a class="daan-emergency-btn" href="<?php echo esc_url( home_url( $c['url'] ) ); ?>"><?php echo esc_html( $c['btn'] ); ?></a>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
</div>

<!-- 3. Our impact: old dark section with photo cards -->
<section class="section section-dark" aria-labelledby="dt-h-impact">
	<div class="container">
		<div class="section-header">
			<h2 id="dt-h-impact" style="color:#fff">Our Impact</h2>
			<p style="color:#94A3B8">We show only the numbers we can stand behind.</p>
		</div>
		<div class="impact-grid dt-three">
			<?php foreach ( array(
				array( '100–120', 'People Every Day', 'get a hot meal at our Community Kitchen', '/images/hero-p-ck-handover-640.webp', 'A food packet being handed over at Daan Foundation\'s Community Kitchen, December 2026' ),
				array( 'Since 2020', 'Year After Year', 'we have kept going', '/images/hero-p-ration-warehouse-crop-640.webp', daan_ration_photo()['alt'] ),
				array( '12–15', 'Years of Community Service', 'behind the people who run the trust', '/images/aid-distribution-elderly.jpg', 'A food parcel given to an elderly man and a woman by Daan Foundation' ),
			) as $i => $s ) : ?>
			<div class="impact-card">
				<div class="impact-card-bg"><img src="<?php echo esc_url( $s[3] ); ?>" alt="<?php echo esc_attr( $s[4] ); ?>" loading="lazy" decoding="async"><div class="overlay"></div></div>
				<div class="impact-card-content">
					<div class="impact-card-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo esc_attr( $dt_icons[ $i ] ); ?>" /></svg></div>
					<div class="impact-card-number"><?php echo esc_html( $s[0] ); ?></div>
					<div class="impact-card-label"><?php echo esc_html( $s[1] ); ?></div>
					<p class="impact-card-desc"><?php echo esc_html( $s[2] ); ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</div>
		<?php if ( '' !== (string) get_option( 'daan_kits_delivered', '' ) && shortcode_exists( 'daan_numbers' ) ) { echo do_shortcode( '[daan_numbers]' ); } ?>
		<p style="margin:24px 0 0;text-align:center;"><a href="<?php echo esc_url( home_url( '/our-work/impact/' ) ); ?>" style="display:inline-block;border-radius:9999px;background:#fff;color:#C2410C;padding:12px 28px;font-weight:700;">See Our Impact</a></p>
	</div>
</section>

<?php if ( daan_wt_on() ) : // E-1227-E: three cards ?>
<!-- 4. Why trust us: three cards -->
<section class="section section-alt" aria-labelledby="dt-h-trust">
	<div class="container">
		<div class="section-header">
			<h2 id="dt-h-trust">Why Trust Us</h2>
			<p>Three things you can check before you give.</p>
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
				<dl class="dt-wt-top dt-wt-ids">
					<div><dt>Registered Trust, Reg. No.</dt><dd>149/11-20/302</dd></div>
					<div><dt>NGO Darpan ID</dt><dd>UP/2024/0462835</dd></div>
				</dl>
				<div class="dt-wt-body">
					<h3>You can check who we are</h3>
					<p>Our registration number and NGO Darpan ID are shown here. Every confirmed donation gets a receipt by email.</p>
				</div>
			</div>
			<div class="dt-wt-card">
				<div class="dt-wt-top dt-wt-split">
					<p class="dt-wt-t">An amount of your own</p>
					<div class="dt-wt-bar" aria-hidden="true"><span>80%</span><span>20%</span></div>
					<div class="dt-wt-l"><span>At least 80%<br>the work itself</span><span>Up to 20%<br>running costs</span></div>
				</div>
				<div class="dt-wt-body">
					<h3>Your gift goes where you said</h3>
					<p><?php echo esc_html( DAAN_EP_MONEY_SHORT ); ?></p>
				</div>
			</div>
		</div>
		<p class="dt-wt-go"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About us</a></p>
	</div>
</section>
<?php else : ?>
<!-- 4. Why trust us: old photo + text section -->
<section class="section section-alt" aria-labelledby="dt-h-trust">
	<div class="container mission-grid">
		<div class="mission-image">
			<img src="/images/about-hero.jpg" alt="Food being served at a Daan Foundation stall, Ramadan 2026" width="800" height="600" loading="lazy" decoding="async">
			<div class="mission-badge"><div class="big">2020</div><div class="small">Serving Since</div></div>
		</div>
		<div class="mission-text">
			<h2 id="dt-h-trust">Why Trust Us</h2>
			<div class="dt-why">
				<h3>We did not stop on day 15</h3>
				<p>In the 2020 lockdown a small group planned to give food for 15 days. The need did not end, so the work goes on every day.</p>
				<h3>You can check who we are</h3>
				<p>Registered Trust, Reg. No. 149/11-20/302. NGO Darpan ID UP/2024/0462835. Every confirmed donation gets a receipt by email.</p>
				<h3>Your gift goes where you said</h3>
				<p><?php echo esc_html( DAAN_EP_MONEY ); ?></p>
			</div>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" style="display:inline-flex;align-items:center;gap:0.5rem;font-weight:600;color:#C2410C;">About us <?php echo $dt_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php $dt_st = daan_dv2_stories(); if ( $dt_st ) : ?>
<!-- 5. Stories: dark section over a kitchen photo -->
<section class="section section-dark dt-stories" aria-labelledby="dt-h-stories">
	<img class="dt-stories-bg" src="/images/hero-p-ck-serving-640.webp" srcset="<?php echo esc_attr( daan_hero_srcset( '/images/hero-p-ck-serving.webp' ) ); ?>" sizes="100vw" alt="" width="1200" height="900" loading="lazy" decoding="async">
	<div class="container">
		<div class="section-header">
			<h2 id="dt-h-stories" style="color:#fff">Stories</h2>
			<p style="color:#CBD5E1">In the words of people who come to our Community Kitchen.</p>
		</div>
		<div class="stories-grid">
			<?php foreach ( $dt_st as $q ) : ?>
			<figure class="dt-quote"><blockquote>“<?php echo esc_html( $q['quote'] ); ?>”</blockquote><figcaption><?php echo esc_html( $q['name'] . ( empty( $q['role'] ) || 'Beneficiary' === $q['role'] ? '' : ', ' . $q['role'] ) ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
		<p style="margin:24px 0 0;text-align:center;"><a href="<?php echo esc_url( home_url( '/community-kitchen/' ) ); ?>" style="color:#FDBA74;font-weight:600;text-decoration:underline;">About the Community Kitchen</a></p>
	</div>
</section>
<?php endif; ?>

<!-- 6. From our blog: old photo cards -->
<section class="section section-alt" aria-labelledby="dt-h-blog">
	<div class="container">
		<div class="header-with-link">
			<div>
				<h2 class="h2" id="dt-h-blog" style="margin-bottom:0.5rem">From Our Blog</h2>
				<p class="text-slate-600">Short guides you can use at home, with friends or in your lane.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="view-all">See all posts <?php echo $dt_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		</div>
		<div class="stories-grid dt-blog">
			<?php
			foreach ( get_posts( array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'category_name'  => 'blog',
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post__not_in'   => function_exists( 'daan_d048_skip_post_ids' ) ? daan_d048_skip_post_ids() : array(),
			) ) as $i => $p ) :
				$img = has_post_thumbnail( $p ) ? get_the_post_thumbnail_url( $p, 'medium_large' ) : '/images/impact-story-' . ( $i + 1 ) . '.jpg';
				$ex  = trim( wp_strip_all_tags( get_the_excerpt( $p ) ) );
				?>
			<a href="<?php echo esc_url( get_permalink( $p ) ); ?>" class="story-card">
				<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" decoding="async">
				<div class="story-overlay"></div>
				<div class="story-content"><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><?php if ( '' !== $ex ) : ?><p><?php echo esc_html( wp_trim_words( $ex, 16, '…' ) ); ?></p><?php endif; ?></div>
			</a>
			<?php endforeach; ?>
		</div>
		<div class="view-all-mobile"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">See all posts <?php echo $dt_arrow; // phpcs:ignore WordPress.Security.EscapeOutput ?></a></div>
	</div>
</section>

<!-- 7. Our work in action: 6 photos; the others are on /our-work/#photos -->
<section class="section" aria-labelledby="dt-h-work">
	<div class="container">
		<div class="section-header"><h2 id="dt-h-work">Our Work in Action</h2><p>Photos from our own work.</p></div>
		<div class="dt-photos">
			<?php
			$dt_up = '/wp-content/uploads/2026/12/lihaf-daan-amroha-winter-relief-';
			foreach ( array(
				array( '/images/dv2-kitchen-serving-640.webp', 'Hot rice being served from the pot at our Community Kitchen, December 2026' ),
				array( $dt_up . '1-768x576.webp', 'A person carrying a rolled lihaf (quilt) beside our Winter Relief banner, December 2026' ),
				array( '/images/hero-2.jpg', 'People waiting as food is served from large pots at our free food and iftar stall, Ramadan 2026' ),
				array( '/images/campaign-2.jpg', 'Rice being served into a container at our free food and iftar stall, Ramadan 2026' ),
				array( '/images/dv2-kitchen-handover-470.webp', 'A packet of rusk being handed over at our Community Kitchen, December 2026' ),
				array( $dt_up . '3-768x576.webp', 'An open floral lihaf (quilt) held up beside our Winter Relief banner, December 2026' ),
			) as $g ) :
				?>
			<img src="<?php echo esc_url( $g[0] ); ?>" alt="<?php echo esc_attr( $g[1] ); ?>" width="640" height="480" loading="lazy" decoding="async">
			<?php endforeach; ?>
		</div>
		<p style="margin:24px 0 0;text-align:center;"><a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>#photos" style="color:#C2410C;font-weight:600;text-decoration:underline;">See more of our work</a></p>
	</div>
</section>

<!-- Last call: old orange band over a photo, one button -->
<section class="section dt-cta">
	<div class="container">
		<div class="cta-section" style="background-image:url('/images/hero-1.jpg');background-size:cover;background-position:center">
			<div class="cta-overlay"></div>
			<div class="cta-content">
				<h2>Someone will eat because of you.</h2>
				<a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" style="display:inline-flex;align-items:center;border-radius:9999px;background:#fff;padding:1rem 2.5rem;font-weight:700;color:#C2410C;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);">Donate Now</a>
				<?php echo daan_k_trust_html( $dt_trust, 'color:#fff;margin-top:16px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</div>
</section>
