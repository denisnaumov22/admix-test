<?php
/**
 *
 * Template Name: FAQ AJAX
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

get_header(); ?>

<main class="main faq-page faq-ajax-page">
    <section class="faq-ajax">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <button id="faq-ajax-button" class="btn btn-outlined" type="button" role="button">
                <?php esc_html_e( 'Show FAQ', 'wptest' ); ?>
            </button>
            <div id="faq-ajax-container"></div>
        </div>
    </section>
</main>

<?php get_footer();
