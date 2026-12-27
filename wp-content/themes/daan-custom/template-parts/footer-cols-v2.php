<?php
/**
 * E-1226-Q fix C: three short footer columns. Every other page stays in the header menu and on /our-work/.
 *
 * @package daan-custom
 */

defined( 'ABSPATH' ) || exit;
$dv2_fam = function_exists( 'daan_fam_id' ) && daan_fam_id() ? array( 'Sponsor a Family' => '/product/sponsor-a-family/' ) : array(); // D-109
foreach ( array(
	'Give'     => array(
		'Give a Ration Kit'  => '/product/ration-kit-donation/',
	) + $dv2_fam + array(
		'Community Kitchen'  => '/community-kitchen/',
		'Winter Relief'      => '/winter-appeal/',
		'Ramadan Iftar'      => '/ramadan/',
		'Where Most Needed'  => '/where-most-needed/',
		'All Ways to Give'   => '/donate/',
	),
	'About Us' => array(
		'About Us'        => '/about/',
		'Our Work'        => '/our-work/',
		'Our Impact'      => '/our-work/impact/',
		'What People Say' => '/our-work/community-trust/',
		'Annual Report'   => '/our-work/annual-report/',
		'Press'           => '/press/',
	),
	'Help'     => array(
		'Contact Us'                => '/contact/',
		'Questions and Answers'     => '/faq/',
		'How We Treat Your Money'   => '/our-work/donation-is-trust/',
		'Refund Policy'             => '/refund-policy/',
		'Blog'                      => '/news/',
	),
) as $dv2_h => $dv2_links ) : ?>
                <div class="footer-col">
                    <h4><?php echo esc_html( $dv2_h ); ?></h4>
                    <ul>
                        <?php foreach ( $dv2_links as $dv2_t => $dv2_u ) : ?><li><a href="<?php echo esc_url( home_url( $dv2_u ) ); ?>"><?php echo esc_html( $dv2_t ); ?></a></li><?php endforeach; ?>
                    </ul>
                </div>
<?php endforeach;
