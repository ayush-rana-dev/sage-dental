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

    if (!document.getElementById('a11y-live-announcer')) {
      var liveRegion = document.createElement('div');
      liveRegion.id = 'a11y-live-announcer';
      liveRegion.className = 'screen-reader-text';
      liveRegion.setAttribute('aria-live', 'polite');
      liveRegion.setAttribute('aria-atomic', 'true');
      liveRegion.style.cssText = 'position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;';
      document.body.appendChild(liveRegion);
    }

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

      if (String(formId) !== '5') {
        $icon.on('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $icon.trigger('click');
          }
        });
      }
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
         9) ADA-100099 / ADA-100101 / ADA-100104: DATE PICKER COMBOBOX + DIALOG GRID + KEYBOARD
         ------------------------------------------------------------ */
      var dpState = window.__sageGf5DpState = window.__sageGf5DpState || {
        activeInput: null,
        activeTrigger: null,
        pendingFocus: null,
        pendingDayNumber: null,
        lastMonthLabel: '',
        recentTabAt: 0,
        allowTabAutoOpenBypass: true,
        returnFocusOnHide: null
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

      function setAttrIfChanged($el, attrs) {
        for (var k in attrs) {
          if (Object.prototype.hasOwnProperty.call(attrs, k) && $el.attr(k) !== String(attrs[k])) {
            $el.attr(k, attrs[k]);
          }
        }
      }

      function setComboboxState($input, isOpen, dialogId) {
        if (!$input || !$input.length) return;
        var ctrlId = dialogId || 'ui-datepicker-div';
        setAttrIfChanged($input, { 'aria-expanded': isOpen ? 'true' : 'false' });
        if ($input.attr('aria-activedescendant') !== undefined) $input.removeAttr('aria-activedescendant');
        if (isOpen) {
          setAttrIfChanged($input, { 'aria-controls': ctrlId });
        } else if ($input.attr('aria-controls') !== undefined) {
          $input.removeAttr('aria-controls');
        }
        var $trig = $input.siblings('img.ui-datepicker-trigger, button.gform-datepicker-toggle');
        if ($trig.length) {
          setAttrIfChanged($trig, { 'aria-expanded': isOpen ? 'true' : 'false' });
          if ($trig.hasClass('gform-datepicker-toggle')) {
            if (isOpen) {
              if ($trig.data('origControls') === undefined) {
                $trig.data('origControls', $trig.attr('aria-controls') || '');
              }
              setAttrIfChanged($trig, { 'aria-controls': ctrlId });
            } else if ($trig.data('origControls') !== undefined) {
              var origC = $trig.data('origControls');
              if (origC) setAttrIfChanged($trig, { 'aria-controls': origC });
              else if ($trig.attr('aria-controls') !== undefined) $trig.removeAttr('aria-controls');
            }
          }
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

        var $trigger = $input.siblings('img.ui-datepicker-trigger, button.gform-datepicker-toggle');
        if ($trigger.length) {
          $trigger.attr({
            'aria-haspopup': 'dialog',
            'aria-expanded': 'false',
            'aria-label': 'Choose ' + lbl.text
          });
        }
      });

      function openDatepickerForInput(inputEl, triggerEl) {
        if (!inputEl) return;
        wrapDatepickerOnce();
        dpState.activeInput = inputEl;
        dpState.activeTrigger = triggerEl || inputEl;
        dpState.allowTabAutoOpenBypass = false;
        dpState.pendingFocus = 'day';
        dpState.pendingDayNumber = null;
        var $accBtn = $(inputEl).siblings('button.gform-datepicker-toggle').first();
        if ($accBtn.length) {
          $accBtn[0].click();
        } else if ($.datepicker && $(inputEl).hasClass('hasDatepicker')) {
          $(inputEl).datepicker('show');
        } else {
          $(inputEl).trigger('click');
        }
        setTimeout(function () { dpState.allowTabAutoOpenBypass = true; }, 50);
      }

      $form.off('.sageDpCombo').on('mousedown.sageDpCombo click.sageDpCombo', '.ginput_container_date input.datepicker', function (e) {
        dpState.activeInput = this;
        dpState.activeTrigger = this;
        dpState.allowTabAutoOpenBypass = false;
        dpState.pendingFocus = (e.type === 'click') ? 'day' : dpState.pendingFocus;
        setTimeout(function () { dpState.allowTabAutoOpenBypass = true; }, 50);
      }).on('keydown.sageDpCombo', '.ginput_container_date input.datepicker', function (e) {
        if (e.key === 'ArrowDown' || (e.altKey && e.key === 'ArrowDown') || e.key === 'F4') {
          e.preventDefault();
          openDatepickerForInput(this, this);
        }
      }).on('mousedown.sageDpCombo', 'img.ui-datepicker-trigger', function () {
        dpState.activeInput = $(this).siblings('input.datepicker')[0] || null;
        dpState.activeTrigger = this;
        dpState.allowTabAutoOpenBypass = false;
        dpState.pendingFocus = 'day';
        dpState.pendingDayNumber = null;
        setTimeout(function () { dpState.allowTabAutoOpenBypass = true; }, 50);
      }).on('keydown.sageDpCombo', 'img.ui-datepicker-trigger', function (e) {
        if (e.key !== 'Enter' && e.key !== ' ') return;
        e.preventDefault();
        e.stopPropagation();
        var targetInput = $(this).siblings('input.datepicker')[0] || null;
        openDatepickerForInput(targetInput, this);
      });

      $form.on('mousedown.sageDpCombo keydown.sageDpCombo', 'button.gform-datepicker-toggle', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        dpState.activeInput = $(this).siblings('input.datepicker, input[type="text"]')[0] || null;
        dpState.activeTrigger = this;
      });

      function findOpenAccInput($cal) {
        if (dpState.activeInput && document.contains(dpState.activeInput)) {
          return dpState.activeInput;
        }
        var $expandedBtn = $('#gform_wrapper_5 button.gform-datepicker-toggle[aria-expanded="true"]').first();
        if ($expandedBtn.length) {
          return $expandedBtn.siblings('input.datepicker, input[type="text"]')[0] || null;
        }
        var calId = $cal.attr('id');
        if (calId) {
          var $byCtrl = $('#gform_wrapper_5 button.gform-datepicker-toggle[aria-controls="' + calId + '"]').first();
          if ($byCtrl.length) return $byCtrl.siblings('input.datepicker, input[type="text"]')[0] || null;
        }
        return null;
      }

      function syncAccCalendarComboboxState($cal) {
        if (!$cal || !$cal.length || !$cal.is(':visible')) {
          resetAllComboboxes();
          return;
        }
        var inputEl = findOpenAccInput($cal);
        if (!inputEl || !$(inputEl).closest('#gform_wrapper_5').length) return;
        dpState.activeInput = inputEl;
        var calId = $cal.attr('id');
        if (!calId) {
          calId = 'gf5_acc_cal_' + Math.random().toString(36).slice(2, 7);
          $cal.attr('id', calId);
        }
        $('#gform_wrapper_5 .ginput_container_date input.datepicker').each(function () {
          if (this !== inputEl) setComboboxState($(this), false, calId);
        });
        setComboboxState($(inputEl), true, calId);
      }

      function enhanceAccCalendarDialog($cal) {
        if (!$cal || !$cal.length) return;
        var inputEl = findOpenAccInput($cal);
        if (!inputEl || !$(inputEl).closest('#gform_wrapper_5').length) return;

        var calId = $cal.attr('id') || 'gf5_acc_cal';
        var titleId = calId + '_title';
        var lbl = getDateFieldLabel($(inputEl));
        var titleText = 'Choose ' + lbl.text;

        if (!$cal.find('.ui-datepicker-a11y-bar').length) {
          $cal.prepend(
            '<div class="ui-datepicker-a11y-bar">' +
              '<span id="' + titleId + '" class="ui-datepicker-a11y-title"></span>' +
              '<button type="button" class="ui-datepicker-close-btn" aria-label="Close calendar">&times;</button>' +
            '</div>'
          );
        }
        var $title = $cal.find('.ui-datepicker-a11y-title');
        if ($title.attr('id') !== titleId) $title.attr('id', titleId);
        if ($title.text() !== titleText) $title.text(titleText);

        setAttrIfChanged($cal, {
          'role': 'dialog',
          'aria-modal': 'true',
          'aria-labelledby': titleId
        });

        var monthFull = '';
        var yearText = '';
        $cal.find('select').each(function () {
          var selText = $.trim($(this).find('option:selected').text() || $(this).val() || '');
          if (/^\d{4}$/.test(selText)) {
            yearText = selText;
            setAttrIfChanged($(this), { 'aria-label': 'Year' });
          } else if (selText) {
            monthFull = MONTH_FULL[selText] || selText;
            setAttrIfChanged($(this), { 'aria-label': 'Month' });
          }
        });
        var monthYearLabel = $.trim(monthFull + ' ' + yearText) || 'Calendar';

        var MONTHS_ARR = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        var currentMonthNum = MONTHS_ARR.indexOf(monthFull) + 1;
        var currentYearNum = parseInt(yearText, 10) || 0;
        var selM = 0, selD = 0, selY = 0;
        var mVal = $.trim(inputEl.value || '').match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
        if (mVal) {
          selM = parseInt(mVal[1], 10);
          selD = parseInt(mVal[2], 10);
          selY = parseInt(mVal[3], 10);
        }

        var $table = $cal.find('table').first();
        if ($table.length) {
          setAttrIfChanged($table, {
            'role': 'grid',
            'aria-label': monthYearLabel
          });

          $table.find('tr').each(function () {
            var $tr = $(this);
            setAttrIfChanged($tr, { 'role': 'row' });
            if ($tr.attr('aria-hidden') !== undefined) $tr.removeAttr('aria-hidden');
          });

          $table.find('th').each(function () {
            setAttrIfChanged($(this), {
              'role': 'columnheader',
              'scope': 'col'
            });
          });

        $table.find('td').each(function () {
            var $td = $(this);
            setAttrIfChanged($td, { 'role': 'gridcell' });
            var dayTxt = $.trim($td.text());
            if (!/^\d{1,2}$/.test(dayTxt)) {
              if ($td.attr('aria-selected') !== undefined) $td.removeAttr('aria-selected');
              return;
            }
            var dayNum = parseInt(dayTxt, 10);
            var isMatchedVal = (selM && currentMonthNum === selM && currentYearNum === selY && dayNum === selD);
            var isMarked = $td.attr('aria-pressed') === 'true' || $td.hasClass('selected') || $td.hasClass('active') || $td.hasClass('is-selected') || $td.hasClass('current-day');
            var isSelected = !!(isMatchedVal || isMarked);
            setAttrIfChanged($td, { 'aria-selected': isSelected ? 'true' : 'false' });
          });
        }

        // Prevent calendar dialog from clipping above the viewport or behind sticky header
        var $hdr = $('header.main-new-header:visible, .main-header:visible').first();
        var hdrBottom = $hdr.length ? Math.max(0, $hdr[0].getBoundingClientRect().bottom) : 0;
        var minTop = Math.max(12, Math.ceil(hdrBottom) + 8);
        var calRect = $cal[0].getBoundingClientRect();
        if (calRect.top < minTop) {
          if (window.scrollY > 0 && !$cal.data('sageScrolledClear')) {
            $cal.data('sageScrolledClear', true);
            window.scrollBy({ top: Math.round(calRect.top - minTop), left: 0, behavior: 'instant' });
            calRect = $cal[0].getBoundingClientRect();
          }
          if (calRect.top < minTop) {
            var currentTop = parseFloat($cal.css('top'));
            if (!isNaN(currentTop)) {
              $cal.css({
                top: (currentTop + (minTop - calRect.top)) + 'px',
                bottom: 'auto',
                height: 'auto'
              });
            }
          }
        }
      }
      window.__sageEnhanceAccCal = enhanceAccCalendarDialog;

      function observeAccCalendarOnce() {
        if (window.__sageAccCalObserver) return;
        window.__sageAccCalObserver = new MutationObserver(function () {
          if (dpState.enhancingAcc) return;
          dpState.enhancingAcc = true;
          try {
            var $cal = $('.gform-datepicker-calendar:visible').first();
            if ($cal.length) {
              syncAccCalendarComboboxState($cal);
              if (typeof window.__sageEnhanceAccCal === 'function') {
                window.__sageEnhanceAccCal($cal);
              }
            } else if (!$('#ui-datepicker-div').is(':visible')) {
              resetAllComboboxes();
            }
          } finally {
            dpState.enhancingAcc = false;
          }
        });
        window.__sageAccCalObserver.observe(document.body, {
          childList: true,
          subtree: true,
          attributes: true,
          attributeFilter: ['style', 'hidden']
        });
      }
      observeAccCalendarOnce();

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

      function focusDialogControl(target) {
        var $dp = $('#ui-datepicker-div');
        if (!$dp.length || !$dp.is(':visible')) return;
        var $el = $();
        if (target === 'prev') {
          $el = $dp.find('.ui-datepicker-prev:not(.ui-state-disabled)');
        } else if (target === 'next') {
          $el = $dp.find('.ui-datepicker-next:not(.ui-state-disabled)');
        } else if (target === 'month') {
          $el = $dp.find('select.ui-datepicker-month');
        } else if (target === 'year') {
          $el = $dp.find('select.ui-datepicker-year');
        }
        if (!$el.length || !$el.is(':visible')) {
          $el = $dp.find('table.ui-datepicker-calendar tbody a.ui-state-default[tabindex="0"]').first();
        }
        if (!$el.length) {
          $el = $dp.find('.ui-datepicker-close-btn').first();
        }
        if ($el.length) {
          $el[0].focus();
        }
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

          var selectableLinks = [];
          var matchedLink = null;
          var activeLink = null;
          var todayLink = null;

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
              'tabindex': '-1',
              'aria-label': parts.join(', ')
            });
            selectableLinks.push($a[0]);
            if (isSelected && !activeLink) activeLink = $a[0];
            if ($td.hasClass('ui-datepicker-today') && !todayLink) todayLink = $a[0];
          });

          if (selectableLinks.length) {
            if (dpState.pendingDayNumber === 'first') {
              matchedLink = selectableLinks[0];
            } else if (dpState.pendingDayNumber === 'last') {
              matchedLink = selectableLinks[selectableLinks.length - 1];
            } else if (typeof dpState.pendingDayNumber === 'number') {
              var want = Math.min(dpState.pendingDayNumber, selectableLinks.length);
              for (var k = 0; k < selectableLinks.length; k++) {
                if (parseInt($.trim($(selectableLinks[k]).text()), 10) >= want) {
                  matchedLink = selectableLinks[k];
                  break;
                }
              }
              if (!matchedLink) matchedLink = selectableLinks[selectableLinks.length - 1];
            }
            var rovingEl = matchedLink || activeLink || todayLink || selectableLinks[0];
            $(rovingEl).attr('tabindex', '0');
          }
          dpState.pendingDayNumber = null;
        }

        if (dpState.lastMonthLabel && dpState.lastMonthLabel !== monthYearLabel) {
          var $live = $dp.find('#ui-datepicker-live-region');
          if ($live.length) $live.text(monthYearLabel);
        }
        dpState.lastMonthLabel = monthYearLabel;

        if ((forceOpenState || $dp.is(':visible')) && dpState.activeInput) {
          resetAllComboboxes();
          setComboboxState($(dpState.activeInput), true);
        }

        if (dpState.pendingFocus && (forceOpenState || $dp.is(':visible'))) {
          var targetFocus = dpState.pendingFocus;
          dpState.pendingFocus = null;
          setTimeout(function () { focusDialogControl(targetFocus); }, 0);
        }
      }

      function bindDialogKeyboardOnce() {
        if (window.__sageGf5DpKbBound) return;
        window.__sageGf5DpKbBound = true;

        $(document).on('keydown.sageDpTrack', function (e) {
          if (e.key === 'Tab') dpState.recentTabAt = Date.now();
          if (e.key === 'Escape' && $('#ui-datepicker-div').is(':visible') && dpState.activeInput && $(dpState.activeInput).closest('#gform_wrapper_5').length) {
            e.preventDefault();
            e.stopPropagation();
            dpState.returnFocusOnHide = dpState.activeTrigger || dpState.activeInput;
            $.datepicker._hideDatepicker();
          }
        });

        $(document).on('click.sageDpCtrl', '#ui-datepicker-div .ui-datepicker-close-btn', function (e) {
          e.preventDefault();
          dpState.returnFocusOnHide = dpState.activeTrigger || dpState.activeInput;
          $.datepicker._hideDatepicker();
        });

        function closeAccCalendar($cal, restoreTarget) {
          if (!$cal || !$cal.length) return;
          var calEl = $cal[0];
          var targetBack = (restoreTarget && document.contains(restoreTarget)) ? restoreTarget : dpState.activeInput;
          var appEl = calEl.querySelector('[role="application"]') || calEl;
          appEl.dispatchEvent(new KeyboardEvent('keydown', { key: 'Escape', code: 'Escape', keyCode: 27, which: 27, bubbles: true, cancelable: true }));
          setTimeout(function () {
            if ($cal.is(':visible')) {
              var $toggleBtn = dpState.activeInput ? $(dpState.activeInput).siblings('button.gform-datepicker-toggle').first() : $();
              if ($toggleBtn.length && $toggleBtn.attr('aria-expanded') === 'true') {
                $toggleBtn[0].click();
              }
            }
            setTimeout(function () {
              if ($cal.is(':visible')) {
                $cal.hide();
              }
              $cal.css({ top: '', bottom: '', height: '' }).removeData('sageScrolledClear');
              resetAllComboboxes();
              if (targetBack && document.contains(targetBack) && !$(targetBack).closest('.gform-datepicker-calendar').length) {
                targetBack.focus();
              } else if (dpState.activeInput && document.contains(dpState.activeInput)) {
                dpState.activeInput.focus();
              }
            }, 15);
          }, 15);
        }

        document.addEventListener('click', function (e) {
          var closeBtn = e.target && e.target.closest ? e.target.closest('.gform-datepicker-calendar .ui-datepicker-close-btn') : null;
          if (!closeBtn) return;
          var calEl = closeBtn.closest('.gform-datepicker-calendar');
          if (!calEl || !dpState.activeInput || !$(dpState.activeInput).closest('#gform_wrapper_5').length) return;
          e.preventDefault();
          e.stopPropagation();
          closeAccCalendar($(calEl), dpState.activeTrigger || dpState.activeInput);
        }, true);

        document.addEventListener('keydown', function (e) {
          var closeBtn = e.target && e.target.closest ? e.target.closest('.gform-datepicker-calendar .ui-datepicker-close-btn') : null;
          var calEl = e.target && e.target.closest ? e.target.closest('.gform-datepicker-calendar') : null;
          if (!calEl || !dpState.activeInput || !$(dpState.activeInput).closest('#gform_wrapper_5').length) return;

          if (e.key === 'Escape' && (!e.target.closest('[role="application"]') || closeBtn)) {
            e.preventDefault();
            e.stopPropagation();
            closeAccCalendar($(calEl), dpState.activeTrigger || dpState.activeInput);
            return;
          }

          if (closeBtn && (e.key === 'Enter' || e.key === ' ')) {
            e.preventDefault();
            e.stopPropagation();
            closeAccCalendar($(calEl), dpState.activeTrigger || dpState.activeInput);
            return;
          }

          if (e.key !== 'Tab') return;
          var focusables = Array.prototype.slice.call(
            calEl.querySelectorAll('button:not(:disabled), select:not(:disabled), a[href], td[tabindex], [tabindex]')
          ).filter(function (el) {
            if (el.tabIndex < 0) return false;
            var style = window.getComputedStyle(el);
            return style.display !== 'none' && style.visibility !== 'hidden';
          });
          if (!focusables.length) return;
          var idx = focusables.indexOf(document.activeElement);
          if (idx === -1) return;
          e.preventDefault();
          e.stopPropagation();
          var nextIdx = e.shiftKey ? (idx - 1 + focusables.length) % focusables.length : (idx + 1) % focusables.length;
          focusables[nextIdx].focus();
        }, true);

        $(document).on('mousedown.sageDpCtrl', '#ui-datepicker-div .ui-datepicker-prev, #ui-datepicker-div .ui-datepicker-next', function () {
          dpState.pendingFocus = $(this).hasClass('ui-datepicker-prev') ? 'prev' : 'next';
        });

        $(document).on('change.sageDpCtrl', '#ui-datepicker-div select.ui-datepicker-month, #ui-datepicker-div select.ui-datepicker-year', function () {
          dpState.pendingFocus = $(this).hasClass('ui-datepicker-month') ? 'month' : 'year';
        });

        $(document).on('mousedown.sageDpCtrl', '#ui-datepicker-div td[data-handler="selectDay"] a', function () {
          dpState.returnFocusOnHide = dpState.activeInput;
        });

        $(document).on('keydown.sageDpDialog', '#ui-datepicker-div', function (e) {
          if (!dpState.activeInput || !$(dpState.activeInput).closest('#gform_wrapper_5').length) return;
          var $dp = $('#ui-datepicker-div');

          if (e.key === 'Tab') {
            var $focusables = $dp.find('.ui-datepicker-close-btn, .ui-datepicker-prev[tabindex="0"], .ui-datepicker-next[tabindex="0"], select.ui-datepicker-month, select.ui-datepicker-year, table.ui-datepicker-calendar tbody a.ui-state-default[tabindex="0"], .ui-datepicker-buttonpane button').filter(':visible:not(:disabled)');
            if (!$focusables.length) return;
            var first = $focusables[0];
            var last = $focusables[$focusables.length - 1];
            if (e.shiftKey && (document.activeElement === first || document.activeElement === $dp[0])) {
              e.preventDefault();
              last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
              e.preventDefault();
              first.focus();
            }
            return;
          }

          var $target = $(e.target);
          if ($target.is('.ui-datepicker-prev, .ui-datepicker-next')) {
            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              if ($target.hasClass('ui-state-disabled')) return;
              dpState.pendingFocus = $target.hasClass('ui-datepicker-prev') ? 'prev' : 'next';
              $target.trigger('click');
            }
            return;
          }

          if ($target.is('table.ui-datepicker-calendar tbody a.ui-state-default')) {
            var $links = $dp.find('table.ui-datepicker-calendar tbody a.ui-state-default');
            var idx = $links.index($target);
            if (idx === -1) return;

            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              e.stopPropagation();
              dpState.returnFocusOnHide = dpState.activeInput;
              $target[0].click();
              return;
            }

            var currentDayNum = parseInt($.trim($target.text()), 10);
            var nextIdx = null;
            if (e.key === 'ArrowRight') nextIdx = idx + 1;
            else if (e.key === 'ArrowLeft') nextIdx = idx - 1;
            else if (e.key === 'ArrowDown') nextIdx = idx + 7;
            else if (e.key === 'ArrowUp') nextIdx = idx - 7;
            else if (e.key === 'Home') {
              e.preventDefault();
              var $rowFirst = $target.closest('tr').find('a.ui-state-default').first();
              if ($rowFirst.length) {
                $links.attr('tabindex', '-1');
                $rowFirst.attr('tabindex', '0')[0].focus();
              }
              return;
            } else if (e.key === 'End') {
              e.preventDefault();
              var $rowLast = $target.closest('tr').find('a.ui-state-default').last();
              if ($rowLast.length) {
                $links.attr('tabindex', '-1');
                $rowLast.attr('tabindex', '0')[0].focus();
              }
              return;
            } else if (e.key === 'PageUp' || e.key === 'PageDown') {
              e.preventDefault();
              var navSel = e.key === 'PageUp' ? '.ui-datepicker-prev:not(.ui-state-disabled)' : '.ui-datepicker-next:not(.ui-state-disabled)';
              var $nav = $dp.find(navSel);
              if (e.shiftKey) {
                var $yr = $dp.find('select.ui-datepicker-year');
                if ($yr.length) {
                  var opts = $yr.find('option');
                  var curOpt = opts.index($yr.find('option:selected'));
                  var targetOpt = e.key === 'PageUp' ? curOpt - 1 : curOpt + 1;
                  if (targetOpt >= 0 && targetOpt < opts.length) {
                    dpState.pendingFocus = 'day';
                    dpState.pendingDayNumber = currentDayNum;
                    $yr.val(opts.eq(targetOpt).val()).trigger('change');
                  }
                }
              } else if ($nav.length) {
                dpState.pendingFocus = 'day';
                dpState.pendingDayNumber = currentDayNum;
                $nav.trigger('click');
              }
              return;
            }

            if (nextIdx !== null) {
              e.preventDefault();
              if (nextIdx >= 0 && nextIdx < $links.length) {
                $links.attr('tabindex', '-1');
                $links.eq(nextIdx).attr('tabindex', '0')[0].focus();
              } else if (nextIdx < 0) {
                var $prevBtn = $dp.find('.ui-datepicker-prev:not(.ui-state-disabled)');
                if ($prevBtn.length) {
                  dpState.pendingFocus = 'day';
                  dpState.pendingDayNumber = 'last';
                  $prevBtn.trigger('click');
                }
              } else {
                var $nextBtn = $dp.find('.ui-datepicker-next:not(.ui-state-disabled)');
                if ($nextBtn.length) {
                  dpState.pendingFocus = 'day';
                  dpState.pendingDayNumber = 'first';
                  $nextBtn.trigger('click');
                }
              }
            }
          }
        });
      }

      function wrapDatepickerOnce() {
        bindDialogKeyboardOnce();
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
          if (dpState.allowTabAutoOpenBypass && $(el).closest('#gform_wrapper_5').length && (Date.now() - dpState.recentTabAt < 120)) {
            return;
          }
          dpState.activeInput = el;
          if (!dpState.pendingFocus) dpState.pendingFocus = 'day';
          origShow.apply(this, arguments);
          enhanceDatepickerDialog(this._curInst, true);
        };

        var origHide = $.datepicker._hideDatepicker;
        $.datepicker._hideDatepicker = function () {
          origHide.apply(this, arguments);
          resetAllComboboxes();
          var targetBack = dpState.returnFocusOnHide;
          dpState.returnFocusOnHide = null;
          if (targetBack && document.contains(targetBack)) {
            setTimeout(function () { targetBack.focus(); }, 0);
          }
        };
      }

      wrapDatepickerOnce();
      $(window).off('load.sageDpWrap').on('load.sageDpWrap', wrapDatepickerOnce);
      $form.off('.sageDpWrap').on('focusin.sageDpWrap mousedown.sageDpWrap', '.ginput_container_date input, img.ui-datepicker-trigger', wrapDatepickerOnce);
    }

  });

})(jQuery);