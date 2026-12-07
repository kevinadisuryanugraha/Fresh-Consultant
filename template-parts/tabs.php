<?php
/**
 * Training Detail Tabs Bar (Matches Mockup 2: Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$tabs = [
    'overview'    => 'Overview',
    'kurikulum'   => 'Kurikulum',
    'persyaratan' => 'Persyaratan',
    'fasilitas'   => 'Fasilitas',
    'method'      => 'Training Method',
    'jadwal'      => 'Jadwal',
];
?>
<div class="fc-tabs-bar">
  <div class="fc-container">
    <nav class="fc-tabs-nav" role="tablist" aria-label="<?php esc_attr_e('Navigasi detail pelatihan', 'fresh-consultant'); ?>">
      <?php $first = true; foreach ($tabs as $key => $label) : ?>
        <button type="button" class="fc-tab-btn<?php echo $first ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr($key); ?>">
          <?php echo esc_html($label); ?>
        </button>
      <?php $first = false; endforeach; ?>
    </nav>
  </div>
</div>
