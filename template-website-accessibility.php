<?php 
/**
 Template Name: Full Width Content
 **/
?>

<?php if ( is_page( array( 45949, 45955 ) ) ) { ?>

<?php get_header('choice'); ?>

<?php } else { ?>

<?php get_header(); ?>

<?php } ;?>


<!--Hide Navigation in header when come from Curaechoice , 29 April 2026 *****-->
<script>
    // if (window.location.search.includes('from_curae=1')) {
    //     sessionStorage.setItem('from_curae', '1');
    // }
</script>
<style>
    body[data-hide-header="true"] header.main-new-header .nav_links,
    body[data-hide-header="true"] header.main-new-header .main-btn,
    body[data-hide-header="true"] header.main-new-header .mobile-toggle-main {
        display: none !important;
    }
</style>
<script>
    // (function() {
    //     var fromCurae = window.location.search.includes('from_curae=1') || 
    //                     sessionStorage.getItem('from_curae') === '1';
    //     if (fromCurae) {
    //         document.body.setAttribute('data-hide-header', 'true');
    //     }
    // })();
</script>
<!--*****-->

<?php 
$banner_settings = get_field('banner_settings');

$heading       = !empty($banner_settings['heading']) ? $banner_settings['heading'] : '';
$small_heading = !empty($banner_settings['small_heading']) ? $banner_settings['small_heading'] : '';
$image         = !empty($banner_settings['image']) ? $banner_settings['image'] : '';
$content       = !empty($banner_settings['content']) ? $banner_settings['content'] : '';
$button_label  = !empty($banner_settings['button_label']) ? $banner_settings['button_label'] : '';
$button_link   = !empty($banner_settings['button_link']) ? $banner_settings['button_link'] : '';
?>

<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo esc_url(!empty($image['url']) ? $image['url'] : get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>');">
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

<?php
global $post;

$parent_slug = 'curaechoice';
$show_breadcrumb = true;

if ($post && $post->post_parent) {
    $parent = get_post($post->post_parent);

    if ($parent && $parent->post_name === $parent_slug) {
        $show_breadcrumb = false;
    }
}
?>

<?php if ($show_breadcrumb) : ?>
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" 
<?php if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url($image['url']); ?>');"
<?php } ?>>
<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo esc_url(!empty($image['url']) ? $image['url'] : get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>');"></section>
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

<?php if ($show_breadcrumb) : ?>
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
<?php endif; ?>

    </div>
  </div>
</section>


<section class="main-full-width content <?php echo strtolower( sanitize_html_class( get_the_title() ) ); ?>">
    <div class="container">
        <div class="ms-md-3">
   <?php the_content(); ?>
        </div>
    </div>
</section>

<?php if ( is_page( array( 45949, 45951, 37124, 45963, 45955 ) ) ) { ?>

<?php get_footer('choice'); ?>

<?php } else { ?>

<?php get_footer(); ?>

<?php } ;?>