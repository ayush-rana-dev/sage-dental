<?php get_header(); ?>



<?php
$service_banner_section= get_field('service_banner_section');
$background_image = $service_banner_section['background_image'];
$banner_content = get_field('banner_content');
$banner_sub_heading = get_field('banner_sub_heading');
$banner_cta = get_field('banner_cta');

?>

<section class="inner-banner-main dental_services desktop-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper desktop-wrapper">
        <?php if (!empty($banner_content)): ?>
      <h1><?php echo $banner_content; ?></h1>
      <?php endif; ?>
      <?php if (!empty($banner_sub_heading)): ?>
      <p class="small-p"><?php echo $banner_sub_heading; ?></p>
      <?php endif; ?>
         <div class="btn-wpper">
           <?php if (!empty($banner_cta['url']) && !empty($banner_cta['title'])): ?>
        <a class="animate-btn-main" href="<?php echo $banner_cta['url']; ?>" aria-label="<?php echo $banner_cta['title']; ?>">
          <span class="text"><?php echo $banner_cta['title']; ?></span>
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
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
</div>
  </div>
</section>

<section class="inner-banner-main dental_services mobile-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper desktop-wrapper">

      <?php if (!empty($banner_sub_heading)): ?>
      <p class="small-p"><?php echo $banner_sub_heading; ?></p>
      <?php endif; ?>
         <div class="btn-wpper">
           <?php if (!empty($banner_cta['url']) && !empty($banner_cta['title'])): ?>
        <a class="animate-btn-main" href="<?php echo $banner_cta['url']; ?>" aria-label="<?php echo $banner_cta['title']; ?>">
          <span class="text"><?php echo $banner_cta['title']; ?></span>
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
    <div class="breadcrumb-wrap">
      <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
    </div>
</div>
  </div>
</section>


<?php
$banner_below_section = get_field('banner_below_section');

$imagebelow = $banner_below_section['image'] ?? '';
$headingbelow = $banner_below_section['heading'] ?? '';
$descriptionbelow = $banner_below_section['description'] ?? '';

if (!empty($imagebelow) || !empty($headingbelow) || !empty($descriptionbelow)) :
?>
    <section class="sage-cta-section-main services-pages-new">
        <div class="container_main">
            <div class="inner_main">
                <div class="left">
                    <div class="img_sec">
                        <?php if (!empty($imagebelow['url'])) : ?>
                        <div class="cta-img img_one">
                            <img src="<?php echo esc_url($imagebelow['url']); ?>" class="img-fluid" alt="" aria-hidden="true">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="right">
                    <div class="cta-content">
                        <?php if (!empty($headingbelow)): ?>
                        <h2 class="h2"><?php echo $headingbelow; ?></h2>
                        <?php endif; ?>
                         <?php if (!empty($descriptionbelow)): ?>
                        <?php echo $descriptionbelow; ?>
                        
                        <?php endif; ?>

                    </div>
                </div>
         
        </div> 
        </div>
    </section>
    <?php endif; ?>
    
    
    <?php
$has_rows = have_rows('new_accordin');
$accordin_link = get_field('accordin_link');

if ( $has_rows || !empty($accordin_link['url']) ) :
?>
<section class="accordian-sec faq-global-sec card_animation_top_scroll">
    <div class="container_main">
        <?php 
       
        if( have_rows('new_accordin') ):
            $i = 0;
            while( have_rows('new_accordin') ) : the_row();
                $i++;

                $accordion_image_new   = get_sub_field('accordin_image');       
                $accordion_title   = get_sub_field('accordin_heading');     
                $accordion_text    = get_sub_field('accordin_description'); 

   
                $row_class = ($i == 1) ? 'first-data' : 'sec-data';
        ?>
        
        <div class="row <?php echo $row_class; ?>">
            <div class="col-md-3">
                <div class="image-accord">
                    <?php if(!empty($accordion_image_new)): ?>
                        <img src="<?php echo esc_url($accordion_image_new['url']); ?>" alt="" aria-hidden="true"/>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-9">
                <div class="conatent-accord">
                    <?php if(!empty($accordion_title)): ?>
                        <h3 class="accordian-heading"><?php echo esc_html($accordion_title); ?></h3>
                    <?php endif; ?>

                    <?php if(!empty($accordion_text)): ?>
                        <?php echo wp_kses_post($accordion_text); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php 
            endwhile;
        endif;
        ?>
        <div class="btn-wpper">
         <?php 
         $accordin_link = get_field('accordin_link');
         ?>
           <?php if (!empty($accordin_link['url']) && !empty($accordin_link['title'])): ?>
        <a class="animate-btn-main" href="<?php echo $accordin_link['url']; ?>" aria-label="<?php echo $accordin_link['title']; ?>">
          <span class="text"><?php echo $accordin_link['title']; ?></span>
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
<?php endif; ?>

