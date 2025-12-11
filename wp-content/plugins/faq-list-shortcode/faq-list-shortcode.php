<?php
/**
 * 
 * Plugin Name: FAQ list shortcode
 * Description: Provides [faq_list] shortcode and FAQ spoilers JS/CSS.
 * Version: 1.0.0
 * Author: Denys Naumov
 * 
 */

defined('ABSPATH') || exit();

class FAQ_List_Shortcode {

    public function __construct() {
        add_shortcode( 'faq_list', [$this, 'render_shortcode'] );
        add_action( 'wp_enqueue_scripts', [$this, 'enqueue_assets'] );

        // AJAX for template "FAQ AJAX"
        add_action( 'wp_ajax_load_faq_ajax', [$this, 'ajax_load_faq'] );
        add_action( 'wp_ajax_nopriv_load_faq_ajax', [$this, 'ajax_load_faq'] );
    }

    public function enqueue_assets() {
        $assests_path = plugin_dir_url( __FILE__ ) . 'assets/';
        wp_enqueue_style('faq-list-style', $assests_path . 'css/faq.css',[], '1.0.0');

        wp_enqueue_script('faq-list-script',$assests_path . 'js/faq.js', ['jquery'], '1.0.0', true);
        wp_localize_script(
            'faq-list-script',
            'FAQ_AJAX',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('faq_ajax_nonce'),
            ]
        );
    }

    public function render_shortcode($atts) {
        $atts = shortcode_atts( [
            'ids' => '',
        ], $atts );

        if (empty($atts['ids'])) {
            return '';
        }

        $ids = array_filter( array_map('intval', explode(',', $atts['ids']) ) );
        if ( empty( $ids ) ) return '';

        $faq_query = new WP_Query([
            'post_type'      => 'faq',
            'posts_per_page' => -1,
            'post__in'       => $ids,
            'orderby'        => 'post__in', 
            'post_status'    => 'publish', 
        ]);

        if (!$faq_query->have_posts()) {
            return '';
        }

        ob_start();

        echo '<div class="faq-list shortcode-faq-list">';

        $i = 0;
        while ($faq_query->have_posts()) {
            $faq_query->the_post();
            $i++;

            set_query_var('faq_index', $i);
            get_template_part('template-parts/content', 'faq_shortcode');
        }

        echo '</div>';

        wp_reset_postdata();

        return ob_get_clean();
    }

    // AJAX for template "FAQ AJAX"
    public function ajax_load_faq() {
        check_ajax_referer('faq_ajax_nonce', 'nonce');

        $faq_query = new WP_Query([
            'post_type'      => 'faq',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC', // a-z
        ]);

        if (!$faq_query->have_posts()) {
            wp_die();
        }

        $i = 0;
        ob_start();

        echo '<div class="faq-list ajax-faq-list">';

        while ($faq_query->have_posts()) {
            $faq_query->the_post();
            $i++;

            set_query_var('faq_index', $i);
            get_template_part('template-parts/content', 'faq_ajax');
        }

        echo '</div>';

        wp_reset_postdata();

        echo ob_get_clean();
        wp_die();
    }
}

new FAQ_List_Shortcode();