<?php
if (!defined('ABSPATH')) exit;

add_action('template_redirect', 'wpnt_track_user_navigation');

function wpnt_track_user_navigation() {
    if (is_admin() || wpnt_is_tracking_disabled()) return;

    $session_id = wpnt_get_session_id();
    $ip = wpnt_get_hashed_ip();
    $url = esc_url_raw($_SERVER['REQUEST_URI']);
    $timestamp = time();

    $entry = compact('session_id', 'ip', 'url', 'timestamp');
    wpnt_store_navigation_data($entry);
}

function wpnt_get_session_id() {
    if (!session_id()) session_start();
    if (!isset($_SESSION['wpnt_sid'])) {
        $_SESSION['wpnt_sid'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['wpnt_sid'];
}

function wpnt_get_hashed_ip() {
    $ip = $_SERVER['REMOTE_ADDR'];
    return hash('sha256', $ip . wp_salt());
}

function wpnt_is_tracking_disabled() {
    $excluded_pages = get_option('wpnt_excluded_pages', []);
    return is_page($excluded_pages);
}
