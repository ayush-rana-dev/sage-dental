<?php get_header(); ?>

<div class="main-wrapper">
<section class="home_banner">
  <div class="container">
    <div class="row gy-lg-0 gy-5">
        <?php 
            $banner_section = get_field('banner_section');
            $banner_title = $banner_section['banner_title'];
            $banner_content = $banner_section['banner_content'];
            $banner_cta_text = $banner_section['banner_cta_text'];
            $banner_cta_link = $banner_section['banner_cta_link'];
            $banner_image = $banner_section['banner_image'];
            $image_side_logo = $banner_section['image_side_logo'];
            
            
            ?>
      <div class="col-lg-6 left">
           <?php if (!empty($banner_title)): ?>
        <h1><?php echo $banner_title; ?></h1>
        <?php endif; ?>
         <?php if (!empty($banner_content)): ?>
        <p><?php echo $banner_content; ?></p>
        <?php endif; ?>
        <?php if (!empty($banner_cta_text) && !empty($banner_cta_link)): ?>
        <a href="<?php echo $banner_cta_link; ?>" class="site-btn fill-btn"><?php echo $banner_cta_text; ?></a>
        <?php endif; ?>
      </div>
      <div class="col-lg-6 right">
        <div>
            <?php if (!empty($banner_image['url']) && !empty($image_side_logo['url'])): ?>
          <img
            class="main"
            src="<?php echo $banner_image['url']; ?>"
            alt="" />
          <img
            class="bootm"
            src="<?php echo $image_side_logo['url']; ?>"
            alt="" />
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="foru-child-sec text-center">
  <div class="container">
    <div class="foru-child-sec-row">
     <?php 
$offer_box_group = get_field('offer_box_group');
if ($offer_box_group && !empty($offer_box_group['offer_box_repeater'])):
    foreach ($offer_box_group['offer_box_repeater'] as $offer_item):
        $offer_box_image = $offer_item['offer_box_image'] ?? '';
        $offer_box_link = $offer_item['offer_box_link'] ?? '';
?>
        <?php if (!empty($offer_box_link) && !empty($offer_box_image['url'])): ?>
      <div class="foru-child-sec-col">
        <a href="<?php echo $offer_box_link; ?>">
          <img
            src="<?php echo $offer_box_image['url']; ?>"
            alt="offer-box"
            class="img-fluid" />
        </a>
      </div>
   <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
    </div>
  </div>
</section>

<section class="specialize-sec">
  <div class="container">
      <?php
      $we_specialize_group = get_field('we_specialize_group');
      $we_specialize_heading = $we_specialize_group['we_specialize_heading'];
       $we_specialize_cta_button = $we_specialize_group['we_specialize_cta_button'];
      
      ?>
       <?php if (!empty($we_specialize_heading)): ?>
    <h2 class="h2"><?php echo $we_specialize_heading; ?></h2>
    <?php endif; ?>
    <div class="inner-wraper">
        <?php 
         if ($we_specialize_group && !empty($we_specialize_group['we_specialize_here'])):
    foreach ($we_specialize_group['we_specialize_here'] as $we_specialize_here_item):
        $we_specialize_icon = $we_specialize_here_item['we_specialize_icon'] ?? '';
        $we_specialize_type = $we_specialize_here_item['we_specialize_type'] ?? '';
         $we_specialize_image = $we_specialize_here_item['we_specialize_image'] ?? '';
         $we_specialize_title = $we_specialize_here_item['we_specialize_title'] ?? '';
         $we_specialize_link = $we_specialize_here_item['we_specialize_link'] ?? '';
        ?>
        
        
 <a class="box" href="<?php echo !empty($we_specialize_link) ? esc_url($we_specialize_link) : '#'; ?>">
    <div class="top">
        <?php if (!empty($we_specialize_icon['url'])): ?>
            <img src="<?php echo $we_specialize_icon['url']; ?>" alt="" />
        <?php endif; ?>
        <?php if (!empty($we_specialize_type)): ?>
            <h5><?php echo $we_specialize_type; ?></h5>
        <?php endif; ?>
    </div>
    <div class="img">
        <?php if (!empty($we_specialize_image['url'])): ?>
            <img src="<?php echo $we_specialize_image['url']; ?>" alt="" />
        <?php endif; ?>
    </div>

    <div class="disc">
        <?php if (!empty($we_specialize_title)): ?>
            <h4><?php echo $we_specialize_title; ?></h4>
        <?php endif; ?>
    </div>
