jQuery(document).ready(function($) {
    var searchTimeout;
    var suggestionTimeout;
    var currentSearchTerm = '';
    var lastLoggedSearch = '';

    // Elements
    var $form = $('#insurance-search-form');
    var $input = $('#insurance-search-input');
    var $error = $('.search-error');
    var $modal = $('#insurance-result-modal');
    var $modalContent = $('#insurance-result-content');
    var $suggestions = $('#insurance-suggestions');
    var $suggestionsList = $('#suggestions-list');

    var lastModalTrigger = null;
    var errorTimer = null;

    function init() {
        var isEs = document.documentElement.lang && document.documentElement.lang.toLowerCase().startsWith('es');
        if (!$error.length) {
            $error = $('<div id="insurance-error" class="search-error" role="alert" aria-live="assertive" aria-atomic="true"></div>').insertAfter($input.closest('.search-container').first());
        } else if (!$error.attr('id')) {
            $error.attr('id', 'insurance-error');
        }
        if ($suggestions.length) {
            $suggestions.removeAttr('tabindex');
        }
        if ($suggestionsList.length) {
            if (!$suggestionsList.attr('id')) $suggestionsList.attr('id', 'suggestions-list');
            $suggestionsList.attr({
                role: 'listbox',
                'aria-label': isEs ? 'Sugerencias de proveedores de seguros' : 'Insurance provider suggestions'
            }).removeAttr('tabindex');
        }
        $input.attr({
            role: 'combobox',
            'aria-autocomplete': 'list',
            'aria-expanded': 'false',
            'aria-describedby': 'insurance-error',
            'aria-invalid': 'false'
        }).removeAttr('aria-controls').removeAttr('aria-activedescendant');
        if (!$input.attr('aria-label') && !$input.attr('aria-labelledby')) {
            $input.attr('aria-label', $input.attr('placeholder') || (isEs ? 'Ingresa tu proveedor de seguro' : 'Enter Your Insurance Provider'));
        }
        $error.attr({ role: 'alert', 'aria-live': 'assertive', 'aria-atomic': 'true' }).text('').show();
        $(document).on('click keydown', '#insurance-search-form .search-button, #insurance-search-input', function() {
            lastModalTrigger = this;
        });
        setupEventListeners();
        setupModal();
    }

    function setupEventListeners() {

        $form.on('submit', function(e) {
            e.preventDefault();
            var searchTerm = $input.val().trim();

            if (searchTerm.length >= 2) {
                performSearch(searchTerm, 'search');
            } else {
                 var isSpanish = window.location.pathname.includes('/es/');

    var errorMessage = isSpanish
        ? 'Por favor, ingresa al menos 2 caracteres en "Ingresa tu proveedor de seguro" para buscar.'
        : 'Please enter at least 2 characters in "Enter Your Insurance Provider" to search.';

    showError(errorMessage);
            }
        });

        $input.on('input', function() {
            var term = $(this).val().trim();
            currentSearchTerm = term;
            hideError();

            clearTimeout(suggestionTimeout);

            if (term.length >= 2) {
                suggestionTimeout = setTimeout(function() {
                    getSuggestions(term);
                }, 500);
            } else {
                hideSuggestions();
            }
        });

        $(document).on('click', function(event) {
            if (!$(event.target).closest('.search-container, #insurance-suggestions').length) {
                hideSuggestions();
            }
        });

        $input.on('keydown', function(e) {
            switch(e.keyCode) {
                case 38:
                    e.preventDefault();
                    navigateSuggestions('up');
                    break;
                case 40:
                    e.preventDefault();
                    navigateSuggestions('down');
                    break;
                case 13:
                    var $active = $suggestions.is(':visible') ? $suggestionsList.find('.suggestion-item.active').first() : $();
                    if ($active.length) {
                        e.preventDefault();
                        $active.click();
                    }
                    break;
                case 27:
                case 9:
                    hideSuggestions();
                    break;
            }
        });
    }

    function setupModal() {
        $('.insurance-modal-close, #modal-close-btn').on('click', hideModal);
        $('#modal-call-btn').on('click', function() {
            window.location.href = 'tel:(855) 697-2439';
        });
        $('#modal-book-btn').on('click', function() {
            window.location.href = '/book-an-appointment/';
        });
        $(window).on('click', function(e) {
            if ($(e.target).is($('#insurance-result-modal'))) {
                hideModal();
            }
        });
    }

function performSearch(searchTerm, actionType) {

    if (searchTerm === lastLoggedSearch && actionType === 'search') return;

    if (actionType === 'search') {
        lastLoggedSearch = searchTerm;
    }

    // Get language directly from current page
    var currentLanguage = document.documentElement.lang.toLowerCase().startsWith('es')
        ? 'es'
        : 'en';

    console.log('CURRENT AJAX LANGUAGE:', currentLanguage);

    $.ajax({
        url: insurance_ajax.ajax_url,
        type: 'POST',
        cache: false,

        beforeSend: function () {
            showLoading();
            hideSuggestions();
            hideError();
        },

        data: {
            action: 'search_insurance_provider',
            search_term: searchTerm,
            action_type: actionType,
            security: insurance_ajax.nonce,
            language: currentLanguage,
            page_url: window.location.href,
            timestamp: Date.now()
        },

        success: function(response) {

            console.log('AJAX RESPONSE:', response);

            hideLoading();

            if (!response || !response.success) {
                var isEs = document.documentElement.lang.toLowerCase().startsWith('es');
                showError((response && response.error) || (isEs
                    ? 'Por favor, ingresa un proveedor de seguro válido en "Ingresa tu proveedor de seguro".'
                    : 'Please enter a valid insurance provider name in "Enter Your Insurance Provider".'));
                return;
            }

            if (actionType === 'search') {
                if (document.activeElement && document.activeElement !== document.body && $(document.activeElement).closest('#insurance-search-form').length) {
                    lastModalTrigger = document.activeElement;
                } else if (!lastModalTrigger || !document.contains(lastModalTrigger)) {
                    lastModalTrigger = document.querySelector('#insurance-search-form .search-button') || document.getElementById('insurance-search-input');
                }
                showResultModal(response, response.found);
                $input.val('');
            } else if (response.suggestions?.length) {
                displaySuggestions(response.suggestions, searchTerm);
            }
        },

        error: function() {

            hideLoading();

            var isSpanish = document.documentElement.lang
                .toLowerCase()
                .startsWith('es');

            showError(
                isSpanish
                    ? 'No se pudo verificar el proveedor ingresado en "Ingresa tu proveedor de seguro". Revisa el nombre e inténtalo de nuevo o llama al (855) 560-6149.'
                    : 'Unable to verify the provider entered in "Enter Your Insurance Provider". Check the spelling and try again, or call (855) 697-2439.'
            );
        }
    });
}

    function getSuggestions(term) {
        $.ajax({
            url: insurance_ajax.ajax_url,
            type: 'POST',

            beforeSend: function () {
                showLoading();
            },

            data: {
                action: 'search_insurance_provider',
                search_term: term,
                action_type: 'suggestion',
                security: insurance_ajax.nonce
            },

            success: function(response) {
                hideLoading();
                if (response.success && response.suggestions?.length) {
                    displaySuggestions(response.suggestions, term);
                } else {
                    hideSuggestions();
                }
            },

            error: function() {
                hideLoading();
                hideSuggestions();
            }
        });
    }

    // function displaySuggestions(suggestions, term) {
    //     $suggestionsList.empty();
    //     var decodedTerm = $('<div>').html(term).text().toLowerCase();

    //     suggestions.forEach(function(item, index) {
    //         // Decode the title first to handle any HTML entities
    //          var decodedTitle = $('<div>').html(item.title).text();
             
    //         var $li = $('<li>')
    //             .addClass('suggestion-item')
    //             .attr('data-index', index)
    //             .data('insurance-name', item.raw_title || item.title)
    //             .html(highlightMatch(decodedTitle, decodedTerm))
    //             .on('click', function() {
    //                 var name = $(this).data('insurance-name');
    //                 $input.val(name);
    //                 performSearch(name, 'search');
    //             });

    //         $suggestionsList.append($li);
    //     });

    //     $suggestions.show();
    //     $('.suggestion-item:first').addClass('active');
    // }
    
   function displaySuggestions(suggestions, term) {
    $suggestionsList.empty();
    var decodedTerm = $('<div>').html(term).text().toLowerCase();
    var listId = $suggestionsList.attr('id') || 'suggestions-list';
    if (!$suggestionsList.attr('id')) $suggestionsList.attr('id', listId);
    $suggestionsList.attr('role', 'listbox');

    suggestions.forEach(function(item, index) {
        // Decode the title first to handle any HTML entities
        var decodedTitle = $('<div>').html(item.title).text();
        var optionId = 'insurance-suggestion-' + index;
        var isFirst = (index === 0);

        var $li = $('<li>')
            .addClass('suggestion-item' + (isFirst ? ' active' : ''))
            .attr({
                id: optionId,
                role: 'option',
                'data-index': index,
                'aria-selected': isFirst ? 'true' : 'false',
                'aria-setsize': suggestions.length,
                'aria-posinset': index + 1
            })
            // Store BOTH the raw and decoded versions
            .data('insurance-name-raw', item.raw_title || item.title)
            .data('insurance-name-decoded', decodedTitle)
            .html(highlightMatch(decodedTitle, decodedTerm))
            .on('click', function() {
                // Use the decoded version for the input display
                var decodedName = $(this).data('insurance-name-decoded');
                // Keep the raw version for the search if needed
                var rawName = $(this).data('insurance-name-raw');

                $input.val(decodedName);
                hideSuggestions();
                performSearch(rawName, 'search');
            });

        $suggestionsList.append($li);
    });

    if (suggestions.length) {
        $suggestions.show();
        $input.attr({
            'aria-expanded': 'true',
            'aria-controls': listId,
            'aria-activedescendant': 'insurance-suggestion-0'
        });
    } else {
        hideSuggestions();
    }
}

    function navigateSuggestions(direction) {
        var $items = $suggestionsList.find('.suggestion-item');
        if (!$items.length) return;
        if (!$suggestions.is(':visible')) {
            $suggestions.show();
            $input.attr({
                'aria-expanded': 'true',
                'aria-controls': $suggestionsList.attr('id') || 'suggestions-list'
            });
        }

        var $active = $items.filter('.active').first();
        var currentIndex = $active.length ? $items.index($active) : -1;
        var nextIndex = direction === 'up'
            ? (currentIndex > 0 ? currentIndex - 1 : $items.length - 1)
            : (currentIndex >= 0 && currentIndex < $items.length - 1 ? currentIndex + 1 : 0);

        $items.removeClass('active').attr('aria-selected', 'false');
        var $next = $items.eq(nextIndex).addClass('active').attr('aria-selected', 'true');
        var nextId = $next.attr('id');
        if (nextId) {
            $input.attr('aria-activedescendant', nextId);
        }
        if ($next[0] && typeof $next[0].scrollIntoView === 'function') {
            $next[0].scrollIntoView({ block: 'nearest' });
        }
    }

    function highlightMatch(text, search) {
        if (!search || search.length < 2) return text;
        var regex = new RegExp('(' + search.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi');
        return text.replace(regex, '<strong>$1</strong>');
    }

    function showResultModal(response, found) {
        // $modalContent.html(`
        //     <h2 tabindex="0">${found ? "Let's Book An Appointment!" : "Let's Get Some More Details"}</h2>
        //     <div class='sage-p'  ><p tabindex="0">${response.message || ''}</p></div>
        // `);
        
        // Set content
        var isSpanish = window.location.pathname.includes('/es/');

var modalTitle;

if (isSpanish) {
    modalTitle = found
        ? 'Agendemos tu cita'
        : 'Necesitamos algunos datos más';
} else {
    modalTitle = found
        ? "Let's Book An Appointment!"
        : "Let's Get Some More Details";
}
        $modalContent.html(`
            <h2 id="modal-heading" tabindex="-1"> ${
        isSpanish
            ? (found ? 'Agendemos tu cita' : 'Necesitamos algunos datos más')
            : (found ? "Let's Book An Appointment!" : "Let's Get Some More Details")
    }
            </h2>
            <div class='sage-p' role="status" aria-live="polite">
                <p>${response.message || ''}</p>
            </div>
        `);

        var $resultModal = $('#insurance-result-modal');
        var $modalBox = $('#insurance-modal-dialog').length ? $('#insurance-modal-dialog') : $resultModal.find('.insurance-modal-content').first();
        $modalBox.attr({
            role: 'dialog',
            'aria-modal': 'true',
            'aria-labelledby': 'modal-heading',
            tabindex: '-1'
        }).removeAttr('aria-label');

        $('#modal-book-btn').toggle(found);
        var triggerEl = (lastModalTrigger && document.contains(lastModalTrigger) && lastModalTrigger !== document.body)
            ? lastModalTrigger
            : (document.querySelector('#insurance-search-form .search-button') || document.getElementById('insurance-search-input'));
        $resultModal.data('prevFocus', $(triggerEl));
        $resultModal.css('display', 'flex').scrollTop(0);
        $('body').addClass('modal-open');

        var focusModalTarget = function() {
            var headingEl = document.getElementById('modal-heading');
            if (headingEl) {
                headingEl.focus();
            } else if ($modalBox.length) {
                $modalBox[0].focus();
            }
        };
        focusModalTarget();
        requestAnimationFrame(focusModalTarget);
    }

    function showLoading() {
        $('#search-loading').css('display', 'flex');
    }

    function hideLoading() {
        $('#search-loading').hide();
    }

    function showError(msg) {
        if ($error.length && !$error.attr('id')) {
            $error.attr('id', 'insurance-error');
        }
        if (errorTimer) clearTimeout(errorTimer);
        $input.attr('aria-invalid', 'true').attr('aria-describedby', 'insurance-error');
        $error.attr({ role: 'alert', 'aria-live': 'assertive', 'aria-atomic': 'true' }).text('').show();
        errorTimer = setTimeout(function() { $error.text(msg); }, 60);
    }

    function hideError() {
        if (errorTimer) clearTimeout(errorTimer);
        $input.attr('aria-invalid', 'false');
        $error.text('');
    }

    function hideSuggestions() {
        $suggestions.hide();
        $suggestionsList.empty();
        $input.attr('aria-expanded', 'false')
            .removeAttr('aria-controls')
            .removeAttr('aria-activedescendant');
    }

    function hideModal() {
        $('#insurance-result-modal').hide();
        $('body').removeClass('modal-open');
        lastLoggedSearch = '';
        if (lastModalTrigger && typeof lastModalTrigger.focus === 'function') {
            setTimeout(function() { lastModalTrigger.focus(); }, 30);
        }
    }

    init();
});
