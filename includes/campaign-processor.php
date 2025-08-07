<?php
if (!defined('ABSPATH')) {
    exit; // Previene accessi diretti
}

use Google\Ads\GoogleAds\Lib\V14\GoogleAdsClientBuilder;

/**
 * Ritorna gli account accessibili (per Manager Account).
 * Se l’utente è su un account standard, lista semplicemente quell’unico customer.
 * @return array<array{resourceName:string,id:string}>
 */
function ai_negative_kw_list_customer_accounts() {
    $client = ai_negative_kw_get_google_client();
    $gaClient = (new GoogleAdsClientBuilder())
        ->withOAuth2Credential($client)
        ->build();

    // Service per gli account
    $customerService = $gaClient->getCustomerServiceClient();
    $resp = $customerService->listAccessibleCustomers();
    $out = [];
    foreach ($resp->getResourceNames() as $resName) {
        // resName es. "customers/1234567890"
        $id = str_replace('customers/', '', $resName);
        $out[] = [
            'resourceName' => $resName,
            'id'           => $id,
        ];
    }
    return $out;
}

/**
 * Ritorna le campagne per un dato customer_id.
 * @param string $customerId es. "1234567890"
 * @return array<array{id:int,name:string}>
 */
function ai_negative_kw_list_campaigns($customerId) {
    $client = ai_negative_kw_get_google_client();
    $gaClient = (new GoogleAdsClientBuilder())
        ->withOAuth2Credential($client)
        ->build();

    $service = $gaClient->getGoogleAdsServiceClient();
    $query = 'SELECT campaign.id, campaign.name FROM campaign ORDER BY campaign.id';
    $response = $service->search($customerId, $query);

    $out = [];
    foreach ($response->iterateAllElements() as $row) {
        $campaign = $row->getCampaign();
        $out[] = [
            'id'   => $campaign->getId(),
            'name' => $campaign->getName(),
        ];
    }
    return $out;
}

/**
 * Esegue il processo di analisi delle campagne Google Ads con API V14.
 *
 * @param int $campaign_id ID della campagna selezionata.
 * @param int $user_id     ID dell'utente che ha selezionato la campagna.
 * @return array           Risultato dell'elaborazione (successo o errore).
 */
function ai_negative_kw_process_campaign( $campaign_id, $user_id ) {
    global $wpdb;

    // 1) Ottieni il client Google autenticato
    $client = ai_negative_kw_get_google_client();
    if ( ! $client ) {
        return [
            'success' => false,
            'message' => 'Utente non autenticato con Google Ads.'
        ];
    }

    // 2) Recupera il customer_id salvato per questo utente
    $customer_id = get_user_meta( $user_id, 'selected_customer_id', true );
    if ( empty( $customer_id ) ) {
        return [
            'success' => false,
            'message' => 'Nessun account Google Ads selezionato.'
        ];
    }

    try {
        // 3) Inizializza il GoogleAdsClient
        $googleAdsClient = ( new GoogleAdsClientBuilder() )
            ->withOAuth2Credential( $client )
            ->build();

        // 4) Definisci la query per ottenere i termini di ricerca
        $query = sprintf(
            "SELECT search_term_view.search_term, metrics.impressions
             FROM search_term_view
             WHERE campaign.id = %d",
            $campaign_id
        );

        // 5) Esegui la ricerca
        $response = $googleAdsClient
            ->getGoogleAdsServiceClient()
            ->search( $customer_id, $query );

        // 6) Filtra i termini con poche impressioni
        $negative_keywords = [];
        foreach ( $response->iterateAllElements() as $row ) {
            $term        = $row->getSearchTermView()->getSearchTerm();
            $impressions = $row->getMetrics()->getImpressions();

            // Esempio: consideriamo "negative" i termini con <100 impressioni
            if ( $impressions < 100 ) {
                $negative_keywords[] = $term;
            }
        }

        // 7) Salva le keyword negate nel DB
        foreach ( $negative_keywords as $keyword ) {
            $wpdb->insert(
                $wpdb->prefix . 'kw_negate',
                [
                    'campaign_id' => $campaign_id,
                    'user_id'     => $user_id,
                    'keyword'     => sanitize_text_field( $keyword ),
                    'created_at'  => current_time( 'mysql' ),
                ],
                [ '%d', '%d', '%s', '%s' ]
            );
        }

        return [
            'success'  => true,
            'message'  => 'Elaborazione completata con successo.',
            'keywords' => $negative_keywords,
        ];
    } catch ( Exception $e ) {
        return [
            'success' => false,
            'message' => 'Errore durante l\'elaborazione: ' . $e->getMessage(),
        ];
    }
}


/**
 * Richiama i dati della campagna dal database.
 * 
 * @param int $campaign_id ID della campagna.
 * @param int $user_id ID dell'utente.
 * @return object|null Dati della campagna o null se non trovata.
 */
function ai_negative_kw_get_campaign($campaign_id, $user_id) {
    global $wpdb;

    return $wpdb->get_row(
        $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}script_generati WHERE id = %d AND user_id = %d",
            $campaign_id,
            $user_id
        )
    );
}

/**
 * Visualizza i risultati delle keyword negate.
 * 
 * @param int $campaign_id ID della campagna.
 * @param int $user_id ID dell'utente.
 * @return array Lista delle keyword negate.
 */
function ai_negative_kw_get_negative_keywords($campaign_id, $user_id) {
    global $wpdb;

    return $wpdb->get_results(
        $wpdb->prepare(
            "SELECT keyword, created_at FROM {$wpdb->prefix}kw_negate WHERE campaign_id = %d AND user_id = %d ORDER BY created_at DESC",
            $campaign_id,
            $user_id
        )
    );
}
