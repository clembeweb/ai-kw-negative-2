<?php

namespace AiNegativeKW\Admin;

use AiNegativeKW\Service\GAdsService;
use AiNegativeKW\Service\KeywordService;
use AiNegativeKW\Service\ScriptManager;

/**
 * Register admin pages.
 */
class AdminMenu
{
    private ScriptManager $scripts;
    private KeywordService $keywords;
    private GAdsService $gads;

    public function __construct(ScriptManager $scripts, KeywordService $keywords, GAdsService $gads)
    {
        $this->scripts  = $scripts;
        $this->keywords = $keywords;
        $this->gads     = $gads;
        add_action('admin_menu', [$this, 'register']);
    }

    public function register(): void
    {
        add_menu_page(
            __('AI Negative KW', 'ai-negative-kw'),
            __('AI Negative KW', 'ai-negative-kw'),
            'manage_options',
            'ai-negative-kw',
            [$this, 'renderCampaignForm'],
            'dashicons-filter'
        );

        add_submenu_page(
            'ai-negative-kw',
            __('Scripts', 'ai-negative-kw'),
            __('Scripts', 'ai-negative-kw'),
            'manage_options',
            'ai-negative-kw-scripts',
            [$this, 'renderScripts']
        );

        add_submenu_page(
            'ai-negative-kw',
            __('Keywords', 'ai-negative-kw'),
            __('Keywords', 'ai-negative-kw'),
            'manage_options',
            'ai-negative-kw-keywords',
            [$this, 'renderKeywords']
        );
    }

    public function renderCampaignForm(): void
    {
        $template = plugin_dir_path(__DIR__) . '../templates/admin/campaign-form.php';
        load_template($template, true, [
            'nonce'      => wp_create_nonce('ai_negative_kw_campaign'),
            'gadsService' => $this->gads,
        ]);
    }

    public function renderScripts(): void
    {
        $table = new ScriptListTable($this->scripts);
        $table->prepare_items();
        $template = plugin_dir_path(__DIR__) . '../templates/admin/script-list.php';
        load_template($template, true, ['table' => $table]);
    }

    public function renderKeywords(): void
    {
        $table = new KeywordListTable($this->keywords);
        $table->prepare_items();
        $template = plugin_dir_path(__DIR__) . '../templates/admin/keyword-list.php';
        load_template($template, true, ['table' => $table]);
    }
}
