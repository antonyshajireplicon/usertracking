<?php
if (!defined('ABSPATH')) exit;

function wpnt_store_navigation_data($data) {
    $upload_dir = wp_upload_dir();
    $log_dir = trailingslashit($upload_dir['basedir']) . 'user-tracking/';
    $log_file = $log_dir . 'log-' . date('Y-m-d') . '.jsonl';

    $line = json_encode($data) . PHP_EOL;
    file_put_contents($log_file, $line, FILE_APPEND | LOCK_EX);
}
