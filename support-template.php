<?php 
/**
Template Name: support
**/
get_header();
?>

  <?php $support_tools_main = get_field("support_tools_main");
					    $support_image = $support_tools_main["logo_image"]["url"];
					    $support_heading = $support_tools_main["support_heading"];
					    
					    $terms_and_conditions_heading = $support_tools_main["terms_and_conditions_heading"];
					    $terms_and_conditions_content = $support_tools_main["terms_and_conditions_content"];
					    $terms_and_conditions_button_title = $support_tools_main["terms_and_conditions_button"]["title"];
					    $terms_and_conditions_button_url = $support_tools_main["terms_and_conditions_button"]["url"];
					    
					    $cancellation_heading = $support_tools_main["cancellation_heading"];
					    $cancellation_content = $support_tools_main["cancellation_content"];
					    
					    $search_image = $support_tools_main["search_image"];
					    $filename = basename(parse_url($support_image, PHP_URL_PATH));
					    $alt_text = preg_replace('/[-_]+/', ' ', pathinfo($filename, PATHINFO_FILENAME));
					    $alt_text = ucfirst($alt_text);
					   ?>
	<section class="inner-banner-main desktop-banner" 
<?php if(!empty($search_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($search_image['url']); ?>');"
<?php } ?>>
		<div class="container">
			<div class="wrapper">
					   <?php if(!empty($support_image)){
					    ?>
						<img src="<?php echo $support_image; ?>" alt="<?php echo $alt_text; ?>" aria-hidden="true">
						<?php } 
						if(!empty($support_heading)){ ?>
						<h1><?php echo $support_heading; ?></h1>
						<?php } ?>
						 <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
				</div>
		</div>
	</section>
	
		<section class="inner-banner-main mobile-banner" 
<?php if(!empty($search_image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($search_image['url']); ?>');"
<?php } ?>>
		<div class="container">
			<div class="wrapper">
					   <?php if(!empty($support_image)){
					    ?>
						<img src="<?php echo $support_image; ?>" alt="<?php echo $alt_text; ?>" aria-hidden="true">
						<?php } ?>
						 <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
				</div>
		</div>
	</section>
	
	<section class="cancel-policy-sec">
	    <div class="container_main">
	    <div class="support-text">
							<div class="cancel-text">
							    <?php if(!empty($terms_and_conditions_heading)){ ?>
								<h2 class="h2"><?php echo $terms_and_conditions_heading; ?></h2>
								<?php } ?>
								<?php if(!empty($terms_and_conditions_heading)){ ?>
								<p class="small-p"><?php echo $terms_and_conditions_content; ?></p>
								<?php } ?>
								<a href="<?php echo $terms_and_conditions_button_url; ?>" class="main-btn left" aria-label="<?php echo $terms_and_conditions_button_title; ?>"><?php echo $terms_and_conditions_button_title; ?></a>
							</div>
							<div class="cancel-text">
							    <?php if(!empty($cancellation_heading)){ ?>
								<h2 class="h2"><?php echo $cancellation_heading; ?></h2>
								<?php } 
								if(!empty($cancellation_content)){
								?>
								<p class="small-p"><?php echo $cancellation_content; ?></p>							
								<?php } ?>
							</div>
						</div>
						</div>
	</section>
	
	<section class="question-pages padding-bottom-sec text-center">
	    <?php $get_in_touch_section = get_field("get_in_touch_section");
	    $get_in_touch_section_heading = $get_in_touch_section["get_in_touch_section_heading"];
	    $sub_heading_get_in_touch_section = $get_in_touch_section["sub_heading_get_in_touch_section"];
	    $phone_icon_get_in_touch_section_url = $get_in_touch_section["phone_icon_get_in_touch_section"]['url'];
	    $phone_icon_get_in_touch_section_alt = $get_in_touch_section["phone_icon_get_in_touch_section"]['title'];
	    $phone_get_in_touch_section_url = $get_in_touch_section["phone_get_in_touch_section"]['url'];
	    $phone_get_in_touch_section_title = $get_in_touch_section["phone_get_in_touch_section"]['title'];
					    ?>
		<div class="container">
			<div class="row">
			    <?php if(!empty($get_in_touch_section_heading)){ ?>
				<h2 class="h2"><?php echo $get_in_touch_section_heading; ?></h2>
				<?php } 
				
				if(!empty($sub_heading_get_in_touch_section)){ ?>
				<p class="small-p"><?php echo $sub_heading_get_in_touch_section; ?></p>
				<?php }  	?>
			
				<div class="question-call">
				    <?php if(!empty($phone_icon_get_in_touch_section_url)){  ?>
					<div class="call-img"><img src="<?php echo $phone_icon_get_in_touch_section_url; ?>" alt="<?php echo $phone_icon_get_in_touch_section_alt; ?>" aria-hidden="true"></div>
					<?php } ?>
					<a href="<?php echo $phone_get_in_touch_section_url; ?>" aria-label="<?php echo $phone_get_in_touch_section_title; ?>"><?php echo $phone_get_in_touch_section_title; ?></a>
				</div>
			</div>
		</div>
	</section>
</div>

<?php
get_footer();
?>