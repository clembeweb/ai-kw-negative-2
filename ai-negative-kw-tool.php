<?php
/**
 * Plugin Name: AI Negative KW Tool
 * Description: Generate and manage negative keywords for Google Ads campaigns.
 * Version: 2.0.0
 * Author: Your Name
 * Requires at least: 6.0
 * Requires PHP: 8.1
 */

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';

AiNegativeKW\Plugin::init();

register_activation_hook(__FILE__, ['AiNegativeKW\\Plugin', 'activate']);
