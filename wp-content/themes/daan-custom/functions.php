<?php
/**
 * Daan Custom Theme Functions
 */

if ( ! defined( 'DAAN_THEME_VERSION' ) ) {
    define( 'DAAN_THEME_VERSION', '1.0.0' );
}

/**
 * Theme Setup
 */
add_action( 'after_setup_theme', 'daan_theme_setup' );
function daan_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 280,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'wp-block-styles' );

    register_nav_menus( [
        'primary' => __( 'Primary Menu', 'daan-custom' ),
        'footer'  => __( 'Footer Menu', 'daan-custom' ),
    ] );
}

/**
 * Enqueue Scripts & Styles
 */
add_action( 'wp_enqueue_scripts', 'daan_enqueue_assets' );
function daan_enqueue_assets() {
    // Styles
    wp_enqueue_style( 'daan-google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap', [], null );
    wp_enqueue_style( 'daan-tailwind', site_url( '/css/tailwind.min.css' ), [], filemtime( ABSPATH . 'css/tailwind.min.css' ) );
    $theme_css = file_exists( get_template_directory() . '/assets/css/theme.min.css' ) ? '/assets/css/theme.min.css' : '/assets/css/theme.css';
    wp_enqueue_style( 'daan-theme', get_template_directory_uri() . $theme_css, ['daan-tailwind'], filemtime( get_template_directory() . $theme_css ) );
    wp_enqueue_style( 'daan-e1226f', get_template_directory_uri() . '/assets/css/e1226f.css', ['daan-theme'], filemtime( get_template_directory() . '/assets/css/e1226f.css' ) ); // E-1226-F (D-093o)

    // Scripts
    wp_enqueue_script( 'daan-theme', get_template_directory_uri() . '/assets/js/theme.js', [], filemtime( get_template_directory() . '/assets/js/theme.js' ), true );
    // Fixed-price causes for the donation widgets (homepage, sidebars): price per meal/kit from the settings.
    $fixed = function_exists( 'daan_fixed_causes' ) ? daan_fixed_causes() : array();
    unset( $fixed['Fitrana Ration Kit'] ); // D-054: closed cause, not offered to any form.
    wp_add_inline_script( 'daan-theme', 'window.DAAN_FIXED=' . wp_json_encode( (object) $fixed ) . ';window.DAAN_MAX=' . (int) DAAN_MAX_DONATION . ';', 'before' );
}

/**
 * Re-add version query string after plugins strip it (Rank Math etc.)
 */
add_filter( 'style_loader_tag', 'daan_cache_bust_style', 10, 4 );
function daan_cache_bust_style( $tag, $handle, $href, $media ) {
    if ( $handle === 'daan-theme' && strpos( $tag, '?ver=' ) === false ) {
        $mtime = filemtime( get_template_directory() . '/assets/css/theme.css' );
        $tag   = str_replace( "href='$href'", "href='{$href}?ver={$mtime}'", $tag );
    }
    return $tag;
}

// Same safety net for theme.js (donation widgets, calculator): never served without its version.
add_filter( 'script_loader_tag', function ( $tag, $handle, $src ) {
    if ( 'daan-theme' === $handle && false === strpos( $src, 'ver=' ) ) {
        $versioned = add_query_arg( 'ver', filemtime( get_template_directory() . '/assets/js/theme.js' ), $src );
        $tag       = str_replace( $src, esc_url( $versioned ), $tag );
    }
    return $tag;
}, 10, 3 );

/**
 * Auto-add width and height to images in content
 * Prevents Cumulative Layout Shift (CLS)
 */
