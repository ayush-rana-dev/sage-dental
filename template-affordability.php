<?php
/** 

Template Name: Affordability

**/

get_header();

?>

	<?php
$affordability_banner_section  = get_field('affordability_banner_section');
$background_image = $affordability_banner_section['background_image'];
$banner_heading  = $affordability_banner_section['banner_heading'];
?> 

<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
      <div class="wrapper">
      <h1><?php echo $banner_heading; ?></h1>
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
    </div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
      <div class="wrapper">
     
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
    </div>
  </div>
</section>

<?php
$section = get_field('affordability_scroll_section');

if ($section && !empty($section['scroll_rows'])) :
?>


    <section class="affordability-page service-page-scroll-sec scroll_sec ">
  <div class="container_main">
    <div class="main_wrapper">
         <div class="svg-wraper">
                <svg class="line_svg" xmlns="http://www.w3.org/2000/svg" width="784" height="902" viewBox="0 0 784 902" fill="none">
                <path opacity="0.1" d="M782.509 0V91.8081C782.509 122.569 755.469 119.37 755.469 119.37H29.8027C-0.638266 119.37 1.01575 149.053 1.01575 149.053V754.886C1.01575 778.207 28.5157 777.148 28.5157 777.148H756.469C783.533 777.148 781.256 796.229 781.256 796.229V901.798" stroke="#6C6C6C" stroke-width="2"/>
                </svg>
                            
                   <svg class="line_svg blue_svg" xmlns="http://www.w3.org/2000/svg" width="784" height="902" viewBox="0 0 784 902" fill="none">
                <path d="M782.509 0V91.8081C782.509 122.569 755.469 119.37 755.469 119.37H29.8027C-0.638266 119.37 1.01575 149.053 1.01575 149.053V754.886C1.01575 778.207 28.5157 777.148 28.5157 777.148H756.469C783.533 777.148 781.256 796.229 781.256 796.229V901.798" stroke="url(#paint0_linear_360_649)" stroke-width="2"/>
                <defs>
                <linearGradient id="paint0_linear_360_649" x1="782.509" y1="450.899" x2="0.999878" y2="450.899" gradientUnits="userSpaceOnUse">
                <stop stop-color="#0D9DCD"/>
                <stop offset="1" stop-color="#1C689C"/>
                </linearGradient>
                </defs>
                </svg>


      </div>
      <?php foreach ($section['scroll_rows'] as $row) :

        $layout = strtolower(str_replace(' ', '_', $row['row_layout']));

        $image     = $row['row_image'];
        $heading   = $row['heading'];
        $desc      = $row['description'];
        $btn_text  = $row['button_text'];
        $btn_link  = $row['button_link'];
        $show_icon = $row['show_icon'];
        $icon_pos  = $row['icon_position'];
        $svg_icon  = $row['svg_icon'];
      ?>
      <div class="main-row">
        <div class="left">
          <?php if ($layout === 'image_left') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_html($heading); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
              <h2 class="h2"><?php echo esc_html($heading); ?></h2>
              <p class="small-p"><?php echo esc_html($desc); ?></p>

              <?php if ($btn_text && $btn_link) : ?>
              <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="animate button">
                  <span class="text"><?php echo esc_html($btn_text); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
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
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_html($heading); ?>" aria-hidden="true">
              </div>
              
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
              <h2 class="h2"><?php echo esc_html($heading); ?></h2>
              <p class="small-p"><?php echo esc_html($desc); ?></p>

              <?php if ($btn_text && $btn_link) : ?>
              <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="animate button">
                  <span class="text"><?php echo esc_html($btn_text); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($show_icon && $svg_icon) : ?>
          <span class="icon-comon icon_<?php echo esc_attr($icon_pos); ?>">
            <?php echo $svg_icon; ?>
          </span>
        <?php endif; ?>

      </div>

      <?php endforeach; ?>

    </div>
  </div>
</section>

<?php endif; ?>

<?php get_footer(); ?>