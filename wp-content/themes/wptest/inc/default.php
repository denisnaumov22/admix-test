<?php
/**
 * 
 * Default Functions 
 *
 * @package WP Test
 */

defined('ABSPATH') || exit();

/**
 * Theme Setup
 */
add_action('after_setup_theme', function () {

    // Text domain
    load_theme_textdomain('wptest', get_template_directory() . '/languages');

    // Support Title Tag
    add_theme_support('title-tag');

    // Support Post Thumbnails
    add_theme_support('post-thumbnails');

    // Support HTML5
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    // Support Automatic Feed Links
    add_theme_support('automatic-feed-links');
});

/**
 * Removing excess from <head>
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');

remove_action('wp_head', 'rest_output_link_wp_head', 10);
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
add_filter('feed_links_show_comments_feed', '__return_false');

/**
 * Disable wp-embed.js
 */
add_action('wp_footer', function () {
    wp_deregister_script('wp-embed');
});

/**
 * Removing xmlrpc
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Removing autoupdate
 */
add_filter('automatic_updater_disabled', '__return_true');

/**
 * Styles
 */
add_action('wp_enqueue_scripts', function () {
    $style_path = get_stylesheet_directory() . '/style.css';
    $version = file_exists($style_path) ? filemtime($style_path) : wp_get_theme()->get('Version');

    wp_enqueue_style('theme-style', get_stylesheet_uri(), [], $version);
});

/**
 * Setup excerpt
 */
add_filter('excerpt_length', fn() => 20);
add_filter('excerpt_more', fn() => '...');

/**
 * Restricting access to REST API
 * (can be disabled if needed)
 */
add_filter('rest_authentication_errors', function($result) {
    if (!empty($result)) {
        return $result;
    }

    // Allow for logged in users
    if (is_user_logged_in()) {
        return $result;
    }

    // Allow public GET requests and oEmbed endpoints for guests
    $method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';
    $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    if ($method === 'GET' || strpos($uri, '/oembed/') !== false) {
        return $result;
    }

    return new WP_Error('rest_forbidden', 'REST API forbidden.', ['status' => 403]);
});
