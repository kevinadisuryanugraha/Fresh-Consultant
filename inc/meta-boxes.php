<?php
/**
 * Native WordPress Meta Boxes for Pelatihan CPT (no ACF dependency).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Register meta box on pelatihan edit screen.
 */
function fc_add_pelatihan_meta_boxes(): void {
    add_meta_box(
        'fc_pelatihan_details',
        __('Detail Program Pelatihan', 'fresh-consultant'),
        'fc_render_pelatihan_meta_box',
        'pelatihan',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_add_pelatihan_meta_boxes');

/**
 * Render meta box form fields.
 */
function fc_render_pelatihan_meta_box(WP_Post $post): void {
    wp_nonce_field('fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce');

    $fields = [
        '_fc_short_title'       => __('Judul Ringkas Kartu (opsional)', 'fresh-consultant'),
        '_fc_certificate_badge' => __('Label Sertifikat Kompetensi', 'fresh-consultant'),
        '_fc_date_label'        => __('Tanggal Kartu (contoh: 12 September 2026)', 'fresh-consultant'),
        '_fc_detail_date_label' => __('Tanggal Halaman Detail (contoh: 1 - 4 September 2026)', 'fresh-consultant'),
        '_fc_status_label'      => __('Status & Metode (contoh: Akan datang (Online))', 'fresh-consultant'),
        '_fc_location_label'    => __('Kota / Lokasi (contoh: Yogyakarta)', 'fresh-consultant'),
        '_fc_category_label'    => __('Label Kategori Kartu (contoh: K3 & Safety)', 'fresh-consultant'),
        '_fc_thumbnail_local'   => __('Path Gambar Lokal Relatif (contoh: images/brand/hero-detail-tkbt.jpg)', 'fresh-consultant'),
    ];

    echo '<table class="form-table"><tbody>';
    foreach ($fields as $meta_key => $label) {
        $value = get_post_meta($post->ID, $meta_key, true);
        printf(
            '<tr><th><label for="%1$s">%2$s</label></th><td><input type="text" id="%1$s" name="%1$s" value="%3$s" class="large-text" /></td></tr>',
            esc_attr($meta_key),
            esc_html($label),
            esc_attr((string) $value)
        );
    }

    $multiline_fields = [
        '_fc_requirements' => __('Persyaratan Peserta (1 baris per item)', 'fresh-consultant'),
        '_fc_facilities'   => __('Fasilitas Pelatihan (1 baris per item)', 'fresh-consultant'),
        '_fc_methods'      => __('Training Method (1 baris per item)', 'fresh-consultant'),
    ];

    foreach ($multiline_fields as $meta_key => $label) {
        $raw = get_post_meta($post->ID, $meta_key, true);
        $text = is_array($raw) ? implode("\n", $raw) : (string) $raw;
        printf(
            '<tr><th><label for="%1$s">%2$s</label></th><td><textarea id="%1$s" name="%1$s" rows="4" class="large-text">%3$s</textarea></td></tr>',
            esc_attr($meta_key),
            esc_html($label),
            esc_textarea($text)
        );
    }
    echo '</tbody></table>';
}

/**
 * Save meta box values securely.
 */
function fc_save_pelatihan_meta(int $post_id): void {
    if (!isset($_POST['fc_pelatihan_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_pelatihan_meta_nonce'])), 'fc_save_pelatihan_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $text_keys = [
        '_fc_short_title',
        '_fc_certificate_badge',
        '_fc_date_label',
        '_fc_detail_date_label',
        '_fc_status_label',
        '_fc_location_label',
        '_fc_category_label',
        '_fc_thumbnail_local',
    ];

    foreach ($text_keys as $key) {
        if (isset($_POST[$key])) {
            update_post_meta($post_id, $key, sanitize_text_field(wp_unslash($_POST[$key])));
        }
    }

    $list_keys = ['_fc_requirements', '_fc_facilities', '_fc_methods'];
    foreach ($list_keys as $key) {
        if (isset($_POST[$key])) {
            $lines = explode("\n", sanitize_textarea_field(wp_unslash($_POST[$key])));
            $clean = array_values(array_filter(array_map('trim', $lines)));
            update_post_meta($post_id, $key, $clean);
        }
    }
}
add_action('save_post_pelatihan', 'fc_save_pelatihan_meta');
