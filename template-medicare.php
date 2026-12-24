<?php
/**  Template Name: Medicare
**/
get_header();
?>


<?php $img = get_field('image', $term);  ?>
<section   class="inner-banner-main desktop-banner" 
  style="<?php if ( ! empty( $img['url'] ) ) { ?>
    background-image: url('<?php echo $img['url']; ?>');
  <?php } ?>"
>
    <div class="container_main">
        <div class="wrapper">
                  <!--<h5><php the_title();?></h5>-->
                  <h5><?php echo get_field('eye_bro_dental_service', $term); ?></h5>
                  <h1><?php echo get_field('content_name', $term);?></h1>
                  <p class="small-p"><?php echo get_field('content_summary' ,$term);?></p>

   <?php 
$cta_link = get_field('cta_link', $term);
$button_content = get_field('button_content', $term);

if ( !empty($cta_link) && !empty($button_content) ) : 
?>
    <div class="btn-wpper">
        <a href="<?php echo esc_url($cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_html($button_content); ?>">
            <span class="text">
                <?php echo esc_html($button_content); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                </svg>
            </span>
        </a>
    </div>
<?php endif; ?>
   <div class="breadcrumb-wrap">
<?php echo do_shortcode('[custom_breadcrumbs]'); ?>
</div>
            </div>
    </div>
</section>

<section   class="inner-banner-main mobile-banner" 
  style="<?php if ( ! empty( $img['url'] ) ) { ?>
    background-image: url('<?php echo $img['url']; ?>');
  <?php } ?>"
>
    <div class="container_main">
        <div class="wrapper">
                  <!--<h5><php the_title();?></h5>-->
                  <h5><?php echo get_field('eye_bro_dental_service', $term); ?></h5>
                  
                  <p class="small-p"><?php echo get_field('content_summary' ,$term);?></p>

   <?php 
$cta_link = get_field('cta_link', $term);
$button_content = get_field('button_content', $term);

if ( !empty($cta_link) && !empty($button_content) ) : 
?>
    <div class="btn-wpper">
        <a href="<?php echo esc_url($cta_link); ?>" class="animate-btn-main" aria-label="<?php echo esc_html($button_content); ?>">
            <span class="text">
                <?php echo esc_html($button_content); ?>
                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
                    <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
                </svg>
            </span>
        </a>
    </div>
<?php endif; ?>
   <div class="breadcrumb-wrap">
<?php echo do_shortcode('[custom_breadcrumbs]'); ?>
</div>
            </div>
    </div>
</section>


<?php
$section = get_field('service_scroll_section');

if ($section && !empty($section['scroll_rows'])) :
?>

<section class="service-page-scroll-sec secroll_sec_new medicare-scroll-sec">
  <div class="container_main">
    <div class="main_wrapper">
       
      <?php 
      $count = 0;
      ?>
          <?php foreach ($section['scroll_rows'] as $row) :
            $count++;

        $layout = strtolower(str_replace(' ', '_', $row['row_layout']));

        $image     = $row['row_image'];
        $heading   = $row['heading'];
        $desc      = $row['description'];
        $btn_text  = $row['button_text'];
        $btn_link  = $row['button_link'];
        $show_icon = $row['show_icon'];
        $icon_pos  = $row['icon_position'];
        $svg_icon  = $row['svg_icon'];
        $add_svg_line = $row['add_svg_line'];
        $blank_line_svg= $row['blank_line_svg'];
        $fill_line_svg = $row['fill_line_svg'];
      ?>
      <div class="main-row row-count-<?php echo $count; ?>">
        <?php  if ($add_svg_line) : ?>
    <div class="svg-wrap-new">
        <?php echo $blank_line_svg; ?>
        <?php echo $fill_line_svg; ?>
    </div>
