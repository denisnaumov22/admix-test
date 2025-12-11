<?php
/**
 * 
 * WP Test Theme Functions
 * 
 * @package WP Test
 */

defined('ABSPATH') || exit();

// Include default theme functions
require_once 'inc/default.php';

// Include custom post types
require_once 'inc/post-types.php';

// Plugin dependency handler
require_once 'inc/plugin-installer.php';

//
// Enqueue theme scripts and styles
//
function wptest_enqueue_scripts() {
    $assets_path = get_stylesheet_directory_uri() . '/assets/';

    wp_enqueue_style('theme', $assets_path .'css/theme.css', [], '1.0.0');
    wp_enqueue_style('main', $assets_path .'css/main.css', [], '1.0.0');
    wp_enqueue_script('functions', $assets_path .'js/functions.js', ['jquery'], '1.0.0.', true);
}
add_action( 'wp_enqueue_scripts', 'wptest_enqueue_scripts' );

//
// Registr menus
//

function wptest_register_menus() {
    register_nav_menus( [
        'header'  => __( 'Header Menu', 'wptest' ),
        'footer'  => __( 'Footer Menu', 'wptest' ),
    ] );
}

//
// Insert default FAQ posts on theme activation
//
add_action( 'after_switch_theme', function() {
    $existing = get_posts([
        'post_type'      => 'faq',
        'posts_per_page' => 1,
        'post_status'    => [ 'publish', 'draft' ],
    ]);

    if ( $existing ) return;

    $data = [
        [
            'post_title'   => 'FAQ question 1',
            'post_content' => 'Answer text 1',
            'post_status'  => 'publish',
        ],
        [
            'post_title'   => 'FAQ question 2',
            'post_content' => 'Answer text 2',
            'post_status'  => 'publish',
        ],
        [
            'post_title'   => 'FAQ question 3',
            'post_content' => 'Answer text 3',
            'post_status'  => 'publish',
        ],
        [
            'post_title'   => 'FAQ question 4 (draft)',
            'post_content' => 'Draft answer 4',
            'post_status'  => 'draft',
        ],
        [
            'post_title'   => 'FAQ question 5 (draft)',
            'post_content' => 'Draft answer 5',
            'post_status'  => 'draft',
        ],
    ];

    $created = [];

    foreach ( $data as $item ) {
        $post_id = wp_insert_post([
            'post_type'    => 'faq',
            'post_title'   => $item['post_title'],
            'post_content' => $item['post_content'],
            'post_status'  => $item['post_status'],
        ]);

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            $created[] = [
                'id'     => $post_id,
                'status' => $item['post_status'],
            ];
        }
    }

    $published_ids = [];
    $draft_ids     = [];

    foreach ( $created as $item ) {
        if ( 'publish' === $item['status'] ) {
            $published_ids[] = $item['id'];
        } elseif ( 'draft' === $item['status'] ) {
            $draft_ids[] = $item['id'];
        }
    }

    $shortcode_ids = array_slice( $published_ids, 0, 3 );
    if ( ! empty( $draft_ids ) ) {
        $shortcode_ids[] = $draft_ids[0];
    }

    if ( $shortcode_ids ) {
        shuffle( $shortcode_ids );
        update_option( 'wptest_faq_shortcode_ids', $shortcode_ids );
    }
});
