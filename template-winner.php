<?php
/**
 Template Name: Winner
 **/
get_header();
?>


<?php 
  $winner_banner_section = get_field('winner_banner_section');
  $banner_background_image = $winner_banner_section['banner_background_image'];
  $banner_brush_image = $winner_banner_section['banner_brush_image'];
  $banner_heading = $winner_banner_section['banner_heading'];
  $banner_sub_heading = $winner_banner_section['banner_sub_heading'];
  $banner_description = $winner_banner_section['banner_description'];
  $banner_cta_button = $winner_banner_section['banner_cta_button'];
  ?>

    <section class="inner-banner-main desktop-banner" <?php if(!empty($banner_background_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_background_image['url']); ?>');"
<?php } ?>>
        <div class="container">
            <div class="wrapper">
                            <?php if(!empty($banner_heading)): ?>
                            <h5><?php echo $banner_heading; ?></h5>
                            <?php endif; ?>
                            <?php if(!empty($banner_sub_heading)): ?>
                            <h1><?php echo $banner_sub_heading; ?></h1>
                            <?php endif; ?>
                            <?php if(!empty($banner_description)): ?>
                            <p class="small-p"><?php echo $banner_description; ?></p>
                            <?php endif; ?>
                            <?php if ($banner_cta_button): ?>
                        <div class="btn-wpper">
                            <a class="animate-btn-main" href="<?php echo esc_url($banner_cta_button['url']); ?>" class="site-btn fill-btn left" aria-label="<?php echo $banner_cta_button['title']; ?>">
                                 <span class="text"><?php echo $banner_cta_button['title']; ?></span>
                                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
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
    
    <section class="inner-banner-main mobile-banner" <?php if(!empty($banner_background_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_background_image['url']); ?>');"
<?php } ?>>
        <div class="container">
            <div class="wrapper">
                            <?php if(!empty($banner_heading)): ?>
                            <h5><?php echo $banner_heading; ?></h5>
                            <?php endif; ?>
                 
                            <?php if(!empty($banner_description)): ?>
                            <p class="small-p"><?php echo $banner_description; ?></p>
                            <?php endif; ?>
                            <?php if ($banner_cta_button): ?>
                        <div class="btn-wpper">
                            <a class="animate-btn-main" href="<?php echo esc_url($banner_cta_button['url']); ?>" class="site-btn fill-btn left" aria-label="<?php echo $banner_cta_button['title']; ?>">
                                 <span class="text"><?php echo $banner_cta_button['title']; ?></span>
                                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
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
  $pick_a_location_section = get_field('pick_a_location_section');
  $heading = $pick_a_location_section['heading'];
  $locations_main = $pick_a_location_section['locations_main'];


  ?>

    <section class="picka-location-sec" id="sche">
        <div class="container">

            <?php if(!empty($heading)): ?>
            <h2 class="font-45"> <?php echo $heading; ?></h2>
            <?php endif; ?>
            <div class="row picka-location-sec-row ">

                <?php if($locations_main){ 
  foreach($locations_main as $value){ ?>
                <div class="col-md-4">
                    <div class="btn-wpper">
                    <a href="<?php echo $value['location_url']['url']; ?>" class="animate-btn-main" aria-label="pick a location to schedule your appointment.">
                        <span class="text"><?php echo $value['location']; ?></span>
                         <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
                    </a>
                    </div>
                </div>

                <?php } 
    } ?>

            </div>
        </div>
    </section>


    <?php 
  $keep_healthy_section = get_field('keep_healthy_section');
  $section_headingcontent_part = $keep_healthy_section['section_heading'];
  $content_part = $keep_healthy_section['content_part'];
  $bottom_heading = $keep_healthy_section['bottom_heading'];
 

  ?>


    <section class="counter_sec yoursmile_counter_sec">
        <div class="container container_main">
            <?php if(!empty($section_headingcontent_part)): ?>
            <h2 class="h2">
                <?php echo $section_headingcontent_part; ?>
            </h2>
            <?php endif; ?>
            <div class="counter_main">
                <div class="row">
                <?php if($content_part){ 
         foreach($content_part as $value){ ?>
                <div class="four col-md-3">
                    <div class="counter-box colored show">
                            <img src="<?php echo $value['image']['url']; ?>" alt="<?php echo $value['title']; ?>" class="img-fluid " aria-hidden="true"/>
                            <span class="counter letter-word"><?php echo $value['title']; ?></span>
                            <p class="small-p"><?php echo $value['description']; ?></p>
                    </div>
                </div>
                <?php } 
    } ?>
    </div>
    </div>
                <?php if(!empty($bottom_heading)): ?>
                <h2 class="keep-healthy-bottom text-end font-45"> <?php echo $bottom_heading; ?></h2>
                <?php endif; ?>
