<?php
/**
 *
 * Header
 *
 * @package WP Test
 *
 */

defined('ABSPATH') || exit();

?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header class="header">
        <div class="container">
            <div class="header-wrapper">
                <div class="header-logo">
                    <a href="<?= esc_url( home_url('/') ); ?>" class="logo">
                        <?= esc_html( get_bloginfo('name') ); ?>
                    </a>
                </div>
                <nav class="header-nav" role="navigation">
                    <?php
                    wp_nav_menu( [
                        'theme_location' => 'header',
                        'menu_id'        => 'header',
                        'menu_class'     => 'header-menu',
                        'container'      => false,
                        'echo'           => true,
                        'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                        'link_class'     => 'menu-link',
                        'depth'          => 1,
                    ] );
                    ?>
                </nav>
            </div>
        </div>
    </header>
<?php wp_body_open(); ?>