</a>
      
      <?php 
      endforeach;
      endif;
      ?>
      
    </div>
<?php if (!empty($we_specialize_cta_button['url']) && !empty($we_specialize_cta_button['title'])): ?>
    <div class="d-flex diff-sec">
          <a class="site-btn outline-btn" href="<?php echo esc_url($we_specialize_cta_button['url']); ?>">
        <?php echo esc_html($we_specialize_cta_button['title']); ?>
    </a>
    </div>
    <?php endif; ?>
  </div>
</section>

<section class="tech-sec">
  <div class="container">
    <div class="main">
        <?php
        $technology_group = get_field('technology_group');
        $technology_heading = $technology_group['technology_heading'];
        $technology_descripition = $technology_group['technology_descripition'];
        $technology_cta_text = $technology_group['technology_cta_text'];
        $technology_cta_link = $technology_group['technology_cta_link'];
        ?>
        <?php if (!empty($technology_heading)): ?>
      <h2 class="h2"><?php echo $technology_heading; ?></h2>
       <?php endif; ?>
       <?php if (!empty($technology_descripition)): ?>
      <p><?php echo $technology_descripition; ?>
      </p>
       <?php endif; ?>
       <?php if (!empty($technology_cta_link) && !empty($technology_cta_text)): ?>
      <a class="site-btn fill-btn" href="<?php echo $technology_cta_link; ?>"><?php echo $technology_cta_text; ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>


<section id="testimonials" aria-label="Customer testimonials">
<div class="container">
    <h2 class="h2">So why do people love Sage?</h2>
    <div class="row review-slider">
        <?php
        $reviews = new WP_Query(array(
            'post_type' => 'review-widget',
            'posts_per_page' => -1,
            'orderby' => 'date',
            'order' => 'DESC'
        ));

        if ($reviews->have_posts()) :
            while ($reviews->have_posts()) : $reviews->the_post();

                $reviewer_name = get_the_title();
                $review_content = get_the_content();
                $review_date = get_the_date('F j, Y');

                $profile_image = get_field('profile_image'); 
                $google_logo = get_field('google_logo');     
                $rating = get_field('rating');              
        ?>
            <div class="col-md-4">
                <div class="all-data-widget-review">
                    <div class="avtar-content">
                        <div class ="image-profile">
                        <img class="avatar" src="<?php echo $profile_image['url']; ?>" alt="<?php echo esc_attr($reviewer_name); ?>">
                        </div>
                        <div class="wrap reviews-wrapper">
                            <div class="review-meta">
                                <h3 class="reviewer-name"><?php echo esc_html($reviewer_name); ?></h3>
                                <time class="review-date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo esc_html($review_date); ?></time>
                            </div>
                            <?php if ($google_logo): ?>
                            <div class="site-badge" aria-hidden="true">
                                <img class="avatar" src="<?php echo $google_logo['url']; ?>" alt="<?php echo esc_attr($reviewer_name); ?>">
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="review-rating" aria-hidden="true">
                        <?php
                        $rating = intval($rating);
                        for ($i = 1; $i <= 5; $i++) {
                            echo '<span class="star">' . ($i <= $rating ? '★' : '☆') . '</span>';
                        }
                        ?>
                    </div>

                    <div class="review-content-goole">
                        <p><?php echo esc_html($review_content); ?></p>
                    </div>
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




