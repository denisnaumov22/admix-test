<?php
/**
 *
 * Template for FAQ item selected via ACF
 * 
 * Microdata FAQ via JSON-LD
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

$index      = get_query_var( 'faq_index', 0 );
$post_id    = get_query_var( 'faq_post_id', get_the_ID() );

$title      = get_the_title( $post_id );
$content    = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
$text_plain = wp_strip_all_tags( $content );
?>

<article class="faq-item">
    <div class="faq-item-header">
        <span class="faq-item-index"><?php echo esc_html( $index ); ?></span>
        <span class="faq-item-title"><?php echo esc_html( $title ); ?></span>
    </div>

    <div class="faq-item-content">
        <div class="faq-item-text">
            <?php echo $content; ?>
        </div>
    </div>

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Question",
            "name": <?php echo wp_json_encode( $title ); ?>,
            "acceptedAnswer": {
                "@type": "Answer",
                "text": <?php echo wp_json_encode( $text_plain ); ?>
            }
        }
    </script>
</article>