<?php endif; ?>
        <div class="left">
          <?php if ($layout === 'image_left') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_html($heading); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
              <h2 class="h2"><?php echo $heading; ?></h2>
              <p class="small-p"><?php echo $desc; ?></p>

              <?php if ($btn_text && $btn_link) : ?>
                <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"><?php echo esc_html($btn_text); ?></span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="right">
          <?php if ($layout === 'image_right') : ?>
            <?php if (!empty($image['url'])) : ?>
              <div class="img-div">
                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_html($heading); ?>" aria-hidden="true">
              </div>
            <?php endif; ?>
          <?php else : ?>
            <div class="inro">
              <h2 class="h2"><?php echo $heading; ?></h2>
              <p class="small-p"><?php echo $desc; ?></p>

              <?php if ($btn_text && $btn_link) : ?>
                 <div class="btn-wpper">
                <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                  <span class="text"> <?php echo esc_html($btn_text); ?> </span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg>
                </a>
              </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($show_icon && $svg_icon) : ?>
          <span class="icon-comon icon_<?php echo esc_attr($icon_pos); ?>">
            <?php echo $svg_icon; ?>
          </span>
        <?php endif; ?>

      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<?php endif; ?>

<section class="smile-sec dentistry_sec_2 medicare-smile-sec">
    <div class="container_main">
        <?php
        $list_smile_group_medicare = get_field('list_smile_group_medicare');
        $smile_heading_medicare = $list_smile_group_medicare['smile_heading_medicare'];
        $cta_text_medicare = $list_smile_group_medicare['cta_text_medicare'];
        $cta_link = $list_smile_group_medicare['cta_link'];
        ?>
        <div class="row smile-wrap gy-md-0 gy-4">
            <div class="fisrt-data-head-related">
              <?php if(!empty($smile_heading_medicare)) : ?>
            <h2 class="h2 text-white"><?php echo $smile_heading_medicare; ?></h2>
            <?php endif; ?>
             <?php if (!empty($cta_link) && !empty($cta_text_medicare)): ?>
            <div class="btn-wpper desktop_den">
            <a href="<?php echo $cta_link; ?>" class="animate-btn-main" aria-label="<?php echo $cta_text_medicare; ?>"><span class="text"><?php echo $cta_text_medicare; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
       <?php endif; ?>
            </div>
            	<?php 
			if ($list_smile_group_medicare && !empty($list_smile_group_medicare['smile_row_repeater_medicare'])):
				foreach ($list_smile_group_medicare['smile_row_repeater_medicare'] as $list_item):

					$smile_image_medicare = $list_item['smile_image_medicare'] ?? '';
					$smile_title_medicare = $list_item['smile_title_medicare'] ?? '';
					$smile_content = $list_item['smile_content'] ?? '';
			?>
            <div class="col-md-6">
                <div class="wrap-list-smile">
                    <?php if(!empty($smile_image_medicare['url'])) : ?>
                    <img src="<?php echo $smile_image_medicare['url']; ?>" alt="Simple Doctor" class="img-fluid" aria-hidden="true">
                     <?php endif; ?>
                    <?php if(!empty($smile_title_medicare)) : ?>
                    <h4><?php echo $smile_title_medicare; ?></h4>
                     <?php endif; ?>
                    <?php if(!empty($smile_content)) : ?>
                    <p class="small-p"><?php echo $smile_content; ?></p>
                     <?php endif; ?>
                </div>
            </div>
            <?php
            	endforeach;
			endif;
            ?>
           
        </div>
        <div class="btn-wpper white_wraper white_wraper_text mobile_den ">
            <a href="<?php echo $cta_link; ?>" class="animate-btn-main" aria-label="<?php echo $cta_text_medicare; ?>"><span class="text"><?php echo $cta_text_medicare; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
    </div>
