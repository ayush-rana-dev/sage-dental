<?php
get_header();


// Add custom CSS for Jacksonville map

wp_add_inline_style('leaflet-css', '
    #jacksonville-map {
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
        #jacksonville-map {
    transition: opacity .3s ease;
}
    
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }
    
    .leaflet-popup-content-wrapper {
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    
    .leaflet-popup-content {
        font-family: inherit;
        font-size: 14px;
        color: #333;
        margin: 12px 16px;
    }
    
    .leaflet-popup-content strong {
        color: #003015;
        display: block;
        margin-bottom: 4px;
    }
    
    .leaflet-control-zoom {
        border: none !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15) !important;
    }
    
    .leaflet-control-zoom a {
        background: #fff !important;
        color: #003015 !important;
        border: 1px solid #ccc !important;
        border-radius: 4px !important;
        width: 30px !important;
        height: 30px !important;
        line-height: 28px !important;
    }
    
    .leaflet-control-zoom a:hover {
        background: #f0f0f0 !important;
    }
    
    /* Clinic location buttons */
    /* Clinic location buttons styling to match Figma design */
    .clinic-location-btn {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        gap: 12px !important;
        padding: 14px 20px !important;
        border: 1px solid #e0e6ed !important;
        background: #ffffff !important;
        text-decoration: none !important;
        color: #2c3e50 !important;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
        border-radius: 12px !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04) !important;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
        cursor: pointer !important;
    }
    
    .clinic-location-btn:hover {
        background-color: #ffffff !important;
        border-color: #003015 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        transform: translateY(-2px) !important;
    }
    
    .clinic-icon {
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        position: relative !important;
        flex-shrink: 0 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important;
        min-width: 32px !important;
        min-height: 32px !important;
    }
    
   .clinic-icon-inner {
        width: 20px !important;
        height: 20px !important;
        border-radius: 50% !important;
        background-color: white !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 2px solid rgba(0,0,0,0.1) !important;
    }
    
    .clinic-icon-dot {
        width: 8px !important;
        height: 8px !important;
        border-radius: 50% !important;
        background-color: #333 !important;
    }
    
    .clinic-name {
        font-weight: 500 !important;
        color: #000000 !important; 
    }
    
    /* Smooth transitions for pin animations */
    .custom-marker {
        /* Remove transition from here to avoid animating position changes */
        transition: none !important;
    }
    
    .leaflet-marker-icon {
        /* Avoid transition: all on markers as it lags map movement */
        transition: none !important;
    }
    
    .custom-pin > div {
        transition: transform 1.0s cubic-bezier(0.175, 0.885, 0.32, 1.275), filter 1.0s ease !important;
        transform-origin: bottom center !important;
    }
    
    .active-hover-pin > div {
        transform: scale(1.333) translateY(-3px) !important;
        filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.5)) !important;
        z-index: 9999 !important;
    }
');

// *****

//Get Jacksonville location form posts , 10 April 2026 *****
$locations = get_field('locations');
$clinic_data = [];

// If we have locations, extract clinic info from WP_Post objects
if ($locations) {
    foreach ($locations as $location) {
        $location_id = $location->ID;
        $clinic_name = get_field('location_title', $location_id);
        
        
        if (!$clinic_name) {
            $clinic_name = get_the_title($location_id);
        }
        
        $latitude = get_post_meta($location_id, 'latitude', true);
        $longitude = get_post_meta($location_id, 'longitude', true);
        
       $address_1 = get_field('address_1', $location_id);
$address_2 = get_field('address_2', $location_id);
$city      = get_field('city', $location_id);
$state     = get_field('state', $location_id);
$zip       = get_field('zip', $location_id);
$map_link  = get_field('my_business_link', $location_id);
$office_key = get_field('office_key', $location_id);
$image = get_the_post_thumbnail_url($location_id, 'full'); 

        
        if ($latitude && $longitude){
            $clinic_data[] = [
                'name' => $clinic_name,
                'title' => get_the_title($location_id),
                'id' => $location_id,
                'lat' => (float)$latitude,
                'lng' => (float)$longitude,
                'url' => get_permalink($location_id),
                   'address1' => $address_1,
        'address2' => $address_2,
        'city'     => $city,
        'state'    => $state,
        'zip'      => $zip,

        // Extra
        'map_link'   => $map_link,
        'office_key' => $office_key,
        'image' => $image
            ];
        }
    }
}

?>

<?php
$banner_section = get_field('banner_section');
$banner_heading = $banner_section['banner_heading'];
$banner_content = $banner_section['banner_content'];
?>
<section class="single_location_main">
    <div class="container">
        <div class="inner_location">
            
            <?php if($banner_heading) : ?>
            <div class="left">
                
                <h1 style="background: #e9f1f6 !important;
-webkit-text-fill-color: #000 !important;
color: #000 !important;"><?php echo $banner_heading; ?></h1>
                
                <?php echo $banner_content; ?>
                <div class="location_flex_wraper">
                <?php
                // Debug: Check if clinic data is available
                if (empty($clinic_data)) {
                    echo '<!-- No clinic data found -->';
                } else {
                    echo '<!-- Found ' . count($clinic_data) . ' clinics -->';
                }
                
                // Generate dynamic clinic buttons with same colors as map pins
                if ($clinic_data && !empty($clinic_data)) {
                    foreach ($clinic_data as $clinic) {
                        // Generate HSL color using same logic as map
                        $hue = fmod($clinic['id'] * 137.508, 360);
                        $saturation = 70;
                        $lightness = 55;
                        $color = sprintf('hsl(%.1f, %d%%, %d%%)', $hue, $saturation, $lightness);
                        
                        // Clean clinic name for display
                        $display_name = str_ireplace(['Jacksonville ', 'Sage Dental - ', 'Sage Dental of ', 'at '], '', $clinic['name']);
                        $display_name = trim($display_name);
                        ?>
                        
                        
                        <a href="<?php echo esc_url($clinic['url']); ?>" data-clinic-id="<?php echo $clinic['id']; ?>" class="clinic-location-btn" target="_blank">
                            <div class="clinic-pin-icon" style="filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.4));">
                                <svg width="24" height="32" viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">
                                    <path d="M13.8301 7.41504C13.8301 11.4188 9.38847 15.5886 7.89697 16.8764C7.75802 16.9809 7.58889 17.0374 7.41504 17.0374C7.24119 17.0374 7.07206 16.9809 6.93311 16.8764C5.44161 15.5886 1 11.4188 1 7.41504C1 5.71366 1.67587 4.08197 2.87892 2.87892C4.08197 1.67587 5.71366 1 7.41504 1C9.11641 1 10.7481 1.67587 11.9512 2.87892C13.1542 4.08197 13.8301 5.71366 13.8301 7.41504Z" fill="<?php echo esc_attr($color); ?>" stroke="black" stroke-width="1"/>
                                    <circle cx="7.4" cy="7.4" r="2.4" fill="white" stroke="black" stroke-width="1"/>
                                </svg>
                            </div>
                            <span class="clinic-name" style=""><?php echo esc_html($display_name); ?></span>
                        </a>
                        
                        <?php
                    }
                }
                ?>
                </div>
            </div>
            <?php endif;?>
            
            <div class="right">
                <!--<img src="https://sub.simpleseogroup.co/wp-content/uploads/2026/04/Rectangle-323.png" alt="">-->
                <div id="jacksonville-map" style="width:100%; height:750px; background:#f0f0f0;"></div>
            </div>
        </div>
    </div>
</section>


<!-- patient_offers slider -->

<?php 
$jacksonville_offer_section = get_field('jacksonville_offer_section');
$jacksonville_offer_heading = $jacksonville_offer_section['jacksonville_offer_heading'];
$jacksonville_offers_cards = $jacksonville_offer_section['jacksonville_offers_cards'];
?>

<?php if(!empty($jacksonville_offer_heading) ) : ?>
<section class="patient_offers">
    <div class="container">
        <?php if (!empty($jacksonville_offer_heading)): ?>
                <h2><?php echo $jacksonville_offer_heading; ?></h2>
                <?php endif; ?>

        <div class="new_patient">
            <div class="new_patient_slider">
<?php if (!empty($jacksonville_offers_cards)) : ?>
    <?php foreach ($jacksonville_offers_cards as $card) : 
        $image = $card['jacksonville_offers_card_images'];
        $jacksonville_offers_card_url = $card['jacksonville_offers_card_url'];
    ?>
        <div class="slide">
            <div class="inner">
                <a href="<?php echo $jacksonville_offers_card_url; ?>">
                <img src="<?php echo $image['url']; ?>" alt="">
                </a>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

            </div>

            <div class="bootom-sec">
                <?php if (!empty($jacksonville_offers_cards)) : ?>
                <p><span>*</span> Offers subject to Sage Dental's <a href="<?php site_url(); ?>/disclaimers/"
                        target="_blank" rel="noopener" aria-label="Read Sage Dental's terms and disclaimers">terms &amp;
                        disclaimers</a>.</p>
                <?php endif;?>

                <div class="slider_btn">
                    <button class="slider_arrow prev_arrow my-carousel__control--prev" aria-label="Previous slide"
                        tabindex="0" aria-controls="swiper-wrapper-e31da62bf41010c6ae">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
                            aria-hidden="true">
                            <path d="M10.2417 19.4834L1 10.2417L10.2417 1" stroke="#257CE1" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>

                    <button class="slider_arrow next_arrow my-carousel__control--next" aria-label="Next slide"
                        tabindex="0" aria-controls="swiper-wrapper-e31da62bf41010c6ae">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
                            aria-hidden="true">
                            <path d="M1 19.4834L10.2417 10.2417L1 1" stroke="#257CE1" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </div>

        </div>

    </div>
</section>
<?php endif;?>

