<?php
/**
 * Template for displaying the footer
 *
 * Contains the closing of the id=main div and all content
 * after. Calls sidebar-footer.php for bottom widgets.
 *
 * @package WordPress
 * @subpackage Sage
 * @since Sage 1.0
 */
?>



<?php
/*
 * Always have wp_footer() just before the closing </body>
 * tag of your theme, or you will break many plugins, which
 * generally use this hook to reference JavaScript files.
 */

wp_footer();
?>

</div>
<!-- footer start-->

<!-- Appointment Section -->
<?php
// 1. Get GLOBAL data

$global = get_field('appointment_section', 'option');


// 2. Get LOCAL override data
$local = null;

if (is_category() || is_tax()) {
  $term = get_queried_object();
  $local = get_field('override_appointment_section', $term);
} else {
  $local = get_field('override_appointment_section');
}

// 3. FIXED: Smart override detection
$appointment = null;
$show_section = true;

// Check if local override exists AND is array
if (!empty($local) && is_array($local)) {

  // Check if ANY field has real data
  $has_real_data = false;
  $fields_to_check = [
    'heading',
    'description',
    'left_image',
    'right_image'
  ];

  // Check text fields
  foreach ($fields_to_check as $field) {
    if (!empty($local[$field])) {
      $has_real_data = true;
      break;
    }
  }

  // Check link fields (array with url)
  if (!empty($local['phone_number']['url'])) {
    $has_real_data = true;
  }
  if (!empty($local['appointment_button']['url'])) {
    $has_real_data = true;
  }

  // Check image fields (array with url)
  if (!empty($local['left_image']['url'])) {
    $has_real_data = true;
  }
  if (!empty($local['right_image']['url'])) {
    $has_real_data = true;
  }

  // DECISION LOGIC
  if (isset($local['show_appointment_section']) && $local['show_appointment_section'] === false) {
    // Explicitly hidden
    $show_section = false;
  } else if ($has_real_data) {
    // Has real content - use local
    $appointment = $local;
  } else {
    // Empty override - use global
    $appointment = $global;
  }

} else {
  // No local override at all → use global
  if (isset($global['show_appointment_section']) && $global['show_appointment_section'] === false) {
    $show_section = false;
  } else {
    $appointment = $global;
  }
}

// 4. Render ONLY appointment section
if ($show_section && !empty($appointment)):

  $left_image = $appointment['left_image'] ?? '';
  $right_image = $appointment['right_image'] ?? '';
  $heading = $appointment['heading'] ?? '';
  $description = $appointment['description'] ?? '';
  $phone_link = $appointment['phone_number'] ?? '';
  // --// Curechoice changes , 20 May 2026 *****
  if (is_page('curaechoice')) {
    $header_and_footer_settings_for_this_page = get_field('header_and_footer_settings_for_this_page');
    if (!empty($header_and_footer_settings_for_this_page['curae_choice_header_and_footer_phone'])) {
      $phone_link = $header_and_footer_settings_for_this_page['curae_choice_header_and_footer_phone'];
    }
  }
  // *****
  
  $appt_btn = $appointment['appointment_button'] ?? '';
  
  ?>

  <section class="sage-cta-section-main globe-section-footer-comman"<?php echo (function_exists('is_page_template') && (is_page_template(array('template-espanol.php', 'template-west-hollywood.php')) || is_page('espanol'))) ? ' lang="es"' : ''; ?>>
    <div class="container_main">
      <div class="inner_main">

        <!-- LEFT -->
        <div class="left">
          <div class="img_sec">
            <?php if (!empty($left_image['url'])): ?>
              <div class="cta-img img_one">
                <img src="<?php echo esc_url($left_image['url']); ?>"
                  alt="<?php echo esc_attr($left_image['alt'] ?? 'Appointment Left Image'); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>

            <?php if (!empty($right_image['url'])): ?>
              <div class="cta-img img_2">
                <img src="<?php echo esc_url($right_image['url']); ?>"
                  alt="<?php echo esc_attr($right_image['alt'] ?? 'Appointment Right Image'); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- RIGHT -->
        <div class="right">
          <div class="cta-content">

            <?php if ($heading): ?>
              <h2 class="h2"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>

            <?php if ($description): ?>
              <p class="small-p"><?php echo esc_html($description); ?></p>
            <?php endif; ?>

            <div class="cta-buttons with_icons">
              <?php if (!empty($phone_link['url'])): ?>
                <div class="btn-wpper">
                  <a href="<?php echo esc_url($phone_link['url']); ?>" class="animate-btn-main first"
                    aria-label="Call us at <?php echo esc_attr($phone_link['title'] ?? 'phone number'); ?>">

                  <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$call_label = $is_spanish ? 'Llama:' : 'Call:';
$default_call_text = $is_spanish ? 'Llama al:' : 'Call Us';
?>
                    <span class="text"><?php echo esc_html($call_label); ?> <?php echo esc_html($phone_link['title'] ?? $default_call_text); ?></span>
                  </a>
                </div>
              <?php endif; ?>
                <?php if (!empty($appt_btn['url'])): ?>
                <div class="btn-wpper">
                  <a href="<?php echo esc_url($appt_btn['url']); ?>" class="animate-btn-main last"
                    aria-label="<?php echo esc_attr($appt_btn['title'] ?? 'Book Appointment'); ?>">
                    <span class="text"><?php echo esc_html($appt_btn['title'] ?? 'Book Now'); ?></span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
                      <path
                        d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                        fill="white"></path>
                    </svg>
                  </a>
                </div>
                <?php endif; ?>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

<?php endif; ?>


<?php

$footer_settings = get_field('footer_settings', 'option');
$logo = $footer_settings['logo'];
$heading = $footer_settings['heading'];
$website_image = $footer_settings['website_image'];
$call_link = $footer_settings['call_link'];
$read_disclaimers = $footer_settings['read_disclaimers'];
$email_link = $footer_settings['email_link'];
$page_link_read = $footer_settings['page_link_read'];
$social_text = $footer_settings['social_text'];
$quick_links_text = $footer_settings['quick_links_text'];
$important_links_text = $footer_settings['important_links_text'];
$copyright_text = $footer_settings['copyright_text'];
$get_in_touch = $footer_settings['get_in_touch'];

   
       $curae_pages = get_field('curae_choice_pages', 'option');

$curae_footer = get_field('curae_choice_footer_settings', 'option');

