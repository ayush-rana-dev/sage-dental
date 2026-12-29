<?php

/**
 * TwentyTen functions and definitions
 *
 * Sets up the theme and provides some helper functions. Some helper functions
 * are used in the theme as custom template tags. Others are attached to action and
 * filter hooks in WordPress to change core functionality.
 *
 * The first function, twentyten_setup(), sets up the theme by registering support
 * for various features in WordPress, such as post thumbnails, navigation menus, and the like.
 *
 * When using a child theme you can override certain functions (those wrapped
 * in a function_exists() call) by defining them first in your child theme's
 * functions.php file. The child theme's functions.php file is included before
 * the parent theme's file, so the child theme functions would be used.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @link https://developer.wordpress.org/themes/advanced-topics/child-themes/
 *
 * Functions that are not pluggable (not wrapped in function_exists()) are instead attached
 * to a filter or action hook. The hook can be removed by using remove_action() or
 * remove_filter() and you can attach your own function to the hook.
 *
 * We can remove the parent theme's hook only after it is attached, which means we need to
 * wait until setting up the child theme:
 *
 * <code>
 * add_action( 'after_setup_theme', 'my_child_theme_setup' );
 * function my_child_theme_setup() {
 *     // We are providing our own filter for excerpt_length (or using the unfiltered value).
 *     remove_filter( 'excerpt_length', 'twentyten_excerpt_length' );
 *     ...
 * }
 * </code>
 *
 * For more information on hooks, actions, and filters, see https://developer.wordpress.org/plugins/.
 *
 * @package WordPress
 * @subpackage Twenty_Ten
 * @since Twenty Ten 1.0
 */

/*
 * Set the content width based on the theme's design and stylesheet.
 *
 * Used to set the width of images and content. Should be equal to the width the theme
 * is designed for, generally via the style.css stylesheet.
 */
if (! isset($content_width)) {
    $content_width = 640;
}

/* Tell WordPress to run twentyten_setup() when the 'after_setup_theme' hook is run. */
add_action('after_setup_theme', 'twentyten_setup');

if (! function_exists('twentyten_setup')) :
    /**
     * Set up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which runs
     * before the init hook. The init hook is too late for some features, such as indicating
     * support post thumbnails.
     *
     * To override twentyten_setup() in a child theme, add your own twentyten_setup to your child theme's
     * functions.php file.
     *
     * @uses add_theme_support()        To add support for post thumbnails, custom headers and backgrounds, and automatic feed links.
     * @uses register_nav_menus()       To add support for navigation menus.
     * @uses add_editor_style()         To style the visual editor.
     * @uses load_theme_textdomain()    For translation/localization support.
     * @uses register_default_headers() To register the default custom header images provided with the theme.
     * @uses set_post_thumbnail_size()  To set a custom post thumbnail size.
     *
     * @since Twenty Ten 1.0
     */
    // AJAX handler for frontend location search
    // AJAX hooks for logged-in and non-logged-in users
// ================= INSURANCE SEARCH ================= //
add_action('wp_ajax_search_insurance_locations', 'search_insurance_locations_callback');
add_action('wp_ajax_nopriv_search_insurance_locations', 'search_insurance_locations_callback');

function search_insurance_locations_callback()
{
    if (empty($_POST['insurance_name'])) {
        wp_send_json([]);
    }

    $insurance_name = sanitize_text_field($_POST['insurance_name']);
    $results = [];

    // Normalize search
    $search_norm = strtolower(preg_replace('/[^a-z0-9]/', '', $insurance_name));

    $query = new WP_Query([
        'post_type' => 'insurance-provider',
        'post_status' => 'publish',
        'posts_per_page' => -1
    ]);

    $tag_matches = [];
    $title_matches = [];

    if ($query->have_posts()) {

        while ($query->have_posts()) {
            $query->the_post();

            $title = get_the_title();

            // Normalize title
            $title_norm = strtolower(preg_replace('/[^a-z0-9]/', '', $title));

            // Get tags
            $terms = wp_get_post_terms(get_the_ID(), 'post_tag', ['fields' => 'names']);
            if (is_wp_error($terms)) {
                $terms = [];
            }

            $is_tag_match = false;

// normalize search
$search_norm = strtolower(trim(preg_replace('/[^a-z0-9]/', '', $search_term_clean)));

foreach ($terms as $term_slug) {

    // slug already lowercase hota hai (best for matching)
    $term_norm = strtolower(trim(preg_replace('/[^a-z0-9]/', '', $term_slug)));

    if ($term_norm === $search_norm) {
        $is_tag_match = true;
        break;
    }
}

            // ✅ 2. TITLE MATCH (PARTIAL)
            $is_title_match = false;
            if (strpos($title_norm, $search_norm) !== false) {
                $is_title_match = true;
            }

            // ✅ STORE RESULTS SEPARATELY
            if ($is_tag_match) {
                $tag_matches[] = get_the_ID();
            } elseif ($is_title_match) {
                $title_matches[] = get_the_ID();
            }
        }

        wp_reset_postdata();
    }

    // ✅ PRIORITY: TAG MATCH FIRST
    $final_posts = !empty($tag_matches) ? $tag_matches : $title_matches;

    // ✅ FETCH LOCATIONS
    foreach ($final_posts as $post_id) {

        $locations = get_field('accepted_locations', $post_id);

        if ($locations && is_array($locations)) {
            foreach ($locations as $loc) {
                $loc_id = is_object($loc) ? $loc->ID : $loc;

                $results[] = [
                    'title' => get_the_title($loc_id),
                    'address' => get_field('address', $loc_id),
                    'insurance_name' => get_the_title($post_id)
                ];
            }
        }
    }

    wp_send_json($results);
}




    function twentyten_setup()
    {

        // This theme styles the visual editor with editor-style.css to match the theme style.
        add_editor_style();

        // Load regular editor styles into the new block-based editor.
        add_theme_support('editor-styles');

        // Load default block styles.
        add_theme_support('wp-block-styles');

        // Add support for custom color scheme.
        add_theme_support(
            'editor-color-palette',
            array(
                array(
                    'name'  => __('Blue', 'twentyten'),
                    'slug'  => 'blue',
                    'color' => '#0066cc',
                ),
                array(
                    'name'  => __('Black', 'twentyten'),
                    'slug'  => 'black',
                    'color' => '#000',
                ),
                array(
                    'name'  => __('Medium Gray', 'twentyten'),
                    'slug'  => 'medium-gray',
                    'color' => '#666',
                ),
                array(
                    'name'  => __('Light Gray', 'twentyten'),
                    'slug'  => 'light-gray',
                    'color' => '#f1f1f1',
                ),
                array(
                    'name'  => __('White', 'twentyten'),
                    'slug'  => 'white',
                    'color' => '#fff',
                ),
            )
        );

        // Post Format support. You can also use the legacy "gallery" or "asides" (note the plural) categories.
        add_theme_support('post-formats', array('aside', 'gallery'));

        // This theme uses post thumbnails.
        add_theme_support('post-thumbnails');

        // Add default posts and comments RSS feed links to head.
        add_theme_support('automatic-feed-links');

        /*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 *
		 * Manual loading of text domain is not required after the introduction of
		 * just in time translation loading in WordPress version 4.6.
		 *
		 * @ticket 58318
		 */
        if (version_compare($GLOBALS['wp_version'], '4.6', '<')) {
            load_theme_textdomain('twentyten', get_template_directory() . '/languages');
        }

        // This theme uses wp_nav_menu() in one location.
        register_nav_menus(
            array(
                'primary' => __('Primary Navigation', 'twentyten'),
            )
        );

        // This theme allows users to set a custom background.
        add_theme_support(
            'custom-background',
            array(
                // Let WordPress know what our default background color is.
                'default-color' => 'f1f1f1',
            )
        );

        // The custom header business starts here.

        $custom_header_support = array(
            /*
			 * The default image to use.
			 * The %s is a placeholder for the theme template directory URI.
			 */
            'default-image'       => '%s/images/headers/path.jpg',
            // The height and width of our custom header.
            /**
             * Filters the Twenty Ten default header image width.
             *
             * @since Twenty Ten 1.0
             *
             * @param int The default header image width in pixels. Default 940.
             */
            'width'               => apply_filters('twentyten_header_image_width', 940),
            /**
             * Filters the Twenty Ten default header image height.
             *
             * @since Twenty Ten 1.0
             *
             * @param int The default header image height in pixels. Default 198.
             */
            'height'              => apply_filters('twentyten_header_image_height', 198),
            // Support flexible heights.
            'flex-height'         => true,
            // Don't support text inside the header image.
            'header-text'         => false,
            // Callback for styling the header preview in the admin.
            'admin-head-callback' => 'twentyten_admin_header_style',
        );

        add_theme_support('custom-header', $custom_header_support);

        if (! function_exists('get_custom_header')) {
            // This is all for compatibility with versions of WordPress prior to 3.4.
            define('HEADER_TEXTCOLOR', '');
            define('NO_HEADER_TEXT', true);
            define('HEADER_IMAGE', $custom_header_support['default-image']);
            define('HEADER_IMAGE_WIDTH', $custom_header_support['width']);
            define('HEADER_IMAGE_HEIGHT', $custom_header_support['height']);
            add_custom_image_header('', $custom_header_support['admin-head-callback']);
            add_custom_background();
        }

        /*
		 * We'll be using post thumbnails for custom header images on posts and pages.
		 * We want them to be 940 pixels wide by 198 pixels tall.
		 * Larger images will be auto-cropped to fit, smaller ones will be ignored. See header.php.
		 */
        set_post_thumbnail_size($custom_header_support['width'], $custom_header_support['height'], true);

        // ...and thus ends the custom header business.

        // Default custom headers packaged with the theme. %s is a placeholder for the theme template directory URI.
        register_default_headers(
            array(
                'berries'       => array(
                    'url'           => '%s/images/headers/berries.jpg',
                    'thumbnail_url' => '%s/images/headers/berries-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Berries', 'twentyten'),
                ),
                'cherryblossom' => array(
                    'url'           => '%s/images/headers/cherryblossoms.jpg',
                    'thumbnail_url' => '%s/images/headers/cherryblossoms-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Cherry Blossoms', 'twentyten'),
                ),
                'concave'       => array(
                    'url'           => '%s/images/headers/concave.jpg',
                    'thumbnail_url' => '%s/images/headers/concave-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Concave', 'twentyten'),
                ),
                'fern'          => array(
                    'url'           => '%s/images/headers/fern.jpg',
                    'thumbnail_url' => '%s/images/headers/fern-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Fern', 'twentyten'),
                ),
                'forestfloor'   => array(
                    'url'           => '%s/images/headers/forestfloor.jpg',
                    'thumbnail_url' => '%s/images/headers/forestfloor-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Forest Floor', 'twentyten'),
                ),
                'inkwell'       => array(
                    'url'           => '%s/images/headers/inkwell.jpg',
                    'thumbnail_url' => '%s/images/headers/inkwell-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Inkwell', 'twentyten'),
                ),
                'path'          => array(
                    'url'           => '%s/images/headers/path.jpg',
                    'thumbnail_url' => '%s/images/headers/path-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Path', 'twentyten'),
                ),
                'sunset'        => array(
                    'url'           => '%s/images/headers/sunset.jpg',
                    'thumbnail_url' => '%s/images/headers/sunset-thumbnail.jpg',
                    /* translators: Header image description. */
                    'description'   => __('Sunset', 'twentyten'),
                ),
            )
        );
    }
endif;

if (! function_exists('twentyten_admin_header_style')) :
    /**
     * Style the header image displayed on the Appearance > Header admin panel.
     *
     * Referenced via add_custom_image_header() in twentyten_setup().
     *
     * @since Twenty Ten 1.0
     */
    function twentyten_admin_header_style()
    {
?>
        <style type="text/css" id="twentyten-admin-header-css">
            /* Shows the same border as on front end */
            #headimg {
                border-bottom: 1px solid #000;
                border-top: 4px solid #000;
            }

            /* If header-text was supported, you would style the text with these selectors:
	#headimg #name { }
	#headimg #desc { }
	*/
        </style>
    <?php
    }
endif;


if (! function_exists('twentyten_header_image')) :
    /**
     * Custom header image markup displayed.
     *
     * @since Twenty Ten 4.0
     */
    function twentyten_header_image()
    {
        $attrs = array(
            'alt' => get_bloginfo('name', 'display'),
        );

        // Compatibility with versions of WordPress prior to 3.4.
        if (function_exists('get_custom_header')) {
            $custom_header   = get_custom_header();
            $attrs['width']  = $custom_header->width;
            $attrs['height'] = $custom_header->height;
        } else {
            $attrs['width']  = HEADER_IMAGE_WIDTH;
            $attrs['height'] = HEADER_IMAGE_HEIGHT;
        }

        if (function_exists('the_header_image_tag')) {
            the_header_image_tag($attrs);
            return;
        }

    ?>
        <img src="<?php header_image(); ?>" width="<?php echo esc_attr($attrs['width']); ?>"
            height="<?php echo esc_attr($attrs['height']); ?>" alt="<?php echo esc_attr($attrs['alt']); ?>" />
        <?php
    }
endif; // twentyten_header_image()


// Enqueue JS for Insurance Manager page template
add_action('wp_enqueue_scripts', function () {

    // Only load JS on the Insurance Manager template
    if (!is_page_template('page-insurance-manager.php')) return;

    // Enqueue JS
    wp_enqueue_script(
        'insurance-manager', // handle
        get_template_directory_uri() . '/js/insurance-manager.js', // path to your JS file
        ['jquery'], // dependencies
        null, // version
        true // load in footer
    );

    // Pass AJAX URL and nonce to JS
    wp_localize_script('insurance-manager', 'IM', [
        'ajax' => admin_url('admin-ajax.php'), // WordPress AJAX endpoint
        'nonce' => wp_create_nonce('im_nonce') // security nonce
    ]);
});


/**
 * Show a home link for our wp_nav_menu() fallback, wp_page_menu().
 *
 * To override this in a child theme, remove the filter and optionally add
 * your own function tied to the wp_page_menu_args filter hook.
 *
 * @since Twenty Ten 1.0
 *
 * @param array $args An optional array of arguments. @see wp_page_menu()
 */
function twentyten_page_menu_args($args)
{
    if (! isset($args['show_home'])) {
        $args['show_home'] = true;
    }
    return $args;
}
add_filter('wp_page_menu_args', 'twentyten_page_menu_args');

/**
 * Set the post excerpt length to 40 characters.
 *
 * To override this length in a child theme, remove the filter and add your own
 * function tied to the excerpt_length filter hook.
 *
 * @since Twenty Ten 1.0
 *
 * @param int $length The number of excerpt characters.
 * @return int The filtered number of excerpt characters.
 */
function twentyten_excerpt_length($length)
{
    return 40;
}
add_filter('excerpt_length', 'twentyten_excerpt_length');

if (! function_exists('twentyten_continue_reading_link')) :
    /**
     * Return a "Continue Reading" link for excerpts.
     *
     * @since Twenty Ten 1.0
     *
     * @return string "Continue Reading" link.
     */
    function twentyten_continue_reading_link()
    {
        return ' <a href="' . esc_url(get_permalink()) . '">' . __('Continue reading <span class="meta-nav">&rarr;</span>', 'twentyten') . '</a>';
    }
endif;

/**
 * Replace "[...]" with an ellipsis and twentyten_continue_reading_link().
 *
 * "[...]" is appended to automatically generated excerpts.
 *
 * To override this in a child theme, remove the filter and add your own
 * function tied to the excerpt_more filter hook.
 *
 * @since Twenty Ten 1.0
 *
 * @param string $more The Read More text.
 * @return string The filtered Read More text.
 */
function twentyten_auto_excerpt_more($more)
{
    if (! is_admin()) {
        return ' &hellip;' . twentyten_continue_reading_link();
    }
    return $more;
}
add_filter('excerpt_more', 'twentyten_auto_excerpt_more');

/**
 * Add a pretty "Continue Reading" link to custom post excerpts.
 *
 * To override this link in a child theme, remove the filter and add your own
 * function tied to the get_the_excerpt filter hook.
 *
 * @since Twenty Ten 1.0
 *
 * @param string $output The "Continue Reading" link.
 * @return string Excerpt with a pretty "Continue Reading" link.
 */
function twentyten_custom_excerpt_more($output)
{
    if (has_excerpt() && ! is_attachment() && ! is_admin()) {
        $output .= twentyten_continue_reading_link();
    }
    return $output;
}
add_filter('get_the_excerpt', 'twentyten_custom_excerpt_more');

/**
 * Remove inline styles printed when the gallery shortcode is used.
 *
 * Galleries are styled by the theme in Twenty Ten's style.css. This is just
 * a simple filter call that tells WordPress to not use the default styles.
 *
 * @since Twenty Ten 1.2
 */
add_filter('use_default_gallery_style', '__return_false');

/**
 * Deprecated way to remove inline styles printed when the gallery shortcode is used.
 *
 * This function is no longer needed or used. Use the use_default_gallery_style
 * filter instead, as seen above.
 *
 * @since Twenty Ten 1.0
 * @deprecated Deprecated in Twenty Ten 1.2 for WordPress 3.1
 *
 * @param string $css Default CSS styles and opening HTML div container
 *                    for the gallery shortcode output.
 * @return string The gallery style filter, with the styles themselves removed.
 */
function twentyten_remove_gallery_css($css)
{
    return preg_replace("#<style type='text/css'>(.*?)</style>#s", '', $css);
}
// Backward compatibility with WordPress 3.0.
if (version_compare($GLOBALS['wp_version'], '3.1', '<')) {
    add_filter('gallery_style', 'twentyten_remove_gallery_css');
}

if (! function_exists('twentyten_comment')) :
    /**
     * Template for comments and pingbacks.
     *
     * To override this walker in a child theme without modifying the comments template
     * simply create your own twentyten_comment(), and that function will be used instead.
     *
     * Used as a callback by wp_list_comments() for displaying the comments.
     *
     * @since Twenty Ten 1.0
     *
     * @param WP_Comment $comment The comment object.
     * @param array      $args    An array of arguments. @see get_comment_reply_link()
     * @param int        $depth   The depth of the comment.
     */
    function twentyten_comment($comment, $args, $depth)
    {
        $GLOBALS['comment'] = $comment;
        switch ($comment->comment_type):
            case '':
            case 'comment':
        ?>
                <li <?php comment_class(); ?> id="li-comment-<?php comment_ID(); ?>">
                    <div id="comment-<?php comment_ID(); ?>">
                        <div class="comment-author vcard">
                            <?php echo get_avatar($comment, 40); ?>
                            <?php
                            /* translators: %s: Author display name. */
                            printf(__('%s <span class="says">says:</span>', 'twentyten'), sprintf('<cite class="fn">%s</cite>', get_comment_author_link()));
                            ?>
                        </div><!-- .comment-author .vcard -->

                        <?php
                        $commenter = wp_get_current_commenter();
                        if ($commenter['comment_author_email']) {
                            $moderation_note = __('Your comment is awaiting moderation.', 'twentyten');
                        } else {
                            $moderation_note = __('Your comment is awaiting moderation. This is a preview; your comment will be visible after it has been approved.', 'twentyten');
                        }
                        ?>

                        <?php if ('0' === $comment->comment_approved) : ?>
                            <em class="comment-awaiting-moderation"><?php echo $moderation_note; ?></em>
                            <br />
                        <?php endif; ?>

                        <div class="comment-meta commentmetadata"><a
                                href="<?php echo esc_url(get_comment_link($comment->comment_ID)); ?>">
                                <?php
                                /* translators: 1: Date, 2: Time. */
                                printf(__('%1$s at %2$s', 'twentyten'), get_comment_date(), get_comment_time());
                                ?>
                            </a>
                            <?php
                            edit_comment_link(__('(Edit)', 'twentyten'), ' ');
                            ?>
                        </div><!-- .comment-meta .commentmetadata -->

                        <div class="comment-body"><?php comment_text(); ?></div>

                        <div class="reply">
                            <?php
                            comment_reply_link(
                                array_merge(
                                    $args,
                                    array(
                                        'depth'     => $depth,
                                        'max_depth' => $args['max_depth'],
                                    )
                                )
                            );
                            ?>
                        </div><!-- .reply -->
                    </div><!-- #comment-##  -->

                <?php
                break;
            case 'pingback':
            case 'trackback':
                ?>
                <li class="post pingback">
                    <p><?php _e('Pingback:', 'twentyten'); ?>
                        <?php comment_author_link(); ?><?php edit_comment_link(__('(Edit)', 'twentyten'), ' '); ?></p>
                <?php
                break;
        endswitch;
    }
