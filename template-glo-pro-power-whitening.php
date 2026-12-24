<?php
/**
 Template Name: Glo Pro Power Whitening
 **/
get_header(); ?>


	 <?php 
		    $banner_section = get_field('banner_image_section');
		    $banner_image = $banner_section['patient_banner_image_section'];
		    $banner_button = $banner_section['patient_banner_button'];
	$patient_banner = $banner_section['patient_banner_image'];
		    ?>

    <section class="inner-banner-main desktop-banner" 
<?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
        <div class="container_main">
            <div class="wrapper">
                <?php if (!empty($patient_banner)) : ?>
                <h1><?php echo $patient_banner; ?></h1>
                <?php endif; ?>
						 <?php if ( !empty($banner_button['url']) && !empty($banner_button['title']) ) : ?>
						 <div class="btn-wpper">
                        <a class="animate-btn-main" href="<?php echo $banner_button['url'] ?>" aria-label="animated button"><span class="text"><?php echo $banner_button['title'] ?></span>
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
	
	  <section class="inner-banner-main mobile-banner" 
<?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
        <div class="container_main">
            <div class="wrapper">
                
						 <?php if ( !empty($banner_button['url']) && !empty($banner_button['title']) ) : ?>
						 <div class="btn-wpper">
                        <a class="animate-btn-main" href="<?php echo $banner_button['url'] ?>" aria-label="animated button"><span class="text"><?php echo $banner_button['title'] ?></span>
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
	
	
	<section class="about-choose-sec patient-service-sec office-section-white main_glo_pro_power">
        <div class="container">
            <?php
            $office_section = get_field('office_section');
            $office_image_left = $office_section['office_image_left'];
            $office_heading = $office_section['office_heading'];
            $office_description = $office_section['office_description'];
            $office_image_right = $office_section['office_image_right'];
            $office_button = $office_section['office_button'];
            ?>
			              <div class="row align-items-center gx-md-5">
			                  <div class="col-md-6">
                <div class="about-choose-sec-content">
                         <?php if (!empty($office_heading)): ?>
                    <h2 class="h2"> <?php echo $office_heading; ?></h2>
	<?php endif; ?>
	<?php if (!empty($office_description)): ?>
<p><?php echo $office_description; ?>
</p>
<?php endif; ?>
                  
                     <?php if ( !empty($office_button['url']) && !empty($office_button['title']) ) : ?>
                     <div class="btn-wpper">
								                <a class="animate-btn-main" href="<?php echo $office_button['url'] ?>" aria-label="animated button"><span class="text"><?php echo $office_button['title'] ?></span>
								                 <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
								                </a></div>
						<?php endif; ?>
                </div>
                </div>
                <div class="col-md-6">
				         <div class="table-div-about"><?php echo $office_image_right; ?>
				        </div>
								                </div>
				             </div>
        </div>
    </section>
    
<section class="glo-part-sec">
    <div class="container">
        <?php 
        $what_to_expect_section = get_field('what_to_expect_section');
        $what_to_expect_heading = isset($what_to_expect_section['what_to_expect_heading']) ? $what_to_expect_section['what_to_expect_heading'] : '';
        $what_to_expect_title = isset($what_to_expect_section['what_to_expect_title']) ? $what_to_expect_section['what_to_expect_title'] : '';
        $vimeo_video_url = isset($what_to_expect_section['vimeo_video_url']) ? $what_to_expect_section['vimeo_video_url'] : '';
        $what_to_expect_title_content = isset($what_to_expect_section['what_to_expect_title_content']) ? $what_to_expect_section['what_to_expect_title_content'] : '';
        ?>
        <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="main-part-glo">
                <?php if (!empty($what_to_expect_heading)): ?>
                    <h2 class="h2"><?php echo $what_to_expect_heading; ?></h2>
                <?php endif; ?>

                <?php if (!empty($what_to_expect_title)): ?>
                    <p class="small-p"><?php echo $what_to_expect_title; ?></p>
                <?php endif; ?>
            </div>
            <div class="content-part-glo">
                <?php 
                if (!empty($vimeo_video_url)): 

                    if (!empty($vimeo_video_url)): 
                        ?>
                        <?php echo $vimeo_video_url; ?>
                        <?php 
                    endif; 
                endif;
                ?>
            </div>
            <?php if (!empty($what_to_expect_title_content)): ?>
                <p class="small-p"><?php echo $what_to_expect_title_content; ?></p>
            <?php endif; ?>
        </div>
        </div>
    </div>
</section>


<section class="your-shade-sec">
    <div class="container">
        <?php
        $your_shade_section = get_field('your_shade_section');
        $your_shade_text = $your_shade_section['your_shade_text'];
        $your_shade_image = $your_shade_section['your_shade_image'];
        ?>
        <div class="row">
            <?php if (!empty($your_shade_text)): ?>
            <h2 class="h2"><?php echo $your_shade_text; ?></h2>
            <?php endif; ?>
            <div class="img-shade-pink">
             <?php if (!empty($your_shade_image['url'])): ?>
            <img src="<?php echo $your_shade_image['url']; ?>" alt="<?php echo $your_shade_text; ?>" aria-hidden="true">
            <?php endif; ?>
            </div>
            
        </div>
    </div>
</section>

<!---->
    <?php
$section = get_field('service_scroll_section');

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
              <p class="small-p"><?php echo $sub_heading; ?></p>
              <?php echo $desc; ?>

              <?php if ($btn_text && $btn_link) : ?>
                <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="animated button">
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
              <p class="small-p"><?php echo $desc; ?></p>

              <?php if ($btn_text && $btn_link) : ?>
                 <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="animated button">
                  <span class="text"> <?php echo esc_html($btn_text); ?> </span>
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
<!---->
	
<?php get_footer(); ?>