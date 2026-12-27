<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/favicon.ico?v=20261225g" sizes="48x48">
    <link rel="icon" type="image/png" sizes="48x48" href="/favicon-48.png?v=20261225g">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon-96.png?v=20261225g">
    <link rel="icon" type="image/png" sizes="144x144" href="/favicon-144.png?v=20261225g">
    <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192.png?v=20261225g">
    <link rel="icon" type="image/png" sizes="512x512" href="/favicon-512.png?v=20261225g">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=20261225g">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to content</a>

<div id="page">
    <header id="masthead" class="site-header">
        <div class="header-bar">
            <div class="header-inner">
                <!-- Logo -->
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                    <img class="site-logo-wordmark" src="<?php echo esc_url( home_url( '/images/logo-header.png' ) ); ?>"
                         alt=""
                         width="152" height="52">
                    <div class="site-logo-text">
                        <span class="site-logo-title">Daan Foundation India</span>
                        <span class="site-logo-tagline"><span style="white-space:nowrap">Daan —</span> <span style="white-space:nowrap">insaan se insaan tak</span></span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="desktop-nav">
                    <?php
                    $menu_items = array(
                        'Appeals' => array(
                            'href' => home_url( '/appeals/' ),
                            'featured' => array(
                                'title' => 'Community Kitchen',
                                'desc'  => 'A hot meal for anyone who comes, every day · ' . daan_menu_price( 'daan_meal_price', 60 ),
                                'href'  => home_url( '/community-kitchen/' ),
                                'style' => 'background: linear-gradient(135deg, #F97316, #EA580C);',
                            ),
                            'columns' => array(
                                'Current Appeals' => array(
                                    array( 'Community Kitchen', '/community-kitchen/' ),
                                    array( 'Ration Kits for Families', '/product/ration-kit-donation/', daan_menu_price( 'daan_kit_price', 1586 ) ),
                                ),
                                'Seasonal Giving' => array(
                                    array( 'Ramadan Iftar', '/ramadan/' ),
                                    array( 'Winter Relief', '/winter-appeal/' ),
                                ),
                            ),
                        ),
                        'Ways to Give' => array( // D-048: Ration Kit featured; Islamic Giving group, Fitrana and Eid Gifts removed.
                            'href' => home_url( '/donate/' ),
                            'featured' => array(
                                'title' => 'Donate a Ration Kit',
                                'desc'  => '18 essentials for one family\'s kitchen · ' . daan_menu_price( 'daan_kit_price', 1586 ),
                                'href'  => home_url( '/product/ration-kit-donation/' ),
                                'style' => 'background: linear-gradient(135deg, #F97316, #EA580C);',
                            ),
                            'columns' => array(
                                'Give by Kit or Meal' => array(
                                    array( 'Donate Ration Kit', '/product/ration-kit-donation/', daan_menu_price( 'daan_kit_price', 1586 ) ),
                                    array( 'Give a Hot Meal', '/donate/?cause=community-kitchen', daan_menu_price( 'daan_meal_price', 60 ) ),
                                    array( 'Give an Iftar Kit', '/product/ramadan-iftar/', daan_menu_price( 'daan_iftar_kit_price', 91 ) ),
                                ),
                                'About Each Cause' => array(
                                    array( 'Community Kitchen', '/community-kitchen/' ),
                                    array( 'Winter Relief', '/winter-appeal/' ),
                                    array( 'Where Most Needed', '/where-most-needed/' ),
                                    array( 'Ramadan Iftar Program', '/ramadan/' ),
                                    array( 'Orphan Sponsorship (Planned)', '/orphan-sponsorship/' ),
                                ),
                            ),
                        ),
                        'Our Work' => array(
                            'href' => home_url( '/our-work/' ),
                            'featured' => array(
                                'title' => 'Annual Impact Report',
                                'desc'  => 'What your gifts have done since 2020',
                                'href'  => home_url( '/our-work/annual-report/' ),
                                'style' => 'background: linear-gradient(135deg, #F97316, #EA580C);',
                            ),
                            'columns' => array(
                                'What We Do' => array(
                                    array( 'Our Impact', '/our-work/impact/' ),
                                    array( 'Where Your Gift Goes', '/our-work/charity-in-action/' ),
                                    array( 'What People Say', '/our-work/community-trust/' ),
                                    array( 'How We Began', '/our-work/history/' ),
                                    array( 'Annual Impact Report', '/our-work/annual-report/' ),
                                ),
                                'Stories & Values' => array(
                                    array( 'Serving With Dignity', '/our-work/serving-with-dignity/' ),
                                    array( 'How We Treat Your Money', '/our-work/donation-is-trust/' ),
                                    array( 'Why We Do Not Promise "100%"', '/our-work/why-transparency/' ),
                                    array( 'Where We Work', '/where-we-work/' ),
                                ),
                            ),
                        ),
                        'About' => home_url( '/about/' ),
                        'Contact' => home_url( '/contact/' ),
                    );

                    if ( function_exists( 'daan_fam_id' ) && daan_fam_id() ) { // D-109, E-1227-M: second place, after "Donate Ration Kit"
                        array_splice( $menu_items['Ways to Give']['columns']['Give by Kit or Meal'], 1, 0, array( array( 'Sponsor a Family', '/product/sponsor-a-family/', '3, 6 or 12 months' ) ) );
                    }

                    foreach ( $menu_items as $label => $data ) : ?>
                        <div class="nav-item">
                            <?php if ( is_array( $data ) && isset( $data['columns'] ) ) : ?>
                                <a href="<?php echo esc_url( $data['href'] ); ?>" class="nav-link">
                                    <?php echo esc_html( $label ); ?>
                                    <span class="nav-arrow"></span>
                                </a>
                                <div class="mega-menu">
                                    <div class="mega-menu-inner cols-<?php echo (int) count( $data['columns'] ); ?> <?php echo ! isset( $data['featured'] ) ? 'no-featured' : ''; ?>">
                                        <?php if ( isset( $data['featured'] ) ) : ?>
                                            <a href="<?php echo esc_url( $data['featured']['href'] ); ?>" class="mega-menu-featured" style="<?php echo $data['featured']['style']; ?>">
                                                <span class="featured-label">Featured</span>
                                                <span class="featured-title"><?php echo esc_html( $data['featured']['title'] ); ?></span>
                                                <span class="featured-desc"><?php echo esc_html( $data['featured']['desc'] ); ?></span>
                                            </a>
                                        <?php endif; ?>
                                        <div class="mega-menu-links">
                                            <?php foreach ( $data['columns'] as $heading => $links ) : ?>
                                                <div class="mega-menu-col">
                                                    <h4><?php echo esc_html( $heading ); ?></h4>
                                                    <ul>
                                                        <?php foreach ( $links as $link ) : ?>
                                                            <li><a href="<?php echo esc_url( home_url( $link[1] ) ); ?>"><?php echo esc_html( $link[0] ); ?><?php if ( ! empty( $link[2] ) ) : ?><span class="mega-price"> · <?php echo esc_html( $link[2] ); ?></span><?php endif; ?></a></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php else : ?>
                                <a href="<?php echo esc_url( $data ); ?>" class="nav-link"><?php echo esc_html( $label ); ?></a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </nav>

                <!-- Right side actions -->
                <div class="header-actions">
                    <button class="search-btn" aria-label="Search">
                        <svg class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                    <a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="donate-btn">Donate Now</a>

                    <button class="menu-toggle" id="menu-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-nav">
                        <svg class="menu-icon menu-icon-open" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg class="menu-icon menu-icon-close" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div class="mobile-nav" id="mobile-nav">
            <nav class="mobile-nav-inner">
                <?php foreach ( $menu_items as $label => $data ) : ?>
                    <?php if ( is_array( $data ) && isset( $data['columns'] ) ) :
                        $all_links = array();
                        foreach ( $data['columns'] as $links ) {
                            foreach ( $links as $link ) {
                                $all_links[] = $link;
                            }
                        }
                    ?>
                        <div class="mobile-nav-item">
                            <button class="mobile-nav-header" onclick="toggleMobileSubmenu(this)">
                                <?php echo esc_html( $label ); ?>
                                <svg class="mobile-nav-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="mobile-submenu">
                                <?php foreach ( $all_links as $link ) : ?>
                                    <a href="<?php echo esc_url( home_url( $link[1] ) ); ?>"><?php echo esc_html( $link[0] . ( empty( $link[2] ) ? '' : ' · ' . $link[2] ) ); ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else : ?>
                        <a href="<?php echo esc_url( $data ); ?>" class="mobile-nav-link"><?php echo esc_html( $label ); ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
            <div class="mobile-donate-section">
                <a href="<?php echo esc_url( home_url( '/donate/' ) ); ?>" class="mobile-donate-btn">Donate Now</a>
            </div>
        </div>
    </header>

    <main id="content">
