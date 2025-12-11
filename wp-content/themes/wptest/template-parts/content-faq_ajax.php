<?php
/**
 *
 * Template for FAQ item selected via AJAX
 * 
 * No Microdata FAQ
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

$index = get_query_var( 'faq_index', 0 );
?>

<article class="faq-item">
    <div class="faq-item-header">
        <span class="faq-item-index">
            <?= esc_html($index); ?>
        </span>
        <span class="faq-item-title">
            <?php the_title(); ?>
        </span>
    </div>

    <div class="faq-item-content">
        <div class="faq-item-text">
            <?php the_content(); ?>
        </div>
    </div>
</article>
