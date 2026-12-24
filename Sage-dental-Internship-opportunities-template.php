<?php 
/**
Template Name: Sage dental internship Opportunities 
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


<?php

    $banner_section = get_field('banner_section');
    $banner_image = $banner_section ['banner_image'];
    $banner_heading = $banner_section ['banner_heading'];
   

?>
    <section class="intership-sec padding-bottom-sec">
        <div class="container">
            <div class="row">
                <div class="row intership-logo text-center">
                    <?php if(!empty($banner_image['url'])): ?>
                    <img src="<?php echo $banner_image['url']; ?>" alt="<?php echo $banner_heading ?>" aria-hidden="true">
                    <?php endif; ?>
                    <?php if(!empty($banner_heading)): ?>
                    <h5 class="five-zero"><?php echo $banner_heading; ?></h5>
                    <?php endif; ?>
                </div>

                <?php

    $summary_section = get_field('summary_section');
    $summary_text = $summary_section ['summary_text'];
    $summary_description = $summary_section ['summary_description'];
   

?>
                <div class="intership-grid-text">
                    <div class="row intership-text">
                        <div class="left">
                            <?php if(!empty($summary_text)): ?>
                            <strong><?php echo $summary_text; ?></strong>
                            <?php endif; ?>
                        </div>
                        <div class="right">
                            <?php if(!empty($summary_description)): ?>
                            <p><?php echo $summary_description; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php
    $why_choose_a_sage_section = get_field('why_choose_a_sage_section');
    $why_choose_a_sage_text = $why_choose_a_sage_section ['why_choose_a_sage_text'];
    $why_choose_a_sage_description = $why_choose_a_sage_section ['why_choose_a_sage_description'];
    ?>
                    <div class="row intership-text">
                        <div class="left">
                            <?php if(!empty($why_choose_a_sage_text)): ?>
                            <strong><?php echo $why_choose_a_sage_text; ?></strong>
                            <?php endif; ?>

                        </div>
                        <div class="right">
                            <?php if(!empty($why_choose_a_sage_description)): ?>
                            <?php echo $why_choose_a_sage_description; ?>
                            <?php endif; ?>
                        </div>
                    </div>


                    <?php
     $internship_section = get_field('internship_section');
    $internship_text = $internship_section ['internship_text'];
    $internship_sub_heading = $internship_section ['internship_sub_heading'];
    $internship_description = $internship_section ['internship_description'];
    ?>

                    <div class="row intership-text">
                        <div class="left">
                            <?php if(!empty($internship_text)): ?>
                            <strong><?php echo $internship_text; ?></strong>
                            <?php endif; ?>
                        </div>
                        <div class="right">
                            <?php if(!empty($internship_sub_heading)): ?>
                            <p><?php echo $internship_sub_heading; ?></p>
                            <?php endif; ?>


                            <?php if(!empty($internship_description)): ?>
                            <?php echo $internship_description; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="iner-pages intern-form">
                    <?php the_content() ?>
                </div>
            </div>
        </div>
    </section>

<?php get_footer();
?>