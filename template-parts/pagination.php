<?php
/**
 * Reusable Circular Pagination Component.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$paged       = max(1, (int) ($args['paged'] ?? 1));
$total_pages = max(1, (int) ($args['total_pages'] ?? 1));
$section_key = (string) ($args['section_key'] ?? 'cert');
?>
<nav class="fc-pagination" aria-label="<?php esc_attr_e('Navigasi halaman pelatihan', 'fresh-consultant'); ?>">
  <button type="button" class="fc-page-btn is-arrow" data-section="<?php echo esc_attr($section_key); ?>" data-page="<?php echo esc_attr((string) max(1, $paged - 1)); ?>" <?php disabled($paged <= 1); ?> aria-label="<?php esc_attr_e('Halaman sebelumnya', 'fresh-consultant'); ?>">
    <?php echo fc_icon_svg('chevron-left'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </button>

  <?php for ($p = 1; $p <= $total_pages; $p++) : ?>
    <button type="button" class="fc-page-btn<?php echo $p === $paged ? ' is-active' : ''; ?>" data-section="<?php echo esc_attr($section_key); ?>" data-page="<?php echo esc_attr((string) $p); ?>" <?php echo $p === $paged ? 'aria-current="page"' : ''; ?>>
      <?php echo esc_html((string) $p); ?>
    </button>
  <?php endfor; ?>

  <button type="button" class="fc-page-btn is-arrow" data-section="<?php echo esc_attr($section_key); ?>" data-page="<?php echo esc_attr((string) min($total_pages, $paged + 1)); ?>" <?php disabled($paged >= $total_pages); ?> aria-label="<?php esc_attr_e('Halaman berikutnya', 'fresh-consultant'); ?>">
    <?php echo fc_icon_svg('chevron-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
  </button>
</nav>
