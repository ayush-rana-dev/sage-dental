<?php
/**
 * Template for displaying all single posts
 *
 * @package WordPress
 * @subpackage Sage
 * @since Sage 1.0
 */

get_header(); ?>
<div class="single-category">
    <div class="container_main">
        <!--<div id="content" role="main">-->

        <?php
        /*
         * Run the loop to output the post.
         * If you want to overload this in a child theme then include a file
         * called loop-single.php and that will be used instead.
         */
        //	get_template_part( 'loop', 'single' );
        ?>

        <!--</div><!-- #content -->
        <div class="row align-items-center">
            
            <div class="gird-cmn-right">
                <a href="<?php echo home_url('/blog/'); ?>" aria-label="See Blog"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="17" height="15"
                    viewBox="0 0 17 15" fill="none">
                    <path
                        d="M0.292892 8.07107C-0.0976315 7.68055 -0.0976315 7.04739 0.292892 6.65686L6.65685 0.2929C7.04738 -0.0976243 7.68054 -0.0976243 8.07107 0.2929C8.46159 0.683424 8.46159 1.31659 8.07107 1.70711L2.41421 7.36397L8.07107 13.0208C8.46159 13.4113 8.46159 14.0445 8.07107 14.435C7.68054 14.8256 7.04738 14.8256 6.65685 14.435L0.292892 8.07107ZM17 7.36397V8.36397H1V7.36397V6.36397H17V7.36397Z"
                        fill="url(#paint0_linear_129_2128)" />
                    <defs>
                        <linearGradient id="paint0_linear_129_2128" x1="17" y1="7.86397" x2="1" y2="7.86397"
                            gradientUnits="userSpaceOnUse">
                            <stop stop-color="#086888" />
                            <stop offset="1" stop-color="#1C689C" />
                        </linearGradient>
                    </defs>
                </svg> Back to Blogs</a>
                <?php
                    if (has_post_thumbnail()) {
                        $alt_text = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                        
                        the_post_thumbnail('full', [
                            'class' => 'img-fluid',
                            'alt' => esc_attr($alt_text),
                            'aria-hidden' => 'true'
                        ]);
                    }
                    ?>

            </div>
            <!-- Post Meta: Date, Share -->
            <div class="col-md-12 post-meta post-conatnet-all">
                <span class="post-date">
                    <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18" fill="none">
<path d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg> Posted on:
                    <?php echo get_the_date('F'); ?>
                    <?php echo get_the_date('d'); ?>,
                    <?php echo get_the_date('Y'); ?>
                </span>

                <span>
                    <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 21 21" fill="none">
