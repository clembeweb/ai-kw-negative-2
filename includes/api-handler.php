<?php
if (!defined('ABSPATH')) {
    exit; // Previene accessi diretti
}

/**
 * Registra gli endpoint REST necessari per il plugin.
 */
add_action('rest_api_init', function () {
    // Endpoint per salvare le keyword negate
    register_rest_route('ai-negative-kw/v1', '/save-results', [
        'methods' => 'POST',
        'callback' => 'ai_negative_kw_save_results',
        'permission_callback' => '__return_true', // Può essere esteso per autenticazioni aggiuntive
    ]);

    // Endpoint per recuperare le campagne salvate
    register_rest_route('ai-negative-kw/v1', '/get-campaigns', [
        'methods' => 'GET',
        'callback' => 'ai_negative_kw_get_campaigns',
        'permission_callback' => '__return_true', // Può essere esteso per autenticazioni aggiuntive
    ]);
	
        // Endpoint per recuperare le campagne salvate
    register_rest_route('ai-negative-kw/v1', '/log-suggestion', [
        'methods' => 'GET',
        'callback' => 'logSuggestionsToWordPress',
        'permission_callback' => '__return_true', // Può essere esteso per autenticazioni aggiuntive
    ]);

    
});

/**
 * Callback per salvare le keyword negate.
 * 
 * @param WP_REST_Request $request
 * @return WP_REST_Response
 */
function ai_negative_kw_save_results(WP_REST_Request $request) {
    global $wpdb;

    $campaign_id = intval($request->get_param('campaign_id'));
    $user_id = intval($request->get_param('user_id'));
    $keywords = $request->get_param('keywords');

    if (empty($campaign_id) || empty($user_id) || empty($keywords) || !is_array($keywords)) {
        return new WP_REST_Response(['error' => 'Dati mancanti o non validi.'], 400);
    }

    // Salvataggio delle keyword negate
    foreach ($keywords as $keyword) {
        $wpdb->insert(
            $wpdb->prefix . 'kw_negate',
            [
                'campaign_id' => $campaign_id,
                'user_id' => $user_id,
                'keyword' => sanitize_text_field($keyword),
                'created_at' => current_time('mysql'),
            ],
            ['%d', '%d', '%s', '%s']
        );
    }

    return new WP_REST_Response(['success' => 'Keyword negate salvate con successo.'], 200);
}

/**
 * Callback per recuperare le campagne salvate.
 * 
 * @param WP_REST_Request $request
 * @return WP_REST_Response
 */
function ai_negative_kw_get_campaigns(WP_REST_Request $request) {
    global $wpdb;

    $user_id = get_current_user_id();
    if (empty($user_id)) {
        return new WP_REST_Response(['error' => 'Utente non autenticato.'], 401);
    }

    $campaigns = $wpdb->get_results(
        $wpdb->prepare(
            "SELECT id, campaign_name, created_at FROM {$wpdb->prefix}script_generati WHERE user_id = %d",
            $user_id
        )
    );

    if (empty($campaigns)) {
        return new WP_REST_Response(['error' => 'Nessuna campagna trovata.'], 404);
    }

    return new WP_REST_Response(['success' => true, 'campaigns' => $campaigns], 200);
}


/**
 * Registra l'endpoint per salvare le keyword negate.
 */


/**
 * Salva le keyword negate nel database.
 *
 * @param WP_REST_Request $request
 * @return WP_REST_Response
 */
function logSuggestionsToWordPress(WP_REST_Request $request) {
    global $wpdb;

    $campaign_name = sanitize_text_field($request->get_param('campaign_name'));
    $adgroup_name = sanitize_text_field($request->get_param('adgroup_name'));
    $keywords = $request->get_param('keywords');
    $user_key = sanitize_text_field($request->get_param('user_key'));

    if (empty($campaign_name) || empty($adgroup_name) || empty($keywords) || !is_array($keywords)) {
        return new WP_REST_Response(['error' => 'Dati mancanti o non validi.'], 400);
    }

    // Recupera l'ID utente dal serial key
    $user_id = $wpdb->get_var($wpdb->prepare(
        "SELECT user_id FROM {$wpdb->usermeta} WHERE meta_key = 'serial_key' AND meta_value = %s",
        $user_key
    ));

    if (!$user_id) {
        return new WP_REST_Response(['error' => 'Utente non trovato.'], 404);
    }

    // Recupera l'ID della campagna
    $campaign_id = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM {$wpdb->prefix}script_generati WHERE campaign_name = %s AND user_id = %d",
        $campaign_name,
        $user_id
    ));

    if (!$campaign_id) {
        return new WP_REST_Response(['error' => 'Campagna non trovata.'], 404);
    }

    // Salva le keyword negate nel database
    foreach ($keywords as $keyword) {
        $wpdb->insert(
            $wpdb->prefix . 'kw_negate',
            [
                'campaign_id' => $campaign_id,
                'user_id' => $user_id,
                'adgroup_name' => $adgroup_name,
                'keyword' => sanitize_text_field($keyword),
                'created_at' => current_time('mysql'),
            ],
            ['%d', '%d', '%s', '%s', '%s']
        );
    }

    return new WP_REST_Response(['success' => 'Keyword negate salvate con successo.'], 200);
}

/* Delete Keywords */ 
add_action('rest_api_init', function () {
    register_rest_route('ai-negative-kw/v1', '/delete-keywords', [
        'methods' => 'POST',
        'callback' => 'ai_negative_kw_delete_keywords',
        'permission_callback' => function () {
            return is_user_logged_in();
        },
    ]);
});

function ai_negative_kw_delete_keywords(WP_REST_Request $request) {
    global $wpdb;

    $ids = $request->get_param('ids');
    if (empty($ids) || !is_array($ids)) {
        return new WP_REST_Response(['error' => 'Dati mancanti o non validi.'], 400);
    }

    $placeholders = implode(',', array_fill(0, count($ids), '%d'));
    $query = "DELETE FROM {$wpdb->prefix}kw_negate WHERE id IN ($placeholders)";

    $wpdb->query($wpdb->prepare($query, $ids));

    return new WP_REST_Response(['success' => 'Righe eliminate con successo.'], 200);
}