endif;

/**
 * Register widgetized areas, including two sidebars and four widget-ready columns in the footer.
 *
 * To override twentyten_widgets_init() in a child theme, remove the action hook and add your own
 * function tied to the init hook.
 *
 * @since Twenty Ten 1.0
 *
 * @uses register_sidebar()
 */
function twentyten_widgets_init()
{
    // Area 1, located at the top of the sidebar.
    register_sidebar(
        array(
            'name'          => __('Primary Widget Area', 'twentyten'),
            'id'            => 'primary-widget-area',
            'description'   => __('Add widgets here to appear in your sidebar.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Area 2, located below the Primary Widget Area in the sidebar. Empty by default.
    register_sidebar(
        array(
            'name'          => __('Secondary Widget Area', 'twentyten'),
            'id'            => 'secondary-widget-area',
            'description'   => __('An optional secondary widget area, displays below the primary widget area in your sidebar.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Area 3, located in the footer. Empty by default.
    register_sidebar(
        array(
            'name'          => __('First Footer Widget Area', 'twentyten'),
            'id'            => 'first-footer-widget-area',
            'description'   => __('An optional widget area for your site footer.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Area 4, located in the footer. Empty by default.
    register_sidebar(
        array(
            'name'          => __('Second Footer Widget Area', 'twentyten'),
            'id'            => 'second-footer-widget-area',
            'description'   => __('An optional widget area for your site footer.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Area 5, located in the footer. Empty by default.
    register_sidebar(
        array(
            'name'          => __('Third Footer Widget Area', 'twentyten'),
            'id'            => 'third-footer-widget-area',
            'description'   => __('An optional widget area for your site footer.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );

    // Area 6, located in the footer. Empty by default.
    register_sidebar(
        array(
            'name'          => __('Fourth Footer Widget Area', 'twentyten'),
            'id'            => 'fourth-footer-widget-area',
            'description'   => __('An optional widget area for your site footer.', 'twentyten'),
            'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
            'after_widget'  => '</li>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        )
    );
}
/** Register sidebars by running twentyten_widgets_init() on the widgets_init hook. */
add_action('widgets_init', 'twentyten_widgets_init');

/**
 * Remove the default styles that are packaged with the Recent Comments widget.
 *
 * To override this in a child theme, remove the filter and optionally add your own
 * function tied to the widgets_init action hook.
 *
 * This function uses a filter (show_recent_comments_widget_style) new in WordPress 3.1
 * to remove the default style. Using Twenty Ten 1.2 in WordPress 3.0 will show the styles,
 * but they won't have any effect on the widget in default Twenty Ten styling.
 *
 * @since Twenty Ten 1.0
 */
function twentyten_remove_recent_comments_style()
{
    add_filter('show_recent_comments_widget_style', '__return_false');
}
add_action('widgets_init', 'twentyten_remove_recent_comments_style');

if (! function_exists('twentyten_posted_on')) :
    /**
     * Print HTML with meta information for the current post-date/time and author.
     *
     * @since Twenty Ten 1.0
     */
    function twentyten_posted_on()
    {
        printf(
            /* translators: 1: CSS classes, 2: Date, 3: Author display name. */
            __('<span class="%1$s">Posted on</span> %2$s <span class="meta-sep">by</span> %3$s', 'twentyten'),
            'meta-prep meta-prep-author',
            sprintf(
                '<a href="%1$s" title="%2$s" rel="bookmark"><span class="entry-date">%3$s</span></a>',
                esc_url(get_permalink()),
                esc_attr(get_the_time()),
                get_the_date()
            ),
            sprintf(
                '<span class="author vcard"><a class="url fn n" href="%1$s" title="%2$s">%3$s</a></span>',
                esc_url(get_author_posts_url(get_the_author_meta('ID'))),
                /* translators: %s: Author display name. */
                esc_attr(sprintf(__('View all posts by %s', 'twentyten'), get_the_author())),
                get_the_author()
            )
        );
    }
endif;

if (! function_exists('twentyten_posted_in')) :
    /**
     * Print HTML with meta information for the current post (category, tags and permalink).
     *
     * @since Twenty Ten 1.0
     */
    function twentyten_posted_in()
    {
        // Retrieves tag list of current post, separated by commas.
        $tags_list = get_the_tag_list('', ', ');

        if ($tags_list && ! is_wp_error($tags_list)) {
            /* translators: 1: Category name, 2: Tag name, 3: Post permalink, 4: Post title. */
            $posted_in = __('This entry was posted in %1$s and tagged %2$s. Bookmark the <a href="%3$s" title="Permalink to %4$s" rel="bookmark">permalink</a>.', 'twentyten');
        } elseif (is_object_in_taxonomy(get_post_type(), 'category')) {
            /* translators: 1: Category name, 3: Post permalink, 4: Post title. */
            $posted_in = __('This entry was posted in %1$s. Bookmark the <a href="%3$s" title="Permalink to %4$s" rel="bookmark">permalink</a>.', 'twentyten');
        } else {
            /* translators: 3: Post permalink, 4: Post title. */
            $posted_in = __('Bookmark the <a href="%3$s" title="Permalink to %4$s" rel="bookmark">permalink</a>.', 'twentyten');
        }

        // Prints the string, replacing the placeholders.
        printf(
            $posted_in,
            get_the_category_list(', '),
            $tags_list,
            esc_url(get_permalink()),
            the_title_attribute('echo=0')
        );
    }
endif;

/**
 * Retrieve the IDs for images in a gallery.
 *
 * @uses get_post_galleries() First, if available. Falls back to shortcode parsing,
 *                            then as last option uses a get_posts() call.
 *
 * @since Twenty Ten 1.6.
 *
 * @return array List of image IDs from the post gallery.
 */
function twentyten_get_gallery_images()
{
    $images = array();

    if (function_exists('get_post_galleries')) {
        $galleries = get_post_galleries(get_the_ID(), false);
        if (isset($galleries[0]['ids'])) {
            $images = explode(',', $galleries[0]['ids']);
        }
    } else {
        $pattern = get_shortcode_regex();
        preg_match("/$pattern/s", get_the_content(), $match);
        $atts = shortcode_parse_atts($match[3]);
        if (isset($atts['ids'])) {
            $images = explode(',', $atts['ids']);
        }
    }

    if (! $images) {
        $images = get_posts(
            array(
                'fields'         => 'ids',
                'numberposts'    => 999,
                'order'          => 'ASC',
                'orderby'        => 'menu_order',
                'post_mime_type' => 'image',
                'post_parent'    => get_the_ID(),
                'post_type'      => 'attachment',
            )
        );
    }

    return $images;
}

/**
 * Modifies tag cloud widget arguments to display all tags in the same font size
 * and use list format for better accessibility.
 *
 * @since Twenty Ten 2.4
 *
 * @param array $args Arguments for tag cloud widget.
 * @return array The filtered arguments for tag cloud widget.
 */
function twentyten_widget_tag_cloud_args($args)
{
    $args['largest']  = 22;
    $args['smallest'] = 8;
    $args['unit']     = 'pt';
    $args['format']   = 'list';

    return $args;
}
add_filter('widget_tag_cloud_args', 'twentyten_widget_tag_cloud_args');

/**
 * Enqueue scripts and styles for front end.
 *
 * @since Twenty Ten 2.6
 */
function twentyten_scripts_styles()
{
    // Theme block stylesheet.
    wp_enqueue_style('twentyten-block-style', get_template_directory_uri() . '/blocks.css', array(), '20250220');
}
add_action('wp_enqueue_scripts', 'twentyten_scripts_styles');

/**
 * Enqueue styles for the block-based editor.
 *
 * @since Twenty Ten 2.6
 */
function twentyten_block_editor_styles()
{
    // Block styles.
    wp_enqueue_style('twentyten-block-editor-style', get_template_directory_uri() . '/editor-blocks.css', array(), '20240703');
}
add_action('enqueue_block_editor_assets', 'twentyten_block_editor_styles');

/**
 * Register block patterns and pattern categories.
 *
 * @since Twenty Ten 4.3
 */
function twentyten_register_block_patterns()
{
    require get_template_directory() . '/block-patterns.php';
}

add_action('init', 'twentyten_register_block_patterns');

if (! function_exists('wp_body_open')) :
    /**
     * Fire the wp_body_open action.
     *
     * Added for backward compatibility to support pre-5.2.0 WordPress versions.
     *
     * @since Twenty Ten 2.9
     */
    function wp_body_open()
    {
        /**
         * Triggered after the opening <body> tag.
         *
         * @since Twenty Ten 2.9
         */
        do_action('wp_body_open');
    }
endif;


//----------------------------------------------------------------------------//

//-------------------------- Enqueue Style and Scripts -----------------------//

//----------------------------------------------------------------------------//


add_action('wp_enqueue_scripts', 'sage_style_register_styles');

function sage_style_register_styles()
{
    wp_enqueue_style('sage_bootstrap_style_css', get_template_directory_uri() . '/assets/css/bootstrap.css', array());
    wp_enqueue_style('sage_font_awesome_css', get_template_directory_uri() . '/assets/css/fontawesome.css', array(), date('h:s:i'));
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    wp_enqueue_style('sage_fonts_css', get_template_directory_uri() . '/assets/fonts/stylesheet.css', array(), date('h:s:i'));
    wp_enqueue_style('sage_slick', get_template_directory_uri() . '/assets/css/slick.css', array());
    wp_enqueue_style('sage_style_css', get_template_directory_uri() . '/assets/css/style.css', array(), date('h:s:i'));
    wp_enqueue_style('new_phase_sage_style_css', get_template_directory_uri() . '/assets/css/new-phase-style.css', array(), date('h:s:i'));
    wp_enqueue_style('sage_custom_css', get_template_directory_uri() . '/assets/css/custom.css', array(), date('h:s:i'));
    wp_enqueue_style('sage_responsive_css', get_template_directory_uri() . '/assets/css/responsive.css', array(), date('h:s:i'));
}



add_action('wp_enqueue_scripts', 'sage_register_scripts');

function sage_register_scripts()
{
    wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery.min.js', array(), '', true);
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array(), '', true);
    wp_enqueue_script('sage_slick_js', get_template_directory_uri() . '/assets/js/slick.min.js', array(), '', true);
    wp_enqueue_script('my-custom-script', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), time(), true);
    wp_enqueue_script('my-new-phase-custom-script', get_stylesheet_directory_uri() . '/assets/js/new-phase-custom.js', array(), time(), true);


    wp_enqueue_script('gf-custom-form', get_template_directory_uri() . '/form1.js', ['jquery'], null, true);
    wp_localize_script('gf-custom-form', 'gf_ajax_object', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'theme_url' => get_template_directory_uri(),
    ]);
}
// Add 'defer' attribute to lazy load scripts
add_filter('script_loader_tag', 'add_defer_attribute', 10, 3);
function add_defer_attribute($tag, $handle, $src)
{
    $scripts_to_defer = array('jquery', 'bootstrap', 'sage_slick_js', 'my-custom-script');

    if (in_array($handle, $scripts_to_defer)) {
        return '<script src="' . $src . '" defer></script>';
    }

    return $tag;
}





function mytheme_register_menus()
{
    // Register the footer menu
    register_nav_menus(array(
        'footer_menu' => __('Footer Menu', 'mytheme'), // 'footer_menu' is the menu location ID, 'Footer Menu' is the name.
        'second_footer_menu' => __('Second Footer Menu', 'mytheme'),
        'curae_footer_menu' => __('Curae Choice Footer Menu', 'mytheme'),
    ));
}
add_action('after_setup_theme', 'mytheme_register_menus');


// Include the Bootstrap Navwalker class
require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';


// Find Location form script date: 08-10-2025 by Swapnil 

function my_enqueue_scripts()
{
    wp_enqueue_script(
        'custom',
        get_stylesheet_directory_uri() . '/assets/js/custom.js',
        array('jquery'),
        time(),
        true
    );

    wp_localize_script('custom', 'ajaxData', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('clinic_search_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'my_enqueue_scripts');



add_action('wp_ajax_clinic_location_search', 'clinic_location_search');
add_action('wp_ajax_nopriv_clinic_location_search', 'clinic_location_search');

function clinic_location_search()
{
    // Check nonce for security
    if (! isset($_POST['nonce']) || ! wp_verify_nonce($_POST['nonce'], 'clinic_search_nonce')) {
        wp_send_json_error(['message' => 'Nonce verification failed']);
    }

    $zip    = sanitize_text_field($_POST['zip'] ?? '');
    $title  = sanitize_text_field($_POST['title'] ?? '');
    $radius = floatval($_POST['radius'] ?? ''); // Miles radius

    $meta_query = [];
    if ($zip) {
        $meta_query[] = [
            'key'     => 'zip',
            'value'   =>  $zip,
            'compare' => 'LIKE'
        ];
    }

    $is_spanish = strpos(trim(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH), '/'), 'es/') === 0;

    $args = [
        'post_type'      => $is_spanish ? 'spanish-locations' : 'locations',
        'posts_per_page' => -1,
        'meta_query'     => $meta_query,
        's'              => $title,
    ];

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        ob_start();

        while ($query->have_posts()) {
            $query->the_post();

            $phone_raw   = get_field('phone');
            $phone_clean = preg_replace('/\D+/', '', $phone_raw);

            // Format phone number
            if (strlen($phone_clean) === 10) {
                $formatted_phone = sprintf(
                    "(%s) %s-%s",
                    substr($phone_clean, 0, 3),
                    substr($phone_clean, 3, 3),
                    substr($phone_clean, 6)
                );
            } else {
                $formatted_phone = $phone_raw;
            }

                ?>
                <div class="clinic-card">
                    <div class="clinic-card-inner">
                        <div class="view-location">
                            <a class="goto-location" href="<?php the_permalink(); ?>">View Location</a>
                        </div>
                        <div class="address">
                            <p><strong><?php the_title(); ?></strong></p>
                            <p><?php echo get_field('address_1'); ?></p>
                            <p><?php echo get_field('city'); ?>, <?php echo get_field('state'); ?> <?php echo get_field('zip'); ?>
                            </p>
                        </div>
                    </div>

                    <div class="service-section">
                        <p class="phone-number" style="color:red; font-weight:bold;">
                            <b>
                                <a href="tel:<?php echo esc_attr($phone_clean); ?>" style="color:red; font-weight:bold;">
                                    <?php echo esc_html($formatted_phone); ?>
                                </a>
                            </b>
                        </p>
                        <div class="distance-number">1 miles away</div>
                        <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                            data-office-key="24904">Book Now</a>
                    </div>
                </div>
        <?php
        }

        wp_reset_postdata();
        wp_send_json_success(['html' => ob_get_clean()]);
    } else {
        // Custom "not found" message
        $html  = '<div class="clinic-no-results" style="background:#f8d7da; padding:15px; border-radius:5px;">';
        $html .= '<p style="color:#721c24; margin:0;">We did not find any clinics that match your search.</p>';
        $html .= '<p style="color:#721c24; margin:0;">Please try changing the Miles to a larger number and click \'Search\'.</p>';
        $html .= '<p style="color:#721c24; margin:0;">Alternatively, Call Us at</p>';
        $html .= '<p style="color:#721c24; font-weight:bold; margin:0;">(855) 560-6927</p>';
        $html .= '<p style="color:#721c24; margin:0;">to make an Appointment on the Phone.</p>';
        $html .= '</div>';
        wp_send_json_success(['html' => $html]);
    }
}



//=============================================================


add_shortcode('sage_offices', 'get_sage_offices_data');

function get_sage_offices_data()
{
    // ðŸ”‘ Replace with your TEST API key
    $api_key = 'uImlySJZXg0^PQvw@m&FrpBBK';

    // ðŸ§ª Test environment endpoint
    $url = 'https://api.mysage.mobi/api/Offices';

    // Prepare request arguments
    $args = array(
        'headers' => array(
            'Authorization' => 'Bearer ' . $api_key,
            'Content-Type'  => 'application/json'
        ),
        'timeout' => 30
    );

    // Make API request
    $response = wp_remote_get($url, $args);

    if (is_wp_error($response)) {
        return '<p style="color:red;">Error: ' . esc_html($response->get_error_message()) . '</p>';
    }

    $code = wp_remote_retrieve_response_code($response);
    $body = wp_remote_retrieve_body($response);

    if ($code !== 200) {
        return '<p style="color:red;">API Error (' . $code . '): ' . esc_html($body) . '</p>';
    }

    $data = json_decode($body, true);

    if (empty($data) || ! is_array($data)) {
        return '<p style="color:orange;">No office data found.</p>';
    }
}
//================================================

add_image_size('custom-thumb', 800, 800, true);


// Email Signature for using GF form date 13-11-2025

add_filter('gform_pre_render_2', 'populate_locations_dropdown');
add_filter('gform_pre_validation_2', 'populate_locations_dropdown');
add_filter('gform_pre_submission_filter_2', 'populate_locations_dropdown');
add_filter('gform_admin_pre_render_2', 'populate_locations_dropdown');

function populate_locations_dropdown($form)
{
    $page_id = get_the_ID();

    foreach ($form['fields'] as &$field) {
        if ($field->id == 11 && $field->type == 'select') {
            $choices = array();

            $choices[] = array(
                'text'       => '-- Select --',
                'value'      => '',
                'isSelected' => true,
            );

            $main_location_title   = get_field('location_title', $page_id);
            $main_location_details = get_field('location_details', $page_id);

            if ($main_location_title) {
                $label = $main_location_title;
                if ($main_location_details) {
                    $label .= ' - ' . $main_location_details;
                }

                $choices[] = array(
                    'text'  => $label,
                    'value' => 'main_location' . $page_id,
                );
            }

            $locations = get_posts(array(
                'post_type'      => 'locations',
                'posts_per_page' => -1,
                'orderby'        => 'title',
                'order'          => 'ASC',
            ));

            foreach ($locations as $location) {
                $choices[] = array(
                    'text'  => $location->post_title,
                    'value' => $location->ID,
                );
            }

            $field->choices = $choices;
        }
    }

    return $form;
}

// Session handling
add_action('init', function () {
    if (! session_id()) {
        session_start();
    }
});

// Store form data in session
add_action('gform_after_submission_2', 'store_form_data_in_session', 10, 2);
function store_form_data_in_session($entry, $form)
{
    if (!session_id()) {
        session_start();
    }

    $location_value = rgar($entry, '11');
    $page_id = get_the_ID();

    $main_location_title   = get_field('location_title', $page_id);

    if ($location_value === 'main_location' . $page_id) {
        $office_name   = $main_location_title;
        $office_post_id = '';
    } else {
        $location_post = get_post($location_value);
        $office_name   = $location_post ? $location_post->post_title : '';
        $office_post_id = $location_value;
    }

    $_SESSION['gf_submission'] = array(
        'first_name'       => rgar($entry, '1.3'),
        'last_name'        => rgar($entry, '4.6'),
        'title'            => rgar($entry, '5'),
        'mobile'           => rgar($entry, '7'),
        'office-extension' => rgar($entry, '8'),
        'office'           => $office_name,
        'office_post_id'   => $office_post_id,
        'email'            => rgar($entry, '6'),
        'page_id'          => $page_id,
    );
}

// AJAX handler
add_action('wp_ajax_my_custom_gf_ajax', 'my_custom_gf_ajax');
add_action('wp_ajax_nopriv_my_custom_gf_ajax', 'my_custom_gf_ajax');

function my_custom_gf_ajax()
{
    if (!session_id()) {
        session_start();
    }

    if (empty($_SESSION['gf_submission'])) {
        wp_send_json_error('No session data found. Please submit the form first.');
        return;
    }

    $data = $_SESSION['gf_submission'];

    $image_url    = esc_url(get_stylesheet_directory_uri() . '/sage-dental-logo-signature.png');
    $first_name   = esc_html($data['first_name']);
    $last_name    = esc_html($data['last_name']);
    $title        = esc_html($data['title']);
    $mobile       = esc_html($data['mobile']);
    $extension    = esc_html($data['office-extension']);
    $email        = esc_html($data['email']);
    $office_name  = esc_html($data['office']);

    // Address handling
    $address_block = '';
    $location_id = intval($data['office_post_id']);

    if ($location_id > 0) {
        $location_post = get_post($location_id);
        if ($location_post) {
            $street  = esc_html(get_field('address_1', $location_post->ID));
            $street2 = esc_html(get_field('address_2', $location_post->ID));
            $city    = esc_html(get_field('city', $location_post->ID));
            $state   = esc_html(get_field('state', $location_post->ID));
            $zip     = esc_html(get_field('zip', $location_post->ID));

            $address_block = "{$street}" . ($street2 ? ", {$street2}" : "") . "<br>";
            $address_block .= "{$city}, {$state} {$zip}";
        }
    } else {
        $page_id = isset($data['page_id']) ? intval($data['page_id']) : 0;
        if ($page_id) {
            $address_1 = esc_html(get_field('address_1', $page_id));
            $city     = esc_html(get_field('city', $page_id));
            $state    = esc_html(get_field('state', $page_id));
            $zip      = esc_html(get_field('zip', $page_id));

            $address_block = $address_1 . "<br>" . "{$city}, {$state} {$zip}";
        }
    }

    // Phone blocks
    $mobile_block = $mobile ? "M: {$mobile}" : '';
    $extension_block = $extension ? "O: {$extension}" : '';
    $site_url = esc_url(site_url());

    // HTML template
    $return_html = <<<HTML
<div id="gf-submission-content" class="gf-submission-data">
<table class="email_sign_out" cellpadding="0" cellspacing="0" border="0" width="460" style="background:#fff;margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width: 460px;">
<tbody>
    <tr>
        <td width="140" style="vertical-align: middle;border:none;background:#fff;margin:0;padding:0; mso-line-height-rule:exactly; line-height:15px;width:140px;border-right: 4px solid #d8d9d8;padding: 10px;">
        <a href="{$site_url}" style="height: 100px;width: 100px;display: block;" ><img src="https://sub.simpleseogroup.co/wp-content/uploads/2025/11/sage-dental-logo-signature.png" width="100"></a><br><br>
        </td>
        <td width="300" style="border:none;background:#fff;margin:0;padding:0;mso-line-height-rule:exactly; line-height:18px;width:300px;color:#707070; padding: 10px 0 10px 35px; border-left: none;">
            <div id="signNameDiv">
            <span style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-weight:bold; font-family: Gotham,Arial, sans-serif; font-size: 14px;color: #7e7e7e;text-transform: capitalize;" name="sig_name" id="sig_name">{$first_name} {$last_name}</span>
            </div>
             <div id="signNameTitle">
            <span name="sig_title" id="sig_title" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-size:12px; font-weight:normal; color:#7e7e7e;">{$title}</span>
            </div>
            <div id="signNameMobilePhone">
            <span name="sig_mobile_phone" id="sig_mobile_phone" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-size:12px; color: #7e7e7e;">{$mobile_block}</span>
            </div>
             <div id="signNameOfficePhone">
            <span name="sig_office_phone" id="sig_office_phone" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-size:12px; color: #7e7e7e;">{$extension_block}</span>
            </div>
            <div id="signNameEmail">
                <span name="sig_email" id="sig_email" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-size:12px; color: #7e7e7e;"><a href="mailto:{$email}" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-size:12px;color:#0078e3;display:block;outline:none;">{$email}</a></span>
            </div>
            <div id="signNameButton">
                <span style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:20px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif';text-decoration:underline; font-weight:normal; font-size:12px;background-color:none;background:none"><a href="{$site_url}" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;font-size:12px;color:#0078e3;padding-bottom:15px;display:block;outline:none;">mysagedental.com</a></span>
            </div>
             <div id="signNameOfficeName">
            <span name="sig_office_name" id="sig_office_name" style="font-weight:bold;margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-weight:bold; font-size:12px;color:#484848;">{$office_name}</span>
            </div>
             <div id="signNameOfficeAddress">
            <span name="sig_office_address" id="sig_office_address" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;font-family: Gotham, Arial, 'Helvetica Neue', Helvetica, 'sans-serif'; font-weight:normal; font-size:10px;color:#707070;">{$address_block}</span>
            </div>
        </td>
    </tr>
</tbody>
</table>
 <table width="220" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width:220px;margin-top:19px" cellpadding="0" cellspacing="0" border="0">
    <tbody>
	<!--[Social Icons]-->
        <tr>
            <td width="40" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width:40px;padding-right: 15px; border: none; background: none;">
  <a href="https://www.linkedin.com/company/sage-dental-southeast-florida" aria-label="Visit Sage Dental on LinkedIn">
    <img src="{$site_url}/wp-content/uploads/2025/11/linkedIn-sized.png" width="40" alt="" aria-hidden="true">
  </a>
</td>

<td width="40" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width:40px;padding-right: 15px; border: none; background: none;">
  <a href="https://twitter.com/MySageDental" aria-label="Visit Sage Dental on X/Twitter">
    <img src="{$site_url}/wp-content/uploads/2025/11/Twitter-Sized.png" width="40" alt="" aria-hidden="true">
  </a>
</td>

<td width="40" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width:40px;padding-right: 15px; border: none; background: none;">
  <a href="https://www.instagram.com/mysagedental/" aria-label="Visit Sage Dental on Instagram">
    <img src="{$site_url}/wp-content/uploads/2025/11/insta-icon.png" width="40" alt="" aria-hidden="true">
  </a>
</td>

<td width="40" style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:15px;width:40px; border: none; background: none;">
  <a href="https://www.facebook.com/mysagedental/" aria-label="Visit Sage Dental on Facebook">
    <img src="{$site_url}/wp-content/uploads/2025/11/facebook_Sized.png" width="40" alt="" aria-hidden="true">
  </a>
</td>

        </tr>
		<!--[END Social Icons]-->
    </tbody>
</table>

<div style="margin:10px 0 0 0;padding:0;mso-line-height-rule:exactly; line-height:16px;max-width:600px;text-align: justify;">
    <p style="margin:0;padding:0;mso-line-height-rule:exactly; line-height:16px;font-size:10px;">This e-mail, and any attachment(s) to it, contains privileged and confidential information intended only for the user of the individual or entity named on the e-mail. If the reader of this e-mail is not the intended recipient, or the employee or agent responsible for delivering it to the intended recipient, you are hereby notified that reading, disseminating or using any of the information contained herein is strictly prohibited. If you have received this e-mail in error, please immediately return it to the sender and delete it from your system.</p>
</div>
</div>
HTML;

    unset($_SESSION['gf_submission']);
    wp_send_json_success($return_html);
}

// Enqueue scripts and localize AJAX URL
add_action('wp_enqueue_scripts', 'enqueue_gf_ajax_script');
function enqueue_gf_ajax_script()
{
    wp_localize_script('jquery', 'gf_ajax_object', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}

// Shortcode to display form data
add_shortcode('show_gf_submission', 'display_and_clear_form_data');
function display_and_clear_form_data()
{
    if (!session_id()) {
        session_start();
    }

    if (empty($_SESSION['gf_submission'])) {
        return '<div id="submission-display"><p>No form data found. Please submit the form first.</p></div>';
    }

    return '<div id="submission-display"><p>Loading signature...</p></div>';
}

// 

// Add rewrite rule to recognize CPT slug at root level

function change_locations_permalink($url, $post)
{
    if (
        $post->post_type !== 'locations' ||
        $post->post_status !== 'publish'
    ) {
        return $url;
    }

    // Get the language of THIS location post.
    $language = apply_filters(
        'wpml_post_language_details',
        null,
        $post->ID
    );

    $language_code = !empty($language['language_code'])
        ? $language['language_code']
        : 'en';

    // Base URL without /locations/
    $location_url = home_url('/' . $post->post_name . '/');

    // Spanish location
    if ($language_code === 'es') {
        $location_url = home_url('/es/' . $post->post_name . '/');
    }

    return $location_url;
}

add_filter(
    'post_type_link',
    'change_locations_permalink',
    10,
    2
);


function locations_fix_query($query)
{
    if (
        is_admin() ||
        !$query->is_main_query()
    ) {
        return;
    }

    $request_uri = $_SERVER['REQUEST_URI'];
    $request_path = trim(parse_url($request_uri, PHP_URL_PATH), '/');

    // Remove WordPress installation path: /sage
    $home_path = trim(parse_url(home_url('/'), PHP_URL_PATH), '/');

    if ($home_path && strpos($request_path, $home_path . '/') === 0) {
        $request_path = substr($request_path, strlen($home_path) + 1);
    }

    // Remove WPML language prefix
    $language_code = apply_filters('wpml_current_language', null);

    if ($language_code && $language_code !== 'en') {
        $prefix = $language_code . '/';

        if (strpos($request_path, $prefix) === 0) {
            $request_path = substr($request_path, strlen($prefix));
        }
    }

    $slug = trim($request_path, '/');

    // Only handle single-level location URLs
    if (!$slug || strpos($slug, '/') !== false) {
        return;
    }

    // Don't interfere with normal pages
    if ($slug === 'find-locations') {
        return;
    }

    /*
     * First find the location regardless of WPML language.
     */
    $locations = get_posts([
        'post_type'      => 'locations',
        'name'           => $slug,
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'suppress_filters' => true,
    ]);

    if (empty($locations)) {
        return;
    }

    $location_id = $locations[0]->ID;

    /*
     * If Spanish, get the Spanish translation of this location.
     */
    if ($language_code && $language_code !== 'en') {

        $translated_id = apply_filters(
            'wpml_object_id',
            $location_id,
            'locations',
            true,
            $language_code
        );

        if ($translated_id) {
            $location_id = $translated_id;
        }
    }

    $query->set('post_type', 'locations');
    $query->set('p', $location_id);
    $query->set('name', '');
}

add_action('pre_get_posts', 'locations_fix_query');


function fix_locations_language_switcher($languages)
{
    if (empty($languages)) {
        return $languages;
    }

    if (!is_singular('locations')) {
        return $languages;
    }

    $current_location_id = get_queried_object_id();

    if (!$current_location_id) {
        return $languages;
    }

    foreach ($languages as &$language) {

        $language_code = $language['language_code'];

        // Get translated location ID.
        $translated_id = apply_filters(
            'wpml_object_id',
            $current_location_id,
            'locations',
            true,
            $language_code
        );

        if (!$translated_id) {
            continue;
        }

        $translated_post = get_post($translated_id);

        if (!$translated_post) {
            continue;
        }

        // Build clean location URL.
        if ($language_code === 'es') {
            $language['url'] = home_url(
                '/es/' . $translated_post->post_name . '/'
            );
        } else {
            $language['url'] = home_url(
                '/' . $translated_post->post_name . '/'
            );
        }
    }

    return $languages;
}

add_filter(
    'icl_ls_languages',
    'fix_locations_language_switcher'
);


// Add rewrite rule to recognize CPT slug at root level 
function change_dma_pages_permalink($url, $post)
{
    if ($post->post_type === 'dma-pages' && $post->post_status === 'publish') {
        return home_url('/' . $post->post_name . '/');
    }
    return $url;
}
add_filter('post_type_link', 'change_dma_pages_permalink', 10, 2);


function dma_pages_fix_query($query)
{
    if (!is_admin() && $query->is_main_query() && isset($query->query['name'])) {
        $slug = $query->query['name'];

        $dma_page = get_page_by_path($slug, OBJECT, 'dma-pages');

        if ($dma_page) {
            $query->set('post_type', 'dma-pages');
            $query->set('p', $dma_page->ID);
        }
    }
}
add_action('pre_get_posts', 'dma_pages_fix_query');

// Strip UTM parameters from frontend URLs and redirect to clean URL
// add_action('template_redirect', function () {
// 	if (is_admin() || wp_doing_ajax()) {
// 		return;
// 	}
// 	if (empty($_GET)) {
// 		return;
// 	}
// 	$current_path = strtok($_SERVER['REQUEST_URI'], '?');
// 	$excluded_paths = [
// 		'/insurance/kids-new-tampa/',
// 		'/kids-new-tampa/'
// 	];
// 	if (in_array($current_path, $excluded_paths)) {
// 		return; 
// 	}
// 	$clean_params = [];
// 	$had_utm      = false;
// 	foreach ($_GET as $key => $value) {
// 		if (stripos($key, 'utm_') === 0) {
// 			$had_utm = true;
// 			continue; 
// 		}
// 		$clean_params[$key] = $value;
// 	}
// 	if (!$had_utm) {
// 		return;
// 	}
// 	$path = strtok($_SERVER['REQUEST_URI'], '?');
// 	$clean_url = home_url($path);
// 	if (!empty($clean_params)) {
// 		$clean_url = add_query_arg($clean_params, $clean_url);
// 	}
// 	$current_url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
// 	if ($current_url === $clean_url) {
// 		return;
// 	}
// 	wp_redirect($clean_url, 301);
// 	exit;
// });


// function file rediections 301 




add_filter('nav_menu_link_attributes', function ($atts, $item, $args) {
    if ($args->theme_location === 'primary') {
        $atts['class'] = 'nav-link'; // a tag class
    }
    return $atts;
}, 10, 3);




function custom_format_slug($slug)
{
    $slug = str_replace(array('-', '_'), ' ', $slug);
    return ucwords($slug);
}

function custom_breadcrumbs_shortcode()
{

$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$home_label = $is_spanish ? 'Inicio' : 'Home';

    global $post;

    if (!isset($post) || !is_object($post)) {
        return '';
    }

    $output = '<nav aria-label="Breadcrumb" class="custom-breadcrumbs">';

    // Home
    $output .= '<a href="' . esc_url(home_url('/')) . '" class="breadcrumb-home" aria-label="Breadcrumbs Home">';
    $output .= '<span class="span-test-bredcrum">';
    $output .= '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none" aria-hidden="true" focusable="false">
    <path d="M10.1798 15.535V9.41518C10.1798 9.2123 10.0992 9.01772 9.95574 8.87426C9.81228 8.7308 9.6177 8.6502 9.41482 8.6502H6.35488C6.152 8.6502 5.95742 8.7308 5.81396 8.87426C5.6705 9.01772 5.5899 9.2123 5.5899 9.41518V15.535M1 7.12023C0.999947 6.89767 1.04845 6.67778 1.14212 6.4759C1.2358 6.27402 1.37239 6.095 1.54237 5.95134L6.89726 1.36144C7.1734 1.12805 7.52329 1 7.88485 1C8.24641 1 8.5963 1.12805 8.87244 1.36144L14.2273 5.95134C14.3973 6.095 14.5339 6.27402 14.6276 6.4759C14.7213 6.67778 14.7698 6.89767 14.7697 7.12023V14.0051C14.7697 14.4109 14.6085 14.8 14.3216 15.0869C14.0347 15.3739 13.6455 15.535 13.2397 15.535H2.52997C2.12419 15.535 1.73504 15.3739 1.44812 15.0869C1.16119 14.8 1 14.4109 1 14.0051V7.12023Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg> ' . esc_html($home_label) . '</span>';
    $output .= '</a>';

    // Pages
    if (is_page()) {
        $parents = array_reverse(get_post_ancestors($post->ID));

        foreach ($parents as $parent) {
            $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
            $output .= '<a href="' . esc_url(get_permalink($parent)) . '" class="breadcrumb-parent" aria-label="' . esc_html(get_the_title($parent)) . '" >' . esc_html(get_the_title($parent)) . '</a>';
        }

        $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
        $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . esc_html(get_the_title($post->ID)) . '</span></span>';
    }

    // Single posts + Custom Post Types
    elseif (is_singular()) {
        $post_type = get_post_type($post);

        // Normal blog post
        if ($post_type === 'post') {
            $categories = get_the_category($post->ID);

            if (!empty($categories)) {
                $primary_category = $categories[0];
                $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
                $output .= '<a href="' . esc_url(get_category_link($primary_category->term_id)) . '" class="breadcrumb-category">' . esc_html($primary_category->name) . '</a>';
            }

            $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
            $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . get_the_title($post->ID) . '</span></span>';
        } else {
            // Custom Post Type single
            $post_type_obj = get_post_type_object($post_type);

            if ($post_type_obj) {
                $archive_label = $post_type_obj->labels->name;

                
                $archive_link  = get_post_type_archive_link($post_type);

                // Custom label for dental_services
                if ($post_type === 'dental_services') {
                    $archive_label = 'Dental Services';
                }

                if ($archive_link) {
                    $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
                    $output .= '<a href="' . esc_url($archive_link) . '" class="breadcrumb-posttype">' . esc_html($archive_label) . '</a>';
                } else {
                    $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
                    $output .= '<span class="breadcrumb-posttype">' . esc_html($archive_label) . '</span>';
                }
            }

            // Current item slug based
            // $slug_text = custom_format_slug($post->post_name);

            // $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
            // $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . esc_html($slug_text) . '</span></span>';
            $post_title = get_the_title($post->ID);
            // Decode HTML entities to show & correctly, then escape for security
            $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
            $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . esc_html(html_entity_decode($post_title, ENT_QUOTES, 'UTF-8')) . '</span></span>';
        }
    }

    // Category archive
    elseif (is_category()) {
        $category = get_queried_object();
        $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
        $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . esc_html($category->name) . '</span></span>';
    }

    // Taxonomy archive
    elseif (is_tax()) {
        $term = get_queried_object();

        if (!empty($term->taxonomy)) {
            $taxonomy = get_taxonomy($term->taxonomy);

            if (!empty($taxonomy->object_type[0])) {
                $post_type = get_post_type_object($taxonomy->object_type[0]);

                if ($post_type) {
                    $label = $post_type->labels->name;

                    if ($post_type->name === 'dental_services') {
                        $label = 'Dental Services';
                    }

                    $archive_link = get_post_type_archive_link($post_type->name);

                    if ($archive_link) {
                        $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
                        $output .= '<a href="' . esc_url($archive_link) . '" class="breadcrumb-posttype" aria-label="' . esc_attr($post_type->name) . '">' . esc_html($label) . '</a>';
                    }
                }
            }
        }

        $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
        $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">' . esc_html($term->name) . '</span></span>';
    }

    // Blog home
    elseif (is_home() || is_front_page()) {
        $output .= '<span class="breadcrumb-separator" aria-hidden="true"> / </span>';
        $output .= '<span class="breadcrumb-current" aria-current="page"><span class="main-parent-text">Blog</span></span>';
    }

    $output .= '</nav>';

    return $output;
}
add_shortcode('custom_breadcrumbs', 'custom_breadcrumbs_shortcode');


add_filter('paginate_links', 'add_inner_span_to_all_pages', 10, 1);
function add_inner_span_to_all_pages($link)
{

    // Wrap CURRENT page number
    if (strpos($link, 'page-numbers current') !== false) {
        return preg_replace(
            '/>(\d+)</',
            '><span>$1</span><',
            $link
        );
    }

    // Wrap normal page numbers (anchors)
    if (preg_match('/<a[^>]*class="[^"]*page-numbers[^"]*"/', $link)) {
        return preg_replace(
            '/>(\d+)</',
            '><span>$1</span><',
            $link
        );
    }

    return $link;
}


add_shortcode('debug_missing_coords', function () {
    global $wpdb;

    $output = '<div style="background:#f0f0f0; padding:20px; border:2px solid #333;">';
    $output .= '<h2>Location Coordinates Debug Report</h2>';

    // 1. Get all published locations
    $all_locations = get_posts([
        'post_type'      => 'locations',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'fields'         => 'ids'
    ]);

    $output .= '<p><strong>Total published locations:</strong> ' . count($all_locations) . '</p>';

    // 2. Count with NULL or empty coordinates
    $locations_with_null_coords = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            pm_lat.meta_value as latitude,
            pm_lng.meta_value as longitude
        FROM {$wpdb->posts} p
        LEFT JOIN {$wpdb->postmeta} pm_lat ON (p.ID = pm_lat.post_id AND pm_lat.meta_key = 'latitude')
        LEFT JOIN {$wpdb->postmeta} pm_lng ON (p.ID = pm_lng.post_id AND pm_lng.meta_key = 'longitude')
        WHERE p.post_type = 'locations' 
        AND p.post_status = 'publish'
        AND (
            pm_lat.meta_value IS NULL 
            OR pm_lat.meta_value = ''
            OR pm_lng.meta_value IS NULL 
            OR pm_lng.meta_value = ''
        )
        ORDER BY p.ID
    ");

    $output .= '<p><strong>Locations with NULL or empty coordinates:</strong> ' . count($locations_with_null_coords) . '</p>';

    // 3. Count with zero coordinates (0, 0.0, 0.000000)
    $locations_with_zero_coords = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            pm_lat.meta_value as latitude,
            pm_lng.meta_value as longitude
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm_lat ON (p.ID = pm_lat.post_id AND pm_lat.meta_key = 'latitude')
        INNER JOIN {$wpdb->postmeta} pm_lng ON (p.ID = pm_lng.post_id AND pm_lng.meta_key = 'longitude')
        WHERE p.post_type = 'locations' 
        AND p.post_status = 'publish'
        AND (
            (pm_lat.meta_value = '0' OR pm_lat.meta_value = '0.0' OR pm_lat.meta_value = '0.000000')
            OR 
            (pm_lng.meta_value = '0' OR pm_lng.meta_value = '0.0' OR pm_lng.meta_value = '0.000000')
        )
        ORDER BY p.ID
    ");

    $output .= '<p><strong>Locations with zero coordinates (0, 0.0, 0.000000):</strong> ' . count($locations_with_zero_coords) . '</p>';

    // 4. Count with valid coordinates (not null, not empty, not zero)
    $locations_with_valid_coords = $wpdb->get_results("
        SELECT 
            p.ID,
            p.post_title,
            pm_lat.meta_value as latitude,
            pm_lng.meta_value as longitude
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm_lat ON (p.ID = pm_lat.post_id AND pm_lat.meta_key = 'latitude')
        INNER JOIN {$wpdb->postmeta} pm_lng ON (p.ID = pm_lng.post_id AND pm_lng.meta_key = 'longitude')
        WHERE p.post_type = 'locations' 
        AND p.post_status = 'publish'
        AND pm_lat.meta_value != ''
        AND pm_lng.meta_value != ''
        AND pm_lat.meta_value != '0'
        AND pm_lng.meta_value != '0'
        AND pm_lat.meta_value != '0.0'
        AND pm_lng.meta_value != '0.0'
        AND pm_lat.meta_value != '0.000000'
        AND pm_lng.meta_value != '0.000000'
        AND pm_lat.meta_value IS NOT NULL
        AND pm_lng.meta_value IS NOT NULL
        ORDER BY p.ID
    ");

    $output .= '<p><strong>Locations with valid (non-zero) coordinates:</strong> ' . count($locations_with_valid_coords) . '</p>';

    // 5. Show the missing/null ones in detail
    if (!empty($locations_with_null_coords)) {
        $output .= '<h3>Locations with NULL or Empty Coordinates:</h3>';
        $output .= '<table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">';
        $output .= '<tr style="background:#ddd;">
            <th>ID</th>
            <th>Title</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Edit Link</th>
        </tr>';

        foreach ($locations_with_null_coords as $location) {
            $edit_link = admin_url('post.php?post=' . $location->ID . '&action=edit');
            $lat_display = ($location->latitude === NULL) ? 'NULL' : "'" . $location->latitude . "'";
            $lng_display = ($location->longitude === NULL) ? 'NULL' : "'" . $location->longitude . "'";

            $output .= "<tr>
                <td>{$location->ID}</td>
                <td>{$location->post_title}</td>
                <td style='color:red;'>{$lat_display}</td>
                <td style='color:red;'>{$lng_display}</td>
                <td><a href='{$edit_link}' target='_blank'>Edit</a></td>
            </tr>";
        }
        $output .= '</table>';
    }

    // 6. Show the zero coordinate ones
    if (!empty($locations_with_zero_coords)) {
        $output .= '<h3>Locations with Zero Coordinates:</h3>';
        $output .= '<table border="1" cellpadding="8" style="border-collapse: collapse; width: 100%;">';
        $output .= '<tr style="background:#ddd;">
            <th>ID</th>
            <th>Title</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Edit Link</th>
        </tr>';

        foreach ($locations_with_zero_coords as $location) {
            $edit_link = admin_url('post.php?post=' . $location->ID . '&action=edit');

            $output .= "<tr>
                <td>{$location->ID}</td>
                <td>{$location->post_title}</td>
                <td style='color:orange;'>{$location->latitude}</td>
                <td style='color:orange;'>{$location->longitude}</td>
                <td><a href='{$edit_link}' target='_blank'>Edit</a></td>
            </tr>";
        }
        $output .= '</table>';
    }

    // 7. Summary
    $total_with_coordinate_issues = count($locations_with_null_coords) + count($locations_with_zero_coords);
    $output .= '<h3>Summary:</h3>';
    $output .= '<ul>';
    $output .= '<li>Total Published Locations: ' . count($all_locations) . '</li>';
    $output .= '<li>Locations with valid coordinates: ' . count($locations_with_valid_coords) . '</li>';
    $output .= '<li>Locations with NULL/empty coordinates: ' . count($locations_with_null_coords) . '</li>';
    $output .= '<li>Locations with zero coordinates: ' . count($locations_with_zero_coords) . '</li>';
    $output .= '<li><strong>TOTAL with coordinate issues: ' . $total_with_coordinate_issues . '</strong></li>';
    $output .= '</ul>';

    $output .= '</div>';

    return $output;
});



// Insurance Provider Data Date: 04-02-2026


function create_search_log_table()
{

    global $wpdb;
    $table_name = $wpdb->prefix . 'insurance_search_log';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        search_term varchar(255) NOT NULL,
        user_ip varchar(45) DEFAULT NULL,
        found boolean DEFAULT false,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY created_at_idx (created_at),
        KEY found_idx (found)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Hook to create table
register_activation_hook(__FILE__, 'create_search_log_table');
add_action('init', 'create_search_log_table');



// ==================== AJAX HANDLER - FIXED VERSION ====================

// function search_insurance_provider() {
//     // Security check
//     check_ajax_referer('insurance_search_nonce', 'security');

//     $search_term = sanitize_text_field($_POST['search_term']);
//     $action_type = isset($_POST['action_type']) ? sanitize_text_field($_POST['action_type']) : 'search';
//     $phone_number = '(855) 697-2439';
//     $website_url = site_url('book-an-appointment');

//     // Get user IP
//     $user_ip = 'no';

//     global $wpdb;
//     $table_name = $wpdb->prefix . 'insurance_search_log';

//     $found = false;
//     $insurance_name = '';
//     $suggestions = array();

//     if (strlen($search_term) >= 2) {
//         // Decode HTML entities (fix for "Department of Veterans Affairs &#8211; Optum Health")
//         $search_term_decoded = html_entity_decode($search_term, ENT_QUOTES, 'UTF-8');
//         $search_term_clean = trim($search_term_decoded);

//         // Get matches - First try exact match
//         $args = array(
//             'post_type' => 'insurance-provider',
//             'post_status' => 'publish',
//             'posts_per_page' => 10,
//             's' => $search_term_clean
//         );

//         $query = new WP_Query($args);

//         // If no results with search, try exact title match
//         if (!$query->have_posts()) {
//             $exact_args = array(
//                 'post_type' => 'insurance-provider',
//                 'post_status' => 'publish',
//                 'posts_per_page' => 10,
//                 'title' => $search_term_clean
//             );
//             $exact_query = new WP_Query($exact_args);

//             if ($exact_query->have_posts()) {
//                 $query = $exact_query;
//             }
//         }

//         if ($query->have_posts()) {
//             $found = true;
//             $insurance_name = get_the_title($query->posts[0]);

//             // Get suggestions
//             while ($query->have_posts()) {
//                 $query->the_post();
//                 $suggestions[] = array(
//                     'id' => get_the_ID(),
//                     'title' => html_entity_decode(get_the_title(), ENT_QUOTES, 'UTF-8'),
//                     'raw_title' => get_the_title()
//                 );
//             }
//         }

//         wp_reset_postdata();

//         // Only log when it's a final search (not for suggestions)
//         if ($action_type === 'search') {
//             $wpdb->insert(
//                 $table_name,
//                 array(
//                     'search_term' => $search_term_clean,
//                     'user_ip' => $user_ip,
//                     'found' => $found
//                 )
//             );
//         }

//         // Prepare response
//         if ($found) {
//             $response = array(
//                 'success' => true,
//                 'found' => true,
//                 'message' => "We accept <strong>" . esc_html($insurance_name) . "</strong> plans! Let's get your appointment booked and confirm your insurance in greater detail. <br/><br/> <a href='{$website_url}'>Click here</a> to schedule online or simply call our team at <strong><a href='tel:{$phone_number}'>{$phone_number}</a></strong> to get your appointment booked today!",
//                 'insurance_name' => $insurance_name,
//                 'suggestions' => $suggestions
//             );
//         } else {
//             // For suggestions, don't return message
//             if ($action_type === 'search') {
//                 $response = array(
//                     'success' => true,
//                     'found' => false,
//                     'message' => "Thank you for sharing your insurance information! We need a few more details to fully verify the coverage for your plan. Please contact our patient support team atâ€¯ <strong><a href='tel:{$phone_number}'>{$phone_number}</a></strong> and weâ€™ll get it sorted! ",
//                     'suggestions' => array()
//                 );
//             } else {
//                 $response = array(
//                     'success' => true,
//                     'found' => false,
//                     'suggestions' => array()
//                 );
//             }
//         }
//     } else {
//         $response = array(
//             'success' => false,
//             'error' => 'Please enter at least 2 characters to search'
//         );
//     }

//     wp_send_json($response);
// }

// add_action('wp_ajax_search_insurance_provider', 'search_insurance_provider');
// add_action('wp_ajax_nopriv_search_insurance_provider', 'search_insurance_provider');

function search_insurance_provider() {
    // Security check
    check_ajax_referer('insurance_search_nonce', 'security');
    
    $is_spanish = apply_filters('wpml_current_language', null) === 'es';

    $search_term = sanitize_text_field($_POST['search_term']);
    $action_type = isset($_POST['action_type']) ? sanitize_text_field($_POST['action_type']) : 'search';


    // Get language directly from AJAX request
    $current_language = isset($_POST['language'])
        ? sanitize_text_field($_POST['language'])
        : 'en';

         $is_spanish = ($current_language === 'es');

    $phone_number = '(855) 697-2439';
    //$website_url = site_url('book-an-appointment');
    $website_url = $is_spanish
        ? site_url('/es/agenda-una-cita/')
        : site_url('/book-an-appointment/');
    
    // Get user IP
    $user_ip = $_SERVER['REMOTE_ADDR'] ?? 'no';
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'insurance_search_log';
    
    $found = false;
    $insurance_name = '';
    $suggestions = array();
    
    if (strlen($search_term) >= 2) {
        // Decode HTML entities
        $search_term_decoded = html_entity_decode($search_term, ENT_QUOTES, 'UTF-8');
        $search_term_clean = trim($search_term_decoded);
        
        // FIRST: Try exact match on title (using direct database query to be sure)
        $exact_query = new WP_Query(array(
            'post_type' => 'insurance-provider',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'meta_query' => array(
                array(
                    'key' => '_wp_page_template', // This ensures we're only getting insurance-provider posts
                    'compare' => 'EXISTS'
                )
            ),
            's' => '', // Empty s parameter to disable default search
            'search_title' => $search_term_clean // Custom parameter
        ));
        
        // Modify the WHERE clause for exact title match
        add_filter('posts_where', function($where, $query) use ($search_term_clean) {
            global $wpdb;
            if ($query->get('search_title')) {
                $where .= $wpdb->prepare(" AND {$wpdb->posts}.post_title = %s", $search_term_clean);
            }
            return $where;
        }, 10, 2);
        
        $exact_query = new WP_Query(array(
            'post_type' => 'insurance-provider',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'search_title' => $search_term_clean
        ));
        
        // Remove the filter after use
        remove_all_filters('posts_where');
        
        if ($exact_query->have_posts()) {
            // Found exact match
            $found = true;
            $insurance_name = get_the_title($exact_query->posts[0]);
            $suggestions[] = array(
                'id' => $exact_query->posts[0]->ID,
                'title' => html_entity_decode(get_the_title($exact_query->posts[0]), ENT_QUOTES, 'UTF-8'),
                'raw_title' => get_the_title($exact_query->posts[0])
            );
        } else {
            // SECOND: Search in title and tags using direct database query
            $search_term_like = '%' . $wpdb->esc_like($search_term_clean) . '%';
            
            // Query to search in post titles
            $title_results = $wpdb->get_results($wpdb->prepare("
                SELECT ID, post_title
                FROM {$wpdb->posts}
                WHERE post_type = 'insurance-provider'
                AND post_status = 'publish'
                AND post_title LIKE %s
                LIMIT 10
            ", $search_term_like));
            
            // Query to search in tags (taxonomy)
            $tag_results = $wpdb->get_results($wpdb->prepare("
                SELECT DISTINCT p.ID, p.post_title
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
                INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
                WHERE p.post_type = 'insurance-provider'
                AND p.post_status = 'publish'
                AND tt.taxonomy = 'insurance-tag'
                AND t.name LIKE %s
                LIMIT 10
            ", $search_term_like));
            
            // Combine results (avoid duplicates)
            $all_results = array();
            foreach ($title_results as $result) {
                $all_results[$result->ID] = $result;
            }
            foreach ($tag_results as $result) {
                $all_results[$result->ID] = $result;
            }
            
            // Convert back to array
            $all_results = array_values($all_results);
            
            if (!empty($all_results)) {
                // Check if we have an exact match for search action
                if ($action_type === 'search') {
                    $search_term_lower = strtolower($search_term_clean);
                    
                    foreach ($all_results as $result) {
                        $title_lower = strtolower($result->post_title);
                        
                        // Exact title match
                        if ($title_lower === $search_term_lower) {
                            $found = true;
                            $insurance_name = $result->post_title;
                            break;
                        }
                        
                        // Check tags for exact match
                        $tags = wp_get_post_terms($result->ID, 'insurance-tag', array('fields' => 'names'));
                        foreach ($tags as $tag) {
                            if (strtolower($tag) === $search_term_lower) {
                                $found = true;
                                $insurance_name = $result->post_title;
                                break 2;
                            }
                        }
                    }
                    
                    // If no exact match but we have results, check if any title starts with search term
                    if (!$found) {
                        foreach ($all_results as $result) {
                            $title_lower = strtolower($result->post_title);
                            if (strpos($title_lower, $search_term_lower) === 0) {
                                $found = true;
                                $insurance_name = $result->post_title;
                                break;
                            }
                        }
                    }
                }
                
                // Build suggestions
                foreach ($all_results as $result) {
                    $suggestions[] = array(
                        'id' => $result->ID,
                        'title' => html_entity_decode($result->post_title, ENT_QUOTES, 'UTF-8'),
                        'raw_title' => $result->post_title
                    );
                }
            }
        }
        
        wp_reset_postdata();
        
        // Only log when it's a final search (not for suggestions)
        if ($action_type === 'search') {
            $wpdb->insert(
                $table_name,
                array(
                    'search_term' => $search_term_clean,
                    'user_ip' => $user_ip,
                    'found' => $found
                )
            );
        }
        
        // Prepare response
nocache_headers();

$requested_language = isset($_POST['language'])
    ? sanitize_key($_POST['language'])
    : 'en';

$is_spanish = ($requested_language === 'es');

if ($found && $action_type === 'search') {

    if ($is_spanish) {

        // Spanish message
        $message = "Aceptamos planes <strong>" . esc_html($insurance_name) . "</strong>. Agendemos tu cita y confirmemos los detalles de tu seguro. <br/><br/>";

        if ($search_term === 'Curaechoice') {

            $message .= "Llama a nuestro equipo al <strong><a href='tel:{$phone_number}' aria-label='Número de teléfono: {$phone_number}'>{$phone_number}</a></strong> para agendar tu cita hoy.";

        } else {

            $message .= "<a href='{$website_url}' aria-label='Haz clic aquí para agendar una cita'>Haz clic aquí</a> para agendar en línea o llama a nuestro equipo al <strong><a href='tel:{$phone_number}' aria-label='Número de teléfono: {$phone_number}'>{$phone_number}</a></strong>. Con gusto te ayudaremos.";
        }

    } else {

        // English message
        $message = "We accept <strong>" . esc_html($insurance_name) . "</strong> plans! Let's get your appointment booked and confirm your insurance in greater detail. <br/><br/>";

        if ($search_term === 'Curaechoice') {

            $message .= "Call our team at <strong><a href='tel:{$phone_number}' aria-label='Phone Number:{$phone_number}'>{$phone_number}</a></strong> to get your appointment booked today!";

        } else {

            $message .= "<a href='{$website_url}' aria-label='Click here to book an appointment'>Click here</a> to schedule online or simply call our team at <strong><a href='tel:{$phone_number}' aria-label='Phone Number:{$phone_number}'>{$phone_number}</a></strong> to get your appointment booked today!";
        }
    }

    $response = array(
        'success'        => true,
        'found'          => true,
        'message'        => $message,
        'insurance_name' => $insurance_name,
        'suggestions'    => $suggestions
    );

} elseif ($action_type === 'search') {

    if ($is_spanish) {

        // Spanish not found message
        $message = "Gracias por compartir la información de tu Seguro. Necesitamos algunos datos adicionales para verificar completamente la cobertura de tu plan. Comunícate con nuestro equipo de atención al paciente al <strong><a href='tel:{$phone_number}' aria-label='Número de teléfono:{$phone_number}'>{$phone_number}</a></strong> y con gusto te ayudaremos.";

    } else {

        // English not found message
        $message = "Thank you for sharing your insurance information! We need a few more details to fully verify the coverage for your plan. Please contact our patient support team at <strong><a href='tel:{$phone_number}' aria-label='Phone Number:{$phone_number}'>{$phone_number}</a></strong> and we'll get it sorted!";
    }

    $response = array(
        'success'     => true,
        'found'       => false,
        'message'     => $message,
        'suggestions' => $suggestions
    );

} else {

    // Suggestion response
    $response = array(
        'success'     => true,
        'found'       => false,
        'suggestions' => $suggestions
    );
}

} else {
     $error_message = $is_spanish
        ? 'Por favor, ingresa al menos 2 caracteres para buscar.'
        : 'Please enter at least 2 characters to search';

    $response = array(
        'success' => false,
        'error'   => $error_message
    );
}
    
    wp_send_json($response);
}

add_action('wp_ajax_search_insurance_provider', 'search_insurance_provider');
add_action('wp_ajax_nopriv_search_insurance_provider', 'search_insurance_provider');


function extend_search_to_tags($search, $wp_query) {
    // ONLY for frontend, NOT admin
    if (is_admin()) {
        return $search;
    }
    
    // Only for insurance-provider on frontend
    $post_type = $wp_query->get('post_type');
    if (!empty($post_type) && $post_type !== 'insurance-provider') {
        return $search;
    }
    
    global $wpdb;

    if (empty($search) || !isset($wp_query->query_vars['s'])) {
        return $search;
    }

    $search_term = $wp_query->query_vars['s'];

    $search .= $wpdb->prepare("
        OR EXISTS (
            SELECT 1
            FROM {$wpdb->term_relationships} tr
            INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            INNER JOIN {$wpdb->terms} t ON tt.term_id = t.term_id
            WHERE tr.object_id = {$wpdb->posts}.ID
            AND tt.taxonomy = 'insurance-tag'
            AND t.name LIKE %s
        )
    ", '%' . $wpdb->esc_like($search_term) . '%');

    return $search;
}
add_filter('posts_search', 'extend_search_to_tags', 10, 2);
// ==================== FIX HTML ENTITIES IN EXISTING INSURANCE PROVIDERS ====================

function fix_insurance_provider_titles()
{
    // Check if we've already fixed them
    $fixed = get_option('insurance_titles_fixed', false);

    if (!$fixed) {
        $args = array(
            'post_type' => 'insurance-provider',
            'posts_per_page' => -1,
            'post_status' => 'publish'
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $current_title = get_the_title($post_id);

                // Decode HTML entities
                $decoded_title = html_entity_decode($current_title, ENT_QUOTES, 'UTF-8');

                // Update if different
                if ($current_title !== $decoded_title) {
                    wp_update_post(array(
                        'ID' => $post_id,
                        'post_title' => $decoded_title
                    ));
                }
            }
        }
        wp_reset_postdata();

        update_option('insurance_titles_fixed', true);
    }
}
add_action('admin_init', 'fix_insurance_provider_titles');

// ==================== ENQUEUE SCRIPTS ====================

function enqueue_insurance_search_scripts()
{
    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'insurance-search-script',
        get_template_directory_uri() . '/assets/js/insurance-search.js',
        array('jquery'),
        time(),
        true
    );

    wp_localize_script('insurance-search-script', 'insurance_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('insurance_search_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'enqueue_insurance_search_scripts');

// ==================== ADMIN PAGE FOR SEARCH LOGS ====================

// Register the admin menu page
function add_search_logs_admin_page()
{
    add_submenu_page(
        'edit.php?post_type=insurance-provider',
        'Insurance Search Logs',
        'Search Logs',
        'manage_options',
        'insurance-search-logs',
        'display_search_logs_page'
    );
}
add_action('admin_menu', 'add_search_logs_admin_page');

// Handle export BEFORE any output is sent
function handle_insurance_logs_export()
{
    // Check if we're on the right page and export is requested
    if (!isset($_GET['page']) || $_GET['page'] !== 'insurance-search-logs') {
        return;
    }

    if (!isset($_GET['export']) || $_GET['export'] != '1') {
        return;
    }

    // Check user permissions
    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to export this data.');
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'insurance_search_log';

    // Get filter parameters
    $date_filter = isset($_GET['date_filter']) ? sanitize_text_field($_GET['date_filter']) : '';
    $custom_start = isset($_GET['custom_start']) ? sanitize_text_field($_GET['custom_start']) : '';
    $custom_end = isset($_GET['custom_end']) ? sanitize_text_field($_GET['custom_end']) : '';

    // Build query based on filter
    $where = '';
    $params = array();

    switch ($date_filter) {
        case 'today':
            $where = "WHERE DATE(created_at) = %s";
            $params[] = current_time('Y-m-d');
            break;
        case 'yesterday':
            $where = "WHERE DATE(created_at) = %s";
            $params[] = date('Y-m-d', strtotime('-1 day'));
            break;
        case 'last_7_days':
            $where = "WHERE DATE(created_at) >= %s";
            $params[] = date('Y-m-d', strtotime('-7 days'));
            break;
        case 'last_30_days':
            $where = "WHERE DATE(created_at) >= %s";
            $params[] = date('Y-m-d', strtotime('-30 days'));
            break;
        case 'this_month':
            $where = "WHERE MONTH(created_at) = %d AND YEAR(created_at) = %d";
            $params[] = date('n');
            $params[] = date('Y');
            break;
        case 'last_month':
            $where = "WHERE MONTH(created_at) = %d AND YEAR(created_at) = %d";
            $params[] = date('n', strtotime('-1 month'));
            $params[] = date('Y', strtotime('-1 month'));
            break;
        case 'this_year':
            $where = "WHERE YEAR(created_at) = %d";
            $params[] = date('Y');
            break;
        case 'custom':
            if (!empty($custom_start) && !empty($custom_end)) {
                $where = "WHERE DATE(created_at) BETWEEN %s AND %s";
                $params[] = $custom_start;
                $params[] = $custom_end;
            }
            break;
    }

    // Get data for export
    if (!empty($params)) {
        $export_data = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_name $where ORDER BY created_at DESC", $params));
    } else {
        $export_data = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    }

    if (empty($export_data)) {
        wp_die('No data found to export.');
    }

    // Clear any output buffers
    if (ob_get_level()) {
        ob_end_clean();
    }

    // Set headers for CSV download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=insurance-search-logs-' . date('Y-m-d') . '.csv');
    header('Pragma: no-cache');
    header('Expires: 0');

    // Create output stream
    $output = fopen('php://output', 'w');

    // Add UTF-8 BOM for Excel/Mac compatibility
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

    // Add headers
    fputcsv($output, array('Sl No', 'Search Term', 'Found', 'Date & Time'));

    // Add data rows with sequential numbering
    $serial_number = 1;
    foreach ($export_data as $row) {
        fputcsv($output, array(
            $serial_number,
            $row->search_term,
            $row->found ? 'Yes' : 'No',
            $row->created_at
        ));
        $serial_number++;
    }

    fclose($output);
    exit;
}

// Hook into admin_init to catch export before any output
add_action('admin_init', 'handle_insurance_logs_export');

// Display search logs page
function display_search_logs_page()
{
    // Check user permissions
    if (!current_user_can('manage_options')) {
        wp_die('You do not have sufficient permissions to access this page.');
    }

    global $wpdb;
    $table_name = $wpdb->prefix . 'insurance_search_log';

    // Check if table exists
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name;
    if (!$table_exists) {
        echo '<div class="notice notice-error"><p>Error: Search logs table does not exist. Please contact the administrator.</p></div>';
        return;
    }

    // Handle bulk delete action
    if (isset($_POST['bulk_action']) && $_POST['bulk_action'] == 'delete' && isset($_POST['log_ids'])) {
        $log_ids = array_map('intval', $_POST['log_ids']);
        if (!empty($log_ids)) {
            $placeholders = implode(',', array_fill(0, count($log_ids), '%d'));
            $wpdb->query($wpdb->prepare("DELETE FROM $table_name WHERE id IN ($placeholders)", $log_ids));
            echo '<div class="notice notice-success"><p>' . count($log_ids) . ' log(s) deleted successfully.</p></div>';
        }
    }

    // Handle single delete
    if (isset($_GET['delete_log'])) {
        $log_id = intval($_GET['delete_log']);
        $wpdb->delete($table_name, array('id' => $log_id));
        echo '<div class="notice notice-success"><p>Log deleted successfully.</p></div>';
    }

    // Get filter parameters
    $date_filter = isset($_GET['date_filter']) ? sanitize_text_field($_GET['date_filter']) : '';
    $custom_start = isset($_GET['custom_start']) ? sanitize_text_field($_GET['custom_start']) : '';
    $custom_end = isset($_GET['custom_end']) ? sanitize_text_field($_GET['custom_end']) : '';

    // Pagination
    $per_page = 20;
    $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $offset = ($current_page - 1) * $per_page;

    // Build query with filters
    $where = '';
    $params = array();

    switch ($date_filter) {
        case 'today':
            $where = "WHERE DATE(created_at) = %s";
            $params[] = current_time('Y-m-d');
            break;
        case 'yesterday':
            $where = "WHERE DATE(created_at) = %s";
            $params[] = date('Y-m-d', strtotime('-1 day'));
            break;
        case 'last_7_days':
            $where = "WHERE DATE(created_at) >= %s";
            $params[] = date('Y-m-d', strtotime('-7 days'));
            break;
        case 'last_30_days':
            $where = "WHERE DATE(created_at) >= %s";
            $params[] = date('Y-m-d', strtotime('-30 days'));
            break;
        case 'this_month':
            $where = "WHERE MONTH(created_at) = %d AND YEAR(created_at) = %d";
            $params[] = date('n');
            $params[] = date('Y');
            break;
        case 'last_month':
            $where = "WHERE MONTH(created_at) = %d AND YEAR(created_at) = %d";
            $params[] = date('n', strtotime('-1 month'));
            $params[] = date('Y', strtotime('-1 month'));
            break;
        case 'this_year':
            $where = "WHERE YEAR(created_at) = %d";
            $params[] = date('Y');
            break;
        case 'custom':
            if (!empty($custom_start) && !empty($custom_end)) {
                $where = "WHERE DATE(created_at) BETWEEN %s AND %s";
                $params[] = $custom_start;
                $params[] = $custom_end;
            }
            break;
    }

    // Get total count with filters
    if (!empty($params)) {
        $total_items = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table_name $where", $params));
    } else {
        $total_items = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    }

    $total_pages = ceil($total_items / $per_page);

    // Get logs with pagination and filters
    if (!empty($params)) {
        $params[] = $per_page;
        $params[] = $offset;
        $logs = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name $where ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $params
        ));
    } else {
        $logs = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT %d OFFSET %d",
            $per_page,
            $offset
        ));
    }

    // Get statistics
    $today_count = $wpdb->get_var($wpdb->prepare(
        "SELECT COUNT(*) FROM $table_name WHERE DATE(created_at) = %s",
        current_time('Y-m-d')
    ));

    $found_count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE found = 1");
    $found_percentage = $total_items > 0 ? round(($found_count / $total_items) * 100, 1) : 0;
        ?>

        <div class="wrap">
            <h1 class="wp-heading-inline">Insurance Search Logs</h1>

            <!-- Statistics Cards -->
            <div class="card" style="margin: 20px 0; padding: 20px; background: #fff;">
                <h2>Statistics</h2>
                <div style="display: flex; gap: 30px; margin-top: 10px; flex-wrap: wrap;">
                    <div>
                        <h3 style="margin: 0; color: #0073aa; font-size: 24px;"><?php echo number_format($total_items); ?>
                        </h3>
                        <p style="margin: 5px 0; color: #666;">Total Searches</p>
                    </div>
                    <div>
                        <h3 style="margin: 0; color: #46b450; font-size: 24px;"><?php echo number_format($found_count); ?>
                        </h3>
                        <p style="margin: 5px 0; color: #666;">Found Insurance</p>
                    </div>
                    <div>
                        <h3 style="margin: 0; color: #0073aa; font-size: 24px;"><?php echo $found_percentage; ?>%</h3>
                        <p style="margin: 5px 0; color: #666;">Success Rate</p>
                    </div>
                    <div>
                        <h3 style="margin: 0; color: #17a2b8; font-size: 24px;"><?php echo number_format($today_count); ?>
                        </h3>
                        <p style="margin: 5px 0; color: #666;">Today's Searches</p>
                    </div>
                </div>
            </div>

            <!-- Filter and Export Section -->
            <div class="tablenav top" style="margin-bottom: 20px;">
                <div class="alignleft actions">
                    <form method="get" action="" id="filter-form"
                        style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <input type="hidden" name="post_type" value="insurance-provider">
                        <input type="hidden" name="page" value="insurance-search-logs">

                        <select name="date_filter" id="date_filter" style="min-width: 150px;">
                            <option value="">All Time</option>
                            <option value="today" <?php selected($date_filter, 'today'); ?>>Today</option>
                            <option value="yesterday" <?php selected($date_filter, 'yesterday'); ?>>Yesterday</option>
                            <option value="last_7_days" <?php selected($date_filter, 'last_7_days'); ?>>Last 7 Days</option>
                            <option value="last_30_days" <?php selected($date_filter, 'last_30_days'); ?>>Last 30 Days
                            </option>
                            <option value="this_month" <?php selected($date_filter, 'this_month'); ?>>This Month</option>
                            <option value="last_month" <?php selected($date_filter, 'last_month'); ?>>Last Month</option>
                            <option value="this_year" <?php selected($date_filter, 'this_year'); ?>>This Year</option>
                            <option value="custom" <?php selected($date_filter, 'custom'); ?>>Custom Range</option>
                        </select>

                        <div id="custom_range_container"
                            style="display: <?php echo $date_filter == 'custom' ? 'inline-flex' : 'none'; ?>; gap: 5px; align-items: center;">
                            <input type="date" name="custom_start" value="<?php echo esc_attr($custom_start); ?>"
                                placeholder="Start Date">
                            <span>to</span>
                            <input type="date" name="custom_end" value="<?php echo esc_attr($custom_end); ?>"
                                placeholder="End Date">
                        </div>

                        <button type="submit" class="button">Apply Filter</button>

                        <?php
                        $export_url = admin_url('edit.php');
                        $export_url = add_query_arg(array(
                            'post_type' => 'insurance-provider',
                            'page' => 'insurance-search-logs',
                            'export' => '1',
                            'date_filter' => $date_filter,
                            'custom_start' => $custom_start,
                            'custom_end' => $custom_end
                        ), $export_url);
                        ?>
                        <a href="<?php echo esc_url($export_url); ?>" class="button button-primary">Export to CSV</a>
                    </form>
                </div>
            </div>

            <!-- Logs Table -->
            <form method="post" action="">
                <div class="tablenav top">
                    <div class="alignleft actions bulkactions">
                        <select name="bulk_action">
                            <option value="">Bulk Actions</option>
                            <option value="delete">Delete</option>
                        </select>
                        <input type="submit" class="button action" value="Apply">
                    </div>

                    <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo number_format($total_items); ?> items</span>
                        <?php
                        if ($total_pages > 1) {
                            $pagination_args = array(
                                'post_type' => 'insurance-provider',
                                'page' => 'insurance-search-logs',
                                'date_filter' => $date_filter,
                                'custom_start' => $custom_start,
                                'custom_end' => $custom_end
                            );

                            echo paginate_links(array(
                                'base' => add_query_arg('paged', '%#%', admin_url('edit.php?' . http_build_query($pagination_args))),
                                'format' => '',
                                'prev_text' => '&laquo;',
                                'next_text' => '&raquo;',
                                'total' => $total_pages,
                                'current' => $current_page,
                                'show_all' => false,
                                'end_size' => 1,
                                'mid_size' => 2,
                                'type' => 'plain'
                            ));
                        }
                        ?>
                    </div>
                </div>

                <table class="wp-list-table widefat fixed striped">
                    <thead>
                        <tr>
                            <td class="manage-column column-cb check-column">
                                <input type="checkbox" id="cb-select-all-1">
                            </td>
                            <th scope="col" width="5%">Sl No</th>
                            <th scope="col">Search Term</th>
                            <th scope="col" width="12%">Found</th>
                            <th scope="col" width="20%">Date & Time</th>
                            <th scope="col" width="12%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($logs): ?>
                            <?php $counter = ($current_page - 1) * $per_page + 1;
                            foreach ($logs as $log): ?>
                                <tr>
                                    <th scope="row" class="check-column">
                                        <input type="checkbox" name="log_ids[]" value="<?php echo $log->id; ?>">
                                    </th>
                                    <td><?php echo $counter; ?></td>
                                    <td>
                                        <strong><?php echo esc_html(stripslashes($log->search_term)); ?></strong>
                                    </td>
                                    <td>
                                        <?php if ($log->found): ?>
                                            <span style="color: #46b450;">✓ Yes</span>
                                        <?php else: ?>
                                            <span style="color: #dc3232;">✗ No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('Y-m-d H:i:s', strtotime($log->created_at)); ?></td>
                                    <td>
                                        <?php
                                        $delete_url = admin_url('edit.php');
                                        $delete_url = add_query_arg(array(
                                            'post_type' => 'insurance-provider',
                                            'page' => 'insurance-search-logs',
                                            'delete_log' => $log->id,
                                            'date_filter' => $date_filter,
                                            'custom_start' => $custom_start,
                                            'custom_end' => $custom_end,
                                            'paged' => $current_page
                                        ), $delete_url);
                                        ?>
                                        <a href="<?php echo esc_url($delete_url); ?>" class="button button-small"
                                            onclick="return confirm('Are you sure you want to delete this log?')">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php $counter++;
                            endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 40px;">
                                    No search logs found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="manage-column column-cb check-column">
                                <input type="checkbox" id="cb-select-all-2">
                            </td>
                            <th scope="col">Sl No</th>
                            <th scope="col">Search Term</th>
                            <th scope="col">Found</th>
                            <th scope="col">Date & Time</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="tablenav bottom">
                    <div class="alignleft actions bulkactions">
                        <select name="bulk_action2">
                            <option value="">Bulk Actions</option>
                            <option value="delete">Delete</option>
                        </select>
                        <input type="submit" class="button action" value="Apply">
                    </div>

                    <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo number_format($total_items); ?> items</span>
                        <?php
                        if ($total_pages > 1) {
                            echo paginate_links(array(
                                'base' => add_query_arg('paged', '%#%', admin_url('edit.php?' . http_build_query($pagination_args))),
                                'format' => '',
                                'prev_text' => '&laquo;',
                                'next_text' => '&raquo;',
                                'total' => $total_pages,
                                'current' => $current_page,
                                'show_all' => false,
                                'end_size' => 1,
                                'mid_size' => 2,
                                'type' => 'plain'
                            ));
                        }
                        ?>
                    </div>
                </div>
            </form>
        </div>

        <script>
            jQuery(document).ready(function($) {
                // Toggle custom date range
                $('#date_filter').on('change', function() {
                    if ($(this).val() === 'custom') {
                        $('#custom_range_container').show();
                    } else {
                        $('#custom_range_container').hide();
                    }
                });

                // Select all checkboxes
                $('#cb-select-all-1, #cb-select-all-2').on('click', function() {
                    $('input[name="log_ids[]"]').prop('checked', $(this).prop('checked'));
                });

                // Validate bulk action
                $('input[type="submit"].action').on('click', function(e) {
                    var selectedAction = $(this).closest('form').find(
                        'select[name="bulk_action"], select[name="bulk_action2"]').first().val();
                    if (selectedAction === 'delete' && $('input[name="log_ids[]"]:checked').length === 0) {
                        e.preventDefault();
                        alert('Please select at least one log to delete.');
                        return false;
                    }
                });
            });
        </script>

        <style>
            .card {
                background: #fff;
                border: 1px solid #ccd0d4;
                border-radius: 4px;
                box-shadow: 0 1px 1px rgba(0, 0, 0, .04);
            }

            #custom_range_container {
                display: inline-flex;
                gap: 5px;
                align-items: center;
            }

            #custom_range_container input[type="date"] {
                padding: 4px 8px;
                border: 1px solid #ddd;
                border-radius: 3px;
            }

            @media (max-width: 782px) {
                .tablenav.top .alignleft.actions form {
                    flex-direction: column;
                    align-items: stretch;
                }

                #custom_range_container {
                    margin-top: 10px;
                    flex-wrap: wrap;
                }
            }
        </style>

    <?php
}







// add_action('wp_head', function() {
//     $custom_css = '';

//     // Services menu image (menu-item-37169)
//     $services_image = get_field('service_menu_image', 'option');

//     if ($services_image) {
//         $image_url = is_array($services_image) ? $services_image['url'] : $services_image;
//         $custom_css .= "
//             header nav.navbar>.nav_links>.menu-header-menu-container>ul.navbar-nav>li#menu-item-37169.menu-item-has-children:hover>.sub-menu:after {
//                 background-image: url('{$image_url}') !important;
//                 z-index: 1;
//             }
//         ";
//     }

//     // Affordability menu image (menu-item-37168)
//     $affordability_image = get_field('affordability_menu_image', 'option');

//     if ($affordability_image) {
//         $image_url = is_array($affordability_image) ? $affordability_image['url'] : $affordability_image;
//         $custom_css .= "
//             header nav.navbar>.nav_links>.menu-header-menu-container>ul.navbar-nav>li#menu-item-37168.menu-item-has-children:hover>.sub-menu:after {
//                 background-image: url('{$image_url}') !important;
//                 z-index: 1;
//             }

//         ";
//     }


//     echo '<style id="dynamic-menu-images">' . $custom_css . '</style>';
// });

add_action('wp_head', function () {
    $custom_css = '';

    // Base styles for all hover sub-menus


    // Services menu image (menu-item-37169)
    $services_image = get_field('service_menu_image', 'option');
    if ($services_image) {
        $image_url = is_array($services_image) ? $services_image['url'] : $services_image;
        $custom_css .= "
            header nav.navbar>.nav_links>div>ul.navbar-nav>li#menu-item-37169.menu-item-has-children:hover>.sub-menu:after, header nav.navbar>.nav_links>div>ul.navbar-nav>li#menu-item-47475.menu-item-has-children:hover>.sub-menu:after {
                background-image: url('{$image_url}') !important;
            }
        ";
    }

    // Affordability menu image (menu-item-37168)
    $affordability_image = get_field('affordability_menu_image', 'option');
    if ($affordability_image) {
        $image_url = is_array($affordability_image) ? $affordability_image['url'] : $affordability_image;
        $custom_css .= "
            header nav.navbar>.nav_links>div>ul.navbar-nav>li#menu-item-37168.menu-item-has-children:hover>.sub-menu:after, header nav.navbar>.nav_links>div>ul.navbar-nav>li#menu-item-47444.menu-item-has-children:hover>.sub-menu:after {
                background-image: url('{$image_url}') !important;
                header nav.navbar>.nav_links>div>ul.navbar-nav>li.menu-item-has-children:hover>.sub-menu:after
            }
        ";
    }

    echo '<style id="dynamic-menu-images">' . $custom_css . '</style>';
});

//




//

function locations_with_notification_shortcode()
{

    $args = array(
        'post_type'      => 'locations',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    );

    $query = new WP_Query($args);
    $output = '';

    if ($query->have_posts()) {

        $output .= '<ul>';

        while ($query->have_posts()) {
            $query->the_post();

            $notification = get_field('notification'); // ACF field

            if (!empty($notification)) {
                $output .= '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
            }
        }

        $output .= '</ul>';

        wp_reset_postdata();
    }

    return $output;
}

add_shortcode('locations_notification', 'locations_with_notification_shortcode');




// ==============================================
//Access 301 redirects to user by Admin
// ==============================================

add_action('init', 'remove_admin_role_capability');
function remove_admin_role_capability()
{
    $role = get_role('administrator');
    if ($role && $role->has_cap('manage_redirects')) {
        $role->remove_cap('manage_redirects');
    }
}

add_action('init', 'add_super_admin_capability');
function add_super_admin_capability()
{
    $user = get_userdata(1);
    if ($user && !$user->has_cap('manage_redirects')) {
        $user->add_cap('manage_redirects');
    }
}

add_action('admin_menu', 'custom_redirects_menu');
function custom_redirects_menu()
{
    if (!current_user_can('manage_redirects')) {
        return;
    }
    add_menu_page(
        'Redirects',
        '301 Redirects',
        'manage_redirects',
        'custom-redirects',
        'custom_redirects_page',
        'dashicons-randomize',
        50
    );
}

function custom_redirects_page()
{
    if (!current_user_can('manage_redirects')) {
        wp_die('Access Denied');
    }
    if (isset($_POST['redirects'])) {
        $redirects = sanitize_textarea_field(wp_unslash($_POST['redirects']));
        update_option('custom_redirects', $redirects);
        echo '<div class="notice notice-success"><p><strong>Redirects updated successfully!</strong></p></div>';
    }
    $redirects = get_option('custom_redirects', '');
    ?>
        <div class="wrap">
            <h1>Manage 301 Redirects</h1>
            <p>Enter one redirect per line in this format:</p>
            <p><code>/old-url/,https://example.com/new-url/</code></p>
            <form method="post">
                <textarea name="redirects" rows="10" cols="80"
                    style="width:100%; font-family: monospace;"><?php echo esc_textarea($redirects); ?></textarea>
                <p><input type="submit" class="button-primary" value="Save Redirects"></p>
            </form>
        </div>
    <?php
}

add_action('template_redirect', 'custom_handle_redirects');
function custom_handle_redirects()
{
    if (is_admin()) return;
    $redirects = get_option('custom_redirects', '');
    if (!$redirects) return;
    $lines = array_filter(array_map('trim', explode("\n", $redirects)));
    $current_path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    if ($current_path === '') $current_path = '/';
    foreach ($lines as $line) {
        if (strpos($line, ',') === false) continue;
        list($from, $to) = array_map('trim', explode(',', $line, 2));
        $from = rtrim($from, '/');
        if ($from === '') $from = '/';
        if ($from === $current_path) {
            wp_redirect(esc_url_raw($to), 301);
            exit;
        }
    }
}

add_action('admin_menu', 'redirect_user_access_menu');
function redirect_user_access_menu()
{
    $current_user_id = get_current_user_id();
    $current_user = wp_get_current_user();
    // Only show menu for:
    // 1. Admin ID 1 (super admin)
    // 2. Users with 'administrator' role who have 'manage_redirects' capability
    $is_administrator = in_array('administrator', $current_user->roles);
    // Admin ID 1 can always see the menu
    if ($current_user_id == 1) {
        add_submenu_page(
            'custom-redirects',
            'Redirect User Access',
            'User Access',
            'manage_options',
            'redirect-user-access',
            'redirect_user_access_page'
        );
    }
    // Only administrators with manage_redirects capability can see the menu
    else if ($is_administrator && current_user_can('manage_redirects') && $current_user_id != 1) {
        add_submenu_page(
            'custom-redirects',
            'Redirect User Access',
            'User Access',
            'manage_options',
            'redirect-user-access',
            'redirect_user_access_page'
        );
    }
}

function redirect_user_access_page()
{
    $current_user_id = get_current_user_id();
    $current_user = wp_get_current_user();
    $is_administrator = in_array('administrator', $current_user->roles);
    // Strict access check - only admin ID 1 or administrators with manage_redirects
    if ($current_user_id != 1 && (!$is_administrator || !current_user_can('manage_redirects'))) {
        wp_die('Access Denied', 'Access Denied', ['response' => 403]);
    }
    $message = '';
    $error = '';
    // Handle adding multiple users
    if (isset($_POST['add_multiple_users']) && wp_verify_nonce($_POST['add_users_nonce'], 'add_users_action')) {
        $selected_users = isset($_POST['selected_users']) ? array_map('intval', $_POST['selected_users']) : [];
        if (empty($selected_users)) {
            $error = 'Please select at least one user to add.';
        } else {
            $allowed_users = get_option('redirect_allowed_users', []);
            $added_count = 0;
            foreach ($selected_users as $user_id) {
                if ($user_id != 1 && !in_array($user_id, $allowed_users)) {
                    $allowed_users[] = $user_id;
                    $added_count++;
                }
            }
            if ($added_count > 0) {
                update_option('redirect_allowed_users', $allowed_users);
                apply_redirect_user_permissions();
                $message = "✓ {$added_count} user(s) have been added to redirect access list.";
            } else {
                $error = 'No new users were added. They may already have access.';
            }
        }
    }
    // Handle removing selected users
    if (isset($_POST['remove_selected_users']) && wp_verify_nonce($_POST['remove_users_nonce'], 'remove_users_action')) {
        $users_to_remove = isset($_POST['users_to_remove']) ? array_map('intval', $_POST['users_to_remove']) : [];
        if (empty($users_to_remove)) {
            $error = 'Please select at least one user to remove.';
        } else {
            $allowed_users = get_option('redirect_allowed_users', []);
            $removed_count = 0;
            foreach ($users_to_remove as $user_id) {
                // Admin ID 1 cannot be removed by anyone
                if ($user_id == 1) {
                    $error .= 'Cannot remove Super Admin (ID 1). ';
                    continue;
                }
                $user_to_remove = get_userdata($user_id);
                $is_admin_user = $user_to_remove && in_array('administrator', $user_to_remove->roles);
                // Check if current user can remove this user
                $can_remove = false;
                if ($current_user_id == 1) {
                    // Admin ID 1 can remove anyone (including other admins)
                    $can_remove = true;
                } else {
                    // Other admins can remove any user EXCEPT other admin users
                    if (!$is_admin_user) {
                        $can_remove = true;
                    } else {
                        $error .= 'You cannot remove admin user: ' . ($user_to_remove ? $user_to_remove->display_name : 'User ID ' . $user_id) . '. ';
                    }
                }
                if ($can_remove && ($key = array_search($user_id, $allowed_users)) !== false) {
                    unset($allowed_users[$key]);
                    $removed_count++;
                }
            }
            if ($removed_count > 0) {
                $allowed_users = array_values($allowed_users);
                update_option('redirect_allowed_users', $allowed_users);
                apply_redirect_user_permissions();
                $message = "✓ {$removed_count} user(s) have been removed from redirect access.";
            }
            if (empty($message) && empty($error)) {
                $error = 'No users were removed.';
            }
        }
    }
    // Handle creating new user
    if (isset($_POST['add_new_user']) && wp_verify_nonce($_POST['add_user_nonce'], 'add_redirect_user')) {
        $username = sanitize_user($_POST['new_username']);
        $email = sanitize_email($_POST['new_email']);
        $password = $_POST['new_password'];
        $user_role = sanitize_text_field($_POST['user_role']);
        $give_access = isset($_POST['give_access']) ? true : false;
        if (empty($username)) {
            $error = 'Username required.';
        } elseif (empty($email)) {
            $error = 'Email required.';
        } elseif (!is_email($email)) {
            $error = 'Valid email required.';
        } elseif (empty($password)) {
            $error = 'Password required.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } elseif (username_exists($username)) {
            $error = 'Username already exists.';
        } elseif (email_exists($email)) {
            $error = 'Email already registered.';
        } else {
            $user_id = wp_create_user($username, $password, $email);
            if (!is_wp_error($user_id)) {
                $user = new WP_User($user_id);
                $user->set_role($user_role);
                if ($give_access) {
                    $allowed_users = get_option('redirect_allowed_users', []);
                    $allowed_users[] = $user_id;
                    update_option('redirect_allowed_users', $allowed_users);
                    apply_redirect_user_permissions();
                    $message = '✓ New user created and granted access.';
                } else {
                    $message = '✓ New user created. Grant access later.';
                }
            } else {
                $error = 'Error: ' . $user_id->get_error_message();
            }
        }
    }
    $allowed_users = get_option('redirect_allowed_users', []);
    $all_users = get_users(['exclude' => [1]]);
    global $wp_roles;
    $available_roles = array();
    foreach ($wp_roles->roles as $role_key => $role_data) {
        if ($role_key !== 'administrator') {
            $available_roles[$role_key] = $role_data['name'];
        }
    }
    add_thickbox();
    ?>
        <style>
            .notice {
                position: relative;
                overflow: hidden;
            }

            .notice-success {
                background-color: #d4edda;
                border-left-color: #28a745;
                color: #155724;
            }

            .notice-error {
                background-color: #f8d7da;
                border-left-color: #dc3232;
                color: #721c24;
            }

            .user-card {
                background: #f9f9f9;
                border: 1px solid #e5e5e5;
                border-radius: 4px;
                padding: 12px;
                margin: 8px 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                transition: all 0.2s ease;
            }

            .user-card:hover {
                background: #f5f5f5;
                transform: translateX(2px);
            }

            .user-info {
                flex-grow: 1;
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }

            .user-role-badge {
                display: inline-block;
                padding: 2px 8px;
                background: #e5e5e5;
                border-radius: 3px;
                font-size: 11px;
            }

            .admin-badge {
                background: #46b450;
                color: white;
                padding: 2px 8px;
                border-radius: 3px;
                font-size: 11px;
            }

            .super-admin-area {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }

            .section-title {
                border-bottom: 2px solid #ddd;
                padding-bottom: 10px;
                margin-bottom: 15px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .button-remove {
                background: #dc3232;
                color: white;
                border-color: #a00;
            }

            .button-remove:hover {
                background: #a00;
                color: white;
            }

            .checkbox-column {
                width: 40px;
                text-align: center;
            }

            .bulk-actions {
                margin: 15px 0;
                padding: 10px;
                background: #f1f1f1;
                border-radius: 4px;
            }

            .popup-user-list {
                max-height: 350px;
                overflow-y: auto;
                margin: 15px 0;
                border: 1px solid #ddd;
                border-radius: 4px;
            }

            .popup-user-item {
                padding: 10px;
                border-bottom: 1px solid #eee;
                display: flex;
                align-items: center;
                gap: 10px;
                cursor: pointer;
            }

            .popup-user-item:hover {
                background: #f9f9f9;
            }

            .select-all-bar {
                padding: 10px;
                background: #f1f1f1;
                border-bottom: 1px solid #ddd;
                position: sticky;
                top: 0;
            }

            input[type="checkbox"] {
                transition: transform 0.2s ease;
                cursor: pointer;
            }

            input[type="checkbox"]:checked {
                animation: checkPop 0.3s ease-out;
            }

            @keyframes checkPop {
                0% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.2);
                }

                100% {
                    transform: scale(1);
                }
            }

            #TB_window {
                animation: modalFadeIn 0.3s ease-out;
            }

            @keyframes modalFadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.95);
                }

                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }

            .submitting {
                position: relative;
                pointer-events: none;
                opacity: 0.7;
            }

            .submitting::after {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 3px;
                background: linear-gradient(90deg, #28a745, #ffc107, #28a745);
                animation: loadingBar 1s linear infinite;
                z-index: 9999;
            }

            @keyframes loadingBar {
                0% {
                    transform: translateX(-100%);
                }

                100% {
                    transform: translateX(100%);
                }
            }

            .disabled-checkbox {
                opacity: 0.6;
                cursor: not-allowed;
            }

            .disabled-user-item {
                opacity: 0.7;
                background-color: #f0f0f0;
            }

            .not-removable {
                opacity: 0.8;
            }

            .not-removable .checkbox-column {
                opacity: 0.4;
            }
        </style>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const selectAllCheckbox = document.getElementById('select-all-users');
                if (selectAllCheckbox) {
                    selectAllCheckbox.addEventListener('change', function() {
                        const checkboxes = document.querySelectorAll(
                            '.user-select-checkbox:not(.disabled-checkbox)');
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = selectAllCheckbox.checked;
                        });
                    });
                }
                const popupSelectAll = document.getElementById('popup-select-all');
                if (popupSelectAll) {
                    popupSelectAll.addEventListener('change', function() {
                        const checkboxes = document.querySelectorAll(
                            '.popup-user-checkbox:not(.existing-access)');
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = popupSelectAll.checked;
                        });
                        updateSelectedCount();
                    });
                }

                function updateSelectedCount() {
                    const checkboxes = document.querySelectorAll('.popup-user-checkbox:checked:not(.existing-access)');
                    const countSpan = document.getElementById('selected-count');
                    if (countSpan) {
                        countSpan.textContent = checkboxes.length;
                    }
                }
                const popupCheckboxes = document.querySelectorAll('.popup-user-checkbox');
                popupCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', updateSelectedCount);
                });
                updateSelectedCount();
                const popupItems = document.querySelectorAll('.popup-user-item');
                popupItems.forEach(item => {
                    item.addEventListener('click', function(e) {
                        if (e.target.type !== 'checkbox') {
                            const checkbox = this.querySelector('input[type="checkbox"]');
                            if (checkbox && !checkbox.disabled && !checkbox.classList.contains(
                                    'existing-access')) {
                                checkbox.checked = !checkbox.checked;
                                updateSelectedCount();
                            }
                        }
                    });
                });
                var forms = document.querySelectorAll('form');
                forms.forEach(function(form) {
                    form.addEventListener('submit', function() {
                        document.body.classList.add('submitting');
                    });
                });
                if (document.body.classList.contains('submitting')) {
                    setTimeout(function() {
                        document.body.classList.remove('submitting');
                    }, 100);
                }
                var checkboxes = document.querySelectorAll('input[type="checkbox"]');
                checkboxes.forEach(function(checkbox) {
                    checkbox.addEventListener('change', function() {
                        this.style.transform = 'scale(1.2)';
                        setTimeout(() => {
                            this.style.transform = 'scale(1)';
                        }, 200);
                    });
                });
            });
        </script>
        <div class="wrap">
            <div class="super-admin-area">
                <h1 style="color:#fff;">301 Redirect Control Panel</h1>
            </div>
            <div style="display: flex; center; margin-bottom: 20px;">
                <a href="#TB_inline?width=700&height=600&inlineId=add-users-modal" class="button button-primary thickbox"
                    style="font-size: 16px; padding: 8px 20px;">+ Add Users</a>
            </div>
            <?php if (!empty($message)): ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php echo $message; ?></p>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="notice notice-error is-dismissible">
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>
            <form method="post"
                style="background: white; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; margin-bottom: 20px;">
                <?php wp_nonce_field('remove_users_action', 'remove_users_nonce'); ?>
                <div class="section-title">
                    <h2>All users with 301 Redirect Access (<?php echo count($allowed_users); ?>)</h2>
                    <div>
                        <label>
                            <input type="checkbox" id="select-all-users"> Select All
                        </label>
                    </div>
                </div>
                <?php if (empty($allowed_users)): ?>
                    <p style="color: #999;">No users have redirect access yet. Click here to <a
                            href="#TB_inline?width=700&height=600&inlineId=add-users-modal" class="thickbox"
                            style="text-decoration:none">Add Users</a>.</p>
                <?php else: ?>
                    <?php
                    $removable_count = 0;
                    foreach ($allowed_users as $user_id):
                        $user = get_userdata($user_id);
                        if (!$user) continue;
                        $is_admin_user = in_array('administrator', $user->roles);
                        $can_remove = false;
                        $remove_reason = '';
                        if ($user_id == 1) {
                            $can_remove = false;
                            $remove_reason = 'Super Admin cannot be removed';
                        } elseif ($current_user_id == 1) {
                            $can_remove = true;
                            $remove_reason = '';
                        } else {
                            // Other admins can remove any user EXCEPT admin users
                            if (!$is_admin_user) {
                                $can_remove = true;
                                $remove_reason = '';
                            } else {
                                $can_remove = false;
                            }
                        }
                        if ($can_remove) $removable_count++;
                    ?>
                        <div class="user-card <?php echo !$can_remove ? 'not-removable' : ''; ?>">
                            <div class="checkbox-column">
                                <?php if ($can_remove): ?>
                                    <input type="checkbox" name="users_to_remove[]" value="<?php echo $user_id; ?>"
                                        class="user-select-checkbox">
                                <?php else: ?>
                                    <input type="checkbox" disabled class="disabled-checkbox"
                                        title="<?php echo esc_attr($remove_reason); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="user-info">
                                <strong><?php echo esc_html($user->display_name); ?></strong>
                                <small>(<?php echo esc_html($user->user_email); ?>)</small>
                                <span class="user-role-badge"><?php echo esc_html(ucfirst(implode(', ', $user->roles))); ?></span>
                                <?php if (!$can_remove && $remove_reason): ?>
                                    <span class="admin-badge" style="background:#dc3232;">🔒
                                        <?php echo esc_html($remove_reason); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($removable_count > 0): ?>
                        <div class="bulk-actions">
                            <button type="submit" name="remove_selected_users" class="button button-remove"
                                onclick="return confirm('Remove selected users? <?php echo ($current_user_id != 1) ? 'Note: You can only remove non-admin users.' : ''; ?>');">
                                Remove Selected Users
                            </button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </form>
        </div>
        <div id="add-users-modal" style="display:none;">
            <div style="padding: 20px;">
                <div style="margin-bottom: 30px;">
                    <h2>Select users to grant 301 redirect access</h2>
                    <?php
                    $users_without_access = array_filter($all_users, function ($user) use ($allowed_users) {
                        return !in_array($user->ID, $allowed_users);
                    });
                    $users_with_access = array_filter($all_users, function ($user) use ($allowed_users) {
                        return in_array($user->ID, $allowed_users);
                    });
                    ?>
                    <div class="popup-user-list">
                        <div class="select-all-bar">
                            <label>
                                <input type="checkbox" id="popup-select-all"> Select All Users
                            </label>
                            <span style="float: right;">Selected: <span id="selected-count">0</span></span>
                        </div>
                        <form method="post">
                            <?php wp_nonce_field('add_users_action', 'add_users_nonce'); ?>
                            <?php foreach ($users_with_access as $user):
                                $is_admin_user = in_array('administrator', $user->roles);
                            ?>
                                <div class="popup-user-item">
                                    <input type="checkbox" checked disabled class="existing-access" style="opacity: 0.6;">
                                    <strong><?php echo esc_html($user->display_name); ?></strong>
                                    <small>(<?php echo esc_html($user->user_email); ?>)</small>
                                    <span
                                        class="user-role-badge"><?php echo esc_html(ucfirst(implode(', ', $user->roles))); ?></span>
                                    <span style="font-size: 11px; margin-left: auto;">✓ Already has access</span>
                                </div>
                            <?php endforeach; ?>
                            <?php foreach ($users_without_access as $user):
                                $is_admin_user = in_array('administrator', $user->roles);
                            ?>
                                <div class="popup-user-item">
                                    <input type="checkbox" name="selected_users[]" value="<?php echo $user->ID; ?>"
                                        class="popup-user-checkbox">
                                    <strong><?php echo esc_html($user->display_name); ?></strong>
                                    <small>(<?php echo esc_html($user->user_email); ?>)</small>
                                    <span
                                        class="user-role-badge"><?php echo esc_html(ucfirst(implode(', ', $user->roles))); ?></span>
                                </div>
                            <?php endforeach; ?>
                            <div style="padding: 15px; background: #f9f9f9; border-top: 1px solid #ddd;">
                                <button type="submit" name="add_multiple_users" class="button button-primary">Add Selected
                                    Users</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div style="border-top: 1px solid #ddd; padding-top: 20px;">
                    <h3>Or Create New User</h3>
                    <form method="post">
                        <table class="form-table">
                            <tr>
                                <th><label for="new_username">Username *</label></th>
                                <td><input type="text" name="new_username" id="new_username" required class="regular-text">
                                </td>
                            </tr>
                            <tr>
                                <th><label for="new_email">Email Address *</label></th>
                                <td><input type="email" name="new_email" id="new_email" required class="regular-text"></td>
                            </tr>
                            <tr>
                                <th><label for="new_password">Password *</label></th>
                                <td>
                                    <input type="password" name="new_password" id="new_password" required
                                        class="regular-text">
                                    <div style="margin-top: 5px;">
                                        <button type="button" class="button button-small" onclick="togglePassword()">👁️
                                            Show/Hide</button>
                                        <button type="button" class="button button-small"
                                            onclick="generatePassword()">Generate Strong Password</button>
                                    </div>
                                    <p class="description">Required. Must be at least 6 characters.</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="user_role">User Role *</label></th>
                                <td>
                                    <select name="user_role" id="user_role" class="role-selector" required>
                                        <?php foreach ($available_roles as $role_key => $role_name): ?>
                                            <option value="<?php echo esc_attr($role_key); ?>">
                                                <?php echo esc_html($role_name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="give_access">301 Redirects Access</label></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="give_access" id="give_access" value="1" checked>
                                        <strong>301 redirect access immediately</strong>
                                    </label>
                                </td>
                            </tr>
                        </table>
                        <p class="submit">
                            <?php wp_nonce_field('add_redirect_user', 'add_user_nonce'); ?>
                            <input type="submit" name="add_new_user" class="button button-primary" value="+ Create User">
                        </p>
                    </form>
                </div>
            </div>
        </div>
        <script>
            function togglePassword() {
                var passwordField = document.getElementById('new_password');
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                } else {
                    passwordField.type = 'password';
                }
            }

            function generatePassword() {
                var length = 12;
                var charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
                var password = "";
                for (var i = 0; i < length; i++) {
                    password += charset.charAt(Math.floor(Math.random() * charset.length));
                }
                document.getElementById('new_password').value = password;
            }
        </script>
    <?php
}