<path d="M10.5 11.2111C12.8195 11.2111 14.6999 9.3288 14.6999 7.00692C14.6999 4.68503 12.8195 2.80277 10.5 2.80277C8.18037 2.80277 6.29997 4.68503 6.29997 7.00692C6.29997 9.3288 8.18037 11.2111 10.5 11.2111Z" fill="black"/>
<path d="M10.5 0C4.68998 0 0 4.69463 0 10.5104C0 12.3322 0.489998 14.154 1.39999 15.7656C1.39999 15.7656 1.39999 15.8356 1.46999 15.8356C4.40998 20.8105 10.8499 22.4922 15.8199 19.5493C17.3599 18.6384 18.6199 17.3772 19.5299 15.8356L19.5999 15.7656C22.4699 10.7206 20.7899 4.34429 15.8199 1.40138C14.1399 0.490484 12.3199 0 10.5 0ZM18.8999 14.0138C18.6199 13.5934 18.2699 13.2431 17.9199 12.8927C17.0099 11.9818 15.8899 11.2111 14.6999 10.7206C12.6699 13.0329 9.16996 13.3131 6.85997 11.2811C6.64997 11.141 6.50997 10.9308 6.29997 10.7206C5.10998 11.2111 3.98998 11.9818 3.07999 12.8927C2.72999 13.2431 2.37999 13.5934 2.09999 14.0138C1.60999 12.8927 1.39999 11.7016 1.39999 10.5104C1.39999 5.46539 5.45997 1.40138 10.5 1.40138C15.5399 1.40138 19.5999 5.46539 19.5999 10.5104C19.5999 11.7016 19.3899 12.8927 18.8999 14.0138Z" fill="black"/>
</svg> <strong>By <?php echo get_the_author(); ?></strong>, SVP & Chief Hygiene Officer at Sage Dental</span>
                <span class="subtile-text">
                        <?php
                        if (get_post_status($post_id) === 'publish') {
                            $categories = get_the_category($post_id);
                            if ($categories) {
                                foreach ($categories as $index => $category) {
                                    $category_link = get_category_link($category->term_id);
                                    $category_class = strtolower(str_replace(' ', '-', $category->name));
                                    echo '<a class="category-' . esc_attr($category_class) . '" href="' . esc_url($category_link) . '" aria-label="'.esc_html($category->name).'"><span>' . esc_html($category->name) . '</span></a>';
                                    // Add separator if not last category
                                    if ($index < count($categories) - 1) {
                                        echo ' ';
                                    }
                                }
                            }
                        }
                        ?>
                    </span>
            </div>

            

            <!-- Post Content / Description -->
            <div class="col-md-12 post-content">
                <h1><?php the_title(); ?></h1>
                <?php
                $post_content = apply_filters('the_content', get_the_content());
                $post_heading_map = array(
                    'how much do dental implants cost?'                 => 'h2',
                    'financing options for dental implants'             => 'h2',
                    'in-house payment plans'                            => 'h3',
                    'healthcare financing'                              => 'h3',
                    'fsa and hsa accounts'                              => 'h3',
                    'traditional loans'                                 => 'h3',
                    'dental savings plans and dental school'            => 'h3',
                    'combining financial options'                       => 'h3',
                    'paying for dental implants with financing options' => 'h3',
                );
                $updated_content = preg_replace_callback('/<p\b[^>]*>(.*?)<\/p>/is', function ($m) use ($post_heading_map) {
                    if (preg_match('/<(?:a|img|ul|ol|table|blockquote|iframe|video|figure)\b/i', $m[1])) {
                        return $m[0];
                    }
                    $text = html_entity_decode(wp_strip_all_tags($m[1]), ENT_QUOTES, 'UTF-8');
                    $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
                    $key  = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
                    if (isset($post_heading_map[$key])) {
                        $tag = $post_heading_map[$key];
                        $cls = $tag === 'h2' ? 'sage-post-h2' : 'sage-post-h3';
                        return '<' . $tag . ' class="' . $cls . '">' . esc_html($text) . '</' . $tag . '>';
                    }
                    return $m[0];
                }, $post_content);
                echo $updated_content !== null ? $updated_content : $post_content;
                ?>
            </div>

            <div class="post-social-icon">

                <!-- Share links -->
                <div class="post-share">
                    <h2 class="share-post-heading">Share This Post On:</h2>
                    <ul>
                           <li><a href="https://www.linkedin.com/shareArticle?url=<?php the_permalink(); ?>"
                                aria-label="Share this article on LinkedIn" target="_blank"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
<path d="M24 24V15.21C24 10.89 23.07 7.59 18.03 7.59C15.6 7.59 13.98 8.91 13.32 10.17H13.26V7.98H8.49V24H13.47V16.05C13.47 13.95 13.86 11.94 16.44 11.94C18.99 11.94 19.02 14.31 19.02 16.17V23.97H24V24ZM0.39 7.98H5.37V24H0.39V7.98ZM2.88 0C1.29 0 0 1.29 0 2.88C0 4.47 1.29 5.79 2.88 5.79C4.47 5.79 5.76 4.47 5.76 2.88C5.76 1.29 4.47 0 2.88 0Z" fill="black"/>
</svg></a></li>
                        <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>"
                                aria-label="Share this article on Facebook" target="_blank"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="13" height="22" viewBox="0 0 13 22" fill="none">
<path d="M12.0272 0H8.74707C7.29715 0 5.90662 0.575977 4.88137 1.60122C3.85613 2.62647 3.28015 4.017 3.28015 5.46692V8.74707H0V13.1206H3.28015V21.8677H7.65369V13.1206H10.9338L12.0272 8.74707H7.65369V5.46692C7.65369 5.17694 7.76888 4.89883 7.97393 4.69378C8.17898 4.48873 8.45709 4.37354 8.74707 4.37354H12.0272V0Z" fill="black"/>
</svg></a></li>
                        <li><a href="https://twitter.com/intent/tweet?url=<?php the_permalink(); ?>&text=<?php the_title(); ?>"
                                aria-label="Share this article on Twitter/X" target="_blank"><svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none">
