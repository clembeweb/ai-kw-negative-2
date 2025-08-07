<?php
if (!defined('ABSPATH')) {
    exit; // Previene accessi diretti
}

/**
 * Shortcode unico per il plugin AI Negative KW Tool
 * Questo shortcode gestisce tutte le funzionalità basandosi sui parametri URL.
	Esempio URL
	URL principale: https://tuodominio.com/gestione-kw-negate/?step=main
	Generazione script: https://tuodominio.com/gestione-kw-negate/?step=generate-script
	Selezione campagne: https://tuodominio.com/gestione-kw-negate/?step=select-campaign
	Visualizzazione risultati: https://tuodominio.com/gestione-kw-negate/?step=view-results
 */
function ai_negative_kw_tool_shortcode() {
    ob_start();

    // Determina l'azione corrente in base al parametro 'step'
    $step = isset($_GET['step']) ? sanitize_text_field($_GET['step']) : 'main';

    // Switch dinamico per gestire il flusso
    switch ($step) {
        case 'main': // Pagina principale
            include plugin_dir_path(__FILE__) . '../templates/main-page.php';
            break;

        case 'generate-script': // Generazione dello script
            include plugin_dir_path(__FILE__) . '../templates/generated-script.php';
            break;

        case 'select-campaign': // Selezione campagne Google Ads
            include plugin_dir_path(__FILE__) . '../templates/select-campaign.php';
            break;

        case 'view-results': // Visualizzazione keyword negate
            include plugin_dir_path(__FILE__) . '../templates/kw-results.php';
            break;
			
		case 'manual-input': // Inserimento manuale
			include plugin_dir_path(__FILE__) . '../templates/manual-input.php';
			break;

        default: // Caso predefinito per azioni non valide
            echo '<p>Azione non valida. Torna alla <a href="' . esc_url(home_url('ai-negative-kw/?step=main')) . '">pagina principale</a>.</p>';
            break;
    }

    return ob_get_clean();
}
add_shortcode('ai_negative_kw_tool', 'ai_negative_kw_tool_shortcode');
