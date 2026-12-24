<?php
/**
 Template Name: Transitions
 **/
 get_header();
?>

<?php

    $banner_section = get_field('banner_section');
    $banner_heading = $banner_section ['banner_heading'];
    $banner_description = $banner_section ['banner_description'];
    $banner_cta_button = $banner_section ['banner_cta_button'];
    $banner_image = $banner_section ['banner_image'];
?>


<div class="main-wrapper">

    <section class="selling-your-dental">
        <div class="container">
            <div class="row gy-lg-0 gy-5 align-items-end">
                <div class="col-lg-6">
                    <div class="selling-your-dental-left">
                        <?php if(!empty($banner_heading)): ?>
                        <h2><?php echo $banner_heading; ?></h2>
						  <?php endif; ?>
						<?php if(!empty($banner_description)): ?>
                        <p>
                           <?php echo $banner_description; ?>
                        </p>
                        <?php endif; ?>
                        <?php if(!empty($banner_cta_button['url']) && !empty($banner_cta_button['title'])) : ?>
                        <div class="row">
                        <a href="<?php echo $banner_cta_button['url']; ?>"
                            class="site-btn fill-btn left" aria-label="<?php echo $banner_cta_button['title']; ?>"><?php echo $banner_cta_button['title']; ?></a>
                        <?php endif; ?>
                    </div>
                </div>
                </div>
                


                <div class="col-lg-6">
                    <?php if(!empty($banner_image['url'])): ?>
                    <img src="<?php echo $banner_image['url']; ?>" class="img-fluid" alt="Sage Benefits Banner" aria-hidden="true">
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php

$video_section = get_field('video_section');
$video = $video_section['video'];

 ?>

<section class=" video-sec">
    <div class="container">
      <?php if (!empty($video)): ?>
            <iframe class="elementor-video-iframe" allowfullscreen="" allow="clipboard-write" title="vimeo Video Player"
            src="<?php echo $video; ?>"></iframe>
            <?php endif; ?>
    </div>
    </section>

	


<?php

    $focus_on_section = get_field('focus_on_section');
    $focus_on_heading = $focus_on_section ['focus_on_heading'];
    $focus_on_description = $focus_on_section ['focus_on_description'];
    $focus_on_keep_things = $focus_on_section ['focus_on_keep_things'];
    $keep_things_heading = $focus_on_keep_things ['keep_things_heading'];
    $keep_things_description = $focus_on_keep_things ['keep_things_description'];
    $keep_things_image = $focus_on_keep_things ['keep_things_image'];$focus_on_we_support = $focus_on_section ['focus_on_we_support'];
    $we_support_heading = $focus_on_we_support ['we_support_heading'];
    $we_support_description = $focus_on_we_support ['we_support_description'];
    $we_support_images = $focus_on_we_support ['we_support_images'];
	$focus_we_never_stop = $focus_on_section ['focus_we_never_stop'];
    $we_never_stop_heading = $focus_we_never_stop ['we_never_stop_heading'];
    $we_never_stop_description = $focus_we_never_stop ['we_never_stop_description'];
	$we_never_stop_image = $focus_we_never_stop ['we_never_stop_image'];
		
	$foces__dreamed_heading = $focus_on_section ['foces__dreamed_heading'];
    $dreamed__button = $focus_on_section ['dreamed__button'];
	
	$focus_we_prioritize = $focus_on_section ['focus_we_prioritize'];
    $we_prioritize_heading = $focus_we_prioritize ['we_prioritize_heading'];
    $we_prioritize_description = $focus_we_prioritize ['we_prioritize_description'];
	$image = $focus_we_prioritize ['image'];
     ?>

<section class="focus-sec qssdsd ">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
<?php if(!empty($focus_on_heading)): ?>
  <h3 class="font-45 "><?php echo $focus_on_heading; ?></h3>
 <?php endif; ?>
 <?php if(!empty($focus_on_description)): ?>
 <p>
<?php echo $focus_on_description; ?>
        </p>
        <?php endif; ?>
      </div>

   <div class="row focus-sec-row gy-md-0 gy-3 align-items-center">
  <div class="col-md-6">
  <div class="focus-sec-img text-center">