<path d="M16.2517 11.817L26.4176 0H24.0086L15.1816 10.2605L8.13148 0H0L10.6612 15.5157L0 27.9077H2.40912L11.7307 17.0722L19.1761 27.9077H27.3076L16.2511 11.817H16.2517ZM12.9521 15.6524L3.27716 1.81354H6.97743L24.0098 26.1766H20.3095L12.9521 15.653V15.6524Z" fill="black"/>
</svg></a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Similar / Latest Posts Section -->
        <div class="container"> 
        <div class="row latest-posts post-all-content">
            <div class="col-12">
                <h2 class="similar-posts-heading">Similar Posts From Sage Dental</h2>
            </div>

            <?php
            $related = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'orderby' => 'rand',
                // 'order' => 'DESC'
            ));

            if ($related->have_posts()):
                while ($related->have_posts()):
                    $related->the_post(); ?>
                   <div class="post_main">
                    <div class="cat-list-new col-md-4 cat-list">
                       <div class="inner-cat">
                        <div class="cat-image">
                            <a href="<?php the_permalink(); ?>" aria-label="<?php the_title();?>">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('large', ['class' => 'attachment-large',  'alt' => 'Sage Related Blog', 'aria-hidden'=>"true"]);
                                }
                                ?>
                                
                            </a>
                        </div>
                            <div class="post-info">
                            <ul class="post-info-inner">
                                <li>
                                    <span class="subtile-text">
                                        <?php
                                        if (get_post_status($post_id) === 'publish') {
                                            $categories = get_the_category($post_id);
                                            if ($categories) {
                                                foreach ($categories as $index => $category) {
                                                    $category_link = get_category_link($category->term_id);
                                                    $category_class = strtolower(str_replace(' ', '-', $category->name));
                                                    echo '<a class="category-' . esc_attr($category_class) . '" href="' . esc_url($category_link) . '" aria-label="'.esc_html($category->name).'"><span>' . esc_html($category->name) . '</span></a>';
                                                    // Add separator if not last category
                                                    if ($index < count($categories) - 1) {
                                                        echo ' ';
                                                    }
                                                }
                                            }
                                        }
                                        ?>
                                    </span>
                                </li>
                            </ul>
                            <span class="post-date">
                        <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="17" height="18" viewBox="0 0 17 18" fill="none">
                        <path d="M4.91667 0.75V3.95M11.5833 0.75V3.95M0.75 7.15H15.75M5.75 11.95L7.41667 13.55L10.75 10.35M2.41667 2.35H14.0833C15.0038 2.35 15.75 3.06634 15.75 3.95V15.15C15.75 16.0337 15.0038 16.75 14.0833 16.75H2.41667C1.49619 16.75 0.75 16.0337 0.75 15.15V3.95C0.75 3.06634 1.49619 2.35 2.41667 2.35Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                                            <?php echo get_the_date('M'); ?>
                                            <?php echo get_the_date('d'); ?>,
                                            <?php echo get_the_date('Y'); ?>
                                        </span>
                                                </div>
                                                <div class="cat-heading">
                                                    <h3 class="cat-title">
                                                        <a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>"><?php the_title(); ?></a>
                                                    </h3>
                                                    <p class="small-p">
                                                <?php echo wp_trim_words(get_the_content(), 37, ''); ?>
                                            </p>
                                            <a href="<?php the_permalink(); ?>" class="read-more-link" aria-label="Read Full Blog">Read Full Blog <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="21" height="15" viewBox="0 0 21 15" fill="none">
                        <path d="M20.7071 8.07112C21.0976 7.6806 21.0976 7.04743 20.7071 6.65691L14.3431 0.292947C13.9526 -0.0975773 13.3195 -0.0975774 12.9289 0.292947C12.5384 0.683471 12.5384 1.31664 12.9289 1.70716L18.5858 7.36402L12.9289 13.0209C12.5384 13.4114 12.5384 14.0446 12.9289 14.4351C13.3195 14.8256 13.9526 14.8256 14.3431 14.4351L20.7071 8.07112ZM0 7.36401L-8.74228e-08 8.36401L20 8.36402L20 7.36402L20 6.36402L8.74228e-08 6.36401L0 7.36401Z" fill="url(#paint0_linear_129_2227)"/>
                        <defs>
                        <linearGradient id="paint0_linear_129_2227" x1="-4.37114e-08" y1="7.86401" x2="20" y2="7.86402" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#086888"/>
                        <stop offset="1" stop-color="#1C689C"/>
                        </linearGradient>
                        </defs>
                        </svg>
                    </a>
                        </div>
                    </div>
                    </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            endif;
            ?>
            <div class="btn-related btn-wpper mx-auto">
                <a class="animate-btn-main" href="<?php echo site_url(); ?>/category/news/" aria-label="See All News Posts"><span class="text">See all News posts</span>
                <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
        </div>
        </div>
    </div><!-- #container -->
</div>
<?php // get_sidebar(); ?>
<?php get_footer(); ?>