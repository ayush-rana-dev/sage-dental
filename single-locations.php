<?php get_header(); ?>
<script>
  jQuery('.lazy-service-img').each(function() {
    var imgSrc = jQuery(this).attr('data-src');
    jQuery(this).attr('src', imgSrc);
  });
</script>

<?php

$notification = get_field('notification');

?>

<section class="weston-hours_sec">
  <div class="container_main">

    <?php if ($notification) : ?>
      <div class="sage-notification">
        <span class="notification"><?php echo $notification; ?></span>
      </div>
    <?php endif; ?>

    <div class="wrapper_main">
      <div class="left_side">
        <h3 class="h3" style="font-weight:900;" tabindex="0"><?php echo get_field('location_title', $id); ?></h3>
        <?php if (get_field('location_below_header_title')) { ?>
          <p class="pt"><?php echo get_field('short_title'); ?> <span class="sage-n"><?php echo get_field('location_below_header_title'); ?></span></p>
        <?php } ?>
        <div class="location_sec">
          <?php
          $location_address_label = trim(preg_replace('/\s+/', ' ', get_field('address_1') . ' ' . get_field('city') . ', ' . get_field('state') . ' ' . get_field('zip')));
          $raw_phone = get_field('phone');
          $numbers = preg_replace('/\D/', '', $raw_phone);
          if (strlen($numbers) === 10) {
            $formatted_phone = sprintf(
              '(%s) %s-%s',
              substr($numbers, 0, 3),
              substr($numbers, 3, 3),
              substr($numbers, 6)
            );
          } else {
            $formatted_phone = $raw_phone;
          }
          ?>
          <a href="<?php echo esc_url(get_field('my_business_link')); ?>" aria-label="Location Address: <?php echo esc_attr($location_address_label); ?>">
            <span class="svg_wraper">
              <svg width="26" height="32" viewBox="0 0 26 32" fill="none" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <path
                  d="M24.4036 12.9518C24.4036 20.0992 16.4747 27.5428 13.8121 29.8418C13.5641 30.0283 13.2622 30.1292 12.9518 30.1292C12.6415 30.1292 12.3395 30.0283 12.0915 29.8418C9.42895 27.5428 1.5 20.0992 1.5 12.9518C1.5 9.9146 2.70653 7.00179 4.85416 4.85416C7.00179 2.70653 9.9146 1.5 12.9518 1.5C15.989 1.5 18.9018 2.70653 21.0495 4.85416C23.1971 7.00179 24.4036 9.9146 24.4036 12.9518Z"
                  fill="url(#paint0_linear_474_2909)" />
                <path
                  d="M12.9518 17.2462C15.3236 17.2462 17.2462 15.3236 17.2462 12.9518C17.2462 10.5801 15.3236 8.65738 12.9518 8.65738C10.5801 8.65738 8.65738 10.5801 8.65738 12.9518C8.65738 15.3236 10.5801 17.2462 12.9518 17.2462Z"
                  fill="url(#paint1_linear_474_2909)" />
                <path
                  d="M24.4036 12.9518C24.4036 20.0992 16.4747 27.5428 13.8121 29.8418C13.5641 30.0283 13.2622 30.1292 12.9518 30.1292C12.6415 30.1292 12.3395 30.0283 12.0915 29.8418C9.42895 27.5428 1.5 20.0992 1.5 12.9518C1.5 9.9146 2.70653 7.00179 4.85416 4.85416C7.00179 2.70653 9.9146 1.5 12.9518 1.5C15.989 1.5 18.9018 2.70653 21.0495 4.85416C23.1971 7.00179 24.4036 9.9146 24.4036 12.9518Z"
                  stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                <path
                  d="M12.9518 17.2462C15.3236 17.2462 17.2462 15.3236 17.2462 12.9518C17.2462 10.5801 15.3236 8.65738 12.9518 8.65738C10.5801 8.65738 8.65738 10.5801 8.65738 12.9518C8.65738 15.3236 10.5801 17.2462 12.9518 17.2462Z"
                  stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                <defs>
                  <linearGradient id="paint0_linear_474_2909" x1="1.5" y1="15.8146" x2="24.4036" y2="15.8146"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0D9DCD" />
                    <stop offset="1" stop-color="#1C689C" />
                  </linearGradient>
                  <linearGradient id="paint1_linear_474_2909" x1="1.5" y1="15.8146" x2="24.4036" y2="15.8146"
                    gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0D9DCD" />
                    <stop offset="1" stop-color="#1C689C" />
                  </linearGradient>
                </defs>
              </svg>
            </span>
            <span>
              <div class="address-wrapper-location">
                <div><?php echo get_field('address_1'); ?></div>
                <div><?php echo get_field('city'); ?>,
                  <?php echo get_field('state'); ?> <?php echo get_field('zip'); ?>
                </div>
              </div>
          </a>
          <a href="tel:<?php echo esc_attr($raw_phone); ?>" aria-label="Phone Number: <?php echo esc_attr($formatted_phone); ?>" class="sage-phn">
            <span class="svg_wraper">
              <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 20 20" fill="none"
                aria-hidden="true"> <!-- Phone body -->
                <path
                  d="M14.9175 12.9801C14.2765 12.3473 13.4762 12.3473 12.8392 12.9801L11.3897 14.4337C11.259 14.5685 11.1488 14.597 10.9896 14.5072C8.62954 13.123 6.40426 10.7018 5.10175 8.61532C5.03642 8.46016 5.04867 8.35808 5.17525 8.23151L6.61249 6.79834C7.27804 6.12872 7.27804 5.34476 6.60841 4.67105L4.2933 2.35186C3.65225 1.72715 2.85197 1.72715 2.21501 2.35594L0.757342 3.80544C0.0632169 4.77722 -0.0633588 6.41862 0.536855 8.31317C2.34975 11.9675 5.46923 15.675 10.1117 18.5781C13.6762 19.6152 14.55 19.6642 15.9179 18.7618L17.2449 17.4266C17.9022 16.7652 17.9022 15.9649 17.253 15.3116L14.9175 12.9801Z"
                  fill="#257CE1"></path> <!-- First wave -->
                <path
                  d="M14.1376 9.72592C13.9539 8.65615 13.4517 7.68437 12.684 6.91675C11.8715 6.10422 10.8426 5.59383 9.71156 5.43459"
                  fill="none" stroke="#257CE1" stroke-width="1" stroke-linecap="round">
                  <animate attributeName="opacity" values="0;1;0" dur="1.5s" repeatCount="indefinite"></animate>
                </path> <!-- Second wave -->
                <path
                  d="M18.1146 9.4646C17.7757 7.4843 16.8406 5.68366 15.4156 4.25866C13.9131 2.76017 12.0103 1.80881 9.91163 1.51483"
                  fill="none" stroke="#257CE1" stroke-width="1" stroke-linecap="round">
                  <animate attributeName="opacity" values="0;1;0" dur="1.5s" begin="0.3s" repeatCount="indefinite">
                  </animate>
                </path>
              </svg>
            </span>

            <span class="sage-formatted-number"><?php echo esc_html($formatted_phone); ?></span>
          </a>
        </div>

         <?php 
$custom_time_label = get_field('custom_time_label', $id); 
$custom_time_text  = get_field('custom_time_text', $id);
?>

<div class="clinic-hours" tabindex="0">
  <!-- <h4><?php //echo get_field('location_title', $id); ?> Hours</h4> -->
   <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$hours_title = $is_spanish
    ? 'Horario de'
    : 'Hours';
    
    $location_title = get_field('location_title', $id);
