<?php

/*
* Template Name: Booking Confirmation
*/

get_header();

?>


<?php
$datetime = isset($_GET['datetime']) ? urldecode($_GET['datetime']) : '';
$phone    = isset($_GET['phone']) ? urldecode($_GET['phone']) : '';
$doctor   = isset($_GET['doctor']) ? urldecode($_GET['doctor']) : '';

$is_spanish = apply_filters('wpml_current_language', null) === 'es';

$confirmed_title = $is_spanish
    ? '¡Cita confirmada!'
    : 'Appointment Confirmed!';

$change_text = $is_spanish
    ? 'Si necesitas hacer algún cambio, llámanos al'
    : 'If you need to change this, call us at';

$phone_aria = $is_spanish
    ? 'Número de contacto: '
    : 'Contact Number: ';


/*
 * Format confirmation date according to language.
 */
$display_datetime = $datetime;

if ($is_spanish && $datetime) {

    $date_string = str_replace(' at ', ' ', $datetime);

    $date_object = DateTime::createFromFormat(
        'l, F j, Y h:i A',
        $date_string
    );

    if ($date_object) {

        $days = [
            'Sunday'    => 'Domingo',
            'Monday'    => 'Lunes',
            'Tuesday'   => 'Martes',
            'Wednesday' => 'Miércoles',
            'Thursday'  => 'Jueves',
            'Friday'    => 'Viernes',
            'Saturday'  => 'Sábado',
        ];

        $months = [
            'January'   => 'enero',
            'February'  => 'febrero',
            'March'     => 'marzo',
            'April'     => 'abril',
            'May'       => 'mayo',
            'June'      => 'junio',
            'July'      => 'julio',
            'August'    => 'agosto',
            'September' => 'septiembre',
            'October'   => 'octubre',
            'November'  => 'noviembre',
            'December'  => 'diciembre',
        ];

        $day_name   = $days[$date_object->format('l')];
        $month_name = $months[$date_object->format('F')];

        $display_datetime =
            $day_name . ', ' .
            $date_object->format('j') . ' de ' .
            $month_name . ' de ' .
            $date_object->format('Y') .
            ' a las ' .
            $date_object->format('h:i A');
    }
}
?>



    <div class="thank-form" role="main" >
        <div class="confirmation-container">
            <div class="confirmation-content">
                <!-- <h1 tabindex="0">Appointment Confirmed!</h1> -->

                    <h1 tabindex="0">
                <?php echo esc_html($confirmed_title); ?>
            </h1>
             <h2 id="confirmed-datetime" tabindex="0">
    <?php echo esc_html($display_datetime); ?>
</h2>
               <?php if ($doctor) : ?>
    <p>
        <strong>
            <?php echo $is_spanish ? 'Dentista:' : 'Doctor:'; ?>
        </strong>
        <?php echo esc_html($doctor); ?>
    </p>
<?php endif; ?>

                 <p tabindex="0">
                <?php echo esc_html($change_text); ?>
                <a href="tel:<?php echo $phone; ?>"
                   id="confirmed-phone"
                   aria-label="<?php echo esc_attr($phone_aria . $phone); ?>">
                    <?php echo esc_html($phone); ?>
                </a>.
            </p>

                <!-- <p tabindex="0">If you need to change this, call us at <a href="tel:<?php //echo $phone; ?>" id="confirmed-phone" aria-label="Contact Number:<?php //echo $phone; ?>"><?php //echo $phone; ?></a>.</p>            </div> -->
        </div>
    </div>
    
<?php get_footer();?>