$curae_footer_logo = $curae_footer['footer_logo'] ?? '';
$curae_footer_svg = $curae_footer['footer_svg_contact'] ?? '';
$curae_footer_contact = $curae_footer['footer_contact_link'] ?? '';
?>
<?php if ($use_curae && !empty($curae_footer)) { ?>
<footer class="main-footer">
  <div class="container container_main">
    <div class="footer_wraper">
      <div class="col_div col_1">
        <?php if (!empty($curae_footer_logo['url'])): ?>
          <div class="logo">
    <img src="<?php echo $curae_footer_logo['url']; ?>"
                alt="<?php echo $curae_footer_logo['url']; ?>" aria-hidden="true">
          </div>
          <?php endif; ?>
      </div>
      <div class="col_div col_3 ">
        <h2><?php echo $quick_links_text; ?></h2>
        <?php
        wp_nav_menu(array(
          'theme_location' => 'curae_footer_menu',
          'menu_id' => false,
          'menu_class' => false,
        ));
        ?>
      </div>
      
      <div class="col_div col_4 ">
        <h2><?php echo $important_links_text; ?></h2>
                  <div class="contact-item">
            <span class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                <path d="M15.184 1C18.2618 1 21.2136 2.22267 23.39 4.39905C25.5664 6.57542 26.7891 9.52722 26.7891 12.6051M15.184 6.15781C16.8939 6.15781 18.5338 6.83708 19.7429 8.04617C20.952 9.25527 21.6313 10.8952 21.6313 12.6051M16.2568 19.7848C16.5231 19.9071 16.8231 19.935 17.1075 19.864C17.3918 19.793 17.6434 19.6272 17.8209 19.394L18.2787 18.7945C18.5189 18.4742 18.8304 18.2142 19.1885 18.0352C19.5466 17.8561 19.9414 17.7629 20.3418 17.7629H24.2102C24.8941 17.7629 25.5501 18.0346 26.0337 18.5182C26.5174 19.0019 26.7891 19.6578 26.7891 20.3418V24.2102C26.7891 24.8941 26.5174 25.5501 26.0337 26.0337C25.5501 26.5174 24.8941 26.7891 24.2102 26.7891C18.0544 26.7891 12.1508 24.3437 7.7981 19.991C3.44535 15.6382 1 9.73462 1 3.57891C1 2.89494 1.27171 2.23898 1.75534 1.75534C2.23898 1.27171 2.89494 1 3.57891 1H7.44727C8.13123 1 8.78719 1.27171 9.27083 1.75534C9.75447 2.23898 10.0262 2.89494 10.0262 3.57891V7.44727C10.0262 7.84763 9.93296 8.24249 9.75391 8.60059C9.57486 8.95868 9.3149 9.27017 8.99461 9.51039L8.39115 9.96299C8.15442 10.1437 7.98757 10.4009 7.91894 10.6907C7.8503 10.9805 7.88411 11.2852 8.01463 11.5529C9.7769 15.1322 12.6753 18.027 16.2568 19.7848Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg></span>
               <span>
                                    <a href="tel:+18888143394" aria-label="Call us at  (561) 872-7555">
                        (888) 814-3394                    </a>
                                </span>
          </div>
                               

      </div>


     
    </div>
  </div>
  <div class="copy-right">
    <p>Copyright © <?php echo date('Y'); ?> – <?php echo $copyright_text ; ?></p>
  </div>
</footer>
<?php } else { ?>

<footer class="main-footer">
  <div class="container container_main">
    <div class="footer_wraper">
      <div class="col_div col_1">
        <?php if (!empty($logo['url'])): ?>
          <div class="logo">
<?php if (is_page('curaechoice')) : ?>
    <img src="<?php echo $logo['url']; ?>"
                alt="<?php echo $logo['alt']; ?>" aria-hidden="true">
    <?php else : ?>
            <?php
            $footer_logo_is_spanish = apply_filters('wpml_current_language', null) === 'es';
            $footer_logo_url = $footer_logo_is_spanish ? site_url('/es/') : site_url('/');
            $footer_logo_label = $footer_logo_is_spanish
                ? 'Sage Dental, página de inicio'
                : 'Sage Dental homepage';
            ?>
            <a href="<?php echo esc_url($footer_logo_url); ?>" aria-label="<?php echo esc_attr($footer_logo_label); ?>"><img src="<?php echo $logo['url']; ?>"
                alt="" aria-hidden="true"></a>
               <?php endif; ?> 
          </div>
        <?php endif; ?>
        <?php if (!empty($heading)): ?>
          <p>
            <?php echo $heading; ?>
          </p>
        <?php endif; ?>
        <div class="logo_four">
          <?php if (!empty($website_image)): ?>
            <?php $i = 1;
            foreach ($website_image as $website_ima): ?>
              <?php
              $website_images = $website_ima['website_images'];
              $website_links = $website_ima['website_links'];

              $website_name = '';

              if ($i == 1) {
                $website_name = 'Sage Dental Espanol';
              } elseif ($i == 2) {
                $website_name = 'Sage Dental Careers';
              } elseif ($i == 3) {
                $website_name = 'Sage Dental Transitions';
              } elseif ($i == 4) {
                $website_name = 'Sage Dental Kids';
              }

              $popup_name = '';

              if ($i == 1) {
                $popup_name = 'Espanol';
              } elseif ($i == 2) {
                $popup_name = 'Careers';
              } elseif ($i == 3) {
                $popup_name = 'Transitions';
              } elseif ($i == 4) {
                $popup_name = 'Kids';
              }


              ?>
              <?php if (!empty($website_images['url']) && !empty($website_links)): ?>
                <div class="svg popup-link">
                  <a href="<?php echo $website_links; ?>" aria-label="<?php echo $website_images['alt']; ?>"
                    class="sage-websites-a<?php echo $i; ?>" data-website-name="<?php echo $website_name; ?>">
                    <img src="<?php echo $website_images['url']; ?>" alt="<?php echo $website_images['alt']; ?>">
                    <span class="visually-hidden"><?php echo $popup_name; ?></span>
                  </a>
                </div>
              <?php endif; ?>
              <?php $i++; endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="col_div col_2 ">
        <h2><?php echo $quick_links_text; ?></h2>
        <?php
        wp_nav_menu(array(
          'theme_location' => 'footer_menu',
          'menu_id' => false,
          'menu_class' => false,
        ));
        ?>
      </div>
      <div class="col_div col_3 ">
        <h2><?php echo $important_links_text; ?></h2>
        <?php
        wp_nav_menu(array(
          'theme_location' => 'second_footer_menu',
          'menu_id' => false,
          'menu_class' => false,
        ));
        ?>
      </div>


      <div class="col_div col_4 ">
        <h2><?php echo $get_in_touch; ?></h2>
        <?php if (!empty($call_link['url'])): ?>
          <div class="contact-item">
            <span class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 28 28"
                fill="none" aria-hidden="true">
                <path
                  d="M15.184 1C18.2618 1 21.2136 2.22267 23.39 4.39905C25.5664 6.57542 26.7891 9.52722 26.7891 12.6051M15.184 6.15781C16.8939 6.15781 18.5338 6.83708 19.7429 8.04617C20.952 9.25527 21.6313 10.8952 21.6313 12.6051M16.2568 19.7848C16.5231 19.9071 16.8231 19.935 17.1075 19.864C17.3918 19.793 17.6434 19.6272 17.8209 19.394L18.2787 18.7945C18.5189 18.4742 18.8304 18.2142 19.1885 18.0352C19.5466 17.8561 19.9414 17.7629 20.3418 17.7629H24.2102C24.8941 17.7629 25.5501 18.0346 26.0337 18.5182C26.5174 19.0019 26.7891 19.6578 26.7891 20.3418V24.2102C26.7891 24.8941 26.5174 25.5501 26.0337 26.0337C25.5501 26.5174 24.8941 26.7891 24.2102 26.7891C18.0544 26.7891 12.1508 24.3437 7.7981 19.991C3.44535 15.6382 1 9.73462 1 3.57891C1 2.89494 1.27171 2.23898 1.75534 1.75534C2.23898 1.27171 2.89494 1 3.57891 1H7.44727C8.13123 1 8.78719 1.27171 9.27083 1.75534C9.75447 2.23898 10.0262 2.89494 10.0262 3.57891V7.44727C10.0262 7.84763 9.93296 8.24249 9.75391 8.60059C9.57486 8.95868 9.3149 9.27017 8.99461 9.51039L8.39115 9.96299C8.15442 10.1437 7.98757 10.4009 7.91894 10.6907C7.8503 10.9805 7.88411 11.2852 8.01463 11.5529C9.7769 15.1322 12.6753 18.027 16.2568 19.7848Z"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg></span>
                          <span>
                <?php if (is_page('curaechoice')) :
                    $curae_choice_header_and_footer_phone = $header_and_footer_settings_for_this_page['curae_choice_header_and_footer_phone'];
                  ?>
                    <a href="<?php echo $curae_choice_header_and_footer_phone['url']; ?>" aria-label="Call us at  <?php echo $curae_choice_header_and_footer_phone['title']; ?>">
                        <?php echo $curae_choice_header_and_footer_phone['title']; ?>
                    </a>
                <?php else : ?>
                    <a href="<?php echo $call_link['url']; ?>" 
                       aria-label="Call us at <?php echo $call_link['title']; ?>">
                        <?php echo $call_link['title']; ?>
                    </a>
                <?php endif; ?>
                </span>
          </div>
        <?php endif; ?>
        <?php if (!empty($email_link['url'])): ?>
          <div class="contact-item">
            <span class="icon"> <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" viewBox="0 0 27 27"
                fill="none" aria-hidden="true">
                <path
                  d="M25.9756 10.9902C25.9756 10.2035 25.601 9.46672 24.9766 8.99219L14.9863 1.49951C14.554 1.17527 14.0282 1 13.4878 1C12.9474 1 12.4216 1.17527 11.9893 1.49951L1.99902 8.99219C1.68884 9.22483 1.43707 9.52649 1.26367 9.87329C1.09027 10.2201 1 10.6025 1 10.9902M25.9756 10.9902V23.478C25.9756 24.1404 25.7125 24.7757 25.2441 25.2441C24.7757 25.7125 24.1404 25.9756 23.478 25.9756H3.49756C2.83516 25.9756 2.1999 25.7125 1.73152 25.2441C1.26313 24.7757 1 24.1404 1 23.478V10.9902M25.9756 10.9902L14.774 18.1083C14.3885 18.3498 13.9427 18.4779 13.4878 18.4779C13.0328 18.4779 12.5871 18.3498 12.2016 18.1083L1 10.9902"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
              </svg> </span>
            <span><a href="<?php echo $email_link['url']; ?>"
                aria-label="<?php echo $email_link['title']; ?>"><?php echo $email_link['title']; ?></a></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($page_link_read) && ($read_disclaimers)): ?>
          <a href="<?php echo $page_link_read; ?>" class="cta-btn" aria-label="<?php echo $read_disclaimers; ?>">
            <?php echo $read_disclaimers; ?>
            <span class="arrow"> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15"
                fill="none" aria-hidden="true">
                <path
                  d="M22.496 8.07136C22.8865 7.68084 22.8865 7.04768 22.496 6.65715L16.132 0.29319C15.7415 -0.0973344 15.1083 -0.0973344 14.7178 0.29319C14.3273 0.683714 14.3273 1.31688 14.7178 1.7074L20.3747 7.36426L14.7178 13.0211C14.3273 13.4116 14.3273 14.0448 14.7178 14.4353C15.1083 14.8259 15.7415 14.8259 16.132 14.4353L22.496 8.07136ZM0 7.36426V8.36426H21.7889V7.36426V6.36426H0V7.36426Z"
                  fill="black" />
              </svg> </span>
          </a>
        <?php endif; ?>


        <div class="soc">
          <?php if (!empty($social_text)): ?>
            <h3><?php echo $social_text; ?></h3>
          <?php endif; ?>

          <?php if (!empty($footer_settings['social_link'])): ?>
            <div class="social-icons">
              <?php foreach ($footer_settings['social_link'] as $mission): ?>
                <?php if (!empty($mission['social_link_url']) && !empty($mission['svg_icon']) && !empty($mission['ada_text'])): ?>
                  <a href="<?php echo esc_url($mission['social_link_url']); ?>" target="_blank"
                    class="<?php echo $mission['ada_text']; ?>" aria-label="<?php echo $mission['ada_text']; ?>">
                    <?php echo $mission['svg_icon']; ?>
                    <span><?php echo $mission['ada_text']; ?></span>
                  </a>
                <?php endif; ?>
                <?php
              endforeach;
              ?>
            </div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
  <div class="copy-right">
    <p>Copyright © <?php echo date('Y'); ?> – <?php echo $copyright_text; ?></p>
  </div>