?>
<h3 class="clinic-hours-heading"> <?php if ($is_spanish) : ?>
        <?php echo esc_html($hours_title); ?> 
        <?php echo esc_html($location_title); ?>
    <?php else : ?>
        <?php echo esc_html($location_title); ?> 
        <?php echo esc_html($hours_title); ?>
    <?php endif; ?></h3>

  <div class="work_hours">

    <?php
    $show_hide = get_field('showhide_hours');

    if ($custom_time_label != '1') { // SHOW NORMAL HOURS

        $hours_data = [];
         $is_spanish = apply_filters('wpml_current_language', null) === 'es';

        if (have_rows('hours')) {
            while (have_rows('hours')) {
                the_row();

                $title = get_sub_field('title');
                $from  = get_sub_field('from');
                $to    = get_sub_field('to');

                   // Spanish: "a" | English: "-"
        $time = $is_spanish
                ? $from . ' a ' . $to
                : $from . ' - ' . $to;

                $hours_data[] = [
                    'day'  => $title,
                    'time' => $time
                ];
            }
        }

        // GROUP BY SAME TIME
        $grouped = [];

        foreach ($hours_data as $item) {
            $grouped[$item['time']][] = $item['day'];
        }

        // OUTPUT GROUPED DATA
        foreach ($grouped as $time => $days) {
            ?>
            
            <div class="hours-row">
              <div class="left">
                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path
                        d="M8.4873 3.99492V8.4873H11.4822M15.9746 8.4873C15.9746 12.6224 12.6224 15.9746 8.4873 15.9746C4.35218 15.9746 1 12.6224 1 8.4873C1 4.35218 4.35218 1 8.4873 1C12.6224 1 15.9746 4.35218 15.9746 8.4873Z"
                        stroke="black" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>

                <p tabindex="0">
                  <?php echo reset($days); ?>
                  <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';
?>
                  <?php if (count($days) > 1): ?>
                    <?php echo $is_spanish ? ' a ' : ' - '; ?>
                    <?php echo end($days); ?>
                  <?php endif; ?>
                </p>
              </div>

              <div class="right">
                <p><?php echo esc_html($time); ?></p>
              </div>
            </div>

            <?php
        }

    } else { 
        // CUSTOM HOURS BLOCK
        ?>

        <div class="clinic-card-hours-row">
          <div class="clinic-card-icon-circle">
            <i class="fa-regular fa-clock"></i>
          </div>
          <div class="clinic-card-hours-text cutom-hours">
            <?php echo $custom_time_text; ?>
          </div>
        </div>

    <?php } ?>

  </div>
</div>



        <div class="btn_main">
          <div class="btn-wpper">
            <!-- <a class="animate-btn-main" href="<?php //echo site_url(); ?>/find-locations" aria-label="Search More Locations">
              <span class="text"> Search More Locations </span>
              <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                aria-hidden="true">
                <path
                  d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                  fill="white"></path>
              </svg>
            </a> -->
            <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$locations_url = $is_spanish
    ? site_url('/es/buscar-ubicaciones/')
    : site_url('/find-locations');

$locations_text = $is_spanish
    ? 'Buscar más ubicaciones'
    : 'Search More Locations';

$locations_aria = $is_spanish
    ? 'Buscar más ubicaciones'
    : 'Search More Locations';
?>

<a class="animate-btn-main"
   href="<?php echo esc_url($locations_url); ?>"
   aria-label="<?php echo esc_attr($locations_aria); ?>">

    <span class="text">
        <?php echo esc_html($locations_text); ?>
    </span>

    <svg xmlns="http://www.w3.org/2000/svg"
         width="23"
         height="15"
         viewBox="0 0 23 15"
         fill="none"
         aria-hidden="true">
        <path
            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
            fill="white">
        </path>
    </svg>
</a>
          </div>
          <div class="btn-wpper">
            <!-- <a class="main-btn animate-btn-main" href="<?php //echo site_url(); ?>/book-an-appointment/"
              aria-label="Book an appointment">
              <span class="text"> Book now </span>
              <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                aria-hidden="true">
                <path
                  d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                  fill="white"></path>
              </svg>

            </a> -->
           <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$appointment_url = $is_spanish
    ? site_url('/es/agenda-una-cita/')
    : site_url('/book-an-appointment/');

$appointment_text = $is_spanish
    ? 'Agenda tu cita'
    : 'Book now';

$appointment_aria = $is_spanish
    ? 'Agenda tu cita dental'
    : 'Book now - Book an appointment';
?>

<a class="main-btn animate-btn-main"
   href="<?php echo esc_url($appointment_url); ?>"
   aria-label="<?php echo esc_attr($appointment_aria); ?>">

    <span class="text"><?php echo esc_html($appointment_text); ?></span>

    <svg xmlns="http://www.w3.org/2000/svg"
         width="23"
         height="15"
         viewBox="0 0 23 15"
         fill="none"
         aria-hidden="true">
        <path
            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
            fill="white">
        </path>
    </svg>

</a>
          </div>
        </div>

      </div>
      <div class="img_sec">
        <?php
        $loc_thumb_id = get_post_thumbnail_id(get_the_ID());
        $loc_thumb_alt = $loc_thumb_id ? trim((string) get_post_meta($loc_thumb_id, '_wp_attachment_image_alt', true)) : '';
        $loc_page_title = trim((string) get_the_title());
        if ($loc_thumb_alt !== '' && strlen($loc_thumb_alt) > 25 && strcasecmp($loc_thumb_alt, $loc_page_title) !== 0) {
          $hero_img_alt = $loc_thumb_alt;
        } elseif (stripos($loc_page_title, 'Fort Myers') !== false) {
          $hero_img_alt = 'Exterior view of the Sage Dental of Fort Myers clinic building with cream walls, gray standing-seam metal roof with dormer windows, palm trees, and paved front parking lot with accessible parking spaces';
        } else {
          $hero_img_alt = 'Exterior view of the Sage Dental of ' . $loc_page_title . ' clinic building and parking lot';
        }
        echo get_the_post_thumbnail(
          get_the_ID(),
          'full',
          array(
            'class' => 'img-fluid d-size',
            'alt' => $hero_img_alt,
            'width' => '588',
            'height' => '588'
          )
        );
        ?>

      </div>
    </div>
  </div>
</section>

<section class="slider-sec main_gray_svg common_svg_side ">
  <svg class="top-svg" xmlns="http://www.w3.org/2000/svg" width="195" height="130" viewBox="0 0 195 130" fill="none"
    aria-hidden="true">
    <path
      d="M195 129.083C192.99 129.121 190.894 129.122 188.72 129.083H0V0C27.2356 101.645 133.341 128.108 188.72 129.083H195Z"
      fill="black" />
  </svg>
  <div class="container container_main">
    <!-- <h2 class="h2" tabindex="0"><?php // echo get_field('location_title', $id); ?> - New Patient Offers</h2> -->
     <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$offers_heading = $is_spanish
    ? get_field('location_title', $id) . ' - Ofertas para nuevos pacientes'
    : get_field('location_title', $id) . ' - New Patient Offers';
?>

<h2 id="sage-location-offers-heading" class="h2" tabindex="0">
    <?php echo esc_html($offers_heading); ?>
</h2>
    <div class="slider-wrpper swiper my-carousel__swiper" role="region" aria-roledescription="carousel" aria-labelledby="sage-location-offers-heading">
      <div class="swiper-wrapper">
        <?php
        $featured_posts = get_field('offers');
        if ($featured_posts):
          $counts = 1; ?>

          <?php foreach ($featured_posts as $post):
            setup_postdata($post);
            $img = get_field('offer_image');
            $offer_url = get_field('offer-url');
            if (!is_array($img) || empty($img['url'])) continue;
            $raw_alt = trim((string)($img['alt'] ?? ''));
            $raw_title = trim((string)($img['title'] ?? ''));
            $post_title = trim((string)get_the_title($post));
            $is_generic_alt = ($raw_alt === '' || strcasecmp($raw_alt, 'CTA Click') === 0 || strcasecmp($raw_alt, 'Learn More') === 0);
            $is_file_alt = preg_match('/\s*\(\d+\)\s*$/', $raw_alt) || (strpos($raw_alt, ' ') === false && preg_match('/[-_]/', $raw_alt)) || preg_match('/[-_].*[-_]/', $raw_alt);
            $clean_text = function($s) {
                $s = preg_replace('/\s*\(\d+\)\s*$/', '', (string)$s);
                return ucwords(trim(preg_replace('/(?<=[A-Za-z0-9])[-_]+(?=[A-Za-z0-9])/', ' ', $s)));
            };
            if (!$is_generic_alt && !$is_file_alt) {
                $offer_label = $raw_alt;
            } elseif ($post_title !== '' && strcasecmp($post_title, 'CTA Click') !== 0 && !preg_match('/^view\s/i', $post_title)) {
                $offer_label = $clean_text($post_title);
            } elseif (!$is_generic_alt) {
                $offer_label = $clean_text($raw_alt);
            } elseif ($raw_title !== '' && strcasecmp($raw_title, 'CTA Click') !== 0) {
                $offer_label = $clean_text($raw_title);
            } else {
                $slug = basename(parse_url((string)$offer_url, PHP_URL_PATH) ?: '');
                $clean = $clean_text($slug);
                $offer_label = $clean ? ('View ' . $clean . ' special offer') : ('View Sage Dental special offer ' . $counts);
            }
          ?>
            <div class="swiper-slide">
              <div class="slide swiper-card swiper-card--<?php echo $counts; ?>">
                <a href="<?php echo esc_url($offer_url); ?>" aria-label="<?php echo esc_attr($offer_label); ?>">
                  <img src="<?php echo esc_url($img['url']); ?>" alt="<?php echo esc_attr($offer_label); ?>" />
                  <span class="sage-offer-card-label"><?php echo esc_html($offer_label); ?></span>
                </a>
              </div>
            </div>

        <?php
            $counts++;
          endforeach;
          wp_reset_postdata();
        endif; ?>


      </div>
      <!-- <p><span>*</span>Offers subject to Sage Dental's <a href="https://sub.simpleseogroup.co/disclaimers/"
          target="_blank" aria-label="Terms & Disclaimers">terms & disclaimers</a>.</p> -->

       <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

