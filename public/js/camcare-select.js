(function ($) {
    'use strict';

    function init(context) {
        if (!$.fn.select2) {
            return;
        }

        var $selects = $(context || document)
            .find('select.camcare-select');

        $selects.each(function () {
            var $select = $(this);

            // Prevent duplicate initialization.
            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }

            var $modal = $select.closest('.modal');

            var options = {
                width: '100%'
            };

            // Keep dropdowns inside Bootstrap modals.
            if ($modal.length) {
                options.dropdownParent = $modal;
            }

            $select.select2(options);
        });
    }

    $(function () {
        init(document);
    });

    window.CamcareSelect = {
        init: init
    };

})(jQuery);