</footer>
<!-- footer end-->
<?php } ?>

<!-- Sage Dental Popup Modal -->
<div class="modal custm-popup fade" id="sagePopup" aria-labelledby="sagePopupLabel" style="display: none;">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="sagePopupLabel"></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="sagePopupBody"></div>
      <div class="modal-footer">
        <button type="button" class="site-btn outline-btn" data-bs-dismiss="modal" aria-label="Cancel">Cancel</button>
        <div class="btn-wpper">
          <a href="#" target="_blank" id="continueBtn" class="animate-btn-main site-btn fill-btn"
            aria-label="Continue"><span class="text">Continue</span><svg xmlns="http://www.w3.org/2000/svg" width="23"
              height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
              <path
                d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                fill="white" />
            </svg></a>
        </div>
      </div>
    </div>
  </div>
</div>





<script>

  jQuery(function ($) {
    $('.mobileToggleBtn').on('click', function () {
      $('.main-new-header').toggleClass('menu-open');
    });
  });



  document.addEventListener("DOMContentLoaded", function () {
    console.log("DOM Loaded - Script Starting");

    // Sabhi popup-link class wale links select karo
    const allLinks = document.querySelectorAll(".popup-link a");
    console.log("Total links found:", allLinks.length);

    const modalEl = document.getElementById("sagePopup");

    // Check if Bootstrap modal exists
    if (!modalEl) {
      console.log("Modal element not found!");
      return;
    }

    // Bootstrap modal initialize karo
    const modal = new bootstrap.Modal(modalEl);
    const titleEl = document.getElementById("sagePopupLabel");
    const bodyEl = document.getElementById("sagePopupBody");
    const continueBtn = document.getElementById("continueBtn");
    let timer;

    // Messages object
    const messages = {
      "Careers": "You are leaving the Sage Dental website regarding the patient experience to visit the Sage Dental Careers site. If you are looking for information about our practices, procedures, or the patient experience, please click \"Cancel\" below. Otherwise, you will be redirected to the Sage Dental Careers site.",
      "Transitions": "You are leaving the Sage Dental website regarding the patient experience to visit the Sage Dental Transitions site. If you are looking for information about our practices, procedures, or the patient experience, please click \"Cancel\" below. Otherwise, you will be redirected to the Sage Dental Transitions site.",
      "Kids": "You are leaving the Sage Dental website regarding the patient experience to visit the Sage Dental Kids site. If you are looking for information about our practices, procedures, or the patient experience, please click \"Cancel\" below. Otherwise, you will be redirected to the Sage Dental Kids site."
    };

    // Function to clean link text (remove SVG, extra spaces)
    function getCleanLinkText(link) {
      // Clone node to avoid modifying original
      const clone = link.cloneNode(true);

      // Remove all SVG elements from clone
      const svgs = clone.querySelectorAll('svg');
      svgs.forEach(svg => svg.remove());

      // Get text content and clean it
      let text = clone.textContent.trim();

      console.log("Original text content:", link.textContent.trim());
      console.log("Cleaned text:", text);

      return text;
    }

    // Function to open popup
    function openPopup(websiteName, url) {
      console.log("Opening popup for:", websiteName, url);

      // Clear any existing timer
      if (timer) {
        clearInterval(timer);
      }

      const message = messages[websiteName];
      if (!message) {
        console.log("No message found for:", websiteName);
        // Directly open link
        window.open(url, '_blank');
        return;
      }

      // Set popup content
      titleEl.textContent = 'Sage Dental ' + websiteName;
      bodyEl.innerHTML = `
      <p tabindex="0">${message}</p>
      <p class="text-muted small mb-0" tabindex="0">You will be automatically redirected in <span id="redirectTimer">15</span> seconds.</p>
    `;
      continueBtn.href = url;

      // Show modal
      modal.show();
      console.log("Modal shown");

      // Start countdown
      let countdown = 15;
      const timerSpan = document.getElementById("redirectTimer");
      if (timerSpan) timerSpan.textContent = countdown;

      timer = setInterval(() => {
        countdown--;
        const timerEl = document.getElementById("redirectTimer");
        if (timerEl) timerEl.textContent = countdown;

        if (countdown <= 0) {
          console.log("Countdown finished, redirecting...");
          clearInterval(timer);
          modal.hide();
          setTimeout(() => {
            window.open(url, '_blank');
          }, 300);
        }
      }, 1000);
    }

    // MAIN EVENT LISTENER - Yeh sabhi links ke liye kaam karega
    allLinks.forEach((link, index) => {

      link.addEventListener("click", function (event) {

        event.preventDefault();
        event.stopPropagation(); // Event bubbling rokne ke liye

        // Clean link text nikaalo
        const linkText = getCleanLinkText(this);
        const url = this.href;

        console.log("Final link text:", linkText);

        // Check for different link types
        if (linkText === "Careers") {
          openPopup("Careers", url);
        }
        else if (linkText === "Transitions") {
          openPopup("Transitions", url);
        }
        else if (linkText === "Kids" || linkText.includes("Kids")) {
          openPopup("Kids", url);
        }
        else if (linkText === "Espanol" || linkText.includes("Espanol")) {
          window.location.href = url;
        }
        else {
          console.log("Other link - default behavior");
          // Visually-hidden span check for logo section
          const hiddenSpan = this.querySelector('.visually-hidden');
          if (hiddenSpan) {
            const spanText = hiddenSpan.textContent.trim();

            if (spanText === "Careers" || spanText === "Transitions" || spanText === "Kids") {
              openPopup(spanText, url);
            } else if (spanText === "Espanol") {
              window.location.href = url;
            } else {
              window.open(url, '_blank');
            }
          } else {
            // Default: new tab
            window.open(url, '_blank');
          }
        }


      });
    });

    // Special handling for menu items (just to be sure)
    const menuItems = document.querySelectorAll("#menu-item-41780 a, #menu-item-41781 a");

    menuItems.forEach(link => {
      // Remove any existing listeners (just in case)
      link.removeEventListener("click", function () { });

      link.addEventListener("click", function (event) {
        event.preventDefault();
        event.stopPropagation();

        const linkText = getCleanLinkText(this);
        const url = this.href;

        if (linkText === "Careers" || linkText === "Transitions") {
          openPopup(linkText, url);
        } else {
          window.open(url, '_blank');
        }
      });
    });

    // Clear timer when modal is hidden
    modalEl.addEventListener("hidden.bs.modal", function () {
      if (timer) {
        clearInterval(timer);
      }
    });

    // Continue button click par timer clear karein
    if (continueBtn) {
      continueBtn.addEventListener("click", function () {
        if (timer) {
          clearInterval(timer);
        }
      });
    }


  });
