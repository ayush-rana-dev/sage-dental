<?php 
/**
 Template Name: Career Form
 **/
 get_header();
?>

<div class="main-wrapper">
<div class="iner-pages carrer-form-sec padding-bottom-sec">
    <div class="container">
		<h4 class="four-five">Career Form</h4>
        <div class="row">
		<div class="form-wrapper carrer-form">
		<div class="form-title">
		<h4 class="four-five">Interested in working with us?</h4>
		<h4 class="four-five">Let's get started.</h4>
		<p>For more information, please fill out the form below. A transition expert will be in touch soon.</p>
		</div>
		<?php
		echo do_shortcode('[gravityform id="7" title="false" description="false"]');
		?>
		</div>
		</div>
		</div>
		</div>

</div>

<?php 
get_footer();
?>