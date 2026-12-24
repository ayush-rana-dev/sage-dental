<?php 
/**
 * Template Name: Insurance Search by Name
 */
get_header(); 
?>


<div class="container">
<div class="insurance-search-frontend">
    <h1>Insurance Providers Results</h1>

    <!-- Container for results -->
    <div id="search-results"></div>
</div>
</div>

<style>
div#search-results {
    margin: 100px 0 209px 0px;
}
.location-card {
    border: 1px solid #ccc; 
    padding: 10px; 
    margin: 10px 0; 
    border-radius: 5px;
}
.location-card h3 { margin: 0 0 5px 0; }
</style>
<script>
jQuery(document).ready(function($){

    // Get search term from URL like ?insurance=XYZ
    const urlParams = new URLSearchParams(window.location.search);
    const searchTerm = urlParams.get('insurance');

    if(searchTerm && searchTerm.length >= 2){
        $('#search-results').html('Searching...');

        $.post('<?php echo admin_url("admin-ajax.php"); ?>', {
            action: 'search_insurance_locations',
            insurance_name: searchTerm
        }, function(res){
            if(!res || res.length === 0){
                $('#search-results').html('<p>No results found.</p>');
                return;
            }

            let html = '';
            res.forEach(loc => {
                html += `
                <div class="location-card">
                    <h3>${loc.title}</h3>
                    <p>${loc.address || ''}</p>
                    <strong>Insurance:</strong> ${loc.insurance_name}
                </div>
                `;
            });

            $('#search-results').html(html);
        });
    } else {
        $('#search-results').html('<p>No search term provided.</p>');
    }

});

</script>

<?php get_footer(); ?>
