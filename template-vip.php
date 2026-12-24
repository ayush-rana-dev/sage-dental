<?php 
/*
* Template Name: VIP
*/

get_header(); ?>

<?php
$our_plan_section = get_field('our_plan_section');
$sagecare__top_heading = $our_plan_section['sagecare__top_heading'];
$our_popular_heading = $our_plan_section['our_popular_heading'];
$our_popular_content = $our_plan_section['our_popular_content'];
$check_out_link = $our_plan_section['check_out_link'];
$image = $our_plan_section['image'];
$enrollment_content = $our_plan_section['enrollment_content'];
$question_link = $our_plan_section['question_link'];
$sage_dental_content = $our_plan_section['sage_dental_content'];
?>

  <section class="inner-banner-main desktop-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
    <div class="container_main">
      <div class="wrapper">
            <?php if (!empty($sagecare__top_heading)) : ?>
              <h5><?php echo esc_html($sagecare__top_heading); ?></h5>
            <?php endif; ?>

            <?php if (!empty($our_popular_heading)) : ?>
              <h1><?php echo esc_html($our_popular_heading); ?></h1>
            <?php endif; ?>

            <?php if (!empty($our_popular_content)) : ?>
              <p class="small-p"><?php echo wp_kses_post($our_popular_content); ?></p>
            <?php endif; ?>

            <?php if (!empty($check_out_link)) : ?>
            <div class="btn-wpper">
              <a class="animate-btn-main" href="<?php echo esc_url($check_out_link['url']); ?>" aria-label="<?php echo esc_html($check_out_link['title']); ?>">
                <span class="text"><?php echo esc_html($check_out_link['title']); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
              </a>
              </div>
            <?php endif; ?>
             <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
      </div>
    </div>
  </section>
  
  <section class="inner-banner-main mobile-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
    <div class="container_main">
      <div class="wrapper">
            <?php if (!empty($sagecare__top_heading)) : ?>
              <h5><?php echo esc_html($sagecare__top_heading); ?></h5>
            <?php endif; ?>

            <?php if (!empty($our_popular_content)) : ?>
              <p class="small-p"><?php echo wp_kses_post($our_popular_content); ?></p>
            <?php endif; ?>

            <?php if (!empty($check_out_link)) : ?>
            <div class="btn-wpper">
              <a class="animate-btn-main" href="<?php echo esc_url($check_out_link['url']); ?>" aria-label="<?php echo esc_html($check_out_link['title']); ?>">
                <span class="text"><?php echo esc_html($check_out_link['title']); ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
              </a>
              </div>
            <?php endif; ?>
             <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
      </div>
    </div>
  </section>
  
  <?php
$save_up_section = get_field('save_up_section');
$sage_care_logo = $save_up_section['sage_care_logo'];
$save_up_heading = $save_up_section['save_up_heading'];
$save_up_content = $save_up_section['save_up_content'];
$learn_more_link = $save_up_section['learn_more_link'];
$side_image = $save_up_section['side_image'];
?>

  <section class="sage-cta-section-main services-pages-new">
    <div class="container_main">
      <div class="inner_main">
        <div class="left">
          <div class="cta-content">
            <?php if (!empty($sage_care_logo)) : ?>
              <img src="<?php echo esc_url($sage_care_logo['url']); ?>" alt="<?php echo esc_html($save_up_heading); ?>" style="filter: drop-shadow(2px 4px 6px black);" aria-hidden="true">
            <?php endif; ?>

            <?php if (!empty($save_up_heading)) : ?>
              <h2 class="h2"><?php echo esc_html($save_up_heading); ?></h2>
            <?php endif; ?>

            <?php if (!empty($save_up_content)) : ?>
              <?php echo wp_kses_post($save_up_content); ?>
            <?php endif; ?>

            <?php if (!empty($learn_more_link)) : ?>
            <div class="btn-wpper">
              <a class="animate-btn-main" href="<?php echo esc_url($learn_more_link['url']); ?>" aria-label="<?php echo esc_html($learn_more_link['title']); ?>">
                <span><?php echo esc_html($learn_more_link['title']); ?></span><svg
            xmlns="http://www.w3.org/2000/svg"
            width="23"
            height="15"
            viewBox="0 0 23 15"
            fill="none" aria-hidden="true">
            <path
              d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
              fill="white" />
          </svg>
              </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <div class="right">
          <div class="img_sec">
              <div class="cta-img img_one">
            <?php if (!empty($side_image)) : ?>
              <img class="w-100" src="<?php echo esc_url($side_image['url']); ?>" alt="<?php echo esc_html($save_up_heading); ?>" aria-hidden="true">
            <?php endif; ?>
          </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="vip-second-section">
    <div class="container_main">
      <div class="row align-items-center">
        <div class="vip-content">
          <?php if (!empty($enrollment_content)) : ?>
            <p><?php echo wp_kses_post($enrollment_content); ?></p>
          <?php endif; ?>

          <?php if (!empty($question_link)) : ?>
        
            <a class="main-btn left" href="<?php echo esc_url($question_link['url']); ?>" aria-label="<?php echo esc_html($question_link['title']); ?>">
              <?php echo esc_html($question_link['title']); ?>
            </a>
          <?php endif; ?>

          <?php if (!empty($sage_dental_content)) : ?>
            <p class="last-pp"><?php echo wp_kses_post($sage_dental_content); ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
   
  </section>



<?php get_footer(); ?>
