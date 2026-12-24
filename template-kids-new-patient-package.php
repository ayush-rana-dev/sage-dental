<?php 
/**
 Template Name: Kids New Patient Package
 **/
 get_header();
?>

<div class="main-wrapper">
	 <?php 
		    $banner_section = get_field('banner');
		    $banner_image = $banner_section['patient_banner_image_section'];
		    $banner_button = $banner_section['patient_banner_button'];
	$patient_banner = $banner_section['patient_banner'];
		    ?>
	<?php if(!empty($banner_image['url'])): ?>
    <section class="patient-bg" style="background-image: url(<?php echo $banner_image['url'] ?>)">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="patient-banner-content">
						<?php if(!empty($banner_image['url'])): ?>
                        <img src="<?php echo $patient_banner['url']; ?>" alt="Smiling child promoting Sage Dental kids new patient package" aria-hidden="true">
						<?php endif; ?>
						 <?php if ( !empty($banner_button['url']) && !empty($banner_button['title']) ) : ?>
                        <a class="site-btn fill-btn" href="<?php echo $banner_button['url'] ?>" aria-label="<?php echo $banner_button['title'] ?>"><?php echo $banner_button['title'] ?></a>
						<?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
	<?php endif; ?>
	
    <section class="about-choose-sec patient-service-sec">
        <div class="container">
			  <?php
        $service_group = get_field('about_choose-ec');
        $service_text = $service_group['about_tag'];
        $service_title = $service_group['about_heading'];
        $service_btn = $service_group['about_button'];
        ?>
            <div class="row">
                <div class="position-img">
                    <img src="<?php echo site_url(); ?>/wp-content/uploads/2025/10/Sage_Orthodontics_Kids_Circle_RGB.png.webp"
                        alt="<?php echo $service_title; ?>" aria-hidden="true">
                </div>
				<?php if( $service_text ): ?>
        <span class="subtile-text-small"><?php echo $service_text; ?></span>
        <?php endif; ?>
				 <?php if( $service_title ): ?>
                <h4 class="four-five"><?php echo $service_title; ?></h4>
				<?php endif; ?>
				<?php if ( !empty($service_btn['url']) && !empty($service_btn['title']) ) : ?>
                <a class="site-btn fill-btn" href="<?php echo $service_btn['url']; ?>" aria-label="<?php echo $service_btn['title']; ?>"><?php echo $service_btn['title']; ?></a>
				 <?php endif; ?>
            </div>
        </div>
    </section>
    <section class="grid-common-sec about-no-inusrances plus-no-inusrances">
        <div class="container">
 <?php
        $no_insurance = get_field('about_inusrances_section');
        $no_insurance_img = $no_insurance['about_inusrances_image_section'];
        $no_insurance_text = $no_insurance['about_inusrances_heading_section'];
        $no_insurance_content_one = $no_insurance['about_inusrances_text_section'];
        $no_insurance_second_content = $no_insurance['_about_inusrances_text_area_section'];
        $no_insurance_button = $no_insurance['_about_inusrances_button_section'];
        $no_insurance_image = $no_insurance['_about_inusrances_side_image_section'];
        
        ?>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="gird-cmn-left">
                            <?php if( $no_insurance_img['url'] ): ?>
			<img src="<?php echo $no_insurance_img['url']; ?>" alt=" <?php echo $no_insurance_text; ?>" aria-hidden="true">
			<?php endif; ?>
			<?php if( $no_insurance_text ): ?>
            <h2>
             <?php echo $no_insurance_text; ?>
            </h2>
            <?php endif; ?>
            <?php if( $no_insurance_content_one ): ?>
            <p>
              <?php echo $no_insurance_content_one; ?>
            </p>
            <?php endif; ?>
            <?php if( $no_insurance_second_content ): ?>
            <p>
             <?php echo $no_insurance_second_content; ?>
            </p>
            <?php endif; ?>
						       <?php if ( !empty($no_insurance_button['url']) && !empty($no_insurance_button['title']) ) : ?>
                        <a class="site-btn fill-btn" href="<?php echo $no_insurance_button['url']; ?>" aria-label="<?php echo $no_insurance_button['title']; ?>"><?php echo $no_insurance_button['title']; ?></a>
						<?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="gird-cmn-right">
                    </div>
					<img class="w-100" src="<?php echo $no_insurance_image['url']; ?>" alt=" <?php echo $no_insurance_text; ?>" aria-hidden="true">
                </div>
            </div>
        </div>
    </section>
    <section class="grid-common-sec plus-credit-sec">
        <div class="container">
				    <?php
        $finansing = get_field('about_financing_section');
        $financing_image = $finansing['about_financing_image_section'];
        $financing_text = $finansing['about_financing_tag'];
        $financing_heading = $finansing['about_financing_heading'];
        $financing_content = $finansing['about_financing_text'];
        $financing_button = $finansing['about_financing_button_'];
        ?>
			
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="gird-cmn-left">
                        <?php if( $financing_text ): ?>
							<span class="subtile-text"><?php echo $financing_text; ?></span>
							<?php endif; ?>
							<?php if( $financing_heading ): ?>
							<h2><?php echo $financing_heading; ?></h2>
							<?php endif; ?>
							<?php if( $financing_content ): ?>
							<p><?php echo $financing_content; ?></p>
							<?php endif; ?>
						<?php if ( !empty($financing_button['url']) && !empty($financing_button['title']) ) : ?>
                        <a class="site-btn fill-btn" href="<?php echo $financing_button['url']; ?>" aria-label="<?php echo $financing_button['title']; ?>"><?php echo $financing_button['title']; ?><svg class="long-arrow" xmlns="http://www.w3.org/2000/svg"
                                xmlns:xlink="http://www.w3.org/1999/xlink" id="Capa_1" x="0px" y="0px"
                                viewBox="0 0 512 512" style="enable-background: new 0 0 512 512" xml:space="preserve">
                                <g>
                                    <g>
                                        <path
                                            d="M506.134,241.843c-0.006-0.006-0.011-0.013-0.018-0.019l-104.504-104c-7.829-7.791-20.492-7.762-28.285,0.068    c-7.792,7.829-7.762,20.492,0.067,28.284L443.558,236H20c-11.046,0-20,8.954-20,20c0,11.046,8.954,20,20,20h423.557    l-70.162,69.824c-7.829,7.792-7.859,20.455-0.067,28.284c7.793,7.831,20.457,7.858,28.285,0.068l104.504-104    c0.006-0.006,0.011-0.013,0.018-0.019C513.968,262.339,513.943,249.635,506.134,241.843z">
                                        </path>
                                    </g>
                                </g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                                <g></g>
                            </svg></a>
						<?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="gird-cmn-right">
						 <?php if( $financing_image['url'] ): ?>
							<img class="w-100" src="<?php echo $financing_image['url']; ?>" alt="<?php echo $financing_heading; ?>" aria-hidden="true"> 
							<?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="dental-insurances-sec package-insurances-sec">
        <div class="container">
			<?php 
		    $most_insurances_accepted = get_field('most_insurances_accepted_');
		     $most_insurances_accepted_text = $most_insurances_accepted['most_insurances_accepted_text'];
        $most_insurances_accepted_heading = $most_insurances_accepted['most_insurances_accepted_heading'];
        $insurances_button = $most_insurances_accepted['insurances_button'];
        
			?>
            <div class="row">
                <div class="col-md-8">
                    <div class="insurances-inner-inner">
                        <div class="global-title-sec">
							 <?php if( $most_insurances_accepted_text ): ?>
							<span class="subtile-text-small"><?php echo $most_insurances_accepted_text; ?></span>
							<?php endif; ?>
							<?php if( $most_insurances_accepted_heading ): ?>
							<h4 class="four-five"><?php echo $most_insurances_accepted_heading; ?></h>
							<?php endif; ?>
                        </div>
                        <div class="row logo-grid-global">
							<?php
          if ($most_insurances_accepted && !empty($most_insurances_accepted['most_insurances_accepted_repeater_image'])):
    foreach ($most_insurances_accepted['most_insurances_accepted_repeater_image'] as $most_insurances_item):
        $image_image = $most_insurances_item['image'] ?? '';
