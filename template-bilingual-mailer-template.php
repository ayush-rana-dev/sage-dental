<?php
/**  Template Name: Bilingual Mailer Template
**/
get_header('landing');
?>

<?php  
    $dental_insurance_section = get_field('banner_sections');
    $dental_insurance_heading = $dental_insurance_section['heading'];
    $dental_insurance_title   = $dental_insurance_section['banner_content'];
    $dental_insurance_link    = $dental_insurance_section['banner_link'];
    $call_link = $dental_insurance_section['call_link'];
    $dental_insurance_image   = $dental_insurance_section['banner_image'];
    $banner_mobile_image = $dental_insurance_section['banner_mobile_image']
?>
<section class="inner-banner-main banner-landing-sec desktop-banner" 
<?php if(!empty($dental_insurance_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($dental_insurance_image['url']); ?>');"
<?php } ?>>
    <div class="container_main">
        <div class="wrapper">
                    <?php if (!empty($dental_insurance_heading)) : ?>
                        <h1 tabindex="0"><?php echo $dental_insurance_heading; ?></h1>
                    <?php endif; ?>

                    <?php if (!empty($dental_insurance_title)) : ?>
                        <div class="wrap-star-start">
                        <p class="small-p" tabindex="0"><?php echo $dental_insurance_title; ?></p><span>*</span>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($dental_insurance_link['url']) && !empty($dental_insurance_link['title'])) : ?>
                        <div class="btn-wpper">
                            <a class="animate-btn-main left" href="<?php echo $dental_insurance_link['url']; ?>" aria-label="<?php echo $dental_insurance_link['title']; ?>">
                                <span class="text"><?php echo $dental_insurance_link['title']; ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                               <?php if (!empty($call_link['url']) && !empty($call_link['title'])) : ?>
                            <a class="link-call" href="<?php echo $call_link['url']; ?>" aria-label="<?php echo $dental_insurance_link['title']; ?>">
                                <?php
            $button_text = $call_link['title'];

            echo preg_replace(
                '/(\(\d{3}\)\s*\d{3}-\d{4})/',
                '<span class="text">$1</span>',
                $button_text
            );
            ?>
                            </a>
                    <?php endif; ?>
                        </div>
                        
                    <?php endif; ?>
                 

                </div>
            </div>
</section>


<section class="inner-banner-main banner-landing-sec mobile-banner" 
<?php if(!empty($banner_mobile_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_mobile_image['url']); ?>');"
<?php } ?>>

    <div class="container_main">
        <div class="wrapper">

        <?php if (!empty($dental_insurance_heading)) : ?>
                        <h1 tabindex="0"><?php echo $dental_insurance_heading; ?></h1>
                    <?php endif; ?>

                    <?php if (!empty($dental_insurance_title)) : ?>
                        <p class="small-p" tabindex="0"><?php echo $dental_insurance_title; ?><span>*</span></p>
                    <?php endif; ?>

                    <?php if (!empty($dental_insurance_link['url']) && !empty($dental_insurance_link['title'])) : ?>
                        <div class="btn-wpper">
                            <a class="animate-btn-main left" href="<?php echo $dental_insurance_link['url']; ?>" aria-label="<?php echo $dental_insurance_link['title']; ?>">
                                <span class="text"><?php echo $dental_insurance_link['title']; ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                     <?php if (!empty($call_link['url']) && !empty($call_link['title'])) : ?>
                            <a class="link-call" href="<?php echo $call_link['url']; ?>" aria-label="<?php echo $dental_insurance_link['title']; ?>">
                                <span class="text"><?php echo $call_link['title']; ?></span>
                            </a>
                    <?php endif; ?>
                </div>
            </div>
</section>

