<?php

namespace AiNegativeKW\Admin;

use AiNegativeKW\Service\KeywordService;
use WP_List_Table;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Table for stored keywords.
 */
class KeywordListTable extends WP_List_Table
{
    private KeywordService $keywords;

    public function __construct(KeywordService $keywords)
    {
        $this->keywords = $keywords;
        parent::__construct([
            'singular' => 'keyword',
            'plural'   => 'keywords',
            'ajax'     => false,
        ]);
    }

    public function get_columns(): array
    {
        return [
            'keyword'    => __('Keyword', 'ai-negative-kw'),
            'created_at' => __('Created', 'ai-negative-kw'),
        ];
    }

    public function prepare_items(): void
    {
        $this->items = $this->keywords->getKeywords();
        $columns = $this->get_columns();
        $this->_column_headers = [$columns, [], []];
    }

    public function column_default($item, $column_name)
    {
        return esc_html($item[$column_name] ?? '');
    }
}