?>
                            <div class="col-md-4">
                                <div class="logo-img">
                                    <img src="<?php echo $image_image['url']; ?>"
                                        alt="<?php echo $most_insurances_accepted_heading; ?>" aria-hidden="true">
                                </div>
                            </div>
							<?php 
							endforeach;
							endif;
							?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="global-call-sec">
        <div class="container">
            <div class="row">
                <div class="clinic-card-list">
					
			<?php
$args = array(
    'post_type'      => 'locations',
    'post__in'       => array(3437, 3492, 3530, 3553, 3433, 3526, 3611, 3637, 3484, 3581, 3641, 3686, 3633, 27780, 19245, 3654), // Multiple post IDs
    'orderby'        => 'post__in',        // Keeps the order of the IDs
    'posts_per_page' => -1,                // Get all matching posts
);

$location_query = new WP_Query($args);

if ($location_query->have_posts()) {
    while ($location_query->have_posts()) {
        $location_query->the_post();

        // Get ACF fields
        $address_1 = get_field('address_1');
        $city      = get_field('city');
        $state     = get_field('state');
        $zip       = get_field('zip');
        $phone = get_field('phone');

// Format phone number: (XXX) XXX-XXXX
if (preg_match('/^\d{10}$/', $phone)) {
    $formatted_phone = preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $phone);
} else {
    $formatted_phone = $phone; // fallback to raw if not 10 digits
}

		
?>

    <div class="clinic-card">
        <div class="clinic-card-inner">
            <div class="view-location">
                <a class="goto-location" href="<?php echo esc_url(get_permalink()); ?>" aria-label="location">View Location</a>
            </div>
            <div class="address">
                <p><strong><?php echo esc_html(get_the_title()); ?></strong></p>
                <p><?php echo esc_html($address_1); ?></p>
                <p><?php echo esc_html($city); ?>, <?php echo $state; ?> <?php echo $zip; ?></p>
            </div>
        </div>

        <div class="service-section">
            <p class="phone-number">
                <b><a href="tel:<?php echo $formatted_phone; ?>"><?php echo $formatted_phone; ?></a></b>
            </p>

            <div class="disrance-number"></div>
            <a class="book-now green-button"
               href="<?php echo site_url(); ?>/book-an-appointment/"
               data-office-key="<?php echo esc_attr(get_the_ID()); ?>">Book Now</a>
        </div>
    </div>

<?php
    } // end while
    wp_reset_postdata();
} 
?>