<section class="smile-sec dentistry_sec_2">
    <div class="container_main">
        <?php
        $list_smile_group = get_field('list_smile_group','options');
        $smile_heading = $list_smile_group['smile_heading'];
        $cta_text = $list_smile_group['cta_text'];
        $cta_link = $list_smile_group['cta_link'];
        ?>
        <div class="row smile-wrap gy-md-0 gy-4">
            <div class="fisrt-data-head-related">
              <?php if(!empty($smile_heading)) : ?>
            <h2 class="h2 text-white"><?php echo $smile_heading; ?></h2>
            <?php endif; ?>
             <?php if (!empty($cta_link) && !empty($cta_text)): ?>
            <div class="btn-wpper desktop_den">
            <a href="<?php echo $cta_link; ?>" class="animate-btn-main" aria-label="<?php echo $cta_text; ?>"><span class="text"><?php echo $cta_text; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
       <?php endif; ?>
            </div>
            	<?php 
			if ($list_smile_group && !empty($list_smile_group['smile_row_repeater'])):
				foreach ($list_smile_group['smile_row_repeater'] as $list_item):

					$smile_image = $list_item['smile_image'] ?? '';
					$smile_title = $list_item['smile_title'] ?? '';
					$smile_content = $list_item['smile_content'] ?? '';
			?>
            <div class="col-md-6">
                <div class="wrap-list-smile">
                    <?php if(!empty($smile_image['url'])) : ?>
                    <img src="<?php echo $smile_image['url']; ?>" alt="" class="img-fluid" aria-hidden="true">
                     <?php endif; ?>
                    <?php if(!empty($smile_title)) : ?>
                    <h3 class="smile-item-heading"><?php echo $smile_title; ?></h3>
                     <?php endif; ?>
                    <?php if(!empty($smile_content)) : ?>
                    <p class="small-p"><?php echo $smile_content; ?></p>
                     <?php endif; ?>
                </div>
            </div>
            <?php
            	endforeach;
			endif;
            ?>
           
        </div>
        <div class="btn-wpper white_wraper white_wraper_text mobile_den ">
            <a href="<?php echo $cta_link; ?>" class="animate-btn-main" aria-label="<?php echo $cta_text; ?>"><span class="text"><?php echo $cta_text; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
    </div>
</section> 

<!--<section class="main-confidence-wrap">-->

<!--Add New Servive Page Scroll Section Date: 12-02-2026 -->
<?php
$section = get_field('service_scroll_section', $term);
if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new winter-scroll-sec sec-phase-two-ortho">
  <div class="container_main">
    <div class="main_wrapper">
        
    <div class="taxo-services-description coman-desc">
    <div class="container_main">
        <p><span style="font-weight: 300;"><?php echo get_field('ortho_heading');?></span></p>
    </div>
</div>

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
    <div class="svg-wrap-new" aria-hidden="true">
        <?php echo preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string)$blank_line_svg); ?>
        <?php echo preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string)$fill_line_svg); ?>
    </div>
<?php endif; ?>
        <div class="left">
          <?php if ($layout === 'image_left') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="" aria-hidden="true">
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
                <img src="<?php echo esc_url($image['url']); ?>" alt="" aria-hidden="true">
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



