<?php
/**
 * Enqueue styles, fonts, and scripts.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Enqueue frontend stylesheets and JavaScript modules.
 */
function fc_enqueue_assets(): void {
    wp_enqueue_style(
        'fc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'fc-style',
        get_stylesheet_uri(),
        ['fc-google-fonts'],
        FC_THEME_VERSION
    );

    $css_modules = [
        'fc-variables'  => 'css/variables.css',
        'fc-reset'      => 'css/reset.css',
        'fc-base'       => 'css/base.css',
        'fc-layout'     => 'css/layout.css',
        'fc-components' => 'css/components.css',
        'fc-pages'      => 'css/pages.css',
        'fc-animations' => 'css/animations.css',
    ];

    $prev_handle = 'fc-style';
    foreach ($css_modules as $handle => $rel_path) {
        wp_enqueue_style(
            $handle,
            fc_asset_url($rel_path),
            [$prev_handle],
            FC_THEME_VERSION
        );
        $prev_handle = $handle;
    }

    $js_modules = [
        'fc-toast'       => 'js/toast.js',
        'fc-main'        => 'js/main.js',
        'fc-animations'  => 'js/animations.js',
        'fc-filter'      => 'js/filter.js',
        'fc-accordion'   => 'js/accordion.js',
        'fc-tabs'        => 'js/tabs.js',
        'fc-form-wizard' => 'js/form-wizard.js',
    ];

    foreach ($js_modules as $handle => $rel_path) {
        wp_enqueue_script(
            $handle,
            fc_asset_url($rel_path),
            [],
            FC_THEME_VERSION,
            true
        );
    }

    wp_localize_script('fc-main', 'fcData', [
        'ajaxUrl'         => admin_url('admin-ajax.php'),
        'filterNonce'     => wp_create_nonce('fc_filter_nonce'),
        'registerNonce'   => wp_create_nonce('fc_registration_nonce'),
        'catalogUrl'      => fc_get_page_url('pelatihan'),
        'registrationUrl' => fc_get_page_url('pendaftaran'),
        'isCatalog'       => fc_is_catalog_view(),
    ]);
}
add_action('wp_enqueue_scripts', 'fc_enqueue_assets');
