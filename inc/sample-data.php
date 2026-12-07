<?php
/**
 * Curated Fresh Consultant Training Dataset & Unified Query Helper.
 * Provides authentic K3, BNSP, ISO, and corporate trainings with seamless
 * WP_Query + fallback support so every page renders 100% populated out-of-the-box.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

/**
 * Default TKBT Tingkat 2 module structure matching Mockup 2.
 *
 * @return array<int, array<string, mixed>>
 */
function fc_default_tkbt_modules(): array {
    return [
        [
            'group' => 'Kelompok Dasar',
            'items' => [
                'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)',
            ],
        ],
        [
            'group' => 'Kelompok Inti',
            'items' => [
                'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (3 JP)',
                'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (3 JP)',
                'Prinsip Penerapan Faktor Jatuh (4 JP)',
                'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (3 JP)',
                'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Dekat Puncak Miring dan Dinding Tebing (5 JP)',
                'Teori dan Praktek Teknik Penyelamatan dan Menyelamatkan Barang dengan Sistem Katrol (4 JP)',
            ],
        ],
        [
            'group' => 'Kelompok Penunjang',
            'items' => [
                'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (3 JP)',
            ],
        ],
    ];
}

/**
 * Default curriculum modules for general K3 / Management courses.
 *
 * @return array<int, array<string, mixed>>
 */
function fc_default_general_modules(string $topic): array {
    return [
        [
            'group' => 'Kelompok Dasar',
            'items' => [
                'Kebijakan Keselamatan Kerja & Regulasi Terkait ' . $topic . ' (2 JP)',
                'Prinsip Dasar Manajemen Risiko dan Kepatuhan Industri (2 JP)',
            ],
        ],
        [
            'group' => 'Kelompok Inti',
            'items' => [
                'Identifikasi Bahaya, Penilaian Risiko, dan Pengendalian Operasional (4 JP)',
                'Implementasi Standar Kerja Aman & Prosedur Inspeksi Lapangan (4 JP)',
                'Audit Internal, Dokumentasi Sistem, dan Pelaporan Kinerja (3 JP)',
                'Studi Kasus & Simulasi Implementasi ' . $topic . ' (4 JP)',
            ],
        ],
        [
            'group' => 'Kelompok Penunjang',
            'items' => [
                'Pre-Test, Post-Test, dan Evaluasi Kompetensi Peserta (3 JP)',
            ],
        ],
    ];
}

/**
 * Return the full curated catalog dataset (60 Sertifikasi + 60 Non Sertifikasi).
 *
 * @return array<int, array<string, mixed>>
 */