</div>

</section>


<?php 
  $proclean_section = get_field('proclean_section');
  $section_background_image = $proclean_section['section_background_image'];
  $left_side_image = $proclean_section['left_side_image'];
  $section_heading = $proclean_section['section_heading'];
  $section_sub_heading = $proclean_section['section_sub_heading'];
  $section_description = $proclean_section['section_description'];
  $request_appointment_button = $proclean_section['request_appointment_button'];


  ?>

<?php if(!empty($section_background_image['url'])): ?>
<section class="proclean" style="
      background-image: url('<?php echo $section_background_image['url']; ?>');
    ">
    <?php endif; ?>


    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-end ">
                <?php if(!empty($left_side_image['url'])): ?>
                <img src="<?php echo $left_side_image['url']; ?>" alt="<?php echo $section_heading; ?>" aria-hidden="true" class="proclean-img" />
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <div class="proclean-right">
                    <?php if(!empty($section_heading)): ?>
                    <h3 class="font-45"><?php echo $section_heading; ?></h3>
                    <?php endif; ?>
                    <?php if(!empty($section_sub_heading)): ?>
                    <h4 class="font-45 color-black">
                        <?php echo $section_sub_heading; ?>
                        <?php endif; ?>
                    </h4>
                    <?php if(!empty($section_description)): ?>
                    <h3 class="font-45">
                        <?php echo $section_description; ?>
                    </h3>
                    <?php endif; ?>
                    <?php if(!empty($request_appointment_button['url']) && !empty($request_appointment_button['title'])) : ?>
                    <div class="btn-wpper white_wraper">
                    <a href="<?php echo $request_appointment_button['url']; ?>"
                        class="animate-btn-main" aria-label="appointment">
                        <span class="text"><?php echo $request_appointment_button['title']; ?></span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg></a>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php 
  $preventative_section = get_field('preventative_section');
  $section_heading = $preventative_section['section_heading'];
  $section_sub_heading = $preventative_section['section_sub_heading'];
  $request_appointment_button = $preventative_section['request_appointment_button'];
  $right_image = $preventative_section['right_image'];
  ?>

<section class="preventative-winner">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="preventative-winner-left">
                    <?php if(!empty($section_heading)): ?>
                    <h2 class="h2">
                        <?php echo $section_heading; ?>
                    </h2>
                    <?php endif; ?>
                    <?php if(!empty($section_sub_heading)): ?>
                    <p class="small-p">
                        <?php echo $section_sub_heading; ?>
                    </p>
                    <?php endif; ?>
                    <?php if(!empty($request_appointment_button['url']) && !empty($request_appointment_button['title'])) : ?>
                    <div class="btn-wpper">
                    <a href="<?php echo $request_appointment_button['url']; ?>"
                        class="animate-btn-main" aria-label="<?php echo $request_appointment_button['title']; ?>" ><span class="text"><?php echo $request_appointment_button['title']; ?></span>
                         <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg></a>
            </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <?php if(!empty($right_image['url'])): ?>
                <img src="<?php echo $right_image['url']; ?>"
            alt="Sage Winner"
            aria-hidden="true"
            class=" img-fluid preventative-winner-img" />
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<?php 
  $patient_focused_section = get_field('patient_focused_section');
  $content_area = $patient_focused_section['content_area'];

  ?>

<section class="winner-feature">
    <div class="container">
        <div class="row gy-md-0 gy-4">
            <?php if($content_area){ 
   foreach($content_area as $value){ ?>
            <div class="col-md-4">
                <div class="winner-feature-box">
                    <h3 class="font-45 mb-20"><?php echo $value['heading']; ?></h3>
                    <p>
                        <?php echo $value['content']; ?>
                    </p>
                </div>
            </div>
            <?php } 
    } ?>

        </div>
    </div>
</section>




<?php 
  $free_orthodontic_section = get_field('free_orthodontic_section');
  $banner_background_image2 = $free_orthodontic_section['banner_background_image'];
  $heading = $free_orthodontic_section['heading'];
  $sub_heading = $free_orthodontic_section['sub_heading'];
  $schedule_consult_button = $free_orthodontic_section['schedule_consult_button'];
  $bottom_content = $free_orthodontic_section['bottom_content'];
  ?>

