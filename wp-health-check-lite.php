<?php
/**
 * Plugin Name: WP Health Check Lite
 * Description: A simple WordPress health checker plugin for PHP version, SSL, debug mode, file permissions, and basic site status.
 * Version: 1.0.0
 * Author: Alan Teh
 */

if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_menu_page(
        'WP Health Check Lite',
        'Health Check Lite',
        'manage_options',
        'wp-health-check-lite',
        'whcl_render_page',
        'dashicons-heart',
        80
    );
});

function whcl_status_badge($status) {
    $color = $status ? '#0a7d32' : '#b00020';
    $text = $status ? 'OK' : 'Needs Attention';
    return '<strong style="color:' . esc_attr($color) . ';">' . esc_html($text) . '</strong>';
}

function whcl_render_page() {
    if (!current_user_can('manage_options')) return;

    $checks = [
        'PHP version is 8.0 or higher' => version_compare(PHP_VERSION, '8.0.0', '>='),
        'Site uses HTTPS/SSL' => is_ssl(),
        'WordPress debug mode is disabled' => !(defined('WP_DEBUG') && WP_DEBUG),
        'Uploads folder is writable' => wp_is_writable(wp_upload_dir()['basedir']),
        'WordPress version is available' => !empty(get_bloginfo('version')),
    ];

    echo '<div class="wrap">';
    echo '<h1>WP Health Check Lite</h1>';
    echo '<p>This plugin checks basic WordPress website health information.</p>';
    echo '<table class="widefat striped"><thead><tr><th>Check</th><th>Status</th></tr></thead><tbody>';

    foreach ($checks as $label => $status) {
        echo '<tr><td>' . esc_html($label) . '</td><td>' . whcl_status_badge($status) . '</td></tr>';
    }

    echo '</tbody></table>';
    echo '<h2>Server Information</h2>';
    echo '<ul>';
    echo '<li><strong>PHP Version:</strong> ' . esc_html(PHP_VERSION) . '</li>';
    echo '<li><strong>WordPress Version:</strong> ' . esc_html(get_bloginfo('version')) . '</li>';
    echo '<li><strong>Site URL:</strong> ' . esc_html(site_url()) . '</li>';
    echo '</ul>';
    echo '</div>';
}
