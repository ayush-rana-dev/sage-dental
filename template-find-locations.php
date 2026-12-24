<?php
/**
 Template Name: Find Locations / Book an Appointment
 **/
 ?>


<?php get_header(); ?>

<div class="main-wrapper">
    <?php if (is_page('find-locations') || is_page('sage-dental-offer-find-locations-curaechoice') || is_page('buscar-ubicaciones')): ?>
    <?php $step_1_heading = get_field('step_1_heading'); 
    $is_spanish = apply_filters('wpml_current_language', null) === 'es';

if ($is_spanish) {
    $step_1_heading = 'Encuentra un Sage Dental cerca de ti';
}
    ?>
        <h2 class="find-lication-title"><?php echo $step_1_heading;?></h2>
        <?php echo do_shortcode('[clinic_search_map]'); ?>
    <?php endif; ?>
<?php
$form_shortcode = get_field('form_shortcode');

if (is_page(array('book-an-appointment', 'es/book-an-appointment', 'es/agenda-una-cita/'))) : ?>
        <div class="container_main">
            <div class="form-wrapper iner-pages">
                <?php echo do_shortcode($form_shortcode); ?>
            </div>
        </div>
    <?php endif; ?>
<?php if (is_page('agenda-una-cita')) : ?>

    <div class="container_main">
        <div class="form-wrapper iner-pages">
            <?php echo do_shortcode('[sage_appointment_form_spanish]'); ?>
        </div>
    </div>

<?php endif; ?>
</div>



<?php get_footer(); ?>