add_action('init', 'apply_redirect_user_permissions');
function apply_redirect_user_permissions()
{
    $allowed_users = get_option('redirect_allowed_users', []);
    $users = get_users();
    foreach ($users as $user) {
        if ($user->ID == 1) {
            if (!$user->has_cap('manage_redirects')) {
                $user->add_cap('manage_redirects');
            }
            continue;
        }
        if (in_array($user->ID, $allowed_users)) {
            if (!$user->has_cap('manage_redirects')) {
                $user->add_cap('manage_redirects');
            }
        } else {
            if ($user->has_cap('manage_redirects')) {
                $user->remove_cap('manage_redirects');
            }
        }
    }
    if (is_user_logged_in()) {
        $current_user = wp_get_current_user();
        wp_set_current_user($current_user->ID);
    }
}








add_image_size('hero-large', 1920, 1080, true);


add_filter('posts_orderby', 'force_post_on_top', 10, 2);

function force_post_on_top($orderby, $query)
{
    if (is_admin()) {
        return $orderby;
    }

    $target_post_id = 27339;
    global $wpdb;

    $post_type = $query->get('post_type');

    if (empty($post_type)) {
        $post_type = 'post';
    }

    if ($post_type !== 'post') {
        return $orderby;
    }

    if ($query->is_singular()) {
        return $orderby;
    }

    $custom_order = "CASE WHEN {$wpdb->posts}.ID = {$target_post_id} THEN 0 ELSE 1 END ASC";

    if (!empty($orderby)) {
        return $custom_order . ', ' . $orderby;
    }

    return $custom_order . ", {$wpdb->posts}.post_date DESC";
}