if ($is_spanish) :
?>
    <p>
        <span>*</span>
        Las ofertas están sujetas a los
        <a href="<?php echo esc_url(site_url('/es/avisos-legales-sobre-las-ofertas-de-sage-dental/')); ?>"
           target="_blank"
           rel="noopener"
           aria-label="Leer los términos y avisos legales de Sage Dental">
            términos y avisos legales
        </a>
        de Sage Dental.
    </p>
<?php else : ?>
    <p>
        <span>*</span>
        Offers subject to Sage Dental's
        <a href="<?php echo esc_url(site_url('/disclaimers/')); ?>"
           target="_blank"
           rel="noopener"
           aria-label="Read Sage Dental's terms &amp; disclaimers">
            terms & disclaimers
        </a>.
    </p>
<?php endif; ?>

      <div class="slider_btn sage-carousel-controls">
        <button type="button" class="slider_arrow prev_arrow my-carousel__control--prev" aria-label="Previous offer">
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
            aria-hidden="true">
            <path d="M10.2417 19.4834L1 10.2417L10.2417 1" stroke="#257CE1" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </button>

        <button type="button" class="slider_arrow sage-carousel-toggle" data-offers-toggle="true" aria-label="Start slide rotation">&#9654;</button>

        <button type="button" class="slider_arrow next_arrow my-carousel__control--next" aria-label="Next offer">
          <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
            aria-hidden="true">
            <path d="M1 19.4834L10.2417 10.2417L1 1" stroke="#257CE1" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </button>
      </div>
    </div>


</section>

<!--<div class="location-descriptions">-->
<!--    <div class="container_main">-->
<!--       <?php // echo get_field('location_description'); 
            ?>-->

<!--    </div>-->
<!--</div>-->

<div class="single-location-meet-members members meet-members" role="region" aria-roledescription="carousel" aria-labelledby="sage-location-team-heading">
  <div class="container_main">
    <div class="top-title">
      <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$team_heading = $is_spanish
    ? 'Conoce al equipo de ' . get_field('location_title', $id)
    : 'Meet The ' . get_field('location_title', $id) . ' Team';
?>

<h2 id="sage-location-team-heading" class="h2" tabindex="0">
    <?php echo esc_html($team_heading); ?>
</h2>
      <!-- <h2 class="h2" tabindex="0">Meet The <?php // echo get_field('location_title', $id); ?> Team</h2> -->
    </div>
    <div class="sage-dentists-slider">

      <?php
      $our_dentists = get_field('dentists');
      if ($our_dentists):
        $i = 1;
        foreach ($our_dentists as $post):
          setup_postdata($post); ?>
<?php $choose_your_doctor_language = get_field('choose_your_doctor_language', $dentist_id); ?>
<?php if (!in_array('Spanish', (array) $choose_your_doctor_language)): ?>
          <div class="slide">
            <div class="main_inner">
              <div class="wrapper">
                <div class="img_wraper">
                  <a class="img" href="#dentists-<?php echo $i; ?>" aria-label="Visit <?php the_title(); ?>'s bio">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                    <?php endif; ?>
                    <div class="dis">
                      <h3><?php the_title(); ?></h3>
                      <em><?php echo get_field('dental_heading'); ?></em>
                    </div>
                  </a>


                </div>

              </div>
            </div>
          </div>
          <?php endif; ?>
      <?php $i++;
        endforeach;
        wp_reset_postdata();
      endif; ?>


    </div>




  </div>
</div>






<div class="services sage-services">
  <div class="container_main">
    <div class="top-title">
      <!-- <h2 class="h2" tabindex="0"><?php echo get_field('location_title', $id); ?> Specializes In</h2> -->
       <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$specializes_in = $is_spanish
    ? 'se especializa en'
    : 'Specializes In';
?>

<h2 id="sage-location-specializes-heading" class="h2" tabindex="0">
    <?php echo esc_html(get_field('location_title', $id)); ?> <?php echo esc_html($specializes_in); ?>
</h2>
      <div class="btn-wpper desktop_bnt">
        <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$appointment_urls = $is_spanish
    ? site_url('/es/agenda-una-cita/')
    : site_url('/book-an-appointment/');

$appointment_texts = $is_spanish
    ? 'Agenda tu cita'
    : 'Book now';

$appointment_arias = $is_spanish
    ? 'Agenda tu cita dental'
    : 'Book now - Book an appointment';
?>
        <a class="animate-btn-main" href="<?php echo esc_url($appointment_urls); ?>"
          aria-label="<?php echo $appointment_arias; ?>">
          <span class="text"><?php echo $appointment_texts; ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
            aria-hidden="true">
            <path
              d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
              fill="white"></path>
          </svg>
        </a>
      </div>
    </div>
    <div class="data-serice-ul" role="region" aria-roledescription="carousel" aria-labelledby="sage-location-specializes-heading">
      <?php
      $dental_service = get_field('dental _serv');
      if ($dental_service): ?>
        <div class="new_location_slider">
          <?php foreach ($dental_service as $post):
            setup_postdata($post); ?>
            <div>
              <a href="<?php the_permalink(); ?>"
                aria-label="Learn more about our <?php the_title(); ?> service"><img
                  data-lazy="<?php $icon = get_field('service_icon');
                              echo $icon['url']; ?>"
                  alt="Learn more about our <?php the_title(); ?> service" aria-hidden="true" loading="lazy"
                  class="lazy-service-img">
                <h3 class="title-servies-single-loc"><?php the_title(); ?></h3>
              </a>
            </div>
          <?php endforeach; ?>

        </div>
        <div class="slider_btn_new">
          <button type="button" class="slider_arrow prev_arrow_p my-carousel__control--prev" aria-label="Previous specialty">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
              aria-hidden="true">
              <path d="M10.2417 19.4834L1 10.2417L10.2417 1" stroke="#257CE1" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg>
          </button>

          <button type="button" class="slider_arrow next_arrow_n my-carousel__control--next" aria-label="Next specialty">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="21" viewBox="0 0 12 21" fill="none"
              aria-hidden="true">
              <path d="M1 19.4834L10.2417 10.2417L1 1" stroke="#257CE1" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="sage-carousel-controls sage-specialties-controls">
          <button type="button" class="sage-carousel-toggle" data-specialties-toggle="true" aria-label="Start slide rotation">&#9654;</button>
        </div>
      <?php wp_reset_postdata();
      endif; ?>
    </div>

    <div class="btn-wpper mobile_bnt mt-5 mx-auto d-block">
      <a class="animate-btn-main" href="<?php echo esc_url($appointment_urls); ?>"
          aria-label="<?php echo $appointment_arias; ?>">
          <span class="text"><?php echo $appointment_texts; ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
            aria-hidden="true">
            <path
              d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
              fill="white"></path>
          </svg>
        </a>
    </div>
  </div>
</div>

<!--animation scollar section-->
<?php
$section = get_field('location_scroll_section');

