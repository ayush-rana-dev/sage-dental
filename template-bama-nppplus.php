<?php 
/**
 Template Name: Bama Nppplus
 **/
 
 get_header();
?>

<?php 
$banner_settings = get_field('banner_settings');

$heading       = !empty($banner_settings['heading']) ? $banner_settings['heading'] : '';
$small_heading = !empty($banner_settings['small_heading']) ? $banner_settings['small_heading'] : '';
$image         = !empty($banner_settings['image']) ? $banner_settings['image'] : '';
$content       = !empty($banner_settings['content']) ? $banner_settings['content'] : '';
$button_label  = !empty($banner_settings['button_label']) ? $banner_settings['button_label'] : '';
$button_link   = !empty($banner_settings['button_link']) ? $banner_settings['button_link'] : '';
?>

<section class="inner-banner-main desktop-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
        <?php if(!empty($small_heading)) { ?>
<h5><?php echo $small_heading; ?></h5>
<?php } ?>
      <?php if(!empty($heading)) { ?>
        <h1><?php echo $heading; ?></h1>
      <?php } ?>

      <?php if(!empty($content)) { ?>
        <p class="small-p"><?php echo $content; ?></p>
      <?php } ?>

      <?php if(!empty($button_link) && !empty($button_label)) { ?>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>" aria-label="animate button">
            <span class="text"><?php echo esc_html($button_label); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
          </a>
        </div>
      <?php } ?>

      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>

    </div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
        <?php if(!empty($small_heading)) { ?>
<h5><?php echo $small_heading; ?></h5>
<?php } ?>
    

      <?php if(!empty($content)) { ?>
        <p class="small-p"><?php echo $content; ?></p>
      <?php } ?>

      <?php if(!empty($button_link) && !empty($button_label)) { ?>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>" aria-label="animate button">
            <span class="text"><?php echo esc_html($button_label); ?></span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
              <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
            </svg>
          </a>
        </div>
      <?php } ?>

      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>

    </div>
  </div>
</section>


    <?php

        $bama_nppplus = get_field('bama_nppplus');
        $bama_nppplus_image = $bama_nppplus ['bama_nppplus_image'];
       ?>  

<div class="main-wrapper">
    <section class="img-wrap-bama padding-50 pb-0">
    <div class="container">
		  <?php if(!empty($bama_nppplus_image['url'])): ?>
        <img src="<?php echo $bama_nppplus_image['url']; ?>" class="img-fluid" alt="<?php echo $bama_nppplus_image['alt']; ?>" aria-hidden="true">
		 <?php endif; ?>
    </div>
</section>
	
	<?php 
$args = array(
    'post_type'      => 'locations',
    'post__in'       => array(29629, 29631), 
    'orderby'        => 'post__in',        
    'posts_per_page' => -1,                
);

$location_query = new WP_Query($args);
	
?>
    <section class="global-call-sec padding-100 mt-0  ">
    <div class="container">
        <div class="row">
            <div class="clinic-card-list">
                <div class="clinic-card">
                    <div class="clinic-card-inner">
                        <div class="view-location">
                            <a class="goto-location main-btn" href="<?php echo site_url(); ?>/locations/gardendale/" aria-label="view location">View
                                Location</a>
                        </div>
                        <div class="address">
                            <p><strong>Gardendale</strong></p>
                            <p>616 Gayle St Suite No. 100,</p>
                            <p>Gardendale, AL 35071</p>
                        </div>
                    </div>
                    <div class="service-section">
                        <p class="phone-number">
                            
                            <b><a href="tel:(659)200-4977" aria-label="Call (659) 200-4977">(659) 200-4977</a></b>
                        </p>
                        <div class="disrance-number"></div>
                        <a class="book-now green-button main-btn" aria-label="book now" href="<?php echo site_url(); ?>/book-an-appointment/"
                            data-office-key="3437">Book Now</a>
                    </div>
                </div>
                <div class="clinic-card">
                    <div class="clinic-card-inner">
                        <div class="view-location">
                            <a class="goto-location main-btn" href="<?php echo site_url(); ?>/locations/vestavia-hills/" aria-label="view loaction">View
                                Location</a>
                        </div>
                        <div class="address">
                            <p><strong>Vestavia Hills</strong></p>
                            <p>3066 Healthy Way, Suite 116</p>
                            <p>(205) 896-6745</p>
                        </div>
                    </div>
                    <div class="service-section">
                        <p class="phone-number">
                            <b><a href="tel:(659) 200-4977" aria-label="tel">(659) 200-4977</a></b>
                        </p>
                        <div class="disrance-number"></div>
                        <a class="book-now green-button main-btn" aria-label="book now" href="<?php echo site_url(); ?>/book-an-appointment/"
                            data-office-key="3437">Book Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
	
</div>



<?php get_footer(); ?>