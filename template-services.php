<?php
/**  Template Name: Service 
**/
get_header();
?>

<?php
$service_banner_section= get_field('service_banner_section');
$background_image = $service_banner_section['background_image'];
$banner_heading  = $service_banner_section['banner_heading'];
$banner_sub_heading = $service_banner_section ['banner_sub_heading'];
$banner_cta_link = $service_banner_section ['banner_cta_link'];

?>

<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper">
		<?php if (!empty($banner_heading)): ?>
      <h1><?php echo $banner_heading; ?></h1>
       <?php endif; ?>
      
       <?php if (!empty($banner_sub_heading)): ?>
      <p class="small-p"><?php echo $banner_sub_heading; ?></p>
      <?php endif; ?>
         <div class="btn-wpper">
           <?php if (!empty($banner_cta_link['url']) && !empty($banner_cta_link['title'])): ?>
        <a class="animate-btn-main" href="<?php echo $banner_cta_link['url']; ?>" aria-label="<?php echo $banner_cta_link['title']; ?>">
          <span class="text"><?php echo $banner_cta_link['title']; ?></span>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="23"
            height="15"
            viewBox="0 0 23 15"
            fill="none"
            aria-hidden="true"
            focusable="false">
            <path
              d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
              fill="white" />
          </svg>
        </a>
        <?php endif; ?>
      </div>
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
</div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper">
      
       <?php if (!empty($banner_sub_heading)): ?>
      <p class="small-p"><?php echo $banner_sub_heading; ?></p>
      <?php endif; ?>
         <div class="btn-wpper">
           <?php if (!empty($banner_cta_link['url']) && !empty($banner_cta_link['title'])): ?>
        <a class="animate-btn-main" href="<?php echo $banner_cta_link['url']; ?>" aria-label="<?php echo $banner_cta_link['title']; ?>">
          <span class="text"><?php echo $banner_cta_link['title']; ?></span>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            width="23"
            height="15"
            viewBox="0 0 23 15"
            fill="none"
            aria-hidden="true"
            focusable="false">
            <path
              d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
              fill="white" />
          </svg>
        </a>
        <?php endif; ?>
      </div>
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
</div>
  </div>
</section>


<?php
$banner_below_section= get_field('banner_below_section');
$imagebelow = $banner_below_section['image'];
$headingbelow = $banner_below_section['heading'];
$descriptionbelow = $banner_below_section['description'];

?>
<?php if ( !empty($imagebelow) || !empty($headingbelow) || !empty($descriptionbelow) ) : ?>
    <section class="sage-cta-section-main services-pages-new">
        <div class="container_main">
            <div class="inner_main">
                <div class="left">
                    <div class="cta-content">
                        <?php if (!empty($headingbelow)): ?>
                        <h2 class="h2"><?php echo $headingbelow; ?></h2>
                        <?php endif; ?>
                         <?php if (!empty($descriptionbelow)): ?>
                        <p class="small-p"><?php echo $descriptionbelow; ?></p>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="right">
                    <div class="img_sec">
                        <?php if (!empty($imagebelow['url'])) : ?>
                        <div class="cta-img img_one">
                            <img src="<?php echo esc_url($imagebelow['url']); ?>" class="img-fluid" alt="<?php echo $headingbelow; ?>" aria-hidden="true">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
         
        </div>
        </div>
    </section>
    <?php endif; ?>


<?php
$section = get_field('service_scroll_section');

if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new">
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
      <div class="main-row row-count-<?php echo $count; ?>">
        <?php  if ($add_svg_line) : ?>
    <div class="svg-wrap-new" aria-hidden="true">
        <?php echo $blank_line_svg; ?>
        <?php echo $fill_line_svg; ?>
    </div>
<?php endif; ?>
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
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"><?php echo esc_html($btn_text); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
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
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"> <?php echo esc_html($btn_text); ?> </span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
              </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($show_icon && $svg_icon) : ?>
          <span class="icon-comon icon_<?php echo esc_attr($icon_pos); ?>" aria-hidden="true">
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
