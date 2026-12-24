<?php get_header(); ?>


 <?php 
        if ( have_posts() ) : 
            while ( have_posts() ) : the_post(); 
        ?>


<!--<section class="inner-banner-main" -->
<!--  style="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2026/01/Rectangle-59.png');">-->
<!--  <div class="container_main">-->
<!--    <div class="wrapper">-->
<!--        <h1><?php the_title(); ?></h1>-->



<!--      <div class="breadcrumb-wrap">-->
<!--        <?php //echo do_shortcode('[custom_breadcrumbs]'); ?>-->
<!--      </div>-->

<!--    </div>-->
<!--  </div>-->
<!--</section>-->
<section class="dentist-profile-section new-sec-destrion">
    <div class="container">
       
            <div class="row">
                
                <!-- Left: Dentist Content -->
                <div class="col-md-8 dentist-content">
                    <h1><?php the_title(); ?></h1>
                    <div class="dental_heading"><h2 class="h2"><?php echo get_field('dental_heading');?></h2></div>
                    <?php if ( get_field('designation') ) : ?>
                        <h5><?php the_field('designation'); ?></h5>
                    <?php endif; ?>

                    <div class="dentist-bio">
                        <?php the_content(); ?>
                    </div>
                </div>

                <!-- Right: Dentist Image -->
                <div class="col-md-4 dentist-image">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="image-wrapper">
                            <?php the_post_thumbnail('large', ['alt' => get_the_title(), 'class' => 'img-fluid rounded-circle']); ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        
    </div>
</section>
<?php 
            endwhile; 
        endif; 
        ?>

<?php get_footer(); ?>