// 

// 1. Register post type (isolated)
// add_action('init', function () {
//     if (!post_type_exists('spanish-locations')) {
//         register_post_type('spanish-locations', array(
//             'public' => true,
//             'has_archive' => false,
//             'rewrite' => array(
//                 'slug' => 'es',
//                 'with_front' => false,
//                 'pages' => true
//             ),
//             'labels' => array(
//                 'name' => 'Spanish Locations',
//                 'singular_name' => 'Spanish Location'
//             ),
//             'supports' => array('title', 'editor', 'slug', 'thumbnail')
//         ));
//     }
// }, 5);

add_action('init', function () {
    add_post_type_support('spanish-locations', 'thumbnail');
}, 20);

// 2. Permalink filter (only for specific post type)
// Spanish Locations permalink
add_filter('post_type_link', function ($post_link, $post) {
    if ($post->post_type === 'spanish-locations') {
        return home_url('/es/' . $post->post_name . '/');
    }
    return $post_link;
}, 10, 2);

// Fix /es pages and /es spanish-locations
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    if ($path === '' || strpos($path, 'es/') !== 0) {
        return;
    }

    // First allow real pages under /es to load normally
    $page = get_page_by_path($path, OBJECT, 'page');
    if ($page) {
        $query->set('post_type', 'page');
        $query->set('page_id', $page->ID);
        $query->set('name', '');
        $query->is_page = true;
        $query->is_single = false;
        $query->is_404 = false;
        return;
    }

    // Then try Spanish location by last slug
    $parts = explode('/', $path);
    $slug  = end($parts);

    $spanish_location = get_page_by_path($slug, OBJECT, 'spanish-locations');

    if ($spanish_location) {
        $query->set('post_type', 'spanish-locations');
        $query->set('p', $spanish_location->ID);
        $query->set('name', '');
        $query->is_single = true;
        $query->is_page = false;
        $query->is_404 = false;
    }
}, 1);

