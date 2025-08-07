<?php
if (is_user_logged_in()) :
    global $wpdb;

    $user_id = get_current_user_id();

    // Recupera i risultati delle keyword negate
    $results = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT kw.id, kw.keyword, kw.adgroup_name, kw.created_at, sg.campaign_name
             FROM {$wpdb->prefix}kw_negate kw
             INNER JOIN {$wpdb->prefix}script_generati sg ON kw.campaign_id = sg.id
             WHERE kw.user_id = %d
             ORDER BY kw.created_at DESC",
            $user_id
        )
    );

    if (!empty($results)) :
?>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

<div class="ai-negative-kw-tool">
    <h2>Risultati Keyword Negate</h2>
    <div class="table-controls">
        <a href="<?php echo esc_url(add_query_arg('step', 'main', home_url())); ?>" class="button">Torna alla Pagina Principale</a>
        <button id="export-selected-csv" class="button">Esporta Selezionati in CSV</button>
    </div>
    <table id="kw-results-table" class="display kw-table">
        <thead>
            <tr>
                <th><input type="checkbox" style="position: relative!important;" id="select-all"></th>
                <th>Keyword</th>
                <th>Campagna</th>
                <th>AdGroup</th>
                <th>Data Creazione</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $result) : ?>
            <tr>
                <td><input type="checkbox" class="select-row" data-id="<?php echo esc_attr($result->id); ?>"></td>
                <td><?php echo esc_html($result->keyword); ?></td>
                <td><?php echo esc_html($result->campaign_name); ?></td>
                <td><?php echo esc_html($result->adgroup_name); ?></td>
                <td><?php echo esc_html($result->created_at); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button id="delete-selected" class="button button-danger">Elimina Selezionati</button>
</div>

<?php else : ?>
<p>Non sono state trovate keyword negate. Torna alla <a href="<?php echo esc_url(add_query_arg('step', 'main', home_url())); ?>">pagina principale</a>.</p>
<?php endif; ?>
<?php else : ?>
<p>Devi effettuare il login per visualizzare questa pagina.</p>
<?php endif; ?>

<script>
jQuery(document).ready(function($) {
    var table = $('#kw-results-table').DataTable({
        dom: 'lBfrtip', // Aggiunto 'l' per il length menu
        buttons: ['copy', 'csv', 'excel', 'print'],
        order: [[4, 'desc']], // Ordina per Data Creazione
        columnDefs: [
            { orderable: false, targets: [0] } // Disabilita ordinamento sulla colonna Seleziona
        ],
        lengthMenu: [[10, 25, 50, 100, 200, 400, 500, 1000, -1], [10, 25, 50, 100, 200, 400, 500, 1000, "All"]]
    });

    // Utilizza il delegated event binding per il checkbox "select all"
    $('#kw-results-table').on('change', '#select-all', function() {
        $('.select-row').prop('checked', $(this).prop('checked'));
    });

    // Esporta righe selezionate in CSV
    $('#export-selected-csv').on('click', function() {
        var selectedRows = [];
        $('.select-row:checked').each(function() {
            var row = $(this).closest('tr');
            var rowData = table.row(row).data();
            selectedRows.push(rowData.slice(1).join(',')); // Ignora la colonna di selezione
        });

        if (selectedRows.length === 0) {
            alert('Seleziona almeno una riga da esportare.');
            return;
        }

        var csvContent = 'Keyword,Campagna,AdGroup,Data Creazione\n' + selectedRows.join('\n');
        var blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'kw_negate_selezionate.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    });

    // Elimina righe selezionate
    $('#delete-selected').on('click', function() {
        var selectedIds = [];
        $('.select-row:checked').each(function() {
            selectedIds.push($(this).data('id'));
        });

        if (selectedIds.length === 0) {
            alert('Seleziona almeno una riga da eliminare.');
            return;
        }

        if (!confirm('Sei sicuro di voler eliminare le righe selezionate?')) {
            return;
        }

        $.ajax({
            url: '<?php echo esc_url(rest_url("ai-negative-kw/v1/delete-keywords")); ?>',
            method: 'POST',
            beforeSend: function(xhr) {
                xhr.setRequestHeader('X-WP-Nonce', '<?php echo wp_create_nonce("wp_rest"); ?>');
            },
            data: {
                ids: selectedIds
            },
            success: function(response) {
                alert(response.success || 'Righe eliminate con successo.');
                location.reload();
            },
            error: function() {
                alert('Errore durante l\'eliminazione delle righe.');
            }
        });
    });
});

</script>