if ($section && !empty($section['scroll_rows'])):
?>

  <section class="service-page-scroll-sec secroll_sec_new Location_sec">
    <div class="container_main">
      <div class="main_wrapper">

        <?php
        $count = 0;
        ?>
        <?php foreach ($section['scroll_rows'] as $row):
          $count++;

          $layout = strtolower(str_replace(' ', '_', $row['row_layout']));

          $image = $row['row_image'];
          $heading = $row['heading'];
          $desc = $row['description'];
          $btn_text = $row['button_text'];
          $btn_link = $row['button_link'];
          $show_icon = $row['show_icon'];
          $icon_pos = $row['icon_position'];
          $svg_icon = $row['svg_icon'];
          $add_svg_line = $row['add_svg_line'];
          $blank_line_svg = $row['blank_line_svg'];
          $fill_line_svg = $row['fill_line_svg'];
        ?>
          <div class="main-row row-count-<?php echo $count; ?>">
            <?php if ($add_svg_line): ?>
              <div class="svg-wrap-new" aria-hidden="true">
                <?php echo preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string)$blank_line_svg); ?>
                <?php echo preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string)$fill_line_svg); ?>
              </div>
            <?php endif; ?>
            <div class="left">
              <?php if ($layout === 'image_left'): ?>
                <?php if (!empty($image['url'])): ?>
                  <div class="img-div">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="inro" tabindex="0">
                  <h2 class="h2"><?php echo $heading; ?></h2>
                  <p class="small-p"><?php echo $desc; ?></p>

                  <?php if ($btn_text && $btn_link): ?>
                    <div class="btn-wpper">
                      <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>"
                        aria-label="<?php echo esc_html($btn_text); ?>">
                        <span class="text"><?php echo esc_html($btn_text); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                          aria-hidden="true">
                          <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                        </svg>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="right">
              <?php if ($layout === 'image_right'): ?>
                <?php if (!empty($image['url'])): ?>
                  <div class="img-div">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="inro" tabindex="0">
                  <h2 class="h2"><?php echo $heading; ?></h2>
                  <p class="small-p"><?php echo $desc; ?></p>

                  <?php if ($btn_text && $btn_link): ?>
                    <div class="btn-wpper">
                      <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>"
                        aria-label="<?php echo esc_attr($btn_text); ?>">
                        <span class="text"> <?php echo esc_html($btn_text); ?> </span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
                          aria-hidden="true">
                          <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                        </svg>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <?php if ($show_icon && $svg_icon): ?>
              <span class="icon-comon icon_<?php echo esc_attr($icon_pos); ?>" aria-hidden="true">
                <?php echo preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string)$svg_icon); ?>
              </span>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

<?php endif; ?>

<?php
$insurance_providers_group = get_field('location_insurance_providers_group');
$insurance_providers_heading = $insurance_providers_group['insurance_providers_heading'];
$insurance_providers_content = $insurance_providers_group['insurance_providers_content'];
$insurance_providers_link = $insurance_providers_group['insurance_providers_link'];
?>
<section class="sage-services sage-location-servives location-main-services">
  <div class="container container_main">
    <div class="sage-location-wrapper" tabindex="0">
      <?php if (!empty($insurance_providers_heading)): ?>
        <h2 class="h2" ><?php echo $insurance_providers_heading; ?></h2>
      <?php endif; ?>
      <?php if (!empty($insurance_providers_content)): ?>
        <p class="small-p"><?php echo $insurance_providers_content; ?></p>
      <?php endif; ?>
      <div class="btn-wpper">
        <?php if (!empty($insurance_providers_link['url']) && !empty($insurance_providers_link['title'])): ?>
          <a class="animate-btn-main" href="<?php echo $insurance_providers_link['url']; ?>"
            aria-label="<?php echo $insurance_providers_link['title']; ?>">
            <span class="text"><?php echo $insurance_providers_link['title']; ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
              aria-hidden="true">
              <path
                d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                fill="white"></path>
            </svg>
          </a>
        <?php endif; ?>
      </div>
    </div>
</section>

<!-- few dental sec start -->
<?php
$heading = get_field('heading', 'option');
$sub_heading = get_field('sub_heading', 'option');
$content = get_field('content', 'option');
$button_label = get_field('button_label', 'option');
$button_link = get_field('button_link', 'option');
$form_heading = get_field('form_heading', 'option');
?>
<section class="few_dental few_dental_location location_insurance_form">
  <div class="container container_main">
    <div class="wrapper">

      <div class="left">
        <h2 class="h2" tabindex="0"><?php echo $heading; ?></h2>
        <p class="small-p" tabindex="0"><?php echo $sub_heading; ?></p>
        <p class="small-p smal-last" tabindex="0"><?php echo $content; ?></p>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>" aria-label="<?php echo esc_attr($button_label ?: 'MORE ON SAGECARE+'); ?>">
            <span class="text"><?php echo $button_label; ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none"
              aria-hidden="true">
              <path
                d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                fill="white"></path>
            </svg>
          </a>
        </div>
      </div>

      <div class="right">
        <div class="insurance_box">
          <svg xmlns="http://www.w3.org/2000/svg" width="101" height="94" viewBox="0 0 101 94" fill="none"
            aria-hidden="true">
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
              stroke="white" stroke-width="1.4" mask="url(#path-1-inside-1_740_635)" />
            <path
              d="M51.5232 85.8708C51.3036 85.8704 51.0861 85.8271 50.8831 85.7435L31.6934 77.7774C31.4901 77.6929 31.3054 77.5692 31.1499 77.4133C30.9944 77.2574 30.8711 77.0724 30.7871 76.8689C30.703 76.6654 30.6599 76.4473 30.6602 76.2271C30.6604 76.0069 30.7041 75.789 30.7886 75.5856C30.8731 75.3823 30.9968 75.1976 31.1527 75.0421C31.3085 74.8866 31.4935 74.7633 31.697 74.6793C31.9006 74.5953 32.1186 74.5521 32.3388 74.5524C32.559 74.5527 32.777 74.5963 32.9803 74.6808L50.4843 81.9464C51.2182 78.4912 49.3281 75.8035 44.8373 73.9435L34.9744 69.8482C34.5637 69.6775 34.2377 69.3507 34.068 68.9397C33.8983 68.5287 33.8988 68.0671 34.0695 67.6564C34.2402 67.2458 34.5669 66.9198 34.978 66.7501C35.389 66.5804 35.8506 66.5809 36.2613 66.7516L46.1208 70.8469C53.0279 73.7089 55.5615 78.8063 53.0715 84.8286C52.9877 85.0325 52.8643 85.2178 52.7084 85.3737C52.5525 85.5296 52.3672 85.653 52.1633 85.7368C51.9616 85.8257 51.7436 85.8713 51.5232 85.8708ZM32.7457 16.8873C27.4741 16.8873 26.033 13.288 25.6979 12.0815C25.0846 9.86628 25.594 7.09474 27.5076 6.29378L42.4579 0.123999C42.6603 0.042712 42.8764 0.000633207 43.0946 0H60.6555C63.9298 0 67.1269 0.730587 70.1599 2.17165L81.8995 7.8756C84.9124 9.32002 88.1196 10.054 91.4206 10.054H98.8639C99.3083 10.054 99.7345 10.2305 100.049 10.5447C100.363 10.859 100.54 11.2852 100.54 11.7296C100.54 12.174 100.363 12.6002 100.049 12.9145C99.7345 13.2287 99.3083 13.4053 98.8639 13.4053H91.4206C87.6192 13.4072 83.8668 12.5478 80.445 10.8918L68.7087 5.19454C66.197 3.98599 63.4462 3.35613 60.6589 3.35132H43.4297L28.7912 9.39039C28.7912 9.53115 28.5934 10.8281 29.2369 11.9307C30.2222 13.6198 32.4843 13.6734 34.2069 13.422C36.7036 13.0366 38.7681 12.3429 40.5878 11.7296L41.2782 11.4984C41.4879 11.4257 41.7099 11.3954 41.9314 11.4092C42.1528 11.423 42.3694 11.4807 42.5684 11.5789C42.7674 11.6771 42.9449 11.8138 43.0906 11.9811C43.2364 12.1485 43.3474 12.3431 43.4173 12.5537C43.4872 12.7643 43.5146 12.9867 43.4979 13.208C43.4811 13.4293 43.4206 13.645 43.3198 13.8427C43.219 14.0404 43.08 14.2161 42.9107 14.3597C42.7414 14.5032 42.5454 14.6117 42.3339 14.6788L41.6569 14.9033C39.7064 15.5602 37.4979 16.3042 34.7029 16.7331C34.0553 16.8338 33.4011 16.8853 32.7457 16.8873ZM77.9483 35.0045C71.6143 35.0045 65.9774 31.8409 63.3768 26.2509C63.2089 25.8504 63.2027 25.4005 63.3595 24.9955C63.5162 24.5906 63.8238 24.2621 64.2176 24.0791C64.6114 23.8961 65.0607 23.8728 65.4714 24.014C65.882 24.1553 66.2219 24.4501 66.4198 24.8366C69.7007 31.9012 78.2298 32.9099 84.5806 30.2859C84.7854 30.2046 85.0037 30.1625 85.224 30.1619H98.8639C99.3083 30.1619 99.7345 30.3384 100.049 30.6527C100.363 30.9669 100.54 31.3931 100.54 31.8375C100.54 32.2819 100.363 32.7081 100.049 33.0224C99.7345 33.3366 99.3083 33.5132 98.8639 33.5132H85.5491C83.0021 34.5219 80.4216 35.0045 77.9483 35.0045Z"
              stroke="white" stroke-width="1.4" mask="url(#path-1-inside-1_740_635)" />
            <path
              d="M64.9217 27.2127C64.701 27.2129 64.4823 27.1696 64.2783 27.0854L54.4187 22.99C47.5116 20.128 44.978 15.0307 47.4681 9.00835C47.551 8.80378 47.6739 8.61774 47.8294 8.46106C47.9849 8.30438 48.17 8.18017 48.3739 8.09567C48.5779 8.01116 48.7966 7.96804 49.0173 7.9688C49.2381 7.96957 49.4565 8.01421 49.6598 8.10014L68.8495 16.0662C69.0528 16.1507 69.2375 16.2744 69.393 16.4303C69.5485 16.5862 69.6718 16.7712 69.7558 16.9747C69.8399 17.1782 69.883 17.3963 69.8827 17.6165C69.8825 17.8367 69.8388 18.0547 69.7543 18.258C69.6698 18.4613 69.5461 18.646 69.3902 18.8015C69.2344 18.957 69.0494 19.0803 68.8459 19.1643C68.6423 19.2484 68.4243 19.2915 68.2041 19.2912C67.9839 19.291 67.7659 19.2473 67.5626 19.1628L50.0586 11.8972C49.3247 15.3524 51.2148 18.0401 55.7056 19.9001L65.5685 23.9954C65.772 24.0798 65.9567 24.2035 66.1123 24.3593C66.2679 24.5152 66.3913 24.7002 66.4753 24.9038C66.5593 25.1073 66.6024 25.3254 66.6021 25.5457C66.6018 25.7659 66.558 25.9839 66.4734 26.1872C66.3435 26.4912 66.1273 26.7505 65.8514 26.9328C65.5756 27.1151 65.2524 27.2124 64.9217 27.2127ZM72.1036 73.8463C71.7725 73.8462 71.4487 73.748 71.1733 73.5641C70.898 73.3802 70.6832 73.1188 70.5563 72.8129C70.4294 72.5071 70.3959 72.1704 70.4601 71.8456C70.5244 71.5207 70.6834 71.2222 70.9172 70.9876C71.5741 70.3341 72.7504 70.2168 73.4039 70.8703C74.0574 71.5238 74.1747 72.4689 73.5212 73.1224L73.2866 73.357C73.1313 73.5124 72.9469 73.6356 72.7439 73.7196C72.5409 73.8036 72.3233 73.8466 72.1036 73.8463ZM28.5365 23.5765C28.2041 23.5765 27.8792 23.4776 27.6032 23.2924C27.3272 23.1072 27.1125 22.8441 26.9864 22.5366C26.8603 22.2291 26.8285 21.891 26.8951 21.5653C26.9616 21.2397 27.1235 20.9412 27.3602 20.7078L27.5981 20.4732C27.7539 20.3146 27.9397 20.1887 28.1446 20.1026C28.3496 20.0166 28.5696 19.9721 28.7919 19.9719C29.0142 19.9717 29.2343 20.0158 29.4394 20.1015C29.6445 20.1872 29.8305 20.3128 29.9866 20.4711C30.1426 20.6294 30.2657 20.8172 30.3485 21.0235C30.4312 21.2298 30.4722 21.4505 30.4688 21.6727C30.4655 21.895 30.418 22.1144 30.329 22.3181C30.2401 22.5218 30.1115 22.7058 29.9507 22.8593L29.7128 23.0939C29.3999 23.404 28.977 23.5775 28.5365 23.5765Z"
              stroke="white" stroke-width="1.4" mask="url(#path-1-inside-1_740_635)" />
          </svg>
          <p class="small-p" tabindex="0"><?php echo $form_heading; ?></p>

          <form id="insurance-search-form" class="search-container">
            <div class="search-container">
              <div class="inner">
                <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$insurance_placeholder = $is_spanish
    ? 'Ingresa tu proveedor de seguro'
    : 'Enter Your Insurance Provider';
