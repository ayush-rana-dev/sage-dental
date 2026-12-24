<?php
/**
 * Template for displaying Category Archive pages
 *
 * @package WordPress
 * @subpackage Sage
 * @since Sage 1.0
 */

get_header(); ?>
<section class="inner-banner-main desktop-banner"
    style="background-image: url('<?php echo esc_url(get_site_url() . '/wp-content/uploads/2026/01/938-1.png'); ?>');">
    <div class="container_main">
        <div class="wrapper">
            <h1>Latest News and Sage Advice</h1>
            <div class="breadcrumb-wrap">
                <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
            </div>
        </div>
    </div>
</section>

<section class="inner-banner-main mobile-banner"
    style="background-image: url('<?php echo esc_url(get_site_url() . '/wp-content/uploads/2026/01/938-1.png'); ?>');">
    <div class="container_main">
        <div class="wrapper">
            <div class="breadcrumb-wrap">
                <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
            </div>
        </div>
    </div>
</section>

<?php
// Query for the latest published post (to be used in first section and excluded from second)
$latest_post_args = array(
    'post_type'      => 'post',
    'posts_per_page' => 1,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
    'no_found_rows'  => true,
);

$latest_post_query = new WP_Query($latest_post_args);
$latest_post_id = 0;

if ($latest_post_query->have_posts()) :
    $latest_post_query->the_post();
    $latest_post_id = get_the_ID();
    wp_reset_postdata();
endif;
?>



<section class="cateogery-post-news new-phase-cat-post d-none">
    <div class="container_main">
        <div class="popular-blog">
            <?php
            // Re-run query to display the latest post
            $latest_post_query = new WP_Query($latest_post_args);
            
            if ($latest_post_query->have_posts()) :
                while ($latest_post_query->have_posts()) : $latest_post_query->the_post();
                    $post_id = get_the_ID();
            ?>
            <!-- Left Column: Post Image -->
            <div class="blog-highlight-img">
                <div class="gird-cmn-right">
                    <?php
                    $post_image = get_the_post_thumbnail_url($post_id, 'full'); 
                    if ($post_image): ?>
                        <img class="w-100" src="<?php echo esc_url($post_image); ?>"
                            alt="<?php echo esc_attr(get_the_title($post_id)); ?>" aria-hidden="true">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Post Title and Subtitle -->
            <div class="blog-highlight-text">
                <div class="gird-cmn-left">
                    <p class="post-date">
                        <span><svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"
                                fill="none">
                                <path
                                    d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg></span>
                        <span><?php echo get_the_date('F j, Y'); ?></span>
                    </p>
                    <span class="subtile-text">
                        <?php
                        $categories = get_the_category();
                        if ($categories) {
                            foreach ($categories as $index => $category) {
                                $category_link = get_category_link($category->term_id);
                                $category_class = strtolower(str_replace(' ', '-', $category->name));
                                echo '<a href="' . esc_url($category_link) . '" aria-label="'. esc_html($category->name) .'" ><span class="category-new' . esc_attr($category_class) . '">' . esc_html($category->name) . '</span></a>';
                                if ($index < count($categories) - 1) {
                                    echo ' ';
                                }
                            }
                        }
                        ?>
                    </span>

                    <h2><?php echo esc_html(get_the_title()); ?></h2>
                    <p class="small-p">
                        <?php echo wp_trim_words(get_the_content(), 37, ''); ?>
                    </p>
                    <a href="<?php the_permalink(); ?>" class="read-more-link" aria-label="Read Full Blog">Read Full Blog <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
<path d="M20.7071 8.07112C21.0976 7.6806 21.0976 7.04743 20.7071 6.65691L14.3431 0.292947C13.9526 -0.0975773 13.3195 -0.0975774 12.9289 0.292947C12.5384 0.683471 12.5384 1.31664 12.9289 1.70716L18.5858 7.36402L12.9289 13.0209C12.5384 13.4114 12.5384 14.0446 12.9289 14.4351C13.3195 14.8256 13.9526 14.8256 14.3431 14.4351L20.7071 8.07112ZM0 7.36401L-8.74228e-08 8.36401L20 8.36402L20 7.36402L20 6.36402L8.74228e-08 6.36401L0 7.36401Z" fill="white"/>
</svg></a>
                </div>
            </div>
            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No latest post found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php
$category = get_queried_object();
$cat_class = '';

if (!empty($category) && isset($category->slug)) {
    $cat_class = $category->slug;
}
?>

<section class="post-all-content blogs-list <?php echo esc_attr($cat_class); ?>">
    <div class="container_main">
        <div class="row category-posts">

            <?php
            $paged = max(1, get_query_var('paged'), get_query_var('page'));
            $current_cat = get_queried_object();
            
            // Build args for category posts, excluding the latest post
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 12,
                'post_status' => 'publish',
                'paged' => $paged,
                'cat' => $current_cat->term_id,
            );
            
            // Exclude the latest post if it exists
            if ($latest_post_id > 0) {
                $args['post__not_in'] = array($latest_post_id);
            }
            
            $all_posts = new WP_Query($args);
            
            if ($all_posts->have_posts()):
                $total_posts = $all_posts->found_posts;
                ?>
                <?php while ($all_posts->have_posts()):
                    $all_posts->the_post(); 
                    $current_post_id = get_the_ID();
                    ?>

                    <div class="cat-list">
                        <div class="inner-cat">
                        <div class="cat-image">
                            <a href="<?php the_permalink(); ?>"
                                aria-label="Click Here to Read About <?php echo esc_attr(get_the_title()); ?>">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('large', ['class' => 'attachment-large', 'alt' => 'Post Image', 'aria-hidden' => 'true']);
                                } else {
                                    echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/no-image.jpg') . '" alt="No image" aria-hidden="true" >';
                                }
                                ?>
                            </a>
                        </div>
                        <div class="cat-heading">
                            <div class="cat-date-show">
                           <span class="subtile-text">
                                <?php
                                $categories = get_the_category();
                                if ($categories) {
                                    foreach ($categories as $index => $category) {
                                        $category_link = get_category_link($category->term_id);
                                        $category_class = strtolower(str_replace(' ', '-', $category->name));
                                        echo '<a class="category-' . esc_attr($category_class) . '" href="' . esc_url($category_link) . '" aria-label="'.esc_html($category->name).'"><span>' . esc_html($category->name) . '</span></a>';
                                        if ($index < count($categories) - 1) {
                                            echo ' ';
                                        }
                                    }
                                }
                                ?>
                            </span>
                             <p class="post-date">
                        <span><svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"
                                fill="none">
                                <path
                                    d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z"
                                    stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg></span>
                        <span><?php echo get_the_date('M j, Y'); ?></span>
                    </p>
                    </div>
                            <h2 class="cat-title">
                                <a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>"><?php the_title(); ?></a>
                            </h2>
                             <p class="small-p">
                        <?php echo wp_trim_words(get_the_content(), 17, '...'); ?>
                    </p>
                    <a href="<?php the_permalink(); ?>" class="read-more-link" aria-label="Read Full Blog">Read Full Blog <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
<path d="M20.7071 8.07112C21.0976 7.6806 21.0976 7.04743 20.7071 6.65691L14.3431 0.292947C13.9526 -0.0975773 13.3195 -0.0975774 12.9289 0.292947C12.5384 0.683471 12.5384 1.31664 12.9289 1.70716L18.5858 7.36402L12.9289 13.0209C12.5384 13.4114 12.5384 14.0446 12.9289 14.4351C13.3195 14.8256 13.9526 14.8256 14.3431 14.4351L20.7071 8.07112ZM0 7.36401L-8.74228e-08 8.36401L20 8.36402L20 7.36402L20 6.36402L8.74228e-08 6.36401L0 7.36401Z" fill="url(#paint0_linear_129_1975_<?php echo esc_attr(get_the_ID()); ?>)"></path>
<defs>
<linearGradient id="paint0_linear_129_1975_<?php echo esc_attr(get_the_ID()); ?>" x1="-4.37114e-08" y1="7.86401" x2="20" y2="7.86402" gradientUnits="userSpaceOnUse">
<stop stop-color="#086888"></stop>
<stop offset="1" stop-color="#1C689C"></stop>
</linearGradient>
</defs>
</svg></a>
                        </div>
                        </div>
                    </div>

                <?php endwhile; ?>
                
                <div class="pagination text-center">
                    <?php
                    $pagination = paginate_links(array(
                        'total' => $all_posts->max_num_pages,
                        'current' => $paged,
                        'mid_size' => 2,
                        'prev_text' => __('<svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
<path d="M6 11L1 6L6 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>'),
                        'next_text' => __('<svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
<path d="M1 11L6 6L1 1" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>'),
                        'type' => 'list',
                    ));

                    // Expose current page state as a native disabled button widget
                    $pagination = preg_replace(
                        '/<span\b([^>]*)class="([^"]*page-numbers current[^"]*)"([^>]*)>(?:<span>)?(\d+)(?:<\/span>)?<\/span>/i',
                        '<button type="button" disabled $1 class="$2"$3 aria-label="Page $4"><span>$4</span></button>',
                        $pagination
                    );

                    // Wrap normal page numbers (<a>)
                    $pagination = preg_replace(
                        '/<a([^>]*)class="([^"]*page-numbers[^"]*)"([^>]*)>(\d+)<\/a>/',
                        '<a$1class="$2"$3 aria-label="Page $4"><span>$4</span></a>',
                        $pagination
                    );

                    // Add aria-label for prev/next links
                    $pagination = preg_replace(
                        '/<a([^>]*)class="([^"]*prev[^"]*)"([^>]*)>/',
                        '<a$1class="$2"$3 aria-label="Previous page">',
                        $pagination
                    );

                    $pagination = preg_replace(
                        '/<a([^>]*)class="([^"]*next[^"]*)"([^>]*)>/',
                        '<a$1class="$2"$3 aria-label="Next page">',
                        $pagination
                    );

                    echo $pagination;
                    ?>
                </div>
                <?php
                wp_reset_postdata();
            else:
                echo '<p>No posts found in this category.</p>';
            endif;
            ?>

        </div>
    </div>
</section>


<?php // get_sidebar(); ?>
<?php get_footer(); ?>