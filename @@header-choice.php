<?php
/**
 * Header template for our theme
 *
 * Displays all of the <head> section and everything up till <div id="main">.
 *
 * @package WordPress
 * @subpackage Sage
 * @since Sage 1.0
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <!--<script src="https://cdn.oursprivacy.com/cmp-init?token=ve3anyzujqov8uz879dm7g75"></script>-->
    <!--<link rel="stylesheet" href="https://cdn.oursprivacy.com/consent.css">-->
    <!--<script src="https://cmp.osano.com/LlF6kAzGNC/70991735-a6e5-419d-a35a-425e9de58f55/osano.js"></script>-->
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>-->


    <meta charset="<?php bloginfo('charset'); ?>" />
    <title>
        <?php
        /*
         * Print the <title> tag based on what is being viewed.
         */
        global $page, $paged;

        wp_title('|', true, 'right');

        // Add the site name.
        //bloginfo( 'name' );
        
        // Add the site description for the home/front page.
        $site_description = get_bloginfo('description', 'display');
        if ($site_description && (is_home() || is_front_page())) {
            echo " | $site_description";
        }

        // Add a page number if necessary:
        if (($paged >= 2 || $page >= 2) && !is_404()) {
            /* translators: %s: Page number. */
            echo esc_html(' | ' . sprintf(__('Page %s', 'twentyten'), max($paged, $page)));
        }

        ?>
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11" />
    <link rel="stylesheet" type="text/css" media="all"
        href="<?php echo esc_url(get_stylesheet_uri()); ?>?ver=20250415" />
    <link rel="pingback" href="<?php echo esc_url(get_bloginfo('pingback_url')); ?>">
    <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@100..900&display=swap" rel="stylesheet">
    <!-- <script async src="https://next-api.patientprism.com/v1/snippet/9f865363-3411-4ce1-8286-43d8844fd303"></script> -->
    <script async src="https://next-api.patientprism.com/v1/snippet/9f865363-3411-4ce1-8286-43d8844fd303"></script>




    <?php
    /*
     * We add some JavaScript to pages with the comment form
     * to support sites with threaded comments (when in use).
     */
    if (is_singular() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }

    /*
     * Always have wp_head() just before the closing </head>
     * tag of your theme, or you will break many plugins, which
     * generally use this hook to add elements to <head> such
     * as styles, scripts, and meta tags.
     */
    wp_head();
    ?>
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-WGZ69ZW');</script>
    <!-- End Google Tag Manager -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.css" />
</head>

<body <?php body_class(); ?>>

    <header class="main-new-header choice-header" role="banner" aria-label="Main site header">

        <?php
        $header_settings = get_field('header_settings', 'options');
        $logo = $header_settings['logo'];
        $logo_img = $header_settings['logo_image'];
        $svg_contact = $header_settings['svg_contact'];
        $contact_link = $header_settings['contact_link'];
        $appointment_link = $header_settings['appointment_link'];
        
       $curae_pages = get_field('curae_choice_pages', 'option');

// ✅ Get curae header group
$curae_header = get_field('curae_choice_header_settings', 'option');

$curae_contact = $curae_header['header_contact_link'] ?? '';
$curae_svg = $curae_header['header_svg_contact'] ?? '';
$curae_logo = $curae_header['header_logo'] ?? '';

// ✅ IMPORTANT: define use_curae
$use_curae = false;

if (!empty($curae_pages)) {
    foreach ($curae_pages as $p) {
        if ((int)$p->ID === (int)get_the_ID()) {
            $use_curae = true;
            break;
        }
    }
}
?>



<div class="container container_main curae-header">
    <nav class="navbar navbar-expand-lg navbar-light bg-white p-0">

        <!-- Curae Logo -->
        <a class="navbar-brand mr-auto d-flex p-0">
            <?php echo $curae_logo; ?>
        </a>

        <!-- Curae Phone -->
        <?php if (!empty($curae_contact)) { ?>
        <div class="phone text_20">
            <a class="phone-number"
               aria-label="Call us at <?php echo esc_attr($curae_contact['title']); ?>"
               href="tel:561-872-7555">
                (561) 872-7555 
            </a>
        </div>
        <?php } ?>

    </nav>
</div>


    </header>
    <!-- header sec end-->

    <div id="main-content" role="main">