?>

<input
    type="text"
    id="insurance-search-input"
    placeholder="<?php echo esc_attr($insurance_placeholder); ?>"
    class="search-input"
    autocomplete="off"
    aria-describedby="insurance-error"
    aria-invalid="false"
>
                <button type="submit" class="search-button" aria-label="Search Insurance ">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none"
                    aria-hidden="true">
                    <path
                      d="M19 19L14.66 14.66M17 9C17 13.4183 13.4183 17 9 17C4.58172 17 1 13.4183 1 9C1 4.58172 4.58172 1 9 1C13.4183 1 17 4.58172 17 9Z"
                      stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </button>
              </div>
            </div>
            <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$searching_text = $is_spanish
    ? 'Buscando proveedores de seguros...'
    : 'Searching for insurance providers...';

$search_error = $is_spanish
    ? 'Ingrese al menos 2 caracteres para buscar'
    : 'Please enter at least 2 characters to search';
?>
            <p id="insurance-error" class="search-error" style="color:#B71C1C;margin-top:6px;" role="alert" aria-live="assertive" aria-atomic="true"></p>

            <!-- Suggestions Dropdown -->
            <div id="insurance-suggestions" class="suggestions-dropdown" style="display:none;">
              <ul id="suggestions-list" tabindex="0"></ul>
            </div>
          </form>


          <div id="search-loading" style="display:none;text-align:center; margin:20px 0;">
            <div class="spinner">
              <img src="<?php echo includes_url('images/spinner.gif'); ?>" aria-hidden="true"
                alt="<?php echo includes_url('alt'); ?>">
              <span><?php echo esc_html($searching_text); ?></span>
            </div>
          </div>

          <!-- Result Popup Modal -->
          <div id="insurance-result-modal" class="insurance-modal" style="display:none;">
            <div class="insurance-modal-content">
              <span class="insurance-modal-close">&times;</span>
              <div id="insurance-result-content" tabindex="0"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- few dental sec end -->




<!-- logo slider start -->
<section class="slider_sec location_insurance" role="region" aria-roledescription="carousel" aria-label="Accepted dental insurance providers">
  <div class="logo-slider">
    <?php
    $our_dental_insurance_group = get_field('location_our_dental_insurance_group');
    $our_dental_insurance_images = $our_dental_insurance_group['our_dental_insurance_images'];
    ?>
    <?php
    if ($our_dental_insurance_group && !empty($our_dental_insurance_group['our_dental_insurance_images'])):
      foreach ($our_dental_insurance_group['our_dental_insurance_images'] as $our_dental_insurance_more):
        $our_dental_insurance_image = $our_dental_insurance_more['our_dental_insurance_image'] ?? '';
        if (!empty($our_dental_insurance_image['url'])) :
          $alt_raw = trim((string)($our_dental_insurance_image['alt'] ?? ''));
          if (strcasecmp($alt_raw, 'Aetna Inscurance') === 0) $alt_raw = 'Aetna Insurance';
          if ($alt_raw === '' || strcasecmp($alt_raw, 'Insurance Logo') === 0) {
              $fname = pathinfo(parse_url($our_dental_insurance_image['url'], PHP_URL_PATH) ?: '', PATHINFO_FILENAME);
              $clean_name = ucwords(trim(preg_replace('/\d+$/', '', str_replace(['-', '_'], ' ', $fname))));
              $alt = $clean_name ? ($clean_name . ' Insurance') : 'Accepted Dental Insurance Provider';
          } else {
              $alt = $alt_raw;
          }
    ?>
        <div class="slide">
          <div class="img">
            <img src="<?php echo esc_url($our_dental_insurance_image['url']); ?>" alt="<?php echo esc_attr($alt); ?>" />

          </div>
        </div>
    <?php
        endif;
      endforeach;
    endif;
    ?>
  </div>
</section>
<!-- logo slider end -->

<!--New Card DMA and Nearest location section -->

<?php
global $wpdb;

$current_location_id = get_the_ID();

/**
 * ====================================
 * DMA CARD
 * ====================================
 */

$dma_location = get_field('dma_location', $current_location_id);

$dma_title = '';
$dma_count = 0;
$dma_locations_data = array();

