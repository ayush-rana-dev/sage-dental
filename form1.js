jQuery(document).on('gform_confirmation_loaded', function(event, formId){
event.preventDefault();
     if(formId === 2) {
        event.preventDefault(); // prevent the default form submission for testing
        
        var formData = {
            action: 'my_custom_gf_ajax',  // this must match the registered action hook
            field_1: '1'
        };

        jQuery.ajax({
            url: gf_ajax_object.ajax_url,  // note the underscore
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                   jQuery('#submission-display').html(response.data);
                   jQuery('#instructions_section').fadeIn();
                } else {
                    console.log('Failed response:', response);
                }
            },
            error: function(err) {
                console.log('AJAX error:', err);
            }
        });
    }
});

// function copyGFSubmissionData() {
//     const range = document.createRange();
//     range.selectNode(document.getElementById("gf-submission-content"));
//     window.getSelection().removeAllRanges();
//     window.getSelection().addRange(range);

//     try {
//         document.execCommand("copy");
        
//         jQuery('#copy-button').html('Copied');
//     } catch (err) {
//         alert("Failed to copy content.");
//     }

//     window.getSelection().removeAllRanges();
// }


