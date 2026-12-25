<?php
/**
 * D-047 Daily guard (READ-ONLY). Scans user-facing text for:
 * foreign-donation / SENSITIVE words, country names, not-running programmes shown as running (D-045),
 * known false figures, 80G/12A claims, Islamic words outside the Ramadan/kaffarah pages (D-100), kitchen linked to Ramadan (D-101), donor-facing shop words (PREFERRED_WORDS).
 * Clean -> silent. New hits -> mail to DAAN_OT_ALERT_TO (same address as cron heartbeat); unchanged hits -> at most one mail in 7 days. Log line on every run.
 * Never writes to posts/options except its own options (daan_guard_last, daan_guard_mailed). Runs daily via WP-Cron (server cron hits wp-cron).
 * Manual run: wp eval 'print_r( daan_guard_run( false ) );'
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;

/** Rules: label => [ hit regex, sentence-level allow regex (if sentence matches this, it is not a hit) ]. */
function daan_guard_rules() {
	$neg = '/\b(not|no|never|only|cannot|can\'t|don\'t|does not|do not|india-only|without)\b/i';
	$countries = 'Afghanistan|Australia|Bahrain|Bangladesh|Canada|China|Egypt|England|France|Germany|Indonesia|Iran|Iraq|Ireland|Italy|Japan|Jordan|Kenya|Kuwait|Malaysia|Maldives|Mauritius|Nepal|Netherlands|New Zealand|Nigeria|Oman|Pakistan|Qatar|Russia|Saudi|Singapore|South Africa|Sri Lanka|Sudan|Syria|Turkey|Emirates|United Kingdom|Britain|United States|America|Yemen|Europe|Middle East|Dubai|Abu Dhabi|Sharjah|Riyadh|Jeddah|Doha|Muscat|London|Birmingham|Manchester|New York|Chicago|Toronto|Sydney|Melbourne|Karachi|Lahore|Dhaka|Istanbul|Cairo|Paris|UAE|USA|U\.S\.A?\.?|U\.K\.';
	return array(
		'sensitive' => array( '/(\bNRIs?\b|non[- ]resident|foreign (donation|donor|contribution|card|currenc|fund)|overseas|international donor|from abroad|outside india|any country|diaspora|\bexpats?\b|\bpay ?pal\b|\bstripe\b|\bdollars?\b|\bdirhams?\b|\briyals?\b|\beuros?\b|\bpounds? sterling\b|£|€|\bgulf\b|videsh|विदेश|बाहर के मुल्क|bahar ke mulk|بیرون ملک|(relatives?|family|friends?|someone) in india (can|could|to|will) (donate|pay|give))/iu', '/(\?[\s.]*$|\b(not|no|never|only|cannot|don\'t|does not|do not|india-only)\b)/i' ),
		'country'   => array( '/\b(' . $countries . ')\b/u', $neg ),
		'planned'   => array( '/(sewing machines? (were |are )?(given|distributed|provided)|we (provide|offer|run|support|give)[^.]{0,40}\b(healthcare|medical (aid|camp|support)|education|scholarship|marriage|orphan|women)|(medical camps?|scholarships?|orphans?) (are|is) (supported|sponsored|provided)|currently (sponsor|support)[^.]{0,30}orphan)/i', '/(planned|future|starting soon|not active|not yet|will )/i' ),
		'figure'    => array( '/(500,000|5,00,000|1,?000 meals a day|two meals a day|fitrana[^.]{0,30}(₹|rs\.? ?)\s?60\b)/iu', '/$^/' ),
		'80g12a'    => array( '/\b(80 ?G|12 ?A)\b/', $neg ),
		'preferred' => array( '/(\bcustomers?\b|\bproduct page\b|\bbuy (a|an|this|now|the kit)\b|\bpurchase (a|an|this|now)\b|\bshop now\b)/i', '/$^/' ),
		// D-048 (owner 2026-12-10): a closed head offered as a way to give to Daan. Denials ("we do not accept Zakat") are fine.
		'd048'      => array( '/(\b(donat\w*|give|giving|pay|paying|send|contribut\w*|calculate and give)\b[^.]{0,50}\b(zakat|zakaat|sadaqah|sadqah|sadqa|fidyah?|fidya|kaffarah?|fitrana|zakat al-fitr)\b|\b(zakat|zakaat|sadaqah|sadqah|sadqa|fidyah?|kaffarah?|fitrana)\b[^.]{0,50}\b(online|by upi|via upi|to daan|with daan|through daan|on this website|donate now)|\b(through|via|with|using)\s+(your\s+)?(zakat|zakaat|sadaqah|sadqah|sadqa|kaffarah?|kaffara|fidyah?|fidya|fitrana)\b)/iu', '/\b(not|no longer|never|do not|does not|don\'t|closed|paused|cannot|general charity|scholar|your own decision|donor\'s own|institution that collects it separately)\b/i' ),
		// D-058 (owner 2026-12-14): bank interest / interest money / sood offered as a way to give. Denials are fine.
		'd058'      => array( '/(\b(donat\w*|give|giving|pay|paying|send|contribut\w*|de sakte|dein|dena)\b[^.]{0,60}\b(bank interest|interest money|sood|riba|byaaj|byaj)\b|\b(bank interest|interest money|sood ka paisa|riba)\b[^.]{0,60}\b(ration kits?|rashan kit|to daan|with daan|through daan|online|by upi|donate)\b|Ration Kit \(Interest Money\))/iu', '/\b(no longer|not|never|do not|does not|don\'t|closed|cannot|nahi|nahin)\b/i' ),
		// D-060 (owner 2026-12-14): silence on religious heads: neither "we accept" nor "no longer accepts" next to a head. Fiqh information is not a hit.
		'd060'      => array( '/\b(no longer accept\w*|do(es)? not accept|not accept\w*|we accept|accepts?|no longer tak\w*|we receive|receives your)\b[^.]{0,50}\b(zakat|sadaqah|sadqah|sadaqa|fitrana|fitra|fidy\w*|fidya|kaffar\w*|bank interest|interest money|sood)\b|\b(zakat|sadaqah|sadqah|sadaqa|fitrana|fitra|fidy\w*|fidya|kaffar\w*|bank interest|interest money|sood)\b[^.]{0,30}\b(is|are) (no longer )?(not )?(accepted|received)\b/iu', '/(?!)/' ),
		// D-051 (owner 2026-12-10): Water / Education / Livelihood shown as running work.
		'd051'      => array( '/(\bwe (provide|offer|run|build|install|dig|support|give|fund)\b[^.]{0,40}\b(clean water|wells?|hand ?pumps?|education|schools?|scholarships?|livelihoods?|sewing machines?)\b|\bwells? (are|were|have been) (built|dug|installed)\b|\b(build|donate|sponsor) a (well|hand ?pump)\b|\byour donation (can|will) build a well\b)/i', '/(planned|future|starting soon|not active|not yet|no longer|closed|will be|when this project)/i' ),
		// D-101 (owner 2026-12-25): the Community Kitchen is never linked to Ramadan; iftar is "around 300 people a day".
		'd101'      => array( '/(\boutside (of )?ramadan\b|\bramadan ke alawa\b|\b200\s?[–-]\s?300\b|\bcommunity kitchen\b[^.]{0,25}\b(is closed|closes|pauses|band rehti)\b)/iu', '/(?!)/' ),
		// D-100 (owner 2026-12-25): secular site. Checked only on live pages outside the Ramadan and kaffarah pages (see daan_guard_run).
		'd100'      => array( '/\b(sadaqah|sadqah?|sadaqa|zakaa?t|kaffar\w*|kaffara|fidy\w*|fitrana|allah|qur[\'’]?an\w*|hadiths?)\b/iu', '/(?!)/' ),
	);
}

