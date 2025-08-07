CREATE TABLE IF NOT EXISTS wp_script_generati (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    campaign_name VARCHAR(255) NOT NULL,
    script_text LONGTEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_campaign (user_id, campaign_name)
);