</section> 

 <section class="service-page-scroll-sec secroll_sec_new preventative-dentistry medicare-insaurance-sec">
    <div class="container_main">
        <div class="main_wrapper">
                <?php
            $brighter_group_medicare = get_field('brighter_group_medicare');
            $brighter_heading_medicare = $brighter_group_medicare['brighter_heading_medicare'];
            $brighter_content_medicare = $brighter_group_medicare['brighter_content_medicare'];
            $brighter_cta_text_medicare = $brighter_group_medicare['brighter_cta_text_medicare'];
            $brighter_cta_link_medicare = $brighter_group_medicare['brighter_cta_link_medicare'];
            $brighter_image = $brighter_group_medicare['brighter_image'];
            ?>
            
       <div class="main-row row-count-2">
            <div class="left">
                <div class="inro">
                     <?php if(!empty($brighter_heading_medicare)) : ?>
                    <h2 class="h2"><?php echo $brighter_heading_medicare; ?></h2>
                    <?php endif; ?>
                     <?php if(!empty($brighter_content_medicare)) : ?>
                    <p class="small-p"><?php echo $brighter_content_medicare; ?></p>
                    <?php endif; ?>
                    <?php if (!empty($brighter_cta_link_medicare) && !empty($brighter_cta_text_medicare)): ?>
                    <div class="btn-wpper">
            <a href="<?php echo $brighter_cta_link_medicare; ?>" class="animate-btn-main" aria-label="<?php echo $brighter_heading_medicare; ?>"><span class="text"><?php echo $brighter_cta_text_medicare; ?></span> <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true">
            <path d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z" fill="white"></path>
          </svg></a>
            </div>
            <?php endif; ?>
                </div>
            </div>
                 <div class="right">
                <div class="img-div">
                     <?php if(!empty($brighter_image['url'])) : ?>
                    <img src="<?php echo $brighter_image['url']; ?>" alt="<?php echo $brighter_image['alt']; ?>" class="img-fluid" aria-hidden="true">
                     <?php endif; ?>
                </div>
            </div>
            </div>
            
        
        
        </div>
    </div>
</section>


<?php
$frequently_asked_questions_section = get_field('faqs_settings');
$faq_heading = $frequently_asked_questions_section['heading'];
$faq_questions_and_answer = $frequently_asked_questions_section['faqs'];
?>
<section class="about-faq-section faq-medicare">
  <div class="container_main">
    <?php if (!empty($faq_heading)): ?>
      <h2 class="h2"><?php echo esc_html($faq_heading); ?></h2>
    <?php endif; ?>

    <?php if (!empty($faq_questions_and_answer)): ?>
      <div class="accordion about-accordian medicare-accordian" id="faqAccordion">
        <?php
        $faq_index = 1; // To generate unique IDs
        foreach ($faq_questions_and_answer as $faq_item):
          $faq_question = $faq_item['question'];
          $faq_answer = $faq_item['answers'];
          ?>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" aria-label="accordion button"
                data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq_index; ?>" aria-expanded="false">
                <?php echo esc_html($faq_question); ?>
              </button>
            </h2>
            <div id="faq<?php echo $faq_index; ?>" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                <?php echo wp_kses_post($faq_answer); ?>
              </div>
            </div>
          </div>
          <?php $faq_index++; endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>





<?php 
$medicare_review_setting = get_field('medicare_review_setting');
$heading = $medicare_review_setting['heading'];
$medicare_reviews = $medicare_review_setting['medicare_reviews'];

?>

<section class="testimonial_sec">
  <div class="container container_main">
    <div class="testmonial_slider_main">

      <div class="left">
          <div class="quoto-svg">
              <svg xmlns="http://www.w3.org/2000/svg" width="88" height="75" viewBox="0 0 88 75" fill="none" aria-hidden="true">