add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    $request_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

    if (strpos($request_path, 'es/') !== 0) {
        return;
    }

    $slug = basename($request_path);

    $spanish_location = get_page_by_path($slug, OBJECT, 'spanish-locations');

    if ($spanish_location) {
        $query->set('post_type', 'spanish-locations');
        $query->set('p', $spanish_location->ID);
        $query->set('name', '');
        $query->is_single = true;
        $query->is_page = false;
        $query->is_404 = false;
    }
}, 1);

add_filter('redirect_canonical', function ($redirect_url, $requested_url) {
    if (strpos(parse_url($requested_url, PHP_URL_PATH), '/es/') === 0) {
        return false;
    }
    return $redirect_url;
}, 10, 2);


add_action('wp_head', function () {
    if (is_singular('spanish-locations')) {
        global $post;
        echo '<style>.spanish-locations-content { padding: 20px; }</style>';
    }
});

// add_filter('the_content', function ($content) {
//     if (is_singular('spanish-locations') && in_the_loop()) {
//         $custom_html = '<div class="spanish-locations-content">';
//         $custom_html .= '<h2>Spanish Location Details</h2>';
//         $custom_html .= '<p>Post ID: ' . get_the_ID() . '</p>';
//         $custom_html .= '</div>';
//         return $custom_html . $content;
//     }
//     return $content;
// });


