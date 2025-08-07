<?php
/*
Plugin Name: AI Negative KW Tool
Description: Strumento per generare e gestire keyword negate nelle campagne Google Ads con supporto OAuth e gestione frontend.
Version: 1.0
Author: Tuo Nome
*/

if (!defined('ABSPATH')) {
    exit; // Previene accessi diretti
}
require_once plugin_dir_path(__FILE__) . 'vendor/autoload.php';

// **Inclusione dei file necessari**
require_once plugin_dir_path(__FILE__) . 'includes/database.php';       // Gestione database
require_once plugin_dir_path(__FILE__) . 'includes/shortcodes.php';    // Shortcode centralizzato
require_once plugin_dir_path(__FILE__) . 'includes/api-handler.php';   // Endpoint API REST
require_once plugin_dir_path(__FILE__) . 'includes/oauth-handler.php'; // Gestione OAuth Google Ads
require_once plugin_dir_path(__FILE__) . 'includes/campaign-processor.php'; // Funzioni per campagne



// **Funzione di attivazione del plugin**
function ai_negative_kw_activate() {
    include_once plugin_dir_path(__FILE__) . 'includes/database.php';
    ai_negative_kw_create_tables(); // Crea le tabelle necessarie nel database
}
register_activation_hook(__FILE__, 'ai_negative_kw_activate');

// **Funzione di disattivazione del plugin**
function ai_negative_kw_deactivate() {
    // Logica opzionale per cleanup
}
register_deactivation_hook(__FILE__, 'ai_negative_kw_deactivate');

// **Caricamento degli asset (CSS e JS)**
function ai_negative_kw_enqueue_assets() {
    // Carica stile CSS
    wp_enqueue_style(
        'ai-negative-kw-style',
        plugin_dir_url(__FILE__) . 'assets/css/style.css',
        [],
        '1.0'
    );

    // Carica script JS
    wp_enqueue_script(
        'ai-negative-kw-script',
        plugin_dir_url(__FILE__) . 'assets/js/script.js',
        ['jquery'], // Dipendenza da jQuery
        '1.0',
        true // Carica nel footer
    );
}
add_action('wp_enqueue_scripts', 'ai_negative_kw_enqueue_assets');