<?php 
$free_section = get_field('free_section');
$free_heading = $free_section['free_heading'];
$free_content = $free_section['free_content'];
$free_off = $free_section['free_off'];
$percentage = $free_section['percentage'];
$off_text = $free_section['off_text'];
$desktop_free_description = $free_section['desktop_free_description'];
$mobile_free_description = $free_section['mobile_free_description'];
$star_text = $free_section['star_text'];
?>
<section class="offer-banner">
      <div class="container container_main">
    <div class="offer-inner">

        <!-- FREE -->
        <div class="offer-free">
            <?php echo $free_heading; ?>
        </div>

        <!-- First Offer -->
        <div class="offer-details">
            <p>
               <?php echo $free_content; ?> <span class="star-only-here"><?php echo $star_text; ?></span>
            </p>
        </div>

        <!-- Plus -->
        <div class="offer-plus">
            +
        </div>

        <!-- 25% OFF -->
        <div class="offer-discount">
            <span class="discount-number"><?php echo $free_off; ?></span>
            <div class="discount-percent">
                 <?php if (!empty($percentage)): ?>
                <span><?php echo $percentage; ?></span>
                <?php endif; ?>
                 <?php if (!empty($off_text)): ?>
                <strong><?php echo $off_text; ?></strong>
                <?php endif; ?>
                 <?php if (!empty($star_text)): ?>
                <strong class="last-font"><?php echo $star_text; ?></strong>
                <?php endif; ?>
            </div>
        </div>

        <!-- Second Offer -->
        <div class="offer-extra desktop-text">
               <?php echo $desktop_free_description; ?>
        </div>
        <div class="offer-extra mobile-text">
               <?php echo $mobile_free_description; ?>
        </div>
    </div>
    </div>
</section>


<?php
$banner_below_section= get_field('banner_below_section');
$imagebelow = $banner_below_section['image'];
$headingbelow = $banner_below_section['heading'];
$descriptionbelow = $banner_below_section['description'];
$book_now_link = $banner_below_section['book_now_link'];

?>
<?php if ( !empty($imagebelow) || !empty($headingbelow) || !empty($descriptionbelow) ) : ?>
    <section class="sage-cta-section-main services-pages-new landing-page-ikage-text-sec">
        <div class="container_main">
            <div class="inner_main">
                <div class="left">
                 

                                        <div class="img_sec">
                        <?php if (!empty($imagebelow['url'])) : ?>
                        <div class="cta-img img_one">
                            <img src="<?php echo esc_url($imagebelow['url']); ?>" class="img-fluid" alt="<?php echo $headingbelow; ?>" aria-hidden="true">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="right">
   <div class="cta-content">
                        <?php if (!empty($headingbelow)): ?>
                        <h2 class="h2"><?php echo $headingbelow; ?></h2>
                        <?php endif; ?>
                         <?php if (!empty($descriptionbelow)): ?>
                        <p class="small-p"><?php echo $descriptionbelow; ?></p>
                        <?php endif; ?>
     <?php if (!empty($book_now_link['url']) && !empty($book_now_link['title'])) : ?>
                        <div class="btn-wpper">
                            <a class="animate-btn-main left" href="<?php echo $book_now_link['url']; ?>" aria-label="<?php echo $book_now_link['title']; ?>">
                                <span class="text"><?php echo $book_now_link['title']; ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
        </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="few_dental sage-insurenace landing-page-insurance-sec">
    <?php 
    $insurance_providers_group = get_field('insurance_section_settings');
    $insurance_providers_heading = $insurance_providers_group['heading'];
    $content = $insurance_providers_group['content'];
    $button_label = $insurance_providers_group['button_label'];
    $button_link = $insurance_providers_group['button_link'];
    $insurance_image = $insurance_providers_group['insurance_image'];
    ?>
  <div class="container container_main">
    <div class="wrapper">
      <div class="left">
          <?php if (!empty($insurance_providers_heading)): ?>
        <h2 class="h2" tabindex="0"><?php echo $insurance_providers_heading; ?></h2>
        <?php endif; ?>
        <?php if (!empty($content)): ?>
        <?php echo $content;?>
        <?php endif; ?>
        <div class="btn-wpper">
                       
          <a class="animate-btn-main" href="<?php echo $button_link; ?>" aria-label="<?php echo $button_label; ?>">
            <span class="text" tabindex="0"><?php echo $button_label; ?></span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="23"
              height="15"
              viewBox="0 0 23 15"
              fill="none" aria-hidden="true">
              <path
                d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                fill="white"></path>
            </svg>
          </a>
        
        </div>
      </div>
      <div class="right">
         <?php if (!empty($insurance_image['url'])): ?>
        <div class="insurance_box">
            <img src="<?php echo $insurance_image['url']; ?>" alt="insuravce-image">
        </div>       
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<!-- few dental sec end -->




    <!-- logo slider start -->
