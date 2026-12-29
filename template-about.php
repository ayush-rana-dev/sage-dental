<?php
/*
Template Name: About
*/
get_header();

$about_hide_decorative = static function ($markup) {
  $out = preg_replace('/<svg\b(?![^>]*\baria-hidden)/i', '<svg aria-hidden="true" focusable="false"', (string) $markup);
  $out = preg_replace('/(<img\b[^>]*?)\s+alt=(["\']).*?\2/i', '$1 alt=""', $out);
  $out = preg_replace('/<img\b(?![^>]*\balt=)/i', '<img alt=""', $out);
  return preg_replace('/<img\b(?![^>]*\baria-hidden)/i', '<img aria-hidden="true"', $out);
};
?>
<?php
$about_banner_section = get_field('about_banner_section');
$background_image = $about_banner_section['background_image'];
$banner_heading = $about_banner_section['banner_heading'];
?>
<section class="inner-banner-main desktop-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper">
      <p class="about-banner-heading"><?php echo $banner_heading; ?></p>
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
    </div>
  </div>
</section>

<section class="inner-banner-main mobile-banner" style="background-image: url('<?php echo $background_image['url']; ?>');">
  <div class="container_main">
    <div class="wrapper">
      
      <div class="breadcrumb-wrap">
        <?php echo do_shortcode('[custom_breadcrumbs]'); ?>
      </div>
    </div>
  </div>
</section>

<?php
$about_community_section = get_field('about_community_section');
$about_community_image_main = $about_community_section['about_community_image_main'];
$about_community_image_small = $about_community_section['about_community_image_small'];
$get_start_image = $about_community_section['get_start_image'];
$average_patient_number = $about_community_section['average_patient_number'];
$average_patient_text = $about_community_section['average_patient_text'];
$rating = $about_community_section['rating'];
$about_community_title = $about_community_section['about_community_title'];
$about_community_content = $about_community_section['about_community_content'];
$about_community_description = $about_community_section['about_community_description'];
?>
<section class="about-community-section">
  <div class="container_main">
    <div class="about-community-wrap">

      <!-- LEFT SIDE -->
      <div class="left-side">
        <div class="wrapper">

          <div class="aniamte_logo_about">
            <span class="about-badge-inner">
              <span class="about-badge-label">Get Started Today</span>
              <svg class="arrow_svg" width="18" height="17" viewBox="0 0 28 26" fill="none"
                xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <path
                  d="M27.146 2.44333C27.1981 1.61654 26.57 0.904065 25.7433 0.851968L12.27 0.00301522C11.4432 -0.0490808 10.7307 0.57893 10.6786 1.40572C10.6265 2.23251 11.2545 2.94498 12.0813 2.99708L24.0576 3.7517L23.3029 15.728C23.2508 16.5547 23.8789 17.2672 24.7056 17.3193C25.5324 17.3714 26.2449 16.7434 26.297 15.9166L27.146 2.44333ZM0.991943 24.0829L1.9838 25.2081L26.6408 3.47426L25.6489 2.349L24.6571 1.22374L8.25822e-05 22.9576L0.991943 24.0829Z"
                  fill="white" />
              </svg>
            </span>
          </div>

          <div class="iner_left">
            <?php if (!empty($about_community_image_main['url'])): ?>
              <img src="<?php echo $about_community_image_main['url']; ?>" class="main-img"
                alt="" aria-hidden="true">
            <?php endif; ?>
            <?php if (!empty($get_start_image['url'])): ?>
              <div class="circle-badge">
                <img src="<?php echo $get_start_image['url']; ?>" class="circle-img"
                  alt="" aria-hidden="true">
              </div>
            <?php endif; ?>
          </div>

          <div class="inner-right">
            <?php if (!empty($about_community_image_small['url'])): ?>
              <img src="<?php echo $about_community_image_small['url']; ?>" class="small-img mb-3"
                alt="" aria-hidden="true">
            <?php endif; ?>

            <?php if (!empty($average_patient_number) || !empty($rating) || !empty($average_patient_text)): ?>
              <?php $rating = is_numeric($rating) ? (int) $rating : 0; ?>
              <div class="rating-card">
                <?php if (!empty($average_patient_number)): ?>
                  <p class="about-rating-number"><?php echo esc_html($average_patient_number); ?></p>
                <?php endif; ?>
                <div class="rating-stars" role="img" aria-label="<?php echo esc_attr(sprintf('%d out of 5 stars', $rating)); ?>">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <span>
                      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="21" viewBox="-1 -1 24 23" fill="none" aria-hidden="true" focusable="false">
                        <path
                          d="M10.767 0L13.3087 7.82265H21.5339L14.8796 12.6573L17.4213 20.48L10.767 15.6453L4.11261 20.48L6.65434 12.6573L0 7.82265H8.22522L10.767 0Z"
                          fill="<?php echo $i <= $rating ? '#1C689C' : '#EAF4FA'; ?>"
                          stroke="#1C689C" stroke-width="1.5" stroke-linejoin="round" />
                      </svg>
                    </span>
                  <?php endfor; ?>
                </div>
                <small class="text-muted">
                  <?php echo $average_patient_text; ?>
                </small>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>

      <!-- RIGHT SIDE -->
      <div class="right-side">
        <div class="main-iner">
          <?php if (!empty($about_community_title)): ?>
            <h1 class="about-label"><?php echo $about_community_title; ?></h1>
          <?php endif; ?>

          <?php if (!empty($about_community_content)): ?>
            <h2 class="h2 about-title">
              <?php echo $about_community_content; ?>
            </h2>
          <?php endif; ?>

          <?php if (!empty($about_community_description)): ?>
            <p class="about-text small-p">
              <?php echo $about_community_description; ?>
            </p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<?php
