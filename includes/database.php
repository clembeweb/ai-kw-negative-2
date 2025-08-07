<?php
if (!defined('ABSPATH')) {
    exit; // Previene accessi diretti
}

/**
 * Crea le tabelle necessarie per il plugin nel database.
 */
function ai_negative_kw_create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    // Tabella per gli script generati
    $scripts_table = $wpdb->prefix . 'script_generati';
    $scripts_sql = "CREATE TABLE IF NOT EXISTS $scripts_table (
        id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT(20) UNSIGNED NOT NULL,
        campaign_name VARCHAR(255) NOT NULL,
        strategy TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;";

    // Tabella per le keyword negate
    $kw_table = $wpdb->prefix . 'kw_negate';
    $kw_sql = "CREATE TABLE IF NOT EXISTS $kw_table (
        id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        campaign_id BIGINT(20) UNSIGNED NOT NULL,
        user_id BIGINT(20) UNSIGNED NOT NULL,
        adgroup_name VARCHAR(255) NOT NULL,
        keyword TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (campaign_id) REFERENCES $scripts_table(id) ON DELETE CASCADE
    ) $charset_collate;";


    // Esecuzione delle query di creazione
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($scripts_sql);
    dbDelta($kw_sql);
}

/**
 * Funzione per rimuovere le tabelle al momento della disinstallazione del plugin.
 */
function ai_negative_kw_remove_tables() {
    global $wpdb;

    $scripts_table = $wpdb->prefix . 'script_generati';
    $kw_table = $wpdb->prefix . 'kw_negate';

    // Eliminazione tabelle
    $wpdb->query("DROP TABLE IF EXISTS $kw_table;");
    $wpdb->query("DROP TABLE IF EXISTS $scripts_table;");
}
