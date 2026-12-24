<?php 
/**
 Template Name: New Patient Package Plus
 **/
 
 get_header();
?>

<div class="main-wrapper">

  <?php 
		    $banner_section = get_field('banner_section');
		    $banner_image = $banner_section['banner_image'];
		    $banner_button = $banner_section['banner_button'];
		    ?>
		    <?php if(!empty($banner_image['url'])): ?>
	<section class="patient-bg-banner" style="background-image: url(<?php echo $banner_image['url'] ?>)">
		<div class="container">
		  
			<div class="row">
				<div class="banner-bottom-btn">
				  <?php if ( !empty($banner_button['url']) && !empty($banner_button['title']) ) : ?>
				  <a href="<?php echo $banner_button['url']; ?>" 
   class="site-btn fill-btn" 
   aria-label="<?php echo $banner_button['title']; ?>">
   <?php echo $banner_button['title']; ?>
</a>
				
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<section class="about-choose-sec patient-title-sec">
    <div class="container">
        <?php
        $service_group = get_field('service_group');
        $service_text = $service_group['service_text'];
        $service_title = $service_group['service_title'];
        $service_btn = $service_group['service_btn'];
        ?>
      <div class="row">
           <?php if( $service_text ): ?>
        <span class="subtile-text-small"><?php echo $service_text; ?></span>
        <?php endif; ?>
         <?php if( $service_title ): ?>
        <h2 class="three-six">
          <?php echo $service_title; ?>
        </h2>
        <?php endif; ?>
        <?php if ( !empty($service_btn['url']) && !empty($service_btn['title']) ) : ?>
		   <a class="site-btn fill-btn" href="<?php echo $service_btn['url']; ?>"><?php echo $service_btn['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
                <g>
                  <g>
                    <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
                  </g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg></a>
                  <?php endif; ?>
      </div>
    </div>
  </section>
	<section class="grid-common-sec about-no-inusrances plus-no-inusrances">
    <div class="container">
         <?php
        $no_insurance = get_field('no_insurance_fields');
        $no_insurance_img = $no_insurance['no_insurance_img'];
        $no_insurance_text = $no_insurance['no_insurance_text'];
        $no_insurance_content_one = $no_insurance['no_insurance_content_one'];
        $no_insurance_second_content = $no_insurance['no_insurance_second_content'];
        $no_insurance_button = $no_insurance['no_insurance_button'];
        $no_insurance_image = $no_insurance['no_insurance_image'];
        
        ?>

      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="gird-cmn-left">
              <?php if( $no_insurance_img['url'] ): ?>
			<img src="<?php echo $no_insurance_img['url']; ?>" alt="">
			<?php endif; ?>
			<?php if( $no_insurance_text ): ?>
            <h2>
             <?php echo $no_insurance_text; ?>
            </h2>
            <?php endif; ?>
            <?php if( $no_insurance_content_one ): ?>
            <p>
              <?php echo $no_insurance_content_one; ?>
            </p>
            <?php endif; ?>
            <?php if( $no_insurance_second_content ): ?>
            <p>
             <?php echo $no_insurance_second_content; ?>
            </p>
            <?php endif; ?>
            <?php if ( !empty($no_insurance_button['url']) && !empty($no_insurance_button['title']) ) : ?>
            <a class="site-btn fill-btn" href="<?php echo $no_insurance_button['url']; ?>">Learn More<svg class="<?php echo $no_insurance_button['title']; ?>" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
                <g>
                  <g>
                    <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
                  </g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg></a>
                  <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="gird-cmn-right">
            
            <img class="w-100" src="<?php echo $no_insurance_image['url']; ?>" alt="">
            </div>
          </div>
        </div>
      </div>
  </section>
  <section class="common-sec plus-credit-sec">
			<div class="container">
			    <?php
        $finansing = get_field('finansing_');
        $financing_image = $finansing['financing_image'];
        $financing_text = $finansing['financing_text'];
        $financing_heading = $finansing['financing_heading'];
        $financing_content = $finansing['financing_content'];
        $financing_button = $finansing['financing_button'];
        ?>
				<div class="row align-items-center">
					<div class="col-md-6">
						<div class="gird-cmn-right">	
						 <?php if( $financing_image['url'] ): ?>
							<img class="w-100" src="<?php echo $financing_image['url']; ?>" alt=""> 
							<?php endif; ?>
						</div>
					</div>
					<div class="col-md-6">
						<div class="gird-cmn-left">	
						 <?php if( $financing_text ): ?>
							<span class="subtile-text"><?php echo $financing_text; ?></span>
							<?php endif; ?>
							<?php if( $financing_heading ): ?>
							<h2><?php echo $financing_heading; ?></h2>
							<?php endif; ?>
							<?php if( $financing_content ): ?>
							<p><?php echo $financing_content; ?></p>
							<?php endif; ?>
							<?php if ( !empty($financing_button['url']) && !empty($financing_button['title']) ) : ?>
							<a class="site-btn fill-btn" href="<?php echo $financing_button['url']; ?>"><?php echo $financing_button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
                <g>
                  <g>
                    <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
                  </g>
                </g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg></a>
                <?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
	<section class="dental-insurances-sec">
		<div class="container">
		    <?php 
		    $most_insurances_accepted = get_field('most_insurances_accepted_');
		     $most_insurances_accepted_text = $most_insurances_accepted['most_insurances_accepted_text'];
        $most_insurances_accepted_heading = $most_insurances_accepted['most_insurances_accepted_heading'];
        $insurances_button = $most_insurances_accepted['insurances_button'];
        
			?>
			<div class="row">
				<div class="col-md-8">
					<div class="insurances-inner-inner">
						<div class="global-title-sec">
						    <?php if( $most_insurances_accepted_text ): ?>
							<span class="subtile-text-small"><?php echo $most_insurances_accepted_text; ?></span>
							<?php endif; ?>
							<?php if( $most_insurances_accepted_heading ): ?>
							<h2 class="three-six"><?php echo $most_insurances_accepted_heading; ?></h2>
							<?php endif; ?>
						</div>
						<div class="row logo-grid-global">
						     <?php
          if ($most_insurances_accepted && !empty($most_insurances_accepted['most_insurances_accepted_repeater_image'])):
    foreach ($most_insurances_accepted['most_insurances_accepted_repeater_image'] as $most_insurances_item):
        $image_image = $most_insurances_item['image'] ?? '';
?>
							<div class="col-md-4">
								<div class="logo-img">
									<img src="<?php echo $image_image['url']; ?>" alt="">
								</div>
							</div>
							
							<?php 
							endforeach;
							endif;
							?>
							<!--<div class="col-md-4">-->
							<!--	<div class="logo-img">-->
							<!--		<img src="https://simpleseogroup.co/sage/wp-content/uploads/2025/10/coverage-logo-4.png.webp" alt="">-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="col-md-4">-->
							<!--	<div class="logo-img">-->
							<!--		<img src="https://simpleseogroup.co/sage/wp-content/uploads/2025/10/coverage-logo-3.png.webp" alt="">-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="col-md-4">-->
							<!--	<div class="logo-img">-->
							<!--		<img src="https://simpleseogroup.co/sage/wp-content/uploads/2025/10/coverage-logo-2.png.webp" alt="">-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="col-md-4">-->
							<!--	<div class="logo-img">-->
							<!--		<img src="https://simpleseogroup.co/sage/wp-content/uploads/2025/10/coverage-logo-1.png.webp" alt="">-->
							<!--	</div>-->
							<!--</div>-->
							<!--<div class="col-md-4">-->
							<!--	<div class="logo-img">-->
							<!--		<img src="https://simpleseogroup.co/sage/wp-content/uploads/2025/10/coverage-logo.png.webp" alt="">-->
							<!--	</div>-->
							<!--</div>-->
						</div>
						<?php if ( !empty($insurances_button['url']) && !empty($insurances_button['title']) ) : ?>
						<a class="site-btn fill-btn" href="<?php echo $insurances_button['url']; ?>"><?php echo $insurances_button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
							<g>
							  <g>
								<path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
							  </g>
							</g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g><g></g></svg></a>
							<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
</div>

<?php get_footer(); ?>