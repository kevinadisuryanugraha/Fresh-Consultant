<?php
/**
 * Training Curriculum Accordion Component.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$modules = $args['modules'] ?? [];
if (empty($modules)) {
    return;
}
?>
<div class="fc-accordion">
  <?php foreach ($modules as $idx => $group) :
      $is_open = true; // Matches Mockup 2 where Kelompok Dasar, Inti, and Penunjang are clearly expanded by default
      $panel_id = 'fc-acc-panel-' . $idx;
      ?>
    <div class="fc-accordion-item<?php echo $is_open ? ' is-open' : ''; ?>">
      <button type="button" class="fc-accordion-trigger" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr($panel_id); ?>">
        <span><?php echo esc_html($group['group'] ?? 'Kelompok Materi'); ?></span>
        <?php echo fc_icon_svg('chevron-down'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      </button>
      <div id="<?php echo esc_attr($panel_id); ?>" class="fc-accordion-panel">
        <div class="fc-accordion-inner">
          <ul class="fc-accordion-list">
            <?php foreach (($group['items'] ?? []) as $item_text) : ?>
              <li class="fc-list-row">
                <?php echo fc_icon_svg('file-text'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span><?php echo esc_html($item_text); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
