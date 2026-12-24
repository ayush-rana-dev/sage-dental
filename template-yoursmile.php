<?php
/**
 Template Name: Yoursmile
 **/
get_header();
?>
<?php
/**
 Template Name: Winner
 **/
get_header();
?>



<?php 
  $yoursmile_banner_section = get_field('yoursmile_banner_section');
  $yoursmile_banner_heading = $yoursmile_banner_section['yoursmile_banner_heading'];
  $yoursmile_banner_content= $yoursmile_banner_section['yoursmile_banner_content'];
  $yoursmile_banner_cta_button = $yoursmile_banner_section['yoursmile_banner_cta_button'];
  $yoursmile_background_banner_image = $yoursmile_banner_section['banner_background_image'];
?>

  <section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $yoursmile_background_banner_image['url'] ?>');">
    <div class="container_main">
      <div class="wrapper">
                <?php if(!empty($yoursmile_banner_heading)): ?>
            <h1><?php echo $yoursmile_banner_heading; ?></h1>
               <?php endif; ?>
                <?php if(!empty($yoursmile_banner_content)): ?>
            <?php echo  $yoursmile_banner_content; ?>
             <?php endif; ?>
                <?php if(!empty($yoursmile_banner_cta_button['url']) && !empty($yoursmile_banner_cta_button['title'])) : ?>
                    <div class="btn-wpper">
            <a class="animate-btn-main"
              href="<?php echo $yoursmile_banner_cta_button['url']; ?>"
              class="site-btn fill-btn left fit-content"
              aria-label="<?php echo $yoursmile_banner_cta_button['title']; ?>"
            >
              <span class="text"><?php echo $yoursmile_banner_cta_button['title']; ?></span>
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
  
  <section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $yoursmile_background_banner_image['url'] ?>');">
    <div class="container_main">
      <div class="wrapper">
              
                <?php if(!empty($yoursmile_banner_content)): ?>
            <?php echo  $yoursmile_banner_content; ?>
             <?php endif; ?>
                <?php if(!empty($yoursmile_banner_cta_button['url']) && !empty($yoursmile_banner_cta_button['title'])) : ?>
                    <div class="btn-wpper">
            <a class="animate-btn-main"
              href="<?php echo $yoursmile_banner_cta_button['url']; ?>"
              class="site-btn fill-btn left fit-content"
              aria-label="<?php echo $yoursmile_banner_cta_button['title']; ?>"
            >
              <span class="text"><?php echo $yoursmile_banner_cta_button['title']; ?></span>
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
  $just_some_section = get_field('just_some_section');
  $just_some_heading = $just_some_section['just_some_heading'];

?>

 <section class="yoursmile-services">
    <div class="container">
       <?php if(!empty($just_some_heading)): ?>
      <h3 class="font-45"><?php echo $just_some_heading; ?></h3>
       <?php endif; ?>
    </div>
  </section>
  
<?php
$keep_healthy_section = get_field('keep_healthy_section');
$section_heading = $keep_healthy_section['section_heading'] ?? '';
$content_part = $keep_healthy_section['content_part'] ?? '';
$sage_care_botton_heading = $keep_healthy_section['sage_care_botton_heading'] ?? '';
?>

<section class="counter_sec yoursmile_counter_sec">
  <div class="container container_main">

    <?php if (!empty($section_heading)) : ?>
      <h2 class="h2"><?php echo esc_html($section_heading); ?></h2>
    <?php endif; ?>

    <div class="counter_main">
      <div class="row">

        <?php
        if ($content_part && !empty($content_part)) :
          foreach ($content_part as $value) :
            $image = $value['image'] ?? '';
            $title = $value['title'] ?? '';
            $description = $value['description'] ?? '';
        ?>
            <div class="four col-md-3">
              <div class="counter-box colored">

                <?php if (!empty($image)) : ?>
                  <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_html($title); ?>" aria-hidden="true">
                <?php endif; ?>

                <?php if (!empty($title)) : ?>
                  <span class="counter letter-word"><?php echo esc_html($title); ?></span>
                <?php endif; ?>

                <?php if (!empty($description)) : ?>
                  <p><?php echo esc_html($description); ?></p>
                <?php endif; ?>

              </div>
            </div>
        <?php
          endforeach;
        endif;
        ?>

      </div>
    </div>

    <?php if (!empty($sage_care_botton_heading)) : ?>
      <h2 class="keep-healthy-bottom text-end font-45">
        <?php echo esc_html($sage_care_botton_heading); ?>
      </h2>
    <?php endif; ?>

  </div>
</section>