<?php if(!empty($keep_things_image['url'])): ?>
            <img
              src="<?php echo $keep_things_image['url']; ?>"
              class="img-fluid"
              alt="<?php echo $keep_things_heading; ?>"
              aria-hidden="true"
            />
              <?php endif; ?>
          </div>
        </div>
         <div class="col-md-6">
          <div class="focus-sec-content">
             <?php if(!empty($keep_things_heading)): ?>
              <h4 class="font-45"><?php echo $keep_things_heading; ?></h4>
                <?php endif; ?>

                <?php if(!empty($keep_things_description)): ?>
            <p>
             <?php echo $keep_things_description; ?>
            </p>
              <?php endif; ?>
          </div>
          </div>
        </div>
      </div>

      <div class="row focus-sec-row gy-md-0 gy-3 align-items-center">
        <div class="col-md-6">
          <div class="focus-sec-content">
			<?php if(!empty($we_support_heading)): ?>
            <h4 class="font-45"><?php echo $we_support_heading; ?></h4>
			  <?php endif; ?>
			    <?php if(!empty($we_support_description)): ?>
            <p>
             <?php echo $we_support_description; ?>
            </p>
			  <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="focus-sec-img text-center">
			 <?php if(!empty($keep_things_image['url'])): ?>
              <img src="<?php echo $keep_things_image['url']; ?>" class="img-fluid" alt="Sage Dental Image" aria-hidden="true" />
              <?php endif; ?>
          </div>
        </div>
      </div>

	
      <div class="row focus-sec-row gy-md-0 gy-3 align-items-center">
        <div class="col-md-6">
          <div class="focus-sec-img text-center">
			  		<?php if(!empty($we_never_stop_image['url'])): ?>
            <img src="<?php echo $we_never_stop_image['url']; ?>" class="img-fluid" alt="<?php echo $we_never_stop_heading; ?>" aria-hidden="true" />
                 <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="focus-sec-content">
			  <?php if(!empty($we_never_stop_heading)): ?>
            <h4 class="font-45"><?php echo $we_never_stop_heading; ?></h4>
			     <?php endif; ?>
			 <?php if(!empty($we_never_stop_description)): ?>
            <p>
             <?php echo $we_never_stop_description; ?>
            </p>
			   <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="row focus-sec-row gy-md-0 gy-3 align-items-center">
        <div class="col-md-6">
          <div class="focus-sec-content">
			   <?php if(!empty($we_prioritize_heading)): ?>
            <h4 class="font-45"><?php echo $we_prioritize_heading; ?></h4>
			  		   <?php endif; ?>
			   <?php if(!empty($we_prioritize_description)): ?>
            <p>
             <?php echo $we_prioritize_description; ?>
            </p>
			  <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="focus-sec-img text-center">
			  
		
			   <?php if(!empty($image['url'])): ?>
            <img
              src="<?php echo $image['url']; ?>"
              class="img-fluid"
              alt="<?php echo $we_prioritize_heading; ?>"
              aria-hidden="true"
            />
			    <?php endif; ?>
          </div>
        </div>
      </div>
    
	  			
    <div class="focus-sec-content-bottom">
		  <?php if(!empty($foces__dreamed_heading)): ?>
        <p><?php echo $foces__dreamed_heading; ?>
	 <?php endif; ?>
        </p>
	
		 <?php if(!empty($dreamed__button['url']) && !empty($dreamed__button['title'])) : ?>
        <a href="<?php echo $dreamed__button['url']; ?>" aria-label="<?php echo $dreamed__button['title']; ?>"><?php echo $dreamed__button['title']; ?></a>
		 <?php endif; ?>
    </div>
  </div>
</section>
	
	<?php
	
	$fastest_growing_section = get_field('fastest_growing_section');
    $fastest_growing_heading = $fastest_growing_section ['fastest_growing_heading'];
    $fastest_growing_discription = $fastest_growing_section ['fastest_growing_discription'];
    $fastest_growing_image = $fastest_growing_section ['fastest_growing_image'];
	
	?>
	
