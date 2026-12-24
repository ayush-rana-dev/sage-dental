<?php
/**
 * Template for displaying 404 pages (Not Found)
 *
 * @package WordPress
 * @subpackage Twenty_Ten
 * @since Twenty Ten 1.0
 */

get_header(); ?>
<section class="inner-banner-main desktop-banner" 
  style="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2026/03/image-13-3-2.jpg');">
  <div class="container_main">
    <div class="wrapper">
        <h1>404</h1>
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>

    </div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" 
  style="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2026/03/image-13-3-2.jpg');">
  <div class="container_main">
    <div class="wrapper">
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>

    </div>
  </div>
</section>


<section class="content-four-zero-four">
	<div class="container">
		<div class="row align-items-center four-zero-four">

<div class="col-md-6">
			<div id="post-0" class="post error404 not-found">
				<h2 class="h2">404...The Page Is Not Found</h2>
				<div class="entry-content">
					<p class="small-p">It appears that the page you were looking for is not here. It may have moved, or was a bad link. Please go to our home page and, hopefully, you find what you were looking for.</p>
					<?php //get_search_form(); ?>
					<div class="btn-wpper">
					<a href="<?php echo home_url(); ?>" class="animate-btn-main" aria-label="animated button"><span class="text">Go Home</span><svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
					</div>
				</div><!-- .entry-content -->
			</div><!-- #post-0 -->
			</div>
			<div class="col-md-6">
			    <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/10/TMDTMJ-Treatment-1.png" alt="four-zero-four">
			    </div>

		</div><!-- #content -->
	</div><!-- #container -->
	</section>
	<script type="text/javascript">
		// Focus on search field after it has loaded.
		document.getElementById('s') && document.getElementById('s').focus();
	</script>

<?php get_footer(); ?>