<?php 
  $sage_dental_giving_you_section = get_field('sage_dental_giving_you_section');
  $sage_dental_heading = $sage_dental_giving_you_section['sage_dental_heading'];
  $sage_dental_description = $sage_dental_giving_you_section['sage_dental_description'];
  $sage_dental_image = $sage_dental_giving_you_section['sage_dental_image'];
  $sage_dental_cta_button = $sage_dental_giving_you_section['sage_dental_cta_button'];
  $sage_dental_content = $sage_dental_giving_you_section['sage_dental_content'];
?>


  <section class="preventative-winner">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="preventative-winner-left">
              <?php if(!empty($sage_dental_heading)): ?>
            <h3 class="font-45 color-black mb-20">
             <?php echo $sage_dental_heading; ?>
            </h3>
               <?php endif; ?>
                <?php if(!empty($sage_dental_description)): ?>
            <h4 class="font-45 mb-20">
               <?php echo $sage_dental_description; ?>
            </h4>
              <?php endif; ?>
               <?php if(!empty($sage_dental_cta_button['url']) && !empty($sage_dental_cta_button['title'])) : ?>
            <a href="<?php echo $sage_dental_cta_button['url']; ?>" class="animate-btn-main" aria-label="<?php echo $sage_dental_cta_button['title']; ?>"
              > <span class="text"><?php echo $sage_dental_cta_button['title']; ?></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a
            >
              <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <?php if(!empty($sage_dental_image['url'])): ?>
          <img
            src="<?php echo $sage_dental_image['url']; ?>"
            alt=" <?php echo $sage_dental_heading; ?>"
            aria-hidden="true"
            class="img-fluid preventative-winner-img"
          />
            <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

<section class="winner-feature">
    <div class="container">
      <div class="row gy-md-0 gy-4">
        <?php if($sage_dental_content){ 
   foreach($sage_dental_content as $value){ ?>
        <div class="col-md-4">
          <div class="winner-feature-box">
            <h3 class="font-45 mb-20"><?php echo $value['sage_dental_content_heading']; ?></h3>
            <p>
            <?php echo $value['sage_dental_content_description']; ?>
            </p>
          </div>
        </div>
         <?php } 
    } ?>

    </div>
    </div>
  </section>

  <?php 
  $financial_assistance = get_field('financial_assistance');
  $financial_assistance_image = $financial_assistance['financial_assistance_image'];
  $financial_assistance_heading = $financial_assistance['financial_assistance_heading'];
  $financial_assistance_description = $financial_assistance['financial_assistance_description'];
  $financial_assistance_cta_button = $financial_assistance['financial_assistance_cta_button'];
 
?>

  <section class="covid-fin">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
             <?php if(!empty($financial_assistance_image['url'])): ?>
          <img
            src="<?php echo $financial_assistance_image['url']; ?>"
            class="img-fluid"
            alt="<?php echo $financial_assistance_heading; ?>"
            aria-hidden="true"
          />
            <?php endif; ?>
              <?php if(!empty($financial_assistance_heading)): ?>

          <h3 class="font-45 mb-20"> <?php echo $financial_assistance_heading; ?></h3>
                 <?php endif; ?>
                  <?php if(!empty($financial_assistance_description)): ?>
          <p class="mb-20"> 
            <?php echo $financial_assistance_description; ?>
          </p>
          <?php endif; ?>

            <?php if(!empty($financial_assistance_cta_button['url']) && !empty($financial_assistance_cta_button['title'])) : ?>
          <a href="<?php echo $financial_assistance_cta_button['url']; ?>" class="animate-btn-main" aria-label="<?php echo $financial_assistance_cta_button['title']; ?>"
            > <span class="text"><?php echo $financial_assistance_cta_button['title']; ?></span>
              <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
            </a
          >
           <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  

  <?php 
  $free_orthodontic_section = get_field('free_orthodontic_section');
  $banner_background_image1 = $free_orthodontic_section['banner_background_image'];
  $heading1 = $free_orthodontic_section['heading'];
  $sub_heading1 = $free_orthodontic_section['sub_heading'];
  $schedule_consult_button = $free_orthodontic_section['schedule_consult_button'];
  $bottom_content = $free_orthodontic_section['bottom_content'];
 
?>

<?php if(!empty($banner_background_image1['url'])): ?>
  <section

    class="winner-ortho padding-100"
   
  >
    <?php endif; ?>
    <div class="container">
      <div class="winner-ortho-row">
          <?php if(!empty($banner_background_image1['url'])): ?>
          <div class="lest-smail-img">
              <img src="<?php echo $banner_background_image1['url']; ?>" alt="<?php echo $heading1; ?>" aria-hidden="true">
          </div>
          <?php endif; ?>
        <div class="winner-ortho-box">
               <?php if(!empty($heading1)): ?>
          <h3> <?php echo $heading1; ?></h3>
             <?php endif; ?>
              <?php if(!empty($sub_heading1)): ?>
          <h4><?php echo $sub_heading1; ?></h4>
             <?php endif; ?>