<?php if(!empty($banner_background_image2['url'])): ?>
<section class="winner-ortho padding-100">
    <?php endif; ?>
    <div class="container">
        <div class="winner-ortho-row">
            <div class="lest-smail-img">
              <img src="<?php echo $banner_background_image2['url']; ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
          </div>
            <div class="winner-ortho-box">
                <?php if(!empty($heading)): ?>
                <h3><?php echo $heading; ?></h3>
                <?php endif; ?>
                <?php if(!empty($sub_heading)): ?>
                <h4><?php echo $sub_heading; ?></h4>
                <?php endif; ?>
                  <?php if(!empty($bottom_content)): ?>
                <p class="small-p">
                    <?php echo $bottom_content; ?>
                </p>
                <?php endif; ?>

                <?php if(!empty($schedule_consult_button['url']) && !empty($schedule_consult_button['title'])) : ?>
                <div class="btn-wpper white_wraper ">
                <a href="<?php echo $schedule_consult_button['url']; ?>"
                    class="animate-btn-main" aria-label="<?php echo $schedule_consult_button['title']; ?>" ><span class="text"><?php echo $schedule_consult_button['title']; ?></span>
                     <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
                    </a>
                    </div>
                <?php endif; ?>
              
            </div>
        </div>
    </div>
</section>


<?php 
  $winner_discount_section = get_field('winner_discount_section');
  $top_image = $winner_discount_section['top_image'];
  $heading_1 = $winner_discount_section['heading'];
  $sub_heading_2 = $winner_discount_section['sub_heading'];
  $description_2 = $winner_discount_section['description'];
  $learn_more_button = $winner_discount_section['learn_more_button'];
  ?>
<section class="winner-discount">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?php if(!empty($top_image['url'])): ?>
                <img src="<?php echo $top_image['url']; ?>" class="img-fluid" alt="<?php echo $heading_1; ?>" aria-hidden="true" />
                <?php endif; ?>
                <?php if(!empty($heading_1)): ?>
                <h3 class="font-45"> <?php echo $heading_1; ?></h3>
                <?php endif; ?>
                <?php if(!empty($sub_heading_2)): ?>
                <p class="winner-discount-bold-p"><strong><?php echo $sub_heading_2; ?></strong></p>
                <?php endif; ?>
                <?php if(!empty($description_2)): ?>
                <p>
                    <?php echo $description_2; ?>
                </p>
                <?php endif; ?>
                <?php if(!empty($learn_more_button['url']) && !empty($learn_more_button['title'])) : ?>
                 <div class="btn-wpper white_wraper">
                <a href="<?php echo $learn_more_button['url']; ?>"
                    class="animate-btn-main" aria-label="<?php echo $learn_more_button['title']; ?>"><span class="text"><?php echo $learn_more_button['title']; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
                    </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<?php 
  $faqs = get_field('faqs');
  $faqs_heading = $faqs['faqs_heading'];
  $faqs_image = $faqs['faqs_image'];

  $faqs_accordion_item1 = $faqs['faqs_accordion_item_#1'];
  $accordion_item_1d = $faqs['accordion_item_#1_description_'];
  $accordion_item_2 = $faqs['accordion_item_#2'];
  $accordion_item_2d = $faqs['accordion_item_#2_description'];
  $accordion_item_3 = $faqs['accordion_item_#3'];
  $accordion_item_3d = $faqs['accordion_item_#3_description'];
  $cta_button1 = $faqs['cta_button'];
  ?>

<section class="about-faq-section yoursmile_faq_sec">
    <div class="container">
        <h2 class="h2">FAQs</h2>
                <div class="accordion about-accordian" id="faqAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <?php if(!empty($faqs_accordion_item1)): ?>
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1" aria-label="FAQ1">
                                <?php echo $faqs_accordion_item1; ?>
                            </button>
                            <?php endif; ?>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse " data-bs-parent="#faqAccordion">
                            <?php if(!empty($faqs_accordion_item1)): ?>
                            <div class="accordion-body">

                                <?php echo $accordion_item_1d; ?>

                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <?php if(!empty($accordion_item_2)): ?>
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2" aria-label="FAQ2">
                                <?php echo $accordion_item_2; ?>
                            </button>
                            <?php endif; ?>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <?php if(!empty($accordion_item_2d)): ?>
                            <div class="accordion-body">
                                <?php echo $accordion_item_2d; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <?php if(!empty($accordion_item_3)): ?>
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3" aria-label="FAQ3">
                                <?php echo $accordion_item_3; ?>
                            </button>
                            <?php endif; ?>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <?php if(!empty($accordion_item_3d)): ?>
                            <div class="accordion-body">
                                <?php echo $accordion_item_3d; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="btn-wpper ">
                        <?php if(!empty($cta_button1['url']) && !empty($cta_button1['title'])) : ?>
    <a href="<?php echo $cta_button1['url']; ?>"
        class="animate-btn-main" aria-label="<?php echo $cta_button1['title']; ?>">
        <span class="text"><?php echo $cta_button1['title']; ?></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
        </a>
    <?php endif; ?>
                    </div>
                </div>
            </div>
</section>


<?php get_footer(); ?>