<section class="globle-sec smiles-sec">
  <div class="container">
    <div class="wrapper">
         <?php
      $love_sage_group = get_field('love_sage_group');
      $love_sage_image = $love_sage_group['love_sage_image'];
      $love_sage_title = $love_sage_group['love_sage_title'];
      $love_sage_content = $love_sage_group['love_sage_content'];
      $love_sage_cta_text = $love_sage_group['love_sage_cta_text'];
      $love_sage_cta_link = $love_sage_group['love_sage_cta_link'];
      ?>
      <div class="left">
           <?php if (!empty($love_sage_image['url'])): ?>
        <img
          src="<?php echo $love_sage_image['url']; ?>"
          alt="persion-image" />
            <?php endif; ?>
      </div>
      <div class="right">
          <?php if (!empty($love_sage_title)): ?>
        <h2
          ><?php echo $love_sage_title; ?></h2
        >
        <?php endif; ?>
        <?php if (!empty($love_sage_content)): ?>
        <p
          ><?php echo $love_sage_content; ?></p
        >
        <?php endif; ?>
        <?php if (!empty($love_sage_cta_link) && !empty($love_sage_cta_text)): ?>
        <a class="site-btn fill-btn" href="<?php echo $love_sage_cta_link; ?>"><?php echo $love_sage_cta_text; ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="just_few">
  <div class="container">
      <?php 
      $our_dental_insurance_group = get_field('our_dental_insurance_group');
      $our_dental_insurance_heading = $our_dental_insurance_group['our_dental_insurance_heading'];
      $our_dental_insurance_content = $our_dental_insurance_group['our_dental_insurance_content'];
      $our_dental_insurance_cta_text = $our_dental_insurance_group['our_dental_insurance_cta_text'];
      $our_dental_insurance_cta_link = $our_dental_insurance_group['our_dental_insurance_cta_link'];
      ?>
    <div class="wraper">
        <?php if (!empty($our_dental_insurance_heading)): ?>
      <h2 class="h2"><?php echo $our_dental_insurance_heading; ?></h2>
      <?php endif; ?>
      <div class="logos">
          <?php 
          if ($our_dental_insurance_group && !empty($our_dental_insurance_group['our_dental_insurance_images'])):
    foreach ($our_dental_insurance_group['our_dental_insurance_images'] as $dental_insurance_item):
        $our_dental_insurance_image = $dental_insurance_item['our_dental_insurance_image'] ?? '';
          ?>
           <?php if (!empty($our_dental_insurance_image['url'])): ?>
        <div class="box">
          <img
            src="<?php echo $our_dental_insurance_image['url']; ?>"
            alt="" />
        </div>
        <?php
        endif;
        endforeach;
        endif;
        ?>
      </div>
      <div class="bottom d-flex">
          <?php if (!empty($our_dental_insurance_content)): ?>
        <p
          ><?php echo $our_dental_insurance_content; ?></p
        >
        <?php endif; ?>
         <?php if (!empty($our_dental_insurance_cta_link) && !empty($our_dental_insurance_cta_text)): ?>
        <a class="site-btn fill-btn" href="<?php echo $our_dental_insurance_cta_link; ?>"><?php echo $our_dental_insurance_cta_text; ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="globle-sec brighter-smile">
  <div class="container">
      <?php
      $pro_teeth_group = get_field('pro_teeth_group');
      $pro_teeth_sub_text = $pro_teeth_group['pro_teeth_sub_text'];
      $pro_teeth_image = $pro_teeth_group['pro_teeth_image'];
      $love_sage_title = $pro_teeth_group['love_sage_title'];
      $pro_teeth_content = $pro_teeth_group['pro_teeth_content'];
      $pro_teeth_cta_text = $pro_teeth_group['pro_teeth_cta_text'];
      $pro_teeth_cta_link = $pro_teeth_group['pro_teeth_cta_link'];
      ?>
      <?php if (!empty($pro_teeth_sub_text)): ?>
    <h2><?php echo $pro_teeth_sub_text; ?></h2>
    <?php endif; ?>
    <div class="wrapper">
      <div class="left">
          <?php if (!empty($pro_teeth_image['url'])): ?>
        <img
          src="<?php echo $pro_teeth_image['url']; ?>"
          alt="" />
          <?php endif; ?>
      </div>
      <div class="right">
          <?php if (!empty($love_sage_title)): ?>
        <h2><?php echo $love_sage_title; ?></h2>
        <?php endif; ?>
        <?php if (!empty($pro_teeth_content)): ?>
        <p
          ><?php echo $pro_teeth_content; ?></p
        >
        <?php endif; ?>
        <?php if (!empty($pro_teeth_cta_text) && !empty($pro_teeth_cta_link)): ?>
        <a class="site-btn fill-btn" href="<?php echo $pro_teeth_cta_link; ?>"><?php echo $pro_teeth_cta_text; ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="globle-sec affordable_sec">
  <div class="container">
        <?php
      $affordable_dental_group = get_field('affordable_dental_group');
      $right_logo = $affordable_dental_group['right_logo'];
      $affordable_dental_image = $affordable_dental_group['affordable_dental_image'];
      $affordable_dental_title = $affordable_dental_group['affordable_dental_title'];
      $affordable_dental_content = $affordable_dental_group['affordable_dental_content'];
      $affordable_dental_cta_text = $affordable_dental_group['affordable_dental_cta_text'];
      $affordable_dental_cta_link = $affordable_dental_group['affordable_dental_cta_link'];
      ?>
    <div class="wrapper">
      <div class="right">
          <?php if (!empty($right_logo['url'])): ?>
        <img
          src="<?php echo $right_logo['url']; ?>"
          alt="" />
          <?php endif; ?>
          <?php if (!empty($affordable_dental_title)): ?>
        <h2
          ><?php echo $affordable_dental_title; ?></h2
        >
        <?php endif; ?>
        <?php if (!empty($affordable_dental_content)): ?>
        <p>
          <?php echo $affordable_dental_content; ?></p
        >
        <?php endif; ?>
        <?php if (!empty($affordable_dental_cta_text) && !empty($affordable_dental_cta_link)): ?>
        <a class="site-btn fill-btn" href="<?php echo $affordable_dental_cta_link; ?>"><?php echo $affordable_dental_cta_text; ?></a>
        <?php endif; ?>
      </div>

      <div class="left">
          <?php if (!empty($affordable_dental_image['url'])): ?>
        <img
          src="<?php echo $affordable_dental_image['url']; ?>"
          alt
           <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="specialize-sec latest-stage-sec">
  <div class="container">
    <h2 class="h2">The latest at Sage</h2>
    <div class="inner-wraper">
        <?php 
