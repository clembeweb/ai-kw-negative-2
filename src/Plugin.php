<?php

namespace AiNegativeKW;

use AiNegativeKW\Admin\AdminMenu;
use AiNegativeKW\Service\GAdsService;
use AiNegativeKW\Service\KeywordService;
use AiNegativeKW\Service\ScriptManager;

/**
 * Main plugin controller.
 */
class Plugin
{
    public static function init(): void
    {
        $self = new self();
        add_action('plugins_loaded', [$self, 'boot']);
    }

    public function boot(): void
    {
        $scriptManager = new ScriptManager();
        $keywordService = new KeywordService();
        $gadsService    = new GAdsService();

        new AdminMenu($scriptManager, $keywordService, $gadsService);

        add_shortcode('ai_negative_kw', [$keywordService, 'renderShortcode']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function enqueueAssets(): void
    {
        $base = plugin_dir_url(dirname(__DIR__));
        wp_enqueue_style('ai-negative-kw', $base . 'assets/css/style.css', [], '1.0');
        wp_enqueue_style('datatables', 'https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css', [], '1.13.6');
        wp_enqueue_script('datatables', 'https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js', ['jquery'], '1.13.6', true);
        wp_enqueue_script('ai-negative-kw', $base . 'assets/js/app.js', ['jquery', 'datatables'], '1.0', true);
    }

    /**
     * Run on plugin activation.
     */
    public static function activate(): void
    {
        global $wpdb;
        $table   = $wpdb->prefix . 'script_generati';
        $charset = $wpdb->get_charset_collate();
        $sql     = "CREATE TABLE IF NOT EXISTS {$table} (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT UNSIGNED NOT NULL,
            campaign_name VARCHAR(255) NOT NULL,
            script_text LONGTEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_campaign (user_id, campaign_name)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
