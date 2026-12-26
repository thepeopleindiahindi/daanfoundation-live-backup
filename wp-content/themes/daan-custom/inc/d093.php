<?php
/**
 * D-093 (owner, 2026-12-25): Kaffarah (Qasam) as its own section of the site.
 * Everything here runs only while daan_kf_on() (daan-order-tools/kaffarah.php: option daan_kf_live, or preview).
 * With the switch off the public site is exactly as before.
 *
 * - Own header/footer (header-kaffarah.php, footer-kaffarah.php) on /kaffarah/ (6790), product 6812, /kaffarah-terms/,
 *   posts in the "Kaffarah" category, and cart/checkout/thank-you of a kaffarah.
 * - /kaffarah/ body: inc/d093/kaffarah-body.html. URL, Rank Math title/meta/canonical untouched (wp_head as before).
 * - Kaffarah posts and pages are left out of blog lists, feeds, previous/next and normal search; sitemap unchanged.
 * - Site search: kaffarah-like words go to /kaffarah/ (302); a count only is kept.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

const DAAN_KF_PAGE    = 6790;
const DAAN_KF_CAT     = 'kaffarah-articles';
const DAAN_KF_TERMS_SLUG = 'kaffarah-terms';

function daan_kf_theme_on() {
	return function_exists( 'daan_kf_on' ) && daan_kf_on();
}

function daan_kf_cat_id() {
	$t = get_term_by( 'slug', DAAN_KF_CAT, 'category' );
	return $t ? (int) $t->term_id : 0;
}

function daan_kf_terms_id() {
	$p = get_page_by_path( DAAN_KF_TERMS_SLUG );
	return $p ? (int) $p->ID : 0;
}

function daan_kf_cart_has() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( daan_kf_is_product_id( $item['product_id'] ) ) {
			return true;
		}
	}
	return false;
}

/** Which Kaffarah view this request is ('' = not one). */
function daan_kf_view() {
	static $v = null;
	if ( null !== $v ) {
		return $v;
	}
	$v = '';
	if ( ! daan_kf_theme_on() ) {
		return $v;
	}
	if ( is_page( DAAN_KF_PAGE ) ) {
		$v = 'page';
	} elseif ( is_page( DAAN_KF_TERMS_SLUG ) ) {
		$v = 'terms';
	} elseif ( is_singular( 'product' ) && daan_kf_is_product_id( get_queried_object_id() ) ) {
		$v = 'product';
	} elseif ( is_singular( 'post' ) && daan_kf_cat_id() && has_category( daan_kf_cat_id(), get_queried_object_id() ) ) {
		$v = 'post';
	} elseif ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) {
		$id = absint( get_query_var( 'order-received' ) );
		$v  = ( $id && daan_kf_is_order( $id ) ) ? 'shop' : '';
	} elseif ( ( function_exists( 'is_cart' ) && is_cart() ) || ( function_exists( 'is_checkout' ) && is_checkout() ) ) {
		$v = daan_kf_cart_has() ? 'shop' : '';
	}
	return $v;
}

/** D-093f (owner, 2026-12-25): Kaffarah pages in the normal site look. Option daan_kf_look = 'v2', or the preview cookie. */
function daan_kf_look_v2() {
	return 'v2' === get_option( 'daan_kf_look', '' ) || ( function_exists( 'daan_kf_preview' ) && daan_kf_preview() );
}

add_filter( 'template_include', function ( $template ) {
	$v = daan_kf_view();
	if ( ! $v ) {
		return $template;
	}
	if ( daan_kf_look_v2() && in_array( $v, array( 'terms', 'shop' ), true ) ) {
		return $template; // the site's normal page / cart / checkout templates
	}
	return get_template_directory() . '/tpl-kaffarah.php';
}, 99 );

/**
 * The /kaffarah/ body split into blocks for the normal look; every word comes from inc/d093/kaffarah-body.html.
 * @return array{h1:string, lead:string, intro:string, box:string, sections:string[]}
 */
