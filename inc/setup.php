<?php
/**
 * Theme setup, navigation helpers, and body classes.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

if (!function_exists('fresh_consultant_setup')) {
    /**
     * Register theme supports and navigation menus.
     */
    function fresh_consultant_setup(): void {
        load_theme_textdomain('fresh-consultant', FC_THEME_DIR . '/languages');

        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('responsive-embeds');
        add_theme_support('html5', [
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ]);
        add_theme_support('custom-logo', [
            'height'      => 44,
            'width'       => 160,
            'flex-height' => true,
            'flex-width'  => true,
        ]);

        register_nav_menus([
            'primary' => __('Primary Navigation', 'fresh-consultant'),
            'footer'  => __('Footer Navigation', 'fresh-consultant'),
        ]);
    }
}
add_action('after_setup_theme', 'fresh_consultant_setup');

/**
 * Determine whether the current page uses the transparent hero header.
 */
function fc_is_catalog_view(): bool {
    return is_front_page()
        || is_home()
        || is_post_type_archive('pelatihan')
        || is_page_template('page-pelatihan.php');
}

/**
 * Add context body classes for header variant and page styling.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function fc_body_classes(array $classes): array {
    $classes[] = 'fc-page-loading';

    if (fc_is_catalog_view()) {
        $classes[] = 'fc-header-transparent';
        $classes[] = 'fc-view-catalog';
    } elseif (is_singular('pelatihan')) {
        $classes[] = 'fc-header-solid';
        $classes[] = 'fc-view-detail';
    } elseif (is_page_template('page-pendaftaran.php')) {
        $classes[] = 'fc-header-solid';
        $classes[] = 'fc-view-registration';
    } else {
        $classes[] = 'fc-header-solid';
    }

    return $classes;
}
add_filter('body_class', 'fc_body_classes');

/**
 * Resolve theme asset URI safely.
 */
function fc_asset_url(string $relative_path): string {
    return FC_THEME_URI . '/assets/' . ltrim($relative_path, '/');
}

/**
 * Resolve page URL by template or slug, with clean fallback.
 */
function fc_get_page_url(string $slug): string {
    $page = get_page_by_path($slug);
    if ($page instanceof WP_Post) {
        return get_permalink($page);
    }
    if ($slug === 'pelatihan') {
        $archive_url = get_post_type_archive_link('pelatihan');
        if ($archive_url) {
            return $archive_url;
        }
    }
    return home_url('/' . trim($slug, '/') . '/');
}

/**
 * Build primary navigation items matching the Fresh Consultant IA.
 *
 * @return array<int, array<string, mixed>>
 */
function fc_get_primary_nav_items(): array {
    $catalog_url = fc_get_page_url('pelatihan');
    $register_url = fc_get_page_url('pendaftaran');

    return [
        [
            'label'  => 'Beranda',
            'url'    => home_url('/'),
            'active' => is_front_page(),
        ],
        [
            'label'  => 'Tentang Kami',
            'url'    => $catalog_url . '#tentang-kami',
            'active' => false,
        ],
        [
            'label'    => 'Pelatihan',
            'url'      => $catalog_url,
            'active'   => is_post_type_archive('pelatihan') || is_singular('pelatihan') || is_page_template('page-pelatihan.php'),
            'children' => [
                ['label' => 'Semua Pelatihan', 'url' => $catalog_url],
                ['label' => 'Program Sertifikasi', 'url' => add_query_arg('sertifikasi', 'sertifikasi', $catalog_url) . '#sertifikasi'],
                ['label' => 'Program Non Sertifikasi', 'url' => add_query_arg('sertifikasi', 'non-sertifikasi', $catalog_url) . '#non-sertifikasi'],
                ['label' => 'Pendaftaran Pelatihan', 'url' => $register_url],
            ],
        ],
        [
            'label'  => 'Artikel',
            'url'    => $catalog_url . '#non-sertifikasi',
            'active' => false,
        ],
        [
            'label'  => 'Aktivitas',
            'url'    => $catalog_url . '#sertifikasi',
            'active' => false,
        ],
        [
            'label'  => 'Kontak',
            'url'    => '#site-footer',
            'active' => false,
        ],
    ];
}

/**
 * Render an inline SVG UI icon cleanly without external icon-font dependencies.
 */
function fc_icon_svg(string $name, string $class = 'fc-icon'): string {
    $icons = [
        'search' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
        'chevron-down' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>',
        'chevron-left' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>',
        'chevron-right' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>',
        'calendar' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
        'map-pin' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'status-online' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
        'shield-check' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>',
        'file-text' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>',
        'check-circle' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
        'phone' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'menu' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'close' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>',
        'linkedin' => '<svg class="%s" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z"/></svg>',
        'instagram' => '<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>',
        'facebook' => '<svg class="%s" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>',
        'youtube' => '<svg class="%s" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.75 12 4.75 12 4.75s-5.93 0-7.64.5a2.75 2.75 0 0 0-1.94 1.94C1.92 8.9 1.92 12 1.92 12s0 3.1.5 4.81a2.75 2.75 0 0 0 1.94 1.94c1.71.5 7.64.5 7.64.5s5.93 0 7.64-.5a2.75 2.75 0 0 0 1.94-1.94c.5-1.71.5-4.81.5-4.81s0-3.1-.5-4.81ZM10 15.25V8.75l5.5 3.25-5.5 3.25Z"/></svg>',
        'tiktok' => '<svg class="%s" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.74a4.85 4.85 0 0 1-1.01-.05Z"/></svg>',
    ];

    if (!isset($icons[$name])) {
        return '';
    }

    return sprintf($icons[$name], esc_attr($class));
}
