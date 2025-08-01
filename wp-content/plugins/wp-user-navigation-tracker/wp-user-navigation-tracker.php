<?php
/**
 * Plugin Name: WP User Navigation Tracker
 * Description: Tracks user navigation from entry to exit using session ID and IP (hashed). Includes dashboard and storage optimization.
 * Version: 1.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

// Load plugin files
require_once plugin_dir_path(__FILE__) . 'includes/tracker.php';
require_once plugin_dir_path(__FILE__) . 'includes/storage.php';
require_once plugin_dir_path(__FILE__) . 'includes/dashboard.php';
require_once plugin_dir_path(__FILE__) . 'includes/settings.php';

// Create logs directory on activation
register_activation_hook(__FILE__, function() {
    $upload_dir = wp_upload_dir();
    $tracking_dir = trailingslashit($upload_dir['basedir']) . 'user-tracking';
    if (!file_exists($tracking_dir)) {
        wp_mkdir_p($tracking_dir);
    }
});
