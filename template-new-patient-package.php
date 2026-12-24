<?php 
/**
 Template Name: New Patient Package
 **/
 
 get_header();
?>

<?php

    $banner_section = get_field('banner_section');
    $left_side_banner_image = $banner_section['left_side_banner_image'];
    $right_side_banner_image = $banner_section['right_side_banner_image'];
    $cta_button = $banner_section['cta_button'];
?>
<div class="main-wrapper">
  <section
    class="patient-bg-banner-new">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
			<div class="left">
				<?php if(!empty($left_side_banner_image['url'])): ?>
				<img src="<?php echo $left_side_banner_image['url']; ?>" alt="side-image" aria-hidden="true">
			
				<?php endif; ?>
				 <?php if(!empty($cta_button['url']) && !empty($cta_button['title'])) : ?>
				 <a href="<?php echo $cta_button['url']; ?>" 
   class="site-btn fill-btn left" 
   aria-label="<?php echo $cta_button['title']; ?>">
   <?php echo $cta_button['title']; ?>
</a>
			  
					<?php endif; ?>
			</div>
        </div>
		 <div class="col-md-6">
			<div class="right">
				<?php if(!empty($right_side_banner_image['url'])): ?>
				<img src="<?php echo $right_side_banner_image['url']; ?>" alt="banner image aria-hidden="true">
			
					<?php endif; ?>
			</div>
        </div>
      </div>
    </div>
  </section>
	 <?php
        $service_section = get_field('service_section');
        $heading = $service_section ['heading'];
        $sub_heading = $service_section ['sub_heading'];
        $button = $service_section ['button'];
 
       ?>  
  <section class="about-choose-sec patient-title-sec">
    <div class="container">
      <div class="row">
		    <?php if(!empty($heading)): ?>
        <span class="subtile-text-small"><?php echo $heading; ?></span>
		  	  <?php endif; ?>
        <h4 class="four-five">
			  <?php if(!empty($sub_heading)): ?>
         <?php echo $sub_heading; ?>
        </h4>
		  	  <?php endif; ?>
		  	 <?php if(!empty($button['url']) && !empty($button['title'])) : ?>
        <a
          class="site-btn fill-btn"
          href="<?php echo $button['url']; ?>"
          ><?php echo $button['title']; ?><svg
            class="long-arrow"
            xmlns="http://www.w3.org/2000/svg"
            xmlns:xlink="http://www.w3.org/1999/xlink"
            id="Capa_1"
            x="0px"
            y="0px"
            viewBox="0 0 512 512"
            style="enable-background: new 0 0 512 512"
            xml:space="preserve"
          >
            <g>
              <g>
                <path
                  d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"
                ></path>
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
            <g></g></svg
        ></a>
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
            <p>
            <?php echo $no_insurance_description; ?>
            </p>
			  <?php endif; ?>
             <?php if(!empty($no_insurance_button['url']) && !empty($no_insurance_button['title'])) : ?>
            <a
              class="site-btn fill-btn"
              href="<?php echo $no_insurance_button['url']; ?>"
              ><?php echo $no_insurance_button['title']; ?><svg
                class="Learn More"
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                id="Capa_1"
                x="0px"
                y="0px"
                viewBox="0 0 512 512"
                style="enable-background: new 0 0 512 512"
                xml:space="preserve"
              >
                <g>
                  <g>
                    <path
                      d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"
                    ></path>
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
                <g></g></svg
            ></a>
			   <?php endif; ?>
          </div>
        </div>
<div class="col-md-6">
  <div class="gird-cmn-right">
    <?php if (!empty($no_insurance_image['url'])): ?>
     <img
    class="w-100"
    src="<?php echo $no_insurance_image['url']; ?>"
    alt="insurance_image"
    aria-hidden="true"
/>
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
			     <?php if(!empty($financing_image['url'])): ?>
          <img
    class="w-100"
    src="<?php echo $financing_image['url']; ?>"
    alt="financing_image"
    aria-hidden="true"
/>
			   <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="gird-cmn-left">
            <span class="subtile-text"
				   <?php if(!empty($financing_heading)): ?>
              ><?php echo $financing_heading; ?></span
            >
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
            <a
              class="site-btn fill-btn"
              href="<?php echo $financing_button['url']; ?>"
              ><?php echo $financing_button['title']; ?><svg
                class="long-arrow"
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                id="Capa_1"
                x="0px"
                y="0px"
                viewBox="0 0 512 512"
                style="enable-background: new 0 0 512 512"
                xml:space="preserve"
              >
                <g>
                  <g>
                    <path
                      d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"
                    ></path>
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
                <g></g></svg
            ></a>
			  <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
	
	<?php

        $most_insurances__section = get_field('most_insurances__section');
	    $most_insurances_heading = $most_insurances__section ['most_insurances_heading'];
        $most_insurances_sub_heading = $most_insurances__section ['most_insurances_sub_heading'];
        $most_insurances_images = $most_insurances__section ['most_insurances_images'];
        $most_insurances_button = $most_insurances__section ['most_insurances_button'];
	

       ?>  
  <section class="dental-insurances-sec">
    <div class="container">
      <div class="row">
        <div class="col-md-8">
          <div class="insurances-inner-inner">
            <div class="global-title-sec">
				    <?php if(!empty($most_insurances_heading)): ?>
              <span class="subtile-text-small"><?php echo $most_insurances_heading; ?></span>
						  <?php endif; ?>
              <h2 class="three-six">
				   <?php if(!empty($most_insurances_sub_heading)): ?>
               <?php echo $most_insurances_sub_heading; ?>
              </h2>
				 <?php endif; ?>
            </div>
            <div class="row logo-grid-global">
				<?php if($most_insurances_images){ 
	foreach($most_insurances_images as $value){ ?>
              <div class="col-md-4">
                <div class="logo-img">
               <img
    src="<?php echo $value['images']['url']; ?>"
    alt="logo"
    aria-hidden="true"
/>
                </div>
              </div>
					<?php }	
	  } ?> 


            

           
              </div>

              

              
            </div>
			  <?php if(!empty($most_insurances_button['url']) && !empty($most_insurances_button['title'])) : ?>
            <a
              class="site-btn fill-btn"
              href="<?php echo $most_insurances_button['url']; ?>"
              ><?php echo $most_insurances_button['title']; ?><svg
                class="long-arrow"
                xmlns="http://www.w3.org/2000/svg"
                xmlns:xlink="http://www.w3.org/1999/xlink"
                id="Capa_1"
                x="0px"
                y="0px"
                viewBox="0 0 512 512"
                style="enable-background: new 0 0 512 512"
                xml:space="preserve"
              >
                <g>
                  <g>
                    <path
                      d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z"
                    ></path>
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
                <g></g></svg
            ></a>
			 <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php get_footer(); ?>