</script>

<!-- url script -->
<script>
jQuery(document).ready(function($) {
    // Replace all links that contain mysagedental.com
    $('a[href*="mysagedental.com"]').each(function() {
        var oldHref = $(this).attr('href');
        var newHref = oldHref.replace('https://mysagedental.com', 'https://sub.simpleseogroup.co')
                             .replace('http://mysagedental.com', 'https://sub.simpleseogroup.co');
        $(this).attr('href', newHref);
    });
});
</script>
<script>
    document.getElementById('check-availability').addEventListener('click', function() {
    // Scroll to top immediately
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>


<!-- end popup -->


<script>
  document.addEventListener('DOMContentLoaded', function () {
    const menuItems = document.querySelectorAll('.menu-item-has-children');

    menuItems.forEach(item => {
      item.addEventListener('click', function (e) {
        e.stopPropagation(); // prevent bubbling to parent items

        // Links navigate. Only the disclosure button shows or hides the submenu.
        if (e.target.closest('a')) {
          return;
        }

        // Toggle the active class
        this.classList.toggle('menu-active');

        // Close other open siblings
        const siblings = this.parentElement.querySelectorAll('.menu-item-has-children');
        siblings.forEach(sibling => {
          if (sibling !== this) {
            sibling.classList.remove('menu-active');
          }
        });
      });
    });
  });

  document.addEventListener('DOMContentLoaded', function () {
    const toggler = document.querySelector('.navbar-toggler');
    const menu = document.querySelector('#navbarSupportedContent');
    const icon = toggler.querySelector('i');

    // Toggle icon when clicked
    toggler.addEventListener('click', function () {
      icon.classList.toggle('fa-bars');
      icon.classList.toggle('fa-xmark');
    });

    // Close menu when clicking outside
    document.addEventListener('click', function (e) {
      const isClickInsideMenu = menu.contains(e.target);
      const isClickOnToggler = toggler.contains(e.target);

      if (!isClickInsideMenu && !isClickOnToggler && menu.classList.contains('show')) {
        // Collapse menu (Bootstrap)
        const collapse = bootstrap.Collapse.getInstance(menu);
        collapse.hide();

        // Reset icon to hamburger
        icon.classList.add('fa-bars');
        icon.classList.remove('fa-xmark');
      }
    });

    // Handle Bootstrap show/hide events to sync icons
    menu.addEventListener('show.bs.collapse', () => {
      icon.classList.remove('fa-bars');
      icon.classList.add('fa-xmark');
    });
    menu.addEventListener('hide.bs.collapse', () => {
      icon.classList.add('fa-bars');
      icon.classList.remove('fa-xmark');
    });
  });
  document.addEventListener('DOMContentLoaded', function () {
    const toggler = document.querySelector('.navbar-toggler');
    const icon = toggler.querySelector('i');

    toggler.addEventListener('click', function () {
      icon.classList.toggle('fa-bars');
      icon.classList.toggle('fa-xmark');
    });
  });

  window.addEventListener("load", function () {
    const header = document.querySelector(".site-header");
    const headerHeight = header.offsetHeight;

    document.documentElement.style.setProperty('--header-height', `${headerHeight}px`);
  });
</script>
<script>
//   jQuery('#menu-item-37084').after(
//     '<li class="menu-item menu-item-type-custom menu-item-object-custom">' +
//     '<a href="javascript:void(0)" onclick="Osano.cm.showDrawer(\'osano-cm-dom-info-dialog-open\')" class="osano-cookie-preferences-link">Cookie Preferences <svg xmlns="http://www.w3.org/2000/svg" width="7" height="11" viewBox="0 0 7 11" fill="none">
//     < path d = "M1 10L5.5 5.5L1 1" stroke = "white" stroke - width="2" stroke - linecap="round" stroke - linejoin="round" />
// </svg ></a > ' + '</a > '
//   );

//     jQuery('#menu-item-47403').after(
//     '<li class="menu-item menu-item-type-custom menu-item-object-custom">' +
//     '<a href="javascript:void(0)" onclick="Osano.cm.showDrawer(\'osano-cm-dom-info-dialog-open\')" class="osano-cookie-preferences-link">Cookie Preferences <svg xmlns="http://www.w3.org/2000/svg" width="7" height="11" viewBox="0 0 7 11" fill="none">
//     < path d = "M1 10L5.5 5.5L1 1" stroke = "white" stroke - width="2" stroke - linecap="round" stroke - linejoin="round" />
// </svg ></a > ' + '</a > '
//   );


  // jQuery(document).ready(function ($) {
  //   const currentUrl = window.location.href;

  //   // If URL contains "/sage/"
  //   if (currentUrl.includes('/sage/')) {
  //     // Remove only the first "/sage/" occurrence
  //     const newUrl = currentUrl.replace('/sage/', '/');

  //     // Redirect to the new cleaned URL
  //     window.location.href = newUrl;
  //   }
  // });


  jQuery(document).ajaxComplete(function () {
    const $address = jQuery('#location-address');
    if ($address.length) {
      let text = jQuery.trim($address.text());
      text = text.replace(/,+$/, '');
      $address.text(text);
    }
  });

  // jQuery script without using $

  jQuery(document).ready(function (jQuery) {
    var callButton = `
    <a href="tel:+18557682993" class="d-flex call site-btn outline-btn new-responsive">
        <span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                <path d="M160.2 25C152.3 6.1 131.7-3.9 112.1 1.4l-5.5 1.5c-64.6 17.6-119.8 80.2-103.7 156.4 37.1 175 174.8 312.7 349.8 349.8 76.3 16.2 138.8-39.1 156.4-103.7l1.5-5.5c5.4-19.7-4.7-40.3-23.5-48.1l-97.3-40.5c-16.5-6.9-35.6-2.1-47 11.8l-38.6 47.2C233.9 335.4 177.3 277 144.8 205.3L189 169.3c13.9-11.3 18.6-30.4 11.8-47L160.2 25z"></path>
            </svg>
        </span> 
        (855) 768-2993
    </a>`;

    // Append the button to the container
    jQuery('.container-fluid').append(callButton);
  });
  // jQuery script without using $
  jQuery(document).ready(function (jQuery) {
    function appendCallButton() {
      // Check if width is less than 991px and button not already added
      if (jQuery(window).width() < 991 && jQuery('.container-fluid .call').length === 0) {
        var callButton = `
            <a href="tel:+18557682993" class="d-flex call site-btn outline-btn">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" aria-hidden="true">
                        <path d="M160.2 25C152.3 6.1 131.7-3.9 112.1 1.4l-5.5 1.5c-64.6 17.6-119.8 80.2-103.7 156.4 37.1 175 174.8 312.7 349.8 349.8 76.3 16.2 138.8-39.1 156.4-103.7l1.5-5.5c5.4-19.7-4.7-40.3-23.5-48.1l-97.3-40.5c-16.5-6.9-35.6-2.1-47 11.8l-38.6 47.2C233.9 335.4 177.3 277 144.8 205.3L189 169.3c13.9-11.3 18.6-30.4 11.8-47L160.2 25z"></path>
                    </svg>
                </span> 
                (855) 768-2993
            </a>`;
        jQuery('.container-fluid').append(callButton);
      }
    }

    // Append on page load
    appendCallButton();

    // Append on window resize
    jQuery(window).on('resize', function () {
      appendCallButton();
    });
  });

  // 

  jQuery(document).ready(function ($) {
    $('#copy-button').click(function () {
      // Get only the text content of the signature div
      var signatureText = $('#gf-submission-content').text().trim();

      // Normalize the text:
      // 1. Replace multiple line breaks with a single line break
      // 2. Replace multiple spaces with a single space
      // 3. Trim each line
      var cleanedText = signatureText
        .replace(/\r\n|\r/g, '\n')         // normalize line breaks
        .split('\n')                        // split into lines
        .map(line => line.trim())           // trim each line
        .filter(line => line.length > 0)    // remove empty lines
        .join('\n');                        // join back with single line breaks

      // Create a temporary textarea to copy the cleaned text
      var $temp = $('<textarea>');
      $('body').append($temp);
      $temp.val(cleanedText).select();

      try {
        document.execCommand('copy');
      } catch (err) {
        console.error('Copy failed', err);
      }

      $temp.remove();
      $('#copy-button').text('Copied!');
    });
  });

</script>





<script>
  jQuery(document).ready(function ($) {

    function syncSvgClass() {
      let $activeSvg = $('.wave-svg.animate_svg').filter(function () {
        return parseFloat($(this).css('opacity')) === 1;
      });

      $('.simple_anim svg path').removeClass('highlight-path');
      $('.simple_anim svg circle').removeClass('highlight-circle');

      if ($activeSvg.length) {
        let index = $activeSvg.find('path').attr('data-index');

        $('.simple_anim svg path[data-index="' + index + '"]').addClass('highlight-path');

        $('.simple_anim svg circle[data-index="' + index + '"]').addClass('highlight-circle');
      }
    }

    // Continuous check
    setInterval(syncSvgClass, 300);

  });
</script>


<script>
document.addEventListener("DOMContentLoaded", function () {

  const swiperEl = document.querySelector(".my-carousel__swiper");
  if (!swiperEl) return;

  let slides = swiperEl.querySelectorAll(".swiper-slide");
  const totalSlides = slides.length;
  const isMobile = window.innerWidth < 768;

  // ❌ STOP slider if 2 or less slides
  if (totalSlides <= 2) {
    swiperEl.classList.add("no-slider");

    // optional: hide arrows
    const nav = swiperEl.closest(".slider-wrpper")?.querySelector(".slider_btn");
    if (nav) nav.style.display = "none";

    return; // ⛔ important
  }

  // clone logic (only when needed)
  if (!isMobile && totalSlides === 3) {
    slides.forEach(slide => {
      const clone = slide.cloneNode(true);
      swiperEl.querySelector(".swiper-wrapper").appendChild(clone);
    });
  }

  new Swiper(".my-carousel__swiper", {

  a11y: {
    enabled: false
  },

    loop: totalSlides > 2,

    slidesPerView: isMobile ? 1 : 3,
    slidesPerGroup: 1,
    centeredSlides: !isMobile,
    initialSlide: (!isMobile && totalSlides >= 3) ? 1 : 0,

    navigation: {
      nextEl: ".my-carousel__control--next",
      prevEl: ".my-carousel__control--prev"
    },

    effect: "creative",

    creativeEffect: {
      perspective: true,
      limitProgress: 2,
      prev: {
        translate: ["-90%", "60%", 0],
        origin: "bottom",
        scale: 0.7,
        opacity: 0.6
      },
      next: {
        translate: ["90%", "60%", 0],
        origin: "bottom",
        scale: 0.7,
        opacity: 0.6
      }
    },

    mousewheel: {
      enabled: true,
      sensitivity: 0.8,
      forceToAxis: true
    },

    speed: 900
  });

});
//   document.addEventListener("DOMContentLoaded", function () {

//     const swiperEl = document.querySelector(".my-carousel__swiper");
//     if (!swiperEl) return;

//     let slides = swiperEl.querySelectorAll(".swiper-slide");
//     const totalSlides = slides.length;
//     const isMobile = window.innerWidth < 768;

//     if (!isMobile && totalSlides === 3) {
//       slides.forEach(slide => {
//         const clone = slide.cloneNode(true);
//         swiperEl.querySelector(".swiper-wrapper").appendChild(clone);
//       });
//     }

//     new Swiper(".my-carousel__swiper", {

//       // Loop only when 3 or more slides
//       loop: totalSlides > 2,

//       slidesPerView: isMobile ? 1 : 3,
//       slidesPerGroup: 1,
//       centeredSlides: !isMobile,
//       initialSlide: (!isMobile && totalSlides >= 3) ? 1 : 0,

//       navigation: {
//         nextEl: ".my-carousel__control--next",
//         prevEl: ".my-carousel__control--prev"
//       },

//       effect: "creative",

//       creativeEffect: {
//         perspective: true,
//         limitProgress: 2,
//         prev: {
//           translate: ["-90%", "60%", 0],
//           origin: "bottom",
//           scale: 0.7,
//           opacity: 0.6
//         },
//         next: {
//           translate: ["90%", "60%", 0],
//           origin: "bottom",
//           scale: 0.7,
//           opacity: 0.6
//         }
//       },

//       mousewheel: {
//         enabled: true,
//         sensitivity: 0.8,
//         forceToAxis: true
//       },

//       speed: 900

//     });

//   });
</script>



<script>
  jQuery(document).ready(function ($) {
    if ($('.emergency_banner').length > 0) {
      $('body').addClass('emergency-banner-active');
    }
    if ($('.new_opening_banner').length > 0) {
      $('body').addClass('new-opening-banner-active');
    }
    if ($('.promotion_banner').length > 0) {
      $('body').addClass('promotion-banner-active');
    }
  });

  jQuery(document).ready(function ($) {
    if (localStorage.getItem("emergencyBannerClosed") === "true") {
      $(".emergency_banner").hide();
      $('body').removeClass('emergency-banner-active');
    }

    $("#emergencyBannerClose").on("click", function () {
       $('body').removeClass('emergency-banner-active');
      $(".emergency_banner").slideUp();
      localStorage.setItem("emergencyBannerClosed", "true");
    });

    if (localStorage.getItem("newOpeningBannerClosed") === "true") {
      $(".new_opening_banner").hide();
      $('body').removeClass('new-opening-banner-active');
    }

    $("#new_opening_banner_close").on("click", function () {
      $(".new_opening_banner").slideUp();
      localStorage.setItem("newOpeningBannerClosed", "true");
    });

    if (localStorage.getItem("promotionBannerClosed") === "true") {
      $(".promotion_banner").hide();
      $('body').removeClass('promotion-banner-active');
    }

    $("#promotionBannerClose").on("click", function () {
      $(".promotion_banner").slideUp();
      localStorage.setItem("promotionBannerClosed", "true");
    });
  });


</script>

<script>
  jQuery(document).ready(function ($) {
    let isMobile = null;
    function handleHeaderMobileFeatures() {
      const mobile = window.matchMedia('(max-width: 991px)').matches;
      if (mobile === isMobile) return;
      isMobile = mobile;
      if (mobile) {
        $('header li.menu-item-has-children').each(function () {
          const $li = $(this);
          const $a = $li.children('a');
          const $icon = $a.children('.icon');

          if ($icon.length) {
            $icon.insertAfter($a);
          }
        });

        const $headerMenu = $('header .menu-header-menu-container > ul');

        if ($headerMenu.length && !$headerMenu.next().hasClass('header-mobile-cta')) {
          $headerMenu.after(`
                    <div class="header-mobile-cta">
                        <a class="main-btn" href="https://sub.simpleseogroup.co/book-an-appointment/">
                            Book an appointment today!
                        </a>
                    </div>
                `);
        }

      } else {
        $('header li.menu-item-has-children').each(function () {
          const $li = $(this);
          const $a = $li.children('a');
          const $icon = $a.children('.icon');
          if ($icon.length) {
            $icon.insertAfter($a);
          }
        });
        $('header .menu-toggle-icon').remove();
        $('header li.menu-item-has-children').removeClass('submenu-open');
        $('.header-mobile-cta').remove();
      }
    }

    $(document).on('click', 'header .menu-toggle-icon', function (e) {
      e.preventDefault();
      e.stopPropagation();
      $(this).closest('li').toggleClass('submenu-open');
    });

    handleHeaderMobileFeatures();
    $(window).on('resize orientationchange', function () {
      handleHeaderMobileFeatures();
    });
    if (window.visualViewport) {
      window.visualViewport.addEventListener('resize', handleHeaderMobileFeatures);
    }

  });

  jQuery(document).ready(function ($) {

    // 🔹 ONLY for nested submenu items
    $('header ul.sub-menu li.menu-item-has-children').each(function () {

      const $li = $(this);
      const $a = $li.children('a');

      // agar pehle se added nahi hai tabhi add karo
      if (!$li.children('.sub-menu-icon').length) {

        $('<span class="sub-menu-icon">' +
          '<span></span><span></span>' +
          '</span>').insertAfter($a);
      }
    });

    // 🔹 click par active class toggle (sirf nested ke liye)
    $(document).on('click', 'header .sub-menu-icon', function (e) {
      e.preventDefault();
      e.stopPropagation();

      $(this).closest('li').toggleClass('active');
    });

  });

</script>
<script>
  jQuery(document).ready(function ($) {
    $('.clinic-card-bottom-book').on('click', function (e) {
      e.preventDefault();

      let zip = $(this).data('zip');
      let url = $(this).attr('href');

      if (zip) {
        url += '?zip=' + encodeURIComponent(zip);
      }

      window.open(url, '_blank');
    });
  });






  // // slider rept
  (function () {

    function initVerticalCarousel() {

      const sliders = document.querySelectorAll('.js-carousel');

      sliders.forEach(slider => {
        const list = slider.querySelector('.js-carousel-list');
        if (!list) return;

        // Wait until images load (WP lazy load safe)
        const images = list.querySelectorAll('img');
        let loaded = 0;

        images.forEach(img => {
          if (img.complete) {
            loaded++;
          } else {
            img.addEventListener('load', checkLoaded);
          }
        });

        function checkLoaded() {
          loaded++;
          if (loaded === images.length) start();
        }

        if (loaded === images.length) start();

        function start() {
          const height = list.offsetHeight;
          if (!height) return;

          const clone = list.cloneNode(true);
          slider.appendChild(clone);

          let pos = 0;
          const speed = 0.85; // adjust speed

          list.style.transform = 'translateY(0)';
          clone.style.transform = `translateY(${height}px)`;

          let paused = false;

          slider.addEventListener('mouseenter', () => paused = true);
          slider.addEventListener('mouseleave', () => paused = false);

          function animate() {
            if (!paused) {
              pos -= speed;

              if (Math.abs(pos) >= height) {
                pos = 0;
              }

              list.style.transform = `translateY(${pos}px)`;
              clone.style.transform = `translateY(${pos + height}px)`;
            }
            requestAnimationFrame(animate);
          }

          requestAnimationFrame(animate);
        }
      });
    }

    // WordPress-safe init
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initVerticalCarousel);
    } else {
      initVerticalCarousel();
    }

  })();



  jQuery(document).ready(function ($) {
    jQuery('.mobile-card-wrap').slick({
      centerMode: true,
      centerPadding: '60px',
      slidesToShow: 1,
      autoplay: true,           // Enable auto-scroll
      autoplaySpeed: 5000,
      arrows: true,
      dots: true,
      prevArrow: '.all_services_sec .prev_arrow_p',
      nextArrow: '.all_services_sec .next_arrow_n',
      responsive: [
        {
          breakpoint: 768,
          settings: {
            arrows: true,
            dots: true,
            centerMode: true,
            centerPadding: '40px',
            slidesToShow: 1
          }
        },
        {
          breakpoint: 480,
          settings: {
            arrows: true,
            dots: true,
            centerMode: false,
            centerPadding: '0px',
            slidesToShow: 1
          }
        }
      ]
    });
  });





  jQuery(document).ready(function ($) {
    $('.new_location_slider').slick({
      slidesToShow: 4,

      prevArrow: '.prev_arrow_p',
      nextArrow: '.next_arrow_n',

      responsive: [
        {
          breakpoint: 1200,
          settings: {
            slidesToShow: 3,
          }
        },
        {
          breakpoint: 992,
          settings: {
            slidesToShow: 2
          }
        },
        {
          breakpoint: 640,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    });
  });



  jQuery(document).ready(function ($) {
    $('.slider-home-add').slick({
      slidesToShow: 4,

      prevArrow: '.prev_arrow_p',
      nextArrow: '.next_arrow_n',

      responsive: [
        {
          breakpoint: 1200,
          settings: {
            slidesToShow: 3,
          }
        },
        {
          breakpoint: 992,
          settings: {
            slidesToShow: 2
          }
        },
        {
          breakpoint: 640,
          settings: {
            slidesToShow: 1
          }
        }
      ]
    });
  });





</script>



<script>
  document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter-box");
    const section = document.querySelector(".counter_main");

    if (!section) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            // Add "show" class with stagger
            counters.forEach((counter, index) => {
              setTimeout(() => {
                counter.classList.add("show");
              }, index * 150); // 150ms stagger
            });
          } else {
            // Remove "show" class when section is out of view
            counters.forEach(counter => counter.classList.remove("show"));
          }
        });
      },
      { threshold: 0.3 } // triggers when 30% of section is visible
    );

    observer.observe(section);
  });
