<?php 
/*
Template Name: Radio Russian
*/
get_header();
?>

<?php

    $radio_russian_group = get_field('radio_russian_group');
    $services_type = $radio_russian_group['services_type'];
    $services_title = $radio_russian_group['services_title'];
    $services_link = $radio_russian_group['services_link'];
    $services_image = $radio_russian_group['services_image'];
    $services_name = $radio_russian_group['services_name'];
    $services_short_content = $radio_russian_group['services_short_content'];
    $checkups_content = $radio_russian_group['checkups_content'];
    $cleanings_content = $radio_russian_group['cleanings_content'];
    $cleanings_cta_button = $radio_russian_group['cleanings_cta_button'];
    $services_large_content = $radio_russian_group['services_large_content'];
?>

<div class="main-wrapper">
    <section class="taxo-services-category single-post dental-single-detail-post">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="post-wrap-title">
                  <h5><?php echo $services_type;?></h5>
                  </div>
                  <h2 class="mb-20"><?php echo $services_title;?></h2>
                  <a href="<?php echo $services_link['url'];?>" class="site-btn fill-btn justify-self-start" aria-label="<?php echo $services_link['title'];?>"><?php echo $services_link['title'];?></a>
                
            </div>
            <div class="col-md-6">
                
            <div class="post-image"><img src="<?php echo $services_image['url'];?>" class="img-fluid wp-post-image" alt="<?php echo $services_title;?>" aria-hidden="true"></div>
            </div>
        </div>
    </div>
</section>

<div class="taxo-services-description">
    <div class="container">
        <h2 class="three-six mb-20"><?php echo $services_name; ?></h2>
        <p><?php echo $services_short_content;?></p>
    </div>
</div>

<div class="divider">
    <div class="container">
        
    </div>
</div>

<div class="tax-service-content">
    <div class="container">
        <p>
            <?php echo $checkups_content; ?>
            <?php echo $cleanings_content; ?>
            <a href="<?php $cleanings_cta_button['url']; ?>" class="site-btn fill-btn justify-self-start mb-20" aria-label="<?php echo $cleanings_cta_button['title']; ?>"><?php echo $cleanings_cta_button['title']; ?></a>
            <?php echo $services_large_content; ?>

        </p>
    </div>
</div>
</div>
<?php
$healthier_factoring_group = get_field('healthier_factoring_group');
$side_image = $healthier_factoring_group['side_image'];
$heading = $healthier_factoring_group['heading'];
$content = $healthier_factoring_group['content'];
?>
<section class="news-letter define_float">
    <div class="container">
        <div class="row news-letter-wrap-up">
            <div class="col-md-6 mb-5">
                <div class="newsletter-img">
                    <?php if (!empty($side_image)): ?>
                        <img src="<?php echo $side_image['url'];   ?>" alt="<?php echo $heading; ?>" aria-hidden="true" class="img-fluid">
                </div>
            </div>
        <?php endif; ?>
        <div class="col-md-6">
            <div class="newsletter-form">
                <?php if (!empty($heading)): ?>
                    <h2 class="h2"><?php echo $heading; ?></h2>
                <?php endif; ?>
                <?php if (!empty($content)): ?>
                    <p><?php echo $content;  ?></p>
                <?php endif; ?>
            </div>
        </div>
        </div>
    </div>
</section>
</div>




<?php 
get_footer();
?>