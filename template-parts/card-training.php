<?php
/**
 * Reusable Horizontal Training Card Component (Mockup 1 & 2 match).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$training = $args['training'] ?? [];
$index    = (int) ($args['index'] ?? 0);
if (empty($training)) {
    return;
}

$delay      = ($index % 6) * 55;
$mode_label = $training['metode_label'] ?? 'Online';
$is_offline = strtolower($mode_label) === 'offline';
?>
<a class="fc-card" href="<?php echo esc_url($training['url']); ?>" data-fc-animate="up" data-fc-delay="<?php echo esc_attr((string) $delay); ?>">
  <div class="fc-card-thumb">
    <img src="<?php echo esc_url($training['thumbnail_url']); ?>" alt="<?php echo esc_attr($training['short_title']); ?>" width="106" height="98" loading="lazy">
    <span class="fc-badge-mode<?php echo $is_offline ? ' is-offline' : ''; ?>"><?php echo esc_html($mode_label); ?></span>
  </div>
  <div class="fc-card-body">
    <h3 class="fc-card-title"><?php echo esc_html($training['short_title']); ?></h3>
    <div class="fc-card-meta-line">
      <span><?php echo esc_html($training['kategori_label'] . '  |  ' . $training['lokasi_label']); ?></span>
    </div>
    <div class="fc-card-meta-line">
      <?php echo fc_icon_svg('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <span><?php echo esc_html($training['date_label']); ?></span>
    </div>
  </div>
</a>