<div class="btn-wpper white_wraper white_wraper_text">
              <?php if(!empty($schedule_consult_button['url']) && !empty($schedule_consult_button['title'])) : ?>
          <a href="<?php echo $schedule_consult_button['url']; ?>" class="animate-btn-main first " aria-label="<?php echo $schedule_consult_button['title']; ?>"
            ><span class="text"> <?php echo $schedule_consult_button['title']; ?> </span>
             <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a
          >
            <?php endif; ?>
            </div>
             <?php if(!empty($bottom_content)): ?>
          <p>
            <?php echo $bottom_content; ?>
          </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  
  


  <?php 
  $winner_discount_section = get_field('winner_discount_section');
  $top_image = $winner_discount_section['top_image'];
  $heading2 = $winner_discount_section['heading'];
  $sub_heading2 = $winner_discount_section['sub_heading'];
  $description2 = $winner_discount_section['description'];
  $learn_more_button = $winner_discount_section['learn_more_button'];

 
?>

  <section class="winner-discount">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
           <?php if(!empty($top_image['url'])): ?>
          <img
            src="<?php echo $top_image['url']; ?>"
            class="img-fluid"
            alt="<?php echo $heading2; ?>"
            aria-hidden="true"
          />
           <?php endif; ?>
            <?php if(!empty($heading2)): ?>
          <h3 class="font-45"><?php echo $heading2; ?></h3>
           <?php endif; ?>
           <?php if(!empty($sub_heading2)): ?>
          <p class="winner-discount-bold-p">
            <strong><?php echo $sub_heading2; ?></strong>
          </p>
           <?php endif; ?>
               <?php if(!empty($description2)): ?>
                <?php echo $description2; ?>
                  <?php endif; ?>


       <?php if(!empty($learn_more_button['url']) && !empty($learn_more_button['title'])) : ?>    
       <div class="btn-wpper white_wraper white_wraper_text">
          <a
            href="<?php echo $learn_more_button['url']; ?>"
            class="animate-btn-main first " aria-label="<?php echo $learn_more_button['title']; ?>" > <span class="text"> <?php echo $learn_more_button['title']; ?></span>
      <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg></a>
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
  $accordion_item_1d = $faqs['accordion_item_#1_description'];
  $accordion_item_2 = $faqs['accordion_item_#2'];
  $accordion_item_2d = $faqs['accordion_item_#2_description'];
  $accordion_item_3 = $faqs['accordion_item_#3'];
  $accordion_item_3d = $faqs['accordion_item_#3_description'];
  $cta_button1 = $faqs['cta_button'];
  ?>

<section class="about-faq-section yoursmile_faq_sec">
    <div class="container_main">

        <?php if (!empty($faqs_heading)): ?>
            <h2 class="h2"><?php echo esc_html($faqs_heading); ?></h2>
        <?php endif; ?>

        <div class="accordion about-accordian" id="faqAccordion">

            <?php if (!empty($faqs_accordion_item1)): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" aria-label="Sage Btn 2"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq1"
                        aria-expanded="false"
                        aria-controls="faq1">
                        <?php echo esc_html($faqs_accordion_item1); ?>
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <?php echo wp_kses_post($accordion_item_1d); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($accordion_item_2)): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" aria-label="Sage Btn 3"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq2"
                        aria-expanded="false"
                        aria-controls="faq2">
                        <?php echo esc_html($accordion_item_2); ?>
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <?php echo wp_kses_post($accordion_item_2d); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($accordion_item_3)): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" aria-label="Sage Btn 1"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#faq3"
                        aria-expanded="false"
                        aria-controls="faq3">
                        <?php echo esc_html($accordion_item_3); ?>
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body">
                        <?php echo wp_kses_post($accordion_item_3d); ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
        
        
  <div class="btn-wpper text-center mx-auto d-block">
      <?php if(!empty($cta_button1['url']) && !empty($cta_button1['title'])) : ?>
    <a href="<?php echo $cta_button1['url']; ?>"
        class="animate-btn-main " aria-label="<?php echo $cta_button1['title']; ?>" > <span class="text"> <?php echo $cta_button1['title']; ?> </span>
         <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
        </a>
    <?php endif; ?>
  </div>

    </div>
</section>




<?php get_footer(); ?>