/**
 * FORCE Spanish Locations template to load
 * Only affects spanish-locations post type
 * All other content types load normally
 */
add_action('template_redirect', function () {
    // EXTRA SAFETY: Only run for spanish-locations single posts
    if (is_singular('spanish-locations') && !is_admin() && !is_archive() && !is_home()) {
        $custom_template = get_stylesheet_directory() . '/single-spanish-locations.php';

        if (file_exists($custom_template)) {
            // Load our template
            include($custom_template);
            exit;
        }
    }
}, 1);

/**
 * Alternative: Force template via template_include filter
 * Fallback method - also only affects spanish-locations
 */
add_filter('template_include', function ($template) {
    // Only modify for spanish-locations single posts
    if (is_singular('spanish-locations') && !is_admin()) {
        $custom_template = get_stylesheet_directory() . '/single-spanish-locations.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template; // Return original template for all other content
}, 999);


function restore_wpml_translator_caps() {
    $role = get_role( 'translator' );
    
    if ( $role ) {
        $capabilities = [
            'wpml_manage_translation_management',
            'translate',
            'manage_translations'
        ];
        
        foreach ( $capabilities as $cap ) {
            $role->add_cap( $cap );
        }
    }
}
add_action( 'admin_init', 'restore_wpml_translator_caps' );





// Add DMA Pages Code Date 18 May 2026 

// function dma_pages_permalink($permalink, $post) {

//     if ($post->post_type !== 'dma-pages') {
//         return $permalink;
//     }

//     $type = get_post_meta($post->ID, 'page_type', true);

//     // default URL
//     $base_slug = $post->post_name;

//     // if ortho selected, add /ortho/
//     if ($type === 'Ortho') {
//         return home_url('/' . $base_slug . '/Ortho/');
//     }

//     return home_url('/' . $base_slug . '/');
// }
// add_filter('post_type_link', 'dma_pages_permalink', 10, 2);

// function dma_pages_rewrite_rules() {

//     // matches /abc/ortho/
//     add_rewrite_rule(
//         '^([^/]+)/Ortho/?$',
//         'index.php?dma-pages=$matches[1]',
//         'top'
//     );

//     // matches /abc/
//     add_rewrite_rule(
//         '^([^/]+)/?$',
//         'index.php?dma-pages=$matches[1]',
//         'top'
//     );
// }
// add_action('init', 'dma_pages_rewrite_rules');

// function add_ortho_rewrite() {
//     add_rewrite_rule(
//         '^([^/]+)/ortho/?$',
//         'index.php?post_type=dma_location&name=$matches[1]&ortho_page=1',
//         'top'
//     );
// }
// add_action('init', 'add_ortho_rewrite');

// function add_query_vars($vars) {
//     $vars[] = 'ortho_page';
//     return $vars;
// }
// add_filter('query_vars', 'add_query_vars');

// function ortho_template_redirect() {
//     if (get_query_var('ortho_page') == 1 && is_singular('dma_location')) {
//         include get_template_directory() . '/single-dma-ortho.php';
//         exit;
//     }
// }
// add_action('template_redirect', 'ortho_template_redirect');



function add_ortho_rewrite() {

    add_rewrite_rule(
        '^([^/]+)/ortho/?$',
        'index.php?post_type=dma_location&name=$matches[1]&ortho_page=1',
        'top'
    );

}
add_action('init', 'add_ortho_rewrite');


function add_query_vars($vars) {

    $vars[] = 'ortho_page';

    return $vars;

}
add_filter('query_vars', 'add_query_vars');


function ortho_template_redirect() {

    if (get_query_var('ortho_page')) {

        include get_template_directory() . '/single-dma-ortho.php';
        exit;

    }

}
add_action('template_redirect', 'ortho_template_redirect');


// add JS for show/hide options dma pages date 20 May 

add_action('admin_footer', function() {
    $screen = get_current_screen();
    
    // Check if we're on the edit screen for 'dma-pages' custom post type
    if ($screen && $screen->base === 'post' && $screen->post_type === 'dma-pages') {
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            var $radioChoose = $('input[name="acf[field_6a0da043d2f86]"]');
            var $dmaGroup = $('#acf-group_69d881e17d62a');      
            var $orthoGroup = $('#acf-group_6a0ae3f16cbd3');   
            
            function togglePageSettings() {
                var selectedValue = $radioChoose.filter(':checked').val();
                
                if (selectedValue === 'DMA Pages') {
                    $dmaGroup.show('fast');
                    $orthoGroup.hide('fast');
                } else if (selectedValue === 'Ortho Page') {
                    $dmaGroup.hide('fast');
                    $orthoGroup.show('fast');
                } else {
                    $dmaGroup.hide('fast');
                    $orthoGroup.hide('fast');
                }
            }
            
            $radioChoose.on('change', function() {
                togglePageSettings();
            });
            
            togglePageSettings();
        });
        </script>
        <?php
    }
});