function daan_add_image_dimensions( $content ) {
    if ( preg_match_all( '/<img[^>]+>/i', $content, $matches ) ) {
        foreach ( $matches[0] as $img_tag ) {
            if ( preg_match( '/width\s*=|height\s*=/i', $img_tag ) ) {
                continue;
            }

            if ( preg_match( '/src=[\'"]([^\'"]+)[\'"]/i', $img_tag, $src_match ) ) {
                $image_url = $src_match[1];
                $image_size = @getimagesize( $image_url );

                if ( $image_size ) {
                    $width  = $image_size[0];
                    $height = $image_size[1];

                    $new_img_tag = str_replace(
                        '/>',
                        " width=\"$width\" height=\"$height\" loading=\"lazy\" />",
                        $img_tag
                    );
                    $new_img_tag = str_replace(
                        '>',
                        " width=\"$width\" height=\"$height\" loading=\"lazy\" >",
                        $new_img_tag
                    );

                    $content = str_replace( $img_tag, $new_img_tag, $content );
                }
            }
        }
    }

    return $content;
}
add_filter( 'the_content', 'daan_add_image_dimensions', 10 );

/**
 * Donation Email Customization
 * Orders placed via daan_place_order() land in 'on-hold' status, so the
 * donor-facing WooCommerce email is customer_on_hold_order (not
 * customer_processing_order). Admin notification is new_order.
 */
add_filter( 'woocommerce_email_heading_customer_on_hold_order', 'daan_donation_email_heading_donor', 10, 2 );
add_filter( 'woocommerce_email_subject_customer_on_hold_order', 'daan_donation_email_subject_donor', 10, 2 );
function daan_donation_email_heading_donor( $heading, $order ) {
    return $order ? sprintf( __( 'Donation Received: #%s', 'daan-custom' ), $order->get_order_number() ) : $heading;
}
function daan_donation_email_subject_donor( $subject, $order ) {
    return $order ? sprintf( __( 'Donation Received: #%s', 'daan-custom' ), $order->get_order_number() ) : $subject;
}

add_filter( 'woocommerce_email_heading_new_order', 'daan_donation_email_heading_admin', 10, 2 );
add_filter( 'woocommerce_email_subject_new_order', 'daan_donation_email_subject_admin', 10, 2 );
function daan_donation_email_heading_admin( $heading, $order ) {
    return $order ? sprintf( __( 'New Donation Received: #%s', 'daan-custom' ), $order->get_order_number() ) : $heading;
}
function daan_donation_email_subject_admin( $subject, $order ) {
    return $order ? sprintf( __( 'New Donation Received: #%s', 'daan-custom' ), $order->get_order_number() ) : $subject;
}

/**
 * Admin email footer note — replaces WooCommerce's default
 * "Congratulations on the sale." (commercial tone, not charity-appropriate).
 */
add_filter( 'woocommerce_email_additional_content_new_order', 'daan_donation_email_footer_admin', 10, 2 );
function daan_donation_email_footer_admin( $content, $order ) {
    return __( 'Thank you for supporting Daan Foundation.', 'daan-custom' );
}

/**
 * Remove the 'cart_subtotal' row from the order totals footer. Donation
 * orders are fee-only (no real product line items), so this row always
 * renders as a meaningless "₹0.00" (WC adds it whenever
 * get_subtotal_to_display() returns any non-empty string, and "₹0.00"
 * counts). Applies everywhere get_order_item_totals() is used — front-end
 * order-details and emails alike — since it's equally meaningless in both.
 *
 * NOTE: this filter also carries 'fee' rows (the donation's own totals-
 * footer line, e.g. "Donation — Cause: ₹500.00"). Do NOT strip those here —
 * emails rely on that row as their only display of the donation (the email
 * item-table intentionally excludes fees). The front-end equivalent is
 * handled locally in woocommerce/order/order-details.php instead, since
 * that page shows the fee as its own table row already and needs the
 * footer duplicate suppressed — but only there, not in emails.
 */
add_filter( 'woocommerce_get_order_item_totals', 'daan_donation_remove_subtotal_row', 10, 1 );
function daan_donation_remove_subtotal_row( $total_rows ) {
    unset( $total_rows['cart_subtotal'] );
    return $total_rows;
}

