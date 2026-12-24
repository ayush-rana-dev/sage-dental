<?php
/**
 Template Name: Sedation
 **/
 get_header();
?>

	  
<?php $banner_section = get_field('banner_section');
$banner_preheading = $banner_section['banner_preheading'];	
$banner_heading = $banner_section['banner_heading'];	
$banner_content = $banner_section['banner_content'];	
$banner_button_link = $banner_section['banner_button_link'];	
$banner_image = $banner_section['banner_image'];	
?>	  
<section class="inner-banner-main desktop-banner" 
<?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
		  <?php if($banner_preheading){ ?> 
          	<h5><?php echo $banner_preheading; ?></h5>
		  <?php } ?>
		  <?php if($banner_heading){ ?>  	
            <h1><?php echo $banner_heading; ?></h1>
		  <?php } ?>
		  <?php if($banner_content){ ?> 
          	<p class="small-p"><?php echo $banner_content; ?></p>
		  <?php } ?>
		  <?php if($banner_button_link){ ?> 
		  <div class="btn-wpper">
          <a
            class="animate-btn-main left fit-content"
            href="<?php echo $banner_button_link['url']; ?>" aria-label="<?php echo $banner_heading; ?>" 
            >
              <span class="text">
              <?php echo $banner_button_link['title']; ?> </span>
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
<?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
		  <?php if($banner_preheading){ ?> 
          	<h5><?php echo $banner_preheading; ?></h5>
		  <?php } ?>
		  <?php if($banner_content){ ?> 
          	<p class="small-p"><?php echo $banner_content; ?></p>
		  <?php } ?>
		  <?php if($banner_button_link){ ?> 
		  <div class="btn-wpper">
          <a
            class="animate-btn-main left fit-content"
            href="<?php echo $banner_button_link['url']; ?>" aria-label="<?php echo $banner_heading; ?>" 
            >
              <span class="text">
              <?php echo $banner_button_link['title']; ?> </span>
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

	
<?php $what_sedation_section = get_field('what_sedation_section');
	$what_sedation_image = $what_sedation_section['what_sedation_image'];
	$what_sedation_heading = $what_sedation_section['what_sedation_heading'];
	$what_sedation_content = $what_sedation_section['what_sedation_content'];
	$what_sedation_button_link = $what_sedation_section['what_sedation_button_link'];
?>
<section class="sage-cta-section-main services-pages-new">
  <div class="container_main">
    <div class="inner_main">
      <div class="left">
          <div class="cta-content">
		  <?php if($what_sedation_heading){ ?> 	
          	<h2 class="h2"><?php echo $what_sedation_heading; ?></h2>
		  <?php } ?>
		  <?php if($what_sedation_content){ 
		    echo $what_sedation_content;
		  } ?>
		  <?php if($what_sedation_button_link){ ?> 
		  <div class="btn-wpper">
          <a
            class="animate-btn-main left fit-content"
            href="<?php echo $what_sedation_button_link['url']; ?>" aria-label="<?php echo $what_sedation_button_link['title']; ?>"
            > <span class="text"><?php echo $what_sedation_button_link['title']; ?> </span>
           <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
		  <?php } ?>
        </div>
      </div>
      </div>
      <div class="right">
        <div class="img_sec">
            <div class="cta-img img_one">
               <?php if($what_sedation_image){ ?> 
			<img
			  src="<?php echo $what_sedation_image['url']; ?>"
			  class="img-fluid "
			  alt="<?php echo $what_sedation_heading; ?>" aria-hidden="true"
			/>
		<?php } ?> 
            </div>
        </div>
    </div>
  </div>
</section>
	
<?php $sedation_option_section = get_field('sedation_option_section');
$sedation_option_preheading = $sedation_option_section['sedation_option_preheading'];	
$sedation_option_heading = $sedation_option_section['sedation_option_heading'];	
$sedation_option_content = $sedation_option_section['sedation_option_content'];	
$sedation_levels = $sedation_option_section['sedation_levels'];	
?>	
<section class="levels-of-sedation padding-100">
  <div class="container_main">
    <div class="">
	  <?php if($sedation_option_preheading){ ?> 
        <p class="text-uppercase"><?php echo $sedation_option_preheading; ?></p>
	  <?php } ?>

	  <?php if($sedation_option_heading){ ?> 
      	<h2 class="h2"><?php echo $sedation_option_heading; ?></h2>
 	  <?php } ?>

	  <?php if($sedation_option_content){ ?> 
      	<p><?php echo $sedation_option_content; ?></p>
	  <?php } ?>
<div class="offer_main">
	  <?php if($sedation_levels){
		foreach($sedation_levels as $value){ ?> 
		
		  <div class="row align-items-center gy-md-0 gy-4 levels-of-sedation-row">
			<div class="col-md-4">
			  <div class="levels-of-sedation-img">
				<img
				  src="<?php echo $value['sedation_levels_image']['url']; ?>"
				  class="img-fluid w-100"
				  alt="<?php echo $sedation_option_heading; ?>" aria-hidden="true"
				/>
			  </div>
			</div>
			<div class="col-md-8">
			  <div class="levels-of-sedation-content">
				<h2 class="h2"><?php echo $value['sedation_levels_heading']; ?></h2>
				<?php echo $value['sedation_levels_content']; ?>
			  </div>
			</div>
		  </div>
		  
		<?php }
	  } ?>
	  </div>
    </div>
  </div>
</section>

<?php $why_consider_section = get_field('why_consider_section');
	$why_consider_heading = $why_consider_section['why_consider_heading'];
	$why_consider_content = $why_consider_section['why_consider_content'];
	$why_consider_button_link = $why_consider_section['why_consider_button_link'];
	$why_consider_image = $why_consider_section['why_consider_image'];
?>
<section class="why-consider-sedation padding-100">
  <div class="container_main">
    <div class="row gy-5 gy-md-0">
      <div class="col-md-6">
        <div class="why-consider-sedation-left">
		  <?php if($why_consider_heading){ ?> 
          	<h2 class="font-45 mb-20"><?php echo $why_consider_heading; ?></h2>
		  <?php } ?>
		  <?php if($why_consider_content){
			echo $why_consider_content;
		  } ?>
		  <?php if($why_consider_button_link){ ?> 
		  <div class="btn-wpper">
          <a class="animate-btn-main left fit-content mt-4" href="<?php echo $why_consider_button_link['url']; ?>" aria-label="<?php echo $why_consider_button_link['title']; ?>"
            ><span class="text"> <?php echo $why_consider_button_link['title']; ?> </span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
          </div>
		  <?php } ?>
        </div>
      </div>
      <div class="col-md-6">
		<?php if($why_consider_image){ ?> 
			<img
			  src="<?php echo $why_consider_image['url']; ?>"
			  class="img-fluid"
			  alt="<?php echo $why_consider_heading; ?>" aria-hidden="true"
			/>
		<?php } ?>
      </div>
    </div>
  </div>
</section>

<?php $lets_see_section = get_field('lets_see_section');
	$lets_see_heading = $lets_see_section['lets_see_heading'];	
	$lets_see_content = $lets_see_section['lets_see_content'];	
	$lets_see_button_link = $lets_see_section['lets_see_button_link'];	
?>
<section class="sedation-is-right">
  <div class="container_main">
      <div class ="row">
    <div class="sedation-is-right-inner">
	  <?php if($lets_see_heading){ ?> 
      	<h3 class="font-45"><?php echo $lets_see_heading; ?></h3>
	  <?php } ?>

	  <?php if($lets_see_content){
		echo $lets_see_content;
	  } ?>

	  <?php if($lets_see_button_link){ ?> 
	  <div class="btn-wpper">
      <a class="animate-btn-main left fit-content" href="<?php echo $lets_see_button_link['url']; ?>" aria-label="<?php echo $lets_see_button_link['title']; ?>"
        > <span class="text"><?php echo $lets_see_button_link['title']; ?> </span>
        
      <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
      </div>
	  <?php } ?>
    </div>
    </div>
  </div>
</section>

<?php $book_appointment_section = get_field('book_appointment_section');
	$book_appointment_heading = $book_appointment_section['book_appointment_heading'];
	$book_appointment_content = $book_appointment_section['book_appointment_content'];
	$book_appointment_image = $book_appointment_section['book_appointment_image'];
?>
<section class="sedation-appointment padding-100">
  <div class="container_main">
    <div class="row align-items-center  gx-md-5">
      <div class="col-md-6">
		<?php if($book_appointment_heading){ ?> 
          <h2 class="font-45 mb-20"><?php echo $book_appointment_heading; ?></h2>
		<?php } ?>
		
		<?php if($book_appointment_content){ ?> 
          <p><?php echo $book_appointment_content; ?></p>
		<?php } ?>
      </div>
      <div class="col-md-6">
		<?php if($book_appointment_image){ ?> 
			<img
			  src="<?php echo $book_appointment_image['url']; ?>"
			  alt="<?php echo $book_appointment_heading; ?>"
			  class="img-fluid" aria-hidden="true"
			/>
		<?php } ?>
      </div>
    </div>
  </div>
</section>


<?php 
$args = array(
    'post_type'      => 'locations',
    'post__in'       => array(14831, 23443), 
    'orderby'        => 'post__in',        
    'posts_per_page' => -1,               
);

$location_query = new WP_Query($args);
	
?>	
<section class="global-call-sec" id="locations">
  <div class="container_main">
      <h2 class="font-45">Locations
</h2>
    <div class="row">
      <div class="clinic-card-list">
		<?php if ($location_query->have_posts()) {
    		while ($location_query->have_posts()) { 
				$location_query->the_post();

				$address_1 = get_field('address_1');
				$city      = get_field('city');
				$state     = get_field('state');
				$zip       = get_field('zip');
				$phone = get_field('phone');

				if (preg_match('/^\d{10}$/', $phone)) {
					$formatted_phone = preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $phone);
				} else {
					$formatted_phone = $phone; 
				} ?>
		  		
		  
		  		<div class="clinic-card">
				  <div class="clinic-card-inner">
					<div class="view-location">
					  <a
						class="main-btn"
						href="<?php echo esc_url(get_permalink()); ?>" aria-label="Location"
						>View Location</a
					  >
					</div>
					<div class="address">
					  <p><strong><?php echo esc_html(get_the_title()); ?></strong></p>
					  <p><?php echo esc_html($address_1); ?></p>
					  <p><?php echo esc_html($city); ?>, <?php echo $state; ?> <?php echo $zip; ?></p>
					</div>
				  </div>

				  <div class="service-section">
					<p class="phone-number">
					  <b><a href="tel:<?php echo $formatted_phone; ?>" aria-label="Phone Number"><?php echo $formatted_phone; ?></a></b>
					</p>

					<div class="disrance-number"></div>
					<a
					  class="book-now green-button main-btn"
					  href="<?php echo site_url(); ?>/book-an-appointment/"
					  data-office-key="<?php echo esc_attr(get_the_ID()); ?>"
					  aria-label="Book Now"
					  >Book Now</a
					>
				  </div>
				</div>
			<?php } 
			wp_reset_postdata();
		} ?>
      </div>
    </div>
  </div>
</section>


<?php get_footer(); ?>
