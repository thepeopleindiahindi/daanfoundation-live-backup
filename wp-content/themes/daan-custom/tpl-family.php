<?php
/**
 * Page of the product "Sponsor a Family" (D-109). Logic: inc/family-plan.php. Style: assets/css/family-plan.css.
 */
defined( 'ABSPATH' ) || exit;
get_header();
$id    = daan_fam_id();
$url   = get_permalink( $id );
$unit  = daan_fam_unit();
$homes = daan_fam_homes();
$pick  = daan_fam_plan( wp_unslash( $_GET['plan'] ?? '' ) ); // phpcs:ignore WordPress.Security -- 3, 6 or 12, else 0
$pick  = $pick ? $pick : 3;
?>
<div id="fp"><div class="w notices"><?php wc_print_notices(); ?></div><section class="cr"><div class="w fph"><div><h1>Sponsor a Family in India with a Monthly Ration Kit</h1>
<p>When you sponsor a family with Daan Foundation, the same home gets a ration kit every month for 3, 6 or 12 months. Our team finds the family and brings every kit.</p>
<p>One kit fills a kitchen once. A kit that comes again next month lets a family plan.</p></div>
<img src="/images/hero-p-ration-warehouse-crop-800.webp" srcset="/images/hero-p-ration-warehouse-crop-480.webp 480w, /images/hero-p-ration-warehouse-crop-640.webp 640w, /images/hero-p-ration-warehouse-crop-800.webp 800w, /images/hero-p-ration-warehouse-crop-1200.webp 1200w" sizes="(max-width: 900px) calc(100vw - 32px), 560px" width="1200" height="675" alt="Ration kits packed and ready for distribution">
<form class="box" id="plans" method="post" action="<?php echo esc_url( $url ); ?>">
<fieldset><legend class="q">How long would you like to stand by one family?</legend>
<?php foreach ( daan_fam_plans() as $n => $label ) : ?>
<label class="o"><input type="radio" name="daan_plan" value="<?php echo (int) $n; ?>" data-t="Sponsor a Family for <?php echo 12 === $n ? '1 Year' : (int) $n . ' Months'; ?>"<?php checked( $pick, $n ); ?>><b><?php echo esc_html( $label ); ?></b><span class="pr"><?php echo esc_html( daan_fam_money( $unit * $n ) ); ?></span><small><?php echo (int) $n; ?> ration kits, one every month<?php echo 12 === $n ? '. <strong>You get the family’s name, mobile number and address.</strong>' : ''; ?></small></label>
<?php endforeach; ?></fieldset>
<button class="b" type="submit" name="add-to-cart" value="<?php echo (int) $id; ?>">Sponsor a Family for <?php echo 12 === $pick ? '1 Year' : (int) $pick . ' Months'; ?></button><p class="sm">You give once, by Indian UPI. There is no auto-pay.</p><p class="sm" style="margin-top:8px!important">Registered Trust, Reg. No. 149/11-20/302 · NGO Darpan UP/2024/0462835 · Receipt by email</p></form></div></section>
<section><div class="w goal<?php echo $homes < 5 ? ' words' : ''; ?>"><?php if ( $homes >= 5 ) : // Desk: boxes only when a few are filled; the number is the real count. ?><div class="hm" role="img" aria-label="<?php echo (int) $homes; ?> of 100 homes sponsored"><?php for ( $i = 1; $i <= 100; $i++ ) { echo $i <= $homes ? '<i class="on"></i>' : '<i></i>'; } ?></div><?php endif; ?>
<div><h2>Our goal for 2027: 100 homes</h2><p class="n">One ration kit for each home, every month, from 1 January to 31 December 2027. That is 1,200 kits in one year.<?php echo $homes >= 5 ? ' ' . (int) $homes . ' homes have a sponsor so far.' : ''; ?></p></div></div></section>
<section class="cr"><div class="w"><h2>How it works</h2><ol>
<li><span class="num">Step 1</span><h3>You choose</h3><p>Pick 3, 6 or 12 months and give once by UPI. Your receipt comes by email.</p></li>
<li><span class="num">Step 2</span><h3>We find the family</h3><p>Our team checks the need before the first kit.</p></li>
<li><span class="num">Step 3</span><h3>We bring the kit</h3><p>18 kitchen essentials go to the same home every month.</p></li>
<li><span class="num">Step 4</span><h3>You hear from us</h3><p>We email you when a kit has been given: “Kit 3 of 12 has been given.”</p></li></ol></div></section>
<section><div class="w"><h2>What is in each kit</h2><p class="n">18 items, about 20 kg: 5 kg aata, 5 kg chawal, five dals, kala chana, aaloo, 2 litres of oil, cheeni, namak, four spices, chai patti and surf. Weight may be up to 2% more or less (±2%). <a class="l" href="/product/ration-kit-donation/">See the full list</a></p>
<p class="n">Each kit is <?php echo esc_html( daan_fam_money( $unit ) ); ?>, including transport. The price per kit is the same for 3, 6 or 12 months.</p></div></section>
<section class="cr"><div class="w"><h2>Give for 1 year, and see it for yourself</h2><p class="n">You should not have to take our word for it. When you sponsor a family for 12 months, we give you the name, mobile number and address of the family. Call them. Visit them. Ask if the kit came.</p>
<div class="tw"><table><thead><tr><th scope="col">What you get</th><th scope="col">3 months</th><th scope="col">6 months</th><th scope="col">1 year</th></tr></thead><tbody><?php foreach ( array( 'The same home, every month' => 1, 'An email after each kit' => 1, 'The family’s name, mobile number and address' => 0, 'Call or visit the family yourself' => 0 ) as $k => $all ) { $x = $all ? 'Yes' : '<span>No</span>'; echo '<tr><th scope="row">' . esc_html( $k ) . '</th><td>' . $x . '</td><td>' . $x . '</td><td>Yes</td></tr>'; } // phpcs:ignore WordPress.Security.EscapeOutput ?></tbody></table></div>
<div class="two">
<div><h3>How you check</h3><p>We send you the details once the family is chosen. Call first, then visit at a time that suits them. Our team can come with you. Kits are given mainly in Amroha, Uttar Pradesh, and you pay for your own travel.</p></div>
<div><h3>The family agrees first</h3><p>We share details only when the family has said yes in writing. A family that says no still gets help from us. Please keep the details to yourself and do not post them anywhere.</p></div></div></div></section>
<section><div class="w"><h2>Why 12 months does more</h2><div class="two">
<div><h3>No empty month</h3><p>Twelve kits mean one for every month of the year: summer, rain and winter.</p></div>
<div><h3>Time to plan</h3><p>A family that knows the next kit is coming can put its own money towards rent, medicine or school.</p></div>
<div><h3>You see the whole year</h3><p>You follow the same home from the first kit to the twelfth.</p></div>
<div><h3>You decide once</h3><p>One payment covers the year. There is nothing to remember each month.</p></div></div><p class="n" style="margin-top:24px!important">Three or six months is real help too. Choose what you can give with ease.</p></div></section>
<section class="cr"><div class="w"><h2>Why donors choose one family</h2><div class="two">
<div><h3>You know what your gift does</h3><p>Not “support our work”. A set number of kits, to one home, over months you chose.</p></div>
<div><h3>You follow it to the last kit</h3><p>Each email tells you how many kits have been given and how many are left.</p></div>
<div><h3>The family can count on it</h3><p>We tell the family how many months the kits will come, so they can plan their own money.</p></div>
<div><h3>You can share it</h3><p>Brothers and sisters, friends or an office team can sponsor one home together. One person pays, and everyone takes part.</p></div></div></div></section>
<section><div class="w"><h2>Respect for the family</h2><p class="n">We never publish the family’s name, number, address or photo. Only the 1 year donor of that home gets the details, and only when the family agrees. Families are chosen by need alone. The kit is theirs, and nothing is asked in return.</p></div></section>
<section class="cr"><div class="w n" style="margin:0 auto!important;max-width:1120px!important"><h2>Questions donors ask</h2><dl class="n"><?php foreach ( daan_fam_faq() as $f ) { echo '<dt>' . esc_html( $f[0] ) . '</dt><dd>' . wp_kses_post( $f[1] ) . '</dd>'; } ?></dl></div></section>
<section><div class="w"><h2>Choose a home to stand by</h2><p class="n">Start with 3 months. You can sponsor again when they end, if you wish.</p><a class="b" style="max-width:340px!important" href="#plans">Choose 3, 6 or 12 Months</a></div></section></div>
<script>(function(){var f=document.getElementById('plans'),b=f.querySelector('button');function s(){var c=f.querySelector('input:checked');if(c)b.textContent=c.dataset.t;}f.addEventListener('change',s);window.addEventListener('pageshow',s);s();})();</script>
<?php
get_footer();
