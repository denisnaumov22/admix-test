<?php
/**
 *
 * Template Name: FAQ plugin shortcode
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

get_header(); ?>

<main class="main faq-page faq-plugin-shortcode">
    <section class="faq-shortcode-section">
        <div class="container">
            <h1><?php the_title(); ?></h1>
            <div class="faq-shortcode-wrap">
                <?php
                $faq_ids = [22, 23, 21, 24];
                $shortcode = sprintf('[faq_list ids="%s"]', implode(',', $faq_ids));
                echo do_shortcode($shortcode);
                ?>
            </div>    
        </div>
    </section>
</main>

<?php get_footer();
