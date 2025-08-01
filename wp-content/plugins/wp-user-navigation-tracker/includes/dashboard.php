<?php
if (!defined('ABSPATH')) exit;

add_action('admin_enqueue_scripts', 'wpnt_enqueue_dashboard_assets');

function wpnt_enqueue_dashboard_assets($hook) {
    if ($hook === 'toplevel_page_wpnt-dashboard' || $hook === 'user-tracker_page_wpnt-settings') {
        wp_enqueue_style('wpnt-dashboard-css', plugin_dir_url(__FILE__) . '../assets/css/dashboard.css');
        wp_enqueue_script('wpnt-dashboard-js', plugin_dir_url(__FILE__) . '../assets/js/dashboard.js', [], false, true);
    }
}

add_action('admin_menu', 'wpnt_add_dashboard');

function wpnt_add_dashboard() {
    add_menu_page('User Navigation Tracker', 'User Tracker', 'manage_options', 'wpnt-dashboard', 'wpnt_render_dashboard', 'dashicons-chart-area');
}

function wpnt_render_dashboard() {
    echo '<div class="wrap"><h1>User Navigation Tracker</h1>';
    echo '<p>Recent Navigation Logs</p>';

    $upload_dir = wp_upload_dir();
    $log_dir = trailingslashit($upload_dir['basedir']) . 'user-tracking/';
    $latest_file = $log_dir . 'log-' . date('Y-m-d') . '.jsonl';

    if (file_exists($latest_file)) {
        $lines = file($latest_file);
        echo '<table class="widefat"><thead><tr><th>Session ID</th><th>URL</th><th>Timestamp</th></tr></thead><tbody>';
        foreach (array_slice(array_reverse($lines), 0, 50) as $line) {
            $entry = json_decode($line, true);
            echo '<tr><td>' . esc_html($entry['session_id']) . '</td><td>' . esc_html($entry['url']) . '</td><td>' . date('Y-m-d H:i:s', $entry['timestamp']) . '</td></tr>';
        }
        echo '</tbody></table>';
    } else {
        echo '<p>No data yet.</p>';
    }

    echo '</div>';
}