/**
 * Populate the Primary and Secondary Location fields in the Gravity Form
 * with data from the Locations CPT on the New Doctor Bio page.
 *
 * Date: 29-05-2026
 */

add_filter('gform_pre_render_8', 'populate_sage_locations');
add_filter('gform_pre_validation_8', 'populate_sage_locations');
add_filter('gform_pre_submission_filter_8', 'populate_sage_locations');
add_filter('gform_admin_pre_render_8', 'populate_sage_locations');

function populate_sage_locations($form) {

    $target_fields = array(19, 18);

    $locations = get_posts(array(
        'post_type'      => 'locations',
        'post_status'    => array('publish'),
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ));

    $choices = array();
    // $choices[] = array(
    //     'text'  => 'Choose Location',
    //     'value' => ''
    // );

    foreach ($locations as $location) {

        $title = get_the_title($location->ID);

        if (strpos($title, 'Sage Dental of') !== 0) {
            $title = 'Sage Dental of ' . $title;
        }

        $choices[] = array(
            'text'  => $title,
            'value' => $title
        );
    }

    foreach ($form['fields'] as &$field) {

        if (in_array($field->id, $target_fields)) {

            $field->choices = $choices;
        }
    }

    return $form;
}






 
function sage_accessibility_fixes_enqueue() {
    wp_enqueue_style(
        'sage-a11y-fixes-css',
        get_stylesheet_directory_uri() . '/assets/accessibility/accessibility-fixes.css',
        array(),
        time()
    );
 
    wp_enqueue_script(
        'sage-a11y-fixes-js',
        get_stylesheet_directory_uri() . '/assets/accessibility/accessibility-fixes.js',
        array(),
        time(),
        true 
    );
 
    if ( function_exists( 'gravity_form' ) ) {
        wp_enqueue_script(
            'sage-a11y-gforms-fixes-js',
            get_stylesheet_directory_uri() . '/assets/accessibility/gravity-forms-a11y-fixes.js',
            array( 'jquery' ),
            time(),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'sage_accessibility_fixes_enqueue', 20 );

/**
 * ADA-100108: Expose Records Request Gravity Form section titles as semantic H3 headings.
 */
add_filter('gform_pre_render_5', 'sage_records_request_section_headings');
function sage_records_request_section_headings($form) {
    if (empty($form['fields']) || !is_array($form['fields'])) {
        return $form;
    }

    foreach ($form['fields'] as &$field) {
        if (($field->type ?? '') !== 'html') {
            continue;
        }
        $raw = (string) ($field->content ?? '');
        $trimmed = trim(wp_strip_all_tags($raw));
        if (
            in_array((int) ($field->id ?? 0), array(12, 26), true) ||
            stripos($trimmed, 'Recipient (Entity or Person Receiving Information)') !== false ||
            strcasecmp($trimmed, 'SIGNATURES') === 0
        ) {
            if (stripos($raw, '<h3') === false) {
                $field->content = '<h3 class="records-section-heading">' . trim($raw) . '</h3>';
            }
        }
    }

    return $form;
}

/**
 * Set or replace an HTML attribute on matched tags cleanly without duplicates.
 */
function sage_set_html_attr($html, $tag, $attr, $val) {
    return preg_replace_callback('/<' . $tag . '\b([^>]*)>/i', function($m) use ($tag, $attr, $val) {
        $attrs = $m[1];
        if (stripos($attrs, 'type="hidden"') !== false || stripos($attrs, "type='hidden'") !== false) {
            return $m[0];
        }
        $clean = preg_replace('/\s+' . preg_quote($attr, '/') . '\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $attrs);
        return '<' . $tag . $clean . ' ' . $attr . '="' . esc_attr($val) . '">';
    }, $html);
}

/**
 * ADA-100107: Add HTML5 autocomplete attributes to Records Request Patient fields.
 */
add_filter('gform_field_content', 'sage_records_request_autocomplete', 10, 5);
function sage_records_request_autocomplete($content, $field, $value, $lead_id, $form_id) {
    if ((int) $form_id !== 5 || is_admin()) {
        return $content;
    }

    static $recipient_id = null;
    if ($recipient_id === null && class_exists('GFAPI')) {
        $recipient_id = 12;
        $form = GFAPI::get_form(5);
        if (!empty($form['fields']) && is_array($form['fields'])) {
            foreach ($form['fields'] as $f) {
                if (($f->type ?? '') === 'html' && stripos((string) ($f->content ?? ''), 'Recipient (Entity or Person Receiving Information)') !== false) {
                    $recipient_id = (int) $f->id;
                    break;
                }
            }
        }
    } elseif ($recipient_id === null) {
        $recipient_id = 12;
    }

    $fid = (int) ($field->id ?? 0);
    $label = trim(wp_strip_all_tags((string) ($field->label ?? '')));
    $type = (string) ($field->type ?? '');

    if ($fid >= $recipient_id) {
        return $content;
    }

    if (strcasecmp($label, 'Patient Name') === 0 || ($fid === 1 && $type === 'text')) {
        return sage_set_html_attr($content, 'input', 'autocomplete', 'name');
    }

    if (stripos($label, 'Date of Birth') !== false) {
        return sage_set_html_attr($content, 'input', 'autocomplete', 'bday');
    }

    if (strcasecmp($label, 'Phone') === 0 || $type === 'phone') {
        return sage_set_html_attr($content, 'input', 'autocomplete', 'tel');
    }

    if ($type === 'address' || strcasecmp($label, 'Address') === 0) {
        $sub_map = array(
            '_1' => array('input', 'street-address'),
            '_2' => array('input', 'address-line2'),
            '_3' => array('input', 'address-level2'),
            '_4' => array('select', 'address-level1'),
            '_5' => array('input', 'postal-code'),
        );
        foreach ($sub_map as $suffix => $spec) {
            list($tag, $token) = $spec;
            $pattern = '/<' . $tag . '\b(?=[^>]*\bid=["\']input_5_' . $fid . preg_quote($suffix, '/') . '["\'])([^>]*)>/i';
            $content = preg_replace_callback($pattern, function($m) use ($tag, $token) {
                $clean = preg_replace('/\s+autocomplete\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $m[1]);
                return '<' . $tag . $clean . ' autocomplete="' . esc_attr($token) . '">';
            }, $content);
        }
    }

    return $content;
}

/**
 * ADA-100103: Render Gravity Forms #5 submission error banner as <p> instead of <h2>.
 */
add_filter('gform_validation_message_5', 'sage_records_request_validation_message', 10, 2);
function sage_records_request_validation_message($message, $form) {
    return preg_replace('/<(\/?)h[1-6]\b([^>]*)>/i', '<$1p$2>', (string) $message);
}

/**
 * ADA-100106: Disable browser native validation tooltips on Form #5 so text/live-region errors always show.
 */
add_filter('gform_form_tag_5', 'sage_records_request_form_tag', 10, 2);
function sage_records_request_form_tag($form_tag, $form) {
    if (stripos($form_tag, 'novalidate') === false) {
        $form_tag = preg_replace('/^<form\b/i', '<form novalidate="novalidate"', $form_tag);
    }
    return $form_tag;
}

/**
 * ADA-100106: Enforce descriptive format error messages on non-empty malformed Form #5 values.
 */
add_filter('gform_field_validation_5', 'sage_records_request_field_validation', 10, 4);
function sage_records_request_field_validation($result, $value, $form, $field) {
    if (empty($result['is_valid']) || rgblank($value)) {
        return $result;
    }

    $type  = (string) ($field->type ?? '');
    $label = trim(wp_strip_all_tags((string) ($field->label ?? '')));

    if ($type === 'email' && !is_array($value)) {
        $email = trim((string) $value);
        if ($email !== '' && !is_email($email)) {
            $result['is_valid'] = false;
            $result['message']  = 'Invalid email. Required format: email@email.com.';
        }
    } elseif ($type === 'date' && !is_array($value)) {
        $date_str = trim((string) $value);
        if ($date_str !== '') {
            $valid_date = false;
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $date_str, $m)) {
                $y = (int) $m[3];
                $valid_date = ($y >= 1900 && $y <= 2100 && checkdate((int) $m[1], (int) $m[2], $y));
            }
            if (!$valid_date) {
                $result['is_valid'] = false;
                $result['message']  = 'Invalid date. Required format: MM/DD/YYYY (e.g., 01/31/2000).';
            }
        }
    } elseif ($type === 'phone' && !is_array($value)) {
        $raw = trim((string) $value);
        $digits = preg_replace('/\D+/', '', $raw);
        if ($raw !== '' && preg_match('/[A-Za-z0-9]/', $raw) && (preg_match('/[A-Za-z]/', $raw) || (strlen($digits) !== 10 && !(strlen($digits) === 11 && $digits[0] === '1')))) {
            $result['is_valid'] = false;
            $result['message']  = 'Invalid phone number. Required format: (555) 555-5555.';
        }
    } elseif ($type === 'address' && is_array($value)) {
        $fid = (int) ($field->id ?? 0);
        $zip = trim((string) ($value[$fid . '.5'] ?? ''));
        if ($zip !== '' && !preg_match('/^\d{5}(-\d{4})?$/', $zip)) {
            $result['is_valid'] = false;
            $result['message']  = 'Invalid ZIP Code. Required format: 12345 or 12345-6789.';
        }
    } elseif (stripos($label, 'Social Security') !== false && !is_array($value)) {
        $ssn = trim((string) $value);
        if ($ssn !== '' && !preg_match('/^\d{4}$/', $ssn)) {
            $result['is_valid'] = false;
            $result['message']  = 'Invalid Social Security Number (Last 4 Digits). Required format: 4 digits (e.g., 1234).';
        }
    }

    return $result;
}




// Add Location Module for Dentists Area Date: 28 May 2026

add_action('add_meta_boxes', function() {
    add_meta_box(
        'dentist_locations_box',
        'Assigned Locations',
        'render_dentist_locations_box',
        'dentists',
        'side'
    );
});


function render_dentist_locations_box($post) {

    $dentist_id = $post->ID;

    $locations = get_posts([
        'post_type' => 'locations',
        'numberposts' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ]);

    wp_nonce_field('dentist_locations_ajax', 'dentist_locations_nonce');

    // Collect assigned locations
    $assigned_locations = [];

    foreach ($locations as $location) {
        $assigned = get_field('dentists', $location->ID);

        if (is_array($assigned) && in_array($dentist_id, $assigned)) {
            $assigned_locations[] = $location->post_title;
        }
    }

    $assigned_count = count($assigned_locations);
    ?>

    <style>
        .dl-header {
            font-size: 12px;
            margin-bottom: 8px;
            background: #f6f7f7;
            padding: 6px;
            border: 1px solid #ddd;
        }

        .dl-search {
            width: 100%;
            padding: 6px;
            margin-bottom: 8px;
            border: 1px solid #ddd;
            font-size: 13px;
        }

        .dl-wrap {
            max-height: 280px;
            overflow-y: auto;
            border: 1px solid #ddd;
            background: #fff;
            margin-bottom: 10px;
        }

        .dl-item {
            display: flex;
            gap: 8px;
            padding: 6px 8px;
            border-bottom: 1px solid #f1f1f1;
        }

        .dl-item:hover {
            background: #f5f5f5;
        }

        .dl-btn {
            width: 100%;
            padding: 8px;
            background: #2271b1;
            color: #fff;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        .dl-btn:hover {
            background: #135e96;
        }

        .dl-status {
            font-size: 12px;
            margin-top: 6px;
        }

        .dl-selected {
            font-size: 11px;
            margin-top: 6px;
            color: #444;
        }

        input.dl-checkbox {
            margin-top: 2px;
        }
    </style>

    <!-- 🔢 HEADER (COUNT + SELECTED LIST) -->
    <div class="dl-header">
        <strong>Assigned:</strong> <?php echo $assigned_count; ?>
        <div class="dl-selected">
            <?php echo !empty($assigned_locations)
                ? implode(', ', $assigned_locations)
                : 'No locations assigned'; ?>
        </div>
    </div>

    <!-- 🔍 SEARCH -->
    <input type="text"
           class="dl-search"
           placeholder="Search locations..."
           id="dl-search">

    <div class="dl-wrap" id="dl-wrap">

        <?php foreach ($locations as $location):

            $assigned = get_field('dentists', $location->ID);
            $checked = ($assigned && in_array($dentist_id, $assigned)) ? 'checked' : '';

        ?>
            <label class="dl-item">
                <input type="checkbox"
                       class="dl-checkbox"
                       value="<?php echo esc_attr($location->ID); ?>"
                       <?php echo $checked; ?>>

                <span><?php echo esc_html($location->post_title); ?></span>
            </label>
        <?php endforeach; ?>

    </div>

    <button type="button" class="dl-btn" id="dl-update">
        Update Locations
    </button>

    <div class="dl-status" id="dl-status"></div>

    <script>
        // 🔍 SEARCH
        document.getElementById('dl-search').addEventListener('keyup', function () {
            let filter = this.value.toLowerCase();

            document.querySelectorAll('.dl-item').forEach(function (item) {
                let text = item.innerText.toLowerCase();
                item.style.display = text.includes(filter) ? 'flex' : 'none';
            });
        });

        // 💾 UPDATE AJAX
        document.getElementById('dl-update').addEventListener('click', function () {

            let selected = [];

            document.querySelectorAll('.dl-checkbox:checked').forEach(function (el) {
                selected.push(el.value);
            });

            let data = new FormData();
            data.append('action', 'update_dentist_locations');
            data.append('dentist_id', <?php echo (int) $dentist_id; ?>);
            data.append('locations', JSON.stringify(selected));
            data.append('nonce', '<?php echo wp_create_nonce("update_dentist_locations"); ?>');

            document.getElementById('dl-status').innerText = 'Updating...';

            fetch(ajaxurl, {
                method: 'POST',
                body: data
            })
            .then(res => res.json())
            .then(res => {
                if (res.success) {
                    document.getElementById('dl-status').innerText = 'Updated successfully ✔';
                    location.reload(); // 🔥 refresh to update count + names instantly
                } else {
                    document.getElementById('dl-status').innerText = 'Update failed ❌';
                }
            });
        });
    </script>

    <?php
}


add_action('wp_ajax_update_dentist_locations', function() {

    if (!isset($_POST['nonce']) ||
        !wp_verify_nonce($_POST['nonce'], 'update_dentist_locations')) {
        wp_send_json_error();
    }

    $dentist_id = intval($_POST['dentist_id']);
    $selected_locations = json_decode(stripslashes($_POST['locations']), true);

    if (!is_array($selected_locations)) {
        $selected_locations = [];
    }

    $all_locations = get_posts([
        'post_type' => 'locations',
        'numberposts' => -1,
        'post_status' => 'publish'
    ]);

    foreach ($all_locations as $location) {

        $dentists = get_field('dentists', $location->ID);

        if (is_array($dentists)) {

            $updated = array_filter($dentists, function($id) use ($dentist_id) {
                return $id != $dentist_id;
            });

            update_field('dentists', $updated, $location->ID);
        }
    }

    foreach ($selected_locations as $location_id) {

        $dentists = get_field('dentists', $location_id);

        if (!is_array($dentists)) {
            $dentists = [];
        }

        if (!in_array($dentist_id, $dentists)) {
            $dentists[] = $dentist_id;
        }

        update_field('dentists', $dentists, $location_id);
    }

    wp_send_json_success();
});

 add_action('template_redirect', function () {
    if (is_admin()) {
        return;
    }

    $request_uri = $_SERVER['REQUEST_URI'] ?? '';

    if ($request_uri === '/sage/es/Oferta/' || $request_uri === '/sage/es/Oferta') {
        wp_redirect('https://simpleseogroup.co/sage/es/', 301);
        exit;
    }
    if ($request_uri === '/sage/offers/' || $request_uri === '/sage/offers') {
    wp_redirect('https://simpleseogroup.co/sage/', 301);
    exit;
}
});




// ============================================================================
// EXPORT INSURANCE PROVIDERS (CSV & EXCEL)
// Post Type: insurance-provider (wp-admin/edit.php?post_type=insurance-provider)
// Columns: S.No., Insurance Name, Publish Status, Publish Date
// ============================================================================

// 1. Add Export buttons in table navigation bar (tablenav top next to Filter button)
add_action('manage_posts_extra_tablenav', 'add_insurance_provider_export_buttons');
function add_insurance_provider_export_buttons($which)
{
    global $typenow, $pagenow;
    if ($pagenow !== 'edit.php' || $typenow !== 'insurance-provider' || $which !== 'top') {
        return;
    }

    $nonce = wp_create_nonce('export_insurance_providers_nonce');
    $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
    $status = isset($_GET['post_status']) ? sanitize_text_field($_GET['post_status']) : '';
    $tax = isset($_GET['insurance-tag']) ? sanitize_text_field($_GET['insurance-tag']) : '';

    $csv_url = add_query_arg([
        'post_type'                  => 'insurance-provider',
        'export_insurance_providers' => '1',
        'export_format'              => 'csv',
        '_wpnonce'                   => $nonce,
        's'                          => $search,
        'post_status'                => $status,
        'insurance-tag'              => $tax,
    ], admin_url('edit.php'));

    $excel_url = add_query_arg([
        'post_type'                  => 'insurance-provider',
        'export_insurance_providers' => '1',
        'export_format'              => 'excel',
        '_wpnonce'                   => $nonce,
        's'                          => $search,
        'post_status'                => $status,
        'insurance-tag'              => $tax,
    ], admin_url('edit.php'));
    ?>
    <div class="alignleft actions" style="margin-left: 6px; display: inline-flex; gap: 4px; align-items: center;">
        <a href="<?php echo esc_url($csv_url); ?>" class="button button-primary" style="display:inline-flex;align-items:center;gap:4px;height:30px;line-height:28px;">
            <span class="dashicons dashicons-media-spreadsheet" style="font-size:15px;width:15px;height:15px;line-height:15px;margin-top:1px;"></span>
            Export to CSV
        </a>
        <a href="<?php echo esc_url($excel_url); ?>" class="button" style="display:inline-flex;align-items:center;gap:4px;height:30px;line-height:28px;background:#f6f7f7;">
            <span class="dashicons dashicons-media-default" style="font-size:15px;width:15px;height:15px;line-height:15px;margin-top:1px;"></span>
            Export to Excel
        </a>
    </div>
    <?php
}

// 2. Add Bulk Action: "Export to CSV" & "Export to Excel"
add_filter('bulk_actions-edit-insurance-provider', 'register_insurance_provider_bulk_export');
function register_insurance_provider_bulk_export($bulk_actions)
{
    $bulk_actions['export_insurance_csv'] = __('Export to CSV', 'sage');
    $bulk_actions['export_insurance_excel'] = __('Export to Excel', 'sage');
    return $bulk_actions;
}

add_filter('handle_bulk_actions-edit-insurance-provider', 'handle_insurance_provider_bulk_export', 10, 3);
function handle_insurance_provider_bulk_export($redirect_to, $doaction, $post_ids)
{
    if (in_array($doaction, ['export_insurance_csv', 'export_insurance_excel']) && !empty($post_ids)) {
        $format = ($doaction === 'export_insurance_excel') ? 'excel' : 'csv';
        return add_query_arg([
            'post_type'                  => 'insurance-provider',
            'export_insurance_providers' => '1',
            'export_format'              => $format,
            'export_ids'                 => implode(',', array_map('intval', $post_ids)),
            '_wpnonce'                   => wp_create_nonce('export_insurance_providers_nonce')
        ], admin_url('edit.php'));
    }
    return $redirect_to;
}

// 3. Handle Export Download on admin_init before any HTML output
add_action('admin_init', 'handle_insurance_providers_export_download');
function handle_insurance_providers_export_download()
{
    if (!isset($_GET['export_insurance_providers']) || $_GET['export_insurance_providers'] !== '1') {
        return;
    }

    if (!isset($_GET['post_type']) || $_GET['post_type'] !== 'insurance-provider') {
        return;
    }

    if (!current_user_can('edit_posts')) {
        wp_die(__('You do not have sufficient permissions to export this data.', 'sage'));
    }

    if (isset($_GET['_wpnonce']) && !wp_verify_nonce($_GET['_wpnonce'], 'export_insurance_providers_nonce')) {
        wp_die(__('Security check failed. Please refresh the page and try again.', 'sage'));
    }

    // Build query args
    $args = [
        'post_type'      => 'insurance-provider',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'post_status'    => ['publish', 'draft', 'pending', 'private', 'future'],
    ];

    // Selected post IDs from Bulk Action
    if (!empty($_GET['export_ids'])) {
        $selected_ids = array_filter(array_map('intval', explode(',', $_GET['export_ids'])));
        if (!empty($selected_ids)) {
            $args['post__in'] = $selected_ids;
            unset($args['post_status']); // export selected regardless of status
        }
    } else {
        // Filter by status if specified in list view
        if (!empty($_GET['post_status']) && $_GET['post_status'] !== 'all') {
            $args['post_status'] = sanitize_text_field($_GET['post_status']);
        }

        // Filter by search keyword if present
        if (!empty($_GET['s'])) {
            $args['s'] = sanitize_text_field($_GET['s']);
        }

        // Filter by taxonomy if present
        if (!empty($_GET['insurance-tag'])) {
            $args['tax_query'][] = [
                'taxonomy' => 'insurance-tag',
                'field'    => 'slug',
                'terms'    => sanitize_text_field($_GET['insurance-tag']),
            ];
        }
    }

    $query = new WP_Query($args);

    if (!$query->have_posts()) {
        wp_die(__('No Insurance Providers found to export.', 'sage'));
    }

    // Prepare clean rows
    $rows = [];
    $serial = 1;
    while ($query->have_posts()) {
        $query->the_post();
        $post_id = get_the_ID();
        $post = get_post($post_id);

        // 1. Clean Title (no HTML entities or tags)
        $title = html_entity_decode(get_the_title($post_id), ENT_QUOTES, 'UTF-8');
        $title = trim(strip_tags($title));

        // 2. Publish Status (Published, Draft, etc.)
        $status_obj = get_post_status_object($post->post_status);
        $status_label = $status_obj ? $status_obj->label : ucfirst($post->post_status);

        // 3. Publish Date (e.g. 2026-03-12 01:35 PM)
        $publish_date = get_the_date('Y-m-d h:i A', $post_id);

        $rows[] = [
            's_no'   => $serial,
            'title'  => $title,
            'status' => $status_label,
            'date'   => $publish_date,
        ];
        $serial++;
    }
    wp_reset_postdata();

    // Clean any prior output buffers
    while (ob_get_level()) {
        ob_end_clean();
    }

    $format = isset($_GET['export_format']) && $_GET['export_format'] === 'excel' ? 'excel' : 'csv';
    $timestamp = date('Y-m-d_H-i');

    if ($format === 'excel') {
        // ==========================================
        // EXCEL (.XLS) FORMAT
        // Opens directly in Excel & OpenOffice Calc without import dialog
        // ==========================================
        $filename = 'insurance-providers-' . $timestamp . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        echo "\xEF\xBB\xBF"; // UTF-8 BOM
        ?>
<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<!--[if gte mso 9]>
<xml>
 <x:ExcelWorkbook>
  <x:ExcelWorksheets>
   <x:ExcelWorksheet>
    <x:Name>Insurance Providers</x:Name>
    <x:WorksheetOptions>
     <x:DisplayGridlines/>
    </x:WorksheetOptions>
   </x:ExcelWorksheet>
  </x:ExcelWorksheets>
 </x:ExcelWorkbook>
</xml>
<![endif]-->
<style>
  table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
  th { background-color: #2271b1; color: #ffffff; font-weight: bold; border: 1px solid #bcbec0; padding: 10px 14px; }
  td { border: 1px solid #dcdcde; padding: 8px 12px; font-size: 13px; color: #1d2327; }
  .center { text-align: center; }
</style>
</head>
<body>
<table border="1">
  <thead>
    <tr>
      <th style="background-color:#2271b1;color:#ffffff;text-align:center;width:70px;">S.No.</th>
      <th style="background-color:#2271b1;color:#ffffff;text-align:left;width:320px;">Insurance Name</th>
      <th style="background-color:#2271b1;color:#ffffff;text-align:center;width:140px;">Publish Status</th>
      <th style="background-color:#2271b1;color:#ffffff;text-align:center;width:180px;">Publish Date</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td class="center"><?php echo esc_html($r['s_no']); ?></td>
      <td><?php echo esc_html($r['title']); ?></td>
      <td class="center"><?php echo esc_html($r['status']); ?></td>
      <td class="center"><?php echo esc_html($r['date']); ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
        <?php
        exit;
    } else {
        // ==========================================
        // CSV (.CSV) FORMAT
        // Clean 4 columns with UTF-8 BOM
        // ==========================================
        $filename = 'insurance-providers-' . $timestamp . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $output = fopen('php://output', 'w');

        // UTF-8 BOM
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Exact 4 columns requested by user
        fputcsv($output, ['S.No.', 'Insurance Name', 'Publish Status', 'Publish Date']);

        foreach ($rows as $r) {
            fputcsv($output, [
                $r['s_no'],
                $r['title'],
                $r['status'],
                $r['date']
            ]);
        }

        fclose($output);
        exit;
    }
}


