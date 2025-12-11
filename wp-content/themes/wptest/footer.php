<?php
/**
 *
 * Footer
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

?>

<footer class="footer">
    <div class="container">
        <p>&#169;<?= date('Y'); ?> <?= esc_html( get_bloginfo('name') ); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
