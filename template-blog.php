<?php
/**  Template Name: Blog 
 **/
get_header(); ?>
<?php
$blog_banner_section = get_field('blog_banner_section');
$background_image = $blog_banner_section['background_image'];
$banner_heading = $blog_banner_section['banner_heading'];
?>
<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
    <div class="container_main">
        <div class="wrapper">
            <h1><?php echo $banner_heading; ?></h1>
            <div class="breadcrumb-wrap">
                <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
            </div>
        </div>
    </div>
</section>

<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
    <div class="container_main">
        <div class="wrapper">
            <div class="breadcrumb-wrap">
                <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
            </div>
        </div>
    </div>
</section>

<?php
// Get the latest post for featured section
$latest_post_args = array(
    'post_type' => 'post',
    'posts_per_page' => 1,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC',
);
$latest_post_query = new WP_Query($latest_post_args);
$latest_post_id = 0;

if ($latest_post_query->have_posts()) {
    $latest_post_query->the_post();
    $latest_post_id = get_the_ID();
    wp_reset_postdata();
}
?>

<section class="category-post-news new-phase-cat-post" data-feature-link="<?php the_permalink($latest_post_id);?>">
    <div class="container_main">
        <div class="popular-blog">
            <!-- Left Column: Post Image -->
            <div class="blog-highlight-img">
                <div class="gird-cmn-right">
                    <a href="<?php the_permalink($latest_post_id);?>" aria-label="<?php echo esc_attr(get_the_title($latest_post_id)); ?>">
                    <?php
                    if ($latest_post_id) {
                        $post_image = get_the_post_thumbnail_url($latest_post_id, 'full');
                        if ($post_image): ?>
                            <img class="w-100" src="<?php echo esc_url($post_image); ?>"
                                alt="<?php echo esc_attr(get_the_title($latest_post_id)); ?>"
                                aria-hidden="true">
                        <?php endif;
                    }
                    ?>
                </a>
                </div>
            </div>
            <!-- Right Column: Post Title and Subtitle -->
            
            <div class="blog-highlight-text">
                
                <div class="gird-cmn-left">
                    <?php if ($latest_post_id): 
                        $latest_post = get_post($latest_post_id);
                        ?>
                        <!--<p class="post-date">-->
                        <!--    <span>-->
                        <!--        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"-->
                        <!--            fill="none">-->
                        <!--            <path-->
                        <!--                d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z"-->
                        <!--                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />-->
                        <!--        </svg>-->
                        <!--    </span>-->
                        <!--    <span>-->
                        <!--        Posted on: <?php echo esc_html(get_the_date('F j, Y', $latest_post_id)); ?>-->
                        <!--    </span>-->
                        <!--</p>-->
                        <div class="subtile-text">
                            <?php
                            $categories = get_the_category($latest_post_id);
                            if ($categories) {
                                foreach ($categories as $index => $category) {
                                    $category_link = get_category_link($category->term_id);
                                    $category_class = strtolower(str_replace(' ', '-', $category->name));
                                    echo '<a href="' . esc_url($category_link) . '" aria-label="category ' . esc_attr($category->name) . '"><span class="category-new' . esc_attr($category_class) . '">' . esc_html($category->name) . '</span></a>';
                                    if ($index < count($categories) - 1) {
                                        echo ' ';
                                    }
                                }
                            }
                            ?>
                        </div>
                        <h2><?php echo esc_html(get_the_title($latest_post_id)); ?></h2>
                        <p class="small-p">
                            <?php 
                            $content = get_post_field('post_content', $latest_post_id);
                            echo wp_trim_words($content, 37, '');
                            ?>
                        </p>
                        <a href="<?php echo esc_url(get_permalink($latest_post_id)); ?>" class="read-more-link" aria-label="Read full blog">
                            Read Full Blog
                            <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
                                <path
                                    d="M20.7071 8.07112C21.0976 7.6806 21.0976 7.04743 20.7071 6.65691L14.3431 0.292947C13.9526 -0.0975773 13.3195 -0.0975774 12.9289 0.292947C12.5384 0.683471 12.5384 1.31664 12.9289 1.70716L18.5858 7.36402L12.9289 13.0209C12.5384 13.4114 12.5384 14.0446 12.9289 14.4351C13.3195 14.8256 13.9526 14.8256 14.3431 14.4351L20.7071 8.07112ZM0 7.36401L-8.74228e-08 8.36401L20 8.36402L20 7.36402L20 6.36402L8.74228e-08 6.36401L0 7.36401Z"
                                    fill="white" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </div> 
            </div>
        </div>
    </div>
</section>

