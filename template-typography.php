<?php
/*
Template Name: Typography
*/
get_header();
?>
<div class="main-wrapper">
    <section class="typography">
     <div class="container">
         <h1><?php  echo get_the_title(); ?></h1>
        <?php the_content() ?>
        </div>
    </section>
</div>
<?php
get_footer();
?>