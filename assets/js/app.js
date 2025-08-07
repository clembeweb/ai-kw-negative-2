(function ($) {
    'use strict';

    $(function () {
        const table = $('#kw-results-table').DataTable();
        $('#export-csv').on('click', function () {
            const data = table.rows().data().toArray().map(r => r.join(','));
            const blob = new Blob([data.join("\n")], {type: 'text/csv;charset=utf-8;'});
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'keywords.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });
    });
})(jQuery);
