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

    function init() {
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
        ? 'Por favor, ingresa al menos 2 caracteres para buscar.'
        : 'Please enter at least 2 characters to search';

    showError(errorMessage);
                // showError('Please enter at least 2 characters to search');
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
                    var $active = $('.suggestion-item.active');
                    if ($active.length) {
                        e.preventDefault();
                        $active.click();
                    }
                    break;
                case 27:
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

            if (!response.success) {
                showError(response.error);
                return;
            }

            if (actionType === 'search') {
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
                    ? 'Ocurrió un error. Por favor, inténtalo de nuevo.'
                    : 'An error occurred. Please try again.'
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

    suggestions.forEach(function(item, index) {
        // Decode the title first to handle any HTML entities
        var decodedTitle = $('<div>').html(item.title).text();
        
        var $li = $('<li>')
            .addClass('suggestion-item')
            .attr('data-index', index)
            .attr('tabindex', '0')
            // Store BOTH the raw and decoded versions
            .data('insurance-name-raw', item.raw_title || item.title)
            .data('insurance-name-decoded', decodedTitle)
            .html(highlightMatch(decodedTitle, decodedTerm))
            .on('click', function() {
                // Use the decoded version for the input display
                var decodedName = $(this).data('insurance-name-decoded');
                // Keep the raw version for the search if needed
                var rawName = $(this).data('insurance-name-raw');
                
                // Set the decoded name to the input
                $input.val(decodedName);
                // Perform search with the raw name (or decoded if you prefer)
                performSearch(rawName, 'search');
            });

        $suggestionsList.append($li);
    });

    $suggestions.show();
    $('.suggestion-item:first').addClass('active');
}

    function navigateSuggestions(direction) {
        var $items = $('.suggestion-item');
        var $active = $('.suggestion-item.active');
        var index = $active.length ? $active.data('index') : 0;

        $active.removeClass('active');

        index = direction === 'up'
            ? (index > 0 ? index - 1 : $items.length - 1)
            : (index < $items.length - 1 ? index + 1 : 0);

        $items.eq(index).addClass('active');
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
            <h2 id="modal-heading" tabindex="-1" role="heading" aria-level="1"> ${
        isSpanish
            ? (found ? 'Agendemos tu cita' : 'Necesitamos algunos datos más')
            : (found ? "Let's Book An Appointment!" : "Let's Get Some More Details")
    }
            </h2>
            <div class='sage-p' role="status" aria-live="polite">
                <p tabindex="0">${response.message || ''}</p>
            </div>
        `);
        
        // Auto-focus on heading
        requestAnimationFrame(function() {
            const $heading = $('#modal-heading');
            if ($heading.length) {
                $heading.focus();
                // Optional: announce to screen readers
                $heading.attr('aria-label', $heading.text());
            }
        });
        
        
        $('#modal-book-btn').toggle(found);
        $('#insurance-result-modal').css('display', 'flex');
    }

    function showLoading() {
        $('#search-loading').css('display', 'flex');
    }

    function hideLoading() {
        $('#search-loading').hide();
    }

    function showError(msg) {
        $error.text(msg).show();
    }

    function hideError() {
        $error.hide();
    }

    function hideSuggestions() {
        $suggestions.hide();
        $suggestionsList.empty();
    }

    function hideModal() {
        $('#insurance-result-modal').hide();
        lastLoggedSearch = '';
    }

    init();
});