if (!empty($dma_location)) {

    // Relationship field may return object or array
    if (is_array($dma_location)) {
        $dma_location = reset($dma_location);
    }

    $dma_id = is_object($dma_location)
        ? $dma_location->ID
        : $dma_location;

    $dma_title = get_the_title($dma_id);

    // ===== GET LOCATIONS FROM DMA =====
    $dma_locations = get_field('locations', $dma_id);

    $dma_count = !empty($dma_locations)
        ? count($dma_locations)
        : 0;
    
    
    // ===== BUILD DATA FOR DMA MAP =====
    if (!empty($dma_locations)) {
        foreach ($dma_locations as $dma_loc) {
            $loc_id = is_object($dma_loc) ? $dma_loc->ID : $dma_loc;
            
            $latitude = get_post_meta($loc_id, 'latitude', true);
            $longitude = get_post_meta($loc_id, 'longitude', true);
            
            if (empty($latitude) || empty($longitude)) {
                $latitude = get_field('latitude', $loc_id);
                $longitude = get_field('longitude', $loc_id);
            }

            if (empty($latitude) || empty($longitude)) {
                $zip = get_field('zip', $loc_id);
                if ($zip) {
                    $loc_sql = $wpdb->prepare(
                        "SELECT z.lat, z.lng 
                        FROM wpgq_uszips z
                        WHERE z.zip = %s
                        LIMIT 1",
                        $zip
                    );
                    $loc_coords = $wpdb->get_row($loc_sql);
                    if ($loc_coords) {
                        $latitude = floatval($loc_coords->lat);
                        $longitude = floatval($loc_coords->lng);
                    }
                }
            }
            
            if (!empty($latitude) && !empty($longitude)) {
                $l_address = get_field('address_1', $loc_id);
                $l_city    = get_field('city', $loc_id);
                $l_state   = get_field('state', $loc_id);
                $l_zip     = get_field('zip', $loc_id);
                
                $dma_locations_data[] = array(
                    'id' => $loc_id,
                    'title' => get_the_title($loc_id),
                    'lat' => (float)$latitude,
                    'lng' => (float)$longitude,
                    'address' => trim("$l_address $l_city, $l_state $l_zip"),
                    'permalink' => get_permalink($loc_id),
                );
            }
        }
    }
}


/**
 * ====================================
 * NEARBY LOCATIONS
 * ====================================
 */

// Get current location's lat, lng, and zip from ACF
$current_lat = (float) get_field('latitude', $current_location_id);
$current_lng = (float) get_field('longitude', $current_location_id);
$current_zip = get_field('zip', $current_location_id);

$nearby_locations = [];

// If we have lat/lng, use them directly against each other location's zip-derived coordinates
if ($current_lat && $current_lng) {

    $sql = $wpdb->prepare(
        "
        SELECT 
            p.ID,
            p.post_title,
            (
                3958.8 * ACOS(
                    LEAST(1.0, 
                        COS(RADIANS(%f))
                        * COS(RADIANS(CAST(z.lat AS DECIMAL(10,6))))
                        * COS(
                            RADIANS(CAST(z.lng AS DECIMAL(10,6)))
                            - RADIANS(%f)
                        )
                        + SIN(RADIANS(%f))
                        * SIN(RADIANS(CAST(z.lat AS DECIMAL(10,6))))
                    )
                )
            ) AS distance

        FROM {$wpdb->posts} p

        INNER JOIN {$wpdb->postmeta} zip_meta
            ON zip_meta.post_id = p.ID
            AND zip_meta.meta_key = 'zip'

        INNER JOIN wpgq_uszips z
            ON z.zip = zip_meta.meta_value

        WHERE p.post_type = 'locations'
        AND p.post_status = 'publish'
        AND p.ID != %d

        ORDER BY distance ASC
        LIMIT 3
        ",
        $current_lat,
        $current_lng,
        $current_lat,
        $current_location_id
    );

    $nearby_locations = $wpdb->get_results($sql);
}
// If lat/lng not available but zip is available
elseif ($current_zip) {

    $sql = $wpdb->prepare(
        "
        SELECT 
            p.ID,
            p.post_title,
            (
                3958.8 * ACOS(
                    LEAST(1.0,
                        COS(RADIANS(CAST(z1.lat AS DECIMAL(10,6))))
                        * COS(RADIANS(CAST(z2.lat AS DECIMAL(10,6))))
                        * COS(
                            RADIANS(CAST(z2.lng AS DECIMAL(10,6)))
                            - RADIANS(CAST(z1.lng AS DECIMAL(10,6)))
                        )
                        + SIN(RADIANS(CAST(z1.lat AS DECIMAL(10,6))))
                        * SIN(RADIANS(CAST(z2.lat AS DECIMAL(10,6))))
                    )
                )
            ) AS distance

        FROM {$wpdb->posts} p

        INNER JOIN {$wpdb->postmeta} zip_meta
            ON zip_meta.post_id = p.ID
            AND zip_meta.meta_key = 'zip'

        INNER JOIN wpgq_uszips z1
            ON z1.zip = %s

        INNER JOIN wpgq_uszips z2
            ON z2.zip = zip_meta.meta_value

        WHERE p.post_type = 'locations'
        AND p.post_status = 'publish'
        AND p.ID != %d

        ORDER BY distance ASC
        LIMIT 3
        ",
        $current_zip,
        $current_location_id
    );

    $nearby_locations = $wpdb->get_results($sql);
}
?>

<div class="nearby-location-section">
    <div class="container">
        
        <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$nearby_heading = $is_spanish
    ? 'Ubicaciones de Sage Dental cercanas'
    : 'Nearby Sage Dental Locations';

$nearby_text = $is_spanish
    ? 'Consultorios de Sage Dental cercanos que ofrecen atención dental integral cerca de ' . get_the_title()
    : 'Nearby Sage Dental offices offering comprehensive dental care close to ' . get_the_title();
?>

<h2 class="h2" tabindex="0">
    <?php echo esc_html($nearby_heading); ?>
</h2>

<p tabindex="0">
    <?php echo esc_html($nearby_text); ?>
</p>

        <!-- DMA CARD -->

        <div class="location-card dma-card">
                  <?php if (!empty($dma_title)) : ?>
            <div class="location-card dma-first-card">
                <a href="<?php echo esc_url(get_permalink($dma_id)); ?>" aria-label="<?php echo esc_html($dma_title); ?> Sage Dental DMA Location">
                    <h3><?php echo esc_html($dma_title); ?> Sage Dental Locations</h3>
                </a>
                <span class="counting-area">
                    <p><?php echo esc_html($dma_count); ?> Nearby Locations</p>
                </span>
                
                <!-- ===== DMA MAP ===== -->
                <?php if (!empty($dma_locations_data)) : ?>
                <div id="dma-locations-map" style="width:100%; height:250px; border-radius:8px; margin:20px 0; border:1px solid #e0e6ed; background:#f5f7fa;"></div>
                <?php else : ?>
                <!-- Debug: No data -->
                <p style="color:red; padding:10px; background:#f8f8f8; border-radius:4px; margin:20px 0;">
                    No location data found for DMA map.
                </p>
                <?php endif; ?>
                
                <div class="cta-btn-location btn-wpper">
                    <a class="animate-btn-main" href="<?php echo esc_url(get_permalink($dma_id)); ?>" aria-label="<?php echo esc_html($dma_title); ?> Sage Dental Location">
                        <span class="text">View all <?php echo esc_html($dma_title); ?> Locations</span>
                    </a>
                </div>
            </div>
        <?php endif; ?>

<!-- NEARBY LOCATION CARDS -->

        <?php if (!empty($nearby_locations)) : ?>
    <?php 
    // Store nearby location data for map markers
    $nearby_markers = [];
    foreach ($nearby_locations as $location) :
        $loc_id = intval($location->ID);
        
        $l_address = get_field('address_1', $loc_id);
        $l_city    = get_field('city', $loc_id);
        $l_state   = get_field('state', $loc_id);
        $l_zip     = get_field('zip', $loc_id);
        
        // Get lat/lng for this location from the zip table
        $loc_sql = $wpdb->prepare(
            "SELECT z.lat, z.lng 
            FROM {$wpdb->postmeta} zip_meta
            INNER JOIN wpgq_uszips z ON z.zip = zip_meta.meta_value
            WHERE zip_meta.post_id = %d AND zip_meta.meta_key = 'zip'
            LIMIT 1",
            $loc_id
        );
        $loc_coords = $wpdb->get_row($loc_sql);
        
        $location_lat = $loc_coords ? floatval($loc_coords->lat) : null;
        $location_lng = $loc_coords ? floatval($loc_coords->lng) : null;
        
        // Store for map markers
        if ($location_lat && $location_lng) {
            $nearby_markers[] = [
                'id' => $loc_id,
                'title' => $location->post_title,
                'lat' => $location_lat,
                'lng' => $location_lng,
                'address' => trim("$l_address $l_city, $l_state $l_zip"),
                'permalink' => get_permalink($loc_id),
            ];
        }
    endforeach;
    ?>
    
    
    
    <?php foreach ($nearby_locations as $index => $location) : ?>
        <?php
        $loc_id = intval($location->ID);
        
        $l_address = get_field('address_1', $loc_id);
        $l_city    = get_field('city', $loc_id);
        $l_state   = get_field('state', $loc_id);
        $l_zip     = get_field('zip', $loc_id);
        
        // Get lat/lng for this location
        $loc_sql = $wpdb->prepare(
            "SELECT z.lat, z.lng 
            FROM {$wpdb->postmeta} zip_meta
            INNER JOIN wpgq_uszips z ON z.zip = zip_meta.meta_value
            WHERE zip_meta.post_id = %d AND zip_meta.meta_key = 'zip'
            LIMIT 1",
            $loc_id
        );
        $loc_coords = $wpdb->get_row($loc_sql);
        $location_lat = $loc_coords ? floatval($loc_coords->lat) : null;
        $location_lng = $loc_coords ? floatval($loc_coords->lng) : null;
        
        // Generate color for pin based on location ID
        $hue = fmod($loc_id * 137.508, 360);
        $pin_color = sprintf('hsl(%.1f, %d%%, %d%%)', $hue, 70, 55);
        ?>
        <div class="location-card">
            <a href="<?php echo esc_url(get_permalink($location->ID)); ?>" aria-label="Sage Dental of <?php echo esc_html($location->post_title); ?>">
                <h3>Sage Dental of <?php echo esc_html($location->post_title); ?></h3>
            </a>
            
            <span class="counting-area">
                <p><?php echo esc_html(trim("$l_address $l_city, $l_state $l_zip")); ?></p>
            </span>
            
            <!-- MAP FOR THIS LOCATION -->
            <?php if ($location_lat && $location_lng) : ?>
                <div class="location-map-container" style="margin: 15px 0; width: 100%; height: 250px; border-radius: 8px; overflow: hidden; border: 1px solid #e0e6ed; background: #f5f7fa;">
                    <div id="nearby-map-<?php echo $loc_id; ?>" style="width: 100%; height: 100%;"></div>
                </div>
            <?php endif; ?>
            <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$view_location_text = $is_spanish
    ? 'Ver ubicación'
    : 'View Location';

