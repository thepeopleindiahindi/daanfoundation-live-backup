<?php
/**
 * E-1226-Q: home below the hero, new design (6 sections). Loaded by front-page.php only when daan_design_v2_on().
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;
$dv2_trust = 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email';
?>
<!-- 2. Choose a cause -->
<section class="section dv2-sec dv2-causes" aria-labelledby="dv2-h-causes">
	<div class="container">
		<div class="dv2-head">
			<h2 id="dv2-h-causes">Choose a Cause</h2>
			<p>Each one tells you what your money becomes.</p>
		</div>
		<div class="dv2-cause-row">
			<div class="dv2-cards">
				<?php foreach ( daan_dv2_causes() as $c ) : $set = daan_hero_srcset( $c['img'] ); ?>
				<div class="dv2-card">
					<a class="dv2-card-img" href="<?php echo esc_url( home_url( $c['more'] ) ); ?>" tabindex="-1" aria-hidden="true">
						<img src="<?php echo esc_url( str_replace( '.webp', '-640.webp', $c['img'] ) ); ?>"<?php if ( $set ) : ?> srcset="<?php echo esc_attr( $set ); ?>" sizes="(min-width: 1024px) 280px, (min-width: 640px) 50vw, calc(100vw - 32px)"<?php endif; ?> alt="<?php echo esc_attr( $c['alt'] ); ?>" width="800" height="500" loading="lazy" decoding="async">
						<?php if ( ! empty( $c['tag'] ) ) : ?><span class="dv2-tag"><?php echo esc_html( $c['tag'] ); ?></span><?php endif; ?>
					</a>
					<div class="dv2-card-body">
						<h3><a href="<?php echo esc_url( home_url( $c['more'] ) ); ?>"><?php echo esc_html( $c['title'] ); ?></a></h3>
						<p class="dv2-price"><b><?php echo esc_html( $c['price'] ); ?></b> <?php echo esc_html( $c['per'] ); ?></p>
						<p class="dv2-text"><?php echo esc_html( $c['text'] ); ?></p>
						<a class="dv2-btn" href="<?php echo esc_url( home_url( $c['url'] ) ); ?>"><?php echo esc_html( $c['btn'] ); ?></a>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<div class="donation-widget dv2-box" data-daan-donate>
				<h3>Or Give Any Amount</h3>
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
				<p class="dv2-note">Not sure? Choose “Where Most Needed” and our team will decide.</p>
				<?php echo daan_k_trust_html( $dv2_trust, 'text-align:center;margin-top:10px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</div>
</section>

<!-- 3. Our impact -->
<section class="section section-alt dv2-sec dv2-impact" aria-labelledby="dv2-h-impact">
	<div class="container">
		<div class="dv2-head">
			<h2 id="dv2-h-impact">Our Impact</h2>
			<p>We show only the numbers we can stand behind.</p>
		</div>
		<div class="dv2-stats">
			<div class="dv2-stat"><b>100–120</b><span>people get a hot meal at our Community Kitchen every day</span></div>
			<div class="dv2-stat"><b>Since 2020</b><span>we have kept going, year after year</span></div>
			<div class="dv2-stat"><b>12–15 years</b><span>of community service behind the people who run the trust</span></div>
		</div>
		<?php if ( '' !== (string) get_option( 'daan_kits_delivered', '' ) && shortcode_exists( 'daan_numbers' ) ) { echo do_shortcode( '[daan_numbers]' ); } ?>
		<p class="dv2-link"><a href="<?php echo esc_url( home_url( '/our-work/impact/' ) ); ?>">See our impact</a></p>
	</div>
</section>

<!-- 4. Why trust us -->
<section class="section dv2-sec" aria-labelledby="dv2-h-trust">
	<div class="container">
		<div class="dv2-head"><h2 id="dv2-h-trust">Why Trust Us</h2></div>
		<div class="dv2-three">
			<div><h3>We did not stop on day 15</h3><p>In the 2020 lockdown a small group planned to give food for 15 days. The need did not end, so the work goes on every day.</p></div>
			<div><h3>You can check who we are</h3><p>Registered Trust, Reg. No. 149/11-20/302. NGO Darpan ID UP/2024/0462835. Every confirmed donation gets a receipt by email.</p></div>
			<div><h3>Your gift goes where you said</h3><p><?php echo esc_html( DAAN_EP_MONEY ); ?></p></div>
		</div>
		<p class="dv2-link"><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About us</a></p>
	</div>
</section>

<?php $dv2_st = daan_dv2_stories(); if ( $dv2_st ) : ?>
<!-- 5. Stories -->
<section class="section section-alt dv2-sec" aria-labelledby="dv2-h-stories">
	<div class="container">
		<div class="dv2-head"><h2 id="dv2-h-stories">Stories</h2><p>In the words of people who come to our Community Kitchen.</p></div>
		<div class="dv2-quotes">
			<?php foreach ( $dv2_st as $q ) : ?>
			<figure><blockquote>“<?php echo esc_html( $q['quote'] ); ?>”</blockquote><figcaption><?php echo esc_html( $q['name'] . ( empty( $q['role'] ) || 'Beneficiary' === $q['role'] ? '' : ', ' . $q['role'] ) ); ?></figcaption></figure>
			<?php endforeach; ?>
		</div>
		<p class="dv2-link"><a href="<?php echo esc_url( home_url( '/community-kitchen/' ) ); ?>">About the Community Kitchen</a></p>
	</div>
</section>
<?php endif; ?>

<!-- 6. From our blog -->
<section class="section dv2-sec" aria-labelledby="dv2-h-blog">
	<div class="container">
		<div class="dv2-head"><h2 id="dv2-h-blog">From Our Blog</h2><p>Short guides you can use at home, with friends or in your lane.</p></div>
		<div class="dv2-posts">
			<?php
			foreach ( get_posts( array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 3,
				'category_name'  => 'blog',
				'orderby'        => 'date',
				'order'          => 'DESC',
				'post__not_in'   => function_exists( 'daan_d048_skip_post_ids' ) ? daan_d048_skip_post_ids() : array(),
			) ) as $p ) :
				$ex = trim( wp_strip_all_tags( get_the_excerpt( $p ) ) );
				?>
			<a class="dv2-post" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><h3><?php echo esc_html( get_the_title( $p ) ); ?></h3><?php if ( '' !== $ex ) : ?><p><?php echo esc_html( wp_trim_words( $ex, 22, '…' ) ); ?></p><?php endif; ?></a>
			<?php endforeach; ?>
		</div>
		<p class="dv2-link"><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">See all posts</a></p>
	</div>
</section>

<!-- 7. Our work in action + last call -->
<section class="section section-alt dv2-sec" aria-labelledby="dv2-h-work">
	<div class="container">
		<div class="dv2-head"><h2 id="dv2-h-work">Our Work in Action</h2><p>Photos from our own work.</p></div>
		<div class="dv2-photos">
			<?php
			$dv2_up = '/wp-content/uploads/2026/12/lihaf-daan-amroha-winter-relief-';
			foreach ( array(
				array( '/images/hero-p-ration-warehouse-crop-640.webp', daan_ration_photo()['alt'] ),
				array( '/images/dv2-kitchen-serving-640.webp', 'Hot rice being served from the pot at our Community Kitchen, December 2026' ),
				array( '/images/dv2-kitchen-handover-470.webp', 'A packet of rusk being handed over at our Community Kitchen, December 2026' ),
				array( $dv2_up . '1-768x576.webp', 'A person carrying a rolled lihaf (quilt) beside our Winter Relief banner, December 2026' ),
				array( $dv2_up . '3-768x576.webp', 'An open floral lihaf (quilt) held up beside our Winter Relief banner, December 2026' ),
				array( '/images/hero-p-lihaf-daan-640.webp', 'A folded cotton lihaf (quilt) with a floral cover' ),
			) as $g ) :
				?>
			<img src="<?php echo esc_url( $g[0] ); ?>" alt="<?php echo esc_attr( $g[1] ); ?>" width="640" height="480" loading="lazy" decoding="async">
			<?php endforeach; ?>
		</div>
		<p class="dv2-link"><a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>">See more of our work</a></p>
		<div class="dv2-last">
			<p class="dv2-last-line">Someone will eat because of you.</p>
			<a class="dv2-btn" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">Donate Now</a>
			<?php echo daan_k_trust_html( $dv2_trust, 'text-align:center;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
</section>
