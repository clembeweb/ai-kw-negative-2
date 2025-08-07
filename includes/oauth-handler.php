<?php
//require_once plugin_dir_path(__FILE__) . 'vendor/autoload.php'; // Autoloader di Composer per Google Client
/**
 * Ottieni il Google Client configurato per Google Ads.
 */
function ai_negative_kw_get_google_client() {
    $client = new Google_Client();
    $client->setAuthConfig(plugin_dir_path(__FILE__) . 'client_credentials.json'); // File delle credenziali
    $client->addScope('https://www.googleapis.com/auth/adwords'); // Scopo per Google Ads
    $client->setAccessType('offline'); // Assicura che venga ricevuto un refresh token
    $client->setPrompt('select_account consent'); // Richiede un refresh token ad ogni accesso
    $client->setRedirectUri(home_url('ai-negative-kw/?step=select-campaign')); // Redireziona alla pagina appropriata
    // Aggiungiamo ?gads_oauth_callback=1 così il nostro hook su init lo intercetta
    //$client->setRedirectUri(home_url('ai-negative-kw/?step=select-campaign&gads_oauth_callback=1'));


    // Recupera il token salvato per l'utente attuale
    $user_id = get_current_user_id();
    $token = get_user_meta($user_id, 'ai_negative_kw_access_token', true);

    if ($token) {
        $client->setAccessToken($token);

        // Se il token è scaduto, prova a rigenerarlo con il refresh token
        if ($client->isAccessTokenExpired()) {
            $refreshToken = get_user_meta($user_id, 'ai_negative_kw_refresh_token', true);
            if ($refreshToken) {
                $client->fetchAccessTokenWithRefreshToken($refreshToken);
                // Salva il nuovo access token
                update_user_meta($user_id, 'ai_negative_kw_access_token', $client->getAccessToken());
            }
        }
    }

    return $client;
}

/**
 * Gestisce il callback OAuth per salvare i token.
 */
function ai_negative_kw_handle_oauth_callback() {
    $client = ai_negative_kw_get_google_client();

    // Controlla se è stato ricevuto un codice di autorizzazione
    if (isset($_GET['code'])) {
        $auth_code = sanitize_text_field($_GET['code']);

        try {
            // Autentica il client e scambia il codice per ottenere i token di accesso
            $client->authenticate($auth_code);
            $accessToken = $client->getAccessToken();

            // Salva il token di accesso e il refresh token per l'utente attuale
            $user_id = get_current_user_id();
            update_user_meta($user_id, 'ai_negative_kw_access_token', $accessToken);

            if (isset($accessToken['refresh_token'])) {
                update_user_meta($user_id, 'ai_negative_kw_refresh_token', $accessToken['refresh_token']);
            }

            // Reindirizza alla pagina di selezione della campagna con successo
            wp_redirect(home_url('ai-negative-kw/?step=select-campaign&status=connected'));
            exit();
        } catch (Exception $e) {
            // Visualizza un messaggio di errore se qualcosa va storto
            wp_die('Errore durante l\'autenticazione con Google Ads: ' . $e->getMessage());
        }
    } else {
        // Se manca il codice, reindirizza alla pagina con un errore
        wp_redirect(home_url('ai-negative-kw/?step=select-campaign&status=error'));
        exit();
    }
}

/**
 * Genera il link di autenticazione per Google Ads.
 */
function ai_negative_kw_get_auth_url() {
    $client = ai_negative_kw_get_google_client();
    return $client->createAuthUrl();
}

/**
 * Shortcode per mostrare il pulsante di autenticazione.
 */
function ai_negative_kw_auth_shortcode() {
    $auth_url = ai_negative_kw_get_auth_url();
    return '<a href="' . esc_url($auth_url) . '" class="button">Autenticati con Google Ads</a>';
}
add_shortcode('ai_negative_kw_auth', 'ai_negative_kw_auth_shortcode');

/**
 * Registra il callback OAuth.
 */
add_action('init', function () {
    // Se siamo alla pagina di selezione campagna e c'è un code, eseguo il callback
    if (
      isset($_GET['step'], $_GET['code']) &&
      $_GET['step'] === 'select-campaign'
    ) {
        ai_negative_kw_handle_oauth_callback();
    }
});
