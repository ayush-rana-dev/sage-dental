<?php
/*
Template Name: Resources Blog
*/
get_header();
?>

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

<!-- dental-guides-sec -->
<section class="dental-guides-sec">
    <div class="container">
          <?php 
$category = get_category_by_slug('dental-guides'); // use your category slug
$category_link = get_category_link($category->term_id);
$category_name = $category->name;
?>
        <div class="tital_main">
            <h2 class="h2"><?php echo $category_name; ?></h2>
            <div class="btn-wpper desktop-btn">
              
                <a class="animate-btn-main" aria-label="SEE ALL SERVICES"
                    href="<?php echo esc_url($category_link); ?>">
                    <span class="text"> view all</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                        aria-hidden="true">
                        <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                    </svg>
                </a>
            </div>
        </div>

        <div class="wrapper_inner">
            <!-- Card 1 -->
<?php
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => -1,
    'category_name'  => 'dental-guides', // slug of category
);

$query = new WP_Query($args);

if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
?>
    
    <div class="card">
        <div class="inner">
            <div class="img">
                <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" alt="<?php the_title(); ?>" />
            </div>
            <div class="card-content">
                <h3><?php the_title(); ?></h3>
                <p>
                    <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                </p>
                <a class="main-btn" href="<?php the_permalink(); ?>">READ MORE</a>
            </div>
        </div>
    </div>

<?php
    endwhile;
    wp_reset_postdata();
else :
    echo '<p>No posts found in Dental Guides category.</p>';
endif;
?>
            
            
            
            
        </div>
    </div>
</section>

<!-- Articles & Advice -->
<section class="articles_advice articles_advice_common">
    <div class="container">
          <?php 
$category_help = get_category_by_slug('help-and-advice'); 
$category_link_help = get_category_link($category_help->term_id);
$category_name_help = $category_help->name;
?>
        <div class="tital_main">
            <h2 class="h2"><?php echo $category_name_help; ?></h2>
            <div class="btn-wpper desktop-btn">
                <a class="animate-btn-main" aria-label="SEE ALL SERVICES"
                    href="<?php echo esc_url($category_link_help); ?>">
                    <span class="text"> view all</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                        aria-hidden="true">
                        <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                    </svg>
                </a>
            </div>
        </div>

        <div class="inner-wrapper">
            
            <?php
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 3, // only 3 posts
    'category_name'  => 'help-and-advice',
    'orderby'        => 'date', // sort by date
    'order'          => 'DESC', // latest first
);

$query = new WP_Query($args);

if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
?>
    <div class="card">
        <div class="img">
            <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>"
                alt="<?php the_title(); ?>" />
        </div>

        <div class="card-content">
            <div class="date-wrapper">
                
                <!-- Category -->
                <div class="btn">
                    <a href="<?php echo get_category_link(get_the_category()[0]->term_id); ?>">
                        <?php echo get_the_category()[0]->name; ?>
                    </a>
                </div>

                <!-- Date -->
                <div class="date">
                    
<svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

                    <span><?php echo get_the_date('M d Y'); ?></span>
                </div>
            </div>

            <!-- Title -->
            <h3><?php echo wp_trim_words(get_the_title(), 8, '...'); ?></h3>

            <!-- Excerpt -->
            <p>
                <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
            </p>

            <!-- Read More -->
            <a class="link" href="<?php the_permalink(); ?>">
                READ MORE
                <svg width="21" height="15" viewBox="0 0 21 15" fill="none">
                    <path d="..." fill="url(#paint0_linear)"/>
                </svg>
            </a>
        </div>
    </div>

<?php
    endwhile;
    wp_reset_postdata();
endif;
?>

            


        </div>
    </div>
</section>



<!-- News & Press Releases  -->
<section class="news_press_releases  articles_advice_common">
    <div class="container">
       <?php 
$cat1 = get_category_by_slug('news');
$cat2 = get_category_by_slug('press-releases');

// Category 1
$cat1_link = get_category_link($cat1->term_id);
$cat1_name = $cat1->name;

// Category 2
$cat2_link = get_category_link($cat2->term_id);
$cat2_name = $cat2->name;
?>
        <div class="tital_main">
            <h2 class="h2"><?php echo $cat1_name; ?> & <?php echo $cat2_name; ?></h2>
            <div class="btn-wpper desktop-btn">
                <a class="animate-btn-main" aria-label="SEE ALL SERVICES"
                    href="<?php echo esc_url($cat1_link); ?>">
                    <span class="text"> view all</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                        aria-hidden="true">
                        <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                    </svg>
                </a>
            </div>
        </div>

        <div class="inner-wrapper">
            <?php
$args = array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'category_name'  => 'news,press-releases', // 👈 multiple categories
    'orderby'        => 'date',
    'order'          => 'DESC',
);

$query = new WP_Query($args);
?>
            <?php if ($query->have_posts()) : 
    while ($query->have_posts()) : $query->the_post();
?>

<div class="card">
    <div class="img">
        <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>" alt="<?php the_title(); ?>" />
    </div>

    <div class="card-content">
        <div class="date-wrapper">

            <!-- Categories -->
            <div class="btn">
                <?php 
                $categories = get_the_category();
                if (!empty($categories)) {
                    foreach ($categories as $cat) {
                        // Only show News & Press Releases
                        if ($cat->slug == 'news' || $cat->slug == 'press-releases') {
                            ?>
                            <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>">
                                <?php echo esc_html($cat->name); ?>
                            </a>
                            <?php
                        }
                    }
                }
                ?>
            </div>

            <!-- Date -->
            <div class="date">
                
<svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>

                <span><?php echo get_the_date('M d Y'); ?></span>
            </div>
        </div>

        <!-- Title -->
        <h3><?php echo wp_trim_words(get_the_title(), 8, '...'); ?></h3>

        <!-- Excerpt -->
        <p><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>

        <!-- Link -->
        <a class="link" href="<?php the_permalink(); ?>">
            READ MORE
        </a>
    </div>
</div>

<?php endwhile; wp_reset_postdata(); endif; ?>


        </div>
    </div>
</section>

<?php get_footer(); ?>