<!--End New Section here -->

 <section class="service-page-scroll-sec secroll_sec_new preventative-dentistry">
    <div class="container_main">
        <div class="main_wrapper">
            <?php
            $confidence_group = get_field('confidence_group','options');
            $confidence_heading = $confidence_group['confidence_heading'];
            $confidence_content = $confidence_group['confidence_content'];
            $confidence_cta_text = $confidence_group['confidence_cta_text'];
            $confidence_cta_link = $confidence_group['confidence_cta_link'];
            $confidence_image = $confidence_group['confidence_image'];
            ?>
          <div class="main-row row-count-1">
            <div class="left">
                <div class="img-div">
                     <?php if(!empty($confidence_image['url'])) : ?>
                    <img src="<?php echo $confidence_image['url']; ?>" alt="" class="img-fluid" aria-hidden="true">
                     <?php endif; ?>
                </div>
            </div>
              <div class="right">
                <div class="inro">
                     <?php if(!empty($confidence_heading)) : ?>
                    <h2 class="h2"><?php echo $confidence_heading; ?></h2>
                    
                  
                    <?php endif; ?>
                     <?php if(!empty($confidence_content)) : ?>
                    <p class="small-p"><?php echo $confidence_content; ?></p>
                    <?php endif; ?>
                    <?php if (!empty($confidence_cta_link) && !empty($confidence_cta_text)): ?>
                    <div class="btn-wpper">
            <a href="<?php echo esc_url($confidence_cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_attr($confidence_cta_text); ?>"><span class="text"><?php echo esc_html($confidence_cta_text); ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
            <?php endif; ?>
                </div>
            </div>
        </div>
                <?php
            $brighter_group = get_field('brighter_group','options');
            $brighter_heading = $brighter_group['brighter_heading'];
            $brighter_content = $brighter_group['brighter_content'];
            $brighter_cta_text = $brighter_group['brighter_cta_text'];
            $brighter_cta_link = $brighter_group['brighter_cta_link'];
            $brighter_image = $brighter_group['brighter_image'];
            ?>
            
       <div class="main-row row-count-2">
           <div class="svg-wrap-new" aria-hidden="true">
        <svg width="770" height="241" viewBox="0 0 770 241" fill="none" xmlns="http://www.w3.org/2000/svg" class="blank-color" aria-hidden="true" focusable="false">
<path d="M768.493 240.558V150.053C768.493 150.053 770.147 120.37 739.706 120.37H28.04C28.04 120.37 1 123.569 1 92.8081V0" stroke="#EDEDF2" stroke-width="2"></path>
</svg>        <svg width="770" height="241" viewBox="0 0 770 241" fill="none" xmlns="http://www.w3.org/2000/svg" class="fill-color" aria-hidden="true" focusable="false">
<path d="M768.493 240.558V150.053C768.493 150.053 770.147 120.37 739.706 120.37H28.04C28.04 120.37 1 123.569 1 92.8081V0" stroke="url(#paint0_linear_2046_311)" stroke-width="2" style="stroke-dashoffset: 0px; stroke-dasharray: 986.232;"></path>
<defs>
<linearGradient id="paint0_linear_2046_311" x1="1" y1="147.439" x2="697.255" y2="423.428" gradientUnits="userSpaceOnUse">
<stop stop-color="#257CE1"></stop>
<stop offset="1" stop-color="#6CAA43"></stop>
</linearGradient>
</defs>
</svg>    </div>
            <div class="left">
                <div class="inro">
                     <?php if(!empty($brighter_heading)) : ?>
                    <h2 class="h2"><?php echo $brighter_heading; ?></h2>
                    <?php endif; ?>
                     <?php if(!empty($brighter_content)) : ?>
                    <p class="small-p"><?php echo $brighter_content; ?></p>
                    <?php endif; ?>
                    <?php if (!empty($brighter_cta_link) && !empty($brighter_cta_text)): ?>
                    <div class="btn-wpper">
            <a href="<?php echo esc_url($brighter_cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_attr($brighter_cta_text); ?>"><span class="text"><?php echo esc_html($brighter_cta_text); ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
            <?php endif; ?>
                </div>
            </div>
                 <div class="right">
                <div class="img-div">
                     <?php if(!empty($brighter_image['url'])) : ?>
                    <img src="<?php echo $brighter_image['url']; ?>" alt="" class="img-fluid" aria-hidden="true">
                     <?php endif; ?>
                </div>
            </div>
            <span class="icon-comon icon_bottom" aria-hidden="true" style="background-image: linear-gradient(97.08deg, rgb(37, 124, 225) 6.77%, rgb(108, 170, 67) 100.14%);">
            <svg width="37" height="41" viewBox="0 0 37 41" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