/** D-093h: once v3 (or in preview), kaffarah text says "non-veg biryani" and Terms clause 1 speaks of our role as representative. */
function daan_kf_v3_text( $html ) {
	if ( ! function_exists( 'daan_kf_v3' ) || ! daan_kf_v3() ) {
		return $html;
	}
	return str_replace(
		array( 'chicken biryani', '<b>Our agreement with you.</b>', 'This is the agreement between you and Daan Foundation.' ),
		array( 'non-veg biryani', '<b>Our role as your representative.</b>', 'This is how Daan Foundation acts on your behalf.' ),
		$html
	);
}
add_filter( 'the_content', function ( $c ) {
	return daan_kf_view() ? daan_kf_v3_text( $c ) : $c;
}, 99 );

/** D-093h: the v3 body (owner order, this page only): lead + facts, then the v3 sections; old donate box kept. */
function daan_kf_v3_parts( $out ) {
	$html = (string) file_get_contents( __DIR__ . '/d093/kaffarah-v3.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$html = function_exists( 'daan_kf_why_apply' ) ? daan_kf_why_apply( $html ) : $html; // E-1226-H
	$pos  = strpos( $html, '<h2' );
	$out['intro']    = trim( substr( $html, 0, $pos ) );
	$out['sections'] = array();
	foreach ( preg_split( '#(?=<h2)#', substr( $html, $pos ) ) as $chunk ) {
		if ( '' !== trim( $chunk ) ) {
			$out['sections'][] = trim( $chunk );
		}
	}
	$hub = function_exists( 'daan_kf_hub_html' ) ? daan_kf_hub_html() : ''; // E-1226-A step 2
	if ( '' !== $hub ) {
		$out['sections'][] = $hub;
	}
	// D-093u (owner, 2026-12-25): the page is all English; the Hindi section of D-093m is gone.
	$out['sections'][] = daan_kf_v3_text( trim( (string) file_get_contents( __DIR__ . '/d093/kaffarah-terms-box.html' ) ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return $out;
}

function daan_kf_v2_parts() {
	$html = (string) file_get_contents( __DIR__ . '/d093/kaffarah-body.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$out  = array( 'h1' => '', 'lead' => '', 'intro' => '', 'box' => '', 'sections' => array() );
	if ( preg_match( '#<h1>(.*?)</h1>#s', $html, $m ) ) {
		$out['h1'] = trim( $m[1] );
	}
	if ( preg_match( '#<p class="lead">(.*?)</p>#s', $html, $m ) ) {
		$out['lead'] = trim( $m[1] );
	}
	if ( preg_match( '#<p class="lead">.*?</p>\s*(.*?)</div>\s*<div class="box">#s', $html, $m ) ) {
		$out['intro'] = trim( $m[1] );
	}
	if ( preg_match( '#<div class="box">(.*?)</div>\s*</section>#s', $html, $m ) ) {
		$out['box'] = do_shortcode( trim( $m[1] ) );
	}
	$rest = substr( $html, (int) strpos( $html, '</section>' ) + 10 );
	$old = array();
	foreach ( preg_split( '#(?=<h2)#', $rest ) as $chunk ) {
		if ( '' !== trim( $chunk ) ) {
			$old[] = trim( $chunk );
		}
	}
	// D-093g: new sections (promise + 5 before "When…", FAQ after "Guidance…", Terms box at the end).
	$more = array();
	foreach ( preg_split( '#(?=<h2)#', (string) file_get_contents( __DIR__ . '/d093/kaffarah-more.html' ) ) as $chunk ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( '' !== trim( $chunk ) ) {
			$more[] = trim( $chunk );
		}
	}
	$faq = array_pop( $more );
	foreach ( $old as $chunk ) {
		if ( false !== strpos( $chunk, '<h2>When your kaffarah is given' ) ) {
			$out['sections'] = array_merge( $out['sections'], $more );
		}
		$out['sections'][] = $chunk;
		if ( false !== strpos( $chunk, '<h2>Guidance we follow' ) ) {
			$out['sections'][] = $faq;
		}
	}
	$out['sections'][] = trim( (string) file_get_contents( __DIR__ . '/d093/kaffarah-terms-box.html' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( function_exists( 'daan_kf_v3' ) && daan_kf_v3() ) {
		return daan_kf_v3_parts( $out ); // the v3 page lists articles in its own hub block
	}
	$posts = daan_kf_articles();
	if ( $posts ) {
		$list = '<h2 id="articles">Articles about kaffarah</h2><ul class="kf-articles">';
		foreach ( $posts as $p ) {
			$list .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$out['sections'][] = $list . '</ul>';
	}
	return $out;
}

add_filter( 'body_class', function ( $c ) {
	if ( daan_kf_view() ) {
		$c[] = 'daan-kf';
	}
	return $c;
} );

/** Published Kaffarah articles, newest first. */
function daan_kf_articles( $n = 30 ) {
	$cat = daan_kf_cat_id();
	return $cat ? get_posts( array( 'category' => $cat, 'numberposts' => $n, 'post_status' => 'publish', 'suppress_filters' => true ) ) : array();
}

function daan_kf_page_body() {
	$html  = (string) file_get_contents( __DIR__ . '/d093/kaffarah-body.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	$posts = daan_kf_articles();
	if ( $posts ) {
		$html .= '<h2 id="articles">Articles about kaffarah</h2><ul class="kf-articles">';
		foreach ( $posts as $p ) {
			$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$html .= '</ul>';
	}
	return do_shortcode( $html );
}

/** Parts of the short body on product 6812 (same facts as /kaffarah/, no other causes). */
function daan_kf_product_parts() {
	return array(
		'lead'  => 'You broke an oath and want to put it right. ₹2,400 gives two full meals to each of the same 10 people in need, cooked fresh and taken to their homes.',
		'list'  => '<ul><li>One kaffarah = <b>10 needy people, 2 full meals each</b>: 20 meals of good-quality ' . ( function_exists( 'daan_kf_food' ) ? daan_kf_food() : 'chicken biryani' ) . '.</li>'
			. '<li>The same 10 people get both meals. We never give 1 meal each to 20 people. We hold your payment as an amanat and use it only for kaffarah meals.</li>'
			. '<li>Our set day is Sunday. If you give your kaffarah by Friday 11:59 PM, the meals are given on the coming Sunday. If you give it on Saturday, the meals are given on the Sunday after. The payment must also be confirmed by Saturday night; otherwise the kaffarah goes to the Sunday after.</li></ul>',
		'box'   => '<div class="small">1 kaffarah = 20 meals × ₹120</div><div class="price">₹2,400</div>' . do_shortcode( '[daan_kaffarah_donate_box]' )
			. '<p class="small">Indian UPI only. You get a mail with the Sunday date, and another when your kaffarah has been given.</p>',
		'links' => '<p><a href="' . esc_url( home_url( '/kaffarah/' ) ) . '">Why 10 people and 20 meals, with the Deoband fatwas</a> · <a href="' . esc_url( home_url( '/' . DAAN_KF_TERMS_SLUG . '/' ) ) . '">Kaffarah Terms</a></p>',
	);
}

/** Short body on product 6812 (kaffarah header look). */
function daan_kf_product_body() {
	$p = daan_kf_product_parts();
	return '<p class="lead">' . $p['lead'] . '</p>' . $p['list'] . '<div class="box">' . $p['box'] . '</div>' . $p['links'];
}

/** [daan_kaffarah_donate_box]: number of kaffarahs + button straight to the cart. */
add_shortcode( 'daan_kaffarah_donate_box', function () {
	if ( ! daan_kf_theme_on() ) {
		return '';
	}
	if ( function_exists( 'daan_kfd_card_html' ) && daan_kf_own_form_on() ) {
		return daan_kfd_card_html(); // D-093t
	}
	$unit = daan_kf_unit();
	$max  = function_exists( 'daan_kit_max_qty' ) ? daan_kit_max_qty( 'kaffarah' ) : 100;
	ob_start();
	?>
	<form class="kf-form" method="post" action="<?php echo esc_url( get_permalink( DAAN_KF_PRODUCT ) ); ?>">
		<label class="kf-calc"><span>Number of kaffarahs</span>
			<input type="number" name="quantity" value="1" min="1" max="<?php echo (int) $max; ?>" step="1" inputmode="numeric"
				oninput="var n=Math.max(1,Math.min(<?php echo (int) $max; ?>,parseInt(this.value,10)||1));this.form.querySelector('.kf-total').textContent='₹'+(n*<?php echo (int) $unit; ?>).toLocaleString('en-IN');this.form.querySelector('.kf-meals').textContent=n*20;">
		</label>
		<p class="small">Total <b class="kf-total">₹<?php echo esc_html( number_format_i18n( $unit ) ); ?></b> · <span class="kf-meals">20</span> meals</p>
		<button type="submit" name="add-to-cart" value="<?php echo (int) DAAN_KF_PRODUCT; ?>" class="btn">Give Kaffarah</button>
	</form>
	<?php
	return ob_get_clean();
} );

/**
 * D-105a: Part B of /kaffarah-terms/ keeps the older 20.2, 28.4 and 30 (kaffarah pays only for cooking, packing and
 * delivery until a scholar says otherwise). The 80:20 words added to 31 and 33 point to 30.1, so they are left out here too.
 */
function daan_kf_general_terms_old( $html ) {
	$map = array(
		'~your donation is used for that cause\. If you give an amount of your own choosing, it follows the 80:20 structure in section 30\. If you give a fixed price, section 30\.2 applies\.~' => 'your donation is used only for that cause.',
		'~related running costs, as stated in section 30\.2\.~' => 'related running costs, such as our website.',
		'~(<h3>30\. Operational Expenses Policy</h3>).*?(?=<h3>31\.)~s' => '$1<p>Website, payment, communication, technology, audit, accounting, office staff and other general running costs of the Foundation are met from &#8220;Where Most Needed&#8221; and &#8220;General Donation&#8221; contributions. The direct cost of carrying out a named cause is part of that cause, as stated in section 20.2. The fixed price of a ration kit also covers some of these costs, as stated in section 28.4.</p>',
		'~, within the 80:20 structure in section 30\.1~' => '',
		'~(Last Updated: )December 26, 2026~' => '${1}December 25, 2026',
	);
	foreach ( $map as $re => $to ) {
		$html = (string) preg_replace( $re, $to, (string) $html );
	}
	return $html;
}

/** [daan_general_terms_live]: the General Terms, rendered live from page 693 (never copied). */
add_shortcode( 'daan_general_terms_live', function () {
	static $busy = false;
	if ( $busy ) {
		return '';
	}
	$busy = true;
	$html = '';
	if ( class_exists( '\Elementor\Plugin' ) && get_post_meta( 693, '_elementor_edit_mode', true ) ) {
		$html = \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( 693, true );
	}
	if ( '' === trim( wp_strip_all_tags( (string) $html ) ) ) {
		$html = apply_filters( 'the_content', get_post_field( 'post_content', 693 ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}
	$busy = false;
	return '<div class="kf-general-terms">' . daan_kf_general_terms_old( $html ) . '</div>';
} );

/* ---- Kept out of the main site ---- */

add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! daan_kf_theme_on() || ! $q->is_main_query() && ! ( $q->get( 'post__not_in' ) && 5 === (int) $q->get( 'posts_per_page' ) ) ) {
		return;
	}
	$cat = daan_kf_cat_id();
	if ( $q->is_category( DAAN_KF_CAT ) ) {
		return;
	}
	if ( $q->is_home() || $q->is_feed() || $q->is_search() || $q->is_archive() || ! $q->is_main_query() ) {
		if ( $cat ) {
			$q->set( 'category__not_in', array_merge( (array) $q->get( 'category__not_in' ), array( $cat ) ) );
		}
		if ( $q->is_search() ) {
			$q->set( 'post__not_in', array_merge( (array) $q->get( 'post__not_in' ), array_filter( array( DAAN_KF_PAGE, DAAN_KF_PRODUCT, daan_kf_terms_id() ) ) ) );
		}
	}
}, 20 );

foreach ( array( 'get_previous_post_excluded_terms', 'get_next_post_excluded_terms' ) as $daan_kf_hook ) {
	add_filter( $daan_kf_hook, function ( $ex ) {
		$cat = daan_kf_theme_on() ? daan_kf_cat_id() : 0;
		if ( ! $cat || ( is_singular( 'post' ) && has_category( $cat, get_queried_object_id() ) ) ) {
			return $ex;
		}
		$ex = is_array( $ex ) ? $ex : array_filter( array_map( 'intval', explode( ',', (string) $ex ) ) );
		$ex[] = $cat;
		return $ex;
	} );
}

// The Kaffarah category archive and search results are not for Google.
add_filter( 'wp_robots', function ( $r ) {
	if ( daan_kf_theme_on() && ( is_search() || is_category( DAAN_KF_CAT ) ) ) {
		$r['noindex'] = true;
		$r['follow']  = true;
		unset( $r['index'] );
	}
	return $r;
}, 99 );
add_filter( 'rank_math/frontend/robots', function ( $r ) {
	if ( daan_kf_theme_on() && ( is_search() || is_category( DAAN_KF_CAT ) ) ) {
		$r['index']  = 'noindex';
		$r['follow'] = 'follow';
	}
	return $r;
}, 99 );

/* ---- Site search ---- */

function daan_kf_norm( $s ) {
	$s = mb_strtolower( wp_strip_all_tags( (string) $s ), 'UTF-8' );
	if ( class_exists( 'Normalizer' ) ) {
		$s = (string) Normalizer::normalize( $s, Normalizer::FORM_D );
	}
	$s = preg_replace( '/[\x{0300}-\x{036F}\x{064B}-\x{065F}\x{0670}\x{093C}\x{0951}-\x{0954}\x{0640}]/u', '', $s ); // accents, harakat, nukta, tatweel
	$s = preg_replace( '/[\s\-_]+/u', ' ', $s );
	return trim( (string) $s );
}

/** docs/drafts/d093-kaffarah/search-keywords.md (fidya not included; bare Arabic قسم only with توڑ/کفارہ/یمین). */
function daan_kf_search_words() {
	return array(
		'kaffara', 'kaffarah', 'kafara', 'kafarah', 'kaffaara', 'kaffaarah', 'kafaara', 'kafaarah', 'kaffra', 'kafra', 'kafarra', 'kaffaraa', 'kufara', 'kuffara', 'kuffarah', 'kafarat', 'kaffarat', 'kaffaraat', 'kaffaratul', 'kaffarat-ul-yameen', 'kaffaratul yamin', 'kaffara e qasam', 'kaffara-e-qasam', 'kafara qasam', 'kaffaro', 'kaffare', 'kafare',
		'qasam', 'kasam', 'qassam', 'kassam', 'qasm', 'kasm', 'qusam', 'kasme', 'kasmen', 'qasmein', 'kasam todna', 'kasam todne', 'kasam tod di', 'qasam torna', 'qasam torne', 'qasam tod', 'qasam toot', 'jhoothi kasam', 'jhooti qasam', 'quran ki kasam', 'quran ki qasam',
		'yamin', 'yameen', 'yemin', 'kaffarat al yamin',
		'oath expiation', 'expiation', 'expiate', 'broken oath', 'breaking oath', 'break an oath', 'break oath', 'broke my oath', 'oath kaffara', 'swear and break', 'broken promise to allah',
		'कफ़्फ़ारा', 'कफ्फारा', 'कफारा', 'कफ़ारा', 'कफ़्फ़ारह', 'कफारह', 'कफ़्फ़ारे', 'कफारे', 'कसम', 'क़सम', 'कसम तोड़', 'क़सम तोड़', 'कसम का कफारा', 'झूठी कसम',
		'کفارہ', 'کفارا', 'کفارے', 'کفارة', 'كفارة', 'كفارة اليمين', 'قسم توڑ', 'قسم کا کفارہ', 'یمین', 'اليمين',
		'কাফফারা', 'কাফারা', 'কসম', 'કફ્ફારા', 'કફારા', 'કસમ', 'കഫാറത്ത്', 'കഫാറ', 'kaffarath', 'kafarath', 'கஃப்பாரா', 'ಕಫಾರಾ', 'కఫ్ఫారా',
	);
}

function daan_kf_search_match( $q ) {
	$h = daan_kf_norm( $q );
	if ( '' === $h ) {
		return false;
	}
	$hs = str_replace( ' ', '', $h );
	foreach ( daan_kf_search_words() as $w ) {
		$w = daan_kf_norm( $w );
		if ( '' !== $w && ( false !== mb_strpos( $h, $w ) || false !== mb_strpos( $hs, str_replace( ' ', '', $w ) ) ) ) {
			return true;
		}
	}
	return false;
}

add_action( 'template_redirect', function () {
	if ( ! is_search() || is_admin() || ! daan_kf_theme_on() ) {
		return;
	}
	if ( daan_kf_search_match( get_search_query( false ) ) ) {
		update_option( 'daan_kf_search_hits', (int) get_option( 'daan_kf_search_hits', 0 ) + 1, false );
		wp_safe_redirect( home_url( '/kaffarah/' ), 302 );
		exit;
	}
}, 1 );

// The header's search icon opens a small search field; on mobile the field sits at the top of the menu.
add_action( 'wp_footer', function () {
	if ( ! daan_kf_theme_on() || ( daan_kf_view() && ! daan_kf_look_v2() ) ) {
		return;
	}
	$action = esc_url( home_url( '/' ) );
	?>
	<style>.daan-search{display:none;background:#fff;border-bottom:1px solid #E2E8F0;padding:10px 16px}.daan-search.open{display:block}.daan-search form,.daan-msearch form{display:flex;gap:8px;max-width:640px;margin:0 auto}.daan-search input,.daan-msearch input{flex:1;min-width:0;border:2px solid #CBD5E1;border-radius:8px;padding:8px 10px;font-size:16px}.daan-search button,.daan-msearch button{border:0;border-radius:8px;background:#C2410C;color:#fff;font-weight:700;padding:8px 14px}.daan-msearch{padding:12px 16px 4px}</style>
	<script>(function(){var f='<form role="search" method="get" action="<?php echo $action; // phpcs:ignore ?>"><label class="screen-reader-text" for="IDX">Search</label><input id="IDX" type="search" name="s" placeholder="Search" autocomplete="off"><button type="submit">Search</button></form>';
	var h=document.getElementById('masthead');if(!h){return;}var d=document.createElement('div');d.className='daan-search';d.innerHTML=f.replace(/IDX/g,'daan-s');h.appendChild(d);
	var b=h.querySelector('.search-btn');if(b){b.setAttribute('aria-expanded','false');b.addEventListener('click',function(){var o=d.classList.toggle('open');b.setAttribute('aria-expanded',o?'true':'false');if(o){d.querySelector('input').focus();}});}
	var m=document.querySelector('.mobile-nav-inner');if(m){var x=document.createElement('div');x.className='daan-msearch';x.innerHTML=f.replace(/IDX/g,'daan-ms');m.parentNode.insertBefore(x,m);}})();</script>
	<?php
}, 30 );

// The kaffarah cart holds nothing else: no "Add another donation" link in its added-to-cart message.
add_filter( 'wc_add_to_cart_message_html', function ( $message, $products ) {
	if ( daan_kf_theme_on() && isset( $products[ DAAN_KF_PRODUCT ] ) ) {
		$message = preg_replace( '#<a\b[^>]*class="[^"]*wc-forward[^"]*"[^>]*>.*?</a>#is', '', $message );
	}
	return $message;
}, 20, 2 );