$view_location_aria = $is_spanish
    ? 'Ver ubicación - Sage Dental de ' . $location->post_title
    : 'View Location - Sage Dental of ' . $location->post_title;
?>
            <div class="cta-btn-location btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url(get_permalink($location->ID)); ?>" aria-label="<?php echo esc_attr($view_location_aria); ?>">
                    <span><?php echo esc_html($view_location_text); ?></span>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    
    <!-- Map Initialization Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if Leaflet is available
        if (typeof L === 'undefined') {
            console.error('Leaflet library not loaded');
            return;
        }
        
        // Nearby location data from PHP
        var nearbyLocations = <?php echo json_encode($nearby_markers); ?>;
        
        // Function to generate HSL color
        function getClinicColor(clinicId) {
            var hue = (clinicId * 137.508) % 360;
            var saturation = 70;
            var lightness = 55;
            return 'hsl(' + hue.toFixed(1) + ', ' + saturation + '%, ' + lightness + '%)';
        }
        
        // Function to create custom pin icon
        function createCustomIcon(color, isEnlarged) {
            var size = isEnlarged ? [32, 42] : [24, 32];
            var anchor = isEnlarged ? [16, 42] : [12, 32];
            var svgSize = isEnlarged ? 'width="32" height="42"' : 'width="24" height="32"';
            var filter = isEnlarged ? 'filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.6));' : 'filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.4));';
            
            return L.divIcon({
                className: 'custom-pin',
                html: '<div style="' + filter + '">' +
                    '<svg ' + svgSize + ' aria-hidden="true" focusable="false" viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">' +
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
        
        // Initialize maps for each location
        nearbyLocations.forEach(function(location) {
            var mapContainer = document.getElementById('nearby-map-' + location.id);
            if (!mapContainer) return;
            
            var map = L.map('nearby-map-' + location.id, {
                zoomControl: false,
                scrollWheelZoom: false,
                touchZoom: true,
                boxZoom: false,
                keyboard: false,
                doubleClickZoom: false,
                zoomSnap: 1,
                zoomDelta: 1,
                minZoom: 14,
                maxZoom: 19,
                fadeAnimation: false,
                zoomAnimation: false,
                markerZoomAnimation: false
            });
            
            // Add detailed street map tiles (CartoDB with labels)
            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png?key=cb1_28dq_1_4fc792a081b88c5a0c181943', {
                maxZoom: 20,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>, &copy; CartoDB'
            }).addTo(map);
            
            // Set view to location with closer zoom for street detail
            map.setView([location.lat, location.lng], 16);
            
            // Create marker with color
            var color = getClinicColor(location.id);
            var icon = createCustomIcon(color, false);
            
            // Simple popup with only name and address - NO BUTTONS
            var popupContent = `
                <div style="min-width: 180px; max-width: 280px; padding: 4px 0;">
                    <h4 style="margin: 0 0 6px 0; font-size: 15px; font-weight: 600; color: #002E12; line-height: 1.3;">
                        Sage Dental of ${location.title}
                    </h4>
                    <p style="margin: 0; font-size: 13px; color: #555; line-height: 1.4;">
                        ${location.address}
                    </p>
                </div>
            `;
            
            // Add marker with popup
            L.marker([location.lat, location.lng], {icon: icon, title: 'Sage Dental of ' + location.title, alt: 'Sage Dental of ' + location.title})
                .bindPopup(popupContent, {
                    maxWidth: 300,
                    minWidth: 200,
                    className: 'location-popup'
                })
                .addTo(map);
            
            // Fix map rendering after initialization
            setTimeout(function() {
                map.invalidateSize();
            }, 200);
            
            // Re-invalidate on window resize
            window.addEventListener('resize', function() {
                setTimeout(function() {
                    map.invalidateSize();
                }, 100);
            });
        });
    });
    </script>
    
    <style>
    /* Map container styles */
    .location-map-container {
        border-radius: 8px;
        border: 1px solid #e0e6ed;
        background-color: #f5f7fa;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        transition: box-shadow 0.3s ease;
        position: relative;
    }
    
    .location-map-container:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    /* Custom marker styles */
    .custom-marker {
        background: transparent !important;
        border: none !important;
    }
    
    .custom-pin > div {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), filter 0.3s ease !important;
        transform-origin: bottom center !important;
    }
    
    .custom-pin:hover > div {
        transform: scale(1.333) translateY(-3px) !important;
        filter: drop-shadow(0px 4px 6px rgba(0,0,0,0.5)) !important;
    }
    
    /* Popup styles */
    .leaflet-popup-content-wrapper {
        border-radius: 8px !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15) !important;
    }
    
    .leaflet-popup-content {
        font-family: inherit;
        font-size: 14px;
        color: #333;
        margin: 10px 14px !important;
    }
    
    .leaflet-popup-tip {
        background: white !important;
    }
    
    .location-popup .leaflet-popup-content-wrapper {
        border-left: 4px solid #257CE1 !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .location-map-container {
            height: 180px !important;
        }
    }
    
    @media (max-width: 480px) {
        .location-map-container {
            height: 150px !important;
        }
        
        .leaflet-popup-content {
            font-size: 12px;
        }
        
        .leaflet-popup-content h4 {
            font-size: 13px !important;
        }
    }
    </style>
    
<?php endif; ?>
        
    </div>
</div>

