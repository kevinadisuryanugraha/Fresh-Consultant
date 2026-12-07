<?php
/**
 * Zero-Config Theme Activation Seeder.
 * Creates default pages, taxonomy terms, and curated Pelatihan posts on theme activation.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Seed core pages, taxonomies, and training posts once upon theme activation.
 */
function fc_seed_initial_content(): void {
    if (get_option('fc_seeded_version') === FC_THEME_VERSION) {
        return;
    }

    // 1. Ensure Pelatihan and Pendaftaran pages exist with assigned templates.
    $pages = [
        'pelatihan' => [
            'title'    => 'Program Pelatihan',
            'template' => 'page-pelatihan.php',
        ],
        'pendaftaran' => [
            'title'    => 'Pendaftaran Pelatihan',
            'template' => 'page-pendaftaran.php',
        ],
    ];

    foreach ($pages as $slug => $cfg) {
        $existing = get_page_by_path($slug);
        if (!$existing instanceof WP_Post) {
            $page_id = wp_insert_post([
                'post_title'   => $cfg['title'],
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ]);
            if ($page_id && !is_wp_error($page_id)) {
                update_post_meta($page_id, '_wp_page_template', $cfg['template']);
            }
        }
    }

    // 2. Seed taxonomy terms.
    $term_map = [
        'sertifikasi_pelatihan' => [
            'sertifikasi'     => 'Sertifikasi',
            'non-sertifikasi' => 'Non Sertifikasi',
        ],
        'kategori_pelatihan' => [
            'k3-safety'        => 'K3 & Safety',
            'lingkungan-b3'    => 'Lingkungan & B3',
            'keuangan'         => 'Keuangan',
            'sdm-softskill'    => 'SDM & Softskill',
            'manajemen-bisnis' => 'Manajemen',
        ],
        'metode_pelatihan' => [
            'online'  => 'Online',
            'offline' => 'Offline',
            'blended' => 'Blended',
        ],
        'lokasi_pelatihan' => [
            'yogyakarta' => 'Yogyakarta',
            'jakarta'    => 'Jakarta',
            'surabaya'   => 'Surabaya',
            'semarang'   => 'Semarang',
            'bandung'    => 'Bandung',
        ],
    ];

    foreach ($term_map as $tax => $terms) {
        foreach ($terms as $slug => $name) {
            if (!term_exists($slug, $tax)) {
                wp_insert_term($name, $tax, ['slug' => $slug]);
            }
        }
    }

    // 3. Seed first 48 curated trainings (24 Sertifikasi + 24 Non Sertifikasi) if none exist.
    $existing_count = wp_count_posts('pelatihan');
    if (!$existing_count || (int) ($existing_count->publish ?? 0) === 0) {
        $dataset = fc_get_sample_trainings();
        $cert_items = array_slice(array_filter($dataset, static fn($i) => $i['sertifikasi'] === 'sertifikasi'), 0, 24);
        $noncert_items = array_slice(array_filter($dataset, static fn($i) => $i['sertifikasi'] === 'non-sertifikasi'), 0, 24);

        foreach (array_merge($cert_items, $noncert_items) as $order_idx => $item) {
            $post_id = wp_insert_post([
                'post_title'   => $item['title'],
                'post_name'    => $item['slug'],
                'post_content' => $item['description'],
                'post_status'  => 'publish',
                'post_type'    => 'pelatihan',
                'menu_order'   => $order_idx,
            ]);

            if ($post_id && !is_wp_error($post_id)) {
                wp_set_object_terms($post_id, [$item['sertifikasi']], 'sertifikasi_pelatihan');
                wp_set_object_terms($post_id, [$item['kategori']], 'kategori_pelatihan');
                wp_set_object_terms($post_id, [$item['metode']], 'metode_pelatihan');
                wp_set_object_terms($post_id, [$item['lokasi']], 'lokasi_pelatihan');

                update_post_meta($post_id, '_fc_short_title', $item['short_title']);
                update_post_meta($post_id, '_fc_sertifikat_label', $item['sertifikat_label']);
                update_post_meta($post_id, '_fc_category_label', $item['kategori_label']);
                update_post_meta($post_id, '_fc_location_label', $item['lokasi_label']);
                update_post_meta($post_id, '_fc_date_label', $item['date_label']);
                update_post_meta($post_id, '_fc_detail_date_label', $item['detail_date_label']);
                update_post_meta($post_id, '_fc_status_label', $item['status_label']);
                update_post_meta($post_id, '_fc_date_sort', $item['date_sort']);
                update_post_meta($post_id, '_fc_thumbnail_local', $item['thumbnail']);
                update_post_meta($post_id, '_fc_certificate_badge', $item['certificate_badge']);
                update_post_meta($post_id, '_fc_modules', $item['modules']);
                update_post_meta($post_id, '_fc_requirements', $item['requirements']);
                update_post_meta($post_id, '_fc_facilities', $item['facilities']);
                update_post_meta($post_id, '_fc_methods', $item['methods']);
                update_post_meta($post_id, '_fc_schedules', $item['schedules']);
            }
        }
    }

    update_option('fc_seeded_version', FC_THEME_VERSION);
    flush_rewrite_rules();
}
add_action('after_switch_theme', 'fc_seed_initial_content');
