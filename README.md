# Fresh Consultant — Custom WordPress Theme

Tema WordPress custom yang responsif dan siap pakai untuk platform pelatihan dan sertifikasi profesional **Fresh Consultant** (**PT Fresh Galang Mandiri**), mencakup tiga halaman utama: **Katalog Pelatihan**, **Detail Pelatihan**, dan **Formulir Pendaftaran 3-Langkah**.

---

## Fitur Utama

1. **Halaman Katalog Pelatihan (`front-page.php`, `page-pelatihan.php`, `archive-pelatihan.php`)**
   - Header transparan di atas hero banner pada tampilan awal yang bertransisi mulus menjadi header solid *sticky* saat di-scroll.
   - Pencarian kata kunci + 5 filter interaktif (`Kategori`, `Metode`, `Sertifikat`, `Lokasi`, `Urutan`) berbasis AJAX (`admin-ajax.php`) dengan fallback query server-side dan sinkronisasi URL.
   - Dua section terpisah: **Sertifikasi** (latar putih) dan **Non Sertifikasi** (latar biru muda `#EDF2FA` dengan aksen lingkaran dekoratif), masing-masing menampilkan grid 3 kolom × 4 baris (12 kartu horizontal/halaman) lengkap dengan paginasi.

2. **Halaman Detail Pelatihan (`single-pelatihan.php`)**
   - Header solid, hero split 2 kolom, pill sertifikat kompetensi, serta strip ringkasan tanggal, status/metode, dan lokasi.
   - Navigasi tab interaktif (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`).
   - Akordion modul (`Kelompok Dasar`, `Kelompok Inti`, `Kelompok Penunjang`) dengan animasi halus.
   - Tabel jadwal pelatihan dengan header navy gelap (`Tanggal`, `Tempat`, `Kota`).
   - Sidebar formulir registrasi *sticky* (`Nama Lengkap`, `Nama Perusahaan`, `Email`, `No Hp`, `Kota Pelatihan`, `Pesan`) lengkap dengan validasi real-time.
   - Section **Pelatihan yang Mungkin Anda Butuhkan** (3 kartu horizontal).

3. **Halaman Pendaftaran Pelatihan 3-Langkah (`page-pendaftaran.php`)**
   - Layout split card (panel kiri gradasi navy dengan foto tim instruktur, panel kanan wizard 3 langkah).
   - Indikator progres 3 segmen hijau (`Langkah 1 dari 3`: *Kebutuhan Pelatihan* → *Data Kontak & Jadwal* → *Konfirmasi Data*).
   - Penyimpanan draf otomatis di `localStorage` antar langkah dan dukungan prefill parameter `?pelatihan=...`.

4. **Nilai Tambah (Bonus UX & Arsitektur WordPress)**
   - **Animasi & Transisi:** Scroll reveal berbasis `IntersectionObserver` (`animations.js`), transisi halaman halus (`main.js`), serta dukungan penuh `@media (prefers-reduced-motion: reduce)`.
   - **Validasi Real-Time & Notifikasi Toast:** Validasi inline pada `blur` dan `input`, auto-scroll ke field bermasalah, dan sistem notifikasi toast sukses/gagal di pojok kanan atas (`toast.js`) lengkap dengan progress countdown.
   - **Custom Post Type & Zero-Config Auto-Seeder:** Registrasi CPT `pelatihan`, 4 taksonomi (`kategori_pelatihan`, `sertifikasi_pelatihan`, `metode_pelatihan`, `lokasi_pelatihan`), CPT penyimpanan lead `fc_pendaftaran`, meta box native tanpa ketergantungan plugin berbayar, serta auto-seeder saat aktivasi tema (ditambah dataset fallback otomatis jika database masih kosong).

---

## Persyaratan Sistem

- **WordPress:** 6.0 atau lebih baru (diuji hingga 6.7)
- **PHP:** 8.0 atau lebih baru (lint & verifikasi dijalankan pada PHP 8.3.16)
- **Browser:** Chrome, Edge, Firefox, Safari versi modern (desktop, tablet 768px, mobile 375px)

---

## Cara Install di WordPress

### Opsi 1: Clone Repository ke Folder Tema WordPress
1. Masuk ke direktori tema WordPress Anda:
   ```bash
   cd /path/to/wordpress/wp-content/themes/
   ```
2. Clone repository ini ke folder `fresh-consultant`:
   ```bash
   git clone https://github.com/kevinadisuryanugraha/Fresh-Consultant.git fresh-consultant
   ```
3. Buka **WP Admin → Appearance → Themes**, lalu klik **Activate** pada tema **Fresh Consultant**.

### Opsi 2: Upload Manual
1. Salin folder `fresh-consultant/` ke `/wp-content/themes/fresh-consultant/`.
2. Aktifkan tema melalui **WP Admin → Appearance → Themes**.

### Pengaturan Halaman & Permalink (Otomatis saat Aktivasi)
Saat tema pertama kali diaktifkan (`after_switch_theme`), seeder tema otomatis:
- Membuat halaman **Program Pelatihan** (`/pelatihan/`, template `Catalog Pelatihan`) dan **Pendaftaran Pelatihan** (`/pendaftaran/`, template `Pendaftaran Pelatihan`).
- Mengisi 4 taksonomi dan 48 data awal program pelatihan ke CPT `pelatihan`.
- Melakukan `flush_rewrite_rules()`.

Jika ingin mengatur secara manual:
1. Buka **Settings → Permalinks**, pilih **Post name** (`/%postname%/`), lalu klik **Save Changes**.
2. Untuk halaman depan statis, buka **Settings → Reading** (opsional karena `front-page.php` sudah merender Katalog Pelatihan secara langsung).

---

## Struktur Direktori Tema

```text
fresh-consultant/
├── style.css                   # Metadata tema WordPress
├── functions.php               # Bootstrap modul inc/
├── header.php / footer.php     # Header global (transparan/solid) & Footer 3 kolom
├── front-page.php              # Halaman depan (Katalog Pelatihan)
├── page-pelatihan.php          # Template Catalog Pelatihan
├── archive-pelatihan.php       # Arsip CPT pelatihan
├── single-pelatihan.php        # Halaman Detail Pelatihan
├── page-pendaftaran.php        # Template Wizard Pendaftaran 3-Langkah
├── 404.php                     # Halaman 404
├── screenshot.png              # Preview tema 1200x900
├── inc/
│   ├── setup.php               # Theme supports, nav items, SVG icon helper
│   ├── enqueue.php             # Enqueue CSS/JS modular + wp_localize_script
│   ├── cpt-pelatihan.php       # CPT pelatihan & fc_pendaftaran + 4 taksonomi
│   ├── meta-boxes.php          # Meta box native WordPress
│   ├── sample-data.php         # Dataset pelatihan terkurasi & helper query terpadu
│   ├── seeder.php              # Auto-seeder saat aktivasi tema
│   └── ajax-handlers.php       # Endpoint AJAX filter katalog & submit pendaftaran
├── template-parts/             # Komponen reusable (card, pagination, accordion, tabs, steps, toast)
└── assets/
    ├── css/                    # variables, reset, base, layout, components, pages, animations
    ├── js/                     # toast, main, animations, filter, accordion, tabs, form-wizard
    └── images/                 # Logo SVG, badge ALPK3/ISO, hero & thumbnail lokal
```

---

## Penjelasan Penggunaan AI (AI Usage Disclosure)

Proyek ini dikerjakan menggunakan alur kerja berbasis tim spesifikasi (BMAD) dengan bantuan asisten AI sebagai *pair programmer*, disertai audit, koreksi manual, dan verifikasi teknis oleh developer.

### 1. Bagian yang Dibantu AI
- Penyusunan kerangka awal tema WordPress (`style.css`, `functions.php`, struktur `inc/` dan `template-parts/`).
- Penulisan *boilerplate* registrasi Custom Post Type (`pelatihan`, `fc_pendaftaran`), taksonomi, meta box native, serta endpoint AJAX WordPress (`wp_ajax` / `wp_ajax_nopriv`) dengan sanitasi dan escaping standar WordPress.
- Penyusunan modul CSS token/variabel, utilitas layout responsif, serta modul JavaScript untuk sistem toast, akordion, tab, filter AJAX, dan wizard 3 langkah.
- Penyiapan skrip verifikasi otomatis (PHP lint + Playwright headless browser check).

### 2. Bagian yang Dianalisa, Direvisi, dan Diperbaiki Sendiri
- **Audit Ketidaksesuaian Desain (PRD Lama vs 3 Mockup Referensi):** Saat menganalisa dokumen spesifikasi awal terhadap gambar desain referensi, ditemukan 11 perbedaan kritis yang diperbaiki manual agar kemiripan visual mendekati 100%, antara lain:
  - Header pada halaman Katalog menggunakan varian **transparan di atas hero** dengan logo putih, sedangkan halaman Detail & Pendaftaran menggunakan header **putih solid** (bukan putih solid di semua halaman).
  - Kartu pelatihan di katalog adalah **kartu horizontal** (thumbnail di kiri dengan badge mode biru tua, metadata di kanan) dengan **12 kartu per section** (3×4) dan latar biru muda `#EDF2FA` + aksen lingkaran pada section *Non Sertifikasi* (bukan kartu vertikal 9 item).
  - Tab halaman Detail disesuaikan menjadi `Overview | Kurikulum | Persyaratan | Fasilitas | Training Method | Jadwal`, tabel jadwal menggunakan kolom `Tanggal | Tempat | Kota`, dan field sidebar disesuaikan dengan mockup (`Nama Lengkap`, `Nama Perusahaan`, `Email`, `No Hp`, `Kota Pelatihan`, `Pesan`).
  - Halaman Pendaftaran dibingkai dalam kartu terpusat dengan segmen progres berwarna **hijau** (`#22C55E`) dan input berbentuk pill.
- **Perbaikan Bug Layout & Responsivitas:**
  - Memperbaiki *horizontal overflow* sebesar `18px` pada viewport tablet (`768px`) yang disebabkan transformasi `translateX(18px)` pada elemen animasi dengan mengganti `overflow-x: hidden` menjadi `overflow-x: clip` pada `html, body` sehingga `position: sticky` pada sidebar detail tetap berfungsi.
  - Memperbaiki bug posisi header solid yang sempat beralih ke `position: fixed` saat `.is-scrolled` dan menyebabkan lonjakan konten di halaman Detail; diubah agar tetap `position: sticky; top: 0`.
  - Memperbaiki logika `animations.js` dan *skip-link* `:focus-visible` agar kartu di bawah fold tidak pernah tertinggal pada `opacity: 0` saat navigasi cepat.
- **Pengolahan Aset Lokal:**
  - Mengonversi salinan SVG logo (`logo-white.svg`, `logo-color.svg`) dari encoding `UTF-16` bawaan CorelDRAW menjadi `UTF-8` bersih agar kompatibel di semua browser, membuat badge vektor `ALPK3 Indonesia` & `ISO 9001/45001`, serta membersihkan *white matte fringe* pada foto tim (`hero-team.png`) tanpa mengubah folder referensi asli `www.freshconsultant.co.id`.

### 3. Verifikasi yang Dilakukan
- **PHP 8.3.16 Syntax Check (`php -l`):** Seluruh 27 file `.php` di dalam tema lolos pemeriksaan sintaks (`0 errors`).
- **Uji Render & Responsivitas (Playwright):** Diuji pada viewport Desktop (`1280×800`), Tablet (`768×1024`), dan Mobile (`375×812`) untuk halaman Katalog, Detail, Pendaftaran, dan 404 (`0` *horizontal overflow*, `0` gambar rusak, `0` error JavaScript).
- **Uji Interaksi:** Memverifikasi pencarian & filter katalog, paginasi, perpindahan tab & akordion detail, validasi inline form sidebar dan wizard 3 langkah, penyimpanan `localStorage`, serta kemunculan toast notifikasi sukses/gagal.