</script>


<script>
  
  jQuery(document).ready(function ($) {
    const $slider = $("#distance-slider");
    const $bubble = $("#current-mile-value");
    const footerClinicTranslations = {
        miles: "<?php echo $is_spanish ? 'millas' : 'miles'; ?>"
    };

    function updateSlider() {
      const min = parseInt($slider.attr("min"));
      const max = parseInt($slider.attr("max"));
      const val = parseInt($slider.val());

      const percent = ((val - min) / (max - min)) * 96;

      // Update text
      // $bubble.text(val + " miles");
// $bubble.text(val + " " + footerClinicTranslations.miles);

      // Calculate thumb offset (for better centering)
      const sliderWidth = $slider.outerWidth();
      const bubbleWidth = $bubble.outerWidth();
      const left = (percent / 100) * sliderWidth - bubbleWidth / 2;

      // Move bubble with thumb
      $bubble.css("left", left + "px");

      // Update slider background fill
      $slider.css(
        "background",
        `linear-gradient(to right, #ffffff ${percent}%, #2aa6d6 ${percent}%)`
      );
    }

    $slider.on("input change", function () {
      updateSlider();
    });

    // Init
    updateSlider();
  });

</script>






<style>
  .counter-box {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
  }

  .counter-box.show {
    opacity: 1;
    transform: translateY(0);
  }
