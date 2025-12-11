<?php
/**
 *
 * Single post
 *
 * @package Simple
 *
 */

defined('ABSPATH') || exit();

get_header();

?>

<!-- Start article -->
<section id="main">
    <div id="content">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
            <hr>
        <?php endwhile; else: ?>
            <p><?php _e('Sorry, no posts matched your criteria.', 'wptest'); ?></p>
        <?php endif; ?>
    </div>
</section>
<!-- End article -->

<?php get_footer(); ?>
