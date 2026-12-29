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

      /* ------------------------------------------------------------
         8) ADA-100106: REAL-TIME FORMAT ERROR IDENTIFICATION & LIVE REGION
         ------------------------------------------------------------ */
      $form.find('form').attr('novalidate', 'novalidate');

      function announceErrorText(msg) {
        var live = document.getElementById('a11y-live-announcer');
        if (!live || !msg) return;
        live.textContent = '';
        setTimeout(function () {
          live.textContent = msg;
        }, 40);
      }

      function validateFormatValue($input) {
        var val = $.trim($input.val() || '');
        if (!val) return '';
        var $field = $input.closest('.gfield');
        var label = $.trim($field.find('label.gfield_label, legend.gfield_label').first().text()).replace(/\(Required\)/gi, '');

        if ($input.attr('type') === 'email' || $field.hasClass('gfield--type-email')) {
          if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
            return 'Invalid email. Required format: email@email.com.';
          }
        } else if ($input.hasClass('datepicker') || $field.hasClass('gfield--type-date')) {
          var dm = val.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
          if (!dm) {
            return 'Invalid date. Required format: MM/DD/YYYY (e.g., 01/31/2000).';
          }
          var m = parseInt(dm[1], 10), d = parseInt(dm[2], 10), y = parseInt(dm[3], 10);
          var dt = new Date(y, m - 1, d);
          if (y < 1900 || y > 2100 || dt.getFullYear() !== y || dt.getMonth() !== m - 1 || dt.getDate() !== d) {
            return 'Invalid date. Required format: MM/DD/YYYY (e.g., 01/31/2000).';
          }
        } else if ($input.attr('type') === 'tel' || $field.hasClass('gfield--type-phone')) {
          var digits = val.replace(/\D+/g, '');
          if (/[A-Za-z0-9]/.test(val) && (/[A-Za-z]/.test(val) || (digits.length !== 10 && !(digits.length === 11 && digits.charAt(0) === '1')))) {
            return 'Invalid phone number. Required format: (555) 555-5555.';
          }
        } else if ($input.closest('.address_zip').length) {
          if (!/^\d{5}(-\d{4})?$/.test(val)) {
            return 'Invalid ZIP Code. Required format: 12345 or 12345-6789.';
          }
        } else if (/Social Security/i.test(label)) {
          if (!/^\d{4}$/.test(val)) {
            return 'Invalid Social Security Number (Last 4 Digits). Required format: 4 digits (e.g., 1234).';
          }
        }
        return '';
      }

      function applyClientFieldError($input, errMsg) {
        var $field = $input.closest('.gfield');
        var errId = ($input.attr('id') || ('gf5_' + Math.random().toString(36).slice(2, 7))) + '_a11y_error';
        var $errBox = $field.find('#' + errId);

        if (errMsg) {
          if (!$errBox.length) {
            $errBox = $('<div class="gfield_description validation_message gfield_validation_message sage-client-format-error" role="status" aria-live="polite" aria-atomic="true"></div>').attr('id', errId);
            $field.append($errBox);
          }
          $errBox.text(errMsg).show();
          $field.addClass('gfield_error');
          $input.attr('aria-invalid', 'true');
          var existingDesc = ($input.attr('aria-describedby') || '').split(/\s+/).filter(Boolean);
          if (existingDesc.indexOf(errId) === -1) {
            existingDesc.push(errId);
            $input.attr('aria-describedby', existingDesc.join(' '));
          }
          var fieldName = $.trim($field.find('label.gfield_label, legend.gfield_label').first().text()).replace(/\(Required\)/gi, '');
          announceErrorText((fieldName ? fieldName + ': ' : '') + errMsg);
        } else if ($errBox.length) {
          $errBox.remove();
          if (!$field.find('.gfield_validation_message, .validation_message').length) {
            $field.removeClass('gfield_error');
            $input.attr('aria-invalid', 'false');
          }
          var filteredDesc = ($input.attr('aria-describedby') || '').split(/\s+/).filter(function (id) {
            return id && id !== errId;
          });
          if (filteredDesc.length) {
            $input.attr('aria-describedby', filteredDesc.join(' '));
          } else {
            $input.removeAttr('aria-describedby');
          }
        }
      }

      $form.off('.sageA11yErr').on('blur.sageA11yErr change.sageA11yErr', 'input[type="text"], input[type="tel"], input[type="email"]', function () {
        var $input = $(this);
        if ($input.hasClass('datepicker') && $('#ui-datepicker-div').is(':visible')) return;
        applyClientFieldError($input, validateFormatValue($input));
      }).on('input.sageA11yErr', 'input[type="text"], input[type="tel"], input[type="email"]', function () {
        var $input = $(this);
        var errId = ($input.attr('id') || '') + '_a11y_error';
        if ($input.closest('.gfield').find('#' + errId).length && !validateFormatValue($input)) {
          applyClientFieldError($input, '');
        }
      });

      /* ------------------------------------------------------------
         9) ADA-100099 / ADA-100101: DATE PICKER COMBOBOX + DIALOG GRID
         ------------------------------------------------------------ */
      var dpState = window.__sageGf5DpState = window.__sageGf5DpState || {
        activeInput: null,
        activeTrigger: null
      };

      function getDateFieldLabel($input) {
        var $field = $input.closest('.gfield');
        var $lbl = $field.find('label.gfield_label, legend.gfield_label').first();
        if (!$lbl.length) return { id: '', text: 'Date' };
        if (!$lbl.attr('id')) {
          $lbl.attr('id', 'gf5_lbl_' + ($input.attr('id') || Math.random().toString(36).slice(2, 7)));
        }
        return {
          id: $lbl.attr('id'),
          text: $.trim($lbl.text()).replace(/\s*\(Required\)\s*/i, '') || 'Date'
        };
      }

      function setComboboxState($input, isOpen) {
        if (!$input || !$input.length) return;
        $input.attr('aria-expanded', isOpen ? 'true' : 'false');
        if (isOpen) {
          $input.attr('aria-controls', 'ui-datepicker-div');
        } else {
          $input.removeAttr('aria-controls');
        }
        var $trig = $input.siblings('img.ui-datepicker-trigger');
        if ($trig.length) {
          $trig.attr('aria-expanded', isOpen ? 'true' : 'false');
        }
      }

      $form.find('.ginput_container_date input.datepicker, .gfield--type-date input[type="text"]').each(function () {
        var $input = $(this);
        var lbl = getDateFieldLabel($input);
        $input.attr({
          'role': 'combobox',
          'aria-haspopup': 'dialog',
          'aria-expanded': 'false',
          'aria-autocomplete': 'none'
        }).removeAttr('aria-activedescendant').removeAttr('aria-controls');
        if (lbl.id) {
          $input.attr('aria-labelledby', lbl.id);
        } else {
          $input.attr('aria-label', lbl.text);
        }

        var $trigger = $input.siblings('img.ui-datepicker-trigger');
        if ($trigger.length) {
          $trigger.attr({
            'aria-haspopup': 'dialog',
            'aria-expanded': 'false',
            'aria-label': 'Choose ' + lbl.text
          });
        }
      });

      $form.off('.sageDpCombo').on('click.sageDpCombo', '.ginput_container_date input.datepicker', function () {
        dpState.activeInput = this;
        dpState.activeTrigger = this;
      }).on('click.sageDpCombo keydown.sageDpCombo', 'img.ui-datepicker-trigger', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        dpState.activeInput = $(this).siblings('input.datepicker')[0] || null;
        dpState.activeTrigger = this;
      });

      var MONTH_FULL = {
        Jan: 'January', Feb: 'February', Mar: 'March', Apr: 'April',
        May: 'May', Jun: 'June', Jul: 'July', Aug: 'August',
        Sep: 'September', Oct: 'October', Nov: 'November', Dec: 'December'
      };
      var DAY_FULL = {
        Su: 'Sunday', Mo: 'Monday', Tu: 'Tuesday', We: 'Wednesday',
        Th: 'Thursday', Fr: 'Friday', Sa: 'Saturday'
      };

      function resetAllComboboxes() {
        $('#gform_wrapper_5 .ginput_container_date input.datepicker').each(function () {
          setComboboxState($(this), false);
        });
      }

      function enhanceDatepickerDialog(inst, forceOpenState) {
        var $dp = $('#ui-datepicker-div');
        if (!$dp.length) return;

        var dpInputEl = (inst && inst.input && inst.input[0]) || dpState.activeInput;
        if (dpInputEl && !$(dpInputEl).closest('#gform_wrapper_5').length) {
          return;
        }
        if (dpInputEl) {
          dpState.activeInput = dpInputEl;
        }

        var lbl = dpInputEl ? getDateFieldLabel($(dpInputEl)) : { text: 'Date' };
        var titleText = 'Choose ' + lbl.text;

        if (!$dp.find('.ui-datepicker-a11y-bar').length) {
          $dp.prepend(
            '<div class="ui-datepicker-a11y-bar">' +
              '<span id="ui-datepicker-modal-title" class="ui-datepicker-a11y-title"></span>' +
              '<button type="button" class="ui-datepicker-close-btn" aria-label="Close calendar">&times;</button>' +
            '</div>' +
            '<div id="ui-datepicker-live-region" class="screen-reader-text" aria-live="polite" aria-atomic="true"></div>'
          );
        }
        $dp.find('#ui-datepicker-modal-title').text(titleText);

        $dp.attr({
          'role': 'dialog',
          'aria-modal': 'true',
          'aria-labelledby': 'ui-datepicker-modal-title',
          'tabindex': '-1'
        });

        var $prev = $dp.find('.ui-datepicker-prev');
        if ($prev.hasClass('ui-state-disabled')) {
          $prev.attr({ 'role': 'button', 'tabindex': '-1', 'aria-disabled': 'true', 'aria-label': 'Previous Month' }).removeAttr('href');
        } else {
          $prev.attr({ 'href': '#', 'role': 'button', 'tabindex': '0', 'aria-label': 'Previous Month' }).removeAttr('aria-disabled');
        }

        var $next = $dp.find('.ui-datepicker-next');
        if ($next.hasClass('ui-state-disabled')) {
          $next.attr({ 'role': 'button', 'tabindex': '-1', 'aria-disabled': 'true', 'aria-label': 'Next Month' }).removeAttr('href');
        } else {
          $next.attr({ 'href': '#', 'role': 'button', 'tabindex': '0', 'aria-label': 'Next Month' }).removeAttr('aria-disabled');
        }

        $dp.find('select.ui-datepicker-month').attr('aria-label', 'Month');
        $dp.find('select.ui-datepicker-year').attr('aria-label', 'Year');

        var rawMonth = $.trim(
          $dp.find('select.ui-datepicker-month option:selected').text() ||
          $dp.find('.ui-datepicker-month').text()
        );
        var monthFull = MONTH_FULL[rawMonth] || rawMonth || '';
        var yearText = $.trim(
          $dp.find('select.ui-datepicker-year option:selected').text() ||
          $dp.find('.ui-datepicker-year').text()
        );
        var monthYearLabel = $.trim(monthFull + ' ' + yearText) || 'Calendar';

        var $grid = $dp.find('table.ui-datepicker-calendar');
        if ($grid.length) {
          $grid.attr({
            'role': 'grid',
            'aria-label': monthYearLabel
          });

          $grid.find('thead th').each(function () {
            var $th = $(this);
            $th.attr('scope', 'col');
            var abbr = $.trim($th.text());
            var fullDay = $.trim($th.find('span').attr('title') || '') || DAY_FULL[abbr] || abbr;
            if (fullDay) $th.attr('aria-label', fullDay);
          });

          $grid.find('tbody td').each(function () {
            var $td = $(this);
            var $a = $td.find('a.ui-state-default');
            if (!$a.length || $td.hasClass('ui-datepicker-unselectable')) {
              $td.removeAttr('aria-selected');
              return;
            }
            var isSelected = $td.hasClass('ui-datepicker-current-day') || $a.hasClass('ui-state-active');
            $td.attr('aria-selected', isSelected ? 'true' : 'false');
            var dayNum = $.trim($a.text());
            var parts = [monthFull + ' ' + dayNum + ', ' + yearText];
            if ($td.hasClass('ui-datepicker-today')) parts.push('today');
            if (isSelected) parts.push('selected');
            $a.attr({
              'href': '#',
              'role': 'button',
              'aria-label': parts.join(', ')
            });
          });
        }

        if ((forceOpenState || $dp.is(':visible')) && dpState.activeInput) {
          resetAllComboboxes();
          setComboboxState($(dpState.activeInput), true);
        }
      }

      function wrapDatepickerOnce() {
        if (!$.datepicker || $.datepicker._sageA11yWrapped) return;
        $.datepicker._sageA11yWrapped = true;

        var origUpdate = $.datepicker._updateDatepicker;
        $.datepicker._updateDatepicker = function (inst) {
          origUpdate.apply(this, arguments);
          enhanceDatepickerDialog(inst, false);
        };

        var origShow = $.datepicker._showDatepicker;
        $.datepicker._showDatepicker = function (input) {
          var el = input && input.target ? input.target : input;
          dpState.activeInput = el;
          origShow.apply(this, arguments);
          enhanceDatepickerDialog(this._curInst, true);
        };

        var origHide = $.datepicker._hideDatepicker;
        $.datepicker._hideDatepicker = function () {
          origHide.apply(this, arguments);
          resetAllComboboxes();
        };
      }

      wrapDatepickerOnce();
      $(window).off('load.sageDpWrap').on('load.sageDpWrap', wrapDatepickerOnce);
      $form.off('.sageDpWrap').on('focusin.sageDpWrap mousedown.sageDpWrap', '.ginput_container_date input, img.ui-datepicker-trigger', wrapDatepickerOnce);
    }

  });

})(jQuery);