$why_choose_section = get_field('why_choose_section');

if (!empty($why_choose_section)):
  $why_choose_heading = $why_choose_section['why_choose_heading'];
  $why_choose_content = $why_choose_section['why_choose_content'];
  $why_choose_data_repeater = $why_choose_section['why_choose_data_repeater'];
  ?>
  <section class="why-choose-sec">
    <div class="container_main">

      <div class="text-center">
        <?php if (!empty($why_choose_heading)): ?>
          <h2 class="h2 text-center"><?php echo esc_html($why_choose_heading); ?></h2>
        <?php endif; ?>

        <?php if (!empty($why_choose_content)): ?>
          <p class="small-p text-center"><?php echo esc_html($why_choose_content); ?></p>
        <?php endif; ?>
      </div>

      <div class="main_wrapper">
        <?php if (!empty($why_choose_data_repeater) && is_array($why_choose_data_repeater)): ?>
          <?php foreach ($why_choose_data_repeater as $index => $item):
            $cart_image = !empty($item['why_choose_cart_image']) ? $item['why_choose_cart_image']['url'] : '';
            $cart_title = !empty($item['why_choose_cart_title']) ? $item['why_choose_cart_title'] : '';
            $cart_content = !empty($item['why_choose_cart_content']) ? $item['why_choose_cart_content'] : '';
            ?>
            <div class="main-row row_<?php echo $index + 1; ?>">
              <div class="left">
                <?php if ($cart_image): ?>
                  <div class="img-div">
                    <img src="<?php echo esc_url($cart_image); ?>" alt=""
                      aria-hidden="true">
                  </div>
                <?php endif; ?>
              </div>

              <div class="right">
                <div class="wrap-content-cart">
                  <?php if ($cart_title): ?>
                    <h3><?php echo esc_html($cart_title); ?></h3>
                  <?php endif; ?>

                  <?php if ($cart_content): ?>
                    <p class="small-p"><?php echo esc_html($cart_content); ?></p>
                  <?php endif; ?>

                  <?php if (!empty($item['why_choose_button_text']) && !empty($item['why_choose_button_link'])): ?>
                    <div class="btn-wpper">
                      <a class="animate-btn-main" href="<?php echo esc_url($item['why_choose_button_link']); ?>"
                        aria-label="<?php echo esc_attr($item['why_choose_button_text']); ?>">
                        <span class="text"><?php echo esc_html($item['why_choose_button_text']); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
                          <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white" />
                        </svg>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>
<?php endif; ?>


<?php
$section = get_field('about_scroll_section');
if ($section && !empty($section['scroll_rows'])):
  ?>
  <section class="affordability-page service-page-scroll-sec scroll_sec secroll_sec_new">
    <div class="container_main">
      <div class="main_wrapper">
        <?php foreach ($section['scroll_rows'] as $row):

          $layout = strtolower(str_replace(' ', '_', $row['row_layout']));

          $image = $row['row_image'];
          $heading = $row['heading'];
          $desc = $row['description'];
          $btn_text = $row['button_text'];
          $btn_link = $row['button_link'];
          $show_icon = $row['show_icon'];
          $icon_pos = $row['icon_position'];
          $svg_icon = $row['svg_icon'];
          $add_svg_line = $row['add_svg_line'];
          $blank_line_svg = $row['blank_line_svg'];
          $fill_line_svg = $row['fill_line_svg'];
          ?>
          <div class="main-row">
            <?php if ($add_svg_line): ?>
              <div class="svg-wrap-new" aria-hidden="true">
                <?php echo $about_hide_decorative($blank_line_svg); ?>
                <?php echo $about_hide_decorative($fill_line_svg); ?>
              </div>
            <?php endif; ?>
            <div class="left">
              <?php if ($layout === 'image_left'): ?>
                <?php if (!empty($image['url'])): ?>
                  <div class="img-div">
                    <img src="<?php echo esc_url($image['url']); ?>" alt=""
                      aria-hidden="true">
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="inro">
                  <h2 class="h2"><?php echo $heading; ?></h2>
                  <p class="small-p"><?php echo $desc; ?></p>

                  <?php if ($btn_text && $btn_link): ?>
                    <div class="btn-wpper">
                      <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                        <span class="text"><?php echo esc_html($btn_text); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
                          <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                        </svg>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <div class="right">
              <?php if ($layout === 'image_right'): ?>
                <?php if (!empty($image['url'])): ?>
                  <div class="img-div">
                    <img src="<?php echo esc_url($image['url']); ?>" alt=""
                      aria-hidden="true">
                  </div>
                <?php endif; ?>
              <?php else: ?>
                <div class="inro">
                  <h2 class="h2"><?php echo $heading; ?></h2>
                  <p class="small-p"><?php echo $desc; ?></p>

                  <?php if ($btn_text && $btn_link): ?>
                    <div class="btn-wpper">
                      <a class="animate-btn-main" href="<?php echo esc_url($btn_link['url']); ?>" aria-label="<?php echo esc_html($btn_text); ?>">
                        <span class="text"><?php echo esc_html($btn_text); ?></span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="15" viewBox="0 0 23 15" fill="none" aria-hidden="true" focusable="false">
                          <path
                            d="M22.496 8.07112C22.8865 7.6806 22.8865 7.04743 22.496 6.65691L16.132 0.292946C15.7415 -0.0975785 15.1083 -0.0975785 14.7178 0.292946C14.3273 0.68347 14.3273 1.31664 14.7178 1.70716L20.3747 7.36401L14.7178 13.0209C14.3273 13.4114 14.3273 14.0446 14.7178 14.4351C15.1083 14.8256 15.7415 14.8256 16.132 14.4351L22.496 8.07112ZM0 7.36401V8.36401H21.7889V7.36401V6.36401H0V7.36401Z"
                            fill="white"></path>
                        </svg>
                      </a>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>

            <?php if ($show_icon && $svg_icon): ?>
              <span class="icon-comon icon_<?php echo esc_attr($icon_pos); ?>" aria-hidden="true">
                <?php echo $about_hide_decorative($svg_icon); ?>
              </span>
            <?php endif; ?>

          </div>

        <?php endforeach; ?>

      </div>
    </div>
  </section>

