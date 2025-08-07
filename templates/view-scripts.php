<?php
if (is_user_logged_in()) :
    global $wpdb;

    $user_id = get_current_user_id();

    // Recupera gli script generati associati all'utente
    $scripts = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT id, campaign_name, created_at FROM {$wpdb->prefix}script_generati WHERE user_id = %d ORDER BY created_at DESC",
            $user_id
        )
    );
?>
<div class="ai-negative-kw-tool">
    <h2>Script Generati</h2>
    <p>Seleziona uno script per visualizzarlo:</p>

    <?php if (!empty($scripts)) : ?>
        <form method="post" action="">
            <label for="script-select">Seleziona uno script:</label>
            <select id="script-select" name="script_id" required>
                <option value="">-- Seleziona uno script --</option>
                <?php foreach ($scripts as $script) : ?>
                    <option value="<?php echo esc_attr($script->id); ?>">
                        <?php echo esc_html($script->campaign_name . ' - ' . $script->created_at); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="view_script">Visualizza Script</button>
        </form>

        <?php
        // Gestione della richiesta POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['view_script'])) {
            // Sanitizzazione dei dati
            $script_id = intval($_POST['script_id']);

            if ($script_id > 0) {
                // Recupera i dettagli dello script
                $selected_script = $wpdb->get_row(
                    $wpdb->prepare(
                        "SELECT campaign_name, strategy FROM {$wpdb->prefix}script_generati WHERE id = %d AND user_id = %d",
                        $script_id, $user_id
                    )
                );

                if ($selected_script) : ?>
                    <div style="margin-top: 20px;">
                        <h3>Script per la campagna: <?php echo esc_html($selected_script->campaign_name); ?></h3>
                        <textarea readonly style="width: 100%; height: 300px;">
function main() {
    var campaignName = "<?php echo esc_html($selected_script->campaign_name); ?>";
    var campaignStrategyDescription = "<?php echo esc_html($selected_script->strategy); ?>";

    analyzeAdGroups(campaignName, campaignStrategyDescription);
}

function analyzeAdGroups(campaignName, campaignStrategyDescription) {
    // Implementazione dello script Google Ads
}
                        </textarea>
                    </div>
                <?php else : ?>
                    <p>Errore: Nessuno script trovato per l'ID selezionato.</p>
                <?php endif;
            } else {
                echo '<p>Errore: Seleziona uno script valido.</p>';
            }
        }
        ?>

    <?php else : ?>
        <p>Non sono stati trovati script generati.</p>
    <?php endif; ?>
</div>
<?php else : ?>
<p>Devi effettuare il login per visualizzare questa pagina.</p>
<?php endif; ?>