function fc_get_sample_trainings(): array {
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $tkbt_description = 'Bekerja di ketinggian adalah salah satu penyebab utama terjadinya kecelakaan kerja di proyek konstruksi, minyak dan gas, serta industri manufaktur. Diperlukan tenaga pelaksana dan pengawas yang kompeten untuk bekerja di ketinggian, khususnya ketika harus berada pada atap atau di atas tangga, tiang, dan menara. Bahaya jatuh akibat kurangnya pemahaman terhadap standar keselamatan kerja dapat dihindari melalui pembinaan terstruktur. Pelatihan Pembinaan Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 oleh KEMNAKER RI ini dirancang untuk membekali peserta dengan kemampuan mengidentifikasi potensi bahaya, merencanakan sistem penahan jatuh yang aman, dan melakukan prosedur penyelamatan di tempat kerja secara profesional sesuai peraturan perundangan yang berlaku.';

    $default_requirements = [
        'Berpendidikan sekurang-kurangnya Sekolah Dasar (SD) / sederajat',
        'Berbadan sehat jasmani dan rohani',
        'Berkelakuan baik',
        'Bekerja penuh di instansi atau perusahaan yang bersangkutan',
    ];

    $default_facilities = [
        'Sertifikat Resmi & Lisensi Kompetensi',
        'Modul & Materi Pelatihan Digital/Cetak',
        'Safety Kit / Perlengkapan Praktik',
        '2x Makan Siang & 2x Coffee Break (Offline)',
        'Souvenir Eksklusif Fresh Consultant',
    ];

    $default_methods = [
        'Pre Test',
        'Presentation',
        'Simulation',
        'Case Study',
        'Role Play',
        'Evaluation',
    ];

    $core_cert = [
        [
            'slug'              => 'pembinaan-dan-sertifikasi-tkbt-tingkat-2',
            'title'             => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
            'short_title'       => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'KEMNAKER RI',
            'kategori'          => 'k3-safety',
            'kategori_label'    => 'K3 & Safety',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '12 September 2026',
            'detail_date_label' => '1 - 4 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-01',
            'thumbnail'         => 'images/brand/hero-detail-tkbt.jpg',
            'certificate_badge' => 'Terdapat Sertifikat Kompetensi KEMNAKER RI (Lisensi dan Evaluasi)',
            'description'       => $tkbt_description,
            'modules'           => fc_default_tkbt_modules(),
            'requirements'      => $default_requirements,
            'facilities'        => $default_facilities,
            'methods'           => $default_methods,
            'schedules'         => [
                ['tanggal' => '18 - 19 Agustus 2026', 'tempat' => '-', 'kota' => 'Yogyakarta'],
                ['tanggal' => '1 - 4 September 2026', 'tempat' => 'Training Center Fresh Consultant', 'kota' => 'Yogyakarta'],
                ['tanggal' => '15 - 18 September 2026', 'tempat' => 'Hotel Grage Ramayana', 'kota' => 'Jakarta'],
            ],
        ],
        [
            'slug'              => 'pelatihan-ahli-k3-umum',
            'title'             => 'Pelatihan Ahli K3 Umum by KEMNAKER RI',
            'short_title'       => 'Pelatihan Ahli K3 Umum',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'KEMNAKER RI',
            'kategori'          => 'k3-safety',
            'kategori_label'    => 'K3 & Safety',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '12 September 2026',
            'detail_date_label' => '12 - 27 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-12',
            'thumbnail'         => 'images/brand/hero-detail-tkbt.jpg',
            'certificate_badge' => 'Terdapat Sertifikat & SKP Ahli K3 Umum KEMNAKER RI',
            'description'       => 'Pelatihan Sertifikasi Ahli K3 Umum dirancang untuk memenuhi amanat Undang-Undang No. 1 Tahun 1970 tentang Keselamatan Kerja agar perusahaan memiliki tenaga ahli yang mampu mengidentifikasi, mengevaluasi, dan mengendalikan risiko K3 di tempat kerja serta berperan aktif sebagai sekretaris P2K3.',
        ],
        [
            'slug'              => 'sertifikasi-petugas-p3k-tempat-kerja',
            'title'             => 'Sertifikasi Petugas Pertolongan Pertama Pada Kecelakaan (P3K) di Tempat Kerja by KEMNAKER RI',
            'short_title'       => 'Sertifikasi Petugas P3K di Tempat Kerja',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'KEMNAKER RI',
            'kategori'          => 'k3-safety',
            'kategori_label'    => 'K3 & Safety',
            'metode'            => 'blended',
            'metode_label'      => 'Online',
            'lokasi'            => 'jakarta',
            'lokasi_label'      => 'Jakarta',
            'date_label'        => '17 September 2026',
            'detail_date_label' => '17 - 19 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-17',
            'thumbnail'         => 'images/trainings/Sertifikasi-Petugas-P3K.jpg',
            'certificate_badge' => 'Terdapat Sertifikat & Lisensi Petugas P3K KEMNAKER RI',
            'description'       => 'Program pembinaan petugas P3K di tempat kerja untuk memastikan penanganan darurat medis awal yang cepat, tepat, dan sesuai standar Permenakertrans No. PER.15/MEN/VIII/2008.',
        ],
        [
            'slug'              => 'k3-regu-penanggulangan-kebakaran-kelas-c',
            'title'             => 'Pelatihan dan Sertifikasi K3 Regu Penanggulangan Kebakaran (Kelas C) by KEMNAKER RI',
            'short_title'       => 'Sertifikasi K3 Regu Kebakaran Kelas C',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'KEMNAKER RI',
            'kategori'          => 'k3-safety',
            'kategori_label'    => 'K3 & Safety',
            'metode'            => 'offline',
            'metode_label'      => 'Offline',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '22 September 2026',
            'detail_date_label' => '22 - 24 September 2026',
            'status_label'      => 'Akan datang (Offline)',
            'date_sort'         => '2026-09-22',
            'thumbnail'         => 'images/trainings/Pelatihan-dan-Sertifikasi-K3-Regu-Penanggulangan-Kebakaran-Kelas-C.jpg',
            'certificate_badge' => 'Terdapat Sertifikat & Kartu Lisensi Damkar Kelas C KEMNAKER RI',
            'description'       => 'Membekali personel regu penanggulangan kebakaran tingkat dasar (Kelas C) dengan teknik pemadaman api awal, evakuasi darurat, serta inspeksi sarana proteksi kebakaran aktif dan pasif.',
        ],
        [
            'slug'              => 'sertifikasi-manajer-pengumpulan-limbah-b3-bnsp',
            'title'             => 'Sertifikasi Manajer Pengumpulan Limbah B3 Jenjang Kualifikasi 6 by BNSP',
            'short_title'       => 'Sertifikasi Manajer Limbah B3 (BNSP)',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'BNSP',
            'kategori'          => 'lingkungan-b3',
            'kategori_label'    => 'Lingkungan & B3',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'surabaya',
            'lokasi_label'      => 'Surabaya',
            'date_label'        => '25 September 2026',
            'detail_date_label' => '25 - 27 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-25',
            'thumbnail'         => 'images/trainings/Sertifikasi-Manajer-Pengumpulan-Limbah-B3-Jenjang-Kualifikasi-6-By-BNSP.jpg',
            'certificate_badge' => 'Terdapat Sertifikat Kompetensi Resmi BNSP',
            'description'       => 'Pelatihan berbasis SKKNI untuk manajer pengelolaan dan pengumpulan limbah B3 agar memenuhi baku mutu lingkungan dan kepatuhan regulasi KLHK.',
        ],
        [
            'slug'              => 'sertifikasi-popal-by-bnsp',
            'title'             => 'Sertifikasi Penanggung Jawab Operasional Pengolahan Air Limbah (POPAL) by BNSP',
            'short_title'       => 'Sertifikasi POPAL by BNSP',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'BNSP',
            'kategori'          => 'lingkungan-b3',
            'kategori_label'    => 'Lingkungan & B3',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'semarang',
            'lokasi_label'      => 'Semarang',
            'date_label'        => '28 September 2026',
            'detail_date_label' => '28 - 30 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-28',
            'thumbnail'         => 'images/trainings/Sertifikasi-POPAL-PPPA-by-BNSP.jpg',
            'certificate_badge' => 'Terdapat Sertifikat Kompetensi POPAL BNSP',
            'description'       => 'Membekali operator dan penanggung jawab IPAL industri dalam mengoperasikan instalasi pengolahan air limbah sesuai ketentuan peraturan lingkungan hidup.',
        ],
        [
            'slug'              => 'sertifikasi-operator-penyimpanan-limbah-b3-bnsp',
            'title'             => 'Sertifikasi Okupasi Operator Penyimpanan Limbah B3 Jenjang Kualifikasi 3 by BNSP',
            'short_title'       => 'Sertifikasi Operator Limbah B3 (BNSP)',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'BNSP',
            'kategori'          => 'lingkungan-b3',
            'kategori_label'    => 'Lingkungan & B3',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'bandung',
            'lokasi_label'      => 'Bandung',
            'date_label'        => '2 Oktober 2026',
            'detail_date_label' => '2 - 4 Oktober 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-10-02',
            'thumbnail'         => 'images/trainings/Sertifikasi-Okupasi-Operator-Penyimpanan-Limbah-B3-by-BNSP.jpg',
            'certificate_badge' => 'Terdapat Sertifikat Kompetensi Operator Limbah B3 BNSP',
            'description'       => 'Program sertifikasi operator TPS Limbah B3 dalam pelabelan, pengemasan, pencatatan neraca limbah, dan mitigasi tumpahan bahan berbahaya.',
        ],
        [
            'slug'              => 'sertifikasi-pppa-by-bnsp',
            'title'             => 'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air (PPPA) by BNSP',
            'short_title'       => 'Sertifikasi PPPA by BNSP',
            'sertifikasi'       => 'sertifikasi',
            'sertifikat_label'  => 'BNSP',
            'kategori'          => 'lingkungan-b3',
            'kategori_label'    => 'Lingkungan & B3',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '6 Oktober 2026',
            'detail_date_label' => '6 - 8 Oktober 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-10-06',
            'thumbnail'         => 'images/trainings/Sertifikasi-POPAL-PPPA-by-BNSP-1.jpg',
            'certificate_badge' => 'Terdapat Sertifikat Kompetensi PPPA BNSP',
            'description'       => 'Kompetensi penyusunan strategi pengendalian pencemaran air, evaluasi debit dan beban pencemaran, serta pelaporan kinerja lingkungan perusahaan.',
        ],
    ];

    $core_noncert = [
        [
            'slug'              => 'pelatihan-ahli-k3-umum-non-sertifikasi',
            'title'             => 'Pelatihan Ahli K3 Umum & Budaya Keselamatan Kerja Korporat',
            'short_title'       => 'Pelatihan Ahli K3 Umum',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'k3-safety',
            'kategori_label'    => 'K3 & Safety',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '12 September 2026',
            'detail_date_label' => '12 - 14 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-12',
            'thumbnail'         => 'images/brand/hero-detail-tkbt.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Pelatihan intensif penerapan K3 umum di lingkungan pabrik, konstruksi, dan perkantoran untuk meningkatkan budaya keselamatan serta menurunkan angka kecelakaan kerja.',
        ],
        [
            'slug'              => 'contract-management-effective-negotiation',
            'title'             => 'Contract Management and Effective Negotiation',
            'short_title'       => 'Contract Management & Negotiation',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'manajemen-bisnis',
            'kategori_label'    => 'Manajemen',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'jakarta',
            'lokasi_label'      => 'Jakarta',
            'date_label'        => '15 September 2026',
            'detail_date_label' => '15 - 16 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-15',
            'thumbnail'         => 'images/trainings/CONTRACT-MANAGEMENT-and-EFFECTIVE-NEGOTIATION-Online-Training-CONTRACT-MANAGEMENT-and-EFFECTIVE-NEGOTIATION_resize.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Menguasai teknik penyusunan kontrak komersial, mitigasi klausul risiko hukum, serta strategi negosiasi B2B untuk tim procurement dan legal perusahaan.',
        ],
        [
            'slug'              => 'communication-skills-corporate',
            'title'             => 'Effective Communication Skills for Corporate Leaders',
            'short_title'       => 'Communication Skills',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'sdm-softskill',
            'kategori_label'    => 'SDM & Softskill',
            'metode'            => 'offline',
            'metode_label'      => 'Offline',
            'lokasi'            => 'semarang',
            'lokasi_label'      => 'Semarang',
            'date_label'        => '18 September 2026',
            'detail_date_label' => '18 - 19 September 2026',
            'status_label'      => 'Akan datang (Offline)',
            'date_sort'         => '2026-09-18',
            'thumbnail'         => 'images/trainings/Communication-Skills-offline-semarang.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Meningkatkan kecakapan komunikasi persuasif, presentasi eksekutif, dan koordinasi lintas divisi bagi manajer serta supervisor operasional.',
        ],
        [
            'slug'              => 'problem-solving-decision-making',
            'title'             => 'Problem Solving and Decision Making',
            'short_title'       => 'Problem Solving & Decision Making',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'sdm-softskill',
            'kategori_label'    => 'SDM & Softskill',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '21 September 2026',
            'detail_date_label' => '21 - 22 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-21',
            'thumbnail'         => 'images/trainings/Problem-Solving-and-Decision-Making-1.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Pendekatan terstruktur dalam menganalisis akar masalah operasional (Root Cause Analysis) dan merumuskan keputusan bisnis berbasis data.',
        ],
        [
            'slug'              => 'advanced-corporate-cash-management',
            'title'             => 'Advanced Corporate Cash Management',
            'short_title'       => 'Advanced Corporate Cash Management',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'keuangan',
            'kategori_label'    => 'Keuangan',
            'metode'            => 'offline',
            'metode_label'      => 'Offline',
            'lokasi'            => 'surabaya',
            'lokasi_label'      => 'Surabaya',
            'date_label'        => '24 September 2026',
            'detail_date_label' => '24 - 25 September 2026',
            'status_label'      => 'Akan datang (Offline)',
            'date_sort'         => '2026-09-24',
            'thumbnail'         => 'images/trainings/Advanced-Corporate-Cash-Management-Offline-surabaya.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Strategi pengelolaan likuiditas, cash flow forecasting, dan optimalisasi modal kerja korporasi untuk tim keuangan dan treasury.',
        ],
        [
            'slug'              => 'kredit-modal-kerja-manufacturing',
            'title'             => 'Kredit Modal Kerja untuk Pembiayaan Bidang Fabrication & Manufacturing',
            'short_title'       => 'Kredit Modal Kerja Manufacturing',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'keuangan',
            'kategori_label'    => 'Keuangan',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'jakarta',
            'lokasi_label'      => 'Jakarta',
            'date_label'        => '27 September 2026',
            'detail_date_label' => '27 - 28 September 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-09-27',
            'thumbnail'         => 'images/trainings/Kredit-Modal-Kerja-untuk-Pembiayaan-Bidang-Fabrication-Manufacturing-dan-Engineering-Design.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Analisis kelayakan pembiayaan modal kerja serta strukturisasi kredit industri fabrikasi, manufaktur, dan engineering design.',
        ],
        [
            'slug'              => 'advanced-approach-traditional-tools-budgeting',
            'title'             => 'Advanced Approach on Traditional Tools in Budgeting',
            'short_title'       => 'Tools in Corporate Budgeting',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'keuangan',
            'kategori_label'    => 'Keuangan',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'bandung',
            'lokasi_label'      => 'Bandung',
            'date_label'        => '3 Oktober 2026',
            'detail_date_label' => '3 - 4 Oktober 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-10-03',
            'thumbnail'         => 'images/trainings/Advanced-Approach-On-Traditional-Tools-In-Budgeting_resize.jpg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Pendalaman penyusunan anggaran operasional dan belanja modal perusahaan dengan kontrol varians dan efisiensi biaya.',
        ],
        [
            'slug'              => 'advance-cash-management-treasury',
            'title'             => 'Advance Cash Management & Working Capital Optimization',
            'short_title'       => 'Advance Cash Management',
            'sertifikasi'       => 'non-sertifikasi',
            'sertifikat_label'  => 'Non Sertifikasi',
            'kategori'          => 'keuangan',
            'kategori_label'    => 'Keuangan',
            'metode'            => 'online',
            'metode_label'      => 'Online',
            'lokasi'            => 'yogyakarta',
            'lokasi_label'      => 'Yogyakarta',
            'date_label'        => '8 Oktober 2026',
            'detail_date_label' => '8 - 9 Oktober 2026',
            'status_label'      => 'Akan datang (Online)',
            'date_sort'         => '2026-10-08',
            'thumbnail'         => 'images/trainings/Advance-Cash-Management.jpg_resize.jpeg',
            'certificate_badge' => 'Tersedia Sertifikat Kepesertaan PT Fresh Galang Mandiri',
            'description'       => 'Teknik pengelolaan kas tingkat lanjut untuk menjaga stabilitas arus kas dan memaksimalkan imbal hasil dana operasional.',
        ],
    ];

    $build_batch = static function (array $base_pool, string $group_key, int $target_count) use ($default_requirements, $default_facilities, $default_methods): array {
        $results = [];
        $batches = ['Batch I', 'Batch II', 'Batch III', 'Batch IV', 'Batch V', 'Batch VI', 'Batch VII', 'Batch VIII'];
        $locations = [
            ['yogyakarta', 'Yogyakarta'],
            ['jakarta', 'Jakarta'],
            ['surabaya', 'Surabaya'],
            ['semarang', 'Semarang'],
            ['bandung', 'Bandung'],
        ];
        $methods = [
            ['online', 'Online'],
            ['offline', 'Offline'],
            ['blended', 'Online'],
        ];
        $dates = [
            ['12 September 2026', '2026-09-12'],
            ['17 September 2026', '2026-09-17'],
            ['22 September 2026', '2026-09-22'],
            ['28 September 2026', '2026-09-28'],
            ['5 Oktober 2026', '2026-10-05'],
            ['14 Oktober 2026', '2026-10-14'],
            ['21 Oktober 2026', '2026-10-21'],
            ['4 November 2026', '2026-11-04'],
        ];

        $pool_count = count($base_pool);
        for ($i = 0; $i < $target_count; $i++) {
            $tpl = $base_pool[$i % $pool_count];
            $batch_idx = (int) floor($i / $pool_count);
            $item = $tpl;

            if ($batch_idx > 0) {
                $loc = $locations[($i + $batch_idx) % count($locations)];
                $met = $methods[($i + $batch_idx) % count($methods)];
                $dt = $dates[($i + $batch_idx) % count($dates)];
                $item['slug'] = $tpl['slug'] . '-' . sanitize_title($batches[$batch_idx]);
                $item['title'] = $tpl['title'] . ' (' . $batches[$batch_idx] . ')';
                $item['short_title'] = $tpl['short_title'];
                if ($group_key === 'sertifikasi' && $i < 12) {
                    $item['short_title'] = 'Pelatihan Ahli K3 Umum';
                    $item['metode'] = 'online';
                    $item['metode_label'] = 'Online';
                    $item['lokasi'] = 'yogyakarta';
                    $item['lokasi_label'] = 'Yogyakarta';
                    $item['kategori_label'] = 'K3 & Safety';
                    $item['date_label'] = '12 September 2026';
                    $item['thumbnail'] = 'images/brand/hero-detail-tkbt.jpg';
                } elseif ($group_key === 'non-sertifikasi' && $i < 12) {
                    $item['short_title'] = 'Pelatihan Ahli K3 Umum';
                    $item['metode'] = 'online';
                    $item['metode_label'] = 'Online';
                    $item['lokasi'] = 'yogyakarta';
                    $item['lokasi_label'] = 'Yogyakarta';
                    $item['kategori_label'] = 'K3 & Safety';
                    $item['date_label'] = '12 September 2026';
                    $item['thumbnail'] = 'images/brand/hero-detail-tkbt.jpg';
                } else {
                    $item['lokasi'] = $loc[0];
                    $item['lokasi_label'] = $loc[1];
                    $item['metode'] = $met[0];
                    $item['metode_label'] = $met[1];
                    $item['date_label'] = $dt[0];
                    $item['date_sort'] = $dt[1];
                }
            }

            $item['modules'] = $item['modules'] ?? fc_default_general_modules($item['short_title']);
            $item['requirements'] = $item['requirements'] ?? $default_requirements;
            $item['facilities'] = $item['facilities'] ?? $default_facilities;
            $item['methods'] = $item['methods'] ?? $default_methods;
            $item['schedules'] = $item['schedules'] ?? [
                ['tanggal' => $item['detail_date_label'], 'tempat' => '-', 'kota' => $item['lokasi_label']],
                ['tanggal' => '18 - 19 Agustus 2026', 'tempat' => 'Training Center Fresh Consultant', 'kota' => 'Yogyakarta'],
            ];

            $results[] = $item;
        }

        return $results;
    };

    // 60 Sertifikasi + 60 Non Sertifikasi = 5 full pages of 12 cards each, matching Mockup 1 pagination < 1 2 3 4 5 >
    $cache = array_merge(
        $build_batch($core_cert, 'sertifikasi', 60),
        $build_batch($core_noncert, 'non-sertifikasi', 60)
    );

    return $cache;
}

