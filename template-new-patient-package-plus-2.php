<?php 
/**
 Template Name: New Patient Package Plus Two
 **/
 
 get_header();
?>


<?php

        $New_Patient_Package_banner_section = get_field('New_Patient_Package_banner_section');
        $left_side_image = $New_Patient_Package_banner_section ['left_side_image'];
        $right_side_image = $New_Patient_Package_banner_section ['right_side_image'];
        $heading = $New_Patient_Package_banner_section ['heading'];
        $text_1 = $New_Patient_Package_banner_section ['text_1'];
        $text_2 = $New_Patient_Package_banner_section ['text_2'];
        $text_3 = $New_Patient_Package_banner_section ['text_3'];
        $banner_cta_button = $New_Patient_Package_banner_section ['banner_cta_button'];
       
        

       ?> 

<div class="main-wrapper">
    <div class="plus-topbar"><h4>Real clean, real savings.</h4></div>
  <section class="patient-bg-banner-plus">
    <div class="container-fluid">
      <div class="row">
            <div class="col-md-3">
                <div class="plus-img firs">
					 <?php if(!empty($left_side_image['url'])): ?>
                    <img class="w-100" src="<?php echo $left_side_image['url']; ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
					  <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="plus-content">
						<?php if(!empty($heading)): ?>
                    <span class="subtile-text-small">  <?php echo $heading; ?></span>
					 <?php endif; ?>
                    <ul>
                        <li><div class="start-icon">
				        <svg aria-hidden="true" class="e-font-icon-svg e-fas-star" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path></svg></div><div class="latest-cont"><span><?php if(!empty($text_1)): ?><?php echo $text_1; ?> </span>  <?php endif; ?></div></li>
                        <li><div class="start-icon">
				        <svg aria-hidden="true" class="e-font-icon-svg e-fas-star" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path></svg></div><div class="latest-cont"><span><?php if(!empty($text_2)): ?><?php echo $text_2; ?> </span>  <?php endif; ?></div></li>
                        <li><div class="start-icon">
				        <svg aria-hidden="true" class="e-font-icon-svg e-fas-star" viewBox="0 0 576 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path></svg></div><div class="latest-cont"><span><?php if(!empty($text_3)): ?><?php echo $text_3; ?> </span>  <?php endif; ?></div></li>
                    </ul>
                    
                </div>
                <?php if(!empty($banner_cta_button['url']) && !empty($banner_cta_button['title'])) : ?>
                <a class="site-btn fill-btn left" href="<?php echo $banner_cta_button['url']; ?>" aria-label="<?php echo $banner_cta_button['title']; ?>"><?php echo $banner_cta_button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
            <g>
              <g>
                <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
              </g>
            </g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g></svg></a>
            <?php endif; ?>
                
            </div>
            <div class="col-md-3">
                <div class="plus-img sec">
					  <?php if(!empty($right_side_image['url'])): ?>
                    <img class="w-100" src="<?php echo $right_side_image['url']; ?>" alt="<?php echo $heading; ?>" aria-label="true">
					         <?php endif; ?>
                </div>
            </div>
            
      </div>
    </div>
  </section>
	
	<?php

        $service_section = get_field('service_section');
        $heading_service = $service_section ['heading'];
        $button = $service_section ['button'];
        $sub_heading = $service_section ['sub_heading'];
      ?>  
  <section class="about-choose-sec patient-title-sec">
    <div class="container">
      <div class="row">
		  <?php if(!empty($heading_service)): ?>
        <span class="subtile-text-small"> <?php echo $heading_service; ?></span>
		   <?php endif; ?>
		  <?php if(!empty($sub_heading)): ?>
        <h4 class="four-five">
         <?php echo $sub_heading; ?>
        </h4>
		   <?php endif; ?>
		  <?php if(!empty($button['url']) && !empty($button['title'])) : ?>
        <a class="site-btn fill-btn" href="<?php echo $button['url']; ?>" aria-label="<?php echo $button['title']; ?>"><?php echo $button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg"  aria-hidden="true" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
            <g>
              <g>
                <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
              </g>
            </g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g>
            <g></g></svg></a>
		     <?php endif; ?>
      </div>
    </div>
  </section>
	
<?php

        $no_insurance_section = get_field('no_insurance_section');
        $no_insurance_heading = $no_insurance_section ['no_insurance_heading'];
        $no_insurance_sub_heading = $no_insurance_section ['no_insurance_sub_heading'];
        $no_insurance_description = $no_insurance_section ['no_insurance_description'];
        $no_insurance_button = $no_insurance_section ['no_insurance_button'];
        $no_insurance_image = $no_insurance_section ['no_insurance_image'];
      