/**
 * Include 'fee' items in the front-end order-details table (Order Received /
 * My Account order view). Donations are added as a WC_Order_Item_Fee, and
 * this table only shows 'line_item' (product) types by default, so without
 * this the donation never appears as a row — only in the totals footer.
 * See woocommerce/order/order-details.php and order-details-item.php theme
 * overrides for the corresponding null-safety/display fixes this requires.
 */
add_filter( 'woocommerce_purchase_order_item_types', 'daan_include_fee_in_order_details' );
function daan_include_fee_in_order_details( $types ) {
    $types   = (array) $types;
    $types[] = 'fee';
    return array_unique( $types );
}

/**
 * Donation Terminology — swap WooCommerce's default "Order" copy for
 * donation-appropriate language on customer-facing pages (thank-you page,
 * order-received email, My Account → Orders, order confirmation table
 * headers). Uses the gettext filter so it's upgrade-safe (no core/plugin
 * file edits) and is scoped to !is_admin() so wp-admin → WooCommerce →
 * Orders — the internal order-management screens — is untouched. Only
 * exact matches from the 'woocommerce' text domain are swapped, so this
 * can't bleed into unrelated copy; add strings to the array as needed.
 */
add_filter( 'gettext', 'daan_donation_terminology_strings', 20, 3 );
function daan_donation_terminology_strings( $translated, $original, $domain ) {
    if ( is_admin() || 'woocommerce' !== $domain ) {
        return $translated;
    }

    static $replacements = array(
        'Order received'                            => 'Donation Received',
        'Order number'                               => 'Donation Reference No.',
        'Order details'                              => 'Donation Details',
        'Order date'                                 => 'Donation Date',
        'Order again'                                => 'Donate Again',
        'Order updates'                              => 'Donation Updates',
        'Order'                                       => 'Donation',
        'Orders'                                      => 'Donations',
        'Thank you. Your donation has been received.'   => 'Thank you. Your donation has been received.',
    );

    return isset( $replacements[ $original ] ) ? $replacements[ $original ] : $translated;
}

