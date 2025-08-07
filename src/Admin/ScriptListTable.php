<?php

namespace AiNegativeKW\Admin;

use AiNegativeKW\Service\ScriptManager;
use WP_List_Table;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Table for generated scripts.
 */
class ScriptListTable extends WP_List_Table
{
    private ScriptManager $scripts;

    public function __construct(ScriptManager $scripts)
    {
        $this->scripts = $scripts;
        parent::__construct([
            'singular' => 'script',
            'plural'   => 'scripts',
            'ajax'     => false,
        ]);
    }

    public function get_columns(): array
    {
        return [
            'campaign'   => __('Campaign', 'ai-negative-kw'),
            'created_at' => __('Created', 'ai-negative-kw'),
            'actions'    => __('Actions', 'ai-negative-kw'),
        ];
    }

    public function prepare_items(): void
    {
        $this->items = $this->scripts->getScripts();
        $columns = $this->get_columns();
        $this->_column_headers = [$columns, [], []];
    }

    public function column_default($item, $column_name)
    {
        switch ($column_name) {
            case 'campaign':
            case 'created_at':
                return esc_html($item[$column_name] ?? '');
            case 'actions':
                $download = esc_url($item['download_url'] ?? '#');
                return '<a href="' . $download . '" class="button">' . esc_html__('Download', 'ai-negative-kw') . '</a>';
            default:
                return '';
        }
    }
}
