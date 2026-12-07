<?php
/**
 * AJAX Handlers for Catalog Filtering & Training Registration Submissions.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Render grid + pagination HTML for a single catalog section.
 */
function fc_render_catalog_section_html(array $query_result, string $section_key): array {
    ob_start();
    if (!empty($query_result['items'])) {
        foreach ($query_result['items'] as $index => $training) {
            get_template_part('template-parts/card-training', null, [
                'training' => $training,
                'index'    => $index,
            ]);
        }
    } else {
        echo '<div class="fc-empty-state"><p>Tidak ada program pelatihan yang sesuai dengan filter Anda.</p></div>';
    }
    $cards_html = (string) ob_get_clean();

    ob_start();
    get_template_part('template-parts/pagination', null, [
        'paged'       => $query_result['paged'],
        'total_pages' => $query_result['total_pages'],
        'section_key' => $section_key,
    ]);
    $pagination_html = (string) ob_get_clean();

    return [
        'cards_html'      => $cards_html,
        'pagination_html' => $pagination_html,
        'total'           => $query_result['total'],
        'paged'           => $query_result['paged'],
        'total_pages'     => $query_result['total_pages'],
    ];
}

/**
 * AJAX endpoint: live catalog search, filter, sort, and pagination.
 */
function fc_ajax_filter_trainings(): void {
    check_ajax_referer('fc_filter_nonce', 'nonce');

    $q = isset($_POST['q']) ? sanitize_text_field(wp_unslash($_POST['q'])) : '';
    $kategori = isset($_POST['kategori']) ? sanitize_text_field(wp_unslash($_POST['kategori'])) : '';
    $metode = isset($_POST['metode']) ? sanitize_text_field(wp_unslash($_POST['metode'])) : '';
    $sertifikat = isset($_POST['sertifikat']) ? sanitize_text_field(wp_unslash($_POST['sertifikat'])) : '';
    $lokasi = isset($_POST['lokasi']) ? sanitize_text_field(wp_unslash($_POST['lokasi'])) : '';
    $urutan = isset($_POST['urutan']) ? sanitize_text_field(wp_unslash($_POST['urutan'])) : '';
    $page_cert = isset($_POST['page_cert']) ? max(1, absint($_POST['page_cert'])) : 1;
    $page_noncert = isset($_POST['page_noncert']) ? max(1, absint($_POST['page_noncert'])) : 1;

    $base_args = [
        'q'        => $q,
        'kategori' => $kategori,
        'metode'   => $metode,
        'lokasi'   => $lokasi,
        'urutan'   => $urutan,
        'per_page' => 12,
    ];

    $cert_result = ($sertifikat === '' || $sertifikat === 'sertifikasi')
        ? fc_query_trainings(array_merge($base_args, ['sertifikasi' => 'sertifikasi', 'paged' => $page_cert]))
        : ['items' => [], 'total' => 0, 'total_pages' => 1, 'paged' => 1, 'per_page' => 12];

    $noncert_result = ($sertifikat === '' || $sertifikat === 'non-sertifikasi')
        ? fc_query_trainings(array_merge($base_args, ['sertifikasi' => 'non-sertifikasi', 'paged' => $page_noncert]))
        : ['items' => [], 'total' => 0, 'total_pages' => 1, 'paged' => 1, 'per_page' => 12];

    wp_send_json_success([
        'sertifikasi'     => fc_render_catalog_section_html($cert_result, 'cert'),
        'non_sertifikasi' => fc_render_catalog_section_html($noncert_result, 'noncert'),
        'show_cert'       => ($sertifikat === '' || $sertifikat === 'sertifikasi'),
        'show_noncert'    => ($sertifikat === '' || $sertifikat === 'non-sertifikasi'),
        'total_all'       => (int) $cert_result['total'] + (int) $noncert_result['total'],
    ]);
}
add_action('wp_ajax_fc_filter_trainings', 'fc_ajax_filter_trainings');
add_action('wp_ajax_nopriv_fc_filter_trainings', 'fc_ajax_filter_trainings');

/**
 * AJAX endpoint: handle sidebar quick registration and 3-step wizard submission.
 */