/**
 * Required Files
 */
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/blocks.php';
require_once get_template_directory() . '/inc/page-content.php';
require_once get_template_directory() . '/inc/smtp-config.php';
require_once get_template_directory() . '/inc/snippets.php';
require_once get_template_directory() . '/inc/security.php';
require_once get_template_directory() . '/inc/seo-fixes.php';
require_once get_template_directory() . '/inc/content-fixes.php';
require_once get_template_directory() . '/inc/performance-fixes.php';
require_once get_template_directory() . '/inc/payment-instructions.php';
require_once get_template_directory() . '/inc/email-layout.php';
require_once get_template_directory() . '/inc/email-brand.php';
require_once get_template_directory() . '/inc/mail-reliability.php';
require_once get_template_directory() . '/inc/whatsapp.php';
require_once get_template_directory() . '/inc/donation-wording.php';
require_once get_template_directory() . '/inc/product-suggestions.php';
require_once get_template_directory() . '/inc/donation-stepper.php';
require_once get_template_directory() . '/inc/seo-2027.php';
require_once get_template_directory() . '/inc/d043.php';
require_once get_template_directory() . '/inc/d044.php';
require_once get_template_directory() . '/inc/d045.php';
require_once get_template_directory() . '/inc/press.php'; // Phase 6: /press/ parts + Organization sameAs setting
require_once get_template_directory() . '/inc/d046.php';
require_once get_template_directory() . '/inc/d047-guard.php';
require_once get_template_directory() . '/inc/fk-page.php'; // D-073: /product/fidyah-kaffarah/ only
require_once get_template_directory() . '/inc/d048.php';
require_once get_template_directory() . '/inc/d055.php'; // D-055: Terms consent
require_once get_template_directory() . '/inc/d074.php'; // D-074: small notes with a link to the Terms
require_once get_template_directory() . '/inc/d075.php'; // D-075: lihaf photos, December 2026
require_once get_template_directory() . '/inc/d085.php'; // D-085: reach outside Amroha, 3 product pages
require_once get_template_directory() . '/inc/d087.php'; // D-087: tagline (footer, donor mails)
require_once get_template_directory() . '/inc/survey-seo.php'; // Survey 2026-12-14: titles/meta without prices
require_once get_template_directory() . '/inc/ga4.php'; // D-061: Google Analytics 4 (theme, no plugin)
require_once get_template_directory() . '/inc/seo-p2.php'; // SEO Phase 2: 6 money pages
require_once get_template_directory() . '/inc/seo-p3.php'; // SEO Phase 3: Hindi articles
require_once get_template_directory() . '/inc/entity.php'; // D-064: entity clarity (Organization, llms.txt)
require_once get_template_directory() . '/inc/p8.php'; 
require_once get_template_directory() . '/inc/csp-report.php'; // CSP report-only collection (D-063)
require_once get_template_directory() . '/inc/newsletter.php';
require_once get_template_directory() . '/inc/content-type.php'; // D-067: content typography, switch = option daan_content_type
require_once get_template_directory() . '/inc/e1226.php'; // E-1226-A: draft-link filter + kaffarah hub
require_once get_template_directory() . '/inc/e1226g.php'; // E-1226-G: roza-kaffarah note on the Iftar product
require_once get_template_directory() . '/inc/e1226h.php'; // E-1226-H: why ₹2,400 + kitchen line (switch daan_kf_why2400)
require_once get_template_directory() . '/inc/e1226i.php'; // E-1226-I (D-093t): kaffarah on our own /donate/ form (switch daan_kf_ownform)
require_once get_template_directory() . '/inc/e1226k.php'; // E-1226-K (D-098): convincing product text, named buttons, trust line, kaffarah wording
require_once get_template_directory() . '/inc/e1226p.php'; // E-1226-P (D-098c): donor-path pages, shared lines and buttons
require_once get_template_directory() . '/inc/design-v2.php'; // E-1226-Q (D-104): new design, switch = option daan_design_v2 (rollback: docs/drafts/ROLLBACK-DESIGN-V2.md)
require_once get_template_directory() . '/inc/sizes.php'; // E-1227-B: sizes only, switch = option daan_sizes (rollback: docs/drafts/ROLLBACK-DESIGN-V2.md, part E)
require_once get_template_directory() . '/inc/home-g.php'; // E-1227-G: ten home improvements, switch = option daan_home_g ("rollback home": docs/drafts/ROLLBACK-DESIGN-V2.md, part I)
require_once get_template_directory() . '/inc/family-plan.php'; // D-109: product "Sponsor a Family", switch = option daan_family_plan
require_once get_template_directory() . '/inc/d093.php'; // D-093 Kaffarah (Qasam) segment; switch = option daan_kf_live (daan-order-tools/kaffarah.php)
require_once get_template_directory() . '/inc/p9.php'; // SEO Phase 9 (D-065): answer boxes, last updated // Newsletter: unsubscribe link + admin list (owner 2026-12-16) // SEO Phase 8 (D-063): technical strength

add_filter( 'woocommerce_checkout_fields', 'daan_make_phone_mandatory' );
function daan_make_phone_mandatory( $fields ) {
    $fields['billing']['billing_phone']['required'] = true;
    $fields['billing']['billing_phone']['label'] = 'Mobile Number';
    return $fields;
}

// D-069: no WordPress emoji script or style (it loads pictures from s.w.org); phones and computers show their own emoji.
add_action( 'init', function () {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );
add_filter( 'emoji_svg_url', '__return_false' );
// E-1223-B: no xmlrpc RSD link in <head> (xmlrpc is blocked, 403).
remove_action( 'wp_head', 'rsd_link' );
