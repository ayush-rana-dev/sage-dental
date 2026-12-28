<?php 
/**
Template Name: sagecare savings
**/
get_header();
?>

<?php 
  $open_up_section = get_field('open_up_section');
  $banner_image = $open_up_section['banner_image'];
  $logo_text_right_side = $open_up_section['logo_text_right_side'];
  $sage_care_logo = $open_up_section['sage_care_logo'];
  $open_up__heading = $open_up_section['open_up__heading'];
  $open_up_description = $open_up_section['open_up_description'];
  $open_up__cta_button = $open_up_section['open_up__cta_button'];
?>


	  <section class="inner-banner-main desktop-banner" <?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
		<div class="container_main">
		  <div class="wrapper">
			  	   <?php if(!empty($sage_care_logo['url'])): ?>
				<img src="<?php echo $sage_care_logo['url']; ?>" alt="" aria-hidden="true"
				  class="img-fluid" />
				   <?php endif; ?>
				    <?php if(!empty($open_up__heading)): ?>
				<h1><?php echo $open_up__heading; ?></h1>
				 <?php endif; ?>
				  <?php if(!empty($open_up_description)): ?>
				<p class="small-p">
				  <?php echo $open_up_description; ?>
				</p>
				 <?php endif; ?>
				   <?php if(!empty($open_up__cta_button['url']) && !empty($open_up__cta_button['title'])) : ?>
				   
				   <div class="btn-wpper">
				<a href="<?php echo $open_up__cta_button['url']; ?>" class="animate-btn-main" aria-label="<?php echo esc_attr($open_up__cta_button['title']); ?>">
				 <span class="text"> <?php echo $open_up__cta_button['title']; ?> </span>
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
	  
	  <section class="inner-banner-main mobile-banner" <?php if(!empty($banner_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($banner_image['url']); ?>');"
<?php } ?>>
		<div class="container_main">
		  <div class="wrapper">
			  	   <?php if(!empty($sage_care_logo['url'])): ?>
				<img src="<?php echo $sage_care_logo['url']; ?>" alt="" aria-hidden="true"
				  class="img-fluid" />
				   <?php endif; ?>
				  <?php if(!empty($open_up_description)): ?>
				<p class="small-p">
				  <?php echo $open_up_description; ?>
				</p>
				 <?php endif; ?>
				   <?php if(!empty($open_up__cta_button['url']) && !empty($open_up__cta_button['title'])) : ?>
				   
				   <div class="btn-wpper">
				<a href="<?php echo $open_up__cta_button['url']; ?>" class="animate-btn-main" aria-label="<?php echo esc_attr($open_up__cta_button['title']); ?>">
				 <span class="text"> <?php echo $open_up__cta_button['title']; ?> </span>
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
  $ready_to_save_section = get_field('ready_to_save_section');
  $ready_to_save_heading = $ready_to_save_section['ready_to_save_heading'];
  $ready_to_save_description = $ready_to_save_section['ready_to_save_description'];
  $ready_to_save_button = $ready_to_save_section['ready_to_save_button'];

?>

	  <section class="ready-to-save padding-50">
		<div class="container">
			<?php if(!empty($ready_to_save_heading)): ?>
		  <h2 class="h2"><?php echo $ready_to_save_heading; ?></h2>
		   <?php endif; ?>
		   <?php if(!empty($ready_to_save_description)): ?>
		  <p class="small-p">
			<?php echo $ready_to_save_description; ?>
		  </p>
		   <?php endif; ?>

		     <?php if(!empty($ready_to_save_button['url']) && !empty($ready_to_save_button['title'])) : ?>
		 <div class="btn-wpper mt-4">
				<a href="<?php echo $open_up__cta_button['url']; ?>" class="animate-btn-main" aria-label="Join Today, Save Today">
				 <span class="text"> <?php echo $open_up__cta_button['title']; ?> </span>
				 <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
				</a>
				 </div>
		    <?php endif; ?>
		</div>
	  </section>
	  
	  
	  
	  

    <?php 
  $general_dentistry_savings_section = get_field('general_dentistry_savings_section');
  $general_dentistry_savings_heading = $general_dentistry_savings_section['general_dentistry_savings_heading'];
  $general_dentistry_savings_sub_left_heading = $general_dentistry_savings_section['general_dentistry_savings_sub_left_heading'];
  $general_dentistry_savings_right_sub_headng = $general_dentistry_savings_section['general_dentistry_savings_right_sub_headng'];
  $general_dentistry_savings_right_left_content = $general_dentistry_savings_section['general_dentistry_savings_right_left_content'];
  $second_general_dentistry_savings_right = $general_dentistry_savings_section['second_general_dentistry_savings_right'];
  $second_general_dentistry_savings_left = $general_dentistry_savings_section['second_general_dentistry_savings_left'];
  $second_general_dentistry_savings_right_left_content = $general_dentistry_savings_section['second_general_dentistry_savings_right_left_content'];

?>

	  <section class="saving-table general-dentistry-savings">
		<div class="container">
			  <?php if(!empty($general_dentistry_savings_heading)): ?>
		  <h2 class="h2" id="general-dentistry-savings-heading"><?php echo $general_dentistry_savings_heading; ?></h2>
		      <?php endif; ?>
		  <div class="table-responsive">
			<table class="table table-bordered" style="width:100%; border-collapse: collapse;" aria-label="<?php echo esc_attr(trim(wp_strip_all_tags((string) (!empty($general_dentistry_savings_heading) ? $general_dentistry_savings_heading : 'General Dentistry Savings') . ' - ' . (!empty($general_dentistry_savings_sub_left_heading) ? $general_dentistry_savings_sub_left_heading : 'General Dentistry')))); ?>">

			  <thead>
				<tr>
				 <?php if(!empty($general_dentistry_savings_sub_left_heading)): ?>
				  <th scope="col" style="width:70%;"><?php echo $general_dentistry_savings_sub_left_heading; ?></th>
				    <?php endif; ?>
	 			    <?php if(!empty($general_dentistry_savings_right_sub_headng)): ?>
				  <th scope="col" style="width:30%;"><?php echo $general_dentistry_savings_right_sub_headng; ?></th>
				   <?php endif; ?>
				</tr>
			  </thead>
			  <tbody>

    <?php if($general_dentistry_savings_right_left_content){ 
	foreach($general_dentistry_savings_right_left_content as $value){ ?>
				<tr>
				  <td style="width:70%;"><?php echo $value['general_dentistry']; ?></td>
				  <td style="width:30%;"><?php echo $value['member_savings']; ?></td>
				</tr>
						<?php }	
	  } ?>
				
			  </tbody>
			</table>

		  </div>

<div class="table-responsive">
			<table class="table table-bordered" style="width:100%; border-collapse: collapse;" aria-label="<?php echo esc_attr(trim(wp_strip_all_tags((string) (!empty($general_dentistry_savings_heading) ? $general_dentistry_savings_heading : 'General Dentistry Savings') . ' - ' . (!empty($second_general_dentistry_savings_left) ? $second_general_dentistry_savings_left : 'Hygiene')))); ?>">
			  <thead>
				<tr>
				<?php if(!empty($second_general_dentistry_savings_left)): ?>
				  <th scope="col" style="width:70%;"><?php echo $second_general_dentistry_savings_left; ?></th>
				    <?php endif; ?>
				    <?php if(!empty($second_general_dentistry_savings_right)): ?>
				  <th scope="col" style="width:30%;"><?php echo $second_general_dentistry_savings_right; ?></th>
				     <?php endif; ?>
				</tr>
			  </thead>
			  <tbody>
			  	 <?php if($second_general_dentistry_savings_right_left_content){ 
	foreach($second_general_dentistry_savings_right_left_content as $value){ ?>
				<tr>
				  <td style="width:70%;"><?php echo $value['hygiene']; ?></td>
				  <td style="width:30%;"><?php echo $value['member_savings']; ?></td>
				</tr>
				<?php }	
	  } ?>
			  </tbody>
			</table>

		  </div>
		</div>
	  </section>

<?php 
  $orthodontic_savings_section = get_field('orthodontic_savings_section');
  $orthodontic_savings_heading = $orthodontic_savings_section['orthodontic_savings_heading'];
  $orthodontic_savings_description = $orthodontic_savings_section['orthodontic_savings_description'];
  $orthodontic_savings_sub_heading_left = $orthodontic_savings_section['orthodontic_savings_sub_heading_left'];
  $orthodontic_savings_sub_heading_right_ = $orthodontic_savings_section['orthodontic_savings_sub_heading_right_'];
  $orthodontic_savings_sub_heading_content = $orthodontic_savings_section['orthodontic_savings_sub_heading_content'];


?>
	  <section class="saving-table orthodontic-savings">
		<div class="container">
			  <?php if(!empty($orthodontic_savings_heading)): ?>
		  <h2 class="h2" id="orthodontic-savings-heading"><?php echo $orthodontic_savings_heading; ?></h2>
		  <?php endif; ?>
		    <?php if(!empty($orthodontic_savings_description)): ?>
		  <p class="small-p" id="orthodontic-savings-description">
			<?php echo $orthodontic_savings_description; ?>
		  </p>
		    <?php endif; ?>
		  <div class="table-responsive">
			<table class="table table-bordered" style="width:100%; border-collapse: collapse;"<?php if(!empty($orthodontic_savings_heading)): ?> aria-labelledby="orthodontic-savings-heading"<?php else: ?> aria-label="Orthodontic Savings"<?php endif; ?><?php if(!empty($orthodontic_savings_description)): ?> aria-describedby="orthodontic-savings-description"<?php endif; ?>>
			  <thead>
				<tr>
				<?php if(!empty($orthodontic_savings_sub_heading_left)): ?>
				  <th scope="col" style="width:50%;"><?php echo $orthodontic_savings_sub_heading_left; ?></th>
				      <?php endif; ?>
				  <?php if(!empty($orthodontic_savings_sub_heading_right_)): ?>
				  <th scope="col" style="width:50%;"><?php echo $orthodontic_savings_sub_heading_right_; ?></th>
				      <?php endif; ?>
				</tr>
			  </thead>
			  <tbody>

			  	 <?php if($orthodontic_savings_sub_heading_content){ 
	foreach($orthodontic_savings_sub_heading_content as $value){ ?>
				<tr>
				  <td style="width:50%;"><?php echo $value['specialty_procedures']; ?></td>
				  <td style="width:50%;"><?php echo $value['member_savings']; ?></td>
				</tr>
						<?php }	
	  } ?>
			 </tbody>
			</table>

		  </div>
		</div>
	  </section>
	  
<?php 
  $disclaimer_section = get_field('disclaimer_section');
  $disclaimer_heading = $disclaimer_section['disclaimer_heading'];
  $disclaimer_description = $disclaimer_section['disclaimer_description'];
  $disclaimer_left_button = $disclaimer_section['disclaimer_left_button'];
  $disclaimer_right_button = $disclaimer_section['disclaimer_right_button'];
?>
	  
  <section class="disclimer-saving">
		<div class="container">
			<?php if(!empty($disclaimer_heading)): ?>
		  <h2 class="h2"><?php echo $disclaimer_heading; ?></h2>
		  <?php endif; ?>
		  <?php if(!empty($disclaimer_description)): ?>
		  <p class="small-p">
			<?php echo $disclaimer_description; ?>
		  </p>
		   <?php endif; ?>
		  <div class="btn-flex">

 <?php if(!empty($disclaimer_left_button['url']) && !empty($disclaimer_left_button['title'])) : ?>
 <div class="btn-wpper"> 
			<a href="<?php echo $disclaimer_left_button['url']; ?>" class="animate-btn-main" aria-label="<?php echo esc_attr($disclaimer_left_button['title']); ?>">
			<span class="text"> <?php echo $disclaimer_left_button['title']; ?> </span>
			  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
			</a>
			</div>
			  <?php endif; ?>

			  <?php if(!empty($disclaimer_right_button['url']) && !empty($disclaimer_right_button['title'])) : ?>
			  
			   <div class="btn-wpper"> 
			<a href="<?php echo $disclaimer_right_button['url']; ?>"
			  class="animate-btn-main" target="_blank" aria-label="<?php echo esc_attr($disclaimer_right_button['title']); ?>">
			<span class="text"> <?php echo $disclaimer_right_button['title']; ?> </span>
			  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 464 599.96" fill="currentColor" aria-hidden="true" focusable="false"> 
				<path class="cls-1" d="M752.07,625H502.18a11,11,0,1,0,0,22H752.07a11,11,0,1,0,0-22Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1" d="M752.07,561H502.18a11.5,11.5,0,0,0,0,23H752.07a11.5,11.5,0,0,0,0-23Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M427.28,413.1c-2,0-4.28.06-5.28.16v19.88a25.15,25.15,0,0,0,4.46.35c14,0,15.6-5.68,15.6-10.63C442.06,419.94,442.2,413.1,427.28,413.1Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M491.11,413.1c-2.09,0-5.11.19-9.11.56v47.57c4,.13,5.16.19,8.37.19,8.28,0,13.92-2.78,17.56-8.49,2.75-4.38,4.23-10.13,4.23-17.07C512.16,420.33,505.53,413.1,491.11,413.1Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M622,396.8A27.8,27.8,0,0,0,594.2,369H395.8A27.8,27.8,0,0,0,368,396.8v80.4A27.8,27.8,0,0,0,395.8,505H594.2A27.8,27.8,0,0,0,622,477.2Zm-172.95,45c-6.1,4.67-13.94,7-23.69,7a32.33,32.33,0,0,1-3.36-.11V477H405V400.07l2.9-.51a118.85,118.85,0,0,1,19.28-1.82c9.48,0,17.06,2.23,22.63,6.63a22.05,22.05,0,0,1,8.84,18A23.34,23.34,0,0,1,449.05,441.82Zm71.54,21.91c-7,8.67-17.6,13.06-31.81,13.06-4.19,0-10.63-.49-20-1.5l-2.76-.36V400.05l2.73-.37c11.49-1.31,18.42-1.94,22.53-1.94,13.12,0,23.19,4.09,29.71,12.15,5.25,6.46,8,15.2,8,26C529,447.31,526.22,456.68,520.59,463.73ZM586,414H553v14h31v17H553v32H535V398h51Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M650,300v0H450.46C435,300,423,312.88,423,328.31V356h23V341.63c0-10.24,7.54-18.63,17.78-18.63H650V454a27.92,27.92,0,0,0,27.71,28H809V804.35A18.86,18.86,0,0,1,790.2,823H706.91a29.11,29.11,0,0,1-2.12,3L690,845H803.52c15.42,0,28.48-11.9,28.48-27.33V481.94Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M547.59,823H463.78c-10.24,0-17.78-8.41-17.78-18.65V519H423V817.67A27,27,0,0,0,450.46,845H564.52l-14.8-18.93A29.1,29.1,0,0,1,547.59,823Z"
				  transform="translate(-368 -300)"></path>
				<path class="cls-1"
				  d="M688.12,806H658V704.21c0-6.84-5.31-13.21-12.15-13.21H608.67c-6.84,0-12.67,6.37-12.67,13.21V806H566.4c-6,0-9.4,7.08-5.87,11.67l60.86,79.38a7.5,7.5,0,0,0,11.74.15L694,817.59C697.52,813,694.08,806,688.12,806Z"
				  transform="translate(-368 -300)"></path>
			  </svg>
			</a>
			
			</div>
			  <?php endif; ?>
		  </div>
		</div>
	  </section>
<?php

get_footer();

?>