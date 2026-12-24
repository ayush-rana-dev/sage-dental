<?php
/** 

Template Name: Recruitment Fraud 

**/

get_header();

?>
	<?php
							$recruit_banner_section = get_field('recruitment_banner_section');
							$banner_link            = $recruit_banner_section['banner_top_link'];
							$banner_header          = $recruit_banner_section['banner_heading'];
							$banner_content         = $recruit_banner_section['banner_text_content'];
						    $banner_img             = $recruit_banner_section['banner_image'];
						?>
	<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $banner_img; ?>');">
		<div class="container">
			<div class="wrapper">
						<?php if($banner_link['title']): ?>
						<h5><?php echo $banner_link['title']; ?></h5>
						<?php endif; ?>
						<?php if($banner_header): ?>
							<h1><?php echo $banner_header; ?></h1>
						<?php endif; ?>
						<?php if($banner_content): ?>
							<p class="small-p"><?php echo $banner_content; ?></p>
						<?php endif; ?>
					</div>
				</div>
	</section>
	
	<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $banner_img; ?>');">
		<div class="container">
			<div class="wrapper">
						<?php if($banner_link['title']): ?>
						<h5><?php echo $banner_link['title']; ?></h5>
						<?php endif; ?>
						<?php if($banner_content): ?>
							<p class="small-p"><?php echo $banner_content; ?></p>
						<?php endif; ?>
					</div>
				</div>
	</section>
	

	<section class="content-wrapper-sec comman-sec-padding">
		<div class="container">
			<div class="row">
				<?php
					$recruitment_fraud_section = get_field('recruitment_fraud_section');
					foreach($recruitment_fraud_section['recruitment_fraud_content'] as $fraud_content_item):
					$fraud_heading = $fraud_content_item['heading'];
					$fraud_content = $fraud_content_item['text_content'];
				?>
					<div class="content-wrap">
						<?php if($fraud_heading): ?>
							<h2 class="h2"><?php echo $fraud_heading; ?></h3>
						<?php endif; ?>
						<?php if($fraud_content): ?>
							<p class="small-p"><?php echo $fraud_content ?></p>
						<?php endif; ?>
					</div>
				<?php
					endforeach;
				?>
				<div class="fraud_main_sec">
					<?php
						$recruitment_fraud_alert_safe_section = get_field('recruitment_fraud_alert_safe_section');
						$heading      = $recruitment_fraud_alert_safe_section['heading'];
						$sub_heading  = $recruitment_fraud_alert_safe_section['subheading'];
						$text_content = $recruitment_fraud_alert_safe_section['text_content'];
						$block_1      = $recruitment_fraud_alert_safe_section['block_1'];
						$block_1_img  = $block_1['block_image'];
						$block_1_text = $block_1['block_text'];
						$block_2      = $recruitment_fraud_alert_safe_section['block_2'];
						$block_2_img  = $block_2['block_image'];
						$block_2_text = $block_2['block_text'];
						$block_3      = $recruitment_fraud_alert_safe_section['block_3'];
						$block_3_img  = $block_3['block_image'];
						$block_3_text = $block_3['block_text'];
						$block_4      = $recruitment_fraud_alert_safe_section['block_4'];
						$block_4_img  = $block_4['block_image'];
						$block_4_text = $block_4['block_text'];
						$block_5      = $recruitment_fraud_alert_safe_section['block_5'];
						$block_5_img  = $block_5['block_image'];
						$block_5_text = $block_5['block_text'];
					?>
					<div class="content-wrap-inner">
						<?php if($heading): ?>
							<h2 class="h2"><?php echo $heading; ?> <br> <?php echo $sub_heading; ?></h2>
						<?php endif; ?>
						<?php if($text_content): ?>
							<?php echo $text_content; ?>
						<?php endif; ?>
					</div>
					
					<div class="counter_sec"> 
					
					<div class="bg-sec-fraud counter_main">
					    <div class="row">
						<?php if($block_1_img && $block_1_text): ?>
							<div class="inner col-md-4">
							    <div class="counter-box">
								<div class="top_img">
									<div class="wrap-img">
										<img src="<?php echo $block_1_img; ?>" alt="Fraud at Sage Dental" aria-hidden="true">
									</div>
								</div>
								<div class="content">
									<?php echo $block_1_text; ?>
								</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if($block_2_text && $block_2_img): ?>
							<div class="inner col-md-4">
							     <div class="counter-box">
							    	<div class="top_img">
									<div class="wrap-img">
										<img src="<?php echo $block_2_img; ?>" alt="Fraud at Sage Dental" aria-hidden="true">
									</div>
									</div>
								</div>
							    
								<div class="content">
									<?php echo $block_2_text; ?>
								</div>
							
							</div>
						<?php endif; ?>
						<?php if($block_3_img && $block_3_text): ?>
							<div class="inner col-md-4">
							     <div class="counter-box">
								<div class="top_img">
									<div class="wrap-img">
										<img src="<?php  echo $block_3_img; ?>" alt="Fraud at Sage Dental" aria-hidden="true">
									</div>
								</div>
								<div class="content">
									<?php echo $block_3_text; ?>
								</div>
								</div>
							</div>
						<?php endif; ?>
						<?php if($block_4_text && $block_4_img): ?>
							<div class="inner col-md-4">
							     <div class="counter-box">
							    	<div class="top_img">
									<div class="wrap-img">
										<img src="<?php echo $block_4_img; ?>" alt="Fraud at Sage Dental" aria-hidden="true">
									</div>
								</div>
							    
								<div class="content">
									<?php echo $block_4_text; ?>
								</div>
							</div>
							</div>
						<?php endif; ?>
						<?php if($block_5_img && $block_5_text): ?>
							<div class="inner col-md-4">
							     <div class="counter-box">
								<div class="top_img">
									<div class="wrap-img">
										<img src="<?php echo $block_5_img; ?>" alt="Fraud at Sage Dental" aria-hidden="true">
									</div>
								</div>
								<div class="content">
									<?php echo $block_5_text; ?>
								</div>
							</div>
							</div>
						<?php endif; ?>
					</div>
					</div>
					</div>
				</div>
				
				<div class="encounter-sec">
					<?php
						$encounter_recruitment_fraud_section = get_field('encounter_recruitment_fraud_section');
						$encounter_heading                   = $encounter_recruitment_fraud_section['heading'];
					?>
					<?php if($encounter_heading): ?>
						<h2 class="h2"><?php echo $encounter_heading; ?></h2>
					<?php endif; ?>
					<?php
						foreach($encounter_recruitment_fraud_section['content'] as $content_item):
						$encounter_text_content = $content_item['text'];
						$encounter_link         = $content_item['link'];
					?>
					<div class="encounter-wrap">
						<?php if($encounter_text_content): ?>
							<?php echo $encounter_text_content; ?>
						<?php endif; ?>
						
					</div>
					<?php
						endforeach;
					?>
				</div>
			</div>
		</div>
	</section>

<?php

get_footer();

?>