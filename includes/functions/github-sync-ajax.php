<?php
/**
 * GitHub Sync AJAX Handlers
 *
 * @package TwitchPressPro/AJAX
 */

if (!defined('ABSPATH')) exit;

add_action('wp_ajax_twitchpresspro_sync_github_file', 'twitchpresspro_ajax_sync_github_file');
add_action('wp_ajax_twitchpresspro_sync_github_all', 'twitchpresspro_ajax_sync_github_all');

function twitchpresspro_ajax_sync_github_file() {
    check_ajax_referer('twitchpresspro_github_sync', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    $file = isset($_POST['file']) ? sanitize_text_field(wp_unslash($_POST['file'])) : '';
    $path = isset($_POST['path']) ? sanitize_text_field(wp_unslash($_POST['path'])) : '';
    
    $sync = new TwitchPressPro_GitHub_Sync();
    $result = $sync->sync_to_github($path, $file);
    
    if (is_wp_error($result)) {
        wp_send_json_error($result->get_error_message());
    }
    
    wp_send_json_success();
}

function twitchpresspro_ajax_sync_github_all() {
    check_ajax_referer('twitchpresspro_github_sync', 'nonce');
    
    if (!current_user_can('manage_options')) {
        wp_send_json_error('Unauthorized');
    }
    
    $sync = new TwitchPressPro_GitHub_Sync();
    $results = $sync->sync_all();
    
    wp_send_json_success($results);
}
