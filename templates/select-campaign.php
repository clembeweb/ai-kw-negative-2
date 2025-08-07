<?php
// templates/select-campaign.php

// Verifica che l'utente sia autenticato in WordPress
if ( ! is_user_logged_in() ) {
    echo '<p>Devi effettuare il login per accedere a questa funzionalità.</p>';
    return;
}

$user_id     = get_current_user_id();
$access_token = get_user_meta( $user_id, 'ai_negative_kw_access_token', true );

// Se non abbiamo ancora un token, chiediamo l’OAuth
if ( ! $access_token ) {
    if ( function_exists( 'ai_negative_kw_get_auth_url' ) ) {
        $auth_url = ai_negative_kw_get_auth_url();
        ?>
        <div class="ai-negative-kw-tool">
            <h2>Collega Google Ads</h2>
            <p>Per utilizzare questa funzionalità, collega il tuo account Google Ads:</p>
            <a href="<?php echo esc_url( $auth_url ); ?>" class="button">Autenticati con Google Ads</a>
            <p>
                Torna alla 
                <a href="<?php echo esc_url( add_query_arg( 'step', 'main', home_url( 'ai-negative-kw/' ) ) ); ?>">
                    pagina principale
                </a>.
            </p>
        </div>
        <?php
    } else {
        echo '<p>Errore: la funzione di autenticazione non è disponibile.</p>';
    }
    return;
}

// A questo punto abbiamo il token: costruiamo il client
$client = ai_negative_kw_get_google_client();
if ( ! $client ) {
    echo '<p>Impossibile autenticare il client Google. <a href="' 
         . esc_url( ai_negative_kw_get_auth_url() ) 
         . '">Riprova</a>.</p>';
    return;
}

// Includiamo il processor che definisce le funzioni di elenco
require_once plugin_dir_path( __FILE__ ) . '../includes/campaign-processor.php';

// 1) Gestione selezione account (customer)
$selected_customer = get_user_meta( $user_id, 'selected_customer_id', true );
if ( ! $selected_customer ) {
    // Lista account accessibili
    $accounts = ai_negative_kw_list_customer_accounts();
    ?>
    <div class="ai-negative-kw-tool">
        <h2>Seleziona un account Google Ads</h2>
        <form method="post">
            <select name="customer_id" required>
                <option value="">-- Scegli account --</option>
                <?php foreach ( $accounts as $acc ) : ?>
                    <option value="<?php echo esc_attr( $acc['id'] ); ?>">
                        <?php echo esc_html( $acc['id'] ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="select_customer" class="button">Seleziona</button>
        </form>
    </div>
    <?php
    // Salvataggio della scelta
    if ( isset( $_POST['select_customer'] ) && ! empty( $_POST['customer_id'] ) ) {
        update_user_meta( $user_id, 'selected_customer_id', sanitize_text_field( $_POST['customer_id'] ) );
        // ricarica la pagina per passare allo step successivo
        wp_redirect( add_query_arg( 'step', 'select-campaign', home_url( 'ai-negative-kw/' ) ) );
        exit;
    }
    return;
}

// 2) Gestione selezione campagna
$campaigns = ai_negative_kw_list_campaigns( $selected_customer );
?>
<div class="ai-negative-kw-tool">
    <h2>Seleziona una Campagna (Account: <?php echo esc_html( $selected_customer ); ?>)</h2>
    <form method="post">
        <select name="campaign_id" required>
            <option value="">-- Scegli campagna --</option>
            <?php foreach ( $campaigns as $c ) : ?>
                <option value="<?php echo esc_attr( $c['id'] ); ?>">
                    <?php echo esc_html( $c['name'] ); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" name="process_campaign" class="button">Processa Campagna</button>
    </form>
</div>
<?php
if ( isset( $_POST['process_campaign'] ) && ! empty( $_POST['campaign_id'] ) ) {
    $sel = intval( $_POST['campaign_id'] );
    update_user_meta( $user_id, 'selected_campaign_id', $sel );
    echo '<p>Campagna <strong>' . esc_html( $sel ) . '</strong> selezionata! ';
    echo 'Procedi alla <a href="' 
        . esc_url( add_query_arg( 'step', 'view-results', home_url( 'ai-negative-kw/' ) ) ) 
        . '">pagina dei risultati</a>.</p>';
}
