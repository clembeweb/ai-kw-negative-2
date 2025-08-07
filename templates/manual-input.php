<?php
if (is_user_logged_in()) :
    global $wpdb;

    // Recupera l'ID dell'utente attuale
    $user_id = get_current_user_id();

    // Recupera gli script generati associati all'utente
    $saved_scripts = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT id, campaign_name, strategy FROM {$wpdb->prefix}script_generati WHERE user_id = %d ORDER BY created_at DESC",
            $user_id
        )
    );

    // Gestione del modulo POST per nuovo inserimento
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['campaign_name']) && isset($_POST['strategy'])) {
        $campaign_name = sanitize_text_field($_POST['campaign_name']);
        $strategy = sanitize_textarea_field($_POST['strategy']);

        // Salvataggio nel database
        $result = $wpdb->insert(
            $wpdb->prefix . 'script_generati',
            [
                'user_id' => $user_id,
                'campaign_name' => $campaign_name,
                'strategy' => $strategy,
                'created_at' => current_time('mysql'),
            ],
            ['%d', '%s', '%s', '%s']
        );

        if ($result !== false) {
            // Redirect alla pagina di generazione script
            wp_redirect(home_url('ai-negative-kw/?step=generate-script'));
            exit; // Termina l'esecuzione
        } else {
            http_response_code(500);
            echo 'Errore durante il salvataggio dei dati. Riprova.';
        }
        exit; // Termina l'elaborazione per evitare output aggiuntivo
    }
?>

<div class="ai-negative-kw-tool">
    <h2>Inserimento Dati Manuale o Utilizzo di Script Salvati</h2>

    <!-- Modulo per nuovo inserimento -->
    <h3>Inserisci i Dati per una Nuova Campagna</h3>
    <form method="post" action="">
        <label for="campaign_name">Nome Campagna:</label><br>
        <input type="text" id="campaign_name" name="campaign_name" required><br><br>
        
        <label for="strategy">Strategia della Campagna:</label><br>
        <textarea id="strategy" name="strategy" rows="4" required></textarea><br><br>
        
        <button type="submit">Salva Dati</button>
    </form>

    <!-- Select per script salvati -->
    <?php if (!empty($saved_scripts)) : ?>
        <h3>Seleziona uno Script Salvato</h3>
        <form method="get" action="<?php echo esc_url(home_url('ai-negative-kw/')); ?>">
            <input type="hidden" name="step" value="generate-script">
            <label for="saved_script">Script Salvati:</label><br>
            <select id="saved_script" name="script_id" required>
                <option value="">-- Seleziona uno Script --</option>
                <?php foreach ($saved_scripts as $script) : ?>
                    <option value="<?php echo esc_attr($script->id); ?>">
                        <?php echo esc_html($script->campaign_name); ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>
            <button type="submit">Utilizza Script Selezionato</button>
        </form>
    <?php else : ?>
        <p>Non ci sono script salvati. Inserisci un nuovo script sopra per iniziare.</p>
    <?php endif; ?>
</div>

<?php else : ?>
<p>Devi effettuare il login per accedere a questa funzionalità.</p>
<?php endif; ?>
