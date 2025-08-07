<?php

namespace AiNegativeKW\Service;

use WP_Error;

/**
 * Manage CRUD for generated scripts.
 */
class ScriptManager
{
    private \wpdb $db;

    public function __construct(?\wpdb $db = null)
    {
        global $wpdb;
        $this->db = $db ?: $wpdb;
    }

    /**
     * Save a script ensuring uniqueness by user and campaign.
     */
    public function saveScript(int $userId, string $campaignName, string $scriptText)
    {
        $campaign = sanitize_text_field($campaignName);
        $script   = wp_kses_post($scriptText);
        $table    = $this->db->prefix . 'script_generati';
        $existing = $this->db->get_var($this->db->prepare(
            "SELECT id FROM {$table} WHERE user_id = %d AND campaign_name = %s",
            $userId,
            $campaign
        ));

        if ($existing) {
            return new WP_Error('duplicate', __('Script already exists for this campaign.', 'ai-negative-kw'));
        }

        $inserted = $this->db->insert($table, [
            'user_id'       => $userId,
            'campaign_name' => $campaign,
            'script_text'   => $script,
        ], ['%d', '%s', '%s']);

        return (bool) $inserted;
    }

    /**
     * Retrieve scripts for current user.
     *
     * @return array<int, array<string, string>>
     */
    public function getScripts(): array
    {
        $table = $this->db->prefix . 'script_generati';
        $rows  = $this->db->get_results("SELECT id, campaign_name AS campaign, created_at FROM {$table}", ARRAY_A);

        foreach ($rows as &$row) {
            $row['download_url'] = admin_url('admin-post.php?action=ai_negative_kw_download&id=' . $row['id']);
        }

        return $rows;
    }
}
