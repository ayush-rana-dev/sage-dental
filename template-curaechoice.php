<?php
/**
 Template Name: Curae Choice
 **/
get_header('choice'); ?>


<!-- home banner -->
  <?php 
            $banner_section = get_field('banner_section');
            $banner_title = $banner_section['banner_title'];
            $banner_content = $banner_section['banner_content'];
            $banner_cta_link = $banner_section['banner_cta_link'];
            $banner_image = $banner_section['banner_image'];
             $first_slide_name = $banner_section['first_slide_name'];
              $second_slide_name = $banner_section['second_slide_name'];
               $third_slide_name = $banner_section['third_slide_name'];
                $forth_slide_name = $banner_section['forth_slide_name'];
                       
 $banner_image_one = $banner_section['banner_image_one']['url'];
            $banner_image_two = $banner_section['banner_image_second']['url'];
            $banner_image_third = $banner_section['banner_image_third']['url'];
            $banner_image_four = $banner_section['banner_image_four']['url'];
            ?>
<!--<section class="baner" style="background-image: url(<?php // echo $banner_image['url']; ?>);">-->
    <section class="baner grand-opening-banner-sec cura-choice-banner-sec" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/Rectangle-59-scaled.jpg');"
>
        
<style>
@media (max-width: 1580px) and (min-width: 1200px) {
    .svg-wave-one .wave-btn { top: 40px !important; left: -220px !important; }
    .svg-wave-two .wave-btn { top: 15px !important; left: -310px !important; }
    .svg-wave-three .wave-btn { top: 55px !important; left: -240px !important; }
}
@media (max-width: 1199px) {
    .svg-wave-one .wave-btn { top: 45px !important; }
    .svg-wave-two .wave-btn { top: 15px !important; }
    .svg-wave-three .wave-btn { top: 55px !important; }
}




/*20 may 26*/

/*curaechoice css*/

div#locations-list-curr {
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
        flex-direction: row;
}

div#locations-list-curr .clinic-card {
    width: calc(100% / 2 - 10px);
    margin: 0;
}

div#locations-list-curr h3.clinic-card-title {
    font-size: 30px;
    margin-bottom: 15px;
    font-weight: 600;
    color: #000;
    line-height: 1.2;
}

div#locations-list-curr .clinic-card-bottom-cta {
    justify-content: end;
    margin-top: auto;
}



div#locations-list-curr .img-set-wrap-clinic {
    flex: 1;
}

div#locations-list-curr .img-set-wrap-clinic .img-div-right img {
    height: 100%;
    object-fit: cover;
}

div#locations-list-curr span.sub-location-address-text p {
    line-height: 1.2;
    color: #000;
}

div#locations-list-curr .clinic-card-hours-text p {
    font-size: 18px;
    margin: 8px 0;
}

div#locations-list-curr .clinic-card-hours-text {
    max-width: max-content;
    width: 100%;
}

div#locations-list-curr .clinic-card-hours-text p:first-child {
    margin-top: 0;
}
div#locations-list-curr .clinic-card .clinic-card-inner {
    display: flex;
    flex-direction: column;
    height: 100%;
}
@media (max-width:1199px){
    div#locations-list-curr .clinic-card {
    width: 100%;
    margin: 0;
    max-width: 700px;
}
div#locations-list-curr {
    flex-direction: column;
    align-items: center;
}
}

@media(max-width:991px){
    div#locations-list-curr .clinic-card-bottom-cta {
    justify-content: center;
   
}
div#locations-list-curr .clinic-card-hours-text p {
    font-size: 16px;
    margin: 0px 0;
}
}
/*curaechoice css exit*/

</style>

  <div class="container container_main">
    <div class="info">
        <?php if (!empty($banner_title)): ?>
        <h1><?php echo $banner_title; ?></h1>
        <?php endif; ?>
        <?php if (!empty($banner_content)): ?>
      <p class="para_medium big-p"><?php echo $banner_content; ?></p>
      <?php endif; ?>
      <div class="btn-wpper">
           <?php if (!empty($banner_cta_link['url']) && !empty($banner_cta_link['title'])): ?>
        <a class="animate-btn-main" aria-label="<?php echo $banner_cta_link['title']; ?>" href="<?php echo $banner_cta_link['url']; ?>" aria-label="<?php echo $banner_cta_link['title']; ?>">
          <span class="text"><?php echo $banner_cta_link['title']; ?></span>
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

<div class="images-gallery-kids" style="display:none">
	<img src="<?php echo $banner_image_one;?>" alt="Child Smiling" aria-hidden="true" class="kids-banner-slider">
	<img src="<?php echo $banner_image_two;?>" alt="Group Childs Kids" aria-hidden="true" class="kids-banner-slider">
	<img src="<?php echo $banner_image_third;?>" alt="Person Smile Building" aria-hidden="true" class="kids-banner-slider">
	<!--<img src="<?php echo $banner_image_four;?>" alt="Happy Couples" aria-hidden="true" class="kids-banner-slider">-->
</div>
   
  </div>



    <div class="wave-wrapper">
        
  <!-- SVG 1 -->
  <div class="wave-item svg-wave-one yellow_svg" data-color="#EBE59A" style="top: -30px;">
    <button class="wave-btn" aria-label="wave-btn" style="top: 65px;"><span class=""><?php echo $first_slide_name; ?></span></button>
    <svg class="wave-svg" viewBox="0 0 1197 105" aria-hidden="true">
      <path class="wave-path"
        d="M1196.6 86.1834C1178.89 79.8522 1118.07 53.1927 1073 35.75C1043.43 24.3064 988.5 0.75 906.5 0.75C869.333 0.916667 812.032 0.75 710 49.75C674.333 67.75 586.9 103.75 522.5 103.75C482.467 103.75 425.6 95.15 354 62.75C324.5 47.75 267.821 17.75 206.5 17.75C165.367 17.75 92.4 31.15 4 84.75"
        fill="none" stroke-width="2"/>
      <circle class="wave-dot" r="4"/>
    </svg>
  </div>

  <!-- SVG 2 -->
  <div class="wave-item svg-wave-two white_svg" data-color="#C7D7EB" style="top: 0px;">
    <button class="wave-btn" aria-label="wave-btn" style="top: 28px; left: -360px;"><span class=""><?php echo $second_slide_name; ?></span></button>
    <svg class="wave-svg" viewBox="0 0 1027 87" aria-hidden="true">
      <path class="wave-path"
        d="M1025.86 85.2941C1010.03 80.4608 965.061 65.1941 911.861 42.7941C866.361 19.9608 740.261 -18.2059 599.861 11.7941C484.168 42.7941 465 85.2941 282 42.7941C216.667 25.0093 121.6 0.110565 4 42.7941"
        fill="none" stroke-width="2"/>
      <circle class="wave-dot" r="4"/>
    </svg>
  </div>

  <!-- SVG 3 -->
  <div class="wave-item svg-wave-three green_svg" data-color="#6CAA43" style="top: 30px;">
    <button class="wave-btn" aria-label="wave-btn" style="top: 90px; left: -280px;"><span class=""><?php echo $third_slide_name; ?></span></button>
    <svg class="wave-svg" viewBox="0 0 1214 130" aria-hidden="true">
      <path class="wave-path"
        d="M1213.69 2.90634C1166.12 -2.37875 1150.86 -0.236057 1049.42 35.9063C997.135 54.5333 880.287 90.7607 803.751 79.9063C581.692 56.7621 490.816 -15.2379 273.971 79.9063C217.381 107.24 97.473 155.371 4 111.371"
        fill="none" stroke-width="2"/>
      <circle class="wave-dot" r="4"/>
    </svg>
  </div>

  <!-- SVG 4 -->
  <!--<div class="wave-item svg-wave-four blue_svg" data-color="#257CE1">-->
  <!--  <button class="wave-btn" aria-label="wave-btn"><span class=""><?php echo $forth_slide_name; ?></span></button>-->
  <!--  <svg class="wave-svg" viewBox="0 0 1008 92">-->
  <!--    <path class="wave-path"-->
  <!--      d="M1007 1.44742C974.584 7.90682 946.059 19.1708 846.117 44.4433C743.58 70.3724 645.167 81.2744 525.312 43.1848C446.089 20.4947 313.642 -39.7453 142.642 43.1848C64.9641 80.8564 80.7732 79.46 5 88.4291"-->
  <!--      fill="none" stroke-width="2"/>-->
  <!--    <circle class="wave-dot" r="4"/>-->
  <!--  </svg>-->
  <!--</div>-->

</div>

</section>
<!-- home banner exit-->

 <?php
$section = get_field('service_scroll_section', $term);

if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new winter-scroll-sec sec-phase-two-ortho curchoice-sec-scroll">
  <div class="container_main">
    <div class="main_wrapper">
       
      <?php 
      $count = 0;
      ?>
          <?php foreach ($section['scroll_rows'] as $row) :
            $count++;

        $layout = strtolower(str_replace(' ', '_', $row['row_layout']));

        $image     = $row['row_image'];
        $heading   = $row['heading'];
        $sub_heading = $row['sub_heading'];
        $desc      = $row['description'];
        $btn_text  = $row['button_text'];
        $btn_link  = $row['button_link'];
        $show_icon = $row['show_icon'];
        $icon_pos  = $row['icon_position'];
        $svg_icon  = $row['svg_icon'];
        $add_svg_line = $row['add_svg_line'];
        $blank_line_svg= $row['blank_line_svg'];
        $fill_line_svg = $row['fill_line_svg'];
      ?>
     
     <?php if ($count == 2) : ?>
    <div class="wrapper_main">
        <h2 class="h2 text-center">Find A Sage Dental Near You</h2>
        <?php echo do_shortcode('[clinic_search_map]'); ?>
    </div>
<?php endif; ?>

      <div class="main-row row-count-<?php echo $count; ?>">
        <?php  if ($add_svg_line) : ?>
    <div class="svg-wrap-new d-none">
        <?php echo $blank_line_svg; ?>
        <?php echo $fill_line_svg; ?>
         
    </div>
<?php endif; ?>
        <div class="left">
          <?php if ($layout === 'image_left') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
                <!-- <img src="https://simpleseogroup.co/sage/wp-content/uploads/2026/03/SC_Gradient_RGB.png"> -->
              <h2 class="h2"><?php echo $heading; ?></h2>
              <h3><?php echo $sub_heading; ?></h3>
              <?php echo $desc; ?>

              <?php if ($btn_text && $btn_link) : ?>
                <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"><?php echo esc_html($btn_text); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="right">
          <?php if ($layout === 'image_right') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
                
              <h2 class="h2"><?php echo $heading; ?></h2>
               <h3><?php echo $sub_heading; ?></h3>
             <?php echo $desc; ?>

              <?php if ($btn_text && $btn_link) : ?>
                 <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"> <?php echo esc_html($btn_text); ?> </span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
              </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

       

      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<?php endif; ?>

<!-- Locations section -->
<section class="weston-hours_sec grand-opening-weston grand-oping-sec-locations d-none">
  <div class="container_main">
  <h2 class="h2 text-center">Find A Sage Dental Near You </h2>
  <!--<div class="wrapper_main">-->
  <!--          <?php //echo do_shortcode('[clinic_search_map]'); ?>   -->
  <!--        </div>-->
  <!--</div>-->
  
  <!--New Card Location Date: 20 May-->
  
  <div class="all-location-content mac-sec-container-left" id="locations-list-curr">
    <div class="clinic-card" data-id="29629" data-title="sage dental of gardendale" data-distance="" style="">

        <div class="clinic-card-inner">
            <div class="img-set-wrap-clinic">
                <div class="hours-with-location">
                    <div class="clinic-card-header">
                        <div class="wrap-title">
                                <h3 class="clinic-card-title">Sage Dental of Gardendale</h3>
                        </div>

                        <div class="clinic-card-address-row">
                            <div class="clinic-card-icon-circle">
                                <svg width="18" height="24" viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">
                                    <path d="M13.8301 7.41504C13.8301 11.4188 9.38847 15.5886 7.89697 16.8764C7.75802 16.9809 7.58889 17.0374 7.41504 17.0374C7.24119 17.0374 7.07206 16.9809 6.93311 16.8764C5.44161 15.5886 1 11.4188 1 7.41504C1 5.71366 1.67587 4.08197 2.87892 2.87892C4.08197 1.67587 5.71366 1 7.41504 1C9.11641 1 10.7481 1.67587 11.9512 2.87892C13.1542 4.08197 13.8301 5.71366 13.8301 7.41504Z"
                                    fill="hsl(104.5, 70.0%, 55.0%)" stroke="black" stroke-width="1"></path>
                                    <circle cx="7.4" cy="7.4" r="2.4" fill="white" stroke="black" stroke-width="1"></circle>
                                </svg>
                            </div>
                            <div class="clinic-card-address-text">
                                    <span class="sub-location-address-text">                              
                                    <p>616 Gayle St., Suite 100</p>                                
                                    <p>
                                      Gardendale,
                                      AL 35071 </p>
                                  </span>
                            </div>
                        </div>
                    </div>
                    <div class="clinic-card-hours-section">
                        <!--<h4>Hours</h4>-->
                        <div class="clinic-card-hours-row">
                            <div class="clinic-card-icon-circle">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div class="clinic-card-hours-text">
                                <p>Mon – Thu</p>
                                <p>8:00 AM – 5:00 PM</p>
                                <p>Sat</p>
                                <p>8:00 AM – 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="img-div-right">
                    <img src="https://mysagedental.com/wp-content/uploads/2024/06/Gardendale_Exterior_Building_08.07-1024x603.jpg" alt="Sage Dental of Gardendale" class="img-fluid clinic-img" loading="lazy">
                </div>
            </div>

            <div class="clinic-card-bottom-cta">

                <a class="clinic-card-main-btn clinic-card-main-phone phone-color-new" href="tel:5618727555">
                    <span class="clinic-card-main-check">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.1889 14.0864C15.4932 13.3996 14.6247 13.3996 13.9334 14.0864C13.4061 14.6093 12.8788 15.1321 12.3604 15.6639C12.2186 15.8101 12.099 15.8411 11.9262 15.7436C11.585 15.5575 11.2216 15.4068 10.8937 15.203C9.365 14.2415 8.08442 13.0052 6.95007 11.6138C6.38732 10.9226 5.88661 10.1826 5.53655 9.34957C5.46565 9.18119 5.47895 9.07041 5.61631 8.93305C6.14361 8.42348 6.65761 7.90061 7.17605 7.37774C7.89831 6.65104 7.89832 5.80028 7.17162 5.06915C6.75953 4.65263 6.34744 4.24497 5.93535 3.82845C5.50997 3.40307 5.08901 2.97325 4.6592 2.5523C3.96352 1.87434 3.09503 1.87435 2.40378 2.55673C1.87205 3.0796 1.36248 3.61576 0.821888 4.12976C0.321176 4.60389 0.0686047 5.18436 0.0154318 5.86231C-0.0687587 6.96565 0.201537 8.00695 0.582609 9.02167C1.36248 11.122 2.55001 12.9875 3.99011 14.6979C5.93535 17.0109 8.25723 18.8409 10.9735 20.1614C12.1965 20.7552 13.4637 21.2116 14.8418 21.2869C15.7901 21.3401 16.6142 21.1008 17.2745 20.3608C17.7264 19.8556 18.236 19.3948 18.7146 18.9118C19.4235 18.194 19.428 17.3255 18.7234 16.6165C17.8815 15.7702 17.0352 14.9283 16.1889 14.0864ZM15.3425 10.5548L16.9776 10.2757C16.7206 8.77353 16.0116 7.41319 14.9349 6.33201C13.7961 5.19322 12.356 4.47539 10.7697 4.25383L10.5392 5.89776C11.7666 6.07057 12.8833 6.62446 13.7651 7.50624C14.5981 8.33928 15.1431 9.39388 15.3425 10.5548ZM17.8993 3.44738C16.0116 1.55974 13.6233 0.367779 10.9868 0L10.7564 1.64393C13.0339 1.96297 15.0988 2.99541 16.7294 4.62161C18.2759 6.16806 19.2906 8.12216 19.6584 10.2712L21.2935 9.99208C20.8636 7.50181 19.6894 5.24196 17.8993 3.44738Z" fill="white"></path>
                        </svg>
                    </span>
                    <span>(561) 872-7555</span>
                </a>

       
            </div>
        </div>
    </div>

    <div class="clinic-card" data-id="29631" data-title="sage dental of vestavia hills" data-distance="" style="">

        <div class="clinic-card-inner">
            <div class="img-set-wrap-clinic">
                <div class="hours-with-location">
                    <div class="clinic-card-header">
                        <div class="wrap-title">
                            
                             <h3 class="clinic-card-title">
                                Sage Dental of Vestavia Hills                               
                            </h3>

                        </div>

                        <div class="clinic-card-address-row">
                            <div class="clinic-card-icon-circle">
                                <svg width="18" height="24" viewBox="0 0 14 19" xmlns="http://www.w3.org/2000/svg" style="overflow: visible;">
                                    <path d="M13.8301 7.41504C13.8301 11.4188 9.38847 15.5886 7.89697 16.8764C7.75802 16.9809 7.58889 17.0374 7.41504 17.0374C7.24119 17.0374 7.07206 16.9809 6.93311 16.8764C5.44161 15.5886 1 11.4188 1 7.41504C1 5.71366 1.67587 4.08197 2.87892 2.87892C4.08197 1.67587 5.71366 1 7.41504 1C9.11641 1 10.7481 1.67587 11.9512 2.87892C13.1542 4.08197 13.8301 5.71366 13.8301 7.41504Z"
                                    fill="hsl(19.5, 70.0%, 55.0%)" stroke="black" stroke-width="1"></path>
                                    <circle cx="7.4" cy="7.4" r="2.4" fill="white" stroke="black" stroke-width="1"></circle>
                                </svg>
                            </div>
                            <div class="clinic-card-address-text">
                                    <span class="sub-location-address-text">                              
                                    <p>3066 Healthy Way, Suite 116</p>                                
                                    <p>
                                      Vestavia Hills,
                                      AL                                      35243                                    </p>
                                  </span>
                            </div>
                        </div>
                    </div>
                    <div class="clinic-card-hours-section">
                        <!--<h4>Hours</h4>-->
                        <div class="clinic-card-hours-row">
                            <div class="clinic-card-icon-circle">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div class="clinic-card-hours-text">
                                <p>Mon – Thu</p>
                                <p>9:00 AM – 5:00 PM</p>
                                <p>Sat</p>
                                <p>8:00 AM – 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="img-div-right">
                    <img src="https://mysagedental.com/wp-content/uploads/2024/06/Vestavia_Exterior_Building1_07.24.24-1024x677.jpg" alt="Sage Dental of Vestavia Hills" class="img-fluid clinic-img" loading="lazy">
                </div>
            </div>

            <div class="clinic-card-bottom-cta">
                
                <a class="clinic-card-main-btn clinic-card-main-phone phone-color-new" href="tel:5618727555">
                    <span class="clinic-card-main-check">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.1889 14.0864C15.4932 13.3996 14.6247 13.3996 13.9334 14.0864C13.4061 14.6093 12.8788 15.1321 12.3604 15.6639C12.2186 15.8101 12.099 15.8411 11.9262 15.7436C11.585 15.5575 11.2216 15.4068 10.8937 15.203C9.365 14.2415 8.08442 13.0052 6.95007 11.6138C6.38732 10.9226 5.88661 10.1826 5.53655 9.34957C5.46565 9.18119 5.47895 9.07041 5.61631 8.93305C6.14361 8.42348 6.65761 7.90061 7.17605 7.37774C7.89831 6.65104 7.89832 5.80028 7.17162 5.06915C6.75953 4.65263 6.34744 4.24497 5.93535 3.82845C5.50997 3.40307 5.08901 2.97325 4.6592 2.5523C3.96352 1.87434 3.09503 1.87435 2.40378 2.55673C1.87205 3.0796 1.36248 3.61576 0.821888 4.12976C0.321176 4.60389 0.0686047 5.18436 0.0154318 5.86231C-0.0687587 6.96565 0.201537 8.00695 0.582609 9.02167C1.36248 11.122 2.55001 12.9875 3.99011 14.6979C5.93535 17.0109 8.25723 18.8409 10.9735 20.1614C12.1965 20.7552 13.4637 21.2116 14.8418 21.2869C15.7901 21.3401 16.6142 21.1008 17.2745 20.3608C17.7264 19.8556 18.236 19.3948 18.7146 18.9118C19.4235 18.194 19.428 17.3255 18.7234 16.6165C17.8815 15.7702 17.0352 14.9283 16.1889 14.0864ZM15.3425 10.5548L16.9776 10.2757C16.7206 8.77353 16.0116 7.41319 14.9349 6.33201C13.7961 5.19322 12.356 4.47539 10.7697 4.25383L10.5392 5.89776C11.7666 6.07057 12.8833 6.62446 13.7651 7.50624C14.5981 8.33928 15.1431 9.39388 15.3425 10.5548ZM17.8993 3.44738C16.0116 1.55974 13.6233 0.367779 10.9868 0L10.7564 1.64393C13.0339 1.96297 15.0988 2.99541 16.7294 4.62161C18.2759 6.16806 19.2906 8.12216 19.6584 10.2712L21.2935 9.99208C20.8636 7.50181 19.6894 5.24196 17.8993 3.44738Z" fill="white"></path>
                        </svg>
                    </span>
                    <span>(561) 872-7555</span>
                </a>
            </div>
        </div>
    </div>

</div>
  
</section>
<!-- Locations section exit -->



<!-- tabs section start -->
<section class="tabs-sec grand-opening-tabs-sec">
  <div class="container container_main">
      <div class="mobile-image-set-sage">
        <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/12/Group-102.png" aria-hidden="true" alt="group-102">
</div>
    <div class="wrapper">
      <div class="left">
      <svg xmlns="http://www.w3.org/2000/svg" width="687" height="685" viewBox="0 0 687 685" fill="none">
