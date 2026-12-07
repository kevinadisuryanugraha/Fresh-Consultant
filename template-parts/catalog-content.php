<?php
/**
 * Shared Training Catalog View (Hero + Search/Filter + Sertifikasi & Non Sertifikasi Grids).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$q            = isset($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';
$kategori     = isset($_GET['kategori']) ? sanitize_text_field(wp_unslash($_GET['kategori'])) : '';
$metode       = isset($_GET['metode']) ? sanitize_text_field(wp_unslash($_GET['metode'])) : '';
$sertifikat   = isset($_GET['sertifikat']) ? sanitize_text_field(wp_unslash($_GET['sertifikat'])) : '';
$lokasi       = isset($_GET['lokasi']) ? sanitize_text_field(wp_unslash($_GET['lokasi'])) : '';
$urutan       = isset($_GET['urutan']) ? sanitize_text_field(wp_unslash($_GET['urutan'])) : 'terbaru';
$page_cert    = isset($_GET['page_cert']) ? max(1, absint($_GET['page_cert'])) : 1;
$page_noncert = isset($_GET['page_noncert']) ? max(1, absint($_GET['page_noncert'])) : 1;

$filter_groups = fc_get_filter_options();
$base_args = [
    'q'        => $q,
    'kategori' => $kategori,
    'metode'   => $metode,
    'lokasi'   => $lokasi,
    'urutan'   => $urutan,
    'per_page' => 12,
];

$show_cert    = ($sertifikat === '' || $sertifikat === 'sertifikasi');
$show_noncert = ($sertifikat === '' || $sertifikat === 'non-sertifikasi');

$cert_data = $show_cert
    ? fc_query_trainings(array_merge($base_args, ['sertifikasi' => 'sertifikasi', 'paged' => $page_cert]))
    : ['items' => [], 'total' => 0, 'total_pages' => 1, 'paged' => 1];

$noncert_data = $show_noncert
    ? fc_query_trainings(array_merge($base_args, ['sertifikasi' => 'non-sertifikasi', 'paged' => $page_noncert]))
    : ['items' => [], 'total' => 0, 'total_pages' => 1, 'paged' => 1];
?>
<main id="main-content" class="fc-main">
  <section id="tentang-kami" class="fc-hero">
    <img class="fc-hero-bg" src="<?php echo esc_url(fc_asset_url('images/brand/hero-catalog.jpg')); ?>" alt="<?php esc_attr_e('Program Pelatihan Fresh Consultant', 'fresh-consultant'); ?>">
    <div class="fc-hero-overlay" aria-hidden="true"></div>
    <div class="fc-container">
      <div class="fc-hero-content" data-fc-animate="left">
        <span class="fc-hero-eyebrow">Program Pelatihan</span>
        <h1 class="fc-hero-title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
      </div>
    </div>
  </section>

  <section class="fc-catalog-toolbar" aria-label="<?php esc_attr_e('Pencarian dan Filter Pelatihan', 'fresh-consultant'); ?>">
    <div class="fc-container">
      <form id="fc-catalog-filter-form" action="<?php echo esc_url(fc_get_page_url('pelatihan')); ?>" method="get">
        <div class="fc-search-row">
          <div class="fc-search-input-wrap">
            <?php echo fc_icon_svg('search'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <label class="fc-sr-only" for="fc-filter-q"><?php esc_html_e('Cari pelatihan atau kompetensi', 'fresh-consultant'); ?></label>
            <input id="fc-filter-q" class="fc-search-input" type="search" name="q" value="<?php echo esc_attr($q); ?>" placeholder="Cari pelatihan atau kompetensi...">
          </div>
          <button type="submit" class="fc-btn fc-btn-primary fc-search-submit">Cari Pelatihan</button>
        </div>

        <div class="fc-filter-row">
          <?php
          $current_vals = [
              'kategori'   => $kategori,
              'metode'     => $metode,
              'sertifikat' => $sertifikat,
              'lokasi'     => $lokasi,
              'urutan'     => $urutan,
          ];
          foreach ($filter_groups as $key => $cfg) :
              $selected = $current_vals[$key] ?? '';
              ?>
            <div class="fc-filter-select-wrap">
              <label class="fc-sr-only" for="fc-filter-<?php echo esc_attr($key); ?>"><?php echo esc_html($cfg['label']); ?></label>
              <select id="fc-filter-<?php echo esc_attr($key); ?>" class="fc-filter-select" name="<?php echo esc_attr($key); ?>">
                <option value="<?php echo $key === 'urutan' ? 'terbaru' : ''; ?>"><?php echo esc_html($cfg['label']); ?></option>
                <?php foreach ($cfg['options'] as $opt_val => $opt_label) : ?>
                  <option value="<?php echo esc_attr($opt_val); ?>" <?php selected($selected, $opt_val); ?>>
                    <?php echo esc_html($opt_label); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php echo fc_icon_svg('chevron-down'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
          <?php endforeach; ?>

          <button type="button" id="fc-filter-reset" class="fc-filter-reset">Reset Filter</button>
        </div>

        <p id="fc-filter-status" class="fc-filter-status" aria-live="polite">
          <?php
          if ($q || $kategori || $metode || $sertifikat || $lokasi) {
              printf(
                  esc_html__('Menampilkan %d program pelatihan sesuai filter', 'fresh-consultant'),
                  (int) $cert_data['total'] + (int) $noncert_data['total']
              );
          }
          ?>
        </p>
      </form>
    </div>
  </section>

  <section id="sertifikasi" class="fc-catalog-section" <?php echo !$show_cert ? 'style="display:none;"' : ''; ?>>
    <div class="fc-container">
      <div class="fc-catalog-section-head">
        <h2 class="fc-section-heading" data-fc-animate="left">Sertifikasi</h2>
      </div>

      <div id="fc-grid-cert" class="fc-grid-cards">
        <?php
        if (!empty($cert_data['items'])) {
            foreach ($cert_data['items'] as $idx => $training) {
                get_template_part('template-parts/card-training', null, [
                    'training' => $training,
                    'index'    => $idx,
                ]);
            }
        } else {
            echo '<div class="fc-empty-state"><p>Tidak ada program sertifikasi yang sesuai.</p></div>';
        }
        ?>
      </div>

      <div id="fc-pagination-cert">
        <?php
        get_template_part('template-parts/pagination', null, [
            'paged'       => $cert_data['paged'],
            'total_pages' => $cert_data['total_pages'],
            'section_key' => 'cert',
        ]);
        ?>
      </div>
    </div>
  </section>

  <section id="non-sertifikasi" class="fc-catalog-section fc-catalog-section-tinted" <?php echo !$show_noncert ? 'style="display:none;"' : ''; ?>>
    <div class="fc-container">
      <div class="fc-catalog-section-head">
        <h2 class="fc-section-heading" data-fc-animate="left">Non Sertifikasi</h2>
      </div>

      <div id="fc-grid-noncert" class="fc-grid-cards">
        <?php
        if (!empty($noncert_data['items'])) {
            foreach ($noncert_data['items'] as $idx => $training) {
                get_template_part('template-parts/card-training', null, [
                    'training' => $training,
                    'index'    => $idx,
                ]);
            }
        } else {
            echo '<div class="fc-empty-state"><p>Tidak ada program non sertifikasi yang sesuai.</p></div>';
        }
        ?>
      </div>

      <div id="fc-pagination-noncert">
        <?php
        get_template_part('template-parts/pagination', null, [
            'paged'       => $noncert_data['paged'],
            'total_pages' => $noncert_data['total_pages'],
            'section_key' => 'noncert',
        ]);
        ?>
      </div>
    </div>
  </section>
</main>