/** D-100: sentences that were already on the site when the rule came (owner's list, reports/E-1226-M). Not alerts; anything new is. */
function daan_guard_d100_known() {
	return (array) get_option( 'daan_guard_d100_known', array() );
}

/** Phrases that are always fine (history/hadith context, ALLOWED list). */
function daan_guard_allowed( $sentence ) {
	return (bool) preg_match( '/(Makkah|Mecca|Madinah|Madina|Medina|Jerusalem|Salahuddin|Muslims around the world|qurbanieasy|Sahih|Bukhari|Muslim\b|Tirmidhi|Abu Dawud|Nasa\'i|Ibn Majah)/i', $sentence ) && ! preg_match( '/\b(donat|pay|upi|contribut)/i', $sentence );
}

/** D-048/D-051: these posts keep their own old text (closed pages, /ramadan/, closed products); not hits there. */
function daan_guard_band_ids() {
	static $ids = null;
	if ( null === $ids ) {
		global $wpdb;
		$slugs = "'zakat','zakat-calculator','zakat-al-fitr','fitrana','fidya','kaffarah','fidya-and-kaffara','fidyah-kaffarah','sadaqah','sadaqah-jariyah','sadqah','fitrana-ration-kit','eid-gifts','water','education-aid','ramadan','bank-interest','ration-kit-interest-money','sood-ka-paisa-kahan-de-bank-interest-ration-kit'"; // D-058: bank interest pages
		$ids   = array_map( 'intval', $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type IN ('page','product','post') AND ( post_name IN ($slugs) OR ( post_type='post' AND post_title REGEXP 'zakat|sadaq|sadqa|fidy|fidya|kaffar|fitra|eid gift' ) )" ) );
	}
	return $ids;
}

/** An image used only on closed pages/products (featured image or in their content), never on a kept page: its alt text is closed-page text. Unused images are still checked. */
function daan_guard_band_only_image( $att_id ) {
	global $wpdb;
	$file = (string) get_post_meta( $att_id, '_wp_attached_file', true );
	$base = '' !== $file ? preg_replace( '/\.[a-z0-9]+$/i', '', basename( $file ) ) : '';
	$used = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key='_thumbnail_id' AND meta_value=%s", (string) $att_id ) ) );
	$like = '%' . $wpdb->esc_like( 'wp-image-' . $att_id ) . '%';
	$sql  = "SELECT ID FROM {$wpdb->posts} WHERE post_status='publish' AND post_type IN ('post','page','product') AND ( post_content LIKE %s" . ( '' !== $base ? ' OR post_content LIKE %s' : '' ) . ' )';
	$used = array_merge( $used, array_map( 'intval', $wpdb->get_col( '' !== $base ? $wpdb->prepare( $sql, $like, '%' . $wpdb->esc_like( $base ) . '%' ) : $wpdb->prepare( $sql, $like ) ) ) );
	return ! empty( $used ) && ! array_diff( array_unique( $used ), daan_guard_band_ids() );
}

/** Donor mail wording (owner 2026-12-10, D-048-M). Checked only in mail code, never in posts (hadith text stays). */
function daan_guard_mail_regex() {
	return '/(alhamdu ?lillah|insha.?allah|in sha.?allah|may allah accept|by the grace of allah|jazak.?allah|may allah reward|ameen)/i';
}

/** "two meals a day" about a local dhaba, not about us (owner, 2026-12-21): the phrase is masked (same length), the rest of the sentence is still checked. */
function daan_guard_figure_text( $sentence ) {
	if ( ! preg_match( '/\bdhabas?\b/iu', $sentence ) || preg_match( '/\b(we|ours?|us|daan|community kitchens?)\b/iu', $sentence ) ) {
		return $sentence;
	}
	return preg_replace( '/two meals a day/iu', '----------------', $sentence );
}

/** Scan one text. Returns list of [rule, word, snippet]. */
function daan_guard_scan_text( $text, $only = null, $skip = array() ) {
	if ( ! is_string( $text ) || '' === trim( $text ) ) {
		return array();
	}
	$text  = preg_replace( '/<\/(p|li|h[1-6]|div|td|th|tr|section|figcaption|blockquote)>|<br\s*\/?>/i', '$0 ', $text ); // blocks must not glue into one sentence
	$plain = html_entity_decode( wp_strip_all_tags( preg_replace( '/<(script|style)[^>]*>.*?<\/\1>/is', ' ', $text ) ), ENT_QUOTES, 'UTF-8' );
	$plain = preg_replace( '/\s+/u', ' ', $plain );
	$out   = array();
	foreach ( preg_split( '/(?<=[.!?।])\s+/u', $plain ) as $s ) {
		foreach ( daan_guard_rules() as $rule => $r ) {
			if ( ( null === $only ? 'd100' === $rule : ! in_array( $rule, $only, true ) ) || in_array( $rule, $skip, true ) ) {
				continue;
			}
			if ( preg_match( $r[0], 'figure' === $rule ? daan_guard_figure_text( $s ) : $s, $m ) && ! preg_match( $r[1], $s ) && ( 'd100' === $rule || ! daan_guard_allowed( $s ) ) ) {
				$out[] = array( $rule, $m[0], mb_substr( $s, 0, 160 ) );
			}
		}
	}
	return $out;
}

/** One hit = place + rule + word + sentence (as shown in the mail). */
function daan_guard_hit_key( $h ) {
	return md5( $h[0] . '|' . $h[1] . '|' . $h[2] . '|' . $h[3] );
}

/** Mails when a hit was not in the last mail, or 7 days after the last mail. Remembered only when the mail really went. True = sent. */
function daan_guard_mail( $hits, $now ) {
	if ( ! $hits || ! defined( 'DAAN_OT_ALERT_TO' ) ) {
		return false;
	}
	$last = (array) get_option( 'daan_guard_mailed', array() );
	$seen = (array) ( $last['hits'] ?? array() );
	$new  = array();
	$old  = array();
	foreach ( $hits as $h ) {
		if ( in_array( daan_guard_hit_key( $h ), $seen, true ) ) {
			$old[] = $h;
		} else {
			$new[] = $h;
		}
	}
	// One hour less than 7 days: the daily cron never starts at exactly the same second.
	if ( ! $new && $now - (int) ( $last['time'] ?? 0 ) < 7 * DAY_IN_SECONDS - HOUR_IN_SECONDS ) {
		return false;
	}
	$rows = '';
	foreach ( array_slice( array_merge( $new, $old ), 0, 100 ) as $h ) { // new ones first
		$rows .= '<tr><td>' . esc_html( $h[0] ) . '</td><td>' . esc_html( $h[1] ) . '</td><td><b>' . esc_html( $h[2] ) . '</b></td><td>' . esc_html( $h[3] ) . '</td></tr>';
	}
	$ok = wp_mail( DAAN_OT_ALERT_TO, 'Daan guard: ' . count( $hits ) . ' text hit(s) to check – daanfoundation.in', '<p style="font-family:Arial,sans-serif">Daily read-only scan found text that breaks site rules (India-only D-046, Future Projects D-045, figures, 80G, donor words). Nothing was changed. New since the last mail: ' . count( $new ) . '.</p><table border="1" cellpadding="4" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:13px"><tr><th>Where</th><th>Rule</th><th>Word</th><th>Sentence</th></tr>' . $rows . '</table>', array( 'Content-Type: text/html; charset=UTF-8' ) );
	if ( $ok ) {
		update_option( 'daan_guard_mailed', array( 'time' => $now, 'hits' => array_map( 'daan_guard_hit_key', $hits ) ), false );
	}
	return (bool) $ok;
}

/** Full read-only run. $send = mail (new hits, or 7 days after the last mail). Returns array of hits. */
function daan_guard_run( $send = true ) {
	global $wpdb;
	$hits = array();
	$band = daan_guard_band_ids();
	$add  = function ( $where, $text, $skip = array(), $only = null ) use ( &$hits ) {
		foreach ( daan_guard_scan_text( $text, $only, $skip ) as $h ) {
			$hits[] = array_merge( array( $where ), $h );
		}
	};
	// D-093 (owner 2026-12-25): Kaffarah (Qasam) is open again. Only on its own pages (/kaffarah/ 6790, /kaffarah-terms/,
	// product 6812, posts in category kaffarah-articles) the closed-cause rules (d048/d060) are skipped. Live home, /donate/,
	// header, footer and checkout are still scanned below and still alert on any kaffarah word.
	$kf_ids = array_map( 'intval', array_merge( array( 6790, 6812 ), (array) $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_name='kaffarah-terms' AND post_type='page'" ), (array) $wpdb->get_col( "SELECT r.object_id FROM {$wpdb->term_relationships} r JOIN {$wpdb->term_taxonomy} x ON x.term_taxonomy_id=r.term_taxonomy_id JOIN {$wpdb->terms} t ON t.term_id=x.term_id WHERE x.taxonomy='category' AND t.slug='kaffarah-articles'" ) ) );
	$posts = $wpdb->get_results( "SELECT ID, post_name, post_type, post_status, post_title, post_excerpt, post_content FROM {$wpdb->posts} WHERE post_type IN ('post','page','product','wp_block','nav_menu_item') AND post_status IN ('publish','draft','pending','private','future')" );
	foreach ( $posts as $p ) {
		$w  = $p->post_type . ':' . $p->ID . ( 'publish' === $p->post_status ? '' : '(' . $p->post_status . ')' );
		$sk = in_array( (int) $p->ID, $band, true ) ? array( 'd048', 'd051', 'd058' ) : array();
		$sk = in_array( (int) $p->ID, $kf_ids, true ) ? array_merge( $sk, array( 'd048', 'd060' ) ) : $sk;
		$sk = 'terms-conditions' === $p->post_name ? array_merge( $sk, array( 'd101' ) ) : $sk; // Terms: the owner's legal text (D-101 item 16)
		$add( $w . ' title', $p->post_title, $sk );
		$add( $w . ' excerpt', $p->post_excerpt, $sk );
		$add( $w . ' content', $p->post_content, $sk );
	}
	$keys = "'rank_math_title','rank_math_description','rank_math_facebook_title','rank_math_facebook_description','rank_math_twitter_title','rank_math_twitter_description','_wp_attachment_image_alt'";
	foreach ( $wpdb->get_results( "SELECT m.post_id, m.meta_key, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID=m.post_id WHERE m.meta_key IN ($keys) AND p.post_status NOT IN ('trash','auto-draft')" ) as $r ) {
		$fk = 6812 === (int) $r->post_id ? array( 'd060' ) : array(); // D-073: this one page keeps its own old text.
		$sk = ( in_array( (int) $r->post_id, $band, true ) || ( '_wp_attachment_image_alt' === $r->meta_key && daan_guard_band_only_image( (int) $r->post_id ) ) ) ? array( 'd048', 'd051', 'd058' ) : array();
		$kf = in_array( (int) $r->post_id, $kf_ids, true ) ? array( 'd048', 'd060' ) : array(); // D-093
		$add( 'meta:' . $r->post_id . ' ' . $r->meta_key, $r->meta_value, array_merge( $sk, $fk, $kf ) );
	}
	foreach ( $wpdb->get_results( "SELECT t.term_id, t.name, x.description FROM {$wpdb->terms} t JOIN {$wpdb->term_taxonomy} x ON x.term_id=t.term_id" ) as $t ) {
		$add( 'term:' . $t->term_id, $t->name . '. ' . $t->description );
	}
	foreach ( array( 'blogname', 'blogdescription', 'woocommerce_email_footer_text', 'woocommerce_demo_store_notice', 'woocommerce_checkout_privacy_policy_text' ) as $o ) {
		$add( 'option:' . $o, (string) get_option( $o ) );
	}
	foreach ( (array) glob( get_template_directory() . '/{*.php,inc/*.php,template-parts/*.php}', GLOB_BRACE ) as $f ) {
		if ( false !== strpos( $f, 'd047-guard.php' ) ) {
			continue;
		}
		$strs = array();
		foreach ( token_get_all( file_get_contents( $f ) ) as $tk ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			if ( is_array( $tk ) && in_array( $tk[0], array( T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE, T_INLINE_HTML ), true ) && false !== strpos( $tk[1], ' ' ) ) {
				$strs[] = trim( $tk[1], '\'"' );
			}
		}
		// Theme strings also hold the closed pages' own data, so D-048/D-051 are checked on live pages below.
		$add( 'theme:' . str_replace( get_template_directory() . '/', '', $f ), implode( '. ', $strs ), in_array( basename( $f ), array( 'fk-page.php', 'e1226g.php', 'e1226h.php', 'e1226i.php' ), true ) ? array( 'd048', 'd051', 'd058', 'd060' ) : array( 'd048', 'd051', 'd058' ) ); // D-073
	}
	// D-048-M: donor mail code (plugin, mu-plugin, theme mail templates/snippets).
	$mail_files = array_merge(
		(array) glob( WP_PLUGIN_DIR . '/daan-order-tools/*.php' ),
		(array) glob( WP_PLUGIN_DIR . '/upi-qr-payment/*.php' ),
		(array) glob( WPMU_PLUGIN_DIR . '/daan-email-layout.php' ),
		(array) glob( get_template_directory() . '/woocommerce/emails/*.php' ),
		array( get_template_directory() . '/inc/snippets.php', get_template_directory() . '/inc/payment-instructions.php', get_template_directory() . '/inc/mail-reliability.php' )
	);
	foreach ( array_filter( $mail_files, 'is_file' ) as $f ) {
		if ( 'kaffarah.php' === basename( $f ) ) {
			continue; // D-093b: owner-approved kaffarah mail ("Allah qubool farmaye" / "May Allah accept it")
		}
		if ( preg_match_all( '/.{0,50}' . trim( daan_guard_mail_regex(), '/i' ) . '.{0,50}/i', file_get_contents( $f ), $mm ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			foreach ( array_unique( $mm[0] ) as $x ) {
				$hits[] = array( 'mail:' . basename( $f ), 'mail', 'religious wording', trim( $x ) );
			}
		}
	}
	// D-048/D-051 on the live kept pages (theme-rendered text).
	foreach ( array( '/', '/about/', '/donate/', '/faq/', '/community-kitchen/', '/ration-kit-distribution-india/', '/our-work/', '/appeals/', '/winter-appeal/', '/where-most-needed/', '/terms-conditions/', '/privacy-policy/', '/where-we-work/', '/product/ration-kit-donation/', '/product/community-kitchen/', '/product/blanket-daan/', '/product/lihaf-daan/', '/product/where-most-needed/', '/product/donation-general-2/' ) as $path ) {
		$res = wp_remote_get( home_url( $path ) . '?guardp=' . time(), array( 'timeout' => 30 ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			continue;
		}
		$body = preg_replace( '/<(script|style|noscript)[^>]*>.*?<\/\1>/is', ' ', wp_remote_retrieve_body( $res ) );
		$add( 'livepage:' . $path, preg_replace( '/<(header|footer)[^>]*>.*?<\/\1>/is', ' ', $body ), array(), '/terms-conditions/' === $path ? array( 'd048', 'd051', 'd058' ) : array( 'd048', 'd051', 'd058', 'd101' ) );
		// D-100: whole page with header and footer. Terms and privacy (own clauses) and sentences on the owner's list are left out.
		if ( ! in_array( $path, array( '/terms-conditions/', '/privacy-policy/' ), true ) ) {
			$known = daan_guard_d100_known();
			foreach ( daan_guard_scan_text( $body, array( 'd100' ) ) as $h ) {
				if ( ! in_array( md5( $h[2] ), $known, true ) ) {
					$hits[] = array_merge( array( 'livepage:' . $path ), $h );
				}
			}
		}
	}
	// D-048: header, footer, home, /donate/ and checkout must have no closed-cause word or link (live HTML).
	foreach ( array( '/', '/donate/', '/checkout/' ) as $path ) {
		$res = wp_remote_get( home_url( $path ) . '?guard=' . time(), array( 'timeout' => 30 ) );
		if ( is_wp_error( $res ) || 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
			$hits[] = array( 'live:' . $path, 'd048', 'fetch failed', '' );
			continue;
		}
		$body = preg_replace( '/<(script|style|noscript)[^>]*>.*?<\/\1>/is', ' ', wp_remote_retrieve_body( $res ) );
		if ( preg_match_all( '#href=["\'](?:https?://(?:www\.)?daanfoundation\.in)?/(?:zakat|zakat-calculator|zakat-al-fitr|sadaqah|sadaqah-jariyah|fidya|kaffarah|eid-gifts|product/(?:zakat|sadaqah|sadaqah-jariyah|fidyah-kaffarah|fitrana-ration-kit))/?["\']#i', $body, $lm ) ) {
			foreach ( array_unique( $lm[0] ) as $l ) {
				$hits[] = array( 'live:' . $path, 'd048', 'link', $l );
			}
		}
		$vis = preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $body ), ENT_QUOTES, 'UTF-8' ) );
		// Owner 2026-12-09: the "we do not accept Zakat" lines are wanted, not hits.
		$vis = str_ireplace( array_filter( array( defined( 'DAAN_D048_GC_LINE' ) ? DAAN_D048_GC_LINE : '', defined( 'DAAN_D048_RECEIPT_LINE' ) ? DAAN_D048_RECEIPT_LINE : '', defined( 'DAAN_D048_ZAKAT_PAGE_NOTE' ) ? DAAN_D048_ZAKAT_PAGE_NOTE : '' ) ), ' ', $vis );
		if ( preg_match_all( '/.{0,60}\b(zakat|sadaqah|sadqa|fidyah?|kaffarah?|fitrana|eid gifts?)\b.{0,60}/iu', $vis, $wm ) ) {
			foreach ( array_unique( $wm[0] ) as $w ) {
				$hits[] = array( 'live:' . $path, 'd048', 'word', trim( $w ) );
			}
		}
	}
	$hits = array_values( array_unique( $hits, SORT_REGULAR ) );
	$home = preg_replace( '#/domains/.*#', '', ABSPATH );
	$line = gmdate( 'c' ) . ' hits=' . count( $hits ) . ( $hits ? ' ' . implode( '; ', array_map( function ( $h ) { return $h[0] . ' [' . $h[1] . '] ' . $h[2]; }, array_slice( $hits, 0, 30 ) ) ) : '' ) . "\n";
	@file_put_contents( $home . '/daan-guard.log', $line, FILE_APPEND ); // phpcs:ignore
	update_option( 'daan_guard_last', array( 'time' => time(), 'hits' => count( $hits ) ), false );
	if ( $send ) {
		daan_guard_mail( $hits, time() );
	}
	return $hits;
}

add_action( 'daan_guard_daily', 'daan_guard_run' );
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'daan_guard_daily' ) ) {
			// 03:30 IST = 22:00 UTC.
			$t = strtotime( 'today 22:00 UTC' );
			wp_schedule_event( $t > time() ? $t : $t + DAY_IN_SECONDS, 'daily', 'daan_guard_daily' );
		}
	}
);
