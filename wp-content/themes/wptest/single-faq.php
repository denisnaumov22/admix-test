<?php
/**
 *
 * Template for displaying single FAQ posts
 *
 * @package WP Test
 *
 */

get_header(); ?>

<main class="site-main faq-page">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>
            <article <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile;
    endif;
    ?>
</main>

<?php get_footer();