</style>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter-box");
    const section = document.querySelector(".counter_main");

    if (!section) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            // Add "show" class with stagger
            counters.forEach((counter, index) => {
              setTimeout(() => {
                counter.classList.add("show");
              }, index * 150); // 150ms stagger
            });
          } else {
            // Remove "show" class when section is out of view
            counters.forEach(counter => counter.classList.remove("show"));
          }
        });
      },
      { threshold: 0.3 } // triggers when 30% of section is visible
    );

    observer.observe(section);
  });
</script>

<!-- footer text convert for esponal page -->
<script>
jQuery(document).ready(function ($) {

  if (window.location.href.indexOf("/espanol/") > -1) {

    function replaceText(selector, oldText, newText) {
      $(selector).each(function () {
        const el = this;
        let changed = false;
        $(this).contents().filter(function () {
          return this.nodeType === 3 && this.nodeValue.trim().indexOf(oldText) !== -1;
        }).each(function () {
          this.nodeValue = this.nodeValue.replace(oldText, newText);
          changed = true;
        });
        if (changed) $(el).attr('lang', 'es');
      });
    }
    

  $('section.sage-cta-section-main.globe-section-footer-comman .cta-buttons.with_icons .btn-wpper a span.text:contains("Call: (855) 697-2439")')
    .text('Llama al: (855) 560-6149').attr('lang', 'es');

    $('.main-footer .copy-right p').attr('lang', 'es');

    $('.main-footer .copy-right p').text('Copyright � 2026 � Sage Dental Management, LLC. Todos los derechos reservados.');
    
    // Footer description
    $('.main-footer .col_div.col_1 p').attr('lang', 'es').text(
      'En Sage Dental, nuestro equipo de dentistas generales, especialistas e higienistas dentales ofrece una atenci\u00F3n integral, tanto general como especializada, en cada una de nuestras m\u00E1s de 150 cl\u00EDnicas.'
    );

    // Headings
    replaceText('.main-footer .col_div h2, .main-footer .col_div h3', 'Quick Links', 'Enlaces r\u00E1pidos');
    replaceText('.main-footer .col_div h2, .main-footer .col_div h3', 'Important Links', 'Enlaces importantes');
    replaceText('.main-footer .col_div h2, .main-footer .col_div h3', 'Get In Touch', 'Ponte en contacto');
    replaceText('.main-footer .soc h3, .main-footer h4', 'Stay Connected', 'Mantente conectado');
replaceText('.main-footer .footer_wraper .col_div.col_4 span a', 'Call Us:', 'Ll\u00E1manos:');
replaceText('.main-footer .footer_wraper .col_div.col_4 span a', 'Email:', 'Correo electr\u00F3nico:');
replaceText('.main-footer .cta-btn', 'BOOK AN APPOINTMENT TODAY!', '\u00A1RESERVA TU CITA HOY MISMO!');

    // Menu links
    replaceText('.main-footer a', 'Home', 'Inicio');
    replaceText('.main-footer a', 'Services', 'Servicios');
    replaceText('.main-footer a', 'About Us', 'Sobre nosotros');
    replaceText('.main-footer a', 'Affordability', 'Asequibilidad');
    replaceText('.main-footer a', 'Our Locations', 'Nuestras ubicaciones');
    replaceText('.main-footer a', 'Resources', 'Recursos');
    replaceText('.main-footer a', 'Kids', 'Ni\u00F1os');
    replaceText('.main-footer a', 'Careers', 'Carreras');
    replaceText('.main-footer a', 'Transitions', 'Transiciones');
    replaceText('.main-footer a', 'Pay My Bill', 'Pagar mi factura');

    // Important links
    replaceText('.main-footer a', 'Read Disclaimers', 'Leer descargos de responsabilidad');
    replaceText('.main-footer a', 'Website Accessibility', 'Accesibilidad del sitio web');
    replaceText('.main-footer a', 'Records Request', 'Solicitud de registros');
    replaceText('.main-footer a', 'Cookie Policy', 'Pol\u00EDtica de cookies');
    replaceText('.main-footer a', 'Privacy Policy', 'Pol\u00EDtica de privacidad');
    replaceText('.main-footer a', 'Terms of Services', 'T\u00E9rminos de servicio');
    replaceText('.main-footer a', 'Cancellation Policy', 'Pol\u00EDtica de cancelaci\u00F3n');
    replaceText('.main-footer a', 'Practices', 'Pr\u00E1cticas');
    replaceText('.main-footer a', 'Notice of Privacy', 'Aviso de privacidad');
    replaceText('.main-footer a', 'Cookie Preferences', 'Preferencias de cookies');

  }

});