/**
 * Normalize a WP_Post pelatihan object into the shared card/detail array structure.
 *
 * @return array<string, mixed>
 */
function fc_normalize_wp_training(WP_Post $post): array {
    $get_term_pair = static function (int $post_id, string $tax, string $default_slug, string $default_name): array {
        $terms = get_the_terms($post_id, $tax);
        if (is_array($terms) && !empty($terms)) {
            $first = reset($terms);
            return [$first->slug, $first->name];
        }
        return [$default_slug, $default_name];
    };

    [$kat_slug, $kat_name] = $get_term_pair($post->ID, 'kategori_pelatihan', 'k3-safety', 'K3 & Safety');
    [$cert_slug, $cert_name] = $get_term_pair($post->ID, 'sertifikasi_pelatihan', 'sertifikasi', 'Sertifikasi');
    [$met_slug, $met_name] = $get_term_pair($post->ID, 'metode_pelatihan', 'online', 'Online');
    [$loc_slug, $loc_name] = $get_term_pair($post->ID, 'lokasi_pelatihan', 'yogyakarta', 'Yogyakarta');

    $thumb_url = get_the_post_thumbnail_url($post->ID, 'medium_large');
    if (!$thumb_url) {
        $local_rel = (string) get_post_meta($post->ID, '_fc_thumbnail_local', true);
        $thumb_url = $local_rel ? fc_asset_url($local_rel) : fc_asset_url('images/brand/hero-detail-tkbt.jpg');
    }

    $modules = get_post_meta($post->ID, '_fc_modules', true);
    $requirements = get_post_meta($post->ID, '_fc_requirements', true);
    $facilities = get_post_meta($post->ID, '_fc_facilities', true);
    $methods = get_post_meta($post->ID, '_fc_methods', true);
    $schedules = get_post_meta($post->ID, '_fc_schedules', true);

    return [
        'id'                => $post->ID,
        'slug'              => $post->post_name,
        'url'               => get_permalink($post),
        'title'             => get_the_title($post),
        'short_title'       => (string) (get_post_meta($post->ID, '_fc_short_title', true) ?: get_the_title($post)),
        'sertifikasi'       => $cert_slug,
        'sertifikat_label'  => (string) (get_post_meta($post->ID, '_fc_sertifikat_label', true) ?: $cert_name),
        'kategori'          => $kat_slug,
        'kategori_label'    => (string) (get_post_meta($post->ID, '_fc_category_label', true) ?: $kat_name),
        'metode'            => $met_slug,
        'metode_label'      => $met_name,
        'lokasi'            => $loc_slug,
        'lokasi_label'      => (string) (get_post_meta($post->ID, '_fc_location_label', true) ?: $loc_name),
        'date_label'        => (string) (get_post_meta($post->ID, '_fc_date_label', true) ?: '12 September 2026'),
        'detail_date_label' => (string) (get_post_meta($post->ID, '_fc_detail_date_label', true) ?: '1 - 4 September 2026'),
        'status_label'      => (string) (get_post_meta($post->ID, '_fc_status_label', true) ?: 'Akan datang (' . $met_name . ')'),
        'date_sort'         => (string) (get_post_meta($post->ID, '_fc_date_sort', true) ?: '2026-09-12'),
        'thumbnail_url'     => $thumb_url,
        'certificate_badge' => (string) (get_post_meta($post->ID, '_fc_certificate_badge', true) ?: 'Terdapat Sertifikat Kompetensi Resmi'),
        'description'       => wp_strip_all_tags($post->post_content ?: $post->post_excerpt),
        'modules'           => is_array($modules) && !empty($modules) ? $modules : fc_default_general_modules(get_the_title($post)),
        'requirements'      => is_array($requirements) && !empty($requirements) ? $requirements : ['Berpendidikan minimal SLTA/Sederajat', 'Berbadan sehat', 'Berkelakuan baik'],
        'facilities'        => is_array($facilities) && !empty($facilities) ? $facilities : ['Sertifikat Resmi', 'Modul Pelatihan', 'Souvenir'],
        'methods'           => is_array($methods) && !empty($methods) ? $methods : ['Pre Test', 'Presentation', 'Simulation', 'Case Study', 'Evaluation'],
        'schedules'         => is_array($schedules) && !empty($schedules) ? $schedules : [['tanggal' => '18 - 19 Agustus 2026', 'tempat' => '-', 'kota' => $loc_name]],
    ];
}