<?php endif; ?>

<?php
$important_tips_section = get_field('important_tips_section');

if (!empty($important_tips_section && !empty($important_tips_section['important_tips_heading']))):
  $important_tips_heading = !empty($important_tips_section['important_tips_heading']) ? $important_tips_section['important_tips_heading'] : '';
  $important_tips_data_repeater = !empty($important_tips_section['important_tips_data_repeater']) ? $important_tips_section['important_tips_data_repeater'] : [];
  ?>
  <section class="tips-section">
    <div class="container_main">
      <?php if ($important_tips_heading): ?>
        <h2 class="h2 text-center"><?php echo esc_html($important_tips_heading); ?></h2>
      <?php endif; ?>

      <?php if (!empty($important_tips_data_repeater) && is_array($important_tips_data_repeater)): ?>
        <div class="row tips-wrap">
          <?php foreach ($important_tips_data_repeater as $index => $item_tips):
            $tip_image = !empty($item_tips['important_tips_cart_image']) ? $item_tips['important_tips_cart_image'] : '';
            $tip_title = !empty($item_tips['important_tips_cart_title']) ? $item_tips['important_tips_cart_title'] : '';
            $tip_content = !empty($item_tips['important_tips_cart_content']) ? $item_tips['important_tips_cart_content'] : '';
            ?>
            <div class="col-md-6">
              <div class="tip-card">
                <?php if (!empty($tip_image['url'])): ?>
                  <div class="tip-icon">
                    <img src="<?php echo esc_url($tip_image['url']); ?>"
                      alt=""
                      aria-hidden="true">
                  </div>
                <?php endif; ?>

                <div>
                  <?php if ($tip_title): ?>
                    <h5><?php echo esc_html($tip_title); ?></h5>
                  <?php endif; ?>

                  <?php if ($tip_content): ?>
                    <p class="small-p"><?php echo esc_html($tip_content); ?></p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php
$frequently_asked_questions_section = get_field('frequently_asked_questions_section');
$faq_heading = $frequently_asked_questions_section['faq_heading'];
$faq_questions_and_answer = $frequently_asked_questions_section['faq_questions_and_answer'];
?>
<section class="about-faq-section">
  <div class="container_main">
    <?php if (!empty($faq_heading)): ?>
      <h2 class="h2"><?php echo esc_html($faq_heading); ?></h2>
    <?php endif; ?>

    <?php if (!empty($faq_questions_and_answer)): ?>
      <div class="accordion about-accordian" id="faqAccordion">
        <?php
        $faq_index = 1; // To generate unique IDs
        foreach ($faq_questions_and_answer as $faq_item):
          $faq_question = $faq_item['faq_question'];
          $faq_answer = $faq_item['faq_answer'];
          ?>
          <div class="accordion-item">
            <h3 class="accordion-header">
              <button class="accordion-button collapsed" type="button"
                id="faqBtn<?php echo $faq_index; ?>"
                data-bs-toggle="collapse" data-bs-target="#faq<?php echo $faq_index; ?>" aria-expanded="false"
                aria-controls="faq<?php echo $faq_index; ?>">
                <?php echo esc_html($faq_question); ?>
              </button>
            </h3>
            <div id="faq<?php echo $faq_index; ?>" class="accordion-collapse collapse"
              role="region" aria-labelledby="faqBtn<?php echo $faq_index; ?>" data-bs-parent="#faqAccordion">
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
get_footer();
?>