$(function() {
    'use strict';

    // --- HYBRID CITY INPUT LOGIC (STATIC PUBLIC JSON + API FALLBACK) ---
    // Data source: public/data/regencies.json (514 regencies)
    var $wrapper = $('.city-selector-wrapper');
    if ($wrapper.length === 0) return;

    var currentCity = ($wrapper.data('current-city') || '').toString().trim();
    var customRegenciesUrl = ($wrapper.data('regencies-url') || '').toString().trim();

    var $negaraSelect = $('#negara-select');
    var $kotaSelect = $('#kota-select');
    var $kotaApiContainer = $('#kota-api-container');
    var $kotaManualContainer = $('#kota-manual-container');
    var $kotaManualInput = $('#kota-manual-input');
    var $kotaCol = $('#kota-col');

    var candidateUrls = [
        customRegenciesUrl,
        '/sub-alumni/data/regencies.json',
        '/sub-alumni/api/wilayah/regencies',
        '/data/regencies.json',
        '/api/wilayah/regencies'
    ].filter(function(url, index, arr) {
        return url && arr.indexOf(url) === index;
    });

    function populateCities(regencies) {
        var options = [$('<option>').val('').text('Pilih Kota/Kabupaten')];
        var foundSelected = false;
        var targetLower = currentCity.toLowerCase();

        regencies.forEach(function(city) {
            var cityName = (city && city.name ? String(city.name) : '').trim();
            if (!cityName) return;

            var isSelected = Boolean(currentCity && cityName.toLowerCase() === targetLower);
            if (isSelected) foundSelected = true;

            options.push(
                $('<option>').val(cityName).text(cityName).prop('selected', isSelected)
            );
        });

        // Preserve existing database value even if formatting differs from Kemendagri list
        if (currentCity && !foundSelected) {
            options.push(
                $('<option>').val(currentCity).text(currentCity).prop('selected', true)
            );
        }

        $kotaSelect.empty().append(options);

        if ($kotaSelect.hasClass('select2-hidden-accessible')) {
            $kotaSelect.trigger('change.select2');
        } else {
            $kotaSelect.trigger('change');
        }
    }

    function checkCountry() {
        var negara = $negaraSelect.val();

        if ($kotaCol.length) {
            $kotaCol.attr('class', 'col-md-6 col-sm-12');
        }

        if (negara === 'Indonesia') {
            $kotaApiContainer.show();
            $kotaManualContainer.hide();

            $kotaSelect.prop('disabled', false);
            $kotaManualInput.prop('disabled', true);

            if ($kotaSelect.find('option').length < 10) {
                loadAllRegencies();
            }
        } else {
            $kotaApiContainer.hide();
            $kotaManualContainer.show();

            $kotaSelect.prop('disabled', true);
            $kotaManualInput.prop('disabled', false);
        }
    }

    function loadAllRegencies() {
        $kotaSelect.html('<option value="">Memuat data kota...</option>');

        function tryFetch(index) {
            if (index >= candidateUrls.length) {
                console.error('Failed to load regencies data from all candidate URLs.');
                $kotaSelect.html('<option value="">Gagal Memuat Data</option>');
                return;
            }

            $.ajax({
                url: candidateUrls[index],
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    var regencies = Array.isArray(data) ? data : [];
                    if (regencies.length === 0) {
                        tryFetch(index + 1);
                        return;
                    }
                    populateCities(regencies);
                },
                error: function() {
                    tryFetch(index + 1);
                }
            });
        }

        tryFetch(0);
    }

    $negaraSelect.on('change', checkCountry);
    checkCountry();
});
