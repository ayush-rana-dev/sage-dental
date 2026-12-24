<?php 
/*
*Template Name: Job Search
*/

get_header();

?>

<?php 
$banner_settings =  get_field('banner_settings');
$heading = $banner_settings['heading'];
$image = $banner_settings['image'];
$content = $banner_settings['content'];
$button_label = $banner_settings['button_label'];
$button_link = $banner_settings['button_link'];
?>
<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $image['url'];?>');">
  <div class="container_main">
    <div class="wrapper">
          <h1><?php echo $heading ;?></h1>
          <?php echo $content ;?>
           <?php if($button_link) { ?>
          <div class="btn-wpper">
                   <a class="animate-btn-main" href="<?php echo $button_link ;?>" aria-label="job search">
          <span class="text"><?php echo $button_label ;?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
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

<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $image['url'];?>');">
  <div class="container_main">
    <div class="wrapper">
          <?php echo $content ;?>
           <?php if($button_link) { ?>
          <div class="btn-wpper">
                   <a class="animate-btn-main" href="<?php echo $button_link ;?>" aria-label="job search">
          <span class="text"><?php echo $button_label ;?></span>
          <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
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

<section class="job-serch-sec">
  <div class="container_main">
<div class="sage-job-search">
<iframe id="icims_content_iframe" style="width: 100%; border: none; margin: 0px;" title="iCIMS Content iFrame" src="https://careers-mysagedental.icims.com/?in_iframe=1" name="icims_content_iframe" height="773"></iframe>
</div>
</div>
</section>

<?php 
get_footer();

?>