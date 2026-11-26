/**
 * Maxcode_ExportSelectAll — coche / décoche / inverse toutes les cases « Exclure »
 * de la grille des attributs d'export. Délégation sur document : la grille est
 * chargée et rechargée en AJAX.
 */
define(['jquery'], function ($) {
    'use strict';

    var bound = false;

    return function () {
        if (bound) {
            return;
        }
        bound = true;

        $(document).on('click', '[data-maxcode-export-skip]', function (event) {
            var action = $(this).attr('data-maxcode-export-skip');

            event.preventDefault();
            $('#export_filter_grid input[type="checkbox"][name="skip_attr[]"]').each(function () {
                this.checked = action === 'all' ? true : action === 'none' ? false : !this.checked;
            });
        });
    };
});