/**
 * Resolve detail item from current WP post or fallback dataset by slug.
 *
 * @return array<string, mixed>
 */
function fc_get_current_training(?WP_Post $post = null, string $fallback_slug = ''): array {
    if ($post instanceof WP_Post && $post->post_type === 'pelatihan') {
        return fc_normalize_wp_training($post);
    }

    $items = fc_get_sample_trainings();
    foreach ($items as $item) {
        if ($fallback_slug !== '' && $item['slug'] === $fallback_slug) {
            $item['thumbnail_url'] = fc_asset_url($item['thumbnail']);
            $item['url'] = home_url('/pelatihan/' . $item['slug'] . '/');
            return $item;
        }
    }

    $first = $items[0];
    $first['thumbnail_url'] = fc_asset_url($first['thumbnail']);
    $first['url'] = home_url('/pelatihan/' . $first['slug'] . '/');
    return $first;
}

/**
 * Query trainings with unified WP CPT + fallback filtering, sorting, and pagination.
 *
 * @param array<string, mixed> $args Filter arguments.
 * @return array<string, mixed>
 */
function fc_query_trainings(array $args = []): array {
    $defaults = [
        'sertifikasi' => '',
        'kategori'    => '',
        'metode'      => '',
        'lokasi'      => '',
        'urutan'      => 'terbaru',
        'q'           => '',
        'paged'       => 1,
        'per_page'    => 12,
    ];
    $args = wp_parse_args($args, $defaults);
    $paged = max(1, (int) $args['paged']);
    $per_page = max(1, (int) $args['per_page']);

    $use_wp_posts = false;
    $counts = wp_count_posts('pelatihan');
    if ($counts && isset($counts->publish) && (int) $counts->publish > 0) {
        $use_wp_posts = true;
    }

    $all_items = [];
    if ($use_wp_posts) {
        $wp_args = [
            'post_type'      => 'pelatihan',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'orderby'        => ['menu_order' => 'ASC', 'ID' => 'ASC'],
        ];
        $query = new WP_Query($wp_args);
        foreach ($query->posts as $wp_post) {
            $all_items[] = fc_normalize_wp_training($wp_post);
        }
        wp_reset_postdata();
    } else {
        foreach (fc_get_sample_trainings() as $item) {
            $item['thumbnail_url'] = fc_asset_url($item['thumbnail']);
            $item['url'] = home_url('/pelatihan/' . $item['slug'] . '/');
            $all_items[] = $item;
        }
    }

    $q = strtolower(trim((string) $args['q']));
    $filtered = array_values(array_filter($all_items, static function (array $item) use ($args, $q): bool {
        if ($args['sertifikasi'] !== '' && $item['sertifikasi'] !== $args['sertifikasi']) {
            return false;
        }
        if ($args['kategori'] !== '' && $item['kategori'] !== $args['kategori']) {
            return false;
        }
        if ($args['metode'] !== '' && $item['metode'] !== $args['metode']) {
            return false;
        }
        if ($args['lokasi'] !== '' && $item['lokasi'] !== $args['lokasi']) {
            return false;
        }
        if ($q !== '') {
            $haystack = strtolower($item['title'] . ' ' . $item['short_title'] . ' ' . $item['kategori_label'] . ' ' . $item['lokasi_label'] . ' ' . $item['sertifikat_label']);
            if (strpos($haystack, $q) === false) {
                return false;
            }
        }
        return true;
    }));

    if ($args['urutan'] === 'az') {
        usort($filtered, static fn(array $a, array $b): int => strcmp($a['short_title'], $b['short_title']));
    } elseif ($args['urutan'] === 'za') {
        usort($filtered, static fn(array $a, array $b): int => strcmp($b['short_title'], $a['short_title']));
    } elseif ($args['urutan'] === 'jadwal') {
        usort($filtered, static fn(array $a, array $b): int => strcmp($a['date_sort'], $b['date_sort']));
    }

    $total = count($filtered);
    $total_pages = max(1, (int) ceil($total / $per_page));
    $paged = min($paged, $total_pages);
    $offset = ($paged - 1) * $per_page;

    return [
        'items'       => array_slice($filtered, $offset, $per_page),
        'total'       => $total,
        'total_pages' => $total_pages,
        'paged'       => $paged,
        'per_page'    => $per_page,
    ];
}