<!-- ===== DMA MAP SCRIPT - FIXED ===== -->
<?php if (!empty($dma_locations_data)) : ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof L === 'undefined') {
        console.error('Leaflet library not loaded');
        return;
    }
    
    var dmaLocations = <?php echo json_encode($dma_locations_data); ?>;
    
    // ===== DEBUG: Log data to console =====
    console.log('DMA Locations Data:', dmaLocations);
    
    if (dmaLocations.length === 0) {
        console.log('No DMA locations data found');
        return;
    }
    
    // Check if map container exists
    var mapContainer = document.getElementById('dma-locations-map');
    if (!mapContainer) {
        console.error('Map container #dma-locations-map not found');
        return;
    }
    
    // Initialize map
    var dmaMap = L.map('dma-locations-map', {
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

    // Add tile layers
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_nolabels/{z}/{x}/{y}{r}.png?key=cb1_28dq_1_4fc792a081b88c5a0c181943', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(dmaMap);

    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_only_labels/{z}/{x}/{y}{r}.png?key=cb1_28dq_1_4fc792a081b88c5a0c181943', {
        maxZoom: 19,
        pane: 'overlayPane'
    }).addTo(dmaMap);
    
    function getClinicColor(clinicId) {
        var hue = (clinicId * 137.508) % 360;
        var saturation = 70;
        var lightness = 55;
        return 'hsl(' + hue.toFixed(1) + ', ' + saturation + '%, ' + lightness + '%)';
    }
    
    function createCustomIcon(color) {
        return L.divIcon({
            className: 'custom-pin',
            html: '<div style="filter: drop-shadow(0px 1px 2px rgba(0,0,0,0.4));">' +
                '<svg width="24" height="32" aria-hidden="true" focusable="false" viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">' +
                '<path d="M13.8301 7.41504C13.8301 11.4188 9.38847 15.5886 7.89697 16.8764C7.75802 16.9809 7.58889 17.0374 7.41504 17.0374C7.24119 17.0374 7.07206 16.9809 6.93311 16.8764C5.44161 15.5886 1 11.4188 1 7.41504C1 5.71366 1.67587 4.08197 2.87892 2.87892C4.08197 1.67587 5.71366 1 7.41504 1C9.11641 1 10.7481 1.67587 11.9512 2.87892C13.1542 4.08197 13.8301 5.71366 13.8301 7.41504Z" fill="' + color + '" stroke="black" stroke-width="1"/>' +
                '<circle cx="7.4" cy="7.4" r="2.4" fill="white" stroke="black" stroke-width="1"/>' +
                '</svg>' +
                '</div>',
            iconSize: [24, 32],
            iconAnchor: [12, 32],
            popupAnchor: [0, -32],
            className: 'custom-marker'
        });
    }
    
    // ===== ADD MARKERS =====
    var markerCount = 0;
    dmaLocations.forEach(function(location) {
        console.log('Adding marker for:', location.title, location.lat, location.lng);
        
        var color = getClinicColor(location.id);
        var icon = createCustomIcon(color);
        
        var popupContent = `
            <div style="min-width:180px;max-width:280px;padding:4px 0;">
                <h4 style="margin:0 0 6px 0;font-size:15px;font-weight:600;color:#002E12;line-height:1.3;">
                    Sage Dental of ${location.title}
                </h4>
                <p style="margin:0;font-size:13px;color:#555;line-height:1.4;">
                    ${location.address}
                </p>
                <a href="${location.permalink}" target="_blank" style="display:inline-block;margin-top:8px;color:#257CE1;text-decoration:underline;font-size:13px;">
                    View Location →
                </a>
            </div>
        `;
        
        L.marker([location.lat, location.lng], {icon: icon, title: 'Sage Dental of ' + location.title, alt: 'Sage Dental of ' + location.title})
            .bindPopup(popupContent, {
                maxWidth: 300,
                minWidth: 200
            })
            .addTo(dmaMap);
        
        markerCount++;
    });
    
    console.log('Total markers added:', markerCount);
    
    // ===== FIT MAP TO MARKERS =====
    if (dmaLocations.length > 0) {
        var latSum = 0, lngSum = 0;
        dmaLocations.forEach(function(loc) {
            latSum += loc.lat;
            lngSum += loc.lng;
        });
        var centerPoint = [latSum / dmaLocations.length, lngSum / dmaLocations.length];
        
        var maxDistance = 0;
        dmaLocations.forEach(function(location) {
            var locLatLng = L.latLng(location.lat, location.lng);
            var dist = L.latLng(centerPoint).distanceTo(locLatLng);
            if (dist > maxDistance) maxDistance = dist;
        });
        
        var minRadius = 5 * 1609.34; // 5 miles minimum
        var dynamicRadius = Math.max(minRadius, maxDistance * 1.2);
        
        dmaMap.fitBounds([
            [centerPoint[0] - dynamicRadius/111000, centerPoint[1] - dynamicRadius/111000],
            [centerPoint[0] + dynamicRadius/111000, centerPoint[1] + dynamicRadius/111000]
        ], {padding: [50, 50]});
        
        // Also add a circle
        var locationCircle = L.circle(centerPoint, {
            color: '#257CE1',
            weight: 2,
            fill: false,
            radius: dynamicRadius
        }).addTo(dmaMap);
    }
    
    mapContainer.style.opacity = '1';
    console.log('DMA Map initialized successfully!');
});
</script>
<?php else : ?>
<script>
console.log('No DMA locations data available for map');
</script>
<?php endif; ?>

<!-- meet-dentists-sec -->
<section class="meet-dentists-sec">
  <div class="container_main">
    <!-- top -->
    <div class="title_top">
      <?php
$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$heading = $is_spanish
    ? 'Conoce a nuestros dentistas y especialistas'
    : 'Meet Our Dentists and Specialists';
?>

<h2 class="h2" tabindex="0">
    <?php echo esc_html($heading); ?>
</h2>
      <!-- <h2 class="h2" tabindex="0">Meet Our Dentists and Specialists</h2> -->
      <div class="slider-arrow desktop_aro">
        <button class="arrow-common prev_arrow" aria-label="Prev Arrow Dentists">

          <svg width="12" height="21" viewBox="0 0 12 21" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M10.4922 19.7334L1.25049 10.4917L10.4922 1.25" stroke="url(#paint0_linear_474_2949)"
              stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            <defs>
              <linearGradient id="paint0_linear_474_2949" x1="10.4922" y1="10.4917" x2="1.25049" y2="10.4917"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#0D9DCD" />
                <stop offset="1" stop-color="#1C689C" />
              </linearGradient>
            </defs>
          </svg>
        </button>
        <button class="arrow-common next_arrow " aria-label="Next Arrow Dentists">

          <svg width="12" height="21" viewBox="0 0 12 21" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M1.25 19.7334L10.4917 10.4917L1.25 1.25" stroke="url(#paint0_linear_474_2948)" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round" />
            <defs>
              <linearGradient id="paint0_linear_474_2948" x1="1.25" y1="10.4917" x2="10.4917" y2="10.4917"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#0D9DCD" />
                <stop offset="1" stop-color="#1C689C" />
              </linearGradient>
            </defs>
          </svg>

        </button>
      </div>
    </div>
    <!-- dentists slider -->

    <!--dentists-slider-->
    <div class="dentists-slider">
      <?php
      $our_dentists = get_field('dentists');
      if ($our_dentists):
        $i = 1;
        foreach ($our_dentists as $post):
          setup_postdata($post); ?>
<?php $choose_your_doctor_language = get_field('choose_your_doctor_language', $dentist_id); ?>
<?php if (!in_array('Spanish', (array) $choose_your_doctor_language)): ?>
          <div class="slide" id="dentists-<?php echo $i; ?>">
            <div class="main_inner">
              <div class="wrapper">
                <div class="img_wraper">
                  <a class="img" href="<?php the_permalink(); ?>" aria-label="Visit <?php the_title(); ?>'s bio">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                    <?php endif; ?>
                  </a>
                  <!--<div class="dis">-->
                  <!--    <h3><?php the_title(); ?></h3>-->
                  <!--    <i><?php echo get_field('dental_heading'); ?></i>-->
                  <!--</div>-->

                </div>
                <div class="information">
                  <div class="dis">
                    <h3><?php the_title(); ?></h3>
                    <em tabindex="0"><?php echo get_field('dental_heading'); ?></em>
                  </div>
                  <div tabindex="0">
                  <?php the_content(); ?>
                  </div>


                </div>
              </div>
            </div>
          </div>
          <?php endif; ?>
      <?php $i++;
        endforeach;
        wp_reset_postdata();
      endif; ?>
    </div>
    <div class="title_top mt-5 mx-auto d-block">
      <div class="slider-arrow mobile_aro justify-content-center">
        <button class="arrow-common prev_arrow" aria-label="Prev Arrow Sage">

          <svg width="12" height="21" viewBox="0 0 12 21" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M10.4922 19.7334L1.25049 10.4917L10.4922 1.25" stroke="url(#paint0_linear_474_2949)"
              stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            <defs>
              <linearGradient id="paint0_linear_474_2949" x1="10.4922" y1="10.4917" x2="1.25049" y2="10.4917"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#0D9DCD" />
                <stop offset="1" stop-color="#1C689C" />
              </linearGradient>
            </defs>
          </svg>
        </button>
        <button class="arrow-common next_arrow " aria-label="Next Arrow Sage">

          <svg width="12" height="21" viewBox="0 0 12 21" fill="none" xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true">
            <path d="M1.25 19.7334L10.4917 10.4917L1.25 1.25" stroke="url(#paint0_linear_474_2948)" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round" />
            <defs>
              <linearGradient id="paint0_linear_474_2948" x1="1.25" y1="10.4917" x2="10.4917" y2="10.4917"
                gradientUnits="userSpaceOnUse">
                <stop stop-color="#0D9DCD" />
                <stop offset="1" stop-color="#1C689C" />
              </linearGradient>
            </defs>
          </svg>

        </button>
      </div>
    </div>
  </div>
  </div>
</section>




</div>
<?php get_footer(); ?>