<path d="M0 31.5307V32.9014C0 35.8867 1.79495 37.9717 4.36506 37.9717C4.99905 37.9714 5.62702 37.8446 6.21444 37.5982L8.07963 39.5254C10.2219 41.739 13.9605 41.4123 15.7177 38.8668L16.2988 38.0243C16.5473 37.6641 16.4661 37.1638 16.1174 36.907C15.7688 36.6502 15.2845 36.7341 15.0361 37.0945L14.4552 37.9366C13.2458 39.6883 10.6504 39.9158 9.17617 38.3925L7.57412 36.7372C8.64089 35.7838 9.27301 34.3579 9.27301 32.9006V31.5311C9.27301 30.0029 8.57894 28.5313 7.42549 27.5766C8.55281 26.9167 9.27301 25.6489 9.27301 24.3095V21.1957C9.27301 20.1356 8.8241 19.1046 8.05978 18.3981C9.03289 17.7108 9.63384 16.5436 9.63384 15.3248V14.022C9.63384 13.2535 9.40667 12.5274 9.00816 11.9241C9.62469 11.669 10.1694 11.2217 10.5512 10.66L12.2965 8.09306C12.7642 7.40459 12.9829 6.54371 12.9079 5.70655C13.489 5.85436 14.0903 5.9255 14.6886 5.9255C15.9409 5.9255 17.4934 5.65032 18.4555 4.74738C19.3403 5.5972 20.7612 5.83321 21.5915 5.8961C22.3937 5.96515 23.2234 5.91805 24.0102 5.74052C23.9434 6.55181 24.1412 7.3876 24.6206 8.09338L26.3655 10.6598C26.75 11.2273 27.2863 11.6666 27.9087 11.9241C27.5004 12.5423 27.2823 13.2735 27.283 14.022V15.3248C27.283 16.6001 27.9076 17.7277 28.8571 18.3981C28.1129 19.0858 27.6439 20.0853 27.6439 21.1956V24.3095C27.6439 25.7116 28.3921 26.9365 29.4978 27.5806C29.3564 27.6986 29.2212 27.8242 29.0927 27.957C28.1584 28.9224 27.6438 30.1917 27.6438 31.531V32.9006C27.6438 34.3882 28.2768 35.7842 29.3427 36.7371L27.7406 38.3923C26.2667 39.9155 23.6709 39.6882 22.4618 37.9367L21.8534 37.0546C21.6049 36.6943 21.1208 36.6104 20.772 36.8672C20.4233 37.1239 20.3421 37.6242 20.5906 37.9845L21.1992 38.8668C22.9564 41.4124 26.6943 41.7394 28.8371 39.5253L30.7049 37.5953C31.2928 37.8441 31.9221 37.9719 32.5574 37.9715C35.1316 37.9715 37 35.8392 37 32.9013V31.5306C37 29.7455 36.3096 28.2589 35.1913 27.366C36.1161 26.685 36.7209 25.5687 36.7209 24.3086V22.5133C36.7209 20.8443 35.9362 19.3614 34.7283 18.4368C35.7097 17.7717 36.3597 16.6255 36.3597 15.3249C36.3597 13.9984 35.8501 12.7413 34.9249 11.7853C34.177 11.0125 33.2388 10.5208 32.2285 10.3605C32.9679 9.11199 32.8995 7.50248 32.0209 6.32181L30.194 3.86528C29.9006 3.47191 29.5312 3.14592 29.1092 2.90805C28.6873 2.67018 28.222 2.52564 27.7431 2.48361C27.4101 2.45529 27.0749 2.47712 26.7479 2.54842C26.6217 1.8271 26.1733 1.19782 25.5134 0.819139C23.6156 -0.270051 20.8589 -0.273095 18.9586 0.811849C18.7774 0.915199 18.6087 1.04029 18.4558 1.18453C18.3055 1.04318 18.1399 0.920249 17.9623 0.818177C16.0641 -0.270371 13.3078 -0.273015 11.4082 0.812009C10.7444 1.19141 10.295 1.82253 10.1694 2.54713C9.84412 2.4768 9.51075 2.45537 9.17958 2.48353C8.7006 2.52561 8.23532 2.67021 7.81335 2.90814C7.39137 3.14606 7.02192 3.47209 6.72848 3.86552L4.90174 6.32173C4.02664 7.49784 3.96632 9.06441 4.70458 10.3572C2.35248 10.7154 0.562884 12.8723 0.562884 15.3251C0.562884 16.6257 1.21284 17.7718 2.19424 18.4369C0.986365 19.3616 0.201661 20.8444 0.201661 22.5135V24.3087C0.201661 25.5717 0.809204 26.6901 1.73742 27.3707C0.654294 28.2563 0 29.7291 0 31.5307ZM35.4493 32.9014C35.4493 34.6276 34.5551 36.3695 32.5573 36.3695C30.7062 36.3695 29.2002 34.8138 29.2002 32.9014V31.5307C29.2002 29.6598 30.751 28.0619 32.5573 28.0619C34.5551 28.0619 35.4493 29.8041 35.4493 31.5307V32.9014ZM35.1702 24.3087C35.1702 25.4948 34.2363 26.4597 33.0884 26.4597C33.0884 26.4597 31.1735 26.4572 31.122 26.4533L31.1207 26.4532C30.0438 26.3684 29.2002 25.4264 29.2002 24.3087V21.1956C29.2002 20.0322 30.1489 19.0446 31.2765 19.0446H31.813C33.6641 19.0446 35.1702 20.6007 35.1702 22.5135V24.3087ZM34.8089 15.3251C34.8089 16.4926 33.8896 17.4424 32.7597 17.4424H31.2809C30.048 17.4345 28.8397 16.7632 28.8397 15.3251V14.0225C28.8397 12.8747 29.7781 11.9051 30.8888 11.9051H31.499C33.2931 11.9051 34.8089 13.4713 34.8089 15.3251ZM27.4483 4.07317C28.0399 4.07317 28.6035 4.35708 28.9646 4.84199L30.7914 7.29836C31.3626 8.06598 31.2726 9.07995 30.7045 9.81256C29.9387 10.8349 28.3631 10.8015 27.6405 9.7391L25.8953 7.17243C25.3507 6.37123 25.4641 5.26458 26.1585 4.59854C26.5156 4.25646 26.9685 4.07317 27.4483 4.07317ZM19.7085 2.21427C20.4154 1.81059 21.3217 1.60887 22.2283 1.60887C23.1394 1.60887 24.0508 1.8126 24.7603 2.2198C25.0179 2.3676 25.1825 2.58847 25.2239 2.8417C25.3086 3.36018 24.8074 3.70682 24.4059 3.88555C22.9967 4.51306 21.0143 4.45538 19.709 3.71155C19.4262 3.55044 19.2386 3.27975 19.2338 2.94473C19.2405 2.64904 19.4129 2.38299 19.7085 2.21427ZM11.693 2.84074C11.7334 2.58527 11.8988 2.36272 12.1585 2.21427C13.575 1.40507 15.7937 1.40715 17.209 2.21884C17.5051 2.38907 17.6779 2.65616 17.6829 2.95161C17.688 3.22471 17.5265 3.48539 17.317 3.64049C15.9585 4.63699 13.6192 4.5157 12.2067 3.73406C11.9134 3.49773 11.6218 3.29072 11.693 2.84074ZM6.13117 7.2982L7.9576 4.8424C8.62778 3.94235 9.93932 3.82082 10.7526 4.58788C11.4307 5.2649 11.5761 6.36571 11.0269 7.17267L9.28099 9.74047C8.55909 10.8071 6.98139 10.8316 6.21584 9.80984C5.62698 9.03076 5.59294 8.02152 6.13117 7.2982ZM4.1627 17.4424C3.03275 17.4424 2.11353 16.4926 2.11353 15.3251C2.11353 13.4606 3.61858 11.9051 5.42338 11.9051H6.03356C7.13661 11.9051 8.08273 12.8795 8.08273 14.0209V15.3251C8.08273 16.4764 7.14855 17.4422 6.03379 17.4422L4.1627 17.4424ZM3.83397 26.4597C2.6861 26.4597 1.75223 25.4948 1.75223 24.3087V22.5135C1.75223 20.6008 3.25821 19.0446 5.10937 19.0446H5.64047C6.78833 19.0446 7.72221 20.0096 7.72221 21.1956V24.3095C7.72221 25.4951 6.78833 26.4597 5.64047 26.4597H3.83397ZM1.55064 31.5307C1.55064 29.9311 2.28728 28.0632 4.36305 28.062C6.07558 28.062 7.5842 29.5179 7.71221 31.2818C7.71647 31.4643 7.72058 32.2203 7.72221 32.9014C7.72182 34.788 6.19025 36.3695 4.36506 36.3695C2.28774 36.3695 1.55064 34.5013 1.55064 32.9015V31.5307Z" fill="#257CE1" style="stroke: rgb(255, 255, 255);"></path>
<path d="M21.5095 12.6135C22.6719 14.9498 23.2863 17.5734 23.2863 20.2005V28.836C23.2863 29.2784 23.6334 29.6371 24.0617 29.6371C24.4899 29.6371 24.837 29.2784 24.837 28.836V20.2005C24.837 17.3198 24.1633 14.443 22.8887 11.881C22.0498 10.1948 20.3886 9.14724 18.5536 9.14724C16.7186 9.14724 15.0575 10.1948 14.2186 11.881C12.9439 14.443 12.2702 17.3198 12.2702 20.2005V28.836C12.2702 29.2784 12.6174 29.6371 13.0456 29.6371C13.4738 29.6371 13.8209 29.2784 13.8209 28.836V20.2005C13.8209 17.5735 14.4353 14.9498 15.5977 12.6135C16.1697 11.4637 17.3024 10.7494 18.5537 10.7494C19.805 10.7494 20.9374 11.4637 21.5095 12.6135ZM19.1032 35.0379C18.7121 34.4483 17.7969 34.6497 17.6916 35.3654C17.5862 36.0815 18.4234 36.5573 18.9562 36.0971C19.2575 35.8367 19.3168 35.3754 19.1032 35.0379Z" fill="#257CE1" style="stroke: rgb(255, 255, 255);"></path>
</svg>
          </span>
            </div>
            
        
        
        </div>
    </div>
</section>




<script>
// gsap.registerPlugin(ScrollTrigger);

// const rows = gsap.utils.toArray("section.accordian-sec.faq-global-sec .row");

// rows.forEach((row, index) => {
//   gsap.fromTo(
//     row,
//     {
//       scale: 1,
//       y: 0,
//       opacity: 1
//     },
//     {
//       scale: 0.7945,
//       y: -30,
//       opacity: index === 0 ? 0.75 : 1, // 👈 only first row reduces opacity
//       ease: "none",
//       scrollTrigger: {
//         trigger: row,
//         start: "top 60%",
//         end: "top 20%",
//         scrub: true,
//       },
//       onUpdate: () => {
//         const scaleVal = gsap.getProperty(row, "scale");
//         const yVal = gsap.getProperty(row, "y");
//         const opacityVal = gsap.getProperty(row, "opacity");

//         row.style.transform = `translate3d(0, ${yVal}px, 0) scale3d(${scaleVal}, ${scaleVal}, 1)`;
//         row.style.opacity = opacityVal;
//       }
//     }
//   );
// });
</script>





</div> 



<?php get_footer(); ?>
