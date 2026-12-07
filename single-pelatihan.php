<?php
/**
 * Single Training Detail Template (Matches Mockup 2).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();

$current_post = get_queried_object();
$fallback_slug = isset($_GET['slug']) ? sanitize_title(wp_unslash($_GET['slug'])) : '';
$training = fc_get_current_training($current_post instanceof WP_Post ? $current_post : null, $fallback_slug);

$related_query = fc_query_trainings([
    'sertifikasi' => $training['sertifikasi'] ?? 'sertifikasi',
    'per_page'    => 4,
]);
$related_items = array_values(array_filter(
    $related_query['items'] ?? [],
    static fn(array $item): bool => $item['slug'] !== ($training['slug'] ?? '')
));
$related_items = array_slice($related_items, 0, 3);
?>
<main id="main-content" class="fc-main">
  <section class="fc-detail-hero">
    <div class="fc-container fc-detail-hero-grid">
      <div data-fc-animate="left">
        <h1 class="fc-detail-title"><?php echo esc_html($training['title']); ?></h1>

        <div class="fc-detail-cert-pill">
          <?php echo fc_icon_svg('shield-check'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          <span><?php echo esc_html($training['certificate_badge']); ?></span>
        </div>

        <div>
          <a class="fc-btn fc-btn-primary" href="#fc-sidebar-card">
            <?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?>
          </a>
        </div>
      </div>

      <div class="fc-detail-hero-media" data-fc-animate="right">
        <img src="<?php echo esc_url($training['thumbnail_url']); ?>" alt="<?php echo esc_attr($training['title']); ?>">
      </div>
    </div>
  </section>

  <section class="fc-detail-meta-strip" aria-label="<?php esc_attr_e('Ringkasan Pelaksanaan', 'fresh-consultant'); ?>">
    <div class="fc-container fc-detail-meta-grid">
      <div class="fc-detail-meta-item">
        <?php echo fc_icon_svg('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <span><?php echo esc_html($training['detail_date_label']); ?></span>
      </div>
      <div class="fc-detail-meta-item">
        <?php echo fc_icon_svg('status-online'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <span><?php echo esc_html($training['status_label']); ?></span>
      </div>
      <div class="fc-detail-meta-item">
        <?php echo fc_icon_svg('map-pin'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <span><?php echo esc_html($training['lokasi_label']); ?></span>
      </div>
    </div>
  </section>

  <?php get_template_part('template-parts/tabs'); ?>

  <section class="fc-container fc-detail-layout">
    <div class="fc-detail-main">
      <article class="fc-detail-block" data-tab-section="overview">
        <h2 class="fc-detail-block-title">Tentang Pelatihan</h2>
        <p class="fc-detail-prose"><?php echo esc_html($training['description']); ?></p>
      </article>

      <article class="fc-detail-block" data-tab-section="kurikulum">
        <h2 class="fc-detail-block-title">Modul yang Dipelajari</h2>
        <?php get_template_part('template-parts/accordion', null, ['modules' => $training['modules']]); ?>
      </article>

      <article class="fc-detail-block" data-tab-section="persyaratan">
        <h2 class="fc-detail-block-title">Persyaratan Peserta</h2>
        <ul class="fc-detail-list">
          <?php foreach ($training['requirements'] as $req) : ?>
            <li class="fc-list-row">
              <?php echo fc_icon_svg('file-text'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <span><?php echo esc_html($req); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="fc-detail-block" data-tab-section="fasilitas">
        <h2 class="fc-detail-block-title">Fasilitas</h2>
        <ul class="fc-detail-list">
          <?php foreach ($training['facilities'] as $fac) : ?>
            <li class="fc-list-row">
              <?php echo fc_icon_svg('check-circle'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <span><?php echo esc_html($fac); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="fc-detail-block" data-tab-section="method">
        <h2 class="fc-detail-block-title">Training Method</h2>
        <ul class="fc-detail-list">
          <?php foreach ($training['methods'] as $method) : ?>
            <li class="fc-list-row">
              <?php echo fc_icon_svg('check-circle'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <span><?php echo esc_html($method); ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </article>

      <article class="fc-detail-block" data-tab-section="jadwal">
        <h2 class="fc-detail-block-title">Jadwal Pelatihan Tersedia</h2>
        <div class="fc-table-wrap">
          <table class="fc-table">
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Tempat</th>
                <th>Kota</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($training['schedules'] as $row) : ?>
                <tr>
                  <td><?php echo esc_html($row['tanggal'] ?? '-'); ?></td>
                  <td><?php echo esc_html($row['tempat'] ?? '-'); ?></td>
                  <td><?php echo esc_html($row['kota'] ?? '-'); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </article>
    </div>

    <?php get_template_part('template-parts/sidebar-registration', null, ['training_title' => $training['title']]); ?>
  </section>

  <?php if (!empty($related_items)) : ?>
    <section class="fc-related-section" aria-label="<?php esc_attr_e('Pelatihan terkait', 'fresh-consultant'); ?>">
      <div class="fc-container">
        <h2 class="fc-section-heading">Pelatihan yang Mungkin Anda Butuhkan</h2>
        <div class="fc-grid-cards">
          <?php foreach ($related_items as $idx => $rel) : ?>
            <?php get_template_part('template-parts/card-training', null, ['training' => $rel, 'index' => $idx]); ?>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>
</main>
<?php
get_footer();