// Query for latest 4 posts
$args = array(
    'post_type'      => 'post',
    'post__in'       => array(36854, 34039, 33770, 34095), // Specific post IDs
    'orderby'        => 'post__in', // Keeps the same order as in the array
    'posts_per_page' => -1, // or 4 if you want only 4
    'post_status'    => 'publish'
);

$latest_posts = new WP_Query($args);

if ($latest_posts->have_posts()) : 
    while ($latest_posts->have_posts()) : $latest_posts->the_post(); 
?>
    <div class="box">
        <div class="top">
            <ul>
                <li>
                    <span>
                        <svg aria-hidden="true" class="e-font-icon-svg e-fas-tags" viewBox="0 0 640 512" xmlns="http://www.w3.org/2000/svg">
                            <path d="M497.941 225.941L286.059 14.059A48 48 0 0 0 252.118 0H48C21.49 0 0 21.49 0 48v204.118a48 48 0 0 0 14.059 33.941l211.882 211.882c18.744 18.745 49.136 18.746 67.882 0l204.118-204.118c18.745-18.745 18.745-49.137 0-67.882zM112 160c-26.51 0-48-21.49-48-48s21.49-48 48-48 48 21.49 48 48-21.49 48-48 48zm513.941 133.823L421.823 497.941c-18.745 18.745-49.137 18.745-67.882 0l-.36-.36L527.64 323.522c16.999-16.999 26.36-39.6 26.36-63.64s-9.362-46.641-26.36-63.64L331.397 0h48.721a48 48 0 0 1 33.941 14.059l211.882 211.882c18.745 18.745 18.745 49.137 0 67.882z"></path>
                        </svg>
                    </span>
                    <span>
                        <span>
    <?php 
    $categories = get_the_category();
    if (!empty($categories)) {
        $category_list = '';

        foreach ($categories as $index => $category) {
            if ($index > 0) {
                $category_list .= ', ';
            }
            $category_list .= '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
        }

        echo $category_list;
    }
    ?>
</span>

                    </span>
                </li>
            </ul>
        </div>

        <div class="img">
            <?php 
            // Display featured image
            if (has_post_thumbnail()) {
                the_post_thumbnail('large', ['class' => 'img-fluid']);
            }
            ?>
        </div>

        <div class="disc">
            <h4>
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h4>
        </div>
    </div>

<?php 
    endwhile;
    wp_reset_postdata(); // Reset after the custom query
endif; 
?>



    </div>

    <div class="d-flex diff-sec">
      <a class="site-btn outline-btn" href="<?php echo site_url(); ?>/category/news/">See all news</a>
    </div>
  </div>
</section>
</div>

<?php get_footer();?>