<!--                     <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/coconut-creek">View Location</a> </div>
                            <div class="address">
                                <p><strong>Coconut Creek</strong></p>
                                <p>5463 Lyons Rd, Bay C/D,</p>


                                <p>Coconut Creek, FL 33073</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(954) 388-8693">(954) 388-8693</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3492">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/coral-springs">View Location</a> </div>
                            <div class="address">
                                <p><strong>Coral Springs</strong></p>
                                <p>987 N University Drive</p>


                                <p>Coral Springs, FL 33071</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 339-1918">(754) 339-1918</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3530">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/davie">View Location</a> </div>
                            <div class="address">
                                <p><strong>Davie</strong></p>
                                <p>9870 Griffin Road</p>


                                <p>Cooper City, FL 33328</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 310-7266">(754) 310-7266</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3553">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/east-fort-lauderdale">View Location</a> </div>
                            <div class="address">
                                <p><strong>East Fort Lauderdale</strong></p>
                                <p>6171 N Federal Hwy</p>


                                <p>Fort Lauderdale, FL 33308</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 266-3446">(754) 266-3446</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3433">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/lake-worth-95">View Location</a> </div>
                            <div class="address">
                                <p><strong>Lake Worth Rd. at 95</strong></p>
                                <p>1922 Lake Worth Rd</p>


                                <p>Lake Worth, FL 33461</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(561) 905-2425">(561) 905-2425</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3526">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/pembroke-pines">View Location</a> </div>
                            <div class="address">
                                <p><strong>Pembroke Pines</strong></p>
                                <p>17027 Pines Blvd.</p>


                                <p>Pembroke Pines, FL 33027</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 341-1274">(754) 341-1274</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3611">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/port-st-lucie">View Location</a> </div>
                            <div class="address">
                                <p><strong>Port St. Lucie</strong></p>
                                <p>1722 SW St. Lucie W Blvd.</p>


                                <p>Port St Lucie, FL 34986</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(772) 494-2545">(772) 494-2545</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3637">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/tamarac">View Location</a> </div>
                            <div class="address">
                                <p><strong>Tamarac</strong></p>
                                <p>5779 N University Dr</p>


                                <p>Tamarac, FL 33321</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 288-1534">(754) 288-1534</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3484">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/wellington">View Location</a> </div>
                            <div class="address">
                                <p><strong>Wellington</strong></p>
                                <p>13889 Wellington Trace, Suite A5-A6</p>


                                <p>Wellington, FL 33414</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(728) 220-0625">(728) 220-0625</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3581">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/wpb-okeechobee">View Location</a> </div>
                            <div class="address">
                                <p><strong>West Palm Beach at Okeechobee</strong></p>
                                <p>1937 N. Military Trail, Suite U</p>


                                <p>West Palm Beach, FL 33409</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(728) 666-2239">(728) 666-2239</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3641">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/wpb-haverhill">View Location</a> </div>
                            <div class="address">
                                <p><strong>West Palm Beach at Haverhill</strong></p>
                                <p>4085 N Haverhill Road, Suite C2</p>


                                <p>West Palm Beach, FL 33417</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(561) 816-5644">(561) 816-5644</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3686">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/weston">View Location</a> </div>
                            <div class="address">
                                <p><strong>Weston</strong></p>
                                <p>2366 Weston Road</p>


                                <p>Weston, FL 33326</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(754) 310-6324">(754) 310-6324</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3633">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/kids-new-tampa">View Location</a> </div>
                            <div class="address">
                                <p><strong>Kids of New Tampa</strong></p>
                                <p>10317 Cross Creek Blvd., Suite B</p>


                                <p>Tampa, FL 33647</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(813) 743-4934">(813) 743-4934</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="27780">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/lawrenceville">View Location</a> </div>
                            <div class="address">
                                <p><strong>Lawrenceville</strong></p>
                                <p>860 Duluth Hwy #1030</p>


                                <p>Lawrenceville, GA 30043</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(770) 762-0668">(770) 762-0668</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="19245">Book Now</a>
                        </div>
                    </div>
                    <div class="clinic-card">
                        <div class="clinic-card-inner">
                            <div class="view-location"> <a class="goto-location"
                                    href="https://mysagedental.com/west-boynton-beach">View Location</a> </div>
                            <div class="address">
                                <p><strong>West Boynton Beach</strong></p>
                                <p>6626 Hypoluxo Road, Suite A1</p>


                                <p>Lake Worth, FL 33467</p>
                            </div>
                        </div>


                        <div class="service-section">
                            <p class="phone-number"><b><a href="tel:(561) 258-9938">(561) 258-9938</a></b></p>

                            <div class="disrance-number"></div>
                            <a class="book-now green-button" href="https://mysagedental.com/book-an-appointment"
                                data-office-key="3654">Book Now</a>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
</div>
</div>

<?php get_footer(); ?>