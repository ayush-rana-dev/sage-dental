<?php 
/**
 Template Name: SageCare
 **/
 
 get_header();

 $sagecare_semantic_html = static function ($html) {
     return preg_replace(
         ['/<b(?=\s|>)/i', '/<\/b>/i', '/<i(?=\s|>)/i', '/<\/i>/i'],
         ['<strong', '</strong>', '<em', '</em>'],
         (string) $html
     );
 };
?>

<?php

    $banner_section = get_field('banner_section');
    $banner_left_side_image = $banner_section ['banner_left_side_image'];
    $banner_right_side_image = $banner_section ['banner_right_side_image'];
    $banner_heading = $banner_section ['banner_heading'];
    $banner_description = $banner_section ['banner_description'];
    $banner_cta_button = $banner_section ['banner_cta_button'];
?>		

    <section class="inner-banner-main desktop-banner" <?php if(!empty($banner_right_side_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_right_side_image['url']); ?>');"
<?php } ?>>
        <div class="container_main">
            <div class="wrapper">
            <!--<h5> <?php // the_title(); ?> </h5>-->
						 <?php if(!empty($banner_left_side_image['url'])): ?>
                        <img src="<?php echo $banner_left_side_image['url']; ?>"
                            class="img-fluid" alt="SageCare+ Logo">
						  <?php endif; ?>
						   <?php if(!empty($banner_heading)): ?>
                        <h1><?php echo $banner_heading; ?></h1>
						 <?php endif; ?>
						 <?php if(!empty($banner_description)): ?>
                        <p class="small-p"><?php echo $banner_description; ?></p>
							 <?php endif; ?>
					 <?php if(!empty($banner_cta_button['url']) && !empty($banner_cta_button['title'])) : ?>
					  <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo $banner_cta_button['url']; ?>" aria-label="<?php echo esc_attr($banner_cta_button['title']); ?>"><span class="text"><?php echo $banner_cta_button['title']; ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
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
	
	<section class="inner-banner-main mobile-banner" <?php if(!empty($banner_right_side_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_right_side_image['url']); ?>');"
<?php } ?>>
        <div class="container_main">
            <div class="wrapper">
            <!--<h5> <?php // the_title(); ?> </h5>-->
						 <?php if(!empty($banner_left_side_image['url'])): ?>
                        <img src="<?php echo $banner_left_side_image['url']; ?>"
                            class="img-fluid" alt="SageCare+ Logo">
						  <?php endif; ?>
						 <?php if(!empty($banner_description)): ?>
                        <p class="small-p"><?php echo $banner_description; ?></p>
							 <?php endif; ?>
					 <?php if(!empty($banner_cta_button['url']) && !empty($banner_cta_button['title'])) : ?>
					  <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo $banner_cta_button['url']; ?>" aria-label="<?php echo esc_attr($banner_cta_button['title']); ?>"><span class="text"><?php echo $banner_cta_button['title']; ?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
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
	
	
<?php

    $member_is_fast_section = get_field('member_is_fast_section');
  $show_section = get_field('if_you_want_member_is_fast_section'); // True/False field

// Only show the section if ACF toggle is true and section exists
if ($show_section && !empty($member_is_fast_section)) :

    $member_is_fast_heading = $member_is_fast_section['member_is_fast_heading'];
    $member_is_fast_description = $member_is_fast_section['member_is_fast_description'];
    $member_is_fast_button = $member_is_fast_section['member_is_fast_button'];
    $member_image = $member_is_fast_section['member_image'];
?>
    <section class="discount-dental member-is-fast-section ">
        <div class="container">
            <div class="row gy-md-0 gy-5 gx-md-3 gx-xl-5 align-items-center">
                <div class="col-md-6">
                    <?php if(!empty($member_is_fast_heading)): ?>
                    <h2 class="h2 mb-20">
                      <?php echo $member_is_fast_heading; ?></h2>
					 <?php endif; ?>
						 <?php if(!empty($member_is_fast_description)): ?>
                    
						 <?php echo $sagecare_semantic_html($member_is_fast_description); ?>
                     
					 <?php endif; ?>

					  <?php if(!empty($member_is_fast_button['url']) && !empty($member_is_fast_button['title'])) : ?>
					  <div class="btn-wpper">
                    <a class="animate-btn-main" href="<?php echo $member_is_fast_button['url']; ?>" aria-label="<?php echo esc_attr($member_is_fast_button['title']); ?>">
                        <span class="text"><?php echo $member_is_fast_button['title']; ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                    </a>
                    </div>
					 <?php endif; ?>
                </div>
                <div class="col-md-6">
 <?php if(!empty($member_image['url'])): ?>
                    <img src="<?php echo $member_image['url']; ?>" alt="" aria-hidden="true"
                        class="img-fluid w-100">
					 <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
	
<?php

    $sagecare_section = get_field('sagecare_section');
    $sagecare_top_text = $sagecare_section ['sagecare_top_text'];
    $sagecare_heading = $sagecare_section ['sagecare_heading'];
    $sagecare_description = $sagecare_section ['sagecare_description'];
    $sagecare_images = $sagecare_section ['sagecare_images'];
   
