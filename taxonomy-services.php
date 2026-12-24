<?php 
get_header(); 
$term = get_queried_object();
?>
<?php $img = get_field('image', $term);  ?>
<section   class="inner-banner-main desktop-banner" 
  style="<?php if ( ! empty( $img['url'] ) ) { ?>
    background-image: url('<?php echo $img['url']; ?>');
  <?php } ?>"
>
    <div class="container_main">
        <div class="wrapper">
                  <!--<h5><php the_title();?></h5>-->
                  <h5><?php echo get_field('eye_bro_dental_service', $term); ?></h5>
                  <h1><?php echo get_field('content_name', $term);?></h1>
                  <p class="small-p"><?php echo get_field('content_summary' ,$term);?></p>

   <?php 
$cta_link = get_field('cta_link', $term);
$button_content = get_field('button_content', $term);

if ( !empty($cta_link) && !empty($button_content) ) : 
?>
    <div class="btn-wpper">
        <a href="<?php echo esc_url($cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_html($button_content); ?>">
            <span class="text">
                <?php echo esc_html($button_content); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                </svg>
            </span>
        </a>
    </div>
<?php endif; ?>
   <div class="breadcrumb-wrap">
<?php echo do_shortcode('[custom_breadcrumbs]'); ?>
</div>
            </div>
    </div>
</section>

<section   class="inner-banner-main mobile-banner" 
  style="<?php if ( ! empty( $img['url'] ) ) { ?>
    background-image: url('<?php echo $img['url']; ?>');
  <?php } ?>"
>
    <div class="container_main">
        <div class="wrapper">
                  <!--<h5><php the_title();?></h5>-->
                  <h5><?php echo get_field('eye_bro_dental_service', $term); ?></h5>
                  
                  <p class="small-p"><?php echo get_field('content_summary' ,$term);?></p>

   <?php 
$cta_link = get_field('cta_link', $term);
$button_content = get_field('button_content', $term);

if ( !empty($cta_link) && !empty($button_content) ) : 
?>
    <div class="btn-wpper">
        <a href="<?php echo esc_url($cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_html($button_content); ?>">
            <span class="text">
                <?php echo esc_html($button_content); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                </svg>
            </span>
        </a>
    </div>
<?php endif; ?>
   <div class="breadcrumb-wrap">
<?php echo do_shortcode('[custom_breadcrumbs]'); ?>
</div>
            </div>
    </div>
</section>

<div class="taxo-services-description coman-desc">
    <div class="container_main">
        <?php echo term_description(); ?>
        <!--<h2 class="three-six mb-20"><?php // single_term_title(); ?></h2>-->
    </div>
</div>

<div class="divider">
    <div class="container">
        
    </div>
</div>

<!---->
    <?php
$section = get_field('service_scroll_section', $term);

if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new winter-scroll-sec sec-phase-two-ortho">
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
      <div class="main-row row-count-<?php echo $count; ?>">
        <?php  if ($add_svg_line) : ?>
    <div class="svg-wrap-new">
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
<!---->

<!--<div class="tax-service-content service-taxonomy-comoman-head">-->
<!--    <div class="container_main">-->
<!--        <p class="small-p"><?php // echo get_field('content',$term);?></p>-->
        <?php 
// $bottom_url = get_field('bottom_url', $term); 
// if (
//     !empty($bottom_url) &&
//     !empty($bottom_url['url']) &&
//     !empty($bottom_url['title'])
// ): 
//     $url   = $bottom_url['url'];
//     $title = $bottom_url['title'];
?>
    <!--<div class="btn-wpper">-->
    <!--    <a href="<?php // echo $bottom_url['url']; ?>" class="animate-btn-main">-->
    <!--        <span class="text">-->
    <!--            <?php // echo esc_html($title); ?>-->
    <!--            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">-->
    <!--                <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>-->
    <!--            </svg>-->
    <!--        </span>-->
    <!--    </a>-->
    <!--</div>-->
<?php // endif; ?>

<!--    </div>-->
<!--</div>-->

<?php get_footer(); ?>