<section class="fastest-growing padding-100">
  <div class="container">
    <div class="row align-items-center gy-5 gy-md-0">
      <div class="col-md-6">
        <div class="fastest-growing-left">
		<?php if(!empty($fastest_growing_heading)): ?>
          <h3 class="font-45 pe-md-3 mb-20">
			  <?php echo $fastest_growing_heading; ?>
          
          </h3>
			 <?php endif; ?>
			<?php if(!empty($fastest_growing_discription)): ?>
          <p>
           <?php echo $fastest_growing_discription; ?>
          </p>
				 <?php endif; ?>
        </div>
      </div>
      <div class="col-md-6">
		 
		  <?php if(!empty($fastest_growing_image['url'])): ?>
        <img
          src="<?php echo $fastest_growing_image['url']; ?>"
          alt="<?php echo $fastest_growing_heading; ?>"
          class="img-fluid"
          aria-hidden="true"
        />
		         <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php
	
	$complimentary_practice = get_field('complimentary_practice');
    $complimentary_practice_image = $complimentary_practice ['complimentary_practice_image'];
    $complimentary_practice_heading = $complimentary_practice ['complimentary_practice_heading'];
    $complimentary_practice_button = $complimentary_practice ['complimentary_practice_button'];
	
	?>
	
<section class="complimentary-sec">
    <div class="container">
		<?php if(!empty($complimentary_practice_image['url'])): ?>
        <img src="<?php echo $complimentary_practice_image['url']; ?>" class="w-100 img-fluid" alt="imgs" aria-hidden="true">
		<?php endif; ?>
        <div class="focus-sec-content-bottom">
			<?php if(!empty($complimentary_practice_heading)): ?>
        <p> <?php echo $complimentary_practice_heading; ?></p>
				<?php endif; ?>
			 <?php if(!empty($complimentary_practice_button['url']) && !empty($complimentary_practice_button['title'])) : ?>
         <a href="<?php echo $complimentary_practice_button['url']; ?>" aria-label="<?php echo $complimentary_practice_button['title']; ?>"><?php echo $complimentary_practice_button['title']; ?></a>
			<?php endif; ?>
    </div>
    </div>
</section>
	
	<?php
	
	$benefits_of_the_sage = get_field('benefits_of_the_sage');
    $benefits_of_the_sage_heading = $benefits_of_the_sage ['benefits_of_the_sage_heading'];
	$benefits_of_the_sage_description = $benefits_of_the_sage ['benefits_of_the_sage_description'];
    $benefits_of_the_sage_image = $benefits_of_the_sage ['benefits_of_the_sage_image'];
	
	?>
<section class="explore-benefits-of-position padding-100">
  <div class="container">
	  <?php if(!empty($benefits_of_the_sage_heading)): ?>
    <h3 class="font-45 mb-20"><?php echo $benefits_of_the_sage_heading; ?></h3>
	  	<?php endif; ?>
    <p class="sub-heading">
	<?php if(!empty($benefits_of_the_sage_description)): ?>
     <?php echo $benefits_of_the_sage_description; ?>
    </p>
	<?php endif; ?>
    <div class="row explore-benefits-of-position-row gy-5 gy-md-0">
	
	  <?php if($benefits_of_the_sage_image){ 
	  	foreach($benefits_of_the_sage_image as $value){ ?>
			 <div class="col-6 col-md-4 col-lg-3">
				<div class="explore-benefits-box">
				  <img
					src="<?php echo $value['benefits_of_the_sage_images']['url']; ?>"
					alt="Sage Benefits of the Sage"
					aria-hidden="true"
					class="img-fluid"
				  />
				  <p><?php echo $value['benefits_of_the_sage_text']; ?></p>
				</div>
			  </div>
		<?php }	
	  } ?> 	
    </div>
  </div>
</section>
<section id="contact" class="form-sec">
  <div class="container">
  <div class="form-sec-wrap">
      <h2>Interested in working with us?</h2>
      <h3>Let's get started.</h3>
<?php echo do_shortcode('[gravityform id="1" title="false"]'); ?>

  </div>
  </div>
</section>

  </div>
<?php get_footer(); ?>
