<?php 
/** Template Name: Espanol
**/
get_header();
?>
<script defer src="https://connect.podium.com/widget.js#ORG_TOKEN=6b45c05b-01ef-4427-b030-8b1cdd44bf84" id="podium-widget" data-organization-api-token="6b45c05b-01ef-4427-b030-8b1cdd44bf84"></script>

    
    <?php
    $west_hollywood_group = get_field('page_banner_setting');
    $title = $west_hollywood_group['title'];
    $subheader_new = $west_hollywood_group['subheader_new'];
    $button_banner_espanol = $west_hollywood_group['button_banner_espanol'];
    $west_image = $west_hollywood_group['west_image'];

  
    ?>
    <section class="inner-banner-main desktop-banner" 
<?php if(!empty($west_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($west_image['url']); ?>');"
<?php } ?>>
        <div class="container">
            <div class="wrapper">
                    <h1><?php echo $title; ?></h1>
                     <p class="small-p new-subfield"><?php echo $subheader_new; ?></p>
                     <div class="btn-wpper">
                    <a href="<?php echo $button_banner_espanol['url']; ?>"
                        class="animate-btn-main" aria-label="<?php echo $button_banner_espanol['title']; ?>"><span class="text"><?php echo $button_banner_espanol['title']; ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                                </svg>
                        </a>
                        </div>
                </div>
            </div>
    </section>
    
     <section class="inner-banner-main mobile-banner" 
<?php if(!empty($west_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($west_image['url']); ?>');"
<?php } ?>>
        <div class="container">
            <div class="wrapper">
                     <p class="small-p new-subfield"><?php echo $subheader_new; ?></p>
                     <div class="btn-wpper">
                    <a href="<?php echo site_url(); ?>/book-an-appointment/"
                        class="animate-btn-main" aria-label="<?php echo site_url(); ?>Reserva ahora"><span class="text">Reserva ahora</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                                </svg>
                        </a>
                        </div>
                </div>
            </div>
    </section>
    
    <!-- slider section start -->

<?php 
$offer_box_group = get_field('offer_box_group');
$offer_heading = $offer_box_group['offer_heading'];
?>
        
<section class="slider-sec main_gray_svg common_svg_side espanol_gray_slider">
<svg class="top-svg" xmlns="http://www.w3.org/2000/svg" width="195" height="130" viewBox="0 0 195 130" fill="none">
<path d="M195 129.083C192.99 129.121 190.894 129.122 188.72 129.083H0V0C27.2356 101.645 133.341 128.108 188.72 129.083H195Z" fill="black"/>
</svg>
  <div class="container container_main">
    <div class="slider-wrpper swiper my-carousel__swiper">
      <div class="swiper-wrapper">
         <?php 
$offers_section = get_field('offers_box_group');

if ($offers_section && !empty($offers_section['offer_box_repeater'])):
    foreach ($offers_section['offer_box_repeater'] as $offer_item):
        $offer_box_image = $offer_item['offer_box_image'] ?? '';
        $offer_box_link  = $offer_item['offer_box_link'] ?? '';
        
         $counts = 1;
?>
          <?php if (!empty($offer_box_link) && !empty($offer_box_image['url'])): ?>
        <div class="swiper-slide">
          <div class="slide swiper-card swiper-card--<?php $counts ?>">
              <a href="<?php echo $offer_box_link; ?>" aria-label="<?php echo $offer_box_image['alt']; ?>">
            <img
              src="<?php echo $offer_box_image['url']; ?>"
              alt="<?php echo $offer_box_image['alt']; ?>" aria-hidden="false" />
              </a>
          </div>
        </div>
         <?php endif; ?>
         
    <?php
    $counts++;
    endforeach; ?>
<?php endif; ?>
      </div>
<p class="spaishi-v"><span>*</span>Las ofertas están sujetas a los <a href="<?php echo site_url() ?>/descargo-de-responsabilidad/" target="_blank" aria-label="Las ofertas">términos y descargos de responsabilidad</a> de Sage Dental.</p>

      <div class="slider_btn">
        <button class="slider_arrow prev_arrow my-carousel__control--prev" aria-label="Slider 1">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="12"
            height="21"
            viewBox="0 0 12 21"
            fill="none">
            <path
              d="M10.2417 19.4834L1 10.2417L10.2417 1"
              stroke="#257CE1"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </button>

        <button class="slider_arrow next_arrow my-carousel__control--next" aria-label="Slider 2">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="12"
            height="21"
            viewBox="0 0 12 21"
            fill="none">
            <path
              d="M1 19.4834L10.2417 10.2417L1 1"
              stroke="#257CE1"
              stroke-width="2"
              stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <svg class="bottom-svg" xmlns="http://www.w3.org/2000/svg" width="195" height="130" viewBox="0 0 195 130" fill="none">
<path d="M0 0.0283203C2.00987 -0.00895691 4.10577 -0.00996399 6.27985 0.0283203H195V129.112C167.764 27.4669 61.6589 1.00342 6.27985 0.0283203H0Z" fill="black"/>
</svg>

</section>
<!-- slider section end -->
    
    <!-- Add New Section date 23-12-2025 as request -->

    <?php 
     $sage_dentist_action_settings =  get_field('sage_dentist_action_settings');
     $display_this_module =  $sage_dentist_action_settings['display_this_module'];
     $heading =  $sage_dentist_action_settings['heading'];
     $p_content =  $sage_dentist_action_settings['content'];
     $button_label =  $sage_dentist_action_settings['button_label'];
     $button_link =  $sage_dentist_action_settings['button_link'];
     $image =  $sage_dentist_action_settings['image'];
    ?>
    <section class="sagecare-banner first-one espanol_banner_main" <?php if( $display_this_module === 'No' ) { ?> style="display:none;" <?php } ?>  >
        <div class="container">
            <div class="row gy-md-0 gy-5 align-items-center">
                
                <div class="col-md-6">
                    <div class="sagecare-banner-right">
                        <img src="<?php echo $image;?> " class="img-fluid bdr-20" alt="<?php echo $button_label;?>" aria-hidden="true" data-category="necessary">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="sagecare-banner-left">
                        <h2 class="h2"><?php echo $heading;?></h2>
                        <?php echo $p_content;?>
                        
              
                             <a href="<?php echo $button_link;?>" class="animate-btn-main" aria-label="<?php echo $button_label;?>">
                            <span class="text"> <?php echo $button_label;?></span> 
                             <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                            </div>
                            
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    
    <!-- End New Section date 23-12-2025 as request -->
    
    <?php
    $services_group = get_field('services_group');
    $services_heading = $services_group['services_heading'];
    $services_type = $services_group['services_type'];
    ?>
    <div class="counter_sec yoursmile_counter_sec spanish-sec-blue espanol_counter">
        <div class="container container_main">
            <h2 class="h2"><?php echo $services_heading; ?></h2>
            <div class="counter_main">
                <div class="row">
                
                    <?php 
                    foreach($services_type as $services_type_rep){
        $services_image = $services_type_rep['services_image'];
        $services_content = $services_type_rep['services_content'];
        // $services_link = $services_type_rep['services_link'];
   
                    ?>
                    <div class="four col-md-3">
                        <div class="counter-box colored show">
                        <!--<a href="<?php // echo $services_link['url']; ?>" target="_blank">-->
                            <div class="service-box">
                                <img
                                    src="<?php echo $services_image['url']; ?>" aria-hidden="Sage Service Sage" alt="sage Dental">
                                <span class="counter letter-word"><?php echo $services_content; ?></span>
                            </div>
                        <!--</a>-->
                    </div>
                    </div>
                     <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>










   
    

    <?php 
     $sage_care_plus_action_setting =  get_field('sage_care_plus_action_setting');
     $p_display_this_module =  $sage_care_plus_action_setting['display_this_module'];
     $p_heading =  $sage_care_plus_action_setting['heading'];
     $ps_content =  $sage_care_plus_action_setting['content'];
     $p_button_label =  $sage_care_plus_action_setting['button_label'];
     $p_button_link =  $sage_care_plus_action_setting['button_link'];
     $p_image =  $sage_care_plus_action_setting['image'];
    ?>
    <section class="sagecare-banner third-one espanol_third" <?php if( $p_display_this_module === 'No' ) { ?> style="display:none;" <?php } ?>  >
        <div class="container">
            <div class="row gy-md-0 gy-5 align-items-center">
                
                <div class="col-md-6">
                    <div class="sagecare-banner-right">
                        <img src="<?php echo $p_image;?> " class="img-fluid bdr-20" alt="<?php echo $p_heading;?>" aria-hidden="true" data-category="necessary">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="sagecare-banner-left">
                        <h2 class="h2"><?php echo $p_heading;?></h2>
                        <p class="small-p"><?php echo $ps_content;?></p>
                        <div class="btn-wpper">
                        <a href="<?php echo $p_button_link;?>" class="animate-btn-main" aria-label="<?php echo $p_button_label;?>">
                            <span class="text"><?php echo $p_button_label;?></span> 
                             <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section>   
    
    <!-- logo slider start -->
<section class="slider_sec slider-winner espanol_slider">
  <div class="logo-slider">
       <?php 
      $our_dental_insurance_group = get_field('our_dental_insurance_group');
      $our_dental_insurance_images = $our_dental_insurance_group['our_dental_insurance_images'];
      ?>
      <?php 
         if ($our_dental_insurance_group && !empty($our_dental_insurance_group['our_dental_insurance_images'])):
    foreach ($our_dental_insurance_group['our_dental_insurance_images'] as $our_dental_insurance_more):
        $our_dental_insurance_image = $our_dental_insurance_more['our_dental_insurance_image'] ?? '';
        ?>
    <div class="slide">
      <div class="img">
        <img
          src="<?php echo $our_dental_insurance_image['url']; ?>"
          alt="United Healthcare"
          aria-hidden="true" />
      </div>
    </div>
    <?php
    endforeach;
    endif;
    ?>
  </div>
</section>
    
    
    <?php
    $sagecare_plus_group = get_field('sagecare_plus_group');
    $sagecare_plus_image = $sagecare_plus_group['sagecare_plus_image'];
    $sagecare_plus_text = $sagecare_plus_group['sagecare_plus_text'];
    $sagecare_plus_content = $sagecare_plus_group['sagecare_plus_content'];
    $sagecare_plus_link = $sagecare_plus_group['sagecare_plus_link'];
    $sagecare_plus_right_image = $sagecare_plus_group['sagecare_plus_right_image'];
    ?>
    <section class="sagecare-banner second-one espanol_second">
        <div class="container">
            <div class="row gy-md-0 gy-5 align-items-center">

                <div class="col-md-6">
                    <div class="sagecare-banner-left">
                        <img src="<?php echo $sagecare_plus_image['url']; ?>"
                            class="img-fluid" alt="<?php echo $sagecare_plus_text; ?>" aria-hidden="true">
                        <h2 class="h2"><?php echo $sagecare_plus_text; ?></h2>
                        <p class="small-p"><?php echo $sagecare_plus_content; ?></p>
                        <div class="btn-wpper">
                        <a href="<?php echo $sagecare_plus_link['url']; ?>" class="animate-btn-main" aria-label="<?php echo $sagecare_plus_link['title']; ?>">
                            <span class="text"><?php echo $sagecare_plus_link['title']; ?></span> 
                             <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"/>
                                </svg>
                            </a>
                            </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sagecare-banner-right">
                        <img src="<?php echo $sagecare_plus_right_image['url']; ?>"
                            class="img-fluid bdr-20" alt="<?php echo $sagecare_plus_text; ?>" aria-hidden="true">
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $faq_section = get_field('faq_section'); ?> 

<section class="about-faq-section">
  <div class="container_main">
    <?php if ( !empty($faq_section['faq_heading']) ) : ?>
      <h2 class="h2 faq-heading"><?php echo esc_html( $faq_section['faq_heading'] ); ?></h2>
    <?php endif; ?>

    <?php if ( !empty($faq_section['faq_inner_contents']) ) : ?>
      <div class="accordion about-accordian" id="faqAccordion">
        <?php 
          $faq_index = 1; // Unique IDs for collapse
          foreach ( $faq_section['faq_inner_contents'] as $faq ) :
            $faq_question = $faq['heading'];
            $faq_answer = $faq['contents'];
        ?>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq_index; ?>" aria-expanded="false" aria-label="FAQ 1">
              <?php echo esc_html( $faq_question ); ?>
            </button>
          </h2>
          <div id="faq<?php echo $faq_index; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              <?php echo wp_kses_post( $faq_answer ); ?>
            </div>
          </div>
        </div>
        <?php $faq_index++; endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</section>


<?php
get_footer();
?>