jQuery(document).ready(function($) {
  // Run only on Spanish page
  if (window.location.href.indexOf("/espanol/") > -1) {
    // Update menu item URL
    $('#menu-item-43577 a').attr('href', 'https://sub.simpleseogroup.co/descargo-de-responsabilidad/');
  }
});

jQuery(document).ready(function($) {
  // Disable link clicks for all <a> that contain "Additional Dentistry Services"
  $("header nav.navbar>.nav_links>.menu-header-menu-container>ul.navbar-nav>li.menu-item-has-children>.sub-menu>li>.nav-link:contains('Additional Dentistry Services')").on('click', function(e) {
    e.preventDefault(); // stop click
  }).css({
    "pointer-events": "none",
    "cursor": "default"
  });
});

</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
    
// JS for map value redirect

jQuery(document).ready(function($) {
    $('.weston-hours_sec.grand-opening-weston .map-sec #main-search-btn').on('click', function(e) {
        e.preventDefault();
        var searchValue = $('.weston-hours_sec.grand-opening-weston .map-sec #location-search').val().trim();
        var milesValue = $('.weston-hours_sec.grand-opening-weston .map-sec #distance-slider').val();
        
        var redirectUrl = 'https://simpleseogroup.co/sage/find-locations/';
        var params = [];
        
        if (searchValue !== '') {
            params.push('search=' + encodeURIComponent(searchValue));
        }
        
        if (milesValue && milesValue !== '20') {
            params.push('miles=' + encodeURIComponent(milesValue));
        }
        
        if (params.length > 0) {
            redirectUrl += '?' + params.join('&');
        }
        
        window.location.href = redirectUrl;
    });
    
    $('.weston-hours_sec.grand-opening-weston .map-sec #location-search').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#main-search-btn').trigger('click');
        }
    });

    if (window.location.pathname.indexOf('/find-locations/') !== -1) {
        var urlParams = new URLSearchParams(window.location.search);
        var searchQuery = urlParams.get('search');
        var milesValue = urlParams.get('miles');
        
        if (searchQuery && searchQuery.trim() !== '') {
            var decodedSearch = decodeURIComponent(searchQuery);
            $('#location-search').val(decodedSearch);
        }
        
        if (milesValue && milesValue.trim() !== '') {
            var decodedMiles = decodeURIComponent(milesValue);
            $('#distance-slider').val(decodedMiles);
            
            var percent = ((decodedMiles - 10) / (100 - 10)) * 100;
            $('#distance-slider').css('background', 'linear-gradient(to right, rgb(255, 255, 255) ' + percent + '%, rgb(42, 166, 214) ' + percent + '%)');
            $('#current-mile-value').text(decodedMiles + ' miles');
            
            var sliderWidth = $('#distance-slider').width();
            var thumbWidth = 20;
            var percentPosition = percent / 100;
            var leftPosition = percentPosition * (sliderWidth - thumbWidth) + (thumbWidth / 2) - 10;
            $('#current-mile-value').css('left', leftPosition + 'px');
        }
        
        if ((searchQuery && searchQuery.trim() !== '') || (milesValue && milesValue.trim() !== '')) {
            setTimeout(function() {
                $('#main-search-btn').trigger('click');
                $('#location-search').trigger('change');
                $('#distance-slider').trigger('change');
                $(document).trigger('locationSearchTriggered', [searchQuery || '']);
                $('#location-filter-form').trigger('submit');
                console.log('Auto-populated search with: ' + (searchQuery || '') + ' and miles: ' + (milesValue || '20'));
            }, 500);
        }
    }
});
</script>

