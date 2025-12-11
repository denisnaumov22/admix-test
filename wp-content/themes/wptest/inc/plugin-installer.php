<?php
/**
 * Minimal installer for bundled plugins.
 *
 * @package WP Test
 */

defined('ABSPATH') || exit();

if ( !function_exists('is_plugin_active')) {
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

function wptest_required_plugins() {
    return [
        'faq' => [
            'name'    => __('FAQ List Shortcode', 'wptest'),
            'file'    => 'faq-list-shortcode/faq-list-shortcode.php',
            'package' => get_template_directory() . '/lib/plugins/faq-list-shortcode.zip',
            'action'  => 'wptest_install_faq_plugin',
        ],
        'scf' => [
            'name'    => __('Secure Custom Fields', 'wptest'),
            'file'    => 'secure-custom-fields/secure-custom-fields.php',
            'package' => get_template_directory() . '/lib/plugins/secure-custom-fields.6.7.1.zip',
            'action'  => 'wptest_install_scf_plugin',
        ],
    ];
}

function wptest_plugin_data($key) {
    $plugins = wptest_required_plugins();
    return $plugins[$key] ?? null;
}

function wptest_plugin_notice($key) {
    $meta = wptest_plugin_data($key);
    if ( !$meta || is_plugin_active($meta['file']) || !current_user_can('install_plugins')) {
        return;
    }

    $installed = file_exists(WP_PLUGIN_DIR . '/' . $meta['file']);
    $action    = $installed ? __('Activate plugin', 'wptest') : __('Install and activate plugin', 'wptest');
    $message   = $installed
        ? sprintf(__('%s is installed but inactive.', 'wptest'), $meta['name'])
        : sprintf(__('%s is required. Install and activate it.', 'wptest'), $meta['name']);

    $url = wp_nonce_url(
        admin_url('admin-post.php?action=' . $meta['action']),
        $meta['action']
    );

    ?>
    <div class="notice notice-warning is-dismissible">
        <p><?= esc_html($message); ?></p>
        <p><a href="<?= esc_url($url); ?>" class="button button-primary"><?= esc_html($action); ?></a></p>
    </div>
    <?php
}

add_action('admin_notices', function() {
    wptest_plugin_notice('faq');
    wptest_plugin_notice('scf');
});

function wptest_install_plugin($key) {
    if ( !current_user_can('install_plugins') ) {
        return;
    }

    $meta = wptest_plugin_data($key);
    if ( !$meta ) {
        return;
    }

    check_admin_referer($meta['action']);

    if (!file_exists(WP_PLUGIN_DIR . '/' . $meta['file'])) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

        WP_Filesystem();

        $upgrader = new Plugin_Upgrader(new Automatic_Upgrader_Skin());
        $result   = $upgrader->install($meta['package']);

        if ( is_wp_error($result) ) {
            return;
        }
    }

    $activation = activate_plugin($meta['file']);
    if (is_wp_error($activation)) {
        return;
    }

    wp_safe_redirect(admin_url('plugins.php'));
    exit;
}

add_action('admin_post_wptest_install_faq_plugin', function() {
    wptest_install_plugin('faq');
});

add_action('admin_post_wptest_install_scf_plugin', function() {
    wptest_install_plugin('scf');
});
