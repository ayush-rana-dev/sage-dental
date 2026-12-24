<?php 
/**
 Template Name: Patient Forms
 **/
 get_header();
?>

<div class="main-wrapper">
    <section class="grid-common-sec cateogery-post-news">
		<div class="container">
		    <div class="row align-items-center">
				<div class="col-md-6">
					<div class="gird-cmn-left">
						<?php 
							$patient_form_banner_section = get_field('patient_form_banner_section');
							$banner_title                = $patient_form_banner_section['banner_title'];
							$banner_heading              = $patient_form_banner_section['banner_heading'];
							$banner_img                  = $patient_form_banner_section['banner_image'];
						?>
						<?php if($banner_title): ?>
							<span class="subtile-text"><?php echo $banner_title; ?></span>
						<?php endif; ?>
						<?php if($banner_heading): ?>
							<h1 class="six-five"><?php echo $banner_heading; ?></h1>
						<?php endif; ?>
					</div>
				</div>				
				<div class="col-md-6">
					<div class="gird-cmn-right">
						<?php if($banner_img): ?>
							<img class="w-100" src="<?php echo $banner_img; ?>" alt="<?php echo $banner_heading; ?>" aria-hidden="true">
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</section>
		<section class="we-wait">
		<div class="container">
			<div class="row">
				<?php 
					$meet_you_section             = get_field('meet_you_section');
				    $meet_you_heading             = $meet_you_section['meet_you_heading'];
					$meet_you_text_content        = $meet_you_section['meet_you_text_content'];
					$meet_you_english_link        = $meet_you_section['meet_you_english_link'];
					$meet_you_spanish_link        = $meet_you_section['meet_you_spanish_link'];
				    $meet_you_bottom_text_content = $meet_you_section['meet_you_bottom_text_content'];
					$bottom_text_link             = $meet_you_section['bottom_text_link'];
				?>
				<?php if($meet_you_heading): ?>
					<h4 class="four-five"><?php echo $meet_you_heading; ?></h4>
				<?php endif; ?>
				<?php if($meet_you_text_content): ?>
					<p><?php echo $meet_you_text_content; ?></p>
				<?php endif; ?>
				<div class="we-wait-btns">
					<?php if($meet_you_english_link): ?>
						<?php if($meet_you_english_link['url'] && $meet_you_english_link['title']): ?>
							<a class="site-btn fill-btn left" href="<?php echo $meet_you_english_link['url']; ?>" aria-label="<?php echo $meet_you_english_link['title']; ?>"><?php echo $meet_you_english_link['title']; ?></a>
						<?php endif; ?>
					<?php endif; ?>
					<?php if($meet_you_spanish_link): ?>
						<?php if($meet_you_spanish_link['url'] && $meet_you_spanish_link['title']): ?>
							<a class="site-btn fill-btn left" href="<?php echo $meet_you_spanish_link['url']; ?>" aria-label="<?php echo $meet_you_spanish_link['title']; ?>"><?php echo $meet_you_spanish_link['title']; ?></a>
						<?php endif; ?>
					<?php endif; ?>
				</div>
				<?php if($meet_you_bottom_text_content): ?>
					<p><?php echo $meet_you_bottom_text_content; ?>
					<?php if($bottom_text_link): ?>
						<?php if($bottom_text_link['url'] && $bottom_text_link['title']): ?>
							<a href="<?php echo $bottom_text_link['url']; ?>" target="_BLANK" rel="noopener" aria-label="<?php echo $bottom_text_link['title']; ?>"><em><?php echo $bottom_text_link['title']; ?></em></a>.</p>
						<?php endif; ?>
					<?php endif; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<section class="membership">
		<div class="container">
			<div class="row">
				<?php 
					$discount_dental_plan_section = get_field('discount_dental_plan_section');
					$plan_title                   = $discount_dental_plan_section['title'];
					$plan_heading                 = $discount_dental_plan_section['header'];
					$plan_contact_blocks          = $discount_dental_plan_section['contact_blocks'];
				?>
				<?php if($plan_title): ?>
					<span class="subtile-text"><?php echo $plan_title; ?></span>
				<?php endif; ?>
				<?php if($plan_heading): ?>
					<h4 class="four-five"><?php echo $plan_heading; ?></h4>
				<?php endif; ?>
				<div class="row member-ship-grid">
					<?php if($discount_dental_plan_section && !empty($discount_dental_plan_section['contact_blocks'])):
						foreach($discount_dental_plan_section['contact_blocks'] as $plan_contact_blocks):
							$image        = $plan_contact_blocks['image'];
							$heading      = $plan_contact_blocks['heading'];
					        $text_content = $plan_contact_blocks['text_content'];
							$link         = $plan_contact_blocks['link'];
					?>
					
					<div class="col-md-4">
						<div class="mem-box text-center">
							<?php if($image): ?>
								<img src="<?php echo $image; ?>" alt="<?php echo $heading; ?>" aria-hidden="true">
							<?php endif; ?>
							<?php if($heading): ?>
								<h2 class="three-six"><?php echo $heading; ?></h2>
							<?php endif; ?>
							<?php if($text_content): ?>
								<p><?php echo $text_content; ?></p>
							<?php endif; ?>
							<?php if($link && $link['url'] && $link['title']): ?>
								<a class="mint-green" href="<?php echo $link['url']; ?>" aria-label="<?php echo $link['title']; ?>"><?php echo $link['title']; ?></a>
							<?php endif; ?>
						</div>
					</div>

					<?php 
						endforeach;
						endif;
					?>
				</div>
			</div>
		</div>
	</section>
</div>

<?php get_footer(); ?>