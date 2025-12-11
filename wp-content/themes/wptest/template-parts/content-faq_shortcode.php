<?php
/**
 *
 * Template for FAQ shortcode item
 * 
 * Microdata FAQ via meta tags (schema.org)
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

$index   = get_query_var('faq_index', 0);
$content = get_the_content();
?>

<article class="faq-item"
    itemscope
    itemprop="mainEntity"
    itemtype="https://schema.org/Question">

    <div class="faq-item-header">
        <span class="faq-item-index">
            <?= esc_html($index); ?>
        </span>
        <span class="faq-item-title" itemprop="name">
            <?php the_title(); ?>
        </span>
    </div>

    <div class="faq-item-content"
        itemscope
        itemprop="acceptedAnswer"
        itemtype="https://schema.org/Answer">

        <meta itemprop="text" content="<?= esc_attr( wp_strip_all_tags($content)); ?>">

        <div class="faq-item-text">
            <?= wpautop($content); ?>
        </div>
    </div>
</article>