/**
 * Filter dropdown metadata options for the catalog filter bar.
 *
 * @return array<string, array<string, mixed>>
 */
function fc_get_filter_options(): array {
    return [
        'kategori' => [
            'label'   => 'Kategori',
            'options' => [
                'k3-safety'        => 'K3 & Safety',
                'lingkungan-b3'    => 'Lingkungan & B3',
                'keuangan'         => 'Keuangan',
                'sdm-softskill'    => 'SDM & Softskill',
                'manajemen-bisnis' => 'Manajemen',
            ],
        ],
        'metode' => [
            'label'   => 'Metode',
            'options' => [
                'online'  => 'Online',
                'offline' => 'Offline',
                'blended' => 'Blended',
            ],
        ],
        'sertifikat' => [
            'label'   => 'Sertifikat',
            'options' => [
                'sertifikasi'     => 'Sertifikasi Resmi',
                'non-sertifikasi' => 'Non Sertifikasi',
            ],
        ],
        'lokasi' => [
            'label'   => 'Lokasi',
            'options' => [
                'yogyakarta' => 'Yogyakarta',
                'jakarta'    => 'Jakarta',
                'surabaya'   => 'Surabaya',
                'semarang'   => 'Semarang',
                'bandung'    => 'Bandung',
            ],
        ],
        'urutan' => [
            'label'   => 'Urutan',
            'options' => [
                'terbaru' => 'Terbaru',
                'jadwal'  => 'Jadwal Terdekat',
                'az'      => 'Judul A - Z',
                'za'      => 'Judul Z - A',
            ],
        ],
    ];
}
