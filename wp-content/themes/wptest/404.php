<?php
/**
 * 404 template
 *
 * @package WP Test
 */

defined('ABSPATH') || exit();

get_header();
?>

<main class="main page-404">
    <section id="not-found">
        <div class="container">
            <h1><?php _e('Page not found', 'wptest'); ?></h1>
            <p><?php _e('The page you are looking for could not be found.', 'wptest'); ?></p>
            <p>
                <a href="<?= esc_url( home_url('/') ); ?>">
                    <?php _e('Back to home', 'wptest'); ?>
                </a>
            </p>
            <?php get_search_form(); ?>
        </div>
    </section>
</main>

<?php get_footer();

