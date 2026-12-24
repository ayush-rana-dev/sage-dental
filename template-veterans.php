<?php
/**
 Template Name: Veterans
 **/
 get_header();
?>

<?php 
$veteran_section_group = get_field('veteran_section_group');
$veteran_section_image = $veteran_section_group['veteran_section_image'];
?>
<?php if( have_rows('veteran_section_group') ): ?>
     <section class="inner-banner-main desktop-banner"
    <?php 
    if ( ! empty( $veteran_section_image ) ) : 
    ?>
      style="background-image: url('<?php echo esc_url( $veteran_section_image ); ?>');"
    <?php endif; ?>
    >
        <div class="container_main">
            <?php while( have_rows('veteran_section_group') ): the_row(); ?>
                    <!-- Left Column: Text Content -->
                    <div class="wrapper">
							<?php if( get_sub_field('veteran_section_title') ): ?>
								<h5><?php the_sub_field('veteran_section_title'); ?></h5>
							<?php endif; ?>
							
							<?php if( get_sub_field('veteran_section_description') ): ?>
								<h1><?php the_sub_field('veteran_section_description'); ?></h1>
							<?php endif; ?>
							
							<?php if( get_sub_field('veteran_section_phone') ): ?>
								<p class="small-p"><?php the_sub_field('veteran_section_phone'); ?></p>
							<?php endif; ?>
							
							<?php if( get_sub_field('veteran_section_phone_text') ): ?>
							  <div class="btn-wpper">
              <a class="animate-btn-main" href="<?php the_sub_field('veteran_section_phone_link'); ?>" aria-label="<?php the_sub_field('veteran_section_phone_text'); ?>"><span class="text"><?php the_sub_field('veteran_section_phone_text'); ?></span>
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
            <?php endwhile; ?>
        </div>
    </section>
    
    
    <section class="inner-banner-main mobile-banner"
    <?php 
    if ( ! empty( $veteran_section_image ) ) : 
    ?>
      style="background-image: url('<?php echo esc_url( $veteran_section_image ); ?>');"
    <?php endif; ?>
    >
        <div class="container_main">
            <?php while( have_rows('veteran_section_group') ): the_row(); ?>
                    <!-- Left Column: Text Content -->
                    <div class="wrapper">
							<?php if( get_sub_field('veteran_section_title') ): ?>
								<h5><?php the_sub_field('veteran_section_title'); ?></h5>
							<?php endif; ?>
							
							<?php if( get_sub_field('veteran_section_phone') ): ?>
								<p class="small-p"><?php the_sub_field('veteran_section_phone'); ?></p>
							<?php endif; ?>
							
							<?php if( get_sub_field('veteran_section_phone_text') ): ?>
							  <div class="btn-wpper">
              <a class="animate-btn-main" href="<?php the_sub_field('veteran_section_phone_link'); ?>" aria-label="<?php the_sub_field('veteran_section_phone_text'); ?>"><span class="text"><?php the_sub_field('veteran_section_phone_text'); ?></span>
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
            <?php endwhile; ?>
        </div>
    </section>
    
<?php endif; ?>


<?php
$section = get_field('service_scroll_section');

if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new winter-scroll-sec veterans-sec-new-scroll">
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
              <!--<p class="small-p"><?php echo $desc; ?></p>-->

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
              <p class="small-p"><?php echo $desc; ?></p>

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






<section class="today-sec">
    <div class="container">
        <?php
        $get_started_section = get_field('get_started_section');
        $get_started_heading = $get_started_section['get_started_heading'];
        $get_started_content = $get_started_section['get_started_content'];
        $get_started_line = $get_started_section['get_started_line'];
        $get_started_button = $get_started_section['get_started_button'];
        ?>
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="today-apnea-content text-center">
                    <?php if( $get_started_heading ): ?>
                    <h2 class="h2 mb-2"><?php echo $get_started_heading; ?></h2>
                    <?php endif; ?>
                    <?php if( $get_started_content ): ?>
                    <p class="small-p text-black"><?php echo $get_started_content; ?></p>
                    <?php endif; ?>
                    <?php if( $get_started_line ): ?>
                    <span class="text-black"><?php echo $get_started_line; ?></span>
                    <?php endif; ?>
                    <?php if ( !empty($get_started_button['url']) && !empty($get_started_button['title']) ) : ?>
                    <div class="btn-wpper">
                        <a class="animate-btn-main" href="<?php echo $get_started_button['url']; ?>" aria-label="<?php echo $get_started_button['title']; ?>"><span class="text"> <?php echo $get_started_button['title']; ?> </span>
                        
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                        </a>
                        </div>
						<?php endif; ?>
						
                </div>
                </div>
            </div>
        </div>
</section>


<?php get_footer(); ?>