?>
    <section class="sagecare-member-sec padding-100">
        <div class="container">
			<?php if(!empty($sagecare_top_text)): ?>
            <h2 class="small-p sagecare-benefits-heading"><?php echo $sagecare_top_text; ?></h2>
				 <?php endif; ?>
			<?php if(!empty($sagecare_heading)): ?>
            <p class="h2 mb-20 sagecare-benefits-tagline"><?php echo $sagecare_heading; ?></p>
				 <?php endif; ?>
				<?php if(!empty($sagecare_description)): ?>
            <p class="small-p"><?php echo $sagecare_semantic_html($sagecare_description); ?></p>
						 <?php endif; ?>
			
            <div class="row align-items-center blue-sect-new">
				<?php if($sagecare_images){ 
	foreach($sagecare_images as $value){ ?>
                <div class="col-md-4 col-6">
                    <div class="sagecare-member text-center">
                        <img src="<?php echo $value['images']['url']; ?>"
                            alt="" class="img-fluid" aria-hidden="true">
                        <p><?php echo $value['text']; ?></p>
                    </div>
                </div>
              
		<?php }	
	  } ?> 	
              </div>
        </div>
    </section>
	
	
<?php

    $no_insurance = get_field('no_insurance');
    $no_insurance_heading = $no_insurance ['no_insurance_heading'];
    $no_insurance_description = $no_insurance ['no_insurance_description'];
    $no_insurance_image = $no_insurance ['no_insurance_image'];
    $no_insurance_button = $no_insurance ['no_insurance_button'];
   
?>  
    <section class="discount-dental">
        <div class="container">
            <div class="row gy-md-0 gy-5 gx-md-3 gx-xl-5 align-items-center">
                <div class="col-md-6">
                    <h2 class="h2 mb-20">
					 <?php if(!empty($no_insurance_heading)): ?>
                      <?php echo $no_insurance_heading; ?>
					 <?php endif; ?>
                    </h2>
						 <?php if(!empty($no_insurance_description)): ?>
                    
						 <?php echo $sagecare_semantic_html($no_insurance_description); ?>
                     
					 <?php endif; ?>

					  <?php if(!empty($no_insurance_button['url']) && !empty($no_insurance_button['title'])) : ?>
					  <div class="btn-wpper">
                    <a class="animate-btn-main" href="<?php echo $no_insurance_button['url']; ?>" aria-label="<?php echo esc_attr($no_insurance_button['title']); ?>">
                        <span class="text"><?php echo $no_insurance_button['title']; ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                    </a>
                    </div>
					 <?php endif; ?>
                </div>
                <div class="col-md-6">
 <?php if(!empty($no_insurance_image['url'])): ?>
                    <img src="<?php echo $no_insurance_image['url']; ?>" alt="" aria-hidden="true"
                        class="img-fluid w-100">
					 <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
	
<?php

    $care_you_need_section = get_field('care_you_need_section');
    $care_you_need_heading = $care_you_need_section ['care_you_need_heading'];
    $care_you_need_description = $care_you_need_section ['care_you_need_description'];
    $care_you_need_button_heading = $care_you_need_section ['care_you_need_button_heading'];
    $care_you_need_button = $care_you_need_section ['care_you_need_button'];
   
?>  
    <section class="care-you-need">
        <div class="container">
            <div class="row-div justify-content-center">
                <div class="main">
                <div class="top">
					 <?php if(!empty($care_you_need_heading)): ?>
                    <h2 class="h2 mb-20"><?php echo $care_you_need_heading; ?>
                    </h2>
				<?php endif; ?>
					
					 <?php if(!empty($care_you_need_description)): ?>
                     <?php echo $sagecare_semantic_html($care_you_need_description); ?>
                      	<?php endif; ?>
                  
                </div>
            
			 <?php if(!empty($care_you_need_button_heading)): ?>
            <p class="care-you-need-bottom mb-20 mt-3"><strong> <?php echo $sagecare_semantic_html($care_you_need_button_heading); ?></strong>
				
            </p>
				<?php endif; ?>
			
			 <?php if(!empty($no_insurance_button['url']) && !empty($no_insurance_button['title'])) : ?>
            	  <div class="btn-wpper">
                    <a class="animate-btn-main" href="<?php echo $no_insurance_button['url']; ?>" aria-label="<?php echo esc_attr($no_insurance_button['title']); ?>">
                        <span class="text"><?php echo $no_insurance_button['title']; ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                    </a>
                    </div>
                    </div>
				<?php endif; ?>
			
	<?php

    $accepted_exclusively_section = get_field('accepted_exclusively_section');
    $accepted_exclusively_heading = $accepted_exclusively_section ['accepted_exclusively_heading'];
    $accepted_exclusively_button = $accepted_exclusively_section ['accepted_exclusively_button'];
    
?>  
            </div>
        </div>
    </section>
	
	<?php

    $get_in_touch_section = get_field('get_in_touch_section');
    $get_in_touch_heading = $get_in_touch_section ['get_in_touch_heading'];
    $get_in_touch__description = $get_in_touch_section ['get_in_touch__description'];
    $get_in_touch_button = $get_in_touch_section ['get_in_touch_button'];
    
?>  
    <section class="get-in-touch">
        <div class="container">
          
        </div>
    </section>


<?php get_footer(); ?>