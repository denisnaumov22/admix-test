<?php
/**
 *
 * Template Name: FAQ ACF field
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

get_header(); ?>

<main class="main faq-page faq-acf">
    <section class="faq-acf-section">
        <div class="container">
            <h1><?php the_title(); ?></h1>

            <div class="faq-acf-wrap">
                <?php
                $faq_posts = get_field('faq_relationship') ?? null;

                if ( $faq_posts ) {
                    $i = 0;
                    foreach ( $faq_posts as $faq_post ) {
                        $post_id = is_object( $faq_post ) ? $faq_post->ID : $faq_post;

                        $i++;

                        set_query_var( 'faq_index', $i );
                        set_query_var( 'faq_post_id', $post_id );

                        get_template_part( 'template-parts/content', 'faq_plugin' );
                    }
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer();
