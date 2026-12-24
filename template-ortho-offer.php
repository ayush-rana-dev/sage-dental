<?php 
/**
 Template Name: Ortho Offer
 **/
get_header();
?>
<?php 

$banner_section = get_field('banner_section_');
$banner_text = isset($banner_section['banner_text']) ? $banner_section['banner_text'] : '';
$banner_right_image = isset($banner_section['banner_right_image_']) ? $banner_section['banner_right_image_'] : '';
$banner_left_image = isset($banner_section['banner_left_image']) ? $banner_section['banner_left_image'] : '';
$banner_cta_button = isset($banner_section['banner_cta_button']) ? $banner_section['banner_cta_button'] : '';

?>

<div class="main-wrapper">
    <section class="global-inner-banner easy-otho-bg offer-otho-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="global-banner-left">
                        <?php if ($banner_text): ?>
                            <span class="banner-btn"><?php echo ($banner_text); ?></span>
                        <?php endif; ?>
                        
                        <?php if ($banner_left_image): ?>
                            <img class="w-100" src="<?php echo esc_url($banner_left_image); ?>" alt="Left Image" aria-hidden="true">
                        <?php endif; ?>
                        
                        <?php if ($banner_cta_button): ?>
                            <a href="<?php echo esc_url($banner_cta_button['url']); ?>" class="site-btn fill-btn left" aria-label="<?php echo esc_html($banner_cta_button['title']); ?>">
                                <?php echo esc_html($banner_cta_button['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="global-banner-right">
                        <?php if ($banner_right_image): ?>
                            <img class="w-100" src="<?php echo esc_url($banner_right_image); ?>" alt="Right Image" aria-hidden="true">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php 

$financing = get_field('financing');
$financing_heading = isset($financing['financing_heading']) ? $financing['financing_heading'] : '';
$financing_sub_heading = isset($financing['financing_sub_heading']) ? $financing['financing_sub_heading'] : '';
$financing_description = isset($financing['financing_description']) ? $financing['financing_description'] : '';
$financing_image = isset($financing['financing_image']) ? $financing['financing_image'] : '';
$financing_button = isset($financing['button']) ? $financing['button'] : ''; 


?>

<section class="grid-common-sec ortho-credit-sec">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="cmn-right">
                    <?php if ($financing_image): ?>
                        <img class="w-100" src="<?php echo esc_url($financing_image); ?>" alt="Financing Image" aria-hidden="true">
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="cmn-left">
                    <?php if ($financing_heading): ?>
                        <h4 class="four-five"><?php echo ($financing_heading); ?></h4>
                    <?php endif; ?>

                    <?php if ($financing_sub_heading): ?>
                        <h2><?php echo ($financing_sub_heading); ?></h2>
                    <?php endif; ?>

                    <?php if ($financing_description): ?>
                        <p><?php echo ($financing_description); ?></p>
                    <?php endif; ?>

             
			


 <?php if(!empty($financing_button['url']) && !empty($financing_button['title'])) : ?>
    <a class="site-btn fill-btn left" href="<?php echo $financing_button['url']; ?>" aria-label="<?php echo $financing_button['title']; ?>">
        <?php echo $financing_button['title']; ?>
        <svg class="long-arrow" xmlns="http://www.w3.org/2000/svg"
             xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px"
             viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve" aria-hidden="true">
            <g>
                <g>
                    <path
                        d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068
                        c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557
                        l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104
                        c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z">
                    </path>
                </g>
            </g>
        </svg>
    </a>
<?php endif; ?>
                </div>
            </div>

            
        </div>
    </div>
</section>


<?php 

$our_dental_insurance_group = get_field('our_dental_insurance_group');
$our_dental_insurance_heading =  $our_dental_insurance_group['our_dental_insurance_heading'];
$our_dental_insurance_images = $our_dental_insurance_group['our_dental_insurance_images']; // This is the repeater field
$our_dental_insurance_content = $our_dental_insurance_group['our_dental_insurance_content'];
$our_dental_insurance_cta_button = $our_dental_insurance_group['our_dental_insurance_cta_button']; // CTA Button Image

?>

<section class="just_few ortho-sec">
    <div class="container">
        <div class="wraper">
            <h2 class="h2"><?php echo esc_html($our_dental_insurance_heading); ?></h2> <!-- Dynamic Heading -->

            <div class="logos">
                <?php if( $our_dental_insurance_images ): // Check if the repeater field has data ?>
                    <?php foreach( $our_dental_insurance_images as $image ): ?>
                        <div class="box">
                            <img src="<?php echo esc_url($image['our_dental_insurance_image']['url']); ?>" 
                                 alt="<?php echo esc_attr($image['our_dental_insurance_image']['alt']); ?>" aria-hidden="true" />
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No insurance images available.</p> 
                <?php endif; ?>
            </div>

		
            <div class="bottom d-flex">
				<p><?php echo ($our_dental_insurance_content); ?> </p>
               	<?php if ($our_dental_insurance_cta_button): ?>
                <a href="<?php echo esc_url($our_dental_insurance_cta_button['url']); ?>" class="site-btn fill-btn" aria-label="<?php echo ($our_dental_insurance_cta_button['title']); ?>">
                                <?php echo ($our_dental_insurance_cta_button['title']); ?>
                            </a>
				 <?php endif; ?>
           
            </div>
        </div>
    </div>
</section>


<?php 

get_footer();
?>