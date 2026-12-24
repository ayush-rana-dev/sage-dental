<?php
/**
 * Template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package WordPress
 * @subpackage Sage
 * @since Sage 1.0
 */
?>
<?php if ( is_page( array( 45949, 45951, 37124, 37126, 45949, 45947 ) ) ) { ?>

<?php get_header('choice'); ?>

<?php } else { ?>

<?php get_header(); ?>

<?php } ;?>

<!--Hide Navigation in header when come from Curaechoice , 29 April 2026 *****-->
<script>

</script>
<style>
    body[data-hide-header="true"] header.main-new-header .nav_links,
    body[data-hide-header="true"] header.main-new-header .main-btn,
    body[data-hide-header="true"] header.main-new-header .mobile-toggle-main {
        display: none !important;
    }
</style>
<script>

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

<section class="inner-banner-main desktop-banner" 
<?php //if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url(!empty($image['url']) ? $image['url'] : get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>');"
<?php //} ?>>
  <div class="container_main">
    <div class="wrapper desktop-wrapper">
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
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>">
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
<?php //if(!empty($image['url'])) { ?>
  style="background-image: url('<?php echo esc_url(!empty($image['url']) ? $image['url'] : get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>');"
 <?php //} ?>
  <div class="container_main">
    <div class="wrapper desktop-wrapper">
        <?php if(!empty($small_heading)) { ?>
<h5><?php echo $small_heading; ?></h5>
<?php } ?>


      <?php if(!empty($content)) { ?>
        <p class="small-p"><?php echo $content; ?></p>
      <?php } ?>

      <?php if(!empty($button_link) && !empty($button_label)) { ?>
        <div class="btn-wpper">
          <a class="animate-btn-main" href="<?php echo esc_url($button_link); ?>">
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

<section class="defult-pages-no-template">
		<div class="container">
		    
			<div class="content iner-pages" role="main">

			<?php
			/*
			 * Run the loop to output the page.
			 * If you want to overload this in a child theme then include a file
			 * called loop-page.php and that will be used instead.
			 */
			get_template_part( 'loop', 'page' );
				
			?><!-- Begin Accessible Web Feedback Form Snippet -->
<!-- <script async defer
    id="aweb-feedback"
    type="text/javascript"
    src="https://ramp.accessibleweb.com/feedback/OvV3ifGw5UXx8D_cbX_jmWFxrJPIB7bsBJbi7e7Ehos/script.js"></script> -->
<!-- End Accessible Web Feedback Form Snippet -->

				
			</div><!-- #content -->
		</div><!-- #container -->
		</section>
<?php // get_sidebar(); ?>

<?php if ( is_page( array( 45949, 45951, 37124, 37126, 45949, 45947 ) ) ) { ?>

<?php get_footer('choice'); ?>

<?php } else { ?>

<?php get_footer(); ?>

<?php } ;?>