function fc_ajax_submit_registration(): void {
    check_ajax_referer('fc_registration_nonce', 'nonce');

    $source = isset($_POST['form_source']) ? sanitize_text_field(wp_unslash($_POST['form_source'])) : 'wizard';
    $judul = isset($_POST['judul_pelatihan']) ? sanitize_text_field(wp_unslash($_POST['judul_pelatihan'])) : '';
    $jumlah = isset($_POST['jumlah_peserta']) ? absint($_POST['jumlah_peserta']) : 1;
    $perusahaan = isset($_POST['nama_perusahaan']) ? sanitize_text_field(wp_unslash($_POST['nama_perusahaan'])) : '';
    $nama = isset($_POST['nama_lengkap']) ? sanitize_text_field(wp_unslash($_POST['nama_lengkap'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $no_hp = isset($_POST['no_hp']) ? sanitize_text_field(wp_unslash($_POST['no_hp'])) : '';
    $kota = isset($_POST['kota_pelatihan']) ? sanitize_text_field(wp_unslash($_POST['kota_pelatihan'])) : '';
    $tanggal = isset($_POST['tanggal_diinginkan']) ? sanitize_text_field(wp_unslash($_POST['tanggal_diinginkan'])) : '';
    $pesan = isset($_POST['pesan']) ? sanitize_textarea_field(wp_unslash($_POST['pesan'])) : '';

    $errors = [];
    if (strlen($nama) < 2) {
        $errors['nama_lengkap'] = 'Nama lengkap wajib diisi (minimal 2 karakter).';
    }
    if (strlen($perusahaan) < 2) {
        $errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
    }
    if (!is_email($email)) {
        $errors['email'] = 'Format email tidak valid.';
    }
    if (strlen(preg_replace('/\D+/', '', $no_hp)) < 9) {
        $errors['no_hp'] = 'Nomor HP/WhatsApp minimal 9 digit angka.';
    }
    if (strlen($kota) < 2) {
        $errors['kota_pelatihan'] = 'Kota pelatihan wajib diisi.';
    }
    if (strlen($pesan) < 3) {
        $errors['pesan'] = 'Pesan wajib diisi (minimal 3 karakter).';
    }
    if ($source === 'wizard') {
        if (strlen($judul) < 3) {
            $errors['judul_pelatihan'] = 'Judul pelatihan wajib diisi (minimal 3 karakter).';
        }
        if ($jumlah < 1) {
            $errors['jumlah_peserta'] = 'Jumlah peserta minimal 1 orang.';
        }
    }

    if (!empty($errors)) {
        wp_send_json_error([
            'title'   => 'Validasi Gagal',
            'message' => 'Mohon periksa kembali data yang Anda masukkan.',
            'errors'  => $errors,
        ], 422);
    }

    $summary_lines = [
        'Sumber Form: ' . $source,
        'Judul Pelatihan: ' . ($judul !== '' ? $judul : '-'),
        'Jumlah Peserta: ' . $jumlah,
        'Nama Lengkap: ' . $nama,
        'Nama Perusahaan: ' . $perusahaan,
        'Email: ' . $email,
        'No. HP/WA: ' . $no_hp,
        'Kota Pelatihan: ' . ($kota !== '' ? $kota : '-'),
        'Tanggal Diinginkan: ' . ($tanggal !== '' ? $tanggal : '-'),
        'Pesan: ' . ($pesan !== '' ? $pesan : '-'),
    ];

    $post_id = wp_insert_post([
        'post_title'   => sprintf('%s — %s', $nama, $perusahaan),
        'post_content' => implode("\n", $summary_lines),
        'post_status'  => 'publish',
        'post_type'    => 'fc_pendaftaran',
    ]);

    if (is_wp_error($post_id) || !$post_id) {
        wp_send_json_error([
            'title'   => 'Terjadi Kesalahan',
            'message' => 'Gagal menyimpan pendaftaran. Silakan coba kembali.',
        ], 500);
    }

    $admin_email = get_option('admin_email');
    if (is_email($admin_email)) {
        @wp_mail(
            $admin_email,
            '[Fresh Consultant] Pendaftaran Baru: ' . ($judul !== '' ? $judul : $perusahaan),
            implode("\n", $summary_lines)
        );
    }

    wp_send_json_success([
        'title'   => 'Pendaftaran Berhasil!',
        'message' => 'Terima kasih, data pendaftaran Anda telah kami terima. Tim Fresh Consultant akan segera menghubungi Anda.',
        'lead_id' => $post_id,
    ]);
}
add_action('wp_ajax_fc_submit_registration', 'fc_ajax_submit_registration');
add_action('wp_ajax_nopriv_fc_submit_registration', 'fc_ajax_submit_registration');
