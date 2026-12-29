/**
 * Gravity Forms Accessibility Fixes
 * Fixes Violation 7 (3.3.1 Error Identification) on Records Request page
 * — general error shown without field-specific guidance
 * — focus does not move to the field containing the error
 *
 * Uses Gravity Forms' native gform_post_render event, which fires
 * after the form loads AND after every AJAX validation re-render.
 * This is more reliable than watching the DOM generically.
 *
 * Add this as a SEPARATE enqueued script (or append to your existing
 * accessibility-fixes.js) — loaded on pages that contain a Gravity Form.
 */
(function ($) {
  'use strict';

  // jQuery is required here because Gravity Forms itself depends on jQuery
  // and gform_post_render is a jQuery event.
  $(document).on('gform_post_render', function (event, formId) {

    var $form = $('#gform_wrapper_' + formId);
    if (!$form.length) return;

    /* ------------------------------------------------------------
       0) RELIABLE ERROR ANNOUNCING VIA PERSISTENT LIVE REGION
       Your GF markup already has role="alert" aria-live="polite"
       on each validation message — that's correct and good. But
       when GF re-renders the form via AJAX, it often replaces the
       ENTIRE wrapper (including those live regions) rather than
       just updating their text. Screen readers frequently miss
       announcements when the live region element itself is newly
       inserted rather than updated in place — this is a known
       NVDA/AJAX quirk, not a markup mistake on your end.

       Fix: push the same message text into the persistent
       #a11y-live-announcer element that accessibility-fixes.js
       creates once and never replaces, guaranteeing NVDA picks
       up the change every time.
       ------------------------------------------------------------ */
    var announcer = document.getElementById('a11y-live-announcer');
    if (announcer) {
      var messages = [];
      var $topError = $form.find('.gform_submission_error, .validation_error');
      if ($topError.length) {
        messages.push($topError.first().text().trim());
      }
      $form.find('.gfield_validation_message, .validation_message').each(function () {
        var t = $(this).text().trim();
        if (t) messages.push(t);
      });
      if (messages.length) {
        announcer.textContent = '';
        setTimeout(function () {
          announcer.textContent = messages.join('. ');
        }, 50);
      }
    }

    /* ------------------------------------------------------------
       1) Make the top-level validation summary announced
       GF outputs a top banner like:
       <div class="gform_validation_error" ...>
         <h2 class="gform_submission_error ...">...</h2>
       ------------------------------------------------------------ */
    var $topError = $form.find('.gform_submission_error, .validation_error');
    if ($topError.length) {
      $topError.attr({
        'role': 'alert',
        'aria-live': 'assertive',
        'tabindex': '0'
      });
    }

    /* ------------------------------------------------------------
       2) Make each field-specific error announced
       GF wraps field errors as:
       <div class="gfield_description validation_message">
         <span class="gfield_validation_message">Error text</span>
       </div>
       and the field container gets class "gfield_error"
       ------------------------------------------------------------ */
    var $fieldErrors = $form.find('.gfield_error .validation_message, .gfield_validation_message');
    $fieldErrors.each(function () {
      $(this).attr({
        'role': 'alert',
        'aria-live': 'polite'
      });
    });

    /* ------------------------------------------------------------
       3) Link each errored field to its error message via
       aria-describedby, and mark aria-invalid="true"
       (GF sometimes does this already depending on version —
       this ensures it's always present)
       ------------------------------------------------------------ */
    $form.find('.gfield_error').each(function () {
      var $field = $(this);
      var $input = $field.find('input, select, textarea').first();
      var $msg = $field.find('.validation_message, .gfield_validation_message').first();

      if ($input.length && $msg.length) {
        var msgId = $msg.attr('id');
        if (!msgId) {
          msgId = 'gf-error-' + formId + '-' + $input.attr('id');
          $msg.attr('id', msgId);
        }
        $input.attr({
          'aria-invalid': 'true',
          'aria-describedby': msgId
        });
      }
    });

    /* ------------------------------------------------------------
       4) MOVE FOCUS TO THE FIRST FIELD WITH AN ERROR
       This is the core fix for "focus moves to top of form instead
       of the field with the error." We move focus to the first
       invalid input instead of GF's default (top of form).
       ------------------------------------------------------------ */
    var $firstErrorField = $form.find('.gfield_error').first().find('input, select, textarea').first();

    if ($firstErrorField.length) {
      // Small delay ensures the browser has finished rendering
      // before we attempt to move focus
      setTimeout(function () {
        $firstErrorField.trigger('focus');
      }, 100);
    } else if ($topError.length) {
      // Fallback: if there's no field-specific error element found
      // (e.g. a general server-side error), focus the summary banner
      setTimeout(function () {
        $topError.trigger('focus');
      }, 100);
    }

    /* ------------------------------------------------------------
       5) DATE PICKER CALENDAR ICON — KEYBOARD ACCESS
       The calendar trigger is a plain <img class="ui-datepicker-trigger">.
       Images are never keyboard-focusable, so keyboard users can't
       open the calendar at all — matches Violation 8's pattern.
       This makes the icon focusable and Enter/Space-operable,
       triggering the SAME click jQuery UI already listens for
       (this one genuinely exists — jQuery UI datepicker binds its
       own click handler to this icon by default).
       ------------------------------------------------------------ */
    $form.find('img.ui-datepicker-trigger').each(function () {
      var $icon = $(this);
      if ($icon.attr('tabindex') !== undefined) return; // already processed

      $icon.attr({
        'tabindex': '0',
        'role': 'button',
        'aria-label': 'Open calendar to choose a date'
      });

      $icon.on('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          $icon.trigger('click');
        }
      });
    });

    /* ------------------------------------------------------------
       6) ADA-100107: RECORDS REQUEST AUTOCOMPLETE (Form #5)
       ------------------------------------------------------------ */
    if (String(formId) === '5') {
      var recipientTop = $('#field_5_12').length ? $('#field_5_12').offset().top : Infinity;
      $form.find('.gfield').each(function () {
        var $field = $(this);
        if ($field.offset().top >= recipientTop) return;
        var labelText = $.trim($field.find('label.gfield_label, legend.gfield_label').first().text());
        if (/^Patient Name/i.test(labelText)) {
          $field.find('input[type="text"]').attr('autocomplete', 'name');
        } else if (/^Date of Birth/i.test(labelText)) {
          $field.find('input[type="text"]').attr('autocomplete', 'bday');
        } else if (/^Phone/i.test(labelText) || $field.find('.ginput_container_phone').length) {
          $field.find('input').attr('autocomplete', 'tel');
        } else if ($field.find('.ginput_container_address').length) {
          $field.find('.address_line_1 input').attr('autocomplete', 'street-address');
          $field.find('.address_city input').attr('autocomplete', 'address-level2');
          $field.find('.address_state select, .address_state input').attr('autocomplete', 'address-level1');
          $field.find('.address_zip input').attr('autocomplete', 'postal-code');
        }
      });

      /* ------------------------------------------------------------
         7) ADA-100103: ENSURE VALIDATION BANNER IS NOT A HEADING
         ------------------------------------------------------------ */
      $form.find('.gform_validation_errors h1, .gform_validation_errors h2, .gform_validation_errors h3, h2.gform_submission_error, h2.validation_error').each(function () {
        var el = this;
        var p = document.createElement('p');
        for (var i = 0; i < el.attributes.length; i++) {
          p.setAttribute(el.attributes[i].name, el.attributes[i].value);
        }
        while (el.firstChild) p.appendChild(el.firstChild);
        el.parentNode.replaceChild(p, el);
      });
    }

  });

})(jQuery);