?>  
	
  <section class="grid-common-sec about-no-inusrances plus-no-inusrances">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="gird-cmn-left">
			     <?php if(!empty($no_insurance_heading)): ?>
            <h4 class="four-five"><?php echo $no_insurance_heading; ?></h4>
			  	  <?php endif; ?>
			  <?php if(!empty($no_insurance_sub_heading)): ?>
            <h2><?php echo $no_insurance_sub_heading; ?></h2>
			  	  <?php endif; ?>
			   <?php if(!empty($no_insurance_description)): ?>
			   
            <p><?php echo $no_insurance_description; ?>
             
            </p>
			  <?php endif; ?>
			  <?php if(!empty($no_insurance_button['url']) && !empty($no_insurance_button['title'])) : ?>
            <a class="site-btn fill-btn" href="<?php echo $no_insurance_button['url']; ?>" aria-label="<?php echo $no_insurance_button['title']; ?>"><?php echo $no_insurance_button['title']; ?><svg class="Learn More" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve" aria-hidden="true">
                <g>
                  <g>
                    <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
                  </g>
                </g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g></svg></a>
			    <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
			   <?php if(!empty($no_insurance_image['url'])): ?>
          <div class="gird-cmn-right">
            <img class="w-100" src="<?php echo $no_insurance_image['url']; ?>" alt="<?php echo $no_insurance_sub_heading; ?>" aria-hidden="true">
			    <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
	
	
<?php

        $financing_section = get_field('financing_section');
        $financing_heading = $financing_section ['financing_heading'];
        $financing_sub_heading = $financing_section ['financing_sub_heading'];
        $financing_description = $financing_section ['financing_description'];
        $financing_image = $financing_section ['financing_image'];
        $financing_button = $financing_section ['financing_button'];
      
?>  

  <section class="common-sec plus-credit-sec">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="gird-cmn-right">
            <img class="w-100" src="<?php echo site_url(); ?>/wp-content/uploads/2025/10/Vector-Smart-Object.png" alt="<?php echo $financing_heading; ?>" aria-hidden="true">
          </div>
        </div>
        <div class="col-md-6">
          <div class="gird-cmn-left">
			    <?php if(!empty($financing_heading)): ?>
            <span class="subtile-text"><?php echo $financing_heading; ?></span>
			  <?php endif; ?>
			   <?php if(!empty($financing_sub_heading)): ?>
            <h2><?php echo $financing_sub_heading; ?></h2>
			   <?php endif; ?>
			   <?php if(!empty($financing_description)): ?>
            <p>
              <?php echo $financing_description; ?>
            </p>
			  <?php endif; ?>
			   <?php if(!empty($financing_button['url']) && !empty($financing_button['title'])) : ?>
            <a class="site-btn fill-btn" href="<?php echo $financing_button['url']; ?>" aria-label="<?php echo $financing_button['title']; ?>"><?php echo $financing_button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve" aria-hidden="true">
                <g>
                  <g>
                    <path d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"></path>
                  </g>
                </g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g>
                <g></g></svg></a>
			  <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
	
<?php

        $our_dental_insurance_group = get_field('our_dental_insurance_group');
        $our_dental_insurance_heading = $our_dental_insurance_group ['our_dental_insurance_heading'];
        $our_dental_insurance_images = $our_dental_insurance_group ['our_dental_insurance_images'];
        $our_dental_insurance_content = $our_dental_insurance_group ['our_dental_insurance_content'];
        $our_dental_insurance_cta_button = $our_dental_insurance_group ['our_dental_insurance_cta_button'];
      
      
?>  

<section class="just_few bottom-pending-few">
  <div class="container">
          <div class="wraper">
			  	<?php if(!empty($our_dental_insurance_heading)): ?>
              <h2 class="h2"><?php echo $our_dental_insurance_heading; ?></h2>
			          <?php endif; ?>
            <div class="logos">
				<?php if($our_dental_insurance_images){ 
	foreach($our_dental_insurance_images as $value){ ?>
                             <div class="box">
          <img src="<?php echo $value['our_dental_insurance_image']['url']; ?>" alt="<?php echo $our_dental_insurance_heading; ?>" aria-hidden="true">
        </div>
             
                          
               	<?php }	
	  } ?>         
        
              </div>
			    	<?php if(!empty($our_dental_insurance_content)): ?>
      <div class="bottom d-flex">
                  <p><?php echo $our_dental_insurance_content; ?>

</p>
		     <?php endif; ?>
		  	     <?php if(!empty($our_dental_insurance_cta_button['url']) && !empty($our_dental_insurance_cta_button['title'])) : ?>
                         <a class="site-btn fill-btn" href="<?php echo $our_dental_insurance_cta_button['url']; ?>" aria-label="<?php echo $our_dental_insurance_cta_button['title']; ?>"><?php echo $our_dental_insurance_cta_button['title']; ?></a>
		  <?php endif; ?>
              </div>
    </div>
  </div>
</section>
</div>

<?php get_footer(); ?>