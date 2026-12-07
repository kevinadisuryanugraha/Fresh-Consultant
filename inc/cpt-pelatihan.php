<?php
/**
 * Custom Post Types and Taxonomies for Fresh Consultant.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Register Pelatihan CPT, Lead Pendaftaran CPT, and 4 filter taxonomies.
 */
function fc_register_cpts_and_taxonomies(): void {
    register_post_type('pelatihan', [
        'labels' => [
            'name'               => __('Pelatihan', 'fresh-consultant'),
            'singular_name'      => __('Pelatihan', 'fresh-consultant'),
            'add_new'            => __('Tambah Pelatihan', 'fresh-consultant'),
            'add_new_item'       => __('Tambah Program Pelatihan', 'fresh-consultant'),
            'edit_item'          => __('Edit Program Pelatihan', 'fresh-consultant'),
            'new_item'           => __('Program Pelatihan Baru', 'fresh-consultant'),
            'view_item'          => __('Lihat Pelatihan', 'fresh-consultant'),
            'search_items'       => __('Cari Pelatihan', 'fresh-consultant'),
            'not_found'          => __('Belum ada program pelatihan.', 'fresh-consultant'),
            'menu_name'          => __('Pelatihan', 'fresh-consultant'),
        ],
        'public'             => true,
        'has_archive'        => 'pelatihan',
        'rewrite'            => ['slug' => 'pelatihan', 'with_front' => false],
        'menu_icon'          => 'dashicons-welcome-learn-more',
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'show_in_rest'       => true,
        'menu_position'      => 5,
    ]);

    register_post_type('fc_pendaftaran', [
        'labels' => [
            'name'          => __('Pendaftaran Masuk', 'fresh-consultant'),
            'singular_name' => __('Pendaftaran', 'fresh-consultant'),
            'menu_name'     => __('Pendaftaran', 'fresh-consultant'),
        ],
        'public'        => false,
        'show_ui'       => true,
        'menu_icon'     => 'dashicons-clipboard',
        'supports'      => ['title', 'editor', 'custom-fields'],
        'menu_position' => 6,
    ]);

    $taxonomies = [
        'kategori_pelatihan' => [
            'label' => __('Kategori', 'fresh-consultant'),
            'slug'  => 'kategori-pelatihan',
        ],
        'sertifikasi_pelatihan' => [
            'label' => __('Sertifikat', 'fresh-consultant'),
            'slug'  => 'sertifikasi-pelatihan',
        ],
        'metode_pelatihan' => [
            'label' => __('Metode', 'fresh-consultant'),
            'slug'  => 'metode-pelatihan',
        ],
        'lokasi_pelatihan' => [
            'label' => __('Lokasi', 'fresh-consultant'),
            'slug'  => 'lokasi-pelatihan',
        ],
    ];

    foreach ($taxonomies as $tax_key => $tax_cfg) {
        register_taxonomy($tax_key, ['pelatihan'], [
            'label'             => $tax_cfg['label'],
            'hierarchical'      => true,
            'public'            => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => $tax_cfg['slug'], 'with_front' => false],
        ]);
    }
}
add_action('init', 'fc_register_cpts_and_taxonomies');
