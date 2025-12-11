<?php
/**
 *
 * Post types
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

function faq_post_type() {

    // Set UI labels for Custom Post Type
	$labels = array(
		'name'                => _x( 'FAQs', 'FAQs', 'wptest' ),
		'singular_name'       => _x( 'FAQ', 'FAQ', 'wptest' ),
		'menu_name'           => __( 'FAQs', 'wptest' ),
		'parent_item_colon'   => __( 'Parent FAQ', 'wptest' ),
		'all_items'           => __( 'All FAQs', 'wptest' ),
		'view_item'           => __( 'View FAQ', 'wptest' ),
		'add_new_item'        => __( 'Add New FAQ', 'wptest' ),
		'add_new'             => __( 'Add New FAQ', 'wptest' ),
		'edit_item'           => __( 'Edit FAQ', 'wptest' ),
		'update_item'         => __( 'Update FAQ', 'wptest' ),
		'search_items'        => __( 'Search FAQ', 'wptest' ),
		'not_found'           => __( 'FAQs Not Found', 'wptest' ),
		'not_found_in_trash'  => __( 'Not found in Trash', 'wptest' ),
	);

    // Set other options for Custom Post Type
	$args = array(
		'label'               => __( 'faq', 'wptest' ),
		'description'         => __( 'faq', 'wptest' ),
		'labels'              => $labels,
		'rewrite'             => array( 'slug' => 'faq', 'with_front' => false ),
		'supports'            => array( 'title', 'editor', 'page-attributes', 'thumbnail' ),
		'hierarchical'        => true, 
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_admin_bar'   => true,
		'menu_position'       => 5,
		'can_export'          => true,
		'has_archive'         => true,
		'exclude_from_search' => false,
		'publicly_queryable'  => true,
		'capability_type'     => 'post',
		'show_in_rest'        => true,
		'menu_icon'           => 'dashicons-editor-help',
	);

	register_post_type( 'faq', $args );

}

function init_custom_post_types() {
    faq_post_type();
}
add_action( 'init', 'init_custom_post_types' );