<path opacity="0.2" d="M0 37.4617V74.9234H37.4617V37.4617H12.4873C12.4873 23.6911 23.6911 12.4873 37.4617 12.4873V0C16.8041 0 0 16.8041 0 37.4617ZM87.4105 12.4873V0C66.7529 0 49.9488 16.8041 49.9488 37.4617V74.9234H87.4105V37.4617H62.4361C62.4361 23.6911 73.6399 12.4873 87.4105 12.4873Z" fill="#EBE59A"/>
</svg>
          </div>
        <h2 class="h2"><?php if($heading) { echo $heading; } else { ?> It's Easy To See Why People Love Sage Dental <?php } ?></h2>

        <div class="slider_btn desktop-btn">
           <button class="left_arrow slick_btn"
            aria-label="slick left arrow" ><svg
              xmlns="http://www.w3.org/2000/svg"
              width="60"
              height="60"
              viewBox="0 0 60 60"
              fill="none" aria-hidden="true">
              <rect
                x="0.5"
                y="0.5"
                width="59"
                height="59"
                rx="9.5"
                stroke="white" />
              <path
                d="M34.6208 39.2412L25.3792 29.9995L34.6208 20.7578"
                stroke="white"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round" /></svg
          ></button>
          <button class="right_arrow slick_btn"
            aria-label="slick right arrow"><svg
              xmlns="http://www.w3.org/2000/svg"
              width="60"
              height="60"
              viewBox="0 0 60 60"
              fill="none">
              <rect
                x="0.5"
                y="0.5"
                width="59"
                height="59"
                rx="9.5"
                stroke="white" />
              <path
                d="M25.3792 39.2412L34.6208 29.9995L25.3792 20.7578"
                stroke="white"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round" /></svg
          ></button>
        </div>
      </div>

      <div class="right">
        <div class="testimonial_slider">

<?php

foreach($medicare_reviews as $review) {
    $reviewer_name  = $review['reviwer_name']; 
    $review_content = $review['review_content'];
    $rating         = $review['rating'];
?>

 <div class="slide">
            <div class="infor">
              <div class="slide_inner">
                <div class="wrapper">
                  <div class="img"
                    >
                      <?php if ($profile_image['url']): ?>
            <!--<img src="<?php echo $profile_image['url']; ?>" aria-hidden="true"  alt="<?php echo $reviewer_name; ?>" />-->
          <?php endif; ?>
          </div>
                  <div class="disc">
                    <p
                      ><?php echo $review_content; ?></p
                    >
                    <div class="start">
                        <?php
            $rating = is_numeric($rating) ? (int)$rating : 0;
            for ($i = 1; $i <= 5; $i++) :
            ?>
                      <span
                        ><svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="22"
                          height="21"
                          viewBox="0 0 22 21"
                          fill="none" aria-hidden="true">
                          <path
                            d="M10.767 0L13.3087 7.82265H21.5339L14.8796 12.6573L17.4213 20.48L10.767 15.6453L4.11261 20.48L6.65434 12.6573L0 7.82265H8.22522L10.767 0Z"
                            fill="<?php echo $i <= $rating ? '#FFCD7D' : '#E0E0E0'; ?>" /></svg
                      ></span>
                      <?php endfor; ?>
                     
                    </div>
                    <div class="client">
                      <h4><?php echo esc_html($reviewer_name); ?></h4>
                      <!--<h6><?php //echo esc_html($review_date); ?></h6>-->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

 
<?php
}
?>

        </div> <!-- testimonial_slider -->
        <div class="slider_btn responsive-btn">
           <button class="left_arrow slick_btn"
            aria-label="left arrow slick" ><svg
              xmlns="http://www.w3.org/2000/svg"
              width="60"
              height="60"
              viewBox="0 0 60 60"
              fill="none" aria-hidden="true">
              <rect
                x="0.5"
                y="0.5"
                width="59"
                height="59"
                rx="9.5"
                stroke="white" />
              <path
                d="M34.6208 39.2412L25.3792 29.9995L34.6208 20.7578"
                stroke="white"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round" /></svg
          ></button>
          <button class="right_arrow slick_btn"
            aria-label="right arrow slick"><svg
              xmlns="http://www.w3.org/2000/svg"
              width="60"
              height="60"
              viewBox="0 0 60 60"
              fill="none" aria-hidden="true">
              <rect
                x="0.5"
                y="0.5"
                width="59"
                height="59"
                rx="9.5"
                stroke="white" />
              <path
                d="M25.3792 39.2412L34.6208 29.9995L25.3792 20.7578"
                stroke="white"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round" /></svg
          ></button>
        </div>
      </div> <!-- right -->
    </div> <!-- testmonial_slider_main -->
  </div> <!-- container -->
</section>








<?php get_footer(); ?>