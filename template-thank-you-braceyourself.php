<?php 
/**
Template Name: thank-you-braceyourself
**/
get_header();
?>


<?php 
$banner_settings = get_field('banner_settings');

$heading       = !empty($banner_settings['heading']) ? $banner_settings['heading'] : '';
$small_heading = !empty($banner_settings['small_heading']) ? $banner_settings['small_heading'] : '';
$image         = !empty($banner_settings['image']) ? $banner_settings['image'] : '';
$content       = !empty($banner_settings['content']) ? $banner_settings['content'] : '';
$button_label  = !empty($banner_settings['button_label']) ? $banner_settings['button_label'] : '';
$button_link   = !empty($banner_settings['button_link']) ? $banner_settings['button_link'] : '';
?>

<section class="inner-banner-main desktop-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
        <?php if(!empty($small_heading)) { ?>
<h5><?php echo $small_heading; ?></h5>
<?php } ?>
      <?php if(!empty($heading)) { ?>
        <h1><?php echo $heading; ?></h1>
      <?php } ?>

      <?php if(!empty($content)) { ?>
        <p class="small-p"><?php echo $content; ?></p>
      <?php } ?>

      <?php if(!empty($button_link) && !empty($button_label)) { ?>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>" aria-label="<?php echo esc_html($button_label); ?>">
            <span class="text"><?php echo esc_html($button_label); ?></span>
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
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
  <div class="container_main">
    <div class="wrapper">
        <?php if(!empty($small_heading)) { ?>
<h5><?php echo $small_heading; ?></h5>
<?php } ?>
    

      <?php if(!empty($content)) { ?>
        <p class="small-p"><?php echo $content; ?></p>
      <?php } ?>

      <?php if(!empty($button_link) && !empty($button_label)) { ?>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>" aria-label="<?php echo esc_html($button_label); ?>">
            <span class="text"><?php echo esc_html($button_label); ?></span>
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


    <section class="braceyourself-sec main-half-width content">
        <div class="container_main">
            <div class="row">
                <?php $group_setting = get_field("group_setting");
                $heading_thank_you = $group_setting["heading_thank_you"];
                $content_thank_you = $group_setting["content_thank_you"];
                $new_patient_heading = $group_setting["new_patient_heading"];
                $sage_dental_new_button = $group_setting["sage_dental_new_button"];
                $sage_dental_new_button_second = $group_setting["sage_dental_new_button_second"];
                $below_content = $group_setting["below_content"];
                
                if(!empty($heading_thank_you)){
                ?>
                <h4 class="four-five">Thank you - Your appointment has been requested.</h4>
                <?php } if(!empty($content_thank_you)){ 
                echo $content_thank_you;
                } 
                if(!empty($new_patient_heading)){?>
                
                <h4 class="four-five second-five"><?php echo $new_patient_heading; ?></h4><?php }
                if(!empty($sage_dental_new_button)){
                ?>
                <div class="h_main">
                <div class="btn-wpper">
                <a target="_blank" class="animate-btn-main left fit-content" href="<?php echo $sage_dental_new_button["url"]; ?>" aria-label="<?php echo $sage_dental_new_button["title"]; ?>"><span class="text"><?php echo $sage_dental_new_button["title"]; ?></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
             <?php } ?>
             </div>
             
            <?php  if(!empty($sage_dental_new_button)){ ?>
             <div class="btn-wpper">
            <a target="_blank" class="animate-btn-main left fit-content" href="<?php echo $sage_dental_new_button_second["url"]; ?>" aria-label="<?php echo $sage_dental_new_button_second["title"]; ?> "><span class="text"><?php echo $sage_dental_new_button_second["title"]; ?> </span>
            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
            </a>
               <?php } ?>
               </div>
               </div>
            <?php if(!empty($below_content)){ ?>
                <p><?php echo $below_content; ?></p>
                <?php } ?>
            </div>
        </div>
    </section>
<?php
get_footer();
?>