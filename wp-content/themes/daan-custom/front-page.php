<?php
/**
 * Front page template — full homepage matching React design
 * Template Name: Homepage
 */

/** D-053a: dots + arrows of the home hero slider (keyboard buttons). */
function daan_hs_controls( $active ) {
	echo '<div class="daan-hs-ctrl">';
	echo '<button type="button" class="daan-hs-prev" aria-label="Previous slide">&#8249;</button>';
	for ( $i = 0; $i < 2; $i++ ) {
		echo '<button type="button" class="daan-hs-dot' . ( $i === $active ? ' is-on' : '' ) . '" data-hs="' . (int) $i . '" aria-label="Show slide ' . ( $i + 1 ) . '"' . ( $i === $active ? ' aria-current="true"' : '' ) . '></button>';
	}
	echo '<button type="button" class="daan-hs-next" aria-label="Next slide">&#8250;</button>';
	echo '</div>';
}

get_header();
?>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- HERO SECTION — responsive image (mobile crop vs desktop banner) -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<?php
// D-048: ration hero all year; Iftar hero only while daan_ramadan_now() (D-043 dates).
// D-053a (owner, 2026-12-14): second slide "Lihaf Daan" only in the winter season (daan_winter_now()). Same markup and classes.
$daan_iftar_price = function_exists( 'daan_menu_price' ) ? daan_menu_price( 'daan_iftar_kit_price', 91 ) : '₹91';
$daan_hs_winter   = function_exists( 'daan_winter_now' ) && daan_winter_now() && function_exists( 'daan_lihaf_price' ) && function_exists( 'daan_blanket_price' );
$daan_hg = daan_hg_on(); // E-1227-G: the hero and the donate box share one wrapper, closed in template-parts/home-g.php
if ( $daan_hg ) {
	echo '<div class="g-hero">';
}
?>
<section class="hero hero-iftar<?php echo ( $daan_hs_winter ? ' daan-hs' : '' ) . ( $daan_hg && ! daan_hg_split() ? ' g-full' : '' ); ?>" aria-labelledby="hero-iftar-title"<?php echo $daan_hs_winter ? ' aria-roledescription="carousel"' : ''; ?>>
    <?php if ( $daan_hs_winter ) : ?><div class="daan-hs-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 2"><?php endif; ?>
    <?php
    if ( ! ( function_exists( 'daan_ramadan_now' ) && daan_ramadan_now() ) ) :
        $daan_kit_price_txt = function_exists( 'daan_menu_price' ) ? daan_menu_price( 'daan_kit_price', 1586 ) : '₹1,586';
        $daan_rp            = function_exists( 'daan_ration_photo' ) ? daan_ration_photo() : array( 'alt' => 'Ration kits packed and ready for distribution' );
        ?>
    <picture class="hero-iftar-media">
        <img class="hero-iftar-img" src="/images/hero-p-ration-warehouse-crop-1200.webp" srcset="/images/hero-p-ration-warehouse-crop-480.webp 480w, /images/hero-p-ration-warehouse-crop-800.webp 800w, /images/hero-p-ration-warehouse-crop-1200.webp 1200w" sizes="<?php echo esc_attr( daan_hero_sizes() ); ?>" width="1200" height="751" fetchpriority="high" alt="<?php echo esc_attr( $daan_rp['alt'] ); ?>">
    </picture>
    <div class="hero-iftar-shade" aria-hidden="true"></div>
    <div class="hero-iftar-text">
        <div class="hero-iftar-inner">
            <h1 id="hero-iftar-title">18 essentials for one family's kitchen.</h1>
            <p class="hero-iftar-sub">Aata, chawal, dal, oil and more, so a family can cook at home tonight. <?php echo esc_html( $daan_kit_price_txt ); ?> gives one full kit.</p>
            <div class="hero-iftar-btns">
                <a class="hero-iftar-btn" href="<?php echo esc_url( home_url( '/product/ration-kit-donation/' ) ); ?>">Donate a Ration Kit (<?php echo esc_html( $daan_kit_price_txt ); ?>)</a>
                <a class="hero-iftar-btn-ghost" href="<?php echo esc_url( home_url( '/community-kitchen/' ) ); ?>">Give a Hot Meal (<?php echo esc_html( daan_menu_price( 'daan_meal_price', 60 ) ); ?>)</a>
            </div>
            <?php echo daan_k_trust_html( 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email', 'color:#fff;' ); // E-1226-P phpcs:ignore WordPress.Security.EscapeOutput ?>
            <?php if ( $daan_hs_winter ) { daan_hs_controls( 0 ); } ?>
        </div>
    </div>
    <?php else : ?>
    <picture class="hero-iftar-media">
        <img class="hero-iftar-img" src="/images/hero-r27-1536.webp" srcset="/images/hero-r27-480.webp 480w, /images/hero-r27-768.webp 768w, /images/hero-r27-1024.webp 1024w, /images/hero-r27-1536.webp 1536w" sizes="<?php echo esc_attr( daan_hero_sizes() ); ?>" width="1536" height="1024" fetchpriority="high" alt="Ramadan 2027: Bringing Smiles Through Free Iftar. A boy holding an iftar kit and a food container from Daan Foundation">
    </picture>
    <div class="hero-iftar-shade" aria-hidden="true"></div>
    <div class="hero-iftar-text">
        <div class="hero-iftar-inner">
            <h1 id="hero-iftar-title">Feed a fasting person this Ramadan</h1>
            <p class="hero-iftar-sub"><?php echo esc_html( $daan_iftar_price ); ?> gives one fasting person a full iftar kit. Around 300 people a day receive iftar from us in Ramadan.</p>
            <div class="hero-iftar-btns">
                <a class="hero-iftar-btn" href="<?php echo esc_url( home_url( '/product/ramadan-iftar/' ) ); ?>">Donate Iftar Kit (<?php echo esc_html( $daan_iftar_price ); ?>)</a>
                <a class="hero-iftar-btn-ghost" href="<?php echo esc_url( home_url( '/donate/' ) ); ?>">Other ways to give</a>
            </div>
            <?php echo daan_k_trust_html( 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email', 'color:#fff;' ); // E-1226-P phpcs:ignore WordPress.Security.EscapeOutput ?>
            <?php if ( $daan_hs_winter ) { daan_hs_controls( 0 ); } ?>
        </div>
    </div>
    <?php endif; ?>
    <?php if ( $daan_hs_winter ) : ?></div>
    <div class="daan-hs-slide" role="group" aria-roledescription="slide" aria-label="2 of 2" hidden>
    <picture class="hero-iftar-media"><?php /* D-066: lihaf distribution photo (owner, 2026-12-16; /images/lihaf-distribution-hero-*). Hidden slide: lazy, so slide 1 stays the LCP. */ ?>
        <img class="hero-iftar-img" src="/images/lihaf-distribution-hero-1024.webp" srcset="/images/lihaf-distribution-hero-600.webp 600w, /images/lihaf-distribution-hero-1024.webp 1024w, /images/lihaf-distribution-hero-1600.webp 1600w" sizes="<?php echo esc_attr( daan_hero_sizes() ); ?>" width="1600" height="1200" loading="lazy" decoding="async" alt="Lihaf (quilt) distributed by Daan Foundation, December 2026 — Winter Relief standee">
    </picture>
    <div class="hero-iftar-shade" aria-hidden="true"></div>
    <div class="hero-iftar-text">
        <div class="hero-iftar-inner">
            <p class="daan-hs-title">Winter Relief: a warm blanket or a lihaf this winter.</p>
            <p class="hero-iftar-sub">A blanket for a person in need · A cotton lihaf for harsh cold</p>
            <div class="hero-iftar-btns"><?php /* D-057: blanket + lihaf */ ?>
                <a class="hero-iftar-btn" href="<?php echo esc_url( home_url( '/product/blanket-daan/' ) ); ?>">Donate a Blanket (<?php echo esc_html( daan_menu_price( 'daan_blanket_price', 450 ) ); ?>)</a>
                <a class="hero-iftar-btn-ghost" href="<?php echo esc_url( home_url( '/product/lihaf-daan/' ) ); ?>">Donate a Lihaf (<?php echo esc_html( daan_menu_price( 'daan_lihaf_price', 1000 ) ); ?>)</a>
            </div>
            <?php echo daan_k_trust_html( 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email', 'color:#fff;' ); // E-1226-P phpcs:ignore WordPress.Security.EscapeOutput ?>
            <?php daan_hs_controls( 1 ); ?>
        </div>
    </div>
    </div>
    <?php endif; ?>
</section>
<?php if ( $daan_hs_winter ) : ?>
<style>
.daan-hs .daan-hs-slide{display:contents}.daan-hs .daan-hs-slide[hidden]{display:none}
.daan-hs .daan-hs-title{color:#fff;font-size:1.75rem;line-height:1.15;font-weight:800;margin:0 0 10px;letter-spacing:-.01em}
@media (min-width:640px){.daan-hs .daan-hs-title{font-size:2.25rem}}@media (min-width:1024px){.daan-hs .daan-hs-title{font-size:2.5rem}}@media (min-width:1280px){.daan-hs .daan-hs-title{font-size:3rem}}
.daan-hs .daan-hs-panel{aspect-ratio:1536/1024;background:linear-gradient(135deg,#1E40AF,#312E81);display:flex;align-items:center;justify-content:center}.daan-hs-panel span{color:#fff;font-weight:800;font-size:clamp(2rem,7vw,4.5rem);opacity:.92}
.daan-hs-ctrl{display:flex;align-items:center;gap:10px;margin-top:20px}
.daan-hs-ctrl button{border:2px solid rgba(255,255,255,.85);background:transparent;color:#fff;cursor:pointer;padding:0}
.daan-hs-prev,.daan-hs-next{width:44px;height:44px;border-radius:9999px;font-size:1.5rem;line-height:1}
.daan-hs-dot{width:14px;height:14px;border-radius:9999px}
.daan-hs-dot.is-on{background:#fff}
.daan-hs-ctrl button:focus-visible{outline:3px solid #FDBA74;outline-offset:2px}
</style>
<script>
(function(){var r=document.querySelector('.daan-hs');if(!r)return;var sl=r.querySelectorAll('.daan-hs-slide'),n=sl.length,c=0,t=null,hold=false;
var still=window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function show(i){c=(i+n)%n;for(var k=0;k<n;k++){sl[k].hidden=(k!==c);sl[k].classList.toggle('is-active',k===c);}
r.querySelectorAll('.daan-hs-dot').forEach(function(d){var on=+d.getAttribute('data-hs')===c;d.classList.toggle('is-on',on);if(on)d.setAttribute('aria-current','true');else d.removeAttribute('aria-current');});}
function stop(){if(t){clearInterval(t);t=null;}}function go(){stop();if(!still&&!hold&&armed)t=setInterval(function(){show(c+1);},6000);}
r.addEventListener('click',function(e){var b=e.target.closest('button');if(!b||!r.contains(b))return;
if(b.classList.contains('daan-hs-prev'))show(c-1);else if(b.classList.contains('daan-hs-next'))show(c+1);else if(b.hasAttribute('data-hs'))show(+b.getAttribute('data-hs'));
var f=sl[c].querySelector('.'+b.className.split(' ')[0]+(b.hasAttribute('data-hs')?'[data-hs="'+c+'"]':''));if(f)f.focus();go();});
r.addEventListener('keydown',function(e){if(e.key==='ArrowLeft'){show(c-1);go();}else if(e.key==='ArrowRight'){show(c+1);go();}});
r.addEventListener('mouseenter',function(){hold=true;stop();});r.addEventListener('mouseleave',function(){hold=false;go();});
r.addEventListener('focusin',function(){hold=true;stop();});r.addEventListener('focusout',function(){hold=false;go();});
r.addEventListener('touchstart',function(){hold=true;stop();},{passive:true});
var armed=false;function arm(){if(armed)return;armed=true;['scroll','pointerdown','keydown'].forEach(function(ev){window.removeEventListener(ev,arm);});go();}
/* Auto-slide starts after the first scroll/tap/key, so the first slide stays the page's LCP. */
['scroll','pointerdown','keydown'].forEach(function(ev){window.addEventListener(ev,arm,{passive:true});});})();
</script>
<?php endif; ?>

<?php if ( $daan_hg ) { get_template_part( 'template-parts/home-g' ); get_footer(); return; } // E-1227-G: ten home improvements ?>
<?php if ( function_exists( 'daan_dt_on' ) && daan_dt_on() ) { get_template_part( 'template-parts/home-t' ); get_footer(); return; } // E-1226-T: old look, new content ?>
<?php if ( function_exists( 'daan_design_v2_on' ) && daan_design_v2_on() ) { get_template_part( 'template-parts/home-v2' ); get_footer(); return; } // E-1226-Q: new home; everything below is the old one ?>
<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- DONATION WIDGET + QUICK ACTIONS — side-by-side on desktop (>=1024px) -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<div class="donate-quickactions-row">
<section class="section hero-donate-section">
    <div class="container" style="display:flex;justify-content:center;">
        <div class="donation-widget" data-daan-donate>
            <h2>Make a Donation</h2>
            <p class="widget-sub">Who would you like to help today?</p>

            <div data-daan-free>
            <div class="amount-grid">
                <?php foreach ( array( 500, 1000, 2500, 5000 ) as $amount ) : ?>
                    <button type="button" data-amount="<?php echo $amount; ?>" class="amount-btn <?php echo $amount === 1000 ? 'active' : ''; ?>"
                            onclick="selectAmount(this, <?php echo $amount; ?>)">
                        ₹<?php echo $amount; ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="custom-amount-wrap">
                <span class="currency">₹</span>
                <input type="number" class="custom-amount" aria-label="Other amount" placeholder="Other amount"
                       oninput="clearAmounts(this)">
            </div>
            </div>

            <div class="cause-select">
                <label for="donate-cause">Select a Cause</label>
                <select id="donate-cause">
                    <option value="" selected>Choose a cause</option>
                    <?php echo daan_widget_cause_options(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </select>
            </div>

            <p class="daan-impact" style="margin:0 0 14px;font-size:.8125rem;line-height:1.5;color:#475569;text-align:center;"><?php echo esc_html( daan_k_impact_text() ); // E-1226-K ?></p>
            <button type="button" class="donate-now-btn" onclick="daanWidgetGo(this)">Continue to Donate</button>

            <?php echo daan_k_trust_html( 'Registered Trust · NGO Darpan UP/2024/0462835 · Receipt by email · Since 2020, 100–120 people fed every day. A gift for a named cause is used for that cause (Terms, sections 20.2 and 30). For most donations we mail you again when it has been put to use.', 'text-align:center;margin-top:14px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- QUICK ACTIONS — Choose How to Help -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section quick-actions-section">
    <div class="container">
        <div class="section-header">
            <h2>Choose How to Help</h2>
            <p>Each one tells you what your money becomes.</p>
        </div>

        <div class="quick-actions-grid">
            <?php
            $qa_icons = array(
                'M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2 M7 2v20 M14 2v20h4a2 2 0 002-2V2',
                'M12 2v2 M6.5 12l5.5-5.5 5.5 5.5 M3 21h18 M3 21l4-8 M21 21l-4-8',
                'M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z',
                'M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z M3 6h18 M16 10a4 4 0 01-8 0',
                'M4 2h16a2 2 0 012 2v16a2 2 0 01-2 2H4a2 2 0 01-2-2V4a2 2 0 012-2z M8 6h8 M8 10h8 M8 14h5 M16 14h1 M8 18h8 M16 18h1',
                'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
            );
            // D-048: Ration Kit first; Iftar card only in Ramadan (D-043 dates). Prices from the settings.
            $qa_items = array(
                array( 'Donate Ration Kit', 'For a family that has a stove but little to cook: 18 essentials for ' . daan_menu_price( 'daan_kit_price', 1586 ), '/product/ration-kit-donation/', 'linear-gradient(135deg, #06B6D4, #0D9488)', 3 ),
                array( 'Community Kitchen', 'For anyone who comes hungry in the evening: a full, hot meal for ' . daan_menu_price( 'daan_meal_price', 60 ) . '. We serve 100–120 people every day.', '/community-kitchen/', 'linear-gradient(135deg, #F59E0B, #EA580C)', 0 ),
                array( 'Where Most Needed', 'Not sure? Leave it to our team. They see the need every day.', '/where-most-needed/', 'linear-gradient(135deg, #F97316, #EA580C)', 5 ),
            );
            // D-059 (owner, 2026-12-14): Winter first (in season), then Ration Kit, Community Kitchen ... Iftar last.
            $qa_winter = array( 'Winter Relief', 'For someone facing a cold night: a blanket for ' . daan_menu_price( 'daan_blanket_price', 450 ) . ', or a thick cotton lihaf for ' . daan_menu_price( 'daan_lihaf_price', 1000 ), '/winter-appeal/', 'linear-gradient(135deg, #3B82F6, #4F46E5)', 1 );
            if ( function_exists( 'daan_winter_now' ) && daan_winter_now() ) {
                array_unshift( $qa_items, $qa_winter );
            } else {
                $qa_items[] = $qa_winter;
            }
            if ( function_exists( 'daan_ramadan_now' ) && daan_ramadan_now() ) {
                $qa_items[] = array( 'Ramadan Iftar Appeal', 'Iftar meals for those fasting in need', '/ramadan/', 'linear-gradient(135deg, #F43F5E, #E11D48)', 2 );
            }
            foreach ( $qa_items as $qa ) : ?>
                <a href="<?php echo esc_url( home_url( $qa[2] ) ); ?>" class="qa-card">
                    <div class="qa-icon" style="background: <?php echo $qa[3]; ?>">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $qa_icons[$qa[4]]; ?>" />
                        </svg>
                    </div>
                    <h3><?php echo esc_html( $qa[0] ); ?></h3>
                    <p><?php echo esc_html( $qa[1] ); ?></p>
                    <div class="qa-arrow">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div><!-- /.donate-quickactions-row -->

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- CURRENT CAMPAIGNS -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section section-alt">
    <div class="container">
        <div class="header-with-link">
            <div>
                <h2 class="h2" style="margin-bottom:0.5rem">What We Are Doing Now</h2>
                <p class="text-slate-600">This is the work your money reaches today, with its real price.</p>
            </div>
            <a href="<?php echo esc_url( home_url( '/appeals/' ) ); ?>" class="view-all">
                View All Campaigns
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        <div class="campaign-grid daan-campaigns">
            <?php
            // Owner, 2026-11-23 (D-037): only true facts; no raised/goal amounts or progress bars. Rates from the settings.
            $fk_paused = function_exists( 'daan_fk_hold_on' ) && daan_fk_hold_on();
            // D-048: Zakat and Fidyah cards removed; Ration Kit first, Winter Relief up.
            $campaigns = array(
                array( 'Ration Kit', daan_menu_price( 'daan_kit_price', 1586 ) . ' per kit · 18 essential items for a family', '/images/hero-p-ration-warehouse-crop.webp', '/ration-kit-distribution-india/', '/product/ration-kit-donation/', 'Give a Ration Kit' ),
                array( 'Community Kitchen', '100–120 people every day · ' . daan_menu_price( 'daan_meal_price', 60 ) . ' a meal', '/images/hero-p-ck-serving.webp', '/community-kitchen/', '/product/community-kitchen/', 'Give a Hot Meal' ),
                array( 'Ramadan Iftar', 'Around 300 people a day in Ramadan · ' . daan_menu_price( 'daan_iftar_kit_price', 91 ) . ' a kit', '/images/iftaar-distribution.jpg', '/ramadan/', '/product/ramadan-iftar/', 'Give an Iftar Kit' ),
            );
            // D-059: Winter first in season (blanket + lihaf), otherwise before Iftar; Iftar always last.
            $c_winter = array( 'Winter Relief', 'A blanket (' . daan_menu_price( 'daan_blanket_price', 450 ) . ') or a lihaf (' . daan_menu_price( 'daan_lihaf_price', 1000 ) . ') for people in the cold', '/images/hero-p-lihaf-man.webp', '/winter-appeal/', '/winter-appeal/', 'Give a Blanket or Lihaf' );
            if ( function_exists( 'daan_winter_now' ) && daan_winter_now() ) {
                array_unshift( $campaigns, $c_winter );
            } else {
                array_splice( $campaigns, count( $campaigns ) - 1, 0, array( $c_winter ) );
            }
            foreach ( $campaigns as $c ) : ?>
                <div class="campaign-card">
                    <a href="<?php echo esc_url( home_url( $c[3] ) ); ?>" class="campaign-image-wrap" tabindex="-1" aria-hidden="true">
                        <?php $c_set = function_exists( 'daan_hero_srcset' ) ? daan_hero_srcset( $c[2] ) : ''; ?>
                        <img src="<?php echo esc_url( $c_set ? str_replace( '.webp', '-640.webp', $c[2] ) : $c[2] ); ?>"<?php if ( $c_set ) : ?> srcset="<?php echo esc_attr( $c_set ); ?>" sizes="(min-width: 1024px) 400px, (min-width: 640px) 50vw, calc(100vw - 32px)"<?php endif; ?> alt="<?php echo esc_attr( false !== strpos( $c[2], 'lihaf-man' ) ? 'Lihaf distribution by Daan Foundation, December 2026' : ( false !== strpos( $c[2], 'ck-serving' ) ? 'Hot rice being served from the pot at Daan Foundation\'s Community Kitchen, December 2026' : ( $c_set && function_exists( 'daan_ration_photo' ) ? daan_ration_photo()['alt'] : '' ) ) ); ?>" loading="lazy" decoding="async">
                    </a>
                    <div class="campaign-body">
                        <h3><a href="<?php echo esc_url( home_url( $c[3] ) ); ?>"><?php echo esc_html( $c[0] ); ?></a></h3>
                        <p><?php echo esc_html( $c[1] ); ?></p>
                        <a href="<?php echo esc_url( home_url( $c[4] ) ); ?>" class="campaign-donate-btn"><?php echo esc_html( $c[5] ); ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-slate-600" style="margin:16px 0 0;text-align:center;"><?php echo esc_html( DAAN_EP_MAIL ); // E-1226-P ?></p>

        <div class="view-all-mobile">
            <a href="<?php echo esc_url( home_url( '/appeals/' ) ); ?>">
                View All Campaigns
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- IMPACT STATS -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section section-dark">
    <div class="container">
        <div class="section-header">
            <h2 style="color:#fff">What We Can Count</h2>
            <p style="color:#94A3B8">We are a small trust, so we show only the numbers we can stand behind.</p>
        </div>

        <div class="impact-grid">
            <?php
            $stat_icons = array(
                'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z',
                'M21 8l-9-5-9 5v8l9 5 9-5V8z M3 8l9 5 9-5 M12 13v8',
                'M12 2v4 M12 6l-3 3 M12 6l3 3 M4.93 4.93l1.41 1.41 M2 12h4 M18 12h4 M4.93 19.07l1.41-1.41 M17.66 17.66l1.41 1.41 M12 20v2',
                'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 3a4 4 0 100 8 4 4 0 000-8z M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75',
            );
            $stats = array(
                array( '100–120', 'People Fed Every Day', 'One hot evening meal each, at our Community Kitchen in Amroha, since 2020. One meal is ' . daan_menu_price( 'daan_meal_price', 60 ) . '.', '/images/hero-p-ck-handover-640.webp', 0, 'A food packet being handed over at Daan Foundation\'s Community Kitchen, December 2026' ),
                array( 'Around 300', 'Iftar Every Day in Ramadan', 'People a day who receive an iftar kit from us in Ramadan', '/images/iftaar-distribution.jpg', 1 ),
                array( '6+', 'Years of Experience', 'We began in 2020 and have kept going', '/images/hero-p-ration-warehouse-crop-640.webp', 2 ),
                array( '12–15', 'Years of Team Experience', 'The trust is young. The people who run it are not new to this work.', '/images/aid-distribution-elderly.jpg', 3 ),
            );
            foreach ( $stats as $s ) : ?>
                <div class="impact-card">
                    <div class="impact-card-bg">
                        <img src="<?php echo esc_url( $s[3] ); ?>" alt="<?php echo esc_attr( $s[5] ?? $s[1] ); ?>" loading="lazy">
                        <div class="overlay"></div>
                    </div>
                    <div class="impact-card-content">
                        <div class="impact-card-icon">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo $stat_icons[$s[4]]; ?>" />
                            </svg>
                        </div>
                        <div class="impact-card-number"><?php echo $s[0]; ?></div>
                        <div class="impact-card-label"><?php echo esc_html( $s[1] ); ?></div>
                        <p class="impact-card-desc"><?php echo esc_html( $s[2] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p style="margin:24px 0 0;text-align:center;"><a href="<?php echo esc_url( home_url( '/our-work/' ) ); ?>" style="display:inline-block;border-radius:9999px;background:#fff;color:#C2410C;padding:12px 28px;font-weight:700;">See Our Work</a></p>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- EMERGENCY APPEAL — D-059: Winter Relief (in season) + Ration Kit only -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<?php $daan_rk = function_exists( 'daan_ration_appeal' ) ? daan_ration_appeal() : null; ?>
<section class="section daan-emergency" style="padding-top:2rem;padding-bottom:2rem;">
    <div class="container">
        <div style="display:flex;align-items:baseline;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:1rem;">
            <h2 class="h2" style="margin:0;">Current Appeals</h2>
            <a href="<?php echo esc_url( home_url( '/appeals/' ) ); ?>" style="font-weight:700;color:#C2410C;text-decoration:none;">View all appeals →</a>
        </div>
        <div class="daan-emergency-grid">
            <?php if ( function_exists( 'daan_winter_now' ) && daan_winter_now() && function_exists( 'daan_blanket_price' ) ) : // D-059: Winter Relief first, in season only ?>
            <div class="daan-emergency-card">
                <img src="/images/hero-p-lihaf-standee-640.webp" srcset="<?php echo esc_attr( daan_hero_srcset( '/images/hero-p-lihaf-standee.webp' ) ); ?>" sizes="(min-width: 1024px) 600px, calc(100vw - 32px)" alt="Lihaf distribution by Daan Foundation, December 2026 — Winter Relief standee" width="800" height="500" loading="lazy" decoding="async"><?php /* D-066: lihaf distribution photo, no faces */ ?>
                <div class="gradient-overlay-dark daan-emergency-shade"></div>
                <div class="daan-emergency-body">
                    <h3>Winter Relief</h3>
                    <p>In north India, nights in December and January often fall below 10°C. A blanket or a thick lihaf makes one of those nights easier for someone.</p>
                    <p class="daan-emergency-price">Blanket <?php echo esc_html( daan_menu_price( 'daan_blanket_price', 450 ) ); ?> · Lihaf <?php echo esc_html( daan_menu_price( 'daan_lihaf_price', 1000 ) ); ?></p>
                    <div style="display:flex;flex-wrap:wrap;gap:10px;">
                        <a class="daan-emergency-btn" href="<?php echo esc_url( home_url( '/product/blanket-daan/' ) ); ?>">Donate a Blanket</a>
                        <a class="daan-emergency-btn" href="<?php echo esc_url( home_url( '/product/lihaf-daan/' ) ); ?>">Donate a Lihaf</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            <?php if ( $daan_rk ) : ?>
            <div class="daan-emergency-card">
                <img src="/images/hero-p-ration-warehouse-crop-640.webp" srcset="<?php echo esc_attr( daan_hero_srcset( '/images/hero-p-ration-warehouse-crop.webp' ) ); ?>" sizes="(min-width: 1024px) 600px, calc(100vw - 32px)" alt="<?php echo esc_attr( daan_ration_photo()['alt'] ); ?>" width="800" height="500" loading="lazy" decoding="async">
                <div class="gradient-overlay-dark daan-emergency-shade"></div>
                <div class="daan-emergency-body">
                    <h3><?php echo esc_html( $daan_rk['title'] ); ?></h3>
                    <p><?php echo esc_html( $daan_rk['text'] ); ?></p>
                    <p class="daan-emergency-price"><?php echo esc_html( $daan_rk['price'] ); ?></p>
                    <a class="daan-emergency-btn" href="<?php echo esc_url( home_url( $daan_rk['url'] ) ); ?>">Donate Ration Kit</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php echo daan_k_trust_html( DAAN_K_TRUST, 'text-align:center;' ) . daan_k_trust_html( DAAN_EP_MAIL, 'text-align:center;margin-top:4px;' ); // E-1226-P phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
</section>
<?php if ( '' !== (string) get_option( 'daan_kits_delivered', '' ) && shortcode_exists( 'daan_numbers' ) ) : // Phase 8 step 10: only when the kits total is filled ?>
<section class="section" style="padding-top:0;padding-bottom:1rem;"><div class="container"><?php echo do_shortcode( '[daan_numbers]' ); ?></div></section>
<?php endif; ?>


<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- MISSION SECTION -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section section-alt">
    <div class="container mission-grid">
        <div class="mission-image">
            <img src="/images/about-hero.jpg" alt="Our mission" width="800" height="600" loading="lazy">
            <div class="mission-badge">
                <div class="big">6+</div>
                <div class="small">Years of Service</div>
            </div>
        </div>
        <div class="mission-text">
            <h2>It Began With 15 Days in 2020</h2>
            <p>
                During the 2020 lockdown, a small group began giving food for 15 days. The need did not end on day 15,
                so they did not stop. Today our Community Kitchen gives 100–120 people a hot meal every day.
                One meal is <?php echo esc_html( daan_menu_price( 'daan_meal_price', 60 ) ); ?>.
            </p>
            <div class="mission-stats">
                <div>
                    <div class="mission-stat-num">100–120</div>
                    <div class="mission-stat-label">People Fed Every Day · Since 2020</div>
                </div>
            </div>
            <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"
               style="display:inline-flex;align-items:center;gap:0.5rem;font-weight:600;color:#C2410C;transition:gap 0.2s"
               onmouseover="this.style.gap='0.75rem'" onmouseout="this.style.gap='0.5rem'">
                Read How We Began
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>


<!-- D-048: Zakat Calculator trigger removed from the homepage (/zakat-calculator/ stays live, unlinked). -->

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- IMPACT STORIES -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section section-alt">
    <div class="container">
        <div class="header-with-link">
            <div>
                <h2 class="h2" style="margin-bottom:0.5rem">Before You Give: Good to Know</h2>
                <p class="text-slate-600">Honest answers about our kitchen, our ration kits and giving together</p>
            </div>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="view-all">
                Read All Guides
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        <div class="stories-grid">
            <?php
            $story_posts = get_posts( array(
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'category_name'  => 'blog',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post__not_in'   => function_exists( 'daan_d048_skip_post_ids' ) ? daan_d048_skip_post_ids() : array(), // D-048 A9
            ) );
            $story_ids              = wp_list_pluck( $story_posts, 'ID' );
            $story_fallback_images  = array(
                '/images/impact-story-1.jpg',
                '/images/impact-story-2.jpg',
                '/images/impact-story-3.jpg',
            );
            foreach ( $story_posts as $i => $story_post ) :
                $post_id   = $story_post->ID;
                $categories = get_the_category( $post_id );
                $cat_label  = $categories ? $categories[0]->name : 'Update';
                $thumb      = has_post_thumbnail( $post_id )
                    ? get_the_post_thumbnail_url( $post_id, 'medium_large' )
                    : $story_fallback_images[ $i % count( $story_fallback_images ) ];
                ?>
                <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="story-card">
                    <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy">
                    <div class="story-overlay"></div>

                    <div class="story-content">
                        <span class="story-category"><?php echo esc_html( $cat_label ); ?></span>
                        <h3><?php echo esc_html( wp_trim_words( get_the_title( $post_id ), 10, '…' ) ); ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <p class="text-slate-600" style="margin:20px 0 0;text-align:center;">We are a Registered Trust (NGO Darpan UP/2024/0462835). If your question is not here, <a href="<?php echo esc_url( daan_whatsapp_url() ); ?>" target="_blank" rel="noopener" style="color:#C2410C;font-weight:600;text-decoration:underline;">ask us on WhatsApp</a> before you give.</p>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- LATEST NEWS -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section section-alt">
    <div class="container">
        <div class="header-with-link">
            <div>
                <h2 class="h2" style="margin-bottom:0.5rem">From Our Blog</h2>
                <p class="text-slate-600">Short guides you can use at home, with friends or in your lane</p>
            </div>
            <a href="<?php echo esc_url( home_url( '/news/' ) ); ?>" class="view-all">
                See All Posts
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>

        <div class="stories-grid">
            <?php
            $news_posts = get_posts( array(
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 3,
                'category_name'  => 'blog',
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post__not_in'   => array_merge( $story_ids, function_exists( 'daan_d048_skip_post_ids' ) ? daan_d048_skip_post_ids() : array() ), // D-048 A9
            ) );
            $news_fallback_images = array(
                '/images/news-1.jpg',
                '/images/news-2.jpg',
                '/images/news-3.jpg',
            );
            foreach ( $news_posts as $i => $news_post ) :
                $post_id = $news_post->ID;
                $thumb   = has_post_thumbnail( $post_id )
                    ? get_the_post_thumbnail_url( $post_id, 'medium_large' )
                    : $news_fallback_images[ $i % count( $news_fallback_images ) ];
                ?>
                <a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="story-card">
                    <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>" loading="lazy">
                    <div class="story-overlay"></div>
                    <div class="story-content">
                        <h3><?php echo esc_html( wp_trim_words( get_the_title( $post_id ), 10, '…' ) ); ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- PHOTO GALLERY — Our Work in Action -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Our Work in Action</h2>
            <p>Photos from our own work</p>
        </div>

        <div class="gallery-grid-1">
            <div class="gallery-featured">
                <img src="/images/hero-2.jpg" alt="People waiting as food is served from large pots at our free food and iftar stall, Ramadan 2026" width="800" height="600" loading="lazy">
            </div>
            <div class="gallery-thumb">
                <img src="/images/campaign-1.jpg" alt="Eggs and dates being handed out at our free food and iftar stall, Ramadan 2026" width="800" height="600" loading="lazy">
            </div>
            <div class="gallery-thumb">
                <img src="/images/campaign-2.jpg" alt="Rice being served into a container at our free food and iftar stall, Ramadan 2026" width="800" height="600" loading="lazy">
            </div>
            <div class="gallery-thumb">
                <img src="/images/campaign-3.jpg" alt="A pot of food being handed to a woman at our free food stall, Ramadan 2026" width="800" height="600" loading="lazy">
            </div>
            <div class="gallery-thumb">
                <img src="/images/impact-1.jpg" alt="Women receiving iftar food at our stall under a tree, Ramadan 2026" width="800" height="600" loading="lazy">
            </div>
        </div>

        <div class="gallery-grid-2">
            <img src="/images/news-1.jpg" alt="A cooked meal being handed over at our free food stall, Ramadan 2026" width="800" height="600" loading="lazy">
            <img src="/images/news-2.jpg" alt="A woman in front of the Daan Foundation Ramadan 2026 banner" width="800" height="600" loading="lazy">
            <img src="/images/news-3.jpg" alt="Iftar food being handed out in a lane, Ramadan 2026" width="800" height="600" loading="lazy">
            <img src="/images/extra-6.jpg" alt="People gathered at a Daan Foundation distribution" width="800" height="360" loading="lazy">
            <img src="/images/hero-p-ration-warehouse-crop-640.webp" srcset="<?php echo esc_attr( daan_hero_srcset( '/images/hero-p-ration-warehouse-crop.webp' ) ); ?>" sizes="(min-width: 1024px) 400px, calc(100vw - 32px)" alt="<?php echo esc_attr( daan_ration_photo()['alt'] ); ?>" width="800" height="360" loading="lazy" decoding="async">
            <img src="/images/extra-7.jpg" alt="People seated at a Daan Foundation distribution" width="800" height="360" loading="lazy">
        </div>
    </div>
</section>

<!-- ═══════════════════════════════════════════════════════════════════ -->
<!-- FINAL CTA -->
<!-- ═══════════════════════════════════════════════════════════════════ -->
<section class="section">
    <div class="container">
        <div class="cta-section" style="background-image:url('/images/hero-1.jpg');background-size:cover;background-position:center">
            <div class="cta-overlay"></div>
            <div class="cta-content">
                <h2>Someone Will Eat Because of You</h2>
                <p><?php echo esc_html( daan_menu_price( 'daan_meal_price', 60 ) ); ?> is one hot meal at a kitchen that serves 100–120 people every day. <?php echo esc_html( daan_menu_price( 'daan_kit_price', 1586 ) ); ?> is a full ration kit for one family. You can start with either.</p>
                <a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>"
                   style="display:inline-flex;align-items:center;gap:0.5rem;border-radius:9999px;background:#fff;padding:1rem 2rem;font-weight:700;color:#C2410C;box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);transition:box-shadow 0.2s"
                   onmouseover="this.style.boxShadow='0 10px 15px -3px rgba(0,0,0,0.1)'"
                   onmouseout="this.style.boxShadow='0 4px 6px -1px rgba(0,0,0,0.1)'">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                    Choose What to Give
                </a>
                <?php echo daan_k_trust_html( DAAN_K_TRUST, 'color:#fff;margin-top:16px;' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                <p style="margin:10px 0 0;font-size:.9375rem;">Giving feels good for a simple reason: somebody is better off this evening.</p>
            </div>
        </div>
    </div>
</section>

<?php
get_footer();
