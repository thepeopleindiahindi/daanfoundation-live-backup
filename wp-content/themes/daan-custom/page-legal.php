<?php
/**
 * Template Name: Legal Page
 *
 * Reusable layout for legal pages (Terms, Privacy, Refund) built in Elementor.
 * It shows the SAME content in the theme style: it reads the page's Elementor
 * data (image + text-editor widgets, in order) and renders it without the
 * Elementor layout. The Elementor data itself is not changed.
 * Rollback: set the page template back to "Default".
 *
 * If the content starts with "<h2>…</h2><p><em>…</em></p>" (document title +
 * "Last Updated" line) those two blocks are shown in the title area, in the
 * same order. Headings in the body get ids and feed the "On this page" list.
 */
get_header();

while ( have_posts() ) :
	the_post();

	$daan_legal_image = null;
	$daan_legal_html  = '';
	$daan_legal_raw   = get_post_meta( get_the_ID(), '_elementor_data', true );
	$daan_legal_tree  = is_string( $daan_legal_raw ) ? json_decode( $daan_legal_raw, true ) : null;

	if ( is_array( $daan_legal_tree ) ) {
		$daan_legal_walk = function ( $elements ) use ( &$daan_legal_walk, &$daan_legal_image, &$daan_legal_html ) {
			foreach ( $elements as $el ) {
				$type     = $el['widgetType'] ?? '';
				$settings = $el['settings'] ?? array();
				if ( 'image' === $type && ! $daan_legal_image && ! empty( $settings['image'] ) ) {
					$daan_legal_image = $settings['image'];
				} elseif ( 'heading' === $type && isset( $settings['title'] ) ) {
					// Same tag as Elementor's heading widget (default h2).
					$tag              = in_array( $settings['header_size'] ?? '', array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div', 'span' ), true ) ? $settings['header_size'] : 'h2';
					$tag              = 'h1' === $tag ? 'h2' : $tag; // the page title is the only H1
					$daan_legal_html .= '<' . $tag . '>' . wp_kses_post( $settings['title'] ) . '</' . $tag . '>';
				} elseif ( 'text-editor' === $type && isset( $settings['editor'] ) ) {
					// Same steps as Elementor's text-editor widget output.
					$daan_legal_html .= wptexturize( do_shortcode( shortcode_unautop( $settings['editor'] ) ) );
				}
				if ( ! empty( $el['elements'] ) ) {
					$daan_legal_walk( $el['elements'] );
				}
			}
		};
		$daan_legal_walk( $daan_legal_tree );
	}
	if ( '' === $daan_legal_html ) {
		$daan_legal_html = apply_filters( 'the_content', get_the_content() );
	}

	// Title-area blocks: leading document heading + "Last Updated" line.
	$daan_legal_intro = '';
	if ( preg_match( '#^\s*(<h2[^>]*>.*?</h2>)\s*(<p>\s*<em>.*?</em>\s*</p>)#s', $daan_legal_html, $m ) ) {
		$daan_legal_intro = $m[1] . $m[2];
		$daan_legal_html  = substr( $daan_legal_html, strlen( $m[0] ) );
	}

	// Heading order: if the body has no H2 (e.g. it starts at H3), lift every heading one level
	// so H1 -> H2 has no gap. Tags only; the text is unchanged.
	if ( ! preg_match( '#<h2[\s>]#i', $daan_legal_html ) && preg_match( '#<h3[\s>]#i', $daan_legal_html ) ) {
		$daan_legal_html = preg_replace_callback(
			'#<(/?)h([3-6])([\s>])#i',
			function ( $hm ) {
				return '<' . $hm[1] . 'h' . ( (int) $hm[2] - 1 ) . $hm[3];
			},
			$daan_legal_html
		);
	}

	// E-1227-A: sections 40C to 44 became 39 to 49. Old jump links (#40d-...) still land on the right section.
	// No short alias for 42, 43 and 44: those numbers now belong to other sections.
	$daan_legal_old = array(
		'39-' => array( '40c', '40c-ration-kits-nature-of-donation' ),
		'40-' => array( '40d', '40d-when-a-cause-is-not-accepting-donations' ),
		'41-' => array( '40e', '40e-lihaf-daan-winter-relief' ),
		'42-' => array( '40e-1', '40e-1-blanket-daan-winter-relief' ),
		'43-' => array( '40f', '40f-donated-warm-clothes-in-kind' ),
		'44-' => array( '40g', '40g-official-payment-channels-and-fraud' ),
		'45-' => array( '40h', '40h-safeguarding-of-children-and-vulnerable-people' ),
		'46-' => array( '40i', '40i-beneficiary-data-privacy' ),
		'47-' => array( '42-donation-verification-photography-video-policy' ),
		'48-' => array( '43-communication-beneficiary-welfare-policy' ),
		'49-' => array( '44-policy-updates' ),
	);

	// Anchor ids for H2/H3 + table of contents.
	$daan_legal_toc  = array();
	$daan_legal_used = array();
	$daan_legal_html = preg_replace_callback(
		'#<(h[23])(\s[^>]*)?>(.*?)</\1>#s',
		function ( $mm ) use ( &$daan_legal_toc, &$daan_legal_used, $daan_legal_old ) {
			$text = trim( wp_strip_all_tags( $mm[3] ) );
			$id   = sanitize_title( $text );
			$id   = $id ? $id : 'section';
			$base = $id;
			$n    = 2;
			while ( isset( $daan_legal_used[ $id ] ) ) {
				$id = $base . '-' . $n++;
			}
			$daan_legal_used[ $id ] = true;
			$daan_legal_toc[]       = array( 'level' => $mm[1], 'id' => $id, 'text' => $text );
			$alias                  = '';
			foreach ( is_page( 693 ) ? ( $daan_legal_old[ substr( $id, 0, 3 ) ] ?? array() ) : array() as $old ) {
				$alias .= '<span id="' . esc_attr( $old ) . '" style="scroll-margin-top:96px;" aria-hidden="true"></span>';
			}
			return '<' . $mm[1] . ' id="' . esc_attr( $id ) . '"' . ( $mm[2] ?? '' ) . '>' . $alias . $mm[3] . '</' . $mm[1] . '>';
		},
		$daan_legal_html
	);

	$daan_legal_toc_html = '';
	if ( count( $daan_legal_toc ) > 2 ) {
		$daan_legal_toc_html .= '<ol class="legal-toc-list">';
		foreach ( $daan_legal_toc as $t ) {
			$daan_legal_toc_html .= '<li class="legal-toc-' . esc_attr( $t['level'] ) . '"><a href="#' . esc_attr( $t['id'] ) . '">' . esc_html( $t['text'] ) . '</a></li>';
		}
		$daan_legal_toc_html .= '</ol>';
	}
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'legal-page' ); ?>>
		<header class="legal-hero">
			<div class="legal-hero-inner">
				<h1 class="legal-title"><?php the_title(); ?></h1>
				<?php if ( $daan_legal_intro ) : ?>
					<div class="legal-intro"><?php echo $daan_legal_intro; // phpcs:ignore WordPress.Security.EscapeOutput -- page content, as Elementor printed it ?></div>
				<?php endif; ?>
			</div>
		</header>

		<div class="legal-layout<?php echo $daan_legal_toc_html ? ' has-toc' : ''; ?>">
			<?php if ( $daan_legal_toc_html ) : ?>
				<aside class="legal-toc" aria-label="On this page">
					<details class="legal-toc-box" open>
						<summary>On this page</summary>
						<nav class="legal-toc-nav"><?php echo $daan_legal_toc_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above ?></nav>
					</details>
				</aside>
			<?php endif; ?>

			<div class="legal-body">
				<?php
				if ( ! empty( $daan_legal_image['id'] ) ) {
					echo wp_get_attachment_image(
						(int) $daan_legal_image['id'],
						'large',
						false,
						array(
							'class'         => 'legal-image',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'sizes'         => '(max-width: 800px) 100vw, 760px',
						)
					);
				}
				?>
				<div class="legal-content">
					<?php echo $daan_legal_html; // phpcs:ignore WordPress.Security.EscapeOutput -- page content, as Elementor printed it ?>
				</div>
			</div>
		</div>
	</article>
	<script>
	/* Mobile: TOC starts collapsed; desktop: always open. */
	(function () {
		var d = document.querySelector('.legal-toc-box');
		if (d && window.matchMedia('(max-width: 1023px)').matches) { d.removeAttribute('open'); }
	})();
	</script>
	<?php
endwhile;

get_footer();