<script>


    // JS for map value redirect
    jQuery(document).ready(function ($) {

/* ================================
   STEP 1: STORE DATA (Curaechoice & Kids New Patient Pages)
=================================== */
if (window.location.pathname.indexOf('/curaechoice/') !== -1 || 
    window.location.pathname.indexOf('/kids-new-patient/') !== -1) {

    // Click handler for search button
    $(document).on('click', '.curchoice-sec-scroll .wrapper_main #main-search-btn, .weston-hours_sec.grand-opening-weston .map-sec #main-search-btn, .curchoice-sec-scroll .map-sec #main-search-btn', function (e) {
        e.preventDefault();

        // Get search value from appropriate field
        var searchValue = '';
        if ($('.curchoice-sec-scroll .wrapper_main #location-search').length) {
            searchValue = $('.curchoice-sec-scroll .wrapper_main #location-search').val().trim();
        } else {
            searchValue = $('.weston-hours_sec.grand-opening-weston #location-search, .curchoice-sec-scroll .map-sec #location-search').val().trim();
        }

        // Get miles value from appropriate field
        var milesValue = '';
        if ($('.curchoice-sec-scroll .wrapper_main #distance-slider').length) {
            milesValue = $('.curchoice-sec-scroll .wrapper_main #distance-slider').val();
        } else {
            milesValue = $('.weston-hours_sec.grand-opening-weston #distance-slider, .curchoice-sec-scroll .map-sec #distance-slider').val();
        }

        // Store in sessionStorage
        sessionStorage.setItem('location_search', searchValue);
        sessionStorage.setItem('location_miles', milesValue);
        sessionStorage.setItem('from_curaechoice', 'true');

        // Redirect
        window.location.href = 'https://simpleseogroup.co/sage/find-locations/';
    });

    // Enter key support - FIXED VERSION
    $(document).on('keydown', '.curchoice-sec-scroll .wrapper_main #location-search, .weston-hours_sec.grand-opening-weston #location-search, .curchoice-sec-scroll .map-sec #location-search', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            
            // Find the closest search button
            var $searchBtn = $(this).closest('.wrapper_main, .map-sec').find('#main-search-btn');
            
            // If not found in wrapper, try parent containers
            if (!$searchBtn.length) {
                $searchBtn = $(this).parents('.curchoice-sec-scroll, .weston-hours_sec').find('#main-search-btn');
            }
            
            // If still not found, try any #main-search-btn in the section
            if (!$searchBtn.length) {
                $searchBtn = $(this).closest('.curchoice-sec-scroll, .weston-hours_sec').find('#main-search-btn');
            }
            
            $searchBtn.trigger('click');
        }
    });
}

/* ================================
   STEP 2: AUTO FILL + AUTO SEARCH (Find Locations Page)
=================================== */
if (window.location.pathname.indexOf('/find-locations/') !== -1) {

    var fromCura = sessionStorage.getItem('from_curaechoice');

    if (fromCura === 'true') {

        var searchQuery = sessionStorage.getItem('location_search');
        var milesValue = sessionStorage.getItem('location_miles');

        console.log('Stored values:', searchQuery, milesValue);

        // Fill inputs
        if (searchQuery) {
            $('#location-search').val(searchQuery);
        }

        if (milesValue) {
            $('#distance-slider').val(milesValue);

            // Update slider UI (optional but useful)
            var percent = ((milesValue - 10) / (100 - 10)) * 100;
            $('#distance-slider').css(
                'background',
                'linear-gradient(to right, rgb(255,255,255) ' + percent + '%, rgb(42,166,214) ' + percent + '%)'
            );

            $('#current-mile-value').text(milesValue + ' miles');
        }

        /* 🔥 Reliable Auto Trigger */
        function triggerSearch() {

            if ($('#location-search').length && $('#main-search-btn').length) {

                // Trigger all possible events
                $('#location-search').trigger('change').trigger('keyup');
                $('#distance-slider').trigger('input').trigger('change');

                // Try button click
                $('#main-search-btn').trigger('click');

                // Try form submit (important)
                $('#location-filter-form').trigger('submit');

                console.log('Auto search triggered');

            } else {
                setTimeout(triggerSearch, 300);
            }
        }

        // Delay to ensure page + scripts fully loaded
        setTimeout(function () {

            // Force slider refresh
            $('#distance-slider').trigger('input').trigger('change');

            // Trigger search after map fully loaded
            triggerSearch();

        }, 1800);

        /* ================================
           STEP 3: CLEAR STORAGE (IMPORTANT)
        =================================== */
        sessionStorage.removeItem('location_search');
        sessionStorage.removeItem('location_miles');
        sessionStorage.removeItem('from_curaechoice');
    }
}

});



</script>

</body>

</html>