<?php 
$dentists_in_jacksonville_section = get_field('dentists_in_jacksonville_section');
$dentists_in_jacksonville_image = $dentists_in_jacksonville_section['dentists_in_jacksonville_image'];
$dentists_in_jacksonville_heading = $dentists_in_jacksonville_section['dentists_in_jacksonville_heading'];
$dentists_in_jacksonville_content = $dentists_in_jacksonville_section['dentists_in_jacksonville_content'];
?>
<section class="Jacksonville_sec location_img_common_main">
    <div class="container">
        <div class="wraper">
            <div class="left">
                <?php if (!empty($dentists_in_jacksonville_image['url'])): ?>
                <img src="<?php echo $dentists_in_jacksonville_image['url']; ?>" alt="<?php echo $dentists_in_jacksonville_image['alt']; ?>">
                <?php endif; ?>
            </div>

            <div class="right">
               <?php if (!empty($dentists_in_jacksonville_heading)): ?>
                <h2><?php echo $dentists_in_jacksonville_heading; ?></h2>
                <?php endif; ?>
                <?php if (!empty($dentists_in_jacksonville_content)): ?>
                <?php echo $dentists_in_jacksonville_content; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php
$discount_dental_plans_section = get_field('discount_dental_plans_section');
$discount_dental_plans_heading = $discount_dental_plans_section['discount_dental_plans_heading'];
$discount_dental_plans_content = $discount_dental_plans_section['discount_dental_plans_content'];
$discount_dental_plans_image = $discount_dental_plans_section['discount_dental_plans_image'];
?>
<section class="Jacksonville_Patients_sec location_img_common_main">
    <div class="container">
        <div class="wraper">
            <div class="right">
                <?php if (!empty($discount_dental_plans_heading)): ?>
                <h2><?php echo $discount_dental_plans_heading; ?></h2>
                <?php endif; ?>
                <?php if (!empty($discount_dental_plans_content)): ?>
                <?php echo $discount_dental_plans_content; ?>
                <?php endif; ?>
            </div>

            <div class="right">
                <?php if (!empty($discount_dental_plans_image['url'])): ?>
                <img src="<?php echo $discount_dental_plans_image['url']; ?>" alt="<?php echo $discount_dental_plans_image['alt']; ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>



<section class="all_services_sec jacksonville-all_services_sec">
  <div class="container container_main">
       <?php
      $we_specialize_group = get_field('we_specialize_group');
      $we_specialize_heading = $we_specialize_group['we_specialize_heading'];
       $we_specialize_cta_button = $we_specialize_group['we_specialize_cta_button'];
      
      ?>
    <div class="tital_main">
         <?php if (!empty($we_specialize_heading)): ?>
      <h2 class="h2"><?php echo $we_specialize_heading; ?></h2>
      <?php endif; ?>
      <div class="btn-wpper desktop-btn">
          <?php if (!empty($we_specialize_cta_button['url']) && !empty($we_specialize_cta_button['title'])): ?>
        <a class="animate-btn-main" aria-label="<?php echo esc_html($we_specialize_cta_button['title']); ?>" href="<?php echo esc_url($we_specialize_cta_button['url']); ?>">
          <span class="text"> <?php echo esc_html($we_specialize_cta_button['title']); ?></span>
          <svg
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
        <?php endif; ?>
      </div>
    </div>


    <div class="card-wraper dektop-card-wrap">
        <?php 
         if ($we_specialize_group && !empty($we_specialize_group['we_specialize_here'])):
    foreach ($we_specialize_group['we_specialize_here'] as $we_specialize_here_item):
        $we_specialize_type = $we_specialize_here_item['we_specialize_type'] ?? '';
         $we_specialize_image = $we_specialize_here_item['we_specialize_image'] ?? '';
         $we_specialize_title = $we_specialize_here_item['we_specialize_title'] ?? '';
         $we_specialize_link = $we_specialize_here_item['we_specialize_link'] ?? '';
        ?>
      <a class="card_main" aria-label="Sage<?php echo $we_specialize_title; ?>" href="<?php echo !empty($we_specialize_link) ? esc_url($we_specialize_link) : '#'; ?>">
          <?php if (!empty($we_specialize_image['url'])): ?>
        <img src="<?php echo $we_specialize_image['url']; ?>" aria-hidden="true" alt="<?php echo $we_specialize_title; ?>" />
        <?php endif; ?>
        <div class="info">
          <div class="left">
               <?php if (!empty($we_specialize_type)): ?>
            <h3><?php echo $we_specialize_type; ?></h3>
            <?php endif; ?>
              <?php if (!empty($we_specialize_title)): ?>
            <p class="small-p"><?php echo $we_specialize_title; ?></p>
            <?php endif; ?>
          </div>
          <div class="icon">
           <svg xmlns="http://www.w3.org/2000/svg" width="60" height="64" viewBox="0 0 60 64" fill="none" aria-hidden="true">
<rect x="1" y="1" width="58" height="61.255" rx="9" stroke="white" stroke-width="2"/>
<path d="M27.5469 41.3099L36.1468 32.0778L27.5469 22.8457" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
          </div>
        </div>
      </a>
      <?php 
      endforeach;
      endif;
      ?>
      
      

      
    </div>
    
    <div class="card-wraper mobile-card-wrap">
        <?php 
         if ($we_specialize_group && !empty($we_specialize_group['we_specialize_here'])):
    foreach ($we_specialize_group['we_specialize_here'] as $we_specialize_here_item):
        $we_specialize_type = $we_specialize_here_item['we_specialize_type'] ?? '';
         $we_specialize_image = $we_specialize_here_item['we_specialize_image'] ?? '';
         $we_specialize_title = $we_specialize_here_item['we_specialize_title'] ?? '';
         $we_specialize_link = $we_specialize_here_item['we_specialize_link'] ?? '';
        ?>
      <a class="card_main" aria-label="Sage<?php echo $we_specialize_title; ?>" href="<?php echo !empty($we_specialize_link) ? esc_url($we_specialize_link) : '#'; ?>">
          <?php if (!empty($we_specialize_image['url'])): ?>
        <img src="<?php echo $we_specialize_image['url']; ?>" aria-hidden="true" alt="<?php echo $we_specialize_title; ?>" />
        <?php endif; ?>
        <div class="info">
          <div class="left">
               <?php if (!empty($we_specialize_type)): ?>
            <h3><?php echo $we_specialize_type; ?></h3>
            <?php endif; ?>
              <?php if (!empty($we_specialize_title)): ?>
            <p class="small-p"><?php echo $we_specialize_title; ?></p>
            <?php endif; ?>
          </div>
          <div class="icon">
           <svg xmlns="http://www.w3.org/2000/svg" width="60" height="64" viewBox="0 0 60 64" fill="none" aria-hidden="true">
<rect x="1" y="1" width="58" height="61.255" rx="9" stroke="white" stroke-width="2"/>
<path d="M27.5469 41.3099L36.1468 32.0778L27.5469 22.8457" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
          </div>
        </div>
      </a>
      <?php 
      endforeach;
      endif;
      ?>
    </div>
    
    <div class="btn-wpper mobile-btn">
          <?php if (!empty($we_specialize_cta_button['url']) && !empty($we_specialize_cta_button['title'])): ?>
        <a class="animate-btn-main" aria-label="<?php echo esc_html($we_specialize_cta_button['title']); ?>" href="<?php echo esc_url($we_specialize_cta_button['url']); ?>">
          <span class="text"> <?php echo esc_html($we_specialize_cta_button['title']); ?></span>
          <svg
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
        <?php endif; ?>
      </div>
  </div>


</section>


<?php 
$trusted_family_dentist_section = get_field('trusted_family_dentist_section');
$trusted_family_dentist_image = $trusted_family_dentist_section['trusted_family_dentist_image'];
$trusted_family_dentist_heading = $trusted_family_dentist_section['trusted_family_dentist_heading'];
$trusted_family_dentist_content = $trusted_family_dentist_section['trusted_family_dentist_content'];
?>
<section class="family_dentist_sec location_img_common_main">
    <div class="container">
        <div class="wraper">
            <div class="right">
                <?php if (!empty($trusted_family_dentist_heading)): ?>
                <h2><?php echo $trusted_family_dentist_heading; ?></h2>
                <?php endif; ?>
                <?php if (!empty($trusted_family_dentist_content)): ?>
                <?php echo $trusted_family_dentist_content; ?>
                <?php endif; ?>
            </div>

            <div class="right">
                <?php if (!empty($trusted_family_dentist_image['url'])): ?>
                <img src="<?php echo $trusted_family_dentist_image['url']; ?>" alt="<?php echo $trusted_family_dentist_image['alt']; ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<!-- few dental sec start -->
    <?php 
    $insurance_providers_group = get_field('insurance_section_settings');
    $insurance_providers_heading = $insurance_providers_group['heading'];
    $insurance_providers_content = $insurance_providers_group['sub_heading'];
    $content_new = $insurance_providers_group['content'];
    $insurance_providers_link = $insurance_providers_group['insurance_providers_link'];
    $button_label = $insurance_providers_group['button_label'];
    $button_link = $insurance_providers_group['button_link'];
    $form_heading = $insurance_providers_group['form_heading'];
    ?>



<?php if($insurance_providers_heading) : ?>
<section class="few_dental sage-insurenace">

  <div class="container container_main">
    <div class="wrapper">
      <div class="left">
          <?php if (!empty($insurance_providers_heading)): ?>
        <h2 class="h2"><?php echo $insurance_providers_heading; ?></h2>
        <?php endif; ?>
        <?php if (!empty($insurance_providers_content)): ?>
        <p class="small-p"><?php echo $insurance_providers_content; ?></p>
         <?php endif; ?>
        <?php //echo $content_new;?>
		  <?php
