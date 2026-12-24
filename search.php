<?php
/**
 * Template for displaying Search Results pages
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
        <h1>Search</h1>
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


		<div class="container">
			<div class="row search-set">

<?php if ( have_posts() ) : ?>
				<h1 class="page-title">
				<?php
				/* translators: %s: Search query. */
				printf( __( 'Search Results for: %s', 'twentyten' ), '<span>' . get_search_query() . '</span>' );
				?>
				</h1>
				<?php
				/*
				 * Run the loop for the search to output the results.
				 * If you want to overload this in a child theme then include a file
				 * called loop-search.php and that will be used instead.
				 */
				get_template_part( 'loop', 'search' );
				?>
<?php else : ?>
				<div id="post-0" class="post no-results not-found">
					<h2 class="entry-title"><?php _e( 'Nothing Found', 'twentyten' ); ?></h2>
					<div class="entry-content">
						<p><?php _e( 'Sorry, but nothing matched your search criteria. Please try again with some different keywords.', 'twentyten' ); ?></p>
						<?php get_search_form(); ?>
					</div><!-- .entry-content -->
				</div><!-- #post-0 -->
<?php endif; ?>
			</div><!-- #content -->
		</div><!-- #container -->
		</section>

<?php get_sidebar(); ?>
<?php get_footer(); ?>