<g clip-path="url(#clip0_3665_803)">
<path d="M518.725 348.435H686.997C686.997 461.962 623.022 551.108 591.023 581.498L472.959 461.321C510.087 425.193 518.939 371.006 518.725 348.435Z" fill="#39BFE0" id="path-2"/>
<path d="M518.725 348.435C518.939 371.006 510.087 425.181 472.959 461.321L492.642 481.349C537.632 434.059 547.664 374.19 547.068 348.435H518.725Z" fill="#00ADD8" id="path-2"/>
<path d="M216.542 224.005L98.2422 104.29C17.5311 184.096 -0.858334 292.279 0.0302079 336.396L168.471 335.912C168.055 284.099 200.357 239.712 216.553 223.994L216.542 224.005Z" fill="#B8D433" id="path-3"/>
<path d="M216.542 224.005C200.346 239.724 168.055 284.111 168.46 335.924L140.386 336.002C142.377 270.744 177.885 221.519 196.612 203.843L216.542 224.005Z" fill="#9DB74B" id="path-3"/>
<path d="M337.744 168.333V0C224.247 0 135.134 63.9983 104.766 96.0087L224.899 214.115C261.014 176.974 315.181 168.119 337.744 168.333Z" fill="#67628F" id="path-4"/>
<path d="M337.743 168.333C315.181 168.119 261.025 176.974 224.899 214.115L204.878 194.425C252.151 149.419 311.998 139.383 337.743 139.979V168.333Z" fill="#4D4D80" id="path-4"/>
<path d="M337.71 516.667V685C224.224 685 135.111 621.002 104.743 588.991L224.876 470.885C260.991 508.026 315.159 516.881 337.721 516.667H337.71Z" fill="#1E5E92" id="path-5"/>
<path d="M337.71 516.667C315.148 516.881 260.992 508.026 224.865 470.885L204.845 490.575C252.117 535.581 311.965 545.617 337.71 545.021V516.667Z" fill="#397CB2" id="path-5"/>
<path d="M349.913 168.333V0C463.399 0 552.512 63.9983 582.88 96.0087L462.747 214.115C426.631 176.974 372.464 168.119 349.902 168.333H349.913Z" fill="#52668D" id="path-6"/>
<path d="M349.913 168.333C372.475 168.119 426.631 176.974 462.758 214.115L482.778 194.425C435.506 149.419 375.658 139.383 349.913 139.979V168.333Z" fill="#194071" id="path-6"/>
<path d="M349.913 516.667V685C463.399 685 552.512 621.002 582.88 588.991L462.747 470.885C426.631 508.026 372.464 516.881 349.902 516.667H349.913Z" fill="#04A9AA" id="path-7"/>
<path d="M349.913 516.667C372.475 516.881 426.631 508.026 462.758 470.885L482.778 490.575C435.506 535.581 375.658 545.617 349.913 545.021V516.667Z" fill="#13C8C9" id="path-7"/>
<path d="M517.78 337.206H686.052C686.052 223.679 622.077 134.534 590.078 104.155L472.015 224.332C509.142 260.46 517.994 314.647 517.78 337.217V337.206Z" fill="#1E72A8" id="path-8"/>
<path d="M517.78 337.206C517.994 314.636 509.142 260.46 472.015 224.32L491.698 204.293C536.687 251.583 546.72 311.452 546.123 337.206H517.78Z" fill="#0965A0" id="path-8"/>
<path d="M343.66 488.527C423.847 488.527 488.852 423.499 488.852 343.282C488.852 263.065 423.847 198.037 343.66 198.037C263.472 198.037 198.468 263.065 198.468 343.282C198.468 423.499 263.472 488.527 343.66 488.527Z" fill="url(#paint0_linear_3665_803)" id="path-1"/>
<path d="M414.739 635.161C414.535 635.474 414.261 635.779 413.962 636.066C413.663 636.354 413.311 636.607 412.929 636.823C412.552 637.059 412.144 637.257 411.71 637.438C411.254 637.624 410.807 637.74 410.333 637.84C409.192 638.079 408.122 638.124 407.12 637.952C406.095 637.785 405.19 637.436 404.378 636.887C403.549 636.364 402.861 635.655 402.296 634.784C401.709 633.918 401.311 632.878 401.062 631.694C400.836 630.617 400.775 629.573 400.92 628.554C401.066 627.534 401.389 626.612 401.89 625.787C402.392 624.963 403.049 624.24 403.911 623.632C404.755 623.05 405.765 622.613 406.949 622.365C407.918 622.161 408.806 622.11 409.636 622.205C410.465 622.301 411.188 622.531 411.842 622.866L411.292 624.42C410.699 624.163 410.101 623.996 409.458 623.929C408.819 623.883 408.107 623.92 407.332 624.083C406.514 624.255 405.792 624.563 405.166 625.01C404.541 625.456 404.024 625.991 403.637 626.612C403.255 627.254 403.003 627.982 402.898 628.768C402.772 629.559 402.815 630.404 403 631.287C403.19 632.191 403.495 633.004 403.951 633.672C404.384 634.346 404.929 634.906 405.554 635.314C406.179 635.722 406.868 636.005 407.663 636.152C408.437 636.305 409.261 636.266 410.144 636.081C410.876 635.927 411.542 635.675 412.16 635.298C412.756 634.926 413.291 634.476 413.717 633.937L414.739 635.161Z" fill="white"/>
<path d="M426.061 633.783L424.359 634.231L424.001 632.87C423.772 633.385 423.421 633.864 422.93 634.334C422.419 634.81 421.798 635.133 421.032 635.335C419.969 635.615 419.012 635.525 418.201 635.034C417.389 634.542 416.795 633.584 416.425 632.179L414.924 626.478L416.626 626.03L418.027 631.348C418.267 632.263 418.644 632.915 419.161 633.325C419.678 633.734 420.357 633.806 421.251 633.571C421.804 633.425 422.281 633.163 422.692 632.736C423.108 632.331 423.423 631.884 423.62 631.423L421.839 624.657L423.541 624.209L426.061 633.783Z" fill="white"/>
<path d="M426.677 623.33L428.361 622.818L428.7 623.934C428.822 623.505 429.028 623.121 429.33 622.753C429.632 622.386 430.078 622.112 430.688 621.927C431.067 621.812 431.396 621.758 431.625 621.757C431.855 621.756 432.07 621.783 432.27 621.837L432.161 623.595C431.87 623.545 431.648 623.498 431.467 623.507C431.286 623.516 431.041 623.544 430.768 623.627C430.22 623.793 429.844 624.069 429.633 624.432C429.421 624.795 429.264 625.188 429.198 625.575L431.239 632.29L429.555 632.802L426.677 623.33Z" fill="white"/>
<path d="M434.194 621.705C434.525 621.313 434.933 620.941 435.417 620.59C435.909 620.259 436.442 619.984 437.025 619.784C438.358 619.329 439.388 619.349 440.156 619.831C440.925 620.312 441.523 621.177 441.936 622.384L443.899 628.13L442.317 628.671L441.904 627.463C441.741 627.938 441.473 628.378 441.107 628.805C440.721 629.239 440.139 629.578 439.369 629.841C438.494 630.14 437.722 630.125 437.031 629.803C436.319 629.488 435.82 628.845 435.507 627.929C435.35 627.471 435.284 627.005 435.344 626.566C435.382 626.135 435.525 625.737 435.752 625.381C435.979 625.024 436.29 624.709 436.684 624.434C437.079 624.16 437.529 623.913 438.029 623.743C438.383 623.622 438.793 623.528 439.258 623.462C439.724 623.396 440.156 623.434 440.567 623.55C440.425 623.133 440.248 622.752 440.078 622.391C439.909 622.031 439.698 621.754 439.467 621.554C439.236 621.354 438.956 621.217 438.615 621.171C438.274 621.125 437.891 621.162 437.433 621.319C436.85 621.518 436.379 621.772 436.047 622.025C435.715 622.278 435.397 622.573 435.087 622.888L434.194 621.705ZM439.439 628.143C440.043 627.937 440.5 627.641 440.782 627.242C441.072 626.864 441.292 626.487 441.442 626.11L441.036 624.924C440.311 624.706 439.532 624.74 438.72 625.017C438.47 625.103 438.235 625.23 438.006 625.378C437.778 625.525 437.598 625.68 437.454 625.869C437.309 626.058 437.22 626.274 437.18 626.497C437.126 626.748 437.163 626.991 437.248 627.241C437.405 627.699 437.671 628.003 438.055 628.174C438.439 628.345 438.898 628.328 439.439 628.143Z" fill="white"/>
<path d="M454.487 622.95C454.194 623.535 453.76 624.057 453.224 624.501C452.688 624.944 452.104 625.265 451.489 625.503C450.73 625.798 450.013 625.957 449.31 625.97C448.608 625.983 447.968 625.853 447.37 625.59C446.78 625.346 446.253 624.961 445.797 624.453C445.32 623.954 444.963 623.337 444.677 622.598C444.423 621.942 444.279 621.266 444.254 620.592C444.236 619.938 444.345 619.306 444.588 618.716C444.832 618.126 445.189 617.587 445.689 617.11C446.168 616.641 446.789 616.236 447.568 615.933C448.143 615.711 448.736 615.599 449.349 615.597C449.962 615.596 450.525 615.708 451.058 615.926C451.57 616.153 452.052 616.485 452.477 616.91C452.909 617.356 453.255 617.883 453.493 618.498C453.66 618.929 453.762 619.314 453.82 619.646L446.722 622.396C447.125 623.254 447.716 623.804 448.502 624.066C449.267 624.335 450.113 624.267 451.016 623.917C451.611 623.687 452.133 623.39 452.554 623.015C452.974 622.639 453.277 622.263 453.473 621.856L454.487 622.95ZM448.082 617.504C447.221 617.838 446.639 618.346 446.322 618.988C445.992 619.659 445.915 620.373 446.103 621.102L451.703 618.932C451.368 618.189 450.871 617.697 450.245 617.421C449.606 617.173 448.883 617.194 448.082 617.504Z" fill="white"/>
<path d="M465.158 617.957C464.976 618.638 464.641 619.242 464.143 619.75C463.634 620.286 463.023 620.699 462.338 621C461.613 621.319 460.905 621.511 460.223 621.546C459.522 621.591 458.876 621.49 458.267 621.253C457.647 621.045 457.104 620.683 456.605 620.206C456.106 619.728 455.722 619.128 455.403 618.403C455.12 617.759 454.946 617.09 454.931 616.4C454.904 615.739 455.005 615.093 455.222 614.493C455.438 613.893 455.771 613.338 456.229 612.849C456.686 612.359 457.228 611.952 457.913 611.651C458.638 611.332 459.347 611.14 460.031 611.056C460.714 610.971 461.371 611.043 462 611.271L461.813 612.867C461.26 612.702 460.75 612.638 460.245 612.692C459.74 612.746 459.262 612.86 458.799 613.064C458.396 613.241 458.029 613.499 457.737 613.819C457.425 614.149 457.172 614.501 457.014 614.907C456.856 615.313 456.765 615.761 456.781 616.235C456.797 616.708 456.902 617.167 457.115 617.65C457.337 618.153 457.612 618.561 457.97 618.884C458.309 619.216 458.692 619.432 459.118 619.581C459.524 619.739 459.964 619.81 460.429 619.774C460.902 619.757 461.352 619.632 461.795 619.437C462.338 619.198 462.777 618.884 463.123 618.468C463.477 618.072 463.716 617.63 463.879 617.126L465.158 617.957Z" fill="white"/>
<path d="M461.418 604.283L462.997 603.507L465.927 609.47C466.078 608.979 466.376 608.49 466.773 608C467.18 607.531 467.675 607.141 468.247 606.86C469.393 606.297 470.456 606.167 471.408 606.459C472.37 606.771 473.201 607.613 473.88 608.995L476.382 614.09L474.803 614.866L472.407 609.988C471.534 608.211 470.258 607.71 468.6 608.525C468.086 608.777 467.67 609.128 467.323 609.569C466.976 610.009 466.746 610.44 466.625 610.892L469.787 617.329L468.207 618.105L461.418 604.283Z" fill="white"/>
<path d="M476.442 608.504C476.082 607.848 475.85 607.198 475.774 606.511C475.69 605.855 475.733 605.203 475.916 604.576C476.098 603.949 476.411 603.375 476.862 602.826C477.313 602.277 477.886 601.812 478.58 601.43C479.274 601.049 479.955 600.825 480.66 600.739C481.347 600.663 481.998 600.707 482.625 600.889C483.253 601.071 483.826 601.384 484.354 601.797C484.893 602.229 485.337 602.763 485.697 603.418C486.057 604.074 486.281 604.755 486.346 605.422C486.422 606.108 486.378 606.759 486.196 607.387C486.013 608.014 485.701 608.587 485.269 609.126C484.818 609.675 484.254 610.111 483.559 610.492C482.865 610.874 482.176 611.127 481.471 611.213C480.765 611.3 480.113 611.256 479.486 611.074C478.859 610.891 478.285 610.579 477.766 610.136C477.238 609.723 476.803 609.159 476.442 608.504ZM478.081 607.603C478.335 608.066 478.616 608.439 478.982 608.74C479.348 609.041 479.71 609.243 480.129 609.365C480.547 609.487 480.972 609.529 481.423 609.482C481.874 609.435 482.321 609.29 482.765 609.046C483.189 608.813 483.562 608.533 483.844 608.177C484.125 607.822 484.317 607.44 484.439 607.022C484.561 606.603 484.584 606.189 484.526 605.719C484.469 605.248 484.313 604.782 484.058 604.319C483.815 603.875 483.515 603.513 483.149 603.212C482.783 602.911 482.41 602.689 481.992 602.568C481.573 602.446 481.148 602.404 480.697 602.451C480.246 602.498 479.799 602.643 479.375 602.876C478.95 603.109 478.588 603.409 478.306 603.764C478.025 604.12 477.822 604.482 477.701 604.901C477.579 605.319 477.566 605.753 477.624 606.223C477.682 606.693 477.827 607.141 478.081 607.603Z" fill="white"/>
<path d="M486.011 597.522L487.523 596.621L492.591 605.126L491.079 606.027L486.011 597.522ZM483.918 594.441C483.761 594.177 483.72 593.894 483.808 593.611C483.907 593.347 484.096 593.106 484.36 592.948C484.587 592.813 484.87 592.773 485.149 592.811C485.44 592.869 485.669 593.039 485.827 593.304C486.019 593.625 486.07 593.927 485.983 594.21C485.895 594.492 485.713 594.703 485.487 594.838C485.222 594.996 484.931 595.067 484.641 595.009C484.351 594.952 484.11 594.762 483.918 594.441Z" fill="white"/>
<path d="M502.42 597.24C502.346 597.941 502.107 598.589 501.693 599.167C501.273 599.775 500.732 600.277 500.102 600.68C499.434 601.106 498.763 601.405 498.095 601.544C497.409 601.696 496.756 601.695 496.118 601.555C495.473 601.444 494.88 601.171 494.314 600.775C493.748 600.38 493.277 599.846 492.85 599.178C492.471 598.585 492.196 597.951 492.075 597.271C491.948 596.622 491.948 595.969 492.07 595.343C492.192 594.716 492.436 594.117 492.813 593.563C493.19 593.009 493.663 592.524 494.293 592.121C494.96 591.694 495.631 591.396 496.294 591.208C496.957 591.019 497.617 590.989 498.273 591.118L498.334 592.724C497.762 592.646 497.249 592.66 496.758 592.791C496.267 592.922 495.812 593.108 495.385 593.381C495.015 593.618 494.691 593.929 494.452 594.29C494.195 594.664 493.998 595.051 493.905 595.476C493.811 595.901 493.79 596.359 493.878 596.824C493.967 597.29 494.142 597.726 494.426 598.171C494.722 598.635 495.057 598.995 495.461 599.259C495.846 599.535 496.258 599.69 496.702 599.772C497.127 599.865 497.573 599.868 498.026 599.761C498.492 599.672 498.917 599.479 499.324 599.218C499.825 598.899 500.211 598.522 500.488 598.057C500.778 597.611 500.945 597.138 501.029 596.615L502.42 597.24Z" fill="white"/>
<path d="M511.228 591.523C511.085 592.161 510.788 592.772 510.374 593.332C509.96 593.891 509.47 594.342 508.93 594.721C508.263 595.188 507.606 595.515 506.926 595.696C506.247 595.877 505.595 595.904 504.951 595.791C504.32 595.696 503.716 595.448 503.152 595.065C502.569 594.694 502.075 594.181 501.62 593.532C501.216 592.956 500.914 592.335 500.728 591.686C500.555 591.055 500.509 590.415 500.604 589.785C500.699 589.154 500.916 588.544 501.287 587.962C501.64 587.392 502.146 586.849 502.83 586.369C503.335 586.015 503.884 585.764 504.479 585.616C505.073 585.467 505.646 585.442 506.216 585.526C506.768 585.623 507.316 585.829 507.83 586.141C508.356 586.47 508.818 586.899 509.197 587.439C509.462 587.817 509.654 588.167 509.789 588.475L503.557 592.846C504.154 593.582 504.859 593.975 505.685 594.041C506.492 594.119 507.298 593.85 508.09 593.294C508.613 592.928 509.048 592.514 509.367 592.049C509.686 591.584 509.889 591.146 509.982 590.704L511.228 591.523ZM503.706 587.77C502.949 588.301 502.506 588.934 502.352 589.633C502.192 590.363 502.288 591.075 502.646 591.738L507.563 588.289C507.06 587.648 506.459 587.29 505.785 587.172C505.105 587.084 504.408 587.278 503.706 587.77Z" fill="white"/>
<path d="M432.972 640.88L434.516 640.439L445.133 653.516L443.208 654.066L440.024 650.124L433.276 652.049L432.672 657.071L430.853 657.59L432.972 640.88ZM433.512 650.151L438.844 648.63L434.373 643.065L433.512 650.151Z" fill="white"/>
<path d="M453.996 649.04C453.753 649.701 453.364 650.271 452.821 650.731C452.265 651.218 451.618 651.573 450.909 651.81C450.157 652.061 449.434 652.187 448.752 652.159C448.049 652.139 447.416 651.979 446.832 651.687C446.233 651.423 445.725 651.013 445.273 650.491C444.82 649.97 444.493 649.337 444.242 648.586C444.019 647.918 443.907 647.236 443.956 646.547C443.99 645.886 444.15 645.253 444.421 644.676C444.692 644.098 445.074 643.576 445.575 643.131C446.075 642.685 446.653 642.33 447.362 642.093C448.113 641.842 448.837 641.717 449.526 641.695C450.214 641.674 450.861 641.806 451.467 642.091L451.134 643.663C450.598 643.448 450.097 643.337 449.589 643.344C449.081 643.351 448.594 643.421 448.114 643.581C447.697 643.721 447.308 643.944 446.988 644.236C446.647 644.535 446.362 644.863 446.167 645.252C445.973 645.642 445.841 646.08 445.813 646.553C445.786 647.026 445.848 647.493 446.016 647.993C446.19 648.515 446.427 648.946 446.754 649.301C447.06 649.662 447.422 649.913 447.833 650.1C448.222 650.295 448.654 650.406 449.12 650.413C449.593 650.44 450.052 650.357 450.511 650.203C451.075 650.015 451.541 649.744 451.923 649.361C452.312 648.999 452.59 648.581 452.799 648.094L453.996 649.04Z" fill="white"/>
<path d="M463.479 645.435C463.263 646.105 462.898 646.692 462.375 647.173C461.84 647.683 461.208 648.065 460.509 648.331C459.769 648.613 459.051 648.769 458.369 648.77C457.666 648.778 457.027 648.645 456.431 648.378C455.822 648.139 455.297 647.75 454.823 647.248C454.35 646.745 453.996 646.127 453.714 645.387C453.464 644.729 453.324 644.052 453.344 643.362C453.351 642.7 453.484 642.061 453.731 641.473C453.977 640.884 454.338 640.347 454.819 639.881C455.301 639.415 455.863 639.036 456.562 638.77C457.302 638.488 458.02 638.333 458.707 638.283C459.394 638.233 460.046 638.338 460.663 638.597L460.396 640.182C459.851 639.989 459.346 639.899 458.839 639.927C458.332 639.956 457.848 640.046 457.376 640.226C456.964 640.382 456.584 640.621 456.277 640.927C455.949 641.24 455.678 641.579 455.5 641.976C455.321 642.373 455.208 642.817 455.2 643.291C455.192 643.765 455.274 644.228 455.462 644.721C455.658 645.235 455.912 645.656 456.254 645.997C456.575 646.345 456.947 646.58 457.365 646.751C457.762 646.929 458.198 647.022 458.664 647.009C459.138 647.017 459.593 646.915 460.045 646.742C460.6 646.531 461.055 646.24 461.421 645.842C461.795 645.464 462.055 645.035 462.243 644.54L463.479 645.435Z" fill="white"/>
<path d="M472.88 641.831C472.607 642.425 472.189 642.961 471.668 643.422C471.146 643.882 470.573 644.221 469.965 644.479C469.216 644.797 468.505 644.98 467.803 645.015C467.101 645.05 466.457 644.941 465.851 644.696C465.254 644.472 464.715 644.103 464.243 643.611C463.75 643.127 463.374 642.522 463.064 641.793C462.789 641.145 462.624 640.474 462.577 639.801C462.539 639.148 462.628 638.512 462.852 637.915C463.076 637.318 463.416 636.767 463.9 636.275C464.364 635.791 464.972 635.366 465.742 635.039C466.309 634.798 466.898 634.667 467.511 634.646C468.123 634.625 468.689 634.719 469.229 634.92C469.748 635.13 470.241 635.447 470.679 635.858C471.125 636.29 471.487 636.806 471.745 637.413C471.926 637.838 472.04 638.22 472.108 638.55L465.102 641.525C465.532 642.37 466.14 642.901 466.934 643.137C467.707 643.382 468.551 643.287 469.442 642.909C470.029 642.659 470.542 642.346 470.95 641.957C471.359 641.569 471.649 641.183 471.832 640.77L472.88 641.831ZM466.306 636.592C465.455 636.953 464.89 637.48 464.593 638.132C464.285 638.813 464.23 639.529 464.442 640.252L469.97 637.904C469.611 637.172 469.099 636.697 468.464 636.44C467.818 636.213 467.095 636.257 466.306 636.592Z" fill="white"/>
<path d="M471.845 632.623L473.434 631.867L473.935 632.92C474.063 632.42 474.338 631.924 474.781 631.421C475.224 630.918 475.743 630.524 476.379 630.222C477.015 629.919 477.628 629.774 478.248 629.747C478.878 629.739 479.457 629.829 480.004 630.056C480.55 630.284 481.035 630.638 481.499 631.099C481.962 631.561 482.354 632.13 482.666 632.785C482.988 633.461 483.171 634.153 483.236 634.853C483.301 635.553 483.219 636.201 483.03 636.827C482.821 637.462 482.485 638.037 482.042 638.54C481.579 639.052 481 639.474 480.305 639.805C479.828 640.031 479.332 640.219 478.848 640.327C478.364 640.436 477.911 640.456 477.489 640.389L479.578 644.78L477.989 645.536L471.845 632.623ZM476.631 631.929C476.095 632.184 475.655 632.54 475.311 632.996C474.968 633.451 474.752 633.92 474.634 634.39L476.742 638.82C477.272 638.909 477.734 638.908 478.179 638.818C478.604 638.738 479.02 638.589 479.457 638.381C479.934 638.154 480.313 637.876 480.635 637.528C480.937 637.189 481.141 636.8 481.287 636.389C481.413 635.988 481.441 635.536 481.411 635.063C481.361 634.6 481.233 634.125 481.006 633.648C480.798 633.211 480.52 632.832 480.221 632.511C479.922 632.19 479.563 631.947 479.192 631.782C478.802 631.627 478.409 631.57 477.976 631.582C477.543 631.593 477.088 631.712 476.631 631.929Z" fill="white"/>
<path d="M481.056 625.148L482.616 624.333L483.89 626.77L487.107 625.089L487.871 626.552L484.654 628.233L486.651 632.054C487.018 632.756 487.42 633.241 487.847 633.489C488.285 633.757 488.786 633.719 489.352 633.423C489.644 633.27 489.897 633.089 490.07 632.849C490.253 632.63 490.387 632.411 490.482 632.212L491.601 633.167C491.469 633.484 491.248 633.822 490.94 634.182C490.631 634.542 490.233 634.824 489.745 635.079C488.751 635.599 487.896 635.673 487.151 635.293C486.417 634.932 485.763 634.156 485.172 633.025L481.056 625.148Z" fill="white"/>
<path d="M500.355 627.735C500.151 628.357 499.797 628.937 499.331 629.454C498.866 629.971 498.335 630.373 497.761 630.699C497.053 631.1 496.367 631.363 495.674 631.478C494.98 631.593 494.328 631.558 493.698 631.384C493.079 631.229 492.502 630.925 491.977 630.489C491.432 630.064 490.989 629.506 490.598 628.817C490.251 628.205 490.01 627.557 489.887 626.894C489.774 626.25 489.79 625.608 489.945 624.989C490.1 624.371 490.374 623.785 490.799 623.24C491.205 622.707 491.76 622.215 492.487 621.802C493.023 621.498 493.594 621.301 494.2 621.21C494.806 621.119 495.379 621.148 495.938 621.287C496.478 621.436 497.004 621.694 497.486 622.053C497.978 622.431 498.397 622.902 498.723 623.476C498.951 623.878 499.108 624.244 499.213 624.563L492.592 628.319C493.116 629.109 493.781 629.567 494.596 629.711C495.392 629.867 496.22 629.676 497.062 629.198C497.617 628.883 498.09 628.514 498.452 628.081C498.813 627.648 499.057 627.232 499.192 626.801L500.355 627.735ZM493.225 623.281C492.421 623.737 491.92 624.324 491.699 625.006C491.471 625.717 491.498 626.435 491.791 627.129L497.015 624.166C496.575 623.48 496.012 623.066 495.352 622.884C494.684 622.732 493.971 622.858 493.225 623.281Z" fill="white"/>
<path d="M509.01 622.186C508.903 622.72 508.717 623.252 508.409 623.756C508.113 624.278 507.661 624.717 507.102 625.067C506.468 625.464 505.85 625.721 505.236 625.819C504.604 625.929 503.989 625.899 503.42 625.736C502.832 625.585 502.272 625.312 501.759 624.907C501.246 624.501 500.779 623.963 500.371 623.31C499.974 622.676 499.712 622.009 499.586 621.309C499.471 620.629 499.515 619.952 499.681 619.304C499.846 618.656 500.144 618.054 500.563 617.48C500.983 616.906 501.51 616.421 502.181 616C502.629 615.72 503.055 615.531 503.449 615.414C503.843 615.298 504.254 615.248 504.681 615.267L501.506 610.194L502.998 609.261L511.167 622.315L509.675 623.249L509.01 622.186ZM506.506 623.493C506.991 623.19 507.369 622.798 507.658 622.306C507.928 621.825 508.119 621.342 508.193 620.881L505.591 616.722C504.632 616.724 503.802 616.932 503.112 617.364C502.702 617.621 502.357 617.941 502.066 618.305C501.786 618.687 501.567 619.084 501.451 619.52C501.334 619.956 501.309 620.413 501.393 620.879C501.459 621.357 501.652 621.833 501.932 622.281C502.224 622.747 502.537 623.122 502.908 623.383C503.272 623.675 503.645 623.856 504.069 623.954C504.475 624.063 504.872 624.075 505.289 623.995C505.706 623.916 506.096 623.75 506.506 623.493Z" fill="white"/>
<path d="M343.66 488.527C423.847 488.527 488.852 423.499 488.852 343.282C488.852 263.065 423.847 198.037 343.66 198.037C263.472 198.037 198.468 263.065 198.468 343.282C198.468 423.499 263.472 488.527 343.66 488.527Z" stroke="white" stroke-width="6"/>
<path d="M335.944 301.944H331.31L324.494 281.534L317.802 301.944H313.123L304.699 273.714H310.266L315.946 293.843L322.233 273.714H327.148L333.604 293.877L339.251 273.714H344.008L335.944 301.944ZM346.809 273.714H351.443V285.45C352.005 284.887 352.77 284.437 353.704 284.043C354.592 283.683 355.593 283.481 356.65 283.481C357.708 283.481 358.742 283.638 359.676 283.919C360.564 284.246 361.374 284.684 362.015 285.326C362.656 285.967 363.185 286.777 363.545 287.79C363.905 288.802 364.107 290.006 364.107 291.424V301.955H359.473V292.032C359.473 290.659 359.113 289.658 358.427 288.926C357.696 288.195 356.729 287.835 355.447 287.835C353.872 287.835 352.545 288.397 351.454 289.489V301.955H346.82V273.726L346.809 273.714ZM379.179 301.944C378.493 303.553 377.885 304.892 377.323 305.938C376.761 306.985 376.198 307.829 375.67 308.436C375.107 309.044 374.579 309.449 374.016 309.685C373.454 309.933 372.802 310.011 372.16 310.011C371.317 310.011 370.586 309.888 369.978 309.606C369.337 309.325 368.764 308.999 368.246 308.594L369.742 305.083C369.99 305.241 370.271 305.365 370.586 305.522C370.912 305.68 371.227 305.725 371.632 305.725C372.723 305.725 373.645 304.802 374.41 302.901L374.815 301.933L366.424 283.784H371.992L376.221 293.708C376.378 294.192 376.547 294.631 376.704 295.036C376.828 295.441 376.952 295.88 377.109 296.33C377.188 295.925 377.267 295.486 377.357 295.036C377.435 294.597 377.604 294.147 377.762 293.663L381.023 283.784H386.31L379.179 301.933V301.944ZM232.198 345.307V317.077H233.852C234.538 317.077 235.258 317.032 236.067 317.032H238.362C239.093 317.032 239.734 316.987 240.218 316.987C242.276 316.987 244.008 317.269 245.414 317.752C246.786 318.281 247.911 318.968 248.766 319.812C249.62 320.655 250.217 321.623 250.576 322.714C250.936 323.806 251.139 324.931 251.139 326.067C251.139 327.282 250.891 328.441 250.453 329.533C250.014 330.658 249.362 331.626 248.473 332.481C247.585 333.325 246.539 334.011 245.245 334.495C243.952 334.978 242.501 335.226 240.814 335.226H239.115C238.384 335.226 237.743 335.181 237.136 335.102V345.307H232.176H232.198ZM240.701 321.634C240.173 321.634 239.61 321.679 239.048 321.679C238.441 321.679 237.799 321.724 237.158 321.724V330.399C237.721 330.478 238.328 330.523 238.935 330.557C239.498 330.602 240.105 330.602 240.668 330.602C241.399 330.602 242.073 330.523 242.726 330.354C243.367 330.197 243.896 329.915 244.379 329.51C244.863 329.15 245.223 328.666 245.504 328.104C245.751 327.541 245.909 326.855 245.909 326.045C245.909 324.593 245.47 323.468 244.582 322.737C243.693 322.006 242.4 321.645 240.713 321.645L240.701 321.634ZM254.378 328.453C255.143 328.014 256.11 327.609 257.246 327.237C258.371 326.911 259.586 326.709 260.789 326.709C262.116 326.709 263.252 326.911 264.175 327.237C265.097 327.564 265.873 328.048 266.435 328.689C266.998 329.33 267.403 330.14 267.65 331.063C267.897 331.986 268.055 333.043 268.055 334.247V345.296H264.028V343.203C263.545 343.935 262.814 344.497 261.891 344.902C260.969 345.341 259.878 345.544 258.663 345.544C256.965 345.544 255.604 345.06 254.547 344.092C253.501 343.125 252.972 341.752 252.972 339.974C252.972 339.007 253.13 338.118 253.501 337.398C253.827 336.666 254.311 336.025 254.907 335.541C255.469 335.057 256.2 334.697 256.999 334.45C257.809 334.202 258.652 334.09 259.574 334.09C260.384 334.09 261.149 334.213 261.869 334.45C262.589 334.686 263.196 334.933 263.68 335.26C263.725 333.73 263.522 332.593 263.039 331.794C262.555 330.984 261.666 330.579 260.294 330.579C259.248 330.579 258.36 330.737 257.629 330.984C256.897 331.266 256.178 331.547 255.537 331.828L254.367 328.441L254.378 328.453ZM260.182 341.639C261.149 341.639 261.88 341.482 262.442 341.111C262.971 340.784 263.365 340.379 263.691 339.985V338.129C262.881 337.566 261.835 337.24 260.508 337.24C259.698 337.24 259.012 337.443 258.45 337.803C257.887 338.163 257.606 338.725 257.606 339.502C257.606 340.233 257.854 340.75 258.337 341.111C258.821 341.471 259.462 341.639 260.193 341.639H260.182ZM272.396 322.118H277.03V327.159H282.879V331.513H277.03V338.129C277.03 339.142 277.188 339.94 277.514 340.503C277.84 341.111 278.402 341.392 279.212 341.392C279.82 341.392 280.337 341.313 280.821 341.066C281.259 340.818 281.664 340.582 281.99 340.334L283.396 343.923C282.834 344.407 282.103 344.812 281.181 345.172C280.258 345.532 279.201 345.701 278.031 345.701C275.939 345.701 274.488 345.094 273.634 343.811C272.79 342.562 272.385 340.75 272.385 338.41V322.118H272.396ZM288.019 327.159H292.653V345.307H288.019V327.159ZM287.535 320.622C287.535 319.812 287.816 319.125 288.379 318.641C288.941 318.158 289.627 317.91 290.437 317.91C291.078 317.91 291.686 318.158 292.248 318.641C292.81 319.125 293.091 319.812 293.091 320.622C293.091 321.589 292.81 322.321 292.248 322.804C291.686 323.288 291.078 323.536 290.437 323.536C289.627 323.536 288.941 323.288 288.379 322.804C287.816 322.321 287.535 321.589 287.535 320.622ZM314.079 343.496C313.157 344.306 312.1 344.868 310.896 345.229C309.681 345.589 308.433 345.757 307.151 345.757C305.7 345.757 304.373 345.555 303.158 345.071C301.943 344.632 300.897 343.98 300.054 343.136C299.21 342.326 298.558 341.324 298.074 340.154C297.59 338.984 297.388 337.69 297.388 336.239C297.388 334.945 297.59 333.696 298.029 332.526C298.468 331.401 299.12 330.388 299.919 329.499C300.728 328.655 301.729 327.969 302.944 327.485C304.114 327.001 305.441 326.72 306.971 326.72C308.095 326.72 309.231 326.922 310.277 327.328C311.323 327.733 312.212 328.34 313.022 329.06C313.787 329.792 314.394 330.669 314.878 331.727C315.316 332.773 315.564 333.91 315.564 335.159C315.564 335.721 315.519 336.205 315.485 336.565C315.44 336.97 315.361 337.33 315.283 337.656H302.179C302.382 339.029 302.989 340.075 303.956 340.807C304.924 341.538 306.172 341.898 307.623 341.898C308.748 341.898 309.715 341.741 310.604 341.414C311.492 341.088 312.178 340.683 312.741 340.244L314.068 343.507L314.079 343.496ZM306.78 330.59C305.374 330.59 304.283 330.95 303.518 331.682C302.753 332.413 302.269 333.336 302.022 334.551H310.93C310.93 333.426 310.604 332.492 309.884 331.727C309.153 330.995 308.107 330.602 306.78 330.602V330.59ZM319.309 327.159H323.943V328.97C324.472 328.408 325.191 327.879 326.125 327.474C327.014 327.069 328.015 326.832 329.151 326.832C330.286 326.832 331.243 326.99 332.176 327.271C333.065 327.553 333.874 328.003 334.516 328.599C335.157 329.24 335.685 330.05 336.045 331.018C336.405 332.031 336.608 333.234 336.608 334.652V345.296H331.974V335.451C331.974 334 331.614 332.953 330.883 332.222C330.152 331.536 329.184 331.175 327.902 331.175C327.092 331.175 326.372 331.333 325.72 331.659C325.079 331.986 324.472 332.391 323.943 332.908V345.296H319.309V327.147V327.159ZM340.915 322.118H345.549V327.159H351.398V331.513H345.549V338.129C345.549 339.142 345.707 339.94 346.033 340.503C346.359 341.111 346.921 341.392 347.731 341.392C348.339 341.392 348.856 341.313 349.34 341.066C349.778 340.818 350.183 340.582 350.509 340.334L351.915 343.923C351.353 344.407 350.622 344.812 349.699 345.172C348.777 345.532 347.72 345.701 346.55 345.701C344.458 345.701 343.007 345.094 342.152 343.811C341.309 342.562 340.904 340.75 340.904 338.41V322.118H340.915ZM365.041 340.188C365.041 339.704 364.793 339.344 364.31 339.063C363.826 338.781 363.219 338.534 362.499 338.298C361.768 338.095 360.969 337.859 360.126 337.611C359.282 337.364 358.517 337.049 357.786 336.599C357.055 336.194 356.459 335.631 355.975 334.945C355.492 334.258 355.244 333.37 355.244 332.244C355.244 331.356 355.402 330.59 355.728 329.904C356.054 329.218 356.538 328.655 357.134 328.171C357.741 327.688 358.461 327.327 359.271 327.08C360.081 326.832 360.924 326.72 361.892 326.72C363.669 326.72 365.12 327.001 366.244 327.485C367.369 327.969 368.224 328.498 368.786 329.015L367.054 332.323C366.492 331.918 365.806 331.513 364.917 331.153C364.029 330.793 363.106 330.59 362.139 330.59C361.408 330.59 360.891 330.748 360.486 331.074C360.081 331.401 359.878 331.761 359.878 332.166C359.878 332.694 360.126 333.088 360.609 333.381C361.093 333.662 361.7 333.91 362.42 334.112C363.151 334.36 363.916 334.551 364.76 334.798C365.603 335.046 366.413 335.361 367.133 335.766C367.853 336.171 368.46 336.734 368.944 337.375C369.427 338.016 369.675 338.905 369.675 339.952C369.675 341.763 368.989 343.181 367.661 344.227C366.334 345.274 364.557 345.757 362.341 345.757C361.498 345.757 360.643 345.679 359.845 345.476C359.035 345.274 358.27 345.037 357.584 344.711C356.898 344.385 356.29 344.07 355.807 343.698C355.323 343.338 354.963 342.967 354.761 342.652L357.021 339.625C357.269 339.952 357.629 340.233 358.112 340.469C358.551 340.75 359.035 340.998 359.563 341.201C360.092 341.448 360.609 341.606 361.172 341.729C361.7 341.853 362.184 341.887 362.668 341.887C363.309 341.887 363.882 341.763 364.366 341.482C364.805 341.201 365.052 340.75 365.052 340.188H365.041ZM383.633 317.077H388.593V340.672H401.291V345.307H383.633V317.077ZM402.753 336.239C402.753 334.866 402.956 333.617 403.439 332.447C403.923 331.322 404.564 330.309 405.453 329.465C406.296 328.621 407.342 327.935 408.557 327.451C409.772 326.967 411.099 326.72 412.628 326.72C414.158 326.72 415.496 326.967 416.7 327.451C417.915 327.935 418.916 328.621 419.804 329.465C420.648 330.309 421.3 331.322 421.784 332.447C422.267 333.617 422.515 334.866 422.515 336.239C422.515 337.611 422.267 338.905 421.784 340.03C421.3 341.201 420.659 342.213 419.804 343.057C418.916 343.901 417.915 344.553 416.7 345.037C415.485 345.521 414.124 345.769 412.628 345.769C411.133 345.769 409.76 345.521 408.557 345.037C407.342 344.553 406.296 343.912 405.453 343.057C404.564 342.213 403.923 341.201 403.439 340.03C402.956 338.905 402.753 337.611 402.753 336.239ZM407.713 336.239C407.713 337.769 408.152 339.018 409.086 339.985C410.008 340.953 411.178 341.437 412.628 341.437C414.079 341.437 415.249 340.998 416.171 340.03C417.094 339.108 417.577 337.848 417.577 336.239C417.577 335.507 417.42 334.787 417.172 334.146C416.925 333.505 416.565 332.976 416.126 332.537C415.688 332.098 415.159 331.727 414.552 331.491C413.944 331.243 413.303 331.085 412.617 331.085C411.886 331.085 411.245 331.209 410.683 331.446C410.075 331.693 409.558 332.053 409.108 332.492C408.658 332.931 408.298 333.46 408.062 334.101C407.815 334.742 407.702 335.474 407.702 336.239H407.713ZM434.887 345.397H431.456L423.111 327.17H428.633L431.985 334.956C432.233 335.519 432.469 336.171 432.716 336.891C432.964 337.656 433.2 338.388 433.357 339.074C433.515 338.388 433.717 337.668 433.965 336.891C434.212 336.16 434.448 335.485 434.696 334.877L437.845 327.17H442.726L434.909 345.397H434.887ZM460.081 343.507C459.159 344.317 458.102 344.88 456.898 345.24C455.683 345.6 454.435 345.769 453.153 345.769C451.702 345.769 450.375 345.566 449.16 345.082C447.945 344.643 446.899 343.991 446.056 343.147C445.212 342.337 444.56 341.336 444.076 340.165C443.592 338.995 443.39 337.701 443.39 336.25C443.39 334.956 443.592 333.707 444.031 332.537C444.47 331.412 445.122 330.399 445.921 329.51C446.73 328.666 447.731 327.98 448.946 327.496C450.116 327.012 451.443 326.731 452.973 326.731C454.097 326.731 455.233 326.934 456.279 327.339C457.325 327.744 458.214 328.351 459.024 329.071C459.789 329.803 460.396 330.68 460.88 331.738C461.318 332.784 461.566 333.921 461.566 335.17C461.566 335.732 461.521 336.216 461.487 336.576C461.442 336.981 461.363 337.341 461.285 337.668H448.181C448.384 339.04 448.991 340.087 449.958 340.818C450.926 341.549 452.174 341.909 453.625 341.909C454.75 341.909 455.717 341.752 456.606 341.426C457.494 341.099 458.18 340.694 458.743 340.255L460.07 343.518L460.081 343.507ZM452.782 330.602C451.376 330.602 450.285 330.962 449.52 331.693C448.755 332.424 448.271 333.347 448.024 334.562H456.932C456.932 333.437 456.606 332.503 455.886 331.738C455.155 331.007 454.109 330.613 452.782 330.613V330.602ZM256.864 381.177C256.864 380.288 256.538 379.523 255.896 378.915C255.255 378.308 254.491 377.745 253.557 377.261C252.59 376.778 251.577 376.339 250.453 375.855C249.328 375.371 248.316 374.809 247.393 374.122C246.426 373.436 245.661 372.592 245.02 371.579C244.379 370.612 244.098 369.318 244.098 367.788C244.098 366.741 244.3 365.774 244.705 364.806C245.11 363.838 245.673 363.028 246.437 362.308C247.169 361.622 248.091 361.059 249.182 360.654C250.273 360.249 251.521 360.013 252.893 360.013C254.626 360.013 256.2 360.294 257.572 360.823C258.944 361.386 260.069 362.117 260.958 363.04L258.292 366.753C257.561 366.111 256.841 365.582 256.11 365.222C255.345 364.862 254.412 364.66 253.287 364.66C252.039 364.66 251.071 364.941 250.385 365.504C249.654 366.066 249.339 366.831 249.339 367.765C249.339 368.699 249.62 369.543 250.262 370.139C250.903 370.747 251.667 371.264 252.635 371.748C253.557 372.232 254.569 372.671 255.694 373.121C256.819 373.605 257.831 374.167 258.798 374.82C259.721 375.461 260.497 376.316 261.138 377.318C261.779 378.33 262.105 379.613 262.105 381.154C262.105 382.37 261.858 383.45 261.374 384.417C260.89 385.385 260.204 386.229 259.361 386.915C258.517 387.647 257.505 388.164 256.38 388.569C255.21 388.974 253.962 389.132 252.668 389.132C251.746 389.132 250.813 389.053 249.89 388.85C248.923 388.693 248.035 388.412 247.191 388.007C246.347 387.647 245.583 387.197 244.93 386.634C244.289 386.071 243.761 385.419 243.434 384.699L246.257 381.312C247.067 382.403 248.068 383.202 249.283 383.731C250.498 384.26 251.622 384.496 252.747 384.496C253.872 384.496 254.884 384.215 255.694 383.652C256.459 383.09 256.864 382.28 256.864 381.188V381.177ZM266.728 371.816C267.492 371.377 268.46 370.972 269.596 370.601C270.72 370.274 271.935 370.072 273.139 370.072C274.466 370.072 275.602 370.274 276.524 370.601C277.446 370.927 278.222 371.411 278.785 372.052C279.347 372.693 279.752 373.503 280 374.426C280.247 375.349 280.404 376.406 280.404 377.61V388.659H276.378V386.566C275.894 387.298 275.163 387.86 274.241 388.265C273.319 388.704 272.228 388.907 271.013 388.907C269.315 388.907 267.954 388.423 266.896 387.455C265.839 386.488 265.322 385.115 265.322 383.337C265.322 382.37 265.479 381.481 265.85 380.761C266.177 380.029 266.66 379.388 267.256 378.904C267.819 378.42 268.55 378.06 269.348 377.813C270.147 377.565 271.002 377.453 271.924 377.453C272.734 377.453 273.499 377.577 274.218 377.813C274.938 378.049 275.546 378.297 276.029 378.623C276.074 377.093 275.872 375.956 275.388 375.157C274.905 374.347 274.016 373.942 272.644 373.942C271.598 373.942 270.709 374.1 269.978 374.347C269.247 374.629 268.527 374.91 267.886 375.191L266.716 371.805L266.728 371.816ZM272.531 385.002C273.499 385.002 274.23 384.845 274.792 384.474C275.321 384.147 275.714 383.742 276.04 383.348V381.492C275.231 380.929 274.185 380.603 272.857 380.603C272.048 380.603 271.362 380.806 270.799 381.166C270.237 381.526 269.956 382.088 269.956 382.865C269.956 383.596 270.203 384.114 270.687 384.474C271.17 384.834 271.811 385.002 272.543 385.002H272.531ZM282.766 391.135C282.766 389.604 283.295 388.389 284.375 387.467C285.466 386.578 286.872 385.936 288.649 385.531C288.401 385.171 288.323 384.766 288.323 384.282C288.323 383.799 288.446 383.36 288.728 382.988C287.355 382.46 286.264 381.661 285.545 380.569C284.78 379.478 284.42 378.274 284.42 376.901C284.42 376.013 284.577 375.124 284.948 374.325C285.308 373.515 285.837 372.795 286.478 372.142C287.119 371.534 287.929 371.051 288.896 370.646C289.863 370.286 290.955 370.083 292.158 370.083C293.047 370.083 293.89 370.207 294.7 370.443C295.465 370.691 296.151 370.972 296.792 371.366L302.281 370.151L302.438 373.864L299.412 374.55C299.694 375.315 299.851 376.08 299.851 376.89C299.851 377.813 299.649 378.668 299.289 379.467C298.929 380.277 298.4 380.997 297.759 381.605C297.073 382.212 296.263 382.696 295.296 383.056C294.329 383.416 293.283 383.585 292.147 383.585H291.821C291.742 383.742 291.742 383.866 291.742 383.945V384.271C291.742 384.631 291.821 384.957 291.989 385.194H292.192C293.485 385.194 294.734 385.318 295.903 385.554C297.028 385.801 298.04 386.161 298.884 386.645C299.727 387.129 300.414 387.77 300.897 388.502C301.381 389.233 301.628 390.111 301.628 391.123C301.628 392.136 301.381 393.058 300.897 393.79C300.414 394.521 299.727 395.118 298.884 395.601C298.04 396.085 297.028 396.445 295.903 396.693C294.734 396.94 293.485 397.053 292.192 397.053C290.898 397.053 289.616 396.974 288.48 396.726C287.31 396.479 286.298 396.119 285.455 395.635C284.611 395.151 283.959 394.544 283.475 393.824C282.991 393.092 282.744 392.17 282.744 391.123L282.766 391.135ZM287.085 391.135C287.085 391.866 287.524 392.383 288.458 392.788C289.346 393.194 290.595 393.351 292.203 393.351C293.811 393.351 295.026 393.194 295.915 392.788C296.803 392.428 297.287 391.866 297.287 391.135C297.287 390.493 296.848 389.919 295.993 389.526C295.139 389.132 293.901 388.918 292.203 388.918C290.505 388.918 289.256 389.121 288.368 389.526C287.479 389.931 287.074 390.493 287.074 391.135H287.085ZM288.784 376.901C288.784 377.79 289.065 378.477 289.672 379.039C290.28 379.602 291.123 379.849 292.169 379.849C293.136 379.849 293.946 379.602 294.587 379.084C295.229 378.555 295.555 377.835 295.555 376.901C295.555 376.058 295.228 375.326 294.666 374.719C294.104 374.156 293.26 373.83 292.169 373.83C291.078 373.83 290.28 374.156 289.672 374.752C289.065 375.36 288.784 376.08 288.784 376.89V376.901ZM320.839 386.859C319.916 387.669 318.859 388.232 317.656 388.592C316.441 388.952 315.193 389.12 313.91 389.12C312.459 389.12 311.132 388.918 309.918 388.434C308.703 387.995 307.657 387.343 306.813 386.499C305.97 385.689 305.317 384.687 304.834 383.517C304.35 382.347 304.148 381.053 304.148 379.602C304.148 378.308 304.35 377.059 304.789 375.889C305.227 374.764 305.88 373.751 306.678 372.862C307.488 372.018 308.489 371.332 309.704 370.848C310.874 370.364 312.201 370.083 313.73 370.083C314.855 370.083 315.991 370.286 317.037 370.691C318.083 371.096 318.972 371.703 319.781 372.423C320.546 373.155 321.154 374.032 321.637 375.09C322.076 376.136 322.323 377.273 322.323 378.522C322.323 379.084 322.278 379.568 322.245 379.928C322.2 380.333 322.121 380.693 322.042 381.019H308.939C309.141 382.392 309.749 383.439 310.716 384.17C311.683 384.901 312.932 385.261 314.383 385.261C315.507 385.261 316.475 385.104 317.363 384.777C318.252 384.451 318.938 384.046 319.5 383.607L320.827 386.87L320.839 386.859ZM313.539 373.954C312.133 373.954 311.042 374.314 310.277 375.045C309.513 375.776 309.029 376.699 308.782 377.914H317.689C317.689 376.789 317.363 375.855 316.643 375.09C315.912 374.359 314.866 373.965 313.539 373.965V373.954ZM335.933 360.441H338.115C338.756 360.441 339.487 360.396 340.207 360.396C340.927 360.396 341.658 360.351 342.389 360.351C343.12 360.351 343.716 360.306 344.244 360.306C347.068 360.306 349.441 360.711 351.465 361.431C353.479 362.196 355.098 363.208 356.38 364.491C357.674 365.785 358.596 367.236 359.203 368.924C359.766 370.623 360.092 372.39 360.092 374.246C360.092 376.26 359.732 378.117 359.08 379.894C358.394 381.672 357.381 383.202 356.02 384.496C354.648 385.79 352.995 386.836 350.982 387.602C348.968 388.367 346.584 388.727 343.93 388.727H342.4C341.838 388.727 341.185 388.682 340.544 388.682H338.531C337.8 388.682 337.159 388.637 336.518 388.637H335.955V360.407L335.933 360.441ZM344.154 364.952C343.547 364.952 342.985 364.997 342.501 364.997C341.973 364.997 341.455 365.042 340.893 365.076V384.035C341.579 384.114 342.186 384.114 342.749 384.114H344.076C345.774 384.114 347.259 383.911 348.631 383.427C349.958 382.943 351.094 382.302 352.016 381.447C352.905 380.603 353.625 379.557 354.108 378.342C354.592 377.126 354.839 375.799 354.839 374.269C354.839 372.862 354.592 371.568 354.108 370.432C353.625 369.307 352.894 368.294 352.016 367.484C351.094 366.674 349.958 366.077 348.665 365.627C347.338 365.189 345.842 364.941 344.154 364.941V364.952ZM379.494 386.848C378.571 387.658 377.514 388.22 376.311 388.58C375.096 388.94 373.848 389.109 372.565 389.109C371.114 389.109 369.787 388.907 368.573 388.423C367.358 387.984 366.312 387.332 365.468 386.488C364.625 385.678 363.972 384.676 363.489 383.506C363.005 382.336 362.803 381.042 362.803 379.59C362.803 378.297 363.005 377.048 363.444 375.878C363.882 374.752 364.535 373.74 365.333 372.851C366.143 372.007 367.144 371.321 368.359 370.837C369.529 370.353 370.856 370.072 372.385 370.072C373.51 370.072 374.646 370.274 375.692 370.679C376.738 371.084 377.627 371.692 378.436 372.412C379.201 373.143 379.809 374.021 380.292 375.079C380.731 376.125 380.978 377.261 380.978 378.51C380.978 379.073 380.933 379.557 380.9 379.917C380.855 380.322 380.776 380.682 380.697 381.008H367.594C367.796 382.381 368.404 383.427 369.371 384.159C370.338 384.89 371.587 385.25 373.038 385.25C374.162 385.25 375.13 385.092 376.018 384.766C376.907 384.44 377.593 384.035 378.155 383.596L379.482 386.859L379.494 386.848ZM372.194 373.942C370.788 373.942 369.697 374.302 368.932 375.034C368.168 375.765 367.684 376.688 367.437 377.903H376.344C376.344 376.778 376.018 375.844 375.298 375.079C374.567 374.347 373.521 373.954 372.194 373.954V373.942ZM384.712 370.511H389.346V372.322C389.875 371.759 390.595 371.231 391.528 370.826C392.417 370.421 393.418 370.184 394.554 370.184C395.69 370.184 396.646 370.342 397.579 370.623C398.468 370.904 399.278 371.354 399.919 371.951C400.56 372.592 401.089 373.402 401.449 374.37C401.808 375.382 402.011 376.586 402.011 378.004V388.648H397.377V378.803C397.377 377.351 397.017 376.305 396.286 375.574C395.555 374.887 394.588 374.527 393.305 374.527C392.496 374.527 391.776 374.685 391.123 375.011C390.482 375.337 389.875 375.743 389.346 376.26V388.648H384.712V370.499V370.511ZM406.319 365.47H410.953V370.511H416.801V374.865H410.953V381.481C410.953 382.493 411.11 383.292 411.436 383.855C411.762 384.462 412.325 384.744 413.135 384.744C413.742 384.744 414.259 384.665 414.743 384.417C415.182 384.17 415.586 383.934 415.913 383.686L417.319 387.275C416.756 387.759 416.025 388.164 415.103 388.524C414.181 388.884 413.123 389.053 411.954 389.053C409.862 389.053 408.411 388.445 407.556 387.163C406.712 385.914 406.307 384.102 406.307 381.762V365.47H406.319ZM421.491 371.805C422.256 371.366 423.223 370.961 424.359 370.589C425.484 370.263 426.699 370.061 427.902 370.061C429.23 370.061 430.366 370.263 431.288 370.589C432.21 370.916 432.986 371.399 433.549 372.041C434.111 372.682 434.516 373.492 434.763 374.415C435.011 375.337 435.168 376.395 435.168 377.599V388.648H431.142V386.555C430.658 387.287 429.927 387.849 429.005 388.254C428.082 388.693 426.991 388.895 425.777 388.895C424.078 388.895 422.717 388.412 421.66 387.444C420.614 386.476 420.085 385.104 420.085 383.326C420.085 382.358 420.243 381.469 420.614 380.749C420.94 380.018 421.424 379.377 422.02 378.893C422.582 378.409 423.313 378.049 424.112 377.802C424.922 377.554 425.765 377.441 426.688 377.441C427.497 377.441 428.262 377.565 428.982 377.802C429.702 378.038 430.309 378.285 430.793 378.612C430.838 377.081 430.635 375.945 430.152 375.146C429.668 374.336 428.78 373.931 427.407 373.931C426.361 373.931 425.473 374.089 424.742 374.336C424.011 374.617 423.291 374.899 422.65 375.18L421.48 371.793L421.491 371.805ZM427.295 384.991C428.262 384.991 428.993 384.834 429.556 384.462C430.084 384.136 430.478 383.731 430.804 383.337V381.481C429.994 380.918 428.948 380.592 427.621 380.592C426.811 380.592 426.125 380.794 425.563 381.154C425.001 381.515 424.719 382.077 424.719 382.853C424.719 383.585 424.967 384.102 425.45 384.462C425.934 384.822 426.575 384.991 427.306 384.991H427.295ZM439.915 360.429H444.548V381.762C444.548 382.808 444.672 383.54 444.908 384.024C445.145 384.507 445.549 384.71 446.123 384.71C446.483 384.71 446.809 384.665 447.135 384.507C447.416 384.384 447.698 384.226 448.024 383.979L448.991 387.523C448.429 387.962 447.776 388.333 447.012 388.614C446.202 388.94 445.279 389.053 444.189 389.053C442.783 389.053 441.725 388.648 441.006 387.759C440.286 386.87 439.915 385.498 439.915 383.641V360.407V360.429Z" fill="url(#paint1_linear_3665_803)" id="path-1"/>
<path d="M168.932 348.435H0.660156C0.660156 461.962 64.6351 551.108 96.6339 581.487L214.697 461.31C177.57 425.181 168.718 370.994 168.932 348.424V348.435Z" fill="#87B763" id="path-9"/>
<path d="M168.932 348.435C168.718 371.006 177.57 425.181 214.697 461.321L195.015 481.349C150.025 434.059 139.992 374.19 140.589 348.435H168.932Z" fill="#6CAA43" id="path-9"/>
<path d="M543.559 448.157H545.471V462.109H553.232V463.909H543.559V448.157Z" fill="white"/>
<path d="M559.373 453.569C562.612 453.569 564.772 455.819 564.772 458.857C564.772 461.895 562.612 464.145 559.373 464.145C556.134 464.145 553.974 461.895 553.974 458.857C553.974 455.819 556.134 453.569 559.373 453.569ZM559.373 462.457C561.397 462.457 562.86 461.017 562.86 458.857C562.86 456.697 561.397 455.257 559.373 455.257C557.348 455.257 555.886 456.719 555.886 458.857C555.886 460.995 557.348 462.457 559.373 462.457Z" fill="white"/>
<path d="M575.996 462.457C575.142 463.56 573.657 464.145 572.105 464.145C568.888 464.145 566.684 462.052 566.684 458.857C566.684 455.909 568.843 453.569 571.812 453.569C573.432 453.569 574.849 453.951 575.794 454.896L574.962 456.314C574.107 455.527 573.117 455.257 572.06 455.257C570.238 455.257 568.596 456.719 568.596 458.857C568.596 460.995 570.238 462.457 572.24 462.457C573.455 462.457 574.467 461.917 575.142 461.152L575.996 462.457Z" fill="white"/>
<path d="M578.404 454.491C579.303 453.929 580.518 453.569 581.778 453.569C584.657 453.569 585.669 455.076 585.669 457.709V463.92H583.96V462.615C583.352 463.38 582.385 464.078 580.72 464.078C578.876 464.078 577.616 462.907 577.616 460.95C577.616 458.879 579.258 457.732 581.44 457.732C582.228 457.732 583.285 457.889 583.96 458.384C583.96 456.494 583.667 455.189 581.665 455.189C580.428 455.189 579.686 455.504 578.876 455.932L578.404 454.491ZM583.96 461.152V459.87C583.33 459.42 582.565 459.195 581.688 459.195C580.608 459.195 579.528 459.69 579.528 460.86C579.528 461.827 580.181 462.457 581.35 462.457C582.678 462.457 583.442 461.76 583.96 461.152Z" fill="white"/>
<path d="M588.458 450.97H590.258V453.783H593.97V455.47H590.258V459.881C590.258 461.479 590.775 462.401 592.058 462.401C592.755 462.401 593.295 462.109 593.655 461.839L594.217 463.234C593.677 463.684 592.755 464.089 591.63 464.089C589.358 464.089 588.458 462.649 588.458 460.061V450.97Z" fill="white"/>
<path d="M598.064 448.899C598.626 448.899 599.166 449.327 599.166 449.979C599.166 450.722 598.626 451.15 598.064 451.15C597.434 451.15 596.894 450.722 596.894 449.979C596.894 449.327 597.434 448.899 598.064 448.899ZM597.119 453.782H598.919V463.909H597.119V453.782Z" fill="white"/>
<path d="M607.378 453.569C610.617 453.569 612.776 455.819 612.776 458.857C612.776 461.895 610.617 464.145 607.378 464.145C604.138 464.145 601.979 461.895 601.979 458.857C601.979 455.819 604.138 453.569 607.378 453.569ZM607.378 462.457C609.402 462.457 610.863 461.017 610.863 458.857C610.863 456.697 609.402 455.257 607.378 455.257C605.353 455.257 603.891 456.719 603.891 458.857C603.891 460.995 605.353 462.457 607.378 462.457Z" fill="white"/>
<path d="M615.362 453.794H617.162V455.031C617.859 454.266 619.141 453.614 620.469 453.614C623.1 453.614 624.675 454.896 624.675 458.069V463.92H622.876V458.407C622.876 456.292 621.908 455.301 620.019 455.301C618.871 455.301 617.814 455.864 617.162 456.607V463.92H615.362V453.794Z" fill="white"/>
<path d="M627.374 456.427C627.374 454.649 628.813 453.569 630.815 453.569C632.48 453.569 633.694 454.176 634.302 454.761L633.448 456.134C632.841 455.594 631.963 455.144 630.906 455.144C629.849 455.144 629.286 455.729 629.286 456.404C629.286 458.542 634.753 457.529 634.753 461.085C634.753 463.223 632.863 464.145 630.839 464.145C629.197 464.145 627.577 463.29 627.104 462.57L628.117 461.287C628.702 461.962 630.029 462.57 631.041 462.57C631.986 462.57 632.841 462.097 632.841 461.175C632.841 459.127 627.374 460.14 627.374 456.427Z" fill="white"/>
<path d="M539.578 490.924L529.747 478.547V490.924H527.948V475.172H529.477L539.308 487.593V475.172H541.107V490.924H539.578Z" fill="white"/>
<path d="M553.637 489.821C552.647 490.721 551.185 491.149 549.835 491.149C546.551 491.149 544.414 489.056 544.414 485.86C544.414 482.913 546.303 480.572 549.633 480.572C552.242 480.572 554.334 482.417 554.334 485.208C554.334 485.703 554.289 486.108 554.222 486.423H546.438C546.596 488.336 547.99 489.461 549.97 489.461C551.275 489.461 552.422 489.011 553.074 488.403L553.637 489.821ZM546.326 484.96H552.467C552.377 483.295 551.297 482.26 549.543 482.26C547.698 482.26 546.528 483.408 546.326 484.96Z" fill="white"/>
<path d="M556.853 481.495C557.753 480.932 558.968 480.572 560.228 480.572C563.107 480.572 564.119 482.08 564.119 484.713V490.924H562.41V489.618C561.802 490.383 560.835 491.081 559.17 491.081C557.326 491.081 556.066 489.911 556.066 487.953C556.066 485.883 557.708 484.735 559.89 484.735C560.678 484.735 561.735 484.893 562.41 485.388C562.41 483.498 562.117 482.192 560.115 482.192C558.878 482.192 558.136 482.507 557.326 482.935L556.853 481.495ZM562.41 488.156V486.873C561.78 486.423 561.015 486.198 560.138 486.198C559.058 486.198 557.978 486.693 557.978 487.863C557.978 488.831 558.631 489.461 559.8 489.461C561.127 489.461 561.892 488.763 562.41 488.156Z" fill="white"/>
<path d="M567.134 480.797H568.933V481.99C569.451 481.225 570.193 480.617 571.475 480.617C572.307 480.617 572.712 480.752 573.05 481L572.42 482.688C571.925 482.395 571.655 482.305 571.048 482.305C569.878 482.305 569.316 483.003 568.933 483.745V490.924H567.134V480.797Z" fill="white"/>
<path d="M585.939 484.173V490.924H584.027V484.173L578.448 475.172H580.653L585.062 482.372L589.493 475.172H591.585L585.939 484.173Z" fill="white"/>
<path d="M595.612 480.572C598.851 480.572 601.011 482.823 601.011 485.86C601.011 488.898 598.851 491.149 595.612 491.149C592.373 491.149 590.213 488.898 590.213 485.86C590.213 482.823 592.373 480.572 595.612 480.572ZM595.612 489.461C597.636 489.461 599.099 488.021 599.099 485.86C599.099 483.7 597.636 482.26 595.612 482.26C593.587 482.26 592.125 483.723 592.125 485.86C592.125 487.998 593.587 489.461 595.612 489.461Z" fill="white"/>
<path d="M612.483 490.924H610.683V489.483C609.986 490.339 608.704 491.149 607.107 491.149C604.857 491.149 603.373 489.798 603.373 486.828V480.797H605.172V486.423C605.172 488.336 605.937 489.461 607.782 489.461C608.951 489.461 610.053 488.763 610.683 487.953V480.797H612.483V490.924Z" fill="white"/>
<path d="M46.1225 240.275H47.7646L54.5355 256.117H52.4885L50.464 251.346H43.2882L41.2861 256.117H39.3516L46.1225 240.275ZM44.053 249.546H49.7216L46.8873 242.818L44.053 249.546Z" fill="white"/>
<path d="M59.8665 256.218H58.5618L53.8604 246.002H55.9749L58.4268 251.47C58.7193 252.123 59.0342 252.978 59.2816 253.72C59.5066 252.978 59.8215 252.1 60.1139 251.425L62.4309 246.002H64.3428L59.8665 256.218Z" fill="white"/>
<path d="M66.1428 246.688C67.0426 246.126 68.2573 245.766 69.517 245.766C72.3963 245.766 73.4086 247.273 73.4086 249.906V256.117H71.699V254.812C71.0916 255.577 70.1244 256.274 68.4597 256.274C66.6152 256.274 65.3555 255.104 65.3555 253.147C65.3555 251.076 66.9976 249.929 69.1796 249.929C69.9669 249.929 71.0241 250.086 71.699 250.581C71.699 248.691 71.4066 247.386 69.4045 247.386C68.1673 247.386 67.425 247.701 66.6152 248.128L66.1428 246.688ZM71.699 253.349V252.066C71.0691 251.616 70.3043 251.391 69.427 251.391C68.3473 251.391 67.2675 251.886 67.2675 253.057C67.2675 254.024 67.9199 254.654 69.0896 254.654C70.4168 254.654 71.1816 253.957 71.699 253.349Z" fill="white"/>
<path d="M77.8621 241.107C78.4245 241.107 78.9643 241.535 78.9643 242.188C78.9643 242.93 78.4245 243.358 77.8621 243.358C77.2323 243.358 76.6924 242.93 76.6924 242.188C76.6924 241.535 77.2323 241.107 77.8621 241.107ZM76.9173 245.991H78.7169V256.117H76.9173V245.991Z" fill="white"/>
<path d="M82.4512 240.365H84.2508V252.607C84.2508 253.979 84.5882 254.609 85.443 254.609C85.9379 254.609 86.3878 254.384 86.7252 254.159L87.1301 255.532C86.5903 255.959 85.8029 256.297 84.7457 256.297C83.216 256.297 82.4512 255.374 82.4512 253.417V240.365Z" fill="white"/>
<path d="M89.0423 246.688C89.942 246.126 91.1568 245.766 92.4165 245.766C95.2958 245.766 96.308 247.273 96.308 249.906V256.117H94.5984V254.812C93.9911 255.577 93.0238 256.274 91.3592 256.274C89.5146 256.274 88.2549 255.104 88.2549 253.147C88.2549 251.076 89.8971 249.929 92.079 249.929C92.8664 249.929 93.9236 250.086 94.5984 250.581C94.5984 248.691 94.306 247.386 92.304 247.386C91.0668 247.386 90.3244 247.701 89.5146 248.128L89.0423 246.688ZM94.5984 253.349V252.066C93.9686 251.616 93.2038 251.391 92.3265 251.391C91.2467 251.391 90.167 251.886 90.167 253.057C90.167 254.024 90.8193 254.654 91.9891 254.654C93.3162 254.654 94.0811 253.957 94.5984 253.349Z" fill="white"/>
<path d="M99.3223 240.365H101.122V246.958C101.841 246.306 103.056 245.766 104.271 245.766C107.285 245.766 109.085 247.903 109.085 250.896C109.085 254.227 106.858 256.342 103.461 256.342C101.841 256.342 100.289 255.869 99.3223 255.172V240.365ZM101.122 248.759V253.957C101.931 254.497 102.674 254.654 103.551 254.654C105.598 254.654 107.173 253.304 107.173 251.031C107.173 248.759 105.823 247.453 103.866 247.453C102.696 247.453 101.616 248.128 101.122 248.759Z" fill="white"/>
<path d="M113.111 241.107C113.674 241.107 114.214 241.535 114.214 242.188C114.214 242.93 113.674 243.358 113.111 243.358C112.482 243.358 111.942 242.93 111.942 242.188C111.942 241.535 112.482 241.107 113.111 241.107ZM112.167 245.991H113.966V256.117H112.167V245.991Z" fill="white"/>
<path d="M117.7 240.365H119.5V252.607C119.5 253.979 119.837 254.609 120.692 254.609C121.187 254.609 121.637 254.384 121.974 254.159L122.379 255.532C121.839 255.959 121.052 256.297 119.995 256.297C118.465 256.297 117.7 255.374 117.7 253.417V240.365Z" fill="white"/>
<path d="M125.663 241.107C126.226 241.107 126.766 241.535 126.766 242.188C126.766 242.93 126.226 243.358 125.663 243.358C125.034 243.358 124.494 242.93 124.494 242.188C124.494 241.535 125.034 241.107 125.663 241.107ZM124.719 245.991H126.518V256.117H124.719V245.991Z" fill="white"/>
<path d="M130.027 243.178H131.827V245.991H135.539V247.678H131.827V252.089C131.827 253.687 132.344 254.609 133.626 254.609C134.324 254.609 134.864 254.317 135.224 254.047L135.786 255.442C135.246 255.892 134.324 256.297 133.199 256.297C130.927 256.297 130.027 254.857 130.027 252.269V243.178Z" fill="white"/>
<path d="M143.209 256.128C141.725 259.751 140.78 260.629 139.34 260.629C138.575 260.629 137.968 260.359 137.428 259.999L138.013 258.626C138.35 258.784 138.733 258.964 139.138 258.964C139.993 258.964 140.622 258.288 141.297 256.668L141.522 256.128L136.663 246.002H138.823L141.792 252.438C142.017 252.955 142.197 253.45 142.399 253.968C142.534 253.473 142.692 252.955 142.872 252.415L145.211 246.002H147.258L143.209 256.128Z" fill="white"/>
<path d="M54.2432 271.351C54.2432 268.539 55.5479 267.143 57.7973 267.143C59.0121 267.143 59.9793 267.548 60.4967 268.043L59.8669 269.416C59.4395 269.056 58.8546 268.831 58.0898 268.831C56.8076 268.831 56.0428 269.664 56.0428 271.554V272.994H59.417V274.682H56.0428V283.12H54.2432V271.351Z" fill="white"/>
<path d="M65.9623 272.769C69.2015 272.769 71.361 275.019 71.361 278.057C71.361 281.095 69.2015 283.345 65.9623 283.345C62.723 283.345 60.5635 281.095 60.5635 278.057C60.5635 275.019 62.723 272.769 65.9623 272.769ZM65.9623 281.658C67.9868 281.658 69.4489 280.218 69.4489 278.057C69.4489 275.897 67.9868 274.457 65.9623 274.457C63.9377 274.457 62.4756 275.92 62.4756 278.057C62.4756 280.195 63.9377 281.658 65.9623 281.658Z" fill="white"/>
<path d="M73.9482 272.994H75.7478V274.187C76.2652 273.422 77.0075 272.814 78.2897 272.814C79.122 272.814 79.5269 272.949 79.8643 273.197L79.2345 274.884C78.7396 274.592 78.4696 274.502 77.8623 274.502C76.6926 274.502 76.1302 275.199 75.7478 275.942V283.12H73.9482V272.994Z" fill="white"/>
<path d="M87.4004 267.391C88.2777 267.368 90.2572 267.301 91.7194 267.301C95.476 267.301 96.7807 269.011 96.7807 271.194C96.7807 273.174 95.5885 274.344 94.0813 274.839V274.884C96.0384 275.199 97.3431 276.46 97.3431 278.62C97.3431 281.815 94.8911 283.188 91.6294 283.188C90.2347 283.188 88.3227 283.143 87.4004 283.098V267.391ZM89.3125 269.169V274.254H91.8319C93.4965 274.254 94.8686 273.332 94.8686 271.622C94.8686 269.911 93.7664 269.101 91.6744 269.101C90.8421 269.101 89.8748 269.146 89.3125 269.169ZM89.3125 275.942V281.298C89.8298 281.343 90.8421 281.388 91.7419 281.388C94.0588 281.388 95.431 280.443 95.431 278.507C95.431 276.842 94.1263 275.942 91.8544 275.942H89.3125Z" fill="white"/>
<path d="M109.422 283.132H107.623V281.691C106.925 282.547 105.643 283.357 104.046 283.357C101.796 283.357 100.312 282.006 100.312 279.036V273.005H102.111V278.631C102.111 280.544 102.876 281.669 104.721 281.669C105.89 281.669 106.993 280.971 107.623 280.161V273.005H109.422V283.132Z" fill="white"/>
<path d="M112.347 275.627C112.347 273.849 113.786 272.769 115.788 272.769C117.453 272.769 118.668 273.377 119.275 273.962L118.42 275.334C117.813 274.794 116.936 274.344 115.878 274.344C114.821 274.344 114.259 274.929 114.259 275.604C114.259 277.742 119.725 276.73 119.725 280.285C119.725 282.423 117.835 283.345 115.811 283.345C114.169 283.345 112.549 282.49 112.077 281.77L113.089 280.488C113.674 281.163 115.001 281.77 116.013 281.77C116.958 281.77 117.813 281.298 117.813 280.375C117.813 278.327 112.347 279.34 112.347 275.627Z" fill="white"/>
<path d="M127.508 283.132C126.023 286.755 125.078 287.632 123.639 287.632C122.874 287.632 122.267 287.362 121.727 287.002L122.312 285.629C122.649 285.787 123.031 285.967 123.436 285.967C124.291 285.967 124.921 285.292 125.596 283.672L125.821 283.132L120.962 273.005H123.121L126.091 279.441C126.316 279.959 126.496 280.454 126.698 280.971C126.833 280.476 126.99 279.959 127.17 279.419L129.51 273.005H131.557L127.508 283.132Z" fill="white"/>
<path d="M73.5205 294.372H75.4326V308.324H83.1932V310.124H73.5205V294.372Z" fill="white"/>
<path d="M86.2527 295.114C86.8151 295.114 87.355 295.542 87.355 296.195C87.355 296.937 86.8151 297.365 86.2527 297.365C85.6229 297.365 85.083 296.937 85.083 296.195C85.083 295.542 85.6229 295.114 86.2527 295.114ZM85.308 299.998H87.1075V310.124H85.308V299.998Z" fill="white"/>
<path d="M95.3411 310.225H94.0364L89.335 300.009H91.4495L93.9014 305.477C94.1938 306.13 94.5088 306.985 94.7562 307.727C94.9811 306.985 95.2961 306.107 95.5885 305.432L97.9055 300.009H99.8175L95.3411 310.225Z" fill="white"/>
<path d="M109.692 309.033C108.702 309.933 107.24 310.36 105.89 310.36C102.606 310.36 100.469 308.267 100.469 305.072C100.469 302.124 102.359 299.784 105.688 299.784C108.297 299.784 110.389 301.629 110.389 304.419C110.389 304.915 110.344 305.32 110.277 305.635H102.494C102.651 307.547 104.046 308.673 106.025 308.673C107.33 308.673 108.477 308.222 109.13 307.615L109.692 309.033ZM102.381 304.172H108.522C108.432 302.507 107.353 301.472 105.598 301.472C103.753 301.472 102.584 302.619 102.381 304.172Z" fill="white"/>
<path d="M112.504 302.631C112.504 300.853 113.944 299.773 115.946 299.773C117.61 299.773 118.825 300.38 119.432 300.965L118.578 302.338C117.97 301.798 117.093 301.348 116.036 301.348C114.978 301.348 114.416 301.933 114.416 302.608C114.416 304.746 119.882 303.733 119.882 307.289C119.882 309.426 117.993 310.349 115.968 310.349C114.326 310.349 112.707 309.494 112.234 308.774L113.246 307.491C113.831 308.166 115.158 308.774 116.171 308.774C117.115 308.774 117.97 308.301 117.97 307.379C117.97 305.331 112.504 306.344 112.504 302.631Z" fill="white"/>
<path d="M544.369 233.321H546.281V249.074H544.369V233.321Z" fill="white"/>
<path d="M550.712 238.947H552.512V240.185C553.209 239.42 554.491 238.767 555.819 238.767C558.451 238.767 560.025 240.05 560.025 243.223V249.073H558.226V243.56C558.226 241.445 557.258 240.455 555.369 240.455C554.222 240.455 553.164 241.017 552.512 241.76V249.073H550.712V238.947Z" fill="white"/>
<path d="M563.129 242.098H568.506V243.785H563.129V242.098Z" fill="white"/>
<path d="M583.127 241.94H574.467V249.074H572.555V233.321H574.467V240.14H583.127V233.321H585.039V249.074H583.127V241.94Z" fill="white"/>
<path d="M593.745 238.722C596.984 238.722 599.143 240.973 599.143 244.01C599.143 247.048 596.984 249.299 593.745 249.299C590.505 249.299 588.346 247.048 588.346 244.01C588.346 240.973 590.505 238.722 593.745 238.722ZM593.745 247.611C595.769 247.611 597.231 246.171 597.231 244.01C597.231 241.85 595.769 240.41 593.745 240.41C591.72 240.41 590.258 241.873 590.258 244.01C590.258 246.148 591.72 247.611 593.745 247.611Z" fill="white"/>
<path d="M610.616 249.074H608.816V247.633C608.119 248.488 606.837 249.299 605.24 249.299C602.99 249.299 601.505 247.948 601.505 244.978V238.947H603.305V244.573C603.305 246.486 604.07 247.611 605.914 247.611C607.084 247.611 608.186 246.913 608.816 246.103V238.947H610.616V249.074Z" fill="white"/>
<path d="M613.539 241.58C613.539 239.802 614.98 238.722 616.982 238.722C618.646 238.722 619.861 239.33 620.469 239.915L619.614 241.288C619.006 240.747 618.129 240.297 617.072 240.297C616.015 240.297 615.452 240.883 615.452 241.558C615.452 243.695 620.918 242.683 620.918 246.238C620.918 248.376 619.029 249.299 617.004 249.299C615.362 249.299 613.743 248.443 613.27 247.723L614.281 246.441C614.866 247.116 616.194 247.723 617.206 247.723C618.151 247.723 619.005 247.251 619.005 246.328C619.005 244.28 613.539 245.293 613.539 241.58Z" fill="white"/>
<path d="M632.098 247.971C631.109 248.871 629.646 249.299 628.297 249.299C625.012 249.299 622.875 247.206 622.875 244.01C622.875 241.063 624.765 238.722 628.094 238.722C630.704 238.722 632.796 240.567 632.796 243.358C632.796 243.853 632.751 244.258 632.683 244.573H624.9C625.057 246.486 626.452 247.611 628.432 247.611C629.736 247.611 630.884 247.161 631.536 246.553L632.098 247.971ZM624.788 243.11H630.929C630.839 241.445 629.759 240.41 628.004 240.41C626.16 240.41 624.99 241.558 624.788 243.11Z" fill="white"/>
<path d="M554.582 260.325H554.852C555.886 260.325 557.596 260.258 558.878 260.258C565.177 260.258 567.718 263.88 567.718 267.999C567.718 272.477 564.704 276.122 558.698 276.122C557.641 276.122 556.156 276.077 554.829 276.077H554.582V260.325ZM556.494 262.125V274.277C557.528 274.299 558.496 274.322 558.766 274.322C563.265 274.322 565.694 271.666 565.694 267.999C565.694 264.578 563.399 262.058 558.833 262.058C557.888 262.058 557.281 262.103 556.494 262.125Z" fill="white"/>
<path d="M578.808 274.974C577.818 275.874 576.356 276.302 575.007 276.302C571.722 276.302 569.585 274.209 569.585 271.014C569.585 268.066 571.475 265.726 574.804 265.726C577.414 265.726 579.506 267.571 579.506 270.361C579.506 270.856 579.461 271.261 579.393 271.576H571.61C571.767 273.489 573.162 274.614 575.142 274.614C576.446 274.614 577.594 274.164 578.246 273.557L578.808 274.974ZM571.497 270.114H577.639C577.549 268.449 576.469 267.413 574.714 267.413C572.87 267.413 571.7 268.561 571.497 270.114Z" fill="white"/>
<path d="M581.958 265.951H583.757V267.188C584.454 266.423 585.737 265.771 587.064 265.771C589.696 265.771 591.27 267.053 591.27 270.226V276.077H589.471V270.564C589.471 268.449 588.503 267.458 586.614 267.458C585.467 267.458 584.409 268.021 583.757 268.764V276.077H581.958V265.951Z" fill="white"/>
<path d="M594.082 263.138H595.882V265.951H599.593V267.638H595.882V272.049C595.882 273.647 596.399 274.569 597.681 274.569C598.379 274.569 598.919 274.277 599.279 274.007L599.841 275.402C599.301 275.852 598.379 276.257 597.254 276.257C594.982 276.257 594.082 274.817 594.082 272.229V263.138Z" fill="white"/>
<path d="M602.304 266.648C603.204 266.086 604.418 265.726 605.678 265.726C608.557 265.726 609.57 267.233 609.57 269.866V276.077H607.86V274.772C607.253 275.537 606.285 276.235 604.621 276.235C602.776 276.235 601.517 275.064 601.517 273.107C601.517 271.036 603.159 269.889 605.341 269.889C606.128 269.889 607.185 270.046 607.86 270.541C607.86 268.651 607.568 267.346 605.566 267.346C604.328 267.346 603.586 267.661 602.776 268.088L602.304 266.648ZM607.86 273.309V272.026C607.23 271.576 606.465 271.351 605.588 271.351C604.508 271.351 603.429 271.846 603.429 273.017C603.429 273.984 604.081 274.614 605.251 274.614C606.578 274.614 607.343 273.917 607.86 273.309Z" fill="white"/>
<path d="M612.584 260.325H614.384V272.567C614.384 273.939 614.721 274.569 615.576 274.569C616.071 274.569 616.521 274.344 616.858 274.119L617.263 275.492C616.723 275.92 615.936 276.257 614.879 276.257C613.349 276.257 612.584 275.334 612.584 273.377V260.325Z" fill="white"/>
<path d="M560.363 291.221C560.363 288.949 562.117 287.103 565.109 287.103C566.931 287.103 568.552 287.756 569.451 288.746L568.417 290.186C567.584 289.354 566.594 288.904 565.221 288.904C563.467 288.904 562.388 289.826 562.388 291.221C562.388 295.114 570.081 293.652 570.081 299.03C570.081 301.618 567.809 303.306 564.953 303.306C563.018 303.306 560.768 302.428 559.98 300.943L561.082 299.638C562.005 300.853 563.647 301.505 564.974 301.505C566.616 301.505 568.057 300.65 568.057 299.053C568.057 295.205 560.363 296.442 560.363 291.221Z" fill="white"/>
<path d="M572.825 292.954H574.624V294.147C575.322 293.337 576.671 292.729 578.066 292.729C580.945 292.729 582.745 294.867 582.745 297.86C582.745 300.853 580.653 303.306 577.481 303.306C576.401 303.306 575.344 303.081 574.624 302.608V307.581H572.825V292.954ZM574.624 295.812V300.83C575.524 301.438 576.356 301.618 577.324 301.618C579.483 301.618 580.833 300.065 580.833 297.927C580.833 295.79 579.641 294.417 577.549 294.417C576.356 294.417 575.254 295.024 574.624 295.812Z" fill="white"/>
<path d="M593.88 301.978C592.89 302.878 591.428 303.306 590.078 303.306C586.794 303.306 584.657 301.213 584.657 298.017C584.657 295.069 586.547 292.729 589.876 292.729C592.485 292.729 594.577 294.574 594.577 297.365C594.577 297.86 594.532 298.265 594.465 298.58H586.681C586.839 300.493 588.234 301.618 590.213 301.618C591.518 301.618 592.665 301.168 593.317 300.56L593.88 301.978ZM586.569 297.117H592.71C592.62 295.452 591.54 294.417 589.786 294.417C587.941 294.417 586.771 295.565 586.569 297.117Z" fill="white"/>
<path d="M605.532 301.618C604.677 302.72 603.193 303.306 601.64 303.306C598.424 303.306 596.219 301.213 596.219 298.017C596.219 295.069 598.379 292.729 601.348 292.729C602.968 292.729 604.385 293.112 605.33 294.057L604.497 295.475C603.643 294.687 602.653 294.417 601.596 294.417C599.773 294.417 598.131 295.88 598.131 298.017C598.131 300.155 599.773 301.618 601.775 301.618C602.99 301.618 604.002 301.078 604.677 300.313L605.532 301.618Z" fill="white"/>
<path d="M609.311 288.071C609.873 288.071 610.413 288.499 610.413 289.151C610.413 289.894 609.873 290.321 609.311 290.321C608.681 290.321 608.141 289.894 608.141 289.151C608.141 288.499 608.681 288.071 609.311 288.071ZM608.366 292.954H610.166V303.081H608.366V292.954Z" fill="white"/>
<path d="M613.968 293.652C614.867 293.089 616.082 292.729 617.342 292.729C620.221 292.729 621.233 294.237 621.233 296.87V303.081H619.524V301.775C618.916 302.54 617.949 303.238 616.284 303.238C614.44 303.238 613.18 302.068 613.18 300.11C613.18 298.04 614.822 296.892 617.004 296.892C617.792 296.892 618.849 297.05 619.524 297.545C619.524 295.655 619.231 294.349 617.229 294.349C615.992 294.349 615.25 294.664 614.44 295.092L613.968 293.652ZM619.524 300.313V299.03C618.894 298.58 618.129 298.355 617.252 298.355C616.172 298.355 615.092 298.85 615.092 300.02C615.092 300.988 615.745 301.618 616.914 301.618C618.241 301.618 619.006 300.92 619.524 300.313Z" fill="white"/>
<path d="M624.248 287.328H626.047V299.57C626.047 300.943 626.385 301.573 627.239 301.573C627.734 301.573 628.184 301.348 628.522 301.123L628.926 302.495C628.387 302.923 627.599 303.26 626.542 303.26C625.012 303.26 624.248 302.338 624.248 300.38V287.328Z" fill="white"/>
<path d="M632.211 288.071C632.773 288.071 633.313 288.499 633.313 289.151C633.313 289.894 632.773 290.321 632.211 290.321C631.581 290.321 631.041 289.894 631.041 289.151C631.041 288.499 631.581 288.071 632.211 288.071ZM631.266 292.954H633.066V303.081H631.266V292.954Z" fill="white"/>
<path d="M636.462 295.587C636.462 293.809 637.902 292.729 639.904 292.729C641.569 292.729 642.783 293.337 643.391 293.922L642.536 295.295C641.929 294.754 641.051 294.304 639.994 294.304C638.937 294.304 638.374 294.889 638.374 295.565C638.374 297.702 643.841 296.69 643.841 300.245C643.841 302.383 641.951 303.306 639.927 303.306C638.284 303.306 636.665 302.45 636.192 301.73L637.205 300.448C637.789 301.123 639.117 301.73 640.129 301.73C641.074 301.73 641.929 301.258 641.929 300.335C641.929 298.287 636.462 299.3 636.462 295.587Z" fill="white"/>
<path d="M646.248 290.141H648.047V292.954H651.759V294.642H648.047V299.052C648.047 300.65 648.565 301.573 649.847 301.573C650.544 301.573 651.084 301.28 651.444 301.01L652.006 302.405C651.466 302.855 650.544 303.261 649.419 303.261C647.147 303.261 646.248 301.82 646.248 299.232V290.141Z" fill="white"/>
<path d="M654.076 295.587C654.076 293.809 655.515 292.729 657.517 292.729C659.182 292.729 660.397 293.337 661.004 293.922L660.149 295.295C659.542 294.754 658.665 294.304 657.607 294.304C656.55 294.304 655.988 294.889 655.988 295.565C655.988 297.702 661.454 296.69 661.454 300.245C661.454 302.383 659.564 303.306 657.54 303.306C655.898 303.306 654.278 302.45 653.806 301.73L654.818 300.448C655.403 301.123 656.73 301.73 657.742 301.73C658.687 301.73 659.542 301.258 659.542 300.335C659.542 298.287 654.076 299.3 654.076 295.587Z" fill="white"/>
<path d="M51.2168 455.178H53.1289V470.93H51.2168V455.178Z" fill="white"/>
<path d="M57.5605 460.803H59.3601V462.041C60.0575 461.276 61.3397 460.623 62.6668 460.623C65.2987 460.623 66.8734 461.906 66.8734 465.079V470.93H65.0738V465.417C65.0738 463.301 64.1065 462.311 62.217 462.311C61.0697 462.311 60.0125 462.874 59.3601 463.616V470.93H57.5605V460.803Z" fill="white"/>
<path d="M69.9102 460.803H71.7097V462.041C72.4071 461.276 73.6893 460.623 75.0165 460.623C77.6483 460.623 79.223 461.906 79.223 465.079V470.93H77.4234V465.417C77.4234 463.301 76.4561 462.311 74.5666 462.311C73.4193 462.311 72.3621 462.874 71.7097 463.616V470.93H69.9102V460.803Z" fill="white"/>
<path d="M86.9837 460.578C90.2229 460.578 92.3824 462.829 92.3824 465.867C92.3824 468.904 90.2229 471.155 86.9837 471.155C83.7444 471.155 81.585 468.904 81.585 465.867C81.585 462.829 83.7444 460.578 86.9837 460.578ZM86.9837 469.467C89.0082 469.467 90.4704 468.027 90.4704 465.867C90.4704 463.706 89.0082 462.266 86.9837 462.266C84.9592 462.266 83.497 463.729 83.497 465.867C83.497 468.004 84.9592 469.467 86.9837 469.467Z" fill="white"/>
<path d="M99.0637 471.031H97.759L93.0576 460.815H95.1721L97.624 466.283C97.9164 466.935 98.2314 467.791 98.4788 468.533C98.7037 467.791 99.0187 466.913 99.3111 466.238L101.628 460.815H103.54L99.0637 471.031Z" fill="white"/>
<path d="M105.339 461.501C106.239 460.938 107.454 460.578 108.714 460.578C111.593 460.578 112.605 462.086 112.605 464.719V470.93H110.896V469.625C110.288 470.39 109.321 471.087 107.656 471.087C105.812 471.087 104.552 469.917 104.552 467.959C104.552 465.889 106.194 464.741 108.376 464.741C109.163 464.741 110.221 464.899 110.896 465.394C110.896 463.504 110.603 462.199 108.601 462.199C107.364 462.199 106.622 462.514 105.812 462.941L105.339 461.501ZM110.896 468.162V466.879C110.266 466.429 109.501 466.204 108.624 466.204C107.544 466.204 106.464 466.699 106.464 467.869C106.464 468.837 107.116 469.467 108.286 469.467C109.613 469.467 110.378 468.769 110.896 468.162Z" fill="white"/>
<path d="M115.395 457.991H117.194V460.803H120.906V462.491H117.194V466.902C117.194 468.499 117.711 469.422 118.994 469.422C119.691 469.422 120.231 469.129 120.591 468.859L121.153 470.255C120.613 470.705 119.691 471.11 118.566 471.11C116.294 471.11 115.395 469.67 115.395 467.082V457.991Z" fill="white"/>
<path d="M125 455.92C125.562 455.92 126.102 456.348 126.102 457.001C126.102 457.743 125.562 458.171 125 458.171C124.37 458.171 123.83 457.743 123.83 457.001C123.83 456.348 124.37 455.92 125 455.92ZM124.055 460.803H125.855V470.93H124.055V460.803Z" fill="white"/>
<path d="M134.088 471.031H132.783L128.082 460.815H130.196L132.648 466.283C132.94 466.935 133.255 467.791 133.503 468.533C133.728 467.791 134.043 466.913 134.335 466.238L136.652 460.815H138.564L134.088 471.031Z" fill="white"/>
<path d="M148.439 469.838C147.449 470.738 145.987 471.166 144.638 471.166C141.353 471.166 139.216 469.073 139.216 465.878C139.216 462.93 141.106 460.59 144.435 460.59C147.044 460.59 149.136 462.435 149.136 465.225C149.136 465.72 149.091 466.125 149.024 466.44H141.241C141.398 468.353 142.793 469.478 144.773 469.478C146.077 469.478 147.224 469.028 147.877 468.421L148.439 469.838ZM141.128 464.978H147.269C147.179 463.313 146.1 462.277 144.345 462.277C142.501 462.277 141.331 463.425 141.128 464.978Z" fill="white"/>
<path d="M54.0518 482.181H66.9863V483.981H61.4751V497.933H59.563V483.981H54.0518V482.181Z" fill="white"/>
<path d="M74.4093 496.842C73.4196 497.742 71.9574 498.17 70.6077 498.17C67.3235 498.17 65.1865 496.077 65.1865 492.881C65.1865 489.934 67.076 487.593 70.4053 487.593C73.0146 487.593 75.1067 489.438 75.1067 492.229C75.1067 492.724 75.0617 493.129 74.9942 493.444H67.211C67.3685 495.357 68.7631 496.482 70.7427 496.482C72.0474 496.482 73.1946 496.032 73.847 495.424L74.4093 496.842ZM67.0985 491.981H73.2396C73.1496 490.316 72.0699 489.281 70.3153 489.281C68.4707 489.281 67.301 490.429 67.0985 491.981Z" fill="white"/>
<path d="M86.0609 496.482C85.2061 497.585 83.7214 498.17 82.1693 498.17C78.9525 498.17 76.748 496.077 76.748 492.881C76.748 489.934 78.9075 487.593 81.8768 487.593C83.4965 487.593 84.9137 487.976 85.8585 488.921L85.0262 490.339C84.1714 489.551 83.1816 489.281 82.1244 489.281C80.3023 489.281 78.6601 490.744 78.6601 492.881C78.6601 495.019 80.3023 496.482 82.3043 496.482C83.519 496.482 84.5312 495.942 85.2061 495.177L86.0609 496.482Z" fill="white"/>
<path d="M88.4014 482.181H90.201V488.977C90.9433 488.212 92.2255 487.627 93.5077 487.627C96.1396 487.627 97.7142 488.955 97.7142 492.128V497.933H95.9146V492.375C95.9146 490.35 94.9473 489.315 93.0803 489.315C91.9555 489.315 90.8308 489.877 90.201 490.597V497.933H88.4014V482.181Z" fill="white"/>
<path d="M100.75 487.807H102.55V489.045C103.247 488.279 104.53 487.627 105.857 487.627C108.489 487.627 110.063 488.91 110.063 492.082V497.933H108.264V492.42C108.264 490.305 107.296 489.315 105.407 489.315C104.26 489.315 103.202 489.877 102.55 490.62V497.933H100.75V487.807Z" fill="white"/>
<path d="M117.824 487.582C121.063 487.582 123.223 489.832 123.223 492.87C123.223 495.908 121.063 498.158 117.824 498.158C114.585 498.158 112.425 495.908 112.425 492.87C112.425 489.832 114.585 487.582 117.824 487.582ZM117.824 496.471C119.849 496.471 121.311 495.03 121.311 492.87C121.311 490.71 119.849 489.27 117.824 489.27C115.8 489.27 114.337 490.732 114.337 492.87C114.337 495.008 115.8 496.471 117.824 496.471Z" fill="white"/>
<path d="M125.81 482.181H127.609V494.423C127.609 495.795 127.947 496.426 128.801 496.426C129.296 496.426 129.746 496.201 130.084 495.976L130.488 497.348C129.949 497.776 129.161 498.113 128.104 498.113C126.574 498.113 125.81 497.191 125.81 495.233V482.181Z" fill="white"/>
<path d="M137.057 487.582C140.296 487.582 142.456 489.832 142.456 492.87C142.456 495.908 140.296 498.158 137.057 498.158C133.818 498.158 131.658 495.908 131.658 492.87C131.658 489.832 133.818 487.582 137.057 487.582ZM137.057 496.471C139.081 496.471 140.544 495.03 140.544 492.87C140.544 490.71 139.081 489.27 137.057 489.27C135.032 489.27 133.57 490.732 133.57 492.87C133.57 495.008 135.032 496.471 137.057 496.471Z" fill="white"/>
<path d="M146.887 496.324C146.707 496.099 146.64 495.784 146.64 495.492C146.64 495.177 146.73 494.862 146.91 494.637C145.47 494.052 144.638 492.791 144.638 491.306C144.638 489.281 146.235 487.593 148.777 487.593C149.767 487.593 150.644 487.863 151.341 488.336L154.31 487.616L154.355 489.078L152.443 489.551C152.758 490.069 152.916 490.676 152.916 491.306C152.916 493.331 151.274 494.952 148.777 494.952C148.552 494.952 148.327 494.952 148.102 494.929C148.012 495.109 147.989 495.312 147.989 495.492C147.989 495.739 148.057 495.987 148.192 496.167C148.394 496.167 148.597 496.144 148.799 496.144C151.746 496.144 153.951 497.202 153.951 499.407C153.951 501.613 151.746 502.625 148.799 502.625C145.852 502.625 143.648 501.613 143.648 499.407C143.648 497.765 144.953 496.729 146.887 496.324ZM148.799 501.162C150.891 501.162 152.263 500.555 152.263 499.407C152.263 498.26 150.959 497.607 148.799 497.607C146.64 497.607 145.335 498.282 145.335 499.407C145.335 500.532 146.707 501.162 148.799 501.162ZM148.777 493.489C150.194 493.489 151.229 492.611 151.229 491.306C151.229 490.001 150.284 489.056 148.777 489.056C147.27 489.056 146.325 490.046 146.325 491.306C146.325 492.566 147.292 493.489 148.777 493.489Z" fill="white"/>
<path d="M161.306 497.944C159.822 501.567 158.877 502.445 157.437 502.445C156.672 502.445 156.065 502.175 155.525 501.815L156.11 500.442C156.447 500.6 156.83 500.78 157.235 500.78C158.089 500.78 158.719 500.105 159.394 498.485L159.619 497.944L154.76 487.818H156.92L159.889 494.254C160.114 494.772 160.294 495.267 160.496 495.784C160.631 495.289 160.789 494.772 160.969 494.232L163.308 487.818H165.355L161.306 497.944Z" fill="white"/>
<path d="M167.177 600.479C168.448 598.6 170.934 598.06 173.42 599.737C174.927 600.76 175.905 602.212 176.097 603.539L174.432 604.147C174.207 602.988 173.645 602.066 172.509 601.289C171.058 600.299 169.641 600.457 168.864 601.615C166.683 604.833 173.87 607.939 170.855 612.394C169.404 614.532 166.581 614.656 164.208 613.058C162.611 611.967 161.239 609.987 161.419 608.31L163.061 607.849C163.14 609.379 164.141 610.83 165.232 611.584C166.593 612.507 168.257 612.608 169.157 611.28C171.316 608.096 164.253 604.8 167.189 600.479H167.177Z" fill="white"/>
<path d="M176.254 609.469C177.311 609.469 178.537 609.806 179.606 610.47C182.046 612.001 182.114 613.812 180.708 616.051L177.413 621.317L175.962 620.405L176.648 619.303C175.725 619.629 174.533 619.708 173.127 618.83C171.564 617.851 171.114 616.186 172.149 614.532C173.251 612.777 175.242 612.676 177.098 613.835C177.761 614.251 178.582 614.948 178.886 615.725C179.887 614.127 180.326 612.856 178.627 611.798C177.581 611.145 176.783 611.01 175.872 610.954L176.232 609.48L176.254 609.469ZM177.435 618.065L178.11 616.974C177.817 616.254 177.289 615.657 176.535 615.196C175.624 614.622 174.443 614.465 173.825 615.466C173.307 616.287 173.532 617.165 174.522 617.784C175.647 618.481 176.67 618.301 177.424 618.065H177.435Z" fill="white"/>
<path d="M184.138 625.378L183.014 624.726L184.048 613.519L185.882 614.577L185.274 620.54C185.207 621.249 185.049 622.149 184.892 622.914C185.454 622.386 186.174 621.778 186.759 621.339L191.483 617.806L193.136 618.763L184.15 625.367L184.138 625.378Z" fill="white"/>
<path d="M195.071 619.787L196.657 620.642L191.843 629.542L190.257 628.686L195.071 619.787ZM198.22 615.939C198.715 616.209 198.985 616.839 198.67 617.412C198.321 618.065 197.635 618.189 197.14 617.919C196.589 617.615 196.319 616.985 196.668 616.332C196.983 615.759 197.658 615.635 198.209 615.939H198.22Z" fill="white"/>
<path d="M199.918 622.419L201.527 623.23L200.976 624.332C201.943 623.961 203.383 623.961 204.564 624.557C206.914 625.739 207.747 627.595 206.318 630.43L203.686 635.651L202.078 634.841L204.552 629.913C205.508 628.023 205.081 626.706 203.394 625.851C202.37 625.334 201.167 625.367 200.256 625.727L196.972 632.253L195.363 631.443L199.918 622.397V622.419Z" fill="white"/>
<path d="M209.141 636.405C209.074 636.124 209.141 635.809 209.265 635.55C209.4 635.269 209.602 635.01 209.861 634.886C208.793 633.761 208.556 632.264 209.175 630.914C210.019 629.069 212.167 628.203 214.484 629.249C215.384 629.654 216.07 630.262 216.508 630.982L219.511 631.556L218.949 632.906L217.014 632.546C217.082 633.153 216.981 633.761 216.722 634.335C215.879 636.18 213.719 636.968 211.447 635.932C211.245 635.842 211.042 635.741 210.84 635.629C210.682 635.752 210.581 635.932 210.502 636.09C210.401 636.315 210.356 636.563 210.412 636.788C210.592 636.866 210.795 636.934 210.975 637.024C213.652 638.25 215.226 640.118 214.315 642.132C213.427 644.101 210.975 644.146 208.298 642.931C205.621 641.704 204.035 639.87 204.946 637.868C205.621 636.371 207.241 635.977 209.175 636.405H209.141ZM208.871 641.603C210.772 642.47 212.279 642.492 212.752 641.446C213.213 640.422 212.313 639.263 210.345 638.374C208.377 637.485 206.914 637.553 206.442 638.576C205.981 639.6 206.959 640.748 208.871 641.614V641.603ZM212.032 634.616C213.325 635.201 214.63 634.83 215.17 633.648C215.687 632.501 215.237 631.207 213.876 630.588C212.527 629.969 211.233 630.475 210.716 631.623C210.199 632.771 210.693 634.008 212.043 634.627L212.032 634.616Z" fill="white"/>
<path d="M219.781 634.74C220.456 633.097 222.199 632.647 224.055 633.423C225.596 634.065 226.485 635.089 226.822 635.865L225.506 636.799C225.157 636.067 224.516 635.314 223.538 634.909C222.604 634.515 221.817 634.83 221.558 635.449C220.737 637.418 226.181 638.588 224.809 641.862C223.988 643.831 221.896 643.966 220.029 643.19C218.51 642.56 217.341 641.153 217.183 640.309L218.612 639.51C218.893 640.354 219.882 641.423 220.816 641.817C221.693 642.177 222.661 642.064 223.009 641.221C223.797 639.33 218.353 638.171 219.781 634.74Z" fill="white"/>
<path d="M232.086 647.713L237.327 632.861C238.159 633.153 240.285 633.862 241.219 634.189C245.459 635.685 245.909 638.419 245.088 640.737C244.233 643.156 241.725 644.799 238.092 643.516C237.496 643.302 236.619 642.965 235.899 642.65L233.886 648.354L232.086 647.713ZM238.531 635.19L236.506 640.917C237.203 641.232 237.89 641.524 238.632 641.783C240.814 642.56 242.523 641.896 243.187 640.028C243.806 638.262 243.142 636.765 240.791 635.932C240.195 635.719 239.239 635.404 238.531 635.179V635.19Z" fill="white"/>
<path d="M249.137 636.923L250.858 637.463L247.157 649.13C246.741 650.436 246.876 651.144 247.686 651.403C248.158 651.55 248.653 651.471 249.047 651.358L249.025 652.787C248.383 653.035 247.529 653.113 246.516 652.787C245.054 652.326 244.604 651.212 245.2 649.344L249.148 636.9L249.137 636.923Z" fill="white"/>
<path d="M253.523 644.922C254.547 644.63 255.806 644.619 257.021 644.967C259.788 645.766 260.35 647.488 259.619 650.019L257.91 655.983L256.268 655.51L256.628 654.25C255.829 654.812 254.715 655.217 253.107 654.767C251.33 654.261 250.441 652.787 250.981 650.908C251.555 648.917 253.445 648.264 255.548 648.872C256.301 649.085 257.28 649.535 257.786 650.188C258.303 648.377 258.382 647.038 256.459 646.486C255.267 646.149 254.468 646.239 253.568 646.43L253.512 644.911L253.523 644.922ZM257.021 652.855L257.37 651.617C256.886 651.009 256.211 650.582 255.368 650.346C254.333 650.053 253.152 650.222 252.837 651.347C252.567 652.281 253.028 653.057 254.153 653.383C255.424 653.755 256.358 653.293 257.021 652.843V652.855Z" fill="white"/>
<path d="M263.601 647.038L265.344 647.476L265.041 648.68C265.907 648.106 267.301 647.791 268.595 648.106C271.148 648.748 272.363 650.379 271.587 653.451L270.158 659.122L268.415 658.683L269.753 653.338C270.271 651.279 269.573 650.087 267.74 649.625C266.626 649.344 265.468 649.625 264.647 650.199L262.87 657.299L261.126 656.86L263.59 647.038H263.601Z" fill="white"/>
<path d="M186.973 579.248C188.244 577.369 190.729 576.817 193.215 578.494C194.722 579.518 195.701 580.958 195.892 582.285L194.227 582.893C194.002 581.734 193.429 580.812 192.293 580.046C190.842 579.068 189.425 579.225 188.649 580.384C186.467 583.613 193.665 586.707 190.662 591.163C189.211 593.312 186.388 593.436 184.015 591.838C182.406 590.758 181.034 588.766 181.214 587.101L182.856 586.64C182.946 588.159 183.936 589.621 185.038 590.364C186.399 591.287 188.075 591.377 188.964 590.06C191.112 586.865 184.049 583.591 186.973 579.259V579.248Z" fill="white"/>
<path d="M196.061 588.204C197.118 588.204 198.344 588.53 199.424 589.183C201.875 590.69 201.954 592.513 200.571 594.752L197.32 600.04L195.858 599.14L196.544 598.026C195.622 598.364 194.441 598.443 193.013 597.576C191.438 596.609 190.977 594.955 192.012 593.278C193.091 591.512 195.093 591.399 196.96 592.547C197.635 592.963 198.445 593.649 198.76 594.426C199.75 592.817 200.188 591.545 198.479 590.499C197.422 589.847 196.623 589.734 195.712 589.667L196.061 588.193V588.204ZM197.298 596.789L197.973 595.697C197.669 594.988 197.14 594.392 196.387 593.931C195.465 593.368 194.284 593.222 193.676 594.212C193.17 595.033 193.395 595.911 194.396 596.53C195.521 597.227 196.544 597.036 197.298 596.789Z" fill="white"/>
<path d="M202.629 601.255C202.584 600.974 202.674 600.659 202.82 600.412C202.978 600.142 203.203 599.905 203.473 599.804C202.505 598.589 202.393 597.081 203.124 595.787C204.114 594.021 206.329 593.334 208.545 594.572C209.411 595.056 210.041 595.72 210.412 596.474L213.359 597.295L212.684 598.589L210.783 598.06C210.806 598.668 210.648 599.275 210.333 599.826C209.344 601.593 207.117 602.201 204.946 600.974C204.755 600.862 204.552 600.749 204.372 600.625C204.204 600.738 204.091 600.907 204.001 601.064C203.877 601.278 203.821 601.525 203.844 601.751C204.024 601.852 204.204 601.931 204.384 602.032C206.948 603.472 208.354 605.475 207.274 607.399C206.217 609.278 203.776 609.12 201.212 607.68C198.647 606.24 197.219 604.271 198.299 602.358C199.097 600.929 200.751 600.659 202.629 601.255ZM201.932 606.409C203.754 607.433 205.25 607.579 205.812 606.577C206.363 605.598 205.553 604.372 203.675 603.314C201.797 602.257 200.323 602.212 199.772 603.191C199.221 604.17 200.11 605.396 201.932 606.42V606.409ZM205.666 599.714C206.903 600.412 208.23 600.142 208.871 599.016C209.49 597.914 209.152 596.597 207.836 595.855C206.543 595.123 205.216 595.517 204.597 596.62C203.979 597.723 204.372 598.994 205.666 599.725V599.714Z" fill="white"/>
<path d="M218.432 610.234C217.138 610.594 215.642 610.313 214.439 609.705C211.503 608.22 210.547 605.385 211.987 602.527C213.325 599.894 216.058 598.668 219.039 600.164C221.367 601.345 222.402 603.933 221.142 606.431C220.917 606.87 220.692 607.219 220.49 607.466L213.539 603.945C212.819 605.722 213.55 607.354 215.316 608.254C216.486 608.839 217.712 608.963 218.567 608.715L218.432 610.234ZM214.101 602.594L219.579 605.373C220.254 603.843 219.759 602.437 218.184 601.638C216.542 600.805 214.979 601.3 214.09 602.594H214.101Z" fill="white"/>
<path d="M238.047 618.47C236.652 619.055 234.583 618.909 232.783 618.144C228.431 616.299 226.676 612.079 228.588 607.567C230.354 603.404 234.437 601.244 238.981 603.168C240.848 603.956 242.141 605.115 242.793 606.454L241.421 607.444C240.769 606.33 239.802 605.486 238.294 604.845C235.145 603.506 231.906 604.923 230.455 608.366C228.993 611.832 230.298 615.14 233.649 616.569C235.033 617.154 236.562 617.244 237.901 616.861L238.047 618.481V618.47Z" fill="white"/>
<path d="M243.356 612C244.39 611.787 245.661 611.865 246.842 612.304C249.542 613.306 249.969 615.072 249.058 617.536L246.91 623.364L245.301 622.768L245.751 621.542C244.919 622.048 243.772 622.363 242.208 621.789C240.476 621.148 239.7 619.618 240.375 617.784C241.095 615.837 243.029 615.331 245.076 616.085C245.819 616.355 246.752 616.872 247.213 617.57C247.866 615.792 248.046 614.476 246.167 613.778C245.009 613.351 244.199 613.384 243.288 613.508L243.344 611.989L243.356 612ZM246.257 620.169L246.707 618.965C246.269 618.324 245.628 617.851 244.807 617.547C243.794 617.176 242.613 617.266 242.208 618.358C241.871 619.269 242.265 620.079 243.367 620.484C244.615 620.945 245.571 620.552 246.269 620.169H246.257Z" fill="white"/>
<path d="M253.242 614.825L254.952 615.387L254.581 616.524C255.312 615.961 256.211 615.612 257.426 616.017C258.213 616.276 258.562 616.535 258.798 616.872L257.674 618.279C257.291 617.851 257.066 617.671 256.493 617.48C255.379 617.109 254.626 617.604 254.029 618.178L251.769 624.996L250.059 624.433L253.242 614.813V614.825Z" fill="white"/>
<path d="M266.177 628.27C264.973 628.855 263.454 628.855 262.149 628.484C259 627.561 257.528 624.951 258.427 621.879C259.248 619.044 261.722 617.334 264.916 618.268C267.424 618.999 268.91 621.362 268.134 624.04C267.999 624.512 267.84 624.895 267.683 625.176L260.204 622.993C259.822 624.872 260.846 626.346 262.746 626.897C263.995 627.269 265.232 627.156 266.019 626.751L266.165 628.27H266.177ZM260.519 621.553L266.412 623.275C266.794 621.654 266.042 620.349 264.366 619.865C262.6 619.348 261.149 620.124 260.519 621.553Z" fill="white"/>
<path d="M271.362 621.621L275.467 622.611L276.479 618.436L278.121 618.83L277.109 623.005L281.282 624.017L280.911 625.547L276.738 624.535L275.714 628.754L274.072 628.36L275.096 624.141L270.99 623.151L271.362 621.621Z" fill="white"/>
<path d="M198.411 145.02C198.209 146.494 197.062 148.17 195.521 149.318C191.798 152.086 187.355 151.467 184.487 147.597C181.844 144.03 182.058 139.496 185.949 136.615C187.546 135.434 189.166 134.916 190.628 135.017L190.774 136.671C189.515 136.671 188.311 137.065 187.018 138.022C184.318 140.024 183.902 143.467 186.084 146.415C188.277 149.374 191.742 149.926 194.61 147.788C195.802 146.91 196.634 145.65 196.972 144.334L198.411 145.02Z" fill="white"/>
<path d="M198.749 134.399C201.392 132.632 204.384 133.296 206.048 135.783C207.701 138.269 207.162 141.285 204.518 143.051C201.875 144.818 198.884 144.154 197.219 141.667C195.566 139.181 196.105 136.165 198.749 134.399ZM203.596 141.667C205.25 140.564 205.666 138.584 204.485 136.818C203.338 135.085 201.324 134.669 199.671 135.771C198.051 136.852 197.613 138.866 198.782 140.621C199.93 142.353 201.943 142.77 203.596 141.667Z" fill="white"/>
<path d="M223.482 131.169L221.952 132.058L218.904 126.849C218.072 125.442 217.06 125.105 215.822 125.836C214.788 126.444 214.281 127.456 214.304 128.39C214.416 128.537 214.563 128.795 214.675 128.987L217.869 134.444L216.34 135.332L213.1 129.797C212.482 128.75 211.436 128.39 210.232 129.099C209.243 129.684 208.736 130.697 208.669 131.586L212.268 137.729L210.739 138.618L205.711 130.033L207.241 129.144L207.882 130.236C208.073 129.122 208.894 127.974 209.996 127.333C211.335 126.545 212.606 126.59 213.46 127.299C213.562 126.061 214.304 124.801 215.597 124.047C217.183 123.125 218.814 123.192 220.186 125.532L223.482 131.158V131.169Z" fill="white"/>
<path d="M221.412 121.054L222.987 120.244L223.515 121.291C223.763 120.267 224.674 119.13 225.889 118.512C228.408 117.218 230.939 118.287 232.277 120.908C233.66 123.608 232.884 126.613 230.106 128.03C229.162 128.514 228.138 128.784 227.294 128.694L229.521 133.048L227.947 133.847L221.401 121.054H221.412ZM224.269 122.753L226.518 127.141C227.576 127.265 228.385 127.051 229.229 126.624C231.119 125.656 231.602 123.698 230.646 121.819C229.735 120.031 228.037 119.288 226.203 120.222C225.157 120.751 224.471 121.774 224.269 122.753Z" fill="white"/>
<path d="M232.952 116.059C233.514 115.181 234.448 114.36 235.573 113.831C238.137 112.627 239.655 113.55 240.758 115.89L243.344 121.414L241.826 122.123L241.286 120.964C241.061 121.898 240.488 122.922 239.014 123.608C237.372 124.374 235.764 123.856 234.954 122.112C234.099 120.267 235.078 118.568 237.023 117.656C237.721 117.33 238.733 117.026 239.532 117.184C238.744 115.496 237.946 114.461 236.157 115.294C235.055 115.811 234.527 116.396 233.987 117.116L232.963 116.036L232.952 116.059ZM240.668 119.67L240.139 118.534C239.397 118.399 238.621 118.512 237.833 118.883C236.877 119.333 236.112 120.222 236.607 121.268C237.012 122.123 237.856 122.416 238.891 121.932C240.071 121.381 240.465 120.436 240.668 119.682V119.67Z" fill="white"/>
<path d="M242.782 113.673C242.119 112.065 243.018 110.534 244.829 109.78C246.336 109.15 247.675 109.252 248.44 109.555L248.181 111.119C247.427 110.861 246.46 110.782 245.504 111.176C244.582 111.558 244.256 112.312 244.503 112.931C245.313 114.866 249.89 111.896 251.229 115.125C252.027 117.06 250.667 118.613 248.833 119.378C247.337 119.997 245.549 119.828 244.852 119.355L245.29 117.814C246.078 118.208 247.506 118.264 248.428 117.882C249.283 117.521 249.879 116.779 249.531 115.935C248.755 114.079 244.177 117.049 242.782 113.685V113.673Z" fill="white"/>
<path d="M251.679 110.028C251.071 108.397 252.016 106.9 253.861 106.214C255.39 105.64 256.718 105.786 257.482 106.112L257.168 107.665C256.425 107.373 255.458 107.26 254.491 107.631C253.557 107.98 253.197 108.723 253.433 109.353C254.164 111.322 258.855 108.509 260.069 111.783C260.8 113.752 259.383 115.249 257.516 115.946C256.009 116.509 254.221 116.284 253.535 115.778L254.03 114.247C254.806 114.664 256.234 114.776 257.156 114.427C258.022 114.101 258.652 113.37 258.337 112.526C257.64 110.647 252.95 113.448 251.679 110.039V110.028Z" fill="white"/>
<path d="M259.991 99.1703C260.508 98.9903 261.149 99.2153 261.351 99.8229C261.588 100.509 261.217 101.083 260.699 101.263C260.114 101.466 259.473 101.241 259.237 100.543C259.035 99.9354 259.394 99.3728 259.979 99.1703H259.991ZM260.654 104.008L262.33 103.435L265.535 112.852L263.86 113.426L260.654 104.008Z" fill="white"/>
<path d="M270.394 100.633C273.442 99.7105 276.108 101.218 276.974 104.076C277.84 106.934 276.445 109.668 273.397 110.579C270.349 111.502 267.684 109.994 266.818 107.136C265.952 104.279 267.346 101.544 270.394 100.633ZM272.914 108.993C274.815 108.419 275.782 106.653 275.175 104.616C274.578 102.625 272.779 101.646 270.878 102.22C269.011 102.782 268.01 104.582 268.617 106.596C269.213 108.588 271.013 109.567 272.914 108.993Z" fill="white"/>
<path d="M278.256 98.5853L279.977 98.1577L280.27 99.3392C280.753 98.439 281.822 97.5164 283.081 97.2014C285.59 96.5713 287.4 97.4151 288.154 100.442L289.549 106.023L287.828 106.45L286.512 101.196C286.006 99.1816 284.847 98.4615 283.048 98.9228C281.957 99.1929 281.079 99.9805 280.641 100.847L282.384 107.811L280.675 108.239L278.256 98.5853Z" fill="white"/>
<path d="M290.493 96.335C291.247 95.615 292.349 95.0299 293.553 94.7823C296.32 94.2085 297.59 95.4574 298.119 98.0003L299.345 103.975L297.703 104.312L297.444 103.052C297.006 103.907 296.218 104.774 294.621 105.1C292.844 105.46 291.404 104.582 291.011 102.703C290.606 100.712 291.956 99.2829 294.059 98.8441C294.812 98.6866 295.87 98.6303 296.612 98.9791C296.241 97.1564 295.701 95.9637 293.778 96.3575C292.585 96.6051 291.933 97.0551 291.236 97.629L290.493 96.335ZM297.152 101.646L296.893 100.408C296.196 100.104 295.42 100.037 294.576 100.206C293.541 100.419 292.597 101.106 292.833 102.231C293.024 103.165 293.778 103.637 294.902 103.401C296.185 103.142 296.781 102.321 297.152 101.634V101.646Z" fill="white"/>
<path d="M299.806 90.9792L301.549 90.6867L302.011 93.4096L305.61 92.802L305.891 94.4334L302.292 95.041L303.012 99.3166C303.27 100.858 303.923 101.668 305.171 101.466C305.846 101.353 306.318 100.982 306.622 100.655L307.398 101.916C306.948 102.433 306.127 102.985 305.036 103.165C302.832 103.536 301.729 102.287 301.302 99.7779L299.817 90.9792H299.806Z" fill="white"/>
<path d="M317.487 100.093C316.643 101.094 315.271 101.702 313.955 101.882C310.761 102.309 308.41 100.543 307.994 97.4376C307.612 94.5685 309.153 92.0481 312.392 91.6093C314.934 91.2718 317.206 92.802 317.566 95.5136C317.633 95.9974 317.633 96.3912 317.611 96.7175L310.03 97.7189C310.435 99.5641 311.931 100.475 313.865 100.217C315.136 100.048 316.194 99.4628 316.756 98.7878L317.487 100.093ZM309.738 96.3012L315.721 95.5023C315.418 93.8934 314.237 93.027 312.527 93.252C310.727 93.4883 309.738 94.7597 309.749 96.3012H309.738Z" fill="white"/>
<path d="M252.444 143.704C251.96 145.133 250.498 146.595 248.732 147.45C244.48 149.509 240.15 148.058 238.024 143.636C236.056 139.563 237.125 135.074 241.567 132.925C243.389 132.047 245.11 131.833 246.55 132.216L246.393 133.892C245.133 133.656 243.862 133.814 242.377 134.534C239.295 136.019 238.227 139.394 239.858 142.747C241.489 146.123 244.852 147.327 248.125 145.74C249.486 145.088 250.554 143.996 251.139 142.736L252.455 143.704H252.444Z" fill="white"/>
<path d="M251.454 135.58C252.061 134.714 253.051 133.915 254.209 133.431C256.864 132.317 258.382 133.319 259.394 135.749L261.79 141.476L260.216 142.14L259.709 140.936C259.439 141.87 258.821 142.894 257.291 143.535C255.593 144.244 253.973 143.659 253.22 141.847C252.421 139.934 253.49 138.247 255.503 137.403C256.234 137.099 257.269 136.84 258.079 137.032C257.347 135.288 256.583 134.196 254.727 134.973C253.591 135.445 253.017 136.03 252.444 136.739L251.454 135.591V135.58ZM259.147 139.574L258.652 138.393C257.899 138.224 257.1 138.314 256.301 138.652C255.312 139.068 254.502 139.946 254.952 141.026C255.323 141.915 256.166 142.252 257.246 141.791C258.472 141.273 258.911 140.339 259.147 139.574Z" fill="white"/>
<path d="M260.947 130.956L262.634 130.326L263.05 131.44C263.264 130.539 263.747 129.718 264.951 129.268C265.727 128.975 266.154 128.964 266.559 129.077V130.877C265.997 130.776 265.704 130.787 265.142 131.001C264.051 131.406 263.758 132.261 263.668 133.094L266.177 139.822L264.489 140.452L260.947 130.956Z" fill="white"/>
<path d="M279.291 134.151C278.628 135.31 277.368 136.176 276.086 136.593C272.959 137.605 270.282 136.278 269.292 133.24C268.381 130.438 269.45 127.625 272.621 126.59C275.107 125.78 277.66 126.883 278.526 129.538C278.684 130.011 278.763 130.404 278.796 130.731L271.395 133.138C272.138 134.905 273.814 135.546 275.692 134.927C276.929 134.522 277.885 133.735 278.313 132.958L279.291 134.129V134.151ZM270.833 131.8L276.671 129.898C276.074 128.345 274.725 127.693 273.049 128.233C271.294 128.807 270.541 130.258 270.822 131.8H270.833Z" fill="white"/>
<path d="M362.296 83.7446L370.991 84.5434L370.833 86.3099L364.017 85.6798L363.522 91.1368L369.686 91.6993L369.529 93.4658L363.365 92.9033L362.78 99.3278L360.913 99.1591L362.319 83.7446H362.296Z" fill="white"/>
<path d="M373.825 84.9035L375.58 85.1285L374.073 97.0551C373.904 98.394 374.151 99.0466 374.984 99.1591C375.467 99.2154 375.928 99.0578 376.288 98.8778L376.513 100.262C375.928 100.611 375.13 100.847 374.095 100.712C372.61 100.521 371.969 99.5304 372.217 97.6177L373.825 84.9035Z" fill="white"/>
<path d="M386.591 101.342C385.489 102.062 384.004 102.242 382.699 102.028C379.516 101.511 377.773 99.1479 378.279 96.0425C378.74 93.1846 380.945 91.2156 384.173 91.7331C386.703 92.1495 388.447 94.2647 388.008 96.9651C387.929 97.4489 387.828 97.8314 387.704 98.124L380.157 96.8976C380.011 98.7766 381.181 100.093 383.104 100.397C384.375 100.599 385.556 100.352 386.287 99.8567L386.613 101.319L386.591 101.342ZM380.27 95.4799L386.22 96.4475C386.4 94.816 385.511 93.6459 383.813 93.3646C382.024 93.0721 380.708 94.0059 380.27 95.4799Z" fill="white"/>
<path d="M395.049 98.8891L397.715 104.695L395.589 104.256L393.542 99.7217L389.83 103.063L387.817 102.647L392.518 98.4503L390.044 92.9483L392.17 93.3871L394.048 97.6064L397.49 94.4785L399.503 94.8948L395.049 98.8778V98.8891Z" fill="white"/>
<path d="M402.483 95.6261L404.204 96.0424L401.876 105.719L400.155 105.302L402.483 95.6261ZM404.508 91.1818C405.048 91.3168 405.464 91.8457 405.318 92.4645C405.149 93.1733 404.531 93.4546 404.002 93.3308C403.395 93.1846 402.978 92.6558 403.158 91.9469C403.305 91.3281 403.923 91.0356 404.519 91.1818H404.508Z" fill="white"/>
<path d="M409.401 91.6207L411.099 92.0932L409.378 98.3378C410.233 97.9102 411.526 97.719 412.674 98.034C415.53 98.8216 416.666 101.319 415.89 104.144C415.024 107.294 412.359 108.723 409.142 107.834C407.612 107.406 406.263 106.563 405.531 105.64L409.401 91.6207ZM408.906 100.037L407.545 104.954C408.163 105.674 408.827 106.023 409.659 106.248C411.594 106.788 413.438 105.921 414.034 103.761C414.631 101.612 413.697 100.026 411.841 99.5079C410.728 99.2042 409.536 99.5529 408.906 100.026V100.037Z" fill="white"/>
<path d="M421.39 95.0635L423.077 95.5811L419.568 107.08C419.174 108.374 419.309 109.06 420.108 109.308C420.569 109.454 421.064 109.364 421.446 109.252V110.658C420.805 110.906 419.973 110.996 418.972 110.692C417.532 110.253 417.082 109.162 417.645 107.328L421.39 95.0748V95.0635Z" fill="white"/>
<path d="M431.097 113.493C429.882 114 428.397 113.921 427.138 113.493C424.09 112.425 422.796 109.792 423.842 106.821C424.798 104.087 427.318 102.535 430.399 103.626C432.818 104.481 434.156 106.866 433.245 109.454C433.088 109.916 432.908 110.276 432.739 110.546L425.529 108.003C425.057 109.826 425.979 111.322 427.813 111.975C429.027 112.402 430.231 112.357 431.029 112.008L431.086 113.505L431.097 113.493ZM425.912 106.608L431.603 108.61C432.064 107.035 431.4 105.73 429.77 105.156C428.06 104.56 426.598 105.235 425.912 106.608Z" fill="white"/>
<path d="M438.689 117.611L444.762 103.39C445.549 103.727 447.608 104.56 448.496 104.942C452.557 106.675 452.815 109.387 451.87 111.603C450.881 113.921 448.316 115.372 444.841 113.887C444.278 113.64 443.424 113.257 442.738 112.897L440.398 118.365L438.666 117.623L438.689 117.611ZM445.797 105.752L443.457 111.243C444.121 111.603 444.773 111.929 445.482 112.233C447.574 113.122 449.295 112.593 450.06 110.804C450.779 109.117 450.228 107.609 447.968 106.641C447.394 106.394 446.472 106.022 445.797 105.764V105.752Z" fill="white"/>
<path d="M453.355 113.921C454.39 113.808 455.616 114 456.741 114.529C459.294 115.744 459.553 117.51 458.439 119.851L455.807 125.352L454.289 124.632L454.84 123.473C453.974 123.89 452.827 124.104 451.353 123.395C449.722 122.618 449.104 121.043 449.925 119.31C450.802 117.476 452.748 117.15 454.671 118.084C455.369 118.422 456.235 119.007 456.628 119.727C457.427 118.05 457.719 116.768 455.953 115.924C454.862 115.395 454.064 115.361 453.164 115.395L453.355 113.921ZM455.459 122.18L455.998 121.043C455.627 120.379 455.054 119.851 454.266 119.479C453.31 119.018 452.141 119.007 451.646 120.042C451.229 120.897 451.544 121.73 452.579 122.225C453.749 122.787 454.727 122.495 455.447 122.18H455.459Z" fill="white"/>
<path d="M462.78 128.975C459.834 131.44 458.608 131.766 457.359 131.102C456.696 130.753 456.291 130.236 455.987 129.673L457.123 128.75C457.348 129.043 457.595 129.369 457.944 129.561C458.686 129.954 459.541 129.662 460.88 128.559L461.318 128.199L461.757 117.173L463.635 118.163L463.253 125.116C463.208 125.668 463.14 126.185 463.073 126.725C463.422 126.354 463.793 125.983 464.198 125.6L469.169 121.111L470.946 122.056L462.78 128.987V128.975Z" fill="white"/>
<path d="M480.382 139.192L478.864 138.28L481.98 133.105C482.823 131.698 482.632 130.652 481.395 129.921C480.371 129.302 479.235 129.347 478.425 129.808C478.358 129.977 478.189 130.236 478.077 130.427L474.815 135.85L473.297 134.939L476.603 129.448C477.233 128.402 477.042 127.31 475.85 126.59C474.86 125.994 473.735 126.039 472.926 126.399L469.259 132.497L467.74 131.586L472.869 123.057L474.388 123.969L473.735 125.049C474.804 124.689 476.198 124.857 477.301 125.51C478.628 126.309 479.202 127.457 478.988 128.537C480.113 128.03 481.575 128.087 482.868 128.863C484.443 129.808 485.163 131.271 483.757 133.6L480.394 139.192H480.382Z" fill="white"/>
<path d="M490.201 144.615C488.897 144.795 487.48 144.334 486.389 143.591C483.723 141.768 483.149 138.888 484.915 136.3C486.546 133.915 489.369 133.06 492.08 134.905C494.194 136.345 494.869 139.001 493.328 141.273C493.058 141.678 492.788 141.982 492.563 142.196L486.254 137.887C485.32 139.529 485.826 141.217 487.435 142.308C488.492 143.029 489.673 143.299 490.539 143.175L490.213 144.638L490.201 144.615ZM486.962 136.626L491.945 140.024C492.788 138.618 492.485 137.189 491.067 136.21C489.572 135.186 487.986 135.468 486.962 136.615V136.626Z" fill="white"/>
<path d="M497.951 139.237L499.368 140.306L498.637 141.273C499.638 141.082 501.033 141.33 502.067 142.106C504.137 143.659 504.621 145.594 502.742 148.092L499.289 152.694L497.872 151.636L501.123 147.304C502.371 145.639 502.191 144.3 500.707 143.175C499.807 142.5 498.648 142.32 497.692 142.511L493.373 148.26L491.956 147.192L497.928 139.237H497.951Z" fill="white"/>
<path d="M509.333 144.48L510.705 145.594L508.962 147.732L511.785 150.027L510.739 151.31L507.916 149.014L505.183 152.378C504.193 153.594 504.013 154.618 504.992 155.416C505.52 155.844 506.117 155.956 506.555 155.979L506.116 157.385C505.43 157.385 504.474 157.127 503.62 156.429C501.887 155.023 502.09 153.369 503.698 151.4L509.322 144.469L509.333 144.48Z" fill="white"/>
<path d="M401.471 115.451C405.903 116.565 408.456 120.616 407.286 125.262C406.15 129.797 401.955 132.272 397.523 131.158C393.092 130.044 390.539 125.994 391.709 121.347C392.822 116.914 396.927 114.315 401.471 115.451ZM397.962 129.414C401.449 130.292 404.452 128.21 405.318 124.767C406.206 121.212 404.306 118.016 401.033 117.195C397.715 116.363 394.565 118.287 393.677 121.842C392.8 125.307 394.689 128.593 397.962 129.414Z" fill="white"/>
<path d="M410.874 124.081L412.584 124.632L412.212 125.769C413.123 125.218 414.597 125.049 415.924 125.488C418.668 126.376 419.714 128.964 418.792 131.811C417.836 134.736 415.125 136.345 412.111 135.366C411.088 135.029 410.143 134.489 409.614 133.825L408.085 138.55L406.375 137.999L410.885 124.092L410.874 124.081ZM411.706 127.355L410.154 132.126C410.818 132.981 411.56 133.409 412.482 133.712C414.541 134.376 416.295 133.319 416.959 131.282C417.589 129.336 416.903 127.58 414.912 126.928C413.776 126.556 412.539 126.793 411.706 127.355Z" fill="white"/>
<path d="M423.775 125.431L425.462 126.061L424.472 128.694L427.947 129.999L427.351 131.575L423.876 130.269L422.335 134.399C421.773 135.895 421.941 136.941 423.133 137.392C423.786 137.639 424.393 137.549 424.832 137.425L424.866 138.933C424.202 139.169 423.201 139.225 422.144 138.832C420.018 138.033 419.681 136.368 420.58 133.949L423.763 125.431H423.775Z" fill="white"/>
<path d="M431.04 131.248L432.705 131.935L428.87 141.307L427.205 140.621L431.029 131.248H431.04ZM433.762 127.085C434.28 127.299 434.617 127.895 434.37 128.503C434.088 129.189 433.425 129.38 432.907 129.167C432.323 128.93 431.985 128.323 432.266 127.637C432.514 127.029 433.177 126.838 433.762 127.074V127.085Z" fill="white"/>
<path d="M440.769 135.198C443.716 136.548 444.74 139.484 443.48 142.252C442.22 145.02 439.319 146.168 436.372 144.818C433.425 143.467 432.401 140.531 433.661 137.763C434.921 134.995 437.823 133.847 440.769 135.198ZM437.08 143.276C438.925 144.12 440.848 143.411 441.748 141.453C442.625 139.529 441.917 137.572 440.072 136.728C438.273 135.906 436.293 136.604 435.404 138.551C434.527 140.475 435.236 142.432 437.08 143.276Z" fill="white"/>
<path d="M448.226 138.956L449.823 139.788L449.25 140.891C450.228 140.531 451.657 140.553 452.838 141.172C455.166 142.387 455.976 144.255 454.502 147.068L451.792 152.255L450.195 151.422L452.748 146.539C453.726 144.66 453.333 143.344 451.657 142.466C450.644 141.937 449.441 141.948 448.519 142.297L445.133 148.778L443.536 147.945L448.226 138.978V138.956Z" fill="white"/>
<path d="M457.764 147.023C458.664 145.493 460.452 145.279 462.173 146.291C463.613 147.135 464.355 148.272 464.58 149.082L463.152 149.836C462.904 149.059 462.364 148.227 461.453 147.698C460.576 147.192 459.755 147.383 459.418 147.968C458.338 149.813 463.568 151.703 461.78 154.764C460.7 156.609 458.608 156.452 456.853 155.428C455.436 154.595 454.469 153.042 454.424 152.176L455.942 151.58C456.111 152.457 456.943 153.65 457.821 154.168C458.63 154.64 459.609 154.674 460.081 153.875C461.116 152.108 455.886 150.218 457.764 147.012V147.023Z" fill="white"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M146.853 197.834H121.333V214.374C121.333 217.862 118.51 220.686 115.023 220.686L124.291 220.844C127.778 220.844 131.782 219.64 133.233 218.155L150.52 200.524C151.971 199.038 150.329 197.834 146.842 197.834H146.853Z" fill="#666666"/>
</g>
<path d="M115.012 166.634H77.2102C73.7254 166.634 70.9004 169.46 70.9004 172.946V214.363C70.9004 217.849 73.7254 220.675 77.2102 220.675H115.012C118.497 220.675 121.322 217.849 121.322 214.363V172.946C121.322 169.46 118.497 166.634 115.012 166.634Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M107.218 162.179V170.763" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M85.915 162.179V170.763" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M79.6055 189.058V185.627C79.6055 184.535 80.4828 183.658 81.5738 183.658H85.0042" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M93.0352 189.058V185.627C93.0352 184.535 93.9125 183.658 95.0035 183.658H98.4339" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M106.453 189.058V185.627C106.453 184.535 107.33 183.658 108.421 183.658H111.852" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M79.6055 201.289V197.857C79.6055 196.765 80.4828 195.888 81.5738 195.888H85.0042" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M93.0352 201.289V197.857C93.0352 196.765 93.9125 195.888 95.0035 195.888H98.4339" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M106.453 201.289V197.857C106.453 196.765 107.33 195.888 108.421 195.888H111.852" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M79.6055 213.508V210.076C79.6055 208.985 80.4828 208.107 81.5738 208.107H85.0042" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M93.0352 213.508V210.076C93.0352 208.985 93.9125 208.107 95.0035 208.107H98.4339" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M106.453 213.508V210.076C106.453 208.985 107.33 208.107 108.421 208.107H111.852" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M71.2031 178.043H120.422" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M111.278 170.527H113.213C116.531 170.527 117.183 171.393 117.183 174.499" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M218.758 587.585C219.106 588.654 220.321 589.408 221.48 589.261L224.651 588.856C225.652 588.733 226.102 587.607 226.023 586.707L229.938 587.562C231.928 588.958 235.37 591.737 242.703 595.517C246.224 597.329 267.807 595.146 267.807 595.146C267.807 595.146 271.395 595.067 269.922 592.682C268.246 589.982 253.658 590.735 253.658 590.735H253.625C253.669 590.679 253.714 590.623 253.748 590.555C254.029 590.015 253.939 588.316 253.827 587.889L252.387 588.091L243.738 588.631L241.646 588.035L233.739 583.962C233.739 583.962 229.994 580.632 228.959 580.632C227.924 580.632 226.372 580.823 226.372 580.823C226.372 580.823 226.428 582.117 225.81 583.017C225.191 583.917 224.381 584.029 224.381 584.029C224.381 584.029 220.737 584.367 219.849 584.086C218.96 583.804 218.184 583.366 218.184 583.366L218.746 587.596L218.758 587.585Z" fill="#6D6E70"/>
</g>
<path d="M221.682 568.435C221.682 568.435 227.666 565.701 233.683 566.803C237.08 567.422 237.451 571.023 243.828 574.398C250.835 578.111 255.627 578.359 253.985 581.97C252.342 585.582 237.53 577.504 237.53 577.504" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M225.472 581.723C226.012 581.295 227.272 580.53 228.723 581.385C230.646 582.533 234.043 585.526 242.388 589.306C245.999 590.938 268.471 585.38 268.471 585.38C268.471 585.38 272.205 584.794 270.732 582.195C269.067 579.27 253.894 582.184 253.894 582.184" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M225.376 581.218L221.827 568.319C221.496 567.115 220.251 566.408 219.048 566.739L215.74 567.65C214.536 567.981 213.829 569.226 214.161 570.43L217.71 583.329C218.041 584.533 219.285 585.24 220.489 584.909L223.797 583.998C225 583.667 225.708 582.422 225.376 581.218Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M257.482 572.688C266.725 572.688 274.218 565.192 274.218 555.946C274.218 546.699 266.725 539.204 257.482 539.204C248.239 539.204 240.746 546.699 240.746 555.946C240.746 565.192 248.239 572.688 257.482 572.688Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M254.311 551.603C255.075 549.881 256.942 549.026 259.158 549.645L259.855 548.059L261.385 548.734L260.688 550.298C261.858 550.995 262.712 551.974 263.038 552.964L261.621 553.797C261.228 552.773 260.564 552.019 259.394 551.513C257.797 550.804 256.549 551.186 256.02 552.368C254.558 555.665 261.633 557.318 259.608 561.887C258.753 563.811 256.751 564.519 254.637 563.934L253.838 565.723L252.309 565.048L253.085 563.293C251.69 562.472 250.498 561.099 250.408 559.749L251.836 559.062C252.162 560.435 253.31 561.617 254.434 562.112C255.829 562.73 257.269 562.505 257.876 561.144C259.327 557.881 252.331 556.036 254.299 551.614L254.311 551.603Z" fill="white"/>
<path d="M264.816 545.864C268.91 548.902 270.586 553.999 269.461 558.657" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M106.172 406.391C100.323 406.391 95.2505 404.985 91.179 402.397C82.7097 404.49 76.5349 410.116 73.7568 418.127C76.7711 422.357 78.4245 427.792 78.4245 434.138C78.4245 434.666 78.8519 435.094 79.3805 435.094C79.9091 435.094 80.3365 434.666 80.3365 434.138C80.3365 418.442 90.4704 408.304 106.16 408.304C106.689 408.304 107.117 407.877 107.117 407.348C107.117 406.819 106.689 406.391 106.16 406.391H106.172Z" fill="#666666"/>
</g>
<path d="M71.3275 430.425C71.3275 412.276 59.3041 400.248 41.1621 400.248C59.3041 400.248 71.3275 388.22 71.3275 370.072C71.3275 388.22 83.3509 400.248 101.493 400.248C83.3509 400.248 71.3275 412.276 71.3275 430.425Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M122.795 431.943C120.006 431.943 117.576 431.268 115.631 430.042C111.593 431.043 108.635 433.732 107.308 437.558C108.747 439.572 109.535 442.171 109.535 445.209C109.535 445.456 109.737 445.67 109.996 445.67C110.254 445.67 110.457 445.468 110.457 445.209C110.457 437.715 115.293 432.877 122.784 432.877C123.031 432.877 123.245 432.675 123.245 432.416C123.245 432.157 123.043 431.955 122.784 431.955L122.795 431.943Z" fill="#666666"/>
</g>
<path d="M105.992 443.442C105.992 434.374 99.9852 428.365 90.9199 428.365C99.9852 428.365 105.992 422.357 105.992 413.289C105.992 422.357 111.998 428.365 121.063 428.365C111.998 428.365 105.992 434.374 105.992 443.442Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M117.172 379.478C114.81 379.478 112.751 378.904 111.109 377.858C107.679 378.702 105.182 380.986 104.057 384.226C105.272 385.936 105.947 388.142 105.947 390.707C105.947 390.921 106.115 391.089 106.329 391.089C106.543 391.089 106.712 390.921 106.712 390.707C106.712 384.361 110.817 380.254 117.16 380.254C117.374 380.254 117.543 380.086 117.543 379.872C117.543 379.658 117.374 379.489 117.16 379.489L117.172 379.478Z" fill="#666666"/>
</g>
<path d="M102.708 388.333C102.708 381.694 98.3093 377.284 91.6621 377.284C98.298 377.284 102.708 372.885 102.708 366.235C102.708 372.873 107.105 377.284 113.752 377.284C107.116 377.284 102.708 381.683 102.708 388.333Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M71.7656 390.403C73.7114 394.51 76.7594 397.694 80.6398 399.708" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M473.522 567.625C473.657 566.882 473.724 566.162 473.735 565.476C470.98 567.208 466.807 569.043 462.229 570.426C460.092 571.068 458.102 571.552 456.336 571.855C455.503 580.215 452.961 588.091 448.879 594.853C462.184 586.82 471.969 576.502 473.522 567.614V567.625Z" fill="#808184"/>
</g>
<path d="M425.259 544.278C423.201 547.158 419.748 549.915 415.407 551.805C410.469 553.965 405.498 554.539 401.786 553.673C402.36 555.327 403.001 556.981 403.721 558.624C412.437 578.584 429.432 591.883 447.417 595.033C457.326 579.698 459.125 558.185 450.408 538.225C449.689 536.582 448.924 534.984 448.091 533.443C446.213 536.751 442.412 540.014 437.474 542.174C433.133 544.075 428.769 544.739 425.259 544.289V544.278Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M445.122 556.655L436.147 560.649L432.154 551.681L425.754 554.539L429.747 563.507L420.783 567.501L423.64 573.914L432.604 569.909L436.597 578.887L443.008 576.03L439.003 567.062L447.968 563.057L445.122 556.655Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M450.498 554.449C449.745 550.005 448.519 545.538 446.787 541.128" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M450.993 572.497C451.319 569.729 451.454 566.905 451.398 564.058" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M609.379 414.582C606.837 414.537 604.295 414.605 601.832 414.751C598.705 421.007 595.533 426.689 593.61 430.019C593.576 430.076 593.531 430.109 593.497 430.166V430.942C593.711 430.908 593.902 430.863 594.082 430.818C601.843 428.669 622.56 422.762 625.406 420.006C628.274 417.227 621.098 414.796 609.367 414.594L609.379 414.582Z" fill="#666666"/>
</g>
<path d="M611.807 390.167C611.886 379.827 603.563 371.377 593.226 371.298C582.89 371.219 574.444 379.545 574.366 389.885C574.298 398.83 586.107 422.774 590.549 431.448C591.269 432.855 593.249 432.911 594.047 431.55C598.917 423.246 611.728 400.428 611.807 390.167Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M593.081 396.22C596.616 396.22 599.481 393.354 599.481 389.818C599.481 386.282 596.616 383.416 593.081 383.416C589.547 383.416 586.681 386.282 586.681 389.818C586.681 393.354 589.547 396.22 593.081 396.22Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M605.431 384.282C603.395 379.309 598.536 375.799 592.834 375.754" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M604.891 396.636C605.836 393.914 606.432 391.461 606.443 389.582" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M602.81 189.407C601.955 186.785 604.227 182.544 602.63 180.361C601.191 178.381 597.232 178.853 594.836 177.818C594.577 179.506 594.206 181.261 594.633 182.6C595.454 185.132 599.807 187.213 599.807 190.026C599.807 192.839 595.454 194.92 594.633 197.452C593.779 200.073 596.051 204.315 594.453 206.498C592.845 208.703 588.11 207.848 585.905 209.457C583.723 211.044 583.071 215.825 580.451 216.681C577.92 217.502 574.602 214.036 571.79 214.036C569.934 214.036 567.853 215.544 565.93 216.332C568.045 217.986 568.708 222.644 571.295 223.488C573.826 224.309 577.144 220.844 579.956 220.844C582.767 220.844 586.085 224.309 588.616 223.488C591.237 222.633 591.889 217.851 594.071 216.264C596.276 214.655 601.022 215.51 602.619 213.305C604.205 211.122 601.944 206.881 602.799 204.259C603.62 201.727 607.973 199.646 607.973 196.833C607.973 194.02 603.62 191.939 602.799 189.407H602.81Z" fill="#666666"/>
</g>
<path d="M571.486 198.678L564.535 203.73C563.624 204.394 562.41 203.505 562.758 202.436L565.413 194.268C565.57 193.795 565.401 193.266 564.997 192.974L558.046 187.922C557.135 187.258 557.607 185.829 558.721 185.829H567.314C567.82 185.829 568.258 185.503 568.416 185.03L571.07 176.862C571.419 175.793 572.926 175.793 573.263 176.862L575.918 185.03C576.075 185.503 576.514 185.829 577.02 185.829H585.613C586.738 185.829 587.199 187.258 586.288 187.922L579.337 192.974C578.932 193.266 578.763 193.795 578.921 194.268L581.575 202.436C581.924 203.505 580.698 204.383 579.798 203.73L572.847 198.678C572.442 198.386 571.891 198.386 571.486 198.678Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M600.178 190.003C600.178 192.805 595.825 194.898 595.004 197.429C594.183 199.961 596.422 204.293 594.824 206.475C593.227 208.658 588.481 207.826 586.276 209.435C584.072 211.044 583.442 215.803 580.821 216.658C578.201 217.513 574.973 214.014 572.161 214.014C569.349 214.014 566.031 217.479 563.501 216.658C560.88 215.803 560.228 211.021 558.046 209.435C555.864 207.848 551.095 208.681 549.498 206.475C547.9 204.27 550.172 200.051 549.318 197.429C548.497 194.898 544.144 192.816 544.144 190.003C544.144 187.19 548.497 185.109 549.318 182.577C550.172 179.956 547.9 175.714 549.498 173.531C551.095 171.348 555.841 172.181 558.046 170.572C560.25 168.963 560.88 164.204 563.501 163.349C566.121 162.494 569.349 165.993 572.161 165.993C574.973 165.993 578.291 162.527 580.821 163.349C583.352 164.17 584.094 168.986 586.276 170.572C588.458 172.159 593.227 171.326 594.824 173.531C596.422 175.737 594.15 179.956 595.004 182.577C595.825 185.109 600.178 187.19 600.178 190.003Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M583.116 175.14C584.848 176.4 588.582 175.737 589.842 177.469C591.102 179.202 589.313 182.521 589.977 184.591C590.629 186.583 594.048 188.226 594.048 190.431" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M225.113 46.3447C222.121 47.7962 220.175 50.5415 219.624 53.5794C216.902 52.128 213.539 51.9367 210.547 53.3881C205.576 55.796 203.495 61.7817 205.902 66.7549C209.265 73.697 223.707 76.1498 230.028 78.9177C231.265 79.4578 232.705 78.7714 233.042 77.455C234.797 70.7829 241.826 57.9225 238.474 50.9803C236.067 46.0072 230.084 43.9257 225.113 46.3335V46.3447Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M209.906 86.2762C209.906 86.2762 204.564 84.0596 201.988 82.7882C199.12 81.3705 197.973 79.9979 198.434 78.0514C198.895 76.1049 200.661 75.8798 200.661 75.8798L210.694 79.6153L222.11 83.1933C226.26 84.4984 229.713 87.4351 231.67 91.3281L233.166 94.3772C233.166 94.3772 221.221 100.149 220.85 100.329L219.781 98.124C218.533 95.5474 214.383 94.3097 208.174 92.6333C195.577 89.2241 194.306 83.047 193.508 81.3593L186.714 67.0924C186.714 67.0924 184.183 63.6382 186.68 61.9168C189.414 60.0378 191.056 63.3007 191.056 63.3007L198.355 78.7827" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M201.088 75.8573L195.892 65.3597C195.892 65.3597 194.733 61.7705 191.798 63.3007C191.528 63.447 191.314 63.6045 191.157 63.7845" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M205.823 77.5675L200.008 65.7985C200.008 65.7985 198.85 62.2093 195.914 63.7395C195.644 63.8858 195.431 64.0433 195.273 64.2233" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M234.684 53.7145C233.019 50.2828 228.903 48.8538 225.472 50.5078" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M252.567 52.5105L244.964 37.1748C244.964 37.1748 243.423 33.8669 246.595 32.888C249.486 31.9991 250.622 36.1284 250.622 36.1284L257.595 50.3053C258.427 51.9817 262.476 56.8198 257.336 68.8139C254.806 74.7209 253.197 78.7489 254.446 81.3255L255.514 83.5308C255.514 83.5308 243.03 90.0229 243.21 89.5053L241.747 86.4449C239.903 82.4957 239.745 77.9726 241.298 73.8996L245.572 62.7269L248.867 52.533C248.867 52.533 250.127 51.2954 251.949 52.1392C253.771 52.9831 254.131 54.7383 253.467 57.8662C252.871 60.6791 251.296 66.2486 251.296 66.2486" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M248.597 52.8594L243.592 42.2718C243.592 42.2718 241.489 39.1326 244.525 37.7824C244.807 37.6587 245.065 37.5911 245.302 37.5799" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M247 57.6412L241.376 45.7822C241.376 45.7822 239.273 42.643 242.31 41.2929C242.591 41.1691 242.85 41.1016 243.086 41.0903" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M260.71 59.2389C260.553 61.8605 259.833 65.1122 258.112 69.1515C255.672 74.8559 254.142 78.7602 255.21 80.9542L256.605 83.8459C256.605 83.8459 256.616 83.8459 256.628 83.8234L275.849 66.0123C278.571 63.672 280.405 61.2867 280.719 59.3964C281.316 55.7285 268.269 56.0323 260.71 59.2277V59.2389Z" fill="#666666"/>
</g>
<path d="M248.597 52.8594L243.592 42.2718C243.592 42.2718 241.489 39.1326 244.525 37.7824C244.807 37.6587 245.065 37.5911 245.302 37.5799" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M247 57.6412L241.376 45.7822C241.376 45.7822 239.273 42.643 242.31 41.2929C242.591 41.1691 242.85 41.1016 243.086 41.0903" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<g style="mix-blend-mode:multiply" opacity="0.5">
<path d="M506.139 82.5182L488.559 74.8897L481.316 92.307C480 95.4799 476.356 96.9876 473.173 95.6712L431.062 78.1639L479.337 99.1029C482.238 100.363 486.76 100.037 489.437 98.3715L506.522 87.8064C509.21 86.1412 509.03 83.7784 506.139 82.5295V82.5182Z" fill="#666666"/>
</g>
<path d="M489.646 56.0183L442.372 36.3525C439.195 35.0306 435.548 36.5359 434.226 39.7145L422.518 67.879C421.197 71.0577 422.702 74.7061 425.879 76.028L473.153 95.6938C476.33 97.0156 479.977 95.5104 481.299 92.3317L493.007 64.1672C494.328 60.9885 492.823 57.3401 489.646 56.0183Z" stroke="white" stroke-width="1.5" stroke-miterlimit="10"/>
<path d="M479.708 62.5131C483.161 70.8842 479.179 80.4704 470.811 83.9246" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M475.22 64.3809C477.649 70.2541 474.849 76.9825 468.978 79.4128" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M470.755 66.0798C472.206 69.5903 470.53 73.6071 467.021 75.0585" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M432.806 66.4961L431.029 70.7829" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M437.654 68.5101L435.877 72.7969" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M442.22 70.4116L440.443 74.6984" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M436.81 49.2926L438.79 44.4432C439.408 43.0706 441.017 42.4517 442.389 43.0593L450.645 46.2772" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</g>
<defs>
<linearGradient id="paint0_linear_3665_803" x1="218.083" y1="280.128" x2="473.784" y2="408.634" gradientUnits="userSpaceOnUse">
<stop stop-color="#257CE1" stop-opacity="0.1"/>
<stop offset="1" stop-color="#6CAA43" stop-opacity="0.1"/>
</linearGradient>
<linearGradient id="paint1_linear_3665_803" x1="107.701" y1="335.384" x2="478.066" y2="335.384" gradientUnits="userSpaceOnUse">
<stop stop-color="#257CE1"/>
<stop offset="1" stop-color="#6FA189"/>
</linearGradient>
<clipPath id="clip0_3665_803">
<rect width="687" height="685" fill="white"/>
</clipPath>
</defs>
</svg>

      </div>
      <?php 
      $page_id = get_the_ID();
      $why_patients_love_sage_dental = get_field('why_patients_love_sage_dental', $page_id );
      $why_patients_love_repater = $why_patients_love_sage_dental['why_patients_love_repater'];
      ?>
      <div class="right">
        <?php if ( ! empty( $why_patients_love_repater ) ) : ?>
    <?php foreach ( $why_patients_love_repater as $index => $why_patients_rep ) : 

        $patients_love_image   = $why_patients_rep['patients_love_image'] ?? null;
        $patients_love_title   = $why_patients_rep['patients_love_title'] ?? '';
        $patients_love_content = $why_patients_rep['patients_love_content'] ?? '';
        $patients_love_icon = $why_patients_rep['patients_love_icon'];

        // First item active
        $active_class = ( $index === 0 ) ? ' active' : '';
    ?>
        <div 
            class="content-right-svg-only<?php echo esc_attr( $active_class ); ?>" 
            data-index="<?php echo esc_attr( $index + 1 ); ?>"
        >
            <?php if ( ! empty( $patients_love_image['url'] ) ) : ?>
                <img src="<?php echo esc_url( $patients_love_image['url'] ); ?>"   alt="<?php echo esc_attr( ($patients_love_image['alt'] ?: 'Patients Love Image')) ?>" aria-hidden="true" class="dektop-version">
            <?php endif; ?>

            <div class="info">
                <?php if ( ! empty( $patients_love_icon['url'] ) ) : ?>
                <div class="icon">
                    <img src="<?php echo $patients_love_icon['url']; ?>" alt="Patients love Sage Dental">
                   
                </div>
                <?php endif; ?>
                <div class="dis">
                    <?php if ( $patients_love_title ) : ?>
                    <h3><?php echo esc_html( $patients_love_title ); ?></h3>
                <?php endif; ?>

                <!-- <?php if ( $patients_love_content ) : ?>
                    <p class="font-regular big-p small-p">
                         <?php echo  $patients_love_content ; ?> 
                              
                    </p>
                <?php endif; ?> -->
                <?php if ( $patients_love_content ) : ?>
    <div class="font-regular big-p small-p">
        <?php echo apply_filters('the_content', $patients_love_content); ?>
    </div>
<?php endif; ?>

                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
      </div>
    </div>
  </div>
</section>
<!-- tabs section exit -->



<!--29 April 2026 *****-->
<script>
    // Add from_curae=1 parameter to all Important Links in footer
    // document.addEventListener('DOMContentLoaded',function(){
    //   var importantLinks = document.querySelectorAll('.col_3 a, .main-footer a');
    //   importantLinks.forEach(function(link) {
    //         // Skip links that already have the parameter or are external
    //         if (link.href && !link.href.includes('from_curae=')) {
    //             var separator = link.href.includes('?') ? '&' : '?';
    //             link.href = link.href + separator + 'from_curae=1';
    //         }
    //     });
    // });
</script>
<!--*****-->

<script async src="https://next-api.patientprism.com/v1/snippet/9f865363-3411-4ce1-8286-43d8844fd303"></script>

<?php 
get_footer('choice');
?>