if (!empty($content_new)) {

    $content_new = preg_replace(
        '/<p(?:\s+class="[^"]*")?\s*>/i',
        '<p class="small-p">',
        $content_new
    );

    echo $content_new;
}
?>
        <div class="btn-wpper">
         
         <?php if($button_label) : ?>          
          <a class="animate-btn-main" href="<?php echo $button_link; ?>" aria-label="<?php echo $button_label; ?>">
            <span class="text"><?php echo $button_label; ?></span>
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
          <?php endif;?>
        
        </div>
      </div>
      <?php if($button_label) : ?>
      <div class="right">
        <div class="insurance_box">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="101"
            height="94"
            viewBox="0 0 101 94"
            fill="none" aria-hidden="true">
            <mask id="path-1-inside-1_740_635" fill="white">
              <path
                d="M77.0669 68.7221C76.7554 68.722 76.4502 68.635 76.1854 68.471C75.9206 68.307 75.7067 68.0724 75.5679 67.7936C75.429 67.5148 75.3706 67.2028 75.3992 66.8926C75.4278 66.5825 75.5422 66.2864 75.7297 66.0377C79.888 60.5329 82.1281 53.8173 82.1073 46.9185C82.1073 44.7334 81.8828 42.545 81.4404 40.4169C81.3911 40.1997 81.3856 39.9749 81.4242 39.7556C81.4628 39.5363 81.5447 39.3269 81.6652 39.1396C81.7857 38.9523 81.9422 38.7909 82.1258 38.6648C82.3094 38.5387 82.5162 38.4505 82.7343 38.4053C82.9523 38.3601 83.1772 38.3588 83.3958 38.4015C83.6143 38.4442 83.8222 38.53 84.0072 38.6539C84.1922 38.7779 84.3506 38.9375 84.4732 39.1234C84.5959 39.3093 84.6802 39.5177 84.7213 39.7366C85.2106 42.0892 85.4586 44.5055 85.4586 46.9185C85.4586 54.6097 83.0189 61.9223 78.4074 68.0552C78.251 68.2627 78.0485 68.431 77.8158 68.5467C77.5832 68.6625 77.3268 68.7225 77.0669 68.7221ZM17.4805 55.5783C17.0965 55.5768 16.7246 55.444 16.4265 55.202C16.1283 54.96 15.922 54.6233 15.8417 54.2478C15.3372 51.8373 15.0823 49.3812 15.0809 46.9185C15.0809 39.2607 17.4972 31.9783 22.0718 25.8655C22.2036 25.6892 22.3688 25.5406 22.5581 25.4282C22.7473 25.3158 22.9568 25.2418 23.1746 25.2104C23.3925 25.1789 23.6144 25.1907 23.8277 25.2451C24.041 25.2994 24.2414 25.3952 24.4177 25.527C24.594 25.6588 24.7425 25.824 24.8549 26.0133C24.9673 26.2025 25.0414 26.412 25.0728 26.6298C25.1042 26.8477 25.0925 27.0696 25.0381 27.2829C24.9838 27.4962 24.888 27.6967 24.7562 27.8729C20.631 33.3637 18.4106 40.0508 18.4323 46.9185C18.4323 49.1471 18.6635 51.3824 19.1226 53.5574C19.174 53.8016 19.1702 54.0542 19.1115 54.2968C19.0528 54.5393 18.9407 54.7657 18.7833 54.9593C18.626 55.153 18.4273 55.3091 18.2019 55.4162C17.9765 55.5232 17.73 55.5786 17.4805 55.5783ZM55.2968 63.675H45.2428C44.7984 63.675 44.3722 63.4985 44.0579 63.1843C43.7437 62.87 43.5671 62.4438 43.5671 61.9994V53.6211H35.1888C34.7444 53.6211 34.3182 53.4446 34.004 53.1303C33.6897 52.8161 33.5132 52.3898 33.5132 51.9454V41.8915C33.5132 41.4471 33.6897 41.0209 34.004 40.7066C34.3182 40.3924 34.7444 40.2158 35.1888 40.2158H43.5671V31.8375C43.5671 31.3931 43.7437 30.9669 44.0579 30.6527C44.3722 30.3384 44.7984 30.1619 45.2428 30.1619H55.2968C55.7412 30.1619 56.1674 30.3384 56.4816 30.6527C56.7959 30.9669 56.9724 31.3931 56.9724 31.8375V40.2158H65.3507C65.7951 40.2158 66.2213 40.3924 66.5356 40.7066C66.8498 41.0209 67.0264 41.4471 67.0264 41.8915V51.9454C67.0264 52.3898 66.8498 52.8161 66.5356 53.1303C66.2213 53.4446 65.7951 53.6211 65.3507 53.6211H56.9724V61.9994C56.9724 62.4438 56.7959 62.87 56.4816 63.1843C56.1674 63.4985 55.7412 63.675 55.2968 63.675ZM46.9185 60.3237H53.6211V51.9454C53.6211 51.501 53.7976 51.0748 54.1119 50.7606C54.4261 50.4463 54.8523 50.2698 55.2968 50.2698H63.675V43.5671H55.2968C54.8523 43.5671 54.4261 43.3906 54.1119 43.0764C53.7976 42.7621 53.6211 42.3359 53.6211 41.8915V33.5132H46.9185V41.8915C46.9185 42.3359 46.7419 42.7621 46.4277 43.0764C46.1134 43.3906 45.6872 43.5671 45.2428 43.5671H36.8645V50.2698H45.2428C45.6872 50.2698 46.1134 50.4463 46.4277 50.7606C46.7419 51.0748 46.9185 51.501 46.9185 51.9454V60.3237ZM57.445 93.8369H39.8807C36.59 93.8331 33.3421 93.091 30.3764 91.6653L18.6367 85.9613C15.669 84.5266 12.4152 83.7819 9.11894 83.783H1.67566C1.23125 83.783 0.805036 83.6064 0.490789 83.2922C0.176542 82.9779 0 82.5517 0 82.1073C0 81.6629 0.176542 81.2367 0.490789 80.9224C0.805036 80.6082 1.23125 80.4316 1.67566 80.4316H9.11894C12.926 80.4316 16.6192 81.2762 20.0945 82.9451L31.8308 88.6457C34.3433 89.8516 37.0938 90.4802 39.8807 90.4856H57.1098L71.745 84.4465C71.745 84.3058 71.9427 83.0088 71.2993 81.9062C70.3174 80.2172 68.0485 80.1635 66.3293 80.4149C63.8326 80.8003 61.7682 81.494 59.9484 82.1073L59.258 82.3385C58.8381 82.4718 58.3825 82.4343 57.99 82.2342C57.5975 82.0341 57.2996 81.6874 57.1608 81.2693C57.022 80.8511 57.0535 80.3951 57.2484 80C57.4434 79.6049 57.7861 79.3024 58.2023 79.1581L58.8793 78.9336C60.8298 78.2767 63.0383 77.5328 65.8333 77.1038C72.7437 76.0984 74.4697 80.4149 74.8416 81.7588C75.4549 83.974 74.9455 86.7455 73.0319 87.5465L58.0817 93.7163C57.8786 93.7949 57.6628 93.8358 57.445 93.8369ZM35.6413 69.9655C35.3218 69.9655 35.0089 69.8744 34.7394 69.7029C34.4699 69.5313 34.255 69.2864 34.1198 68.9969C30.8355 61.929 22.303 60.9169 15.959 63.5477C15.7548 63.6316 15.5363 63.6749 15.3155 63.675H1.67566C1.23125 63.675 0.805036 63.4985 0.490789 63.1843C0.176542 62.87 0 62.4438 0 61.9994C0 61.555 0.176542 61.1288 0.490789 60.8145C0.805036 60.5003 1.23125 60.3237 1.67566 60.3237H14.9904C24.0625 56.7211 33.5433 59.8143 37.1628 67.586C37.28 67.8415 37.3313 68.1223 37.3118 68.4027C37.2924 68.6831 37.2028 68.9542 37.0514 69.191C36.9 69.4278 36.6915 69.6228 36.4451 69.7581C36.1988 69.8934 35.9224 69.9647 35.6413 69.9655Z" />
              <path
                d="M51.5232 85.8708C51.3036 85.8704 51.0861 85.8271 50.8831 85.7435L31.6934 77.7774C31.4901 77.6929 31.3054 77.5692 31.1499 77.4133C30.9944 77.2574 30.8711 77.0724 30.7871 76.8689C30.703 76.6654 30.6599 76.4473 30.6602 76.2271C30.6604 76.0069 30.7041 75.789 30.7886 75.5856C30.8731 75.3823 30.9968 75.1976 31.1527 75.0421C31.3085 74.8866 31.4935 74.7633 31.697 74.6793C31.9006 74.5953 32.1186 74.5521 32.3388 74.5524C32.559 74.5527 32.777 74.5963 32.9803 74.6808L50.4843 81.9464C51.2182 78.4912 49.3281 75.8035 44.8373 73.9435L34.9744 69.8482C34.5637 69.6775 34.2377 69.3507 34.068 68.9397C33.8983 68.5287 33.8988 68.0671 34.0695 67.6564C34.2402 67.2458 34.5669 66.9198 34.978 66.7501C35.389 66.5804 35.8506 66.5809 36.2613 66.7516L46.1208 70.8469C53.0279 73.7089 55.5615 78.8063 53.0715 84.8286C52.9877 85.0325 52.8643 85.2178 52.7084 85.3737C52.5525 85.5296 52.3672 85.653 52.1633 85.7368C51.9616 85.8257 51.7436 85.8713 51.5232 85.8708ZM32.7457 16.8873C27.4741 16.8873 26.033 13.288 25.6979 12.0815C25.0846 9.86628 25.594 7.09474 27.5076 6.29378L42.4579 0.123999C42.6603 0.042712 42.8764 0.000633207 43.0946 0H60.6555C63.9298 0 67.1269 0.730587 70.1599 2.17165L81.8995 7.8756C84.9124 9.32002 88.1196 10.054 91.4206 10.054H98.8639C99.3083 10.054 99.7345 10.2305 100.049 10.5447C100.363 10.859 100.54 11.2852 100.54 11.7296C100.54 12.174 100.363 12.6002 100.049 12.9145C99.7345 13.2287 99.3083 13.4053 98.8639 13.4053H91.4206C87.6192 13.4072 83.8668 12.5478 80.445 10.8918L68.7087 5.19454C66.197 3.98599 63.4462 3.35613 60.6589 3.35132H43.4297L28.7912 9.39039C28.7912 9.53115 28.5934 10.8281 29.2369 11.9307C30.2222 13.6198 32.4843 13.6734 34.2069 13.422C36.7036 13.0366 38.7681 12.3429 40.5878 11.7296L41.2782 11.4984C41.4879 11.4257 41.7099 11.3954 41.9314 11.4092C42.1528 11.423 42.3694 11.4807 42.5684 11.5789C42.7674 11.6771 42.9449 11.8138 43.0906 11.9811C43.2364 12.1485 43.3474 12.3431 43.4173 12.5537C43.4872 12.7643 43.5146 12.9867 43.4979 13.208C43.4811 13.4293 43.4206 13.645 43.3198 13.8427C43.219 14.0404 43.08 14.2161 42.9107 14.3597C42.7414 14.5032 42.5454 14.6117 42.3339 14.6788L41.6569 14.9033C39.7064 15.5602 37.4979 16.3042 34.7029 16.7331C34.0553 16.8338 33.4011 16.8853 32.7457 16.8873ZM77.9483 35.0045C71.6143 35.0045 65.9774 31.8409 63.3768 26.2509C63.2089 25.8504 63.2027 25.4005 63.3595 24.9955C63.5162 24.5906 63.8238 24.2621 64.2176 24.0791C64.6114 23.8961 65.0607 23.8728 65.4714 24.014C65.882 24.1553 66.2219 24.4501 66.4198 24.8366C69.7007 31.9012 78.2298 32.9099 84.5806 30.2859C84.7854 30.2046 85.0037 30.1625 85.224 30.1619H98.8639C99.3083 30.1619 99.7345 30.3384 100.049 30.6527C100.363 30.9669 100.54 31.3931 100.54 31.8375C100.54 32.2819 100.363 32.7081 100.049 33.0224C99.7345 33.3366 99.3083 33.5132 98.8639 33.5132H85.5491C83.0021 34.5219 80.4216 35.0045 77.9483 35.0045Z" />
              <path
                d="M64.9217 27.2127C64.701 27.2129 64.4823 27.1696 64.2783 27.0854L54.4187 22.99C47.5116 20.128 44.978 15.0307 47.4681 9.00835C47.551 8.80378 47.6739 8.61774 47.8294 8.46106C47.9849 8.30438 48.17 8.18017 48.3739 8.09567C48.5779 8.01116 48.7966 7.96804 49.0173 7.9688C49.2381 7.96957 49.4565 8.01421 49.6598 8.10014L68.8495 16.0662C69.0528 16.1507 69.2375 16.2744 69.393 16.4303C69.5485 16.5862 69.6718 16.7712 69.7558 16.9747C69.8399 17.1782 69.883 17.3963 69.8827 17.6165C69.8825 17.8367 69.8388 18.0547 69.7543 18.258C69.6698 18.4613 69.5461 18.646 69.3902 18.8015C69.2344 18.957 69.0494 19.0803 68.8459 19.1643C68.6423 19.2484 68.4243 19.2915 68.2041 19.2912C67.9839 19.291 67.7659 19.2473 67.5626 19.1628L50.0586 11.8972C49.3247 15.3524 51.2148 18.0401 55.7056 19.9001L65.5685 23.9954C65.772 24.0798 65.9567 24.2035 66.1123 24.3593C66.2679 24.5152 66.3913 24.7002 66.4753 24.9038C66.5593 25.1073 66.6024 25.3254 66.6021 25.5457C66.6018 25.7659 66.558 25.9839 66.4734 26.1872C66.3435 26.4912 66.1273 26.7505 65.8514 26.9328C65.5756 27.1151 65.2524 27.2124 64.9217 27.2127ZM72.1036 73.8463C71.7725 73.8462 71.4487 73.748 71.1733 73.5641C70.898 73.3802 70.6832 73.1188 70.5563 72.8129C70.4294 72.5071 70.3959 72.1704 70.4601 71.8456C70.5244 71.5207 70.6834 71.2222 70.9172 70.9876C71.5741 70.3341 72.7504 70.2168 73.4039 70.8703C74.0574 71.5238 74.1747 72.4689 73.5212 73.1224L73.2866 73.357C73.1313 73.5124 72.9469 73.6356 72.7439 73.7196C72.5409 73.8036 72.3233 73.8466 72.1036 73.8463ZM28.5365 23.5765C28.2041 23.5765 27.8792 23.4776 27.6032 23.2924C27.3272 23.1072 27.1125 22.8441 26.9864 22.5366C26.8603 22.2291 26.8285 21.891 26.8951 21.5653C26.9616 21.2397 27.1235 20.9412 27.3602 20.7078L27.5981 20.4732C27.7539 20.3146 27.9397 20.1887 28.1446 20.1026C28.3496 20.0166 28.5696 19.9721 28.7919 19.9719C29.0142 19.9717 29.2343 20.0158 29.4394 20.1015C29.6445 20.1872 29.8305 20.3128 29.9866 20.4711C30.1426 20.6294 30.2657 20.8172 30.3485 21.0235C30.4312 21.2298 30.4722 21.4505 30.4688 21.6727C30.4655 21.895 30.418 22.1144 30.329 22.3181C30.2401 22.5218 30.1115 22.7058 29.9507 22.8593L29.7128 23.0939C29.3999 23.404 28.977 23.5775 28.5365 23.5765Z" />
            </mask>
            <path
              d="M77.0669 68.7221C76.7554 68.722 76.4502 68.635 76.1854 68.471C75.9206 68.307 75.7067 68.0724 75.5679 67.7936C75.429 67.5148 75.3706 67.2028 75.3992 66.8926C75.4278 66.5825 75.5422 66.2864 75.7297 66.0377C79.888 60.5329 82.1281 53.8173 82.1073 46.9185C82.1073 44.7334 81.8828 42.545 81.4404 40.4169C81.3911 40.1997 81.3856 39.9749 81.4242 39.7556C81.4628 39.5363 81.5447 39.3269 81.6652 39.1396C81.7857 38.9523 81.9422 38.7909 82.1258 38.6648C82.3094 38.5387 82.5162 38.4505 82.7343 38.4053C82.9523 38.3601 83.1772 38.3588 83.3958 38.4015C83.6143 38.4442 83.8222 38.53 84.0072 38.6539C84.1922 38.7779 84.3506 38.9375 84.4732 39.1234C84.5959 39.3093 84.6802 39.5177 84.7213 39.7366C85.2106 42.0892 85.4586 44.5055 85.4586 46.9185C85.4586 54.6097 83.0189 61.9223 78.4074 68.0552C78.251 68.2627 78.0485 68.431 77.8158 68.5467C77.5832 68.6625 77.3268 68.7225 77.0669 68.7221ZM17.4805 55.5783C17.0965 55.5768 16.7246 55.444 16.4265 55.202C16.1283 54.96 15.922 54.6233 15.8417 54.2478C15.3372 51.8373 15.0823 49.3812 15.0809 46.9185C15.0809 39.2607 17.4972 31.9783 22.0718 25.8655C22.2036 25.6892 22.3688 25.5406 22.5581 25.4282C22.7473 25.3158 22.9568 25.2418 23.1746 25.2104C23.3925 25.1789 23.6144 25.1907 23.8277 25.2451C24.041 25.2994 24.2414 25.3952 24.4177 25.527C24.594 25.6588 24.7425 25.824 24.8549 26.0133C24.9673 26.2025 25.0414 26.412 25.0728 26.6298C25.1042 26.8477 25.0925 27.0696 25.0381 27.2829C24.9838 27.4962 24.888 27.6967 24.7562 27.8729C20.631 33.3637 18.4106 40.0508 18.4323 46.9185C18.4323 49.1471 18.6635 51.3824 19.1226 53.5574C19.174 53.8016 19.1702 54.0542 19.1115 54.2968C19.0528 54.5393 18.9407 54.7657 18.7833 54.9593C18.626 55.153 18.4273 55.3091 18.2019 55.4162C17.9765 55.5232 17.73 55.5786 17.4805 55.5783ZM55.2968 63.675H45.2428C44.7984 63.675 44.3722 63.4985 44.0579 63.1843C43.7437 62.87 43.5671 62.4438 43.5671 61.9994V53.6211H35.1888C34.7444 53.6211 34.3182 53.4446 34.004 53.1303C33.6897 52.8161 33.5132 52.3898 33.5132 51.9454V41.8915C33.5132 41.4471 33.6897 41.0209 34.004 40.7066C34.3182 40.3924 34.7444 40.2158 35.1888 40.2158H43.5671V31.8375C43.5671 31.3931 43.7437 30.9669 44.0579 30.6527C44.3722 30.3384 44.7984 30.1619 45.2428 30.1619H55.2968C55.7412 30.1619 56.1674 30.3384 56.4816 30.6527C56.7959 30.9669 56.9724 31.3931 56.9724 31.8375V40.2158H65.3507C65.7951 40.2158 66.2213 40.3924 66.5356 40.7066C66.8498 41.0209 67.0264 41.4471 67.0264 41.8915V51.9454C67.0264 52.3898 66.8498 52.8161 66.5356 53.1303C66.2213 53.4446 65.7951 53.6211 65.3507 53.6211H56.9724V61.9994C56.9724 62.4438 56.7959 62.87 56.4816 63.1843C56.1674 63.4985 55.7412 63.675 55.2968 63.675ZM46.9185 60.3237H53.6211V51.9454C53.6211 51.501 53.7976 51.0748 54.1119 50.7606C54.4261 50.4463 54.8523 50.2698 55.2968 50.2698H63.675V43.5671H55.2968C54.8523 43.5671 54.4261 43.3906 54.1119 43.0764C53.7976 42.7621 53.6211 42.3359 53.6211 41.8915V33.5132H46.9185V41.8915C46.9185 42.3359 46.7419 42.7621 46.4277 43.0764C46.1134 43.3906 45.6872 43.5671 45.2428 43.5671H36.8645V50.2698H45.2428C45.6872 50.2698 46.1134 50.4463 46.4277 50.7606C46.7419 51.0748 46.9185 51.501 46.9185 51.9454V60.3237ZM57.445 93.8369H39.8807C36.59 93.8331 33.3421 93.091 30.3764 91.6653L18.6367 85.9613C15.669 84.5266 12.4152 83.7819 9.11894 83.783H1.67566C1.23125 83.783 0.805036 83.6064 0.490789 83.2922C0.176542 82.9779 0 82.5517 0 82.1073C0 81.6629 0.176542 81.2367 0.490789 80.9224C0.805036 80.6082 1.23125 80.4316 1.67566 80.4316H9.11894C12.926 80.4316 16.6192 81.2762 20.0945 82.9451L31.8308 88.6457C34.3433 89.8516 37.0938 90.4802 39.8807 90.4856H57.1098L71.745 84.4465C71.745 84.3058 71.9427 83.0088 71.2993 81.9062C70.3174 80.2172 68.0485 80.1635 66.3293 80.4149C63.8326 80.8003 61.7682 81.494 59.9484 82.1073L59.258 82.3385C58.8381 82.4718 58.3825 82.4343 57.99 82.2342C57.5975 82.0341 57.2996 81.6874 57.1608 81.2693C57.022 80.8511 57.0535 80.3951 57.2484 80C57.4434 79.6049 57.7861 79.3024 58.2023 79.1581L58.8793 78.9336C60.8298 78.2767 63.0383 77.5328 65.8333 77.1038C72.7437 76.0984 74.4697 80.4149 74.8416 81.7588C75.4549 83.974 74.9455 86.7455 73.0319 87.5465L58.0817 93.7163C57.8786 93.7949 57.6628 93.8358 57.445 93.8369ZM35.6413 69.9655C35.3218 69.9655 35.0089 69.8744 34.7394 69.7029C34.4699 69.5313 34.255 69.2864 34.1198 68.9969C30.8355 61.929 22.303 60.9169 15.959 63.5477C15.7548 63.6316 15.5363 63.6749 15.3155 63.675H1.67566C1.23125 63.675 0.805036 63.4985 0.490789 63.1843C0.176542 62.87 0 62.4438 0 61.9994C0 61.555 0.176542 61.1288 0.490789 60.8145C0.805036 60.5003 1.23125 60.3237 1.67566 60.3237H14.9904C24.0625 56.7211 33.5433 59.8143 37.1628 67.586C37.28 67.8415 37.3313 68.1223 37.3118 68.4027C37.2924 68.6831 37.2028 68.9542 37.0514 69.191C36.9 69.4278 36.6915 69.6228 36.4451 69.7581C36.1988 69.8934 35.9224 69.9647 35.6413 69.9655Z"
              fill="#257CE1" />
            <path
              d="M51.5232 85.8708C51.3036 85.8704 51.0861 85.8271 50.8831 85.7435L31.6934 77.7774C31.4901 77.6929 31.3054 77.5692 31.1499 77.4133C30.9944 77.2574 30.8711 77.0724 30.7871 76.8689C30.703 76.6654 30.6599 76.4473 30.6602 76.2271C30.6604 76.0069 30.7041 75.789 30.7886 75.5856C30.8731 75.3823 30.9968 75.1976 31.1527 75.0421C31.3085 74.8866 31.4935 74.7633 31.697 74.6793C31.9006 74.5953 32.1186 74.5521 32.3388 74.5524C32.559 74.5527 32.777 74.5963 32.9803 74.6808L50.4843 81.9464C51.2182 78.4912 49.3281 75.8035 44.8373 73.9435L34.9744 69.8482C34.5637 69.6775 34.2377 69.3507 34.068 68.9397C33.8983 68.5287 33.8988 68.0671 34.0695 67.6564C34.2402 67.2458 34.5669 66.9198 34.978 66.7501C35.389 66.5804 35.8506 66.5809 36.2613 66.7516L46.1208 70.8469C53.0279 73.7089 55.5615 78.8063 53.0715 84.8286C52.9877 85.0325 52.8643 85.2178 52.7084 85.3737C52.5525 85.5296 52.3672 85.653 52.1633 85.7368C51.9616 85.8257 51.7436 85.8713 51.5232 85.8708ZM32.7457 16.8873C27.4741 16.8873 26.033 13.288 25.6979 12.0815C25.0846 9.86628 25.594 7.09474 27.5076 6.29378L42.4579 0.123999C42.6603 0.042712 42.8764 0.000633207 43.0946 0H60.6555C63.9298 0 67.1269 0.730587 70.1599 2.17165L81.8995 7.8756C84.9124 9.32002 88.1196 10.054 91.4206 10.054H98.8639C99.3083 10.054 99.7345 10.2305 100.049 10.5447C100.363 10.859 100.54 11.2852 100.54 11.7296C100.54 12.174 100.363 12.6002 100.049 12.9145C99.7345 13.2287 99.3083 13.4053 98.8639 13.4053H91.4206C87.6192 13.4072 83.8668 12.5478 80.445 10.8918L68.7087 5.19454C66.197 3.98599 63.4462 3.35613 60.6589 3.35132H43.4297L28.7912 9.39039C28.7912 9.53115 28.5934 10.8281 29.2369 11.9307C30.2222 13.6198 32.4843 13.6734 34.2069 13.422C36.7036 13.0366 38.7681 12.3429 40.5878 11.7296L41.2782 11.4984C41.4879 11.4257 41.7099 11.3954 41.9314 11.4092C42.1528 11.423 42.3694 11.4807 42.5684 11.5789C42.7674 11.6771 42.9449 11.8138 43.0906 11.9811C43.2364 12.1485 43.3474 12.3431 43.4173 12.5537C43.4872 12.7643 43.5146 12.9867 43.4979 13.208C43.4811 13.4293 43.4206 13.645 43.3198 13.8427C43.219 14.0404 43.08 14.2161 42.9107 14.3597C42.7414 14.5032 42.5454 14.6117 42.3339 14.6788L41.6569 14.9033C39.7064 15.5602 37.4979 16.3042 34.7029 16.7331C34.0553 16.8338 33.4011 16.8853 32.7457 16.8873ZM77.9483 35.0045C71.6143 35.0045 65.9774 31.8409 63.3768 26.2509C63.2089 25.8504 63.2027 25.4005 63.3595 24.9955C63.5162 24.5906 63.8238 24.2621 64.2176 24.0791C64.6114 23.8961 65.0607 23.8728 65.4714 24.014C65.882 24.1553 66.2219 24.4501 66.4198 24.8366C69.7007 31.9012 78.2298 32.9099 84.5806 30.2859C84.7854 30.2046 85.0037 30.1625 85.224 30.1619H98.8639C99.3083 30.1619 99.7345 30.3384 100.049 30.6527C100.363 30.9669 100.54 31.3931 100.54 31.8375C100.54 32.2819 100.363 32.7081 100.049 33.0224C99.7345 33.3366 99.3083 33.5132 98.8639 33.5132H85.5491C83.0021 34.5219 80.4216 35.0045 77.9483 35.0045Z"
              fill="#257CE1" />
            <path
              d="M64.9217 27.2127C64.701 27.2129 64.4823 27.1696 64.2783 27.0854L54.4187 22.99C47.5116 20.128 44.978 15.0307 47.4681 9.00835C47.551 8.80378 47.6739 8.61774 47.8294 8.46106C47.9849 8.30438 48.17 8.18017 48.3739 8.09567C48.5779 8.01116 48.7966 7.96804 49.0173 7.9688C49.2381 7.96957 49.4565 8.01421 49.6598 8.10014L68.8495 16.0662C69.0528 16.1507 69.2375 16.2744 69.393 16.4303C69.5485 16.5862 69.6718 16.7712 69.7558 16.9747C69.8399 17.1782 69.883 17.3963 69.8827 17.6165C69.8825 17.8367 69.8388 18.0547 69.7543 18.258C69.6698 18.4613 69.5461 18.646 69.3902 18.8015C69.2344 18.957 69.0494 19.0803 68.8459 19.1643C68.6423 19.2484 68.4243 19.2915 68.2041 19.2912C67.9839 19.291 67.7659 19.2473 67.5626 19.1628L50.0586 11.8972C49.3247 15.3524 51.2148 18.0401 55.7056 19.9001L65.5685 23.9954C65.772 24.0798 65.9567 24.2035 66.1123 24.3593C66.2679 24.5152 66.3913 24.7002 66.4753 24.9038C66.5593 25.1073 66.6024 25.3254 66.6021 25.5457C66.6018 25.7659 66.558 25.9839 66.4734 26.1872C66.3435 26.4912 66.1273 26.7505 65.8514 26.9328C65.5756 27.1151 65.2524 27.2124 64.9217 27.2127ZM72.1036 73.8463C71.7725 73.8462 71.4487 73.748 71.1733 73.5641C70.898 73.3802 70.6832 73.1188 70.5563 72.8129C70.4294 72.5071 70.3959 72.1704 70.4601 71.8456C70.5244 71.5207 70.6834 71.2222 70.9172 70.9876C71.5741 70.3341 72.7504 70.2168 73.4039 70.8703C74.0574 71.5238 74.1747 72.4689 73.5212 73.1224L73.2866 73.357C73.1313 73.5124 72.9469 73.6356 72.7439 73.7196C72.5409 73.8036 72.3233 73.8466 72.1036 73.8463ZM28.5365 23.5765C28.2041 23.5765 27.8792 23.4776 27.6032 23.2924C27.3272 23.1072 27.1125 22.8441 26.9864 22.5366C26.8603 22.2291 26.8285 21.891 26.8951 21.5653C26.9616 21.2397 27.1235 20.9412 27.3602 20.7078L27.5981 20.4732C27.7539 20.3146 27.9397 20.1887 28.1446 20.1026C28.3496 20.0166 28.5696 19.9721 28.7919 19.9719C29.0142 19.9717 29.2343 20.0158 29.4394 20.1015C29.6445 20.1872 29.8305 20.3128 29.9866 20.4711C30.1426 20.6294 30.2657 20.8172 30.3485 21.0235C30.4312 21.2298 30.4722 21.4505 30.4688 21.6727C30.4655 21.895 30.418 22.1144 30.329 22.3181C30.2401 22.5218 30.1115 22.7058 29.9507 22.8593L29.7128 23.0939C29.3999 23.404 28.977 23.5775 28.5365 23.5765Z"
              fill="#257CE1" />
            <path
              d="M77.0669 68.7221C76.7554 68.722 76.4502 68.635 76.1854 68.471C75.9206 68.307 75.7067 68.0724 75.5679 67.7936C75.429 67.5148 75.3706 67.2028 75.3992 66.8926C75.4278 66.5825 75.5422 66.2864 75.7297 66.0377C79.888 60.5329 82.1281 53.8173 82.1073 46.9185C82.1073 44.7334 81.8828 42.545 81.4404 40.4169C81.3911 40.1997 81.3856 39.9749 81.4242 39.7556C81.4628 39.5363 81.5447 39.3269 81.6652 39.1396C81.7857 38.9523 81.9422 38.7909 82.1258 38.6648C82.3094 38.5387 82.5162 38.4505 82.7343 38.4053C82.9523 38.3601 83.1772 38.3588 83.3958 38.4015C83.6143 38.4442 83.8222 38.53 84.0072 38.6539C84.1922 38.7779 84.3506 38.9375 84.4732 39.1234C84.5959 39.3093 84.6802 39.5177 84.7213 39.7366C85.2106 42.0892 85.4586 44.5055 85.4586 46.9185C85.4586 54.6097 83.0189 61.9223 78.4074 68.0552C78.251 68.2627 78.0485 68.431 77.8158 68.5467C77.5832 68.6625 77.3268 68.7225 77.0669 68.7221ZM17.4805 55.5783C17.0965 55.5768 16.7246 55.444 16.4265 55.202C16.1283 54.96 15.922 54.6233 15.8417 54.2478C15.3372 51.8373 15.0823 49.3812 15.0809 46.9185C15.0809 39.2607 17.4972 31.9783 22.0718 25.8655C22.2036 25.6892 22.3688 25.5406 22.5581 25.4282C22.7473 25.3158 22.9568 25.2418 23.1746 25.2104C23.3925 25.1789 23.6144 25.1907 23.8277 25.2451C24.041 25.2994 24.2414 25.3952 24.4177 25.527C24.594 25.6588 24.7425 25.824 24.8549 26.0133C24.9673 26.2025 25.0414 26.412 25.0728 26.6298C25.1042 26.8477 25.0925 27.0696 25.0381 27.2829C24.9838 27.4962 24.888 27.6967 24.7562 27.8729C20.631 33.3637 18.4106 40.0508 18.4323 46.9185C18.4323 49.1471 18.6635 51.3824 19.1226 53.5574C19.174 53.8016 19.1702 54.0542 19.1115 54.2968C19.0528 54.5393 18.9407 54.7657 18.7833 54.9593C18.626 55.153 18.4273 55.3091 18.2019 55.4162C17.9765 55.5232 17.73 55.5786 17.4805 55.5783ZM55.2968 63.675H45.2428C44.7984 63.675 44.3722 63.4985 44.0579 63.1843C43.7437 62.87 43.5671 62.4438 43.5671 61.9994V53.6211H35.1888C34.7444 53.6211 34.3182 53.4446 34.004 53.1303C33.6897 52.8161 33.5132 52.3898 33.5132 51.9454V41.8915C33.5132 41.4471 33.6897 41.0209 34.004 40.7066C34.3182 40.3924 34.7444 40.2158 35.1888 40.2158H43.5671V31.8375C43.5671 31.3931 43.7437 30.9669 44.0579 30.6527C44.3722 30.3384 44.7984 30.1619 45.2428 30.1619H55.2968C55.7412 30.1619 56.1674 30.3384 56.4816 30.6527C56.7959 30.9669 56.9724 31.3931 56.9724 31.8375V40.2158H65.3507C65.7951 40.2158 66.2213 40.3924 66.5356 40.7066C66.8498 41.0209 67.0264 41.4471 67.0264 41.8915V51.9454C67.0264 52.3898 66.8498 52.8161 66.5356 53.1303C66.2213 53.4446 65.7951 53.6211 65.3507 53.6211H56.9724V61.9994C56.9724 62.4438 56.7959 62.87 56.4816 63.1843C56.1674 63.4985 55.7412 63.675 55.2968 63.675ZM46.9185 60.3237H53.6211V51.9454C53.6211 51.501 53.7976 51.0748 54.1119 50.7606C54.4261 50.4463 54.8523 50.2698 55.2968 50.2698H63.675V43.5671H55.2968C54.8523 43.5671 54.4261 43.3906 54.1119 43.0764C53.7976 42.7621 53.6211 42.3359 53.6211 41.8915V33.5132H46.9185V41.8915C46.9185 42.3359 46.7419 42.7621 46.4277 43.0764C46.1134 43.3906 45.6872 43.5671 45.2428 43.5671H36.8645V50.2698H45.2428C45.6872 50.2698 46.1134 50.4463 46.4277 50.7606C46.7419 51.0748 46.9185 51.501 46.9185 51.9454V60.3237ZM57.445 93.8369H39.8807C36.59 93.8331 33.3421 93.091 30.3764 91.6653L18.6367 85.9613C15.669 84.5266 12.4152 83.7819 9.11894 83.783H1.67566C1.23125 83.783 0.805036 83.6064 0.490789 83.2922C0.176542 82.9779 0 82.5517 0 82.1073C0 81.6629 0.176542 81.2367 0.490789 80.9224C0.805036 80.6082 1.23125 80.4316 1.67566 80.4316H9.11894C12.926 80.4316 16.6192 81.2762 20.0945 82.9451L31.8308 88.6457C34.3433 89.8516 37.0938 90.4802 39.8807 90.4856H57.1098L71.745 84.4465C71.745 84.3058 71.9427 83.0088 71.2993 81.9062C70.3174 80.2172 68.0485 80.1635 66.3293 80.4149C63.8326 80.8003 61.7682 81.494 59.9484 82.1073L59.258 82.3385C58.8381 82.4718 58.3825 82.4343 57.99 82.2342C57.5975 82.0341 57.2996 81.6874 57.1608 81.2693C57.022 80.8511 57.0535 80.3951 57.2484 80C57.4434 79.6049 57.7861 79.3024 58.2023 79.1581L58.8793 78.9336C60.8298 78.2767 63.0383 77.5328 65.8333 77.1038C72.7437 76.0984 74.4697 80.4149 74.8416 81.7588C75.4549 83.974 74.9455 86.7455 73.0319 87.5465L58.0817 93.7163C57.8786 93.7949 57.6628 93.8358 57.445 93.8369ZM35.6413 69.9655C35.3218 69.9655 35.0089 69.8744 34.7394 69.7029C34.4699 69.5313 34.255 69.2864 34.1198 68.9969C30.8355 61.929 22.303 60.9169 15.959 63.5477C15.7548 63.6316 15.5363 63.6749 15.3155 63.675H1.67566C1.23125 63.675 0.805036 63.4985 0.490789 63.1843C0.176542 62.87 0 62.4438 0 61.9994C0 61.555 0.176542 61.1288 0.490789 60.8145C0.805036 60.5003 1.23125 60.3237 1.67566 60.3237H14.9904C24.0625 56.7211 33.5433 59.8143 37.1628 67.586C37.28 67.8415 37.3313 68.1223 37.3118 68.4027C37.2924 68.6831 37.2028 68.9542 37.0514 69.191C36.9 69.4278 36.6915 69.6228 36.4451 69.7581C36.1988 69.8934 35.9224 69.9647 35.6413 69.9655Z"
              stroke="white"
              stroke-width="1.4"
              mask="url(#path-1-inside-1_740_635)" />
            <path
              d="M51.5232 85.8708C51.3036 85.8704 51.0861 85.8271 50.8831 85.7435L31.6934 77.7774C31.4901 77.6929 31.3054 77.5692 31.1499 77.4133C30.9944 77.2574 30.8711 77.0724 30.7871 76.8689C30.703 76.6654 30.6599 76.4473 30.6602 76.2271C30.6604 76.0069 30.7041 75.789 30.7886 75.5856C30.8731 75.3823 30.9968 75.1976 31.1527 75.0421C31.3085 74.8866 31.4935 74.7633 31.697 74.6793C31.9006 74.5953 32.1186 74.5521 32.3388 74.5524C32.559 74.5527 32.777 74.5963 32.9803 74.6808L50.4843 81.9464C51.2182 78.4912 49.3281 75.8035 44.8373 73.9435L34.9744 69.8482C34.5637 69.6775 34.2377 69.3507 34.068 68.9397C33.8983 68.5287 33.8988 68.0671 34.0695 67.6564C34.2402 67.2458 34.5669 66.9198 34.978 66.7501C35.389 66.5804 35.8506 66.5809 36.2613 66.7516L46.1208 70.8469C53.0279 73.7089 55.5615 78.8063 53.0715 84.8286C52.9877 85.0325 52.8643 85.2178 52.7084 85.3737C52.5525 85.5296 52.3672 85.653 52.1633 85.7368C51.9616 85.8257 51.7436 85.8713 51.5232 85.8708ZM32.7457 16.8873C27.4741 16.8873 26.033 13.288 25.6979 12.0815C25.0846 9.86628 25.594 7.09474 27.5076 6.29378L42.4579 0.123999C42.6603 0.042712 42.8764 0.000633207 43.0946 0H60.6555C63.9298 0 67.1269 0.730587 70.1599 2.17165L81.8995 7.8756C84.9124 9.32002 88.1196 10.054 91.4206 10.054H98.8639C99.3083 10.054 99.7345 10.2305 100.049 10.5447C100.363 10.859 100.54 11.2852 100.54 11.7296C100.54 12.174 100.363 12.6002 100.049 12.9145C99.7345 13.2287 99.3083 13.4053 98.8639 13.4053H91.4206C87.6192 13.4072 83.8668 12.5478 80.445 10.8918L68.7087 5.19454C66.197 3.98599 63.4462 3.35613 60.6589 3.35132H43.4297L28.7912 9.39039C28.7912 9.53115 28.5934 10.8281 29.2369 11.9307C30.2222 13.6198 32.4843 13.6734 34.2069 13.422C36.7036 13.0366 38.7681 12.3429 40.5878 11.7296L41.2782 11.4984C41.4879 11.4257 41.7099 11.3954 41.9314 11.4092C42.1528 11.423 42.3694 11.4807 42.5684 11.5789C42.7674 11.6771 42.9449 11.8138 43.0906 11.9811C43.2364 12.1485 43.3474 12.3431 43.4173 12.5537C43.4872 12.7643 43.5146 12.9867 43.4979 13.208C43.4811 13.4293 43.4206 13.645 43.3198 13.8427C43.219 14.0404 43.08 14.2161 42.9107 14.3597C42.7414 14.5032 42.5454 14.6117 42.3339 14.6788L41.6569 14.9033C39.7064 15.5602 37.4979 16.3042 34.7029 16.7331C34.0553 16.8338 33.4011 16.8853 32.7457 16.8873ZM77.9483 35.0045C71.6143 35.0045 65.9774 31.8409 63.3768 26.2509C63.2089 25.8504 63.2027 25.4005 63.3595 24.9955C63.5162 24.5906 63.8238 24.2621 64.2176 24.0791C64.6114 23.8961 65.0607 23.8728 65.4714 24.014C65.882 24.1553 66.2219 24.4501 66.4198 24.8366C69.7007 31.9012 78.2298 32.9099 84.5806 30.2859C84.7854 30.2046 85.0037 30.1625 85.224 30.1619H98.8639C99.3083 30.1619 99.7345 30.3384 100.049 30.6527C100.363 30.9669 100.54 31.3931 100.54 31.8375C100.54 32.2819 100.363 32.7081 100.049 33.0224C99.7345 33.3366 99.3083 33.5132 98.8639 33.5132H85.5491C83.0021 34.5219 80.4216 35.0045 77.9483 35.0045Z"
              stroke="white"
              stroke-width="1.4"
              mask="url(#path-1-inside-1_740_635)" />
            <path
              d="M64.9217 27.2127C64.701 27.2129 64.4823 27.1696 64.2783 27.0854L54.4187 22.99C47.5116 20.128 44.978 15.0307 47.4681 9.00835C47.551 8.80378 47.6739 8.61774 47.8294 8.46106C47.9849 8.30438 48.17 8.18017 48.3739 8.09567C48.5779 8.01116 48.7966 7.96804 49.0173 7.9688C49.2381 7.96957 49.4565 8.01421 49.6598 8.10014L68.8495 16.0662C69.0528 16.1507 69.2375 16.2744 69.393 16.4303C69.5485 16.5862 69.6718 16.7712 69.7558 16.9747C69.8399 17.1782 69.883 17.3963 69.8827 17.6165C69.8825 17.8367 69.8388 18.0547 69.7543 18.258C69.6698 18.4613 69.5461 18.646 69.3902 18.8015C69.2344 18.957 69.0494 19.0803 68.8459 19.1643C68.6423 19.2484 68.4243 19.2915 68.2041 19.2912C67.9839 19.291 67.7659 19.2473 67.5626 19.1628L50.0586 11.8972C49.3247 15.3524 51.2148 18.0401 55.7056 19.9001L65.5685 23.9954C65.772 24.0798 65.9567 24.2035 66.1123 24.3593C66.2679 24.5152 66.3913 24.7002 66.4753 24.9038C66.5593 25.1073 66.6024 25.3254 66.6021 25.5457C66.6018 25.7659 66.558 25.9839 66.4734 26.1872C66.3435 26.4912 66.1273 26.7505 65.8514 26.9328C65.5756 27.1151 65.2524 27.2124 64.9217 27.2127ZM72.1036 73.8463C71.7725 73.8462 71.4487 73.748 71.1733 73.5641C70.898 73.3802 70.6832 73.1188 70.5563 72.8129C70.4294 72.5071 70.3959 72.1704 70.4601 71.8456C70.5244 71.5207 70.6834 71.2222 70.9172 70.9876C71.5741 70.3341 72.7504 70.2168 73.4039 70.8703C74.0574 71.5238 74.1747 72.4689 73.5212 73.1224L73.2866 73.357C73.1313 73.5124 72.9469 73.6356 72.7439 73.7196C72.5409 73.8036 72.3233 73.8466 72.1036 73.8463ZM28.5365 23.5765C28.2041 23.5765 27.8792 23.4776 27.6032 23.2924C27.3272 23.1072 27.1125 22.8441 26.9864 22.5366C26.8603 22.2291 26.8285 21.891 26.8951 21.5653C26.9616 21.2397 27.1235 20.9412 27.3602 20.7078L27.5981 20.4732C27.7539 20.3146 27.9397 20.1887 28.1446 20.1026C28.3496 20.0166 28.5696 19.9721 28.7919 19.9719C29.0142 19.9717 29.2343 20.0158 29.4394 20.1015C29.6445 20.1872 29.8305 20.3128 29.9866 20.4711C30.1426 20.6294 30.2657 20.8172 30.3485 21.0235C30.4312 21.2298 30.4722 21.4505 30.4688 21.6727C30.4655 21.895 30.418 22.1144 30.329 22.3181C30.2401 22.5218 30.1115 22.7058 29.9507 22.8593L29.7128 23.0939C29.3999 23.404 28.977 23.5775 28.5365 23.5765Z"
              stroke="white"
              stroke-width="1.4"
              mask="url(#path-1-inside-1_740_635)" />
          </svg>
          <p class="small-p"><?php echo $form_heading;?></p>