<section class="slider_sec slide_insurance landing-page-logo-sli-sec">
  <div class="logo-slider">
       <?php 
      $our_dental_insurance_group = get_field('our_dental_insurance_group');
      $our_dental_insurance_images = $our_dental_insurance_group['our_dental_insurance_images'];
      ?>
      <?php 
         if ($our_dental_insurance_group && !empty($our_dental_insurance_group['our_dental_insurance_images'])):
           $count = 1;
    foreach ($our_dental_insurance_group['our_dental_insurance_images'] as $our_dental_insurance_more):
        $our_dental_insurance_image = $our_dental_insurance_more['our_dental_insurance_image'] ?? '';

         if (!empty($our_dental_insurance_image['url'])) :
        ?>
        
    <?php
    $alt = !empty($our_dental_insurance_image['alt'])
        ? $our_dental_insurance_image['alt']
        : 'Insurance Logo';
    ?>
        
    <div class="slide" disabled>
      <div class="img">
        <img
          src="<?php echo $our_dental_insurance_image['url']; ?>"  aria-hidden="false"
          alt="<?php echo $alt; ?>" />
      </div>
    </div>
    <?php
     $count++; // ✅ increment counter
        endif;
    endforeach;
    endif;
    ?>
  </div>
</section>
<!-- logo slider end -->



    <?php
$frequently_asked_questions_section = get_field('frequently_asked_questions_section');
$faq_heading = $frequently_asked_questions_section['faq_heading'];
$faq_questions_and_answer = $frequently_asked_questions_section['faq_questions_and_answer'];
?>
<section class="about-faq-section landing-page-insurance-faq-sec">
  <div class="container_main">
    <?php if (!empty($faq_heading)): ?>
      <h2 class="h2"><?php echo esc_html($faq_heading); ?></h2>
    <?php endif; ?>

    <?php if (!empty($faq_questions_and_answer)): ?>
      <div class="accordion about-accordian" id="faqAccordion">
        <?php
        $faq_index = 1; // To generate unique IDs
        foreach ($faq_questions_and_answer as $faq_item):
          $faq_question = $faq_item['faq_question'];
          $faq_answer = $faq_item['faq_answer'];
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" aria-label="accordion button"
                data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq_index; ?>" aria-expanded="false">
                <?php echo esc_html($faq_question); ?>
              </button>
            </h2>
            <div id="faq<?php echo $faq_index; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                <?php echo wp_kses_post($faq_answer); ?>
              </div>
            </div>
          </div>
          <?php $faq_index++; endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php 
$first_step_section = get_field('first_step_section');
$first_step_image = $first_step_section['first_step_image'];
$first_step_title = $first_step_section['first_step_title'];
$first_step_content = $first_step_section['first_step_content'];
$first_step_link = $first_step_section['first_step_link'];
$first_step_call_link = $first_step_section['first_step_call_link'];
?>
<section class="sage-cta-section-main globe-section-footer-comman landing-last-sec-only">
    <div class="container_main" bis_skin_checked="1">
      <div class="inner_main" bis_skin_checked="1">

        <!-- LEFT -->
        <div class="left" bis_skin_checked="1">
          <div class="img_sec" bis_skin_checked="1">
                        <?php if (!empty($first_step_image['url'])): ?>
              <div class="cta-img img_one">
                <img src="<?php echo $first_step_image['url']; ?>"
                  alt="<?php echo esc_attr($first_step_image['alt'] ?? 'Appointment Left Image'); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
            
                      </div>
        </div>

        <!-- RIGHT -->
        <div class="right" bis_skin_checked="1">
          <div class="cta-content" bis_skin_checked="1">

                          <h2 class="h2"><?php echo $first_step_title; ?></h2>
            
                          <p class="small-p"><?php echo $first_step_content; ?></p>
            
            <div class="cta-buttons with_icons" bis_skin_checked="1">
                              <div class="btn-wpper" bis_skin_checked="1">
                  <a href="<?php echo $first_step_link['url']; ?>" class="animate-btn-main first" aria-label="Call us at (855) 592-3127">

                                      <span class="text"><?php echo $first_step_link['title']; ?></span>
                  </a>
                </div>

                                                                          <div class="btn-wpper" bis_skin_checked="1">
                  <a href="<?php echo $first_step_call_link['url']; ?>" class="last-call-here" aria-label="BOOK AN APPOINTMENT TODAY">
                    <?php
            $button_text = $first_step_call_link['title'];

            echo preg_replace(
                '/(\(\d{3}\)\s*\d{3}-\d{4})/',
                '<span class="text">$1</span>',
                $button_text
            );
            ?>
                  </a>
                </div>
                            </div>


          </div>
        </div>

      </div>
    </div>
  </section>


<?php get_footer(); ?>