<section class="post-all-content blogs-list">
    <div class="container_main">
        <div class="row category-posts">
            <?php
            // Get all posts except the latest one
            $paged = max(1, get_query_var('paged'), get_query_var('page'));
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 12,
                'post_status' => 'publish',
                'paged' => $paged,
                //'orderby' => 'date',
                'order' => 'DESC',
            );
            
            // Exclude latest post only if we have one
            if ($latest_post_id) {
                $args['post__not_in'] = array($latest_post_id);
            }
            
            $all_posts = new WP_Query($args);
            
            if ($all_posts->have_posts()):
                while ($all_posts->have_posts()):
                    $all_posts->the_post();
                    $current_post_id = get_the_ID();
                    ?>
                    <div class="cat-list">
                        <div class="inner-cat">
                            <div class="cat-image">
                                <a href="<?php the_permalink(); ?>"
                                    aria-label="Click here to read about <?php echo esc_attr(get_the_title()); ?>">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('large', ['class' => 'attachment-large']);
                                    } else {
                                        echo '<img src="' . esc_url(get_template_directory_uri() . '/assets/images/no-image.jpg') . '" alt="No image" aria-hidden="true">';
                                    }
                                    ?>
                                </a>
                            </div>
                            <div class="cat-heading" data-cat-feature-link="<?php the_permalink();?>">
                                <div class="cat-date-show">
                                    <span class="subtile-text">
                                        <?php
                                        $categories = get_the_category();
                                        if ($categories) {
                                            $category_count = 0;
                                            foreach ($categories as $index => $category) {
                                                $category_link = get_category_link($category->term_id);
                                                $category_class = strtolower(str_replace(' ', '-', $category->name));
                                                
                                                // Add special classes for first, second, and third categories
                                                $special_class = '';
                                                if ($category_count === 0) {
                                                    $special_class = 'category-help-and-advice';
                                                } elseif ($category_count === 1) {
                                                    $special_class = 'category-news';
                                                } elseif ($category_count === 2) {
                                                    $special_class = 'category-technology';
                                                }
                                                
                                                // Combine both classes
                                                $all_classes = 'category-' . esc_attr($category_class);
                                                if ($special_class) {
                                                    $all_classes .= ' ' . $special_class;
                                                }
                                                
                                                echo '<a aria-label="category ' . esc_attr($category->name) . '" class="' . $all_classes . '" href="' . esc_url($category_link) . '"><span>' . esc_html($category->name) . '</span></a>';
                                                
                                                if ($index < count($categories) - 1) {
                                                    echo ' ';
                                                }
                                                $category_count++;
                                            }
                                        }
                                        ?>
                                    </span>
<!--                                     <p class="post-date">-->
<!--                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18"-->
<!--                                            fill="none">-->
<!--                                            <path-->
<!--                                                d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z"-->
<!--                                                stroke="white" stroke-width="1.5" stroke-linecap="round"-->
<!--                                                stroke-linejoin="round" />-->
<!--                                        </svg></span>-->
                                    <!-- Displaying the post creation date dynamically -->
<!--                                    <span><svg xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18" fill="none">-->
<!--<path d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>-->
<!--</svg> <?php echo get_the_date('M j, Y'); ?></span>-->
<!--                                </p>-->
                                </div>
                                <h2 class="cat-title">
                                    <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?> <?php echo esc_attr(get_the_title()); ?>"><?php echo wp_trim_words(get_the_title(), 8, '...'); ?></a>
                                </h2>
                                <p class="small-p">
                                    <?php echo wp_trim_words(get_the_content(), 37, '...'); ?>
                                </p>
                                <a href="<?php the_permalink(); ?>" aria-label="Read full blog: <?php echo esc_attr(get_the_title()); ?>" class="read-more-link">Read Full Blog 
                                    <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
                                        <path d="M20.7071 8.07112C21.0976 7.6806 21.0976 7.04743 20.7071 6.65691L14.3431 0.292947C13.9526 -0.0975773 13.3195 -0.0975774 12.9289 0.292947C12.5384 0.683471 12.5384 1.31664 12.9289 1.70716L18.5858 7.36402L12.9289 13.0209C12.5384 13.4114 12.5384 14.0446 12.9289 14.4351C13.3195 14.8256 13.9526 14.8256 14.3431 14.4351L20.7071 8.07112ZM0 7.36401L-8.74228e-08 8.36401L20 8.36402L20 7.36402L20 6.36402L8.74228e-08 6.36401L0 7.36401Z" fill="url(#paint0_linear_129_1975_<?php echo esc_attr($current_post_id); ?>)"/>
                                        <defs>
                                            <linearGradient id="paint0_linear_129_1975_<?php echo esc_attr($current_post_id); ?>" x1="-4.37114e-08" y1="7.86401" x2="20" y2="7.86402" gradientUnits="userSpaceOnUse">
                                                <stop stop-color="#086888"/>
                                                <stop offset="1" stop-color="#1C689C"/>
                                            </linearGradient>
                                        </defs>
                                    </svg>
                                </a>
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
                      'prev_text' => __('<svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
<path d="M6 11L1 6L6 1" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>'),
'next_text' => __('<svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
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
                    
                    // Add ARIA label to previous link
    $pagination = preg_replace(
        '/<a([^>]*)class="([^"]*prev page-numbers[^"]*)"([^>]*)>(.*?)<\/a>/s',
        '<a$1class="$2"$3 aria-label="Previous page">$4</a>',
        $pagination
    );
    
    // Add ARIA label to next link
    $pagination = preg_replace(
        '/<a([^>]*)class="([^"]*next page-numbers[^"]*)"([^>]*)>(.*?)<\/a>/s',
        '<a$1class="$2"$3 aria-label="Next page">$4</a>',
        $pagination
    );
    
    // Handle cases where prev/next might be spans (disabled)
    $pagination = preg_replace(
        '/<span([^>]*)class="([^"]*prev page-numbers[^"]*)"([^>]*)>(.*?)<\/span>/s',
        '<span$1class="$2"$3 aria-disabled="true" aria-label="Previous page">$4</span>',
        $pagination
    );
    
    $pagination = preg_replace(
        '/<span([^>]*)class="([^"]*next page-numbers[^"]*)"([^>]*)>(.*?)<\/span>/s',
        '<span$1class="$2"$3 aria-disabled="true" aria-label="Next page">$4</span>',
        $pagination
    );
    
    // Add aria-hidden to SVGs only when missing
    $pagination = preg_replace(
        '/<svg(?![^>]*aria-hidden)/i',
        '<svg aria-hidden="true"',
        $pagination
    );

                    echo $pagination;
                    ?>
                </div>
                <?php
                wp_reset_postdata();
            else:
                echo '<p>No more posts found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>