<form id="insurance-search-form" class="search-container">
    <div class="search-container">
        <div class="inner">
            <input type="text" id="insurance-search-input" placeholder="Enter Your Insurance Provider" class="search-input" autocomplete="off">
            <button type="submit" class="search-button" aria-label="insurance search button ">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M19 19L14.66 14.66M17 9C17 13.4183 13.4183 17 9 17C4.58172 17 1 13.4183 1 9C1 4.58172 4.58172 1 9 1C13.4183 1 17 4.58172 17 9Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </button>
        </div>
    </div>
    <p class="search-error" style="display:none;color:red;margin-top:6px;">
        Please enter at least 2 characters to search
    </p>
    
    <!-- Suggestions Dropdown -->
    <div id="insurance-suggestions" class="suggestions-dropdown" style="display:none;">
        <ul id="suggestions-list"></ul>
    </div>
</form>


<div id="search-loading" style="display:none;text-align:center; margin:20px 0;">
    <div class="spinner">
        <img src="<?php echo includes_url('images/spinner.gif'); ?>" aria-hidden="true" alt="<?php echo includes_url('alt'); ?>">
        <span>Searching for insurance providers...</span>
    </div>
</div>

<!-- Result Popup Modal -->
<div id="insurance-result-modal" class="insurance-modal" style="display:none;">
    <div class="insurance-modal-content">
        <span class="insurance-modal-close">&times;</span>
        <div id="insurance-result-content"></div>
        <!--<div class="modal-actions" style="margin-top:20px;">-->
        <!--    <button id="modal-book-btn" class="modal-btn book-btn" style="display:none;">Book Appointment</button>-->
        <!--    <button id="modal-call-btn" class="animate-btn-main" style="color:#fff;font-size:16px;">Call Us Now</button>-->
            <!--<button id="modal-close-btn" class="modal-btn call-btn  modal-btn close-btn">Close</button>-->
        <!--</div>-->
    </div>
