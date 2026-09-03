$(function() {
    'use strict';
    
    // --- HYBRID CITY INPUT LOGIC (LOCAL API) ---
    // Data source: Local JSON files (38 provinces, 514 regencies)
    // Downloaded from wilayah.id via: php artisan wilayah:download
    const allRegenciesUrl = '/sub-alumni/api/wilayah/regencies';
    
    // Find Wrapper
    var $wrapper = $('.city-selector-wrapper');
    if ($wrapper.length === 0) return; // Exit if component not found
    
    // Get Data Attributes
    var currentCity = $wrapper.data('current-city');
    
    // Elements
    var $negaraSelect = $('#negara-select');
    var $kotaSelect = $('#kota-select');
    var $kotaApiContainer = $('#kota-api-container');
    var $kotaManualContainer = $('#kota-manual-container');
    var $kotaManualInput = $('#kota-manual-input');
    var $kotaCol = $('#kota-col'); // Layout Column (Optional)

    function checkCountry() {
        var negara = $negaraSelect.val();
        
        if (negara === 'Indonesia') {
            // MODE: INDONESIA (LOCAL API - ALL CITIES)
            
            // Adjust Layout if ID exists
            if ($kotaCol.length) {
                $kotaCol.attr('class', 'col-md-6 col-sm-12');
            }
            
            $kotaApiContainer.show();
            $kotaManualContainer.hide();
            
            $kotaSelect.prop('disabled', false);
            $kotaManualInput.prop('disabled', true);
            
            // Load Cities if empty or only default option (or just pre-selected one)
            // Indonesia has ~514 cities, so < 10 safe to say "not loaded yet"
            if ($kotaSelect.find('option').length < 10) {
                loadAllRegencies();
            }
        } else {
            // MODE: INTERNATIONAL (MANUAL)
            
            if ($kotaCol.length) {
                $kotaCol.attr('class', 'col-md-6 col-sm-12');
            }
            
            $kotaApiContainer.hide();
            $kotaManualContainer.show();
            
            $kotaSelect.prop('disabled', true);
            $kotaManualInput.prop('disabled', false);
        }
    }

    function loadAllRegencies() {
        // Show loading state
        $kotaSelect.html('<option value="">Memuat data kota...</option>');

        $.ajax({
            url: allRegenciesUrl,
            method: 'GET',
            success: function(data) {
                // Data is already an array from local API
                var regencies = Array.isArray(data) ? data : [];
                
                var html = '<option value="">Pilih Kota/Kabupaten</option>';
                // Data is already sorted alphabetically from download script
                
                regencies.forEach(function(city) {
                    var selected = (city.name === currentCity) ? 'selected' : '';
                    html += `<option value="${city.name}" ${selected}>${city.name}</option>`;
                });
                
                // Update Select and Trigger Change (for Select2)
                $kotaSelect.html(html).trigger('change');
            },
            error: function(xhr) {
                console.error("Failed to load regencies data.", xhr);
                $kotaSelect.html('<option value="">Gagal Memuat Data</option>');
                
                // Show error message
                if (xhr.status === 404) {
                    console.error("Region data not found. Run: php artisan wilayah:download");
                }
            }
        });
    }

    // Event Listeners
    $negaraSelect.on('change', checkCountry);
    
    // Initial Run
    checkCountry();
});
