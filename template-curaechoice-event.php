<?php 
/**
 Template Name: Curae Choice Event
 **/
get_header();
?>

<style>
.password-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.password-form-container {
    max-width: 400px;
    width: 90%;
    padding: 40px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 30px rgba(0,0,0,0.3);
    animation: popupFadeIn 0.3s ease;
}
@keyframes popupFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.password-form-container h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}
.password-form-container input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}
.password-form-container button {
    width: 100%;
    padding: 12px;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}
.password-form-container button:hover {
    background: #45a049;
}
.password-error {
    color: #dc3545;
    text-align: center;
    margin-bottom: 15px;
    font-size: 14px;
}

#protected-content {
    display: block;
}
body:has(#password-form:not([style*="none"])) {
    overflow: hidden;
}
#protected-content:has(~ #password-form:not([style*="none"])) {
    filter: blur(5px);
    pointer-events: none;
    user-select: none;
}

body:has(#password-form:not([style*="none"])) {
    overflow: hidden;
}

.main-wrapper {
    padding-top: 120px;
}
</style>

<!-- Password Protection Popup -->
<div id="password-form" class="password-popup-overlay">
    <div class="password-form-container">
        <h2>Curae Choice Event</h2>
        <div id="password-error" class="password-error" style="display:none;">Incorrect password. Please try again.</div>
        <form id="password-form-element">
            <input type="password" id="password-input" placeholder="Enter password" required autofocus>
            <button type="submit">Access Event Page</button>
        </form>
    </div>
</div>

<!-- Protected Content -->
<div id="protected-content">
<script>
document.addEventListener('DOMContentLoaded', function() {
    const CORRECT_PASSWORD = 'curae2026';
    
    // Check if already authenticated in this session
    if (sessionStorage.getItem('curaechoice_authenticated') === 'true') {
        showContent();
    }
    
    // Handle password form submission
    document.getElementById('password-form-element').addEventListener('submit', function(e) {
        e.preventDefault();
        const enteredPassword = document.getElementById('password-input').value;
        
        if (enteredPassword === CORRECT_PASSWORD) {
            sessionStorage.setItem('curaechoice_authenticated', 'true');
            showContent();
        } else {
            document.getElementById('password-error').style.display = 'block';
            document.getElementById('password-input').value = '';
        }
    });
    
    function showContent() {
        document.getElementById('password-form').style.display = 'none';
        document.getElementById('protected-content').style.display = 'block';
    }
});

// Hide Footer Section
document.addEventListener('DOMContentLoaded', function() {
    // Find and hide ONLY the section containing "Book Your Sage Dental Appointment Today"
    var allElements = document.querySelectorAll('section, div');
    allElements.forEach(function(el) {
        var h2 = el.querySelector('h2');
        if (h2 && h2.textContent.includes('Book Your Sage Dental Appointment Today')) {
            el.style.display = 'none';
        }
    });
});

</script>

<!-- Booking Form Section -->
<section class="curaechoice-event-booking-sec main-wrapper">
  <div class="container container_main">
    <div class="form-wrapper iner-pages">
      <?php echo do_shortcode('[sage_appointment_form]'); ?>
    </div>
  </div>
</section>
<!-- Booking Form Section exit -->

</div>
<!-- End Protected Content -->

<?php get_footer(); ?>