</div>

        </div>
       
      </div>
      <?php endif;?>
    </div>
  </div>
</section>
<!-- few dental sec end -->

<!-- logo slider start -->
<section class="slider_sec slide_insurance">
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
        
    <div class="slide" disabled>
      <div class="img">
        <img
          src="<?php echo $our_dental_insurance_image['url']; ?>"  aria-hidden="true"
          alt="<?php echo esc_attr( (!empty($our_dental_insurance_image['alt']) ? $our_dental_insurance_image['alt'] : 'Insurance Logo') . ' ' . $count ); ?>" />
      </div>
    </div>
    <?php
     $count++; 
        endif;
    endforeach;
    endif;
    ?>
  </div>
</section>
<!-- logo slider end -->
<?php endif;?>

<script>
jQuery(document).ready(function($) {
    // Initialize map with same settings as clinic-location-search
    var jacksonvilleMap = L.map('jacksonville-map', {
        zoomControl: true,
        scrollWheelZoom: true,
        touchZoom: true,
        boxZoom: true,
        keyboard: true,
        doubleClickZoom: true,
        zoomSnap: 1,
        zoomDelta: 1,
        minZoom: 6,
        fadeAnimation: false,
        zoomAnimation: false,
        markerZoomAnimation: false
    });

    // Add tile layers - same as clinic-location-search reference
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png?key=cb1_28dq_1_4fc792a081b88c5a0c181943', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(jacksonvilleMap);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_only_labels/{z}/{x}/{y}{r}.png?key=cb1_28dq_1_4fc792a081b88c5a0c181943', {
        maxZoom: 19,
        pane: 'overlayPane'
    }).addTo(jacksonvilleMap);

    // Set view to Jacksonville
    // jacksonvilleMap.setView([30.3322, -81.6556], 10);
    jacksonvilleMap.setView([0, 0], 2);

    $('#jacksonville-map').css('opacity', '0');
    
    // Clinic data from PHP
    var clinics = <?php echo json_encode($clinic_data); ?>;

    var fallbackLocation = <?php echo json_encode(get_the_title()); ?>;
    
    // HSL color generation logic from clinic-location-search reference
    function getClinicColor(clinicId) {
        var hue = (clinicId * 137.508) % 360;
        var saturation = 70;
        var lightness = 55;
        return 'hsl(' + hue.toFixed(1) + ', ' + saturation + '%, ' + lightness + '%)';
    }
    
   function createCustomIcon(color,isEnlarged) {
        var size = isEnlarged ? [32, 42] : [24, 32];
        var anchor = isEnlarged ? [16, 42] : [12, 32];
        var svgSize = isEnlarged ? 'width="32" height="42"' : 'width="24" height="32"';
        var filter = isEnlarged ? 'filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.6));' : 'filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.4));';
        
        return L.divIcon({
            className: 'custom-pin',
            html: '<div style="' + filter + '">' +
                '<svg ' + svgSize + ' viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">' +
                '<path d="M13.8301 7.41504C13.8301 11.4188 9.38847 15.5886 7.89697 16.8764C7.75802 16.9809 7.58889 17.0374 7.41504 17.0374C7.24119 17.0374 7.07206 16.9809 6.93311 16.8764C5.44161 15.5886 1 11.4188 1 7.41504C1 5.71366 1.67587 4.08197 2.87892 2.87892C4.08197 1.67587 5.71366 1 7.41504 1C9.11641 1 10.7481 1.67587 11.9512 2.87892C13.1542 4.08197 13.8301 5.71366 13.8301 7.41504Z" fill="' + color + '" stroke="black" stroke-width="1"/>' +
                '<circle cx="7.4" cy="7.4" r="2.4" fill="white" stroke="black" stroke-width="1"/>' +
                '</svg>' +
                '</div>',
            iconSize: size,
            iconAnchor: anchor,
            popupAnchor: [0, -anchor[1]],
            className: 'custom-marker'
        });
    }
    
    // Store markers for hover interaction
    var clinicMarkers = {};
    
    // Add clinic markers with HSL-based colors
    clinics.forEach(function(clinic) {
        var clinicColor = getClinicColor(clinic.id);
        var normalIcon = createCustomIcon(clinicColor);
        var enlargedIcon = createCustomIcon(clinicColor, true);
        
            // Popup HTML FIRST
    var popupContent = `
<div class="clinic-popup-card new-jacksonville-popup" style="min-width: 400px; max-width: 500px; font-family: inherit;">
<div class="clinic-popup-inner">
<div class="img-set-wrap-clinic" style="display: flex; gap: 15px; margin-bottom: 15px;">
                            <div class="hours-with-location" style="flex: 1;">
                                <div class="clinic-popup-header">
                                <div class="wrap-title" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; gap: 10px;">
                                <a href="${clinic.url}" target="_blank" style="text-decoration: none; color: #002E12; flex: 1;">
                                            <h3 class="clinic-popup-title" style="margin: 0; font-size: 20px; font-weight: 600; color: #002E12; line-height: 1.3;">
                                                ${clinic.title}
                                            </h3>
                                        </a>
        
    </div>
    <div class="clinic-popup-address-row" style="display: flex; align-items: flex-start; gap: 10px; margin-bottom: 15px;">
                                        <div class="clinic-popup-icon-circle" style="width: 24px; height: 24px; min-width: 24px; background: #002E12; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                            <svg width="12" height="15" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg" style="fill: white;">
                                                <path d="M6 0C3.24 0 1 2.24 1 5C1 8.5 6 15 6 15C6 15 11 8.5 11 5C11 2.24 8.76 0 6 0ZM6 7.5C4.62 7.5 3.5 6.38 3.5 5C3.5 3.62 4.62 2.5 6 2.5C7.38 2.5 8.5 3.62 8.5 5C8.5 6.38 7.38 7.5 6 7.5Z" fill="white"/>
                                            </svg>
                                        </div>

        <div class="class="clinic-popup-address-text" style="flex: 1;"">
            
            <!-- Address Line 1 -->
            <a class="clinic-popup-address-link" href="${clinic.map_link || '#'}" target="_blank" style="display: block; font-size: 14px; color: #002E12; text-decoration: none; margin-bottom: 2px; font-weight: 500;">
                ${clinic.address1 || 'Address not available'}
            </a>

            <!-- Address Line 2 -->
            ${clinic.address2 ? `<p>${clinic.address2}</p>` : ''}

            <!-- City, State, ZIP -->
            <p style="margin: 0; font-size: 14px; color: #666;">
                ${clinic.city ? clinic.city + ',' : ''}
                ${clinic.state || ''} ${clinic.zip || ''}
            </p>
</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="img-div-right" style="width: 150px; flex-shrink: 0;">
                                <img src="${clinic.image}"
                                     alt="${clinic.title}" 
                                     class="img-fluid clinic-img" 
                                     style="width: 100%; height: 120px; object-fit: cover; border-radius: 4px; loading="lazy"">
                            </div>
                        </div>

    <div class="clinic-popup-bottom-cta btn-wpper">

        <a class="clinic-popup-book-btn animate-btn-main"
           href="https://mysagedental.com/book-an-appointment"
           data-office-key="${clinic.office_key || ''}"
           target="_blank">
           <span class="text">Book Now</span>
           <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
                  <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                </svg>
        </a>

        <div>
            <a class="main-btn clinic-popup-view-btn"
               href="${clinic.url}"
               target="_blank" style="display: inline-block; padding: 8px 15px; color: #002E12; text-decoration: none; font-size: 14px; font-weight: 500; border: 1px solid #002E12; border-radius: 4px;">
               View Location
            </a>
        </div>
                        </div>
                    </div>
                </div>
`;

    // Create marker ONCE
    var marker = L.marker([clinic.lat, clinic.lng], {icon: normalIcon})
        .bindPopup(popupContent)
        .addTo(jacksonvilleMap);

    // Store marker
    clinicMarkers[clinic.id] = {
        marker: marker,
        normalIcon: normalIcon,
        enlargedIcon: enlargedIcon
    };
    });
    
    // Add hover functionality to clinic buttons
    jQuery(document).ready(function($) {
        $('.clinic-location-btn').hover(
            function() {
                var clinicId = $(this).data('clinic-id');
                if (clinicMarkers[clinicId]) {
                    clinicMarkers[clinicId].marker.setIcon(clinicMarkers[clinicId].enlargedIcon);
                }
            },
            function() {
                var clinicId = $(this).data('clinic-id');
                if (clinicMarkers[clinicId]) {
                    clinicMarkers[clinicId].marker.setIcon(clinicMarkers[clinicId].normalIcon);
                }
            }
        );
    });
    
    
    // Dynamic radius calculation to fit all locations (minimum 20 miles) - only display when there are clinics
    
    if (clinics.length > 0) {
        // var circleCenter = [30.262536, -81.5609439];
        
        // Calculate the centroid of all clinic locations 
        var latSum = 0;
        var lngSum = 0;
        clinics.forEach(function(clinic) {
            latSum += clinic.lat;
            lngSum += clinic.lng;
        });
        var circleCenter = [latSum / clinics.length, lngSum / clinics.length];

        
        var maxDistance = 0;
        
        clinics.forEach(function(clinic) {
            var clinicLatLng = L.latLng(clinic.lat, clinic.lng);
            var dist = L.latLng(circleCenter).distanceTo(clinicLatLng);
            if (dist > maxDistance) {
                maxDistance = dist;
            }
        });
    
        // Use at least 20 miles (32186.8 meters), or more if needed to fit all clinics (with 5% buffer)
        var minRadius = 20 * 1609.34;
        var dynamicRadius = Math.max(minRadius, maxDistance * 1.05);
    
        var locationCircle = L.circle(circleCenter, {
            color: '#000000',
            weight: 2,
            fill: false,
            radius: dynamicRadius
        }).addTo(jacksonvilleMap);
    
        // Zoom the map to fit the circle and its contents
        
        jacksonvilleMap.fitBounds(locationCircle.getBounds(), {padding: [30, 30]});
        $('#jacksonville-map').css('opacity', '1');
    }else {

   fetch('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(fallbackLocation))
      .then(res => res.json())
      .then(data => {
          if (data.length > 0) {
              jacksonvilleMap.setView(
                  [parseFloat(data[0].lat), parseFloat(data[0].lon)],
                  10
              );
              $('#jacksonville-map').css('opacity', '1');
          }
      });

}
});
</script>
<!--*****-->

<?php
get_footer();
?>