<?php
/**
 * Global Header Template.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$nav_items    = fc_get_primary_nav_items();
$catalog_url  = fc_get_page_url('pelatihan');
$register_url = fc_get_page_url('pendaftaran');
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="fc-skip-link" href="#main-content"><?php esc_html_e('Lewati ke konten utama', 'fresh-consultant'); ?></a>

<header id="site-header" class="fc-header">
  <div class="fc-container fc-header-inner">
    <a class="fc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
      <img class="fc-logo-white" src="<?php echo esc_url(fc_asset_url('images/brand/logo-white.svg')); ?>" alt="Fresh Consultant" width="142" height="40">
      <img class="fc-logo-dark" src="<?php echo esc_url(fc_asset_url('images/brand/logo-color.svg')); ?>" alt="Fresh Consultant" width="142" height="40">
    </a>

    <nav class="fc-nav" aria-label="<?php esc_attr_e('Navigasi Utama', 'fresh-consultant'); ?>">
      <?php if (function_exists('has_nav_menu') && has_nav_menu('primary')) : ?>
        <?php
        wp_nav_menu([
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'fc-wp-nav-list',
            'depth'          => 2,
        ]);
        ?>
      <?php else : ?>
        <?php foreach ($nav_items as $item) : ?>
          <div class="fc-nav-item">
            <a class="fc-nav-link<?php echo !empty($item['active']) ? ' is-active' : ''; ?>" href="<?php echo esc_url($item['url']); ?>">
              <span><?php echo esc_html($item['label']); ?></span>
              <?php if (!empty($item['children'])) : ?>
                <?php echo fc_icon_svg('chevron-down'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
              <?php endif; ?>
            </a>
            <?php if (!empty($item['children'])) : ?>
              <div class="fc-nav-dropdown" role="menu">
                <?php foreach ($item['children'] as $child) : ?>
                  <a href="<?php echo esc_url($child['url']); ?>" role="menuitem"><?php echo esc_html($child['label']); ?></a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </nav>

    <div class="fc-header-actions">
      <button type="button" id="fc-header-search-toggle" class="fc-icon-btn" aria-label="<?php esc_attr_e('Cari pelatihan', 'fresh-consultant'); ?>" aria-expanded="false" aria-controls="fc-header-search-bar">
        <?php echo fc_icon_svg('search'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      </button>

      <a class="fc-btn fc-btn-primary fc-header-cta" href="<?php echo esc_url($register_url); ?>">
        <?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?>
      </a>

      <button type="button" id="fc-mobile-open" class="fc-icon-btn fc-burger" aria-label="<?php esc_attr_e('Buka menu navigasi', 'fresh-consultant'); ?>" aria-controls="fc-mobile-drawer">
        <?php echo fc_icon_svg('menu'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      </button>
    </div>
  </div>
</header>

<div id="fc-header-search-bar" class="fc-header-search-bar">
  <div class="fc-container">
    <form class="fc-header-search-form" action="<?php echo esc_url($catalog_url); ?>" method="get">
      <label class="fc-sr-only" for="fc-header-search-input"><?php esc_html_e('Cari pelatihan', 'fresh-consultant'); ?></label>
      <input id="fc-header-search-input" type="search" name="q" placeholder="<?php esc_attr_e('Cari pelatihan atau kompetensi (contoh: K3 Umum, TKBT, BNSP)...', 'fresh-consultant'); ?>">
      <button type="submit" class="fc-btn fc-btn-primary"><?php esc_html_e('Cari', 'fresh-consultant'); ?></button>
    </form>
  </div>
</div>

<div id="fc-mobile-drawer" class="fc-mobile-drawer" aria-hidden="true">
  <div class="fc-mobile-panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('Menu Navigasi', 'fresh-consultant'); ?>">
    <div class="fc-mobile-head">
      <img src="<?php echo esc_url(fc_asset_url('images/brand/logo-color.svg')); ?>" alt="Fresh Consultant">
      <button type="button" id="fc-mobile-close" class="fc-icon-btn" style="border-color: var(--fc-border); color: var(--fc-ink-900);" aria-label="<?php esc_attr_e('Tutup menu', 'fresh-consultant'); ?>">
        <?php echo fc_icon_svg('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      </button>
    </div>
    <nav class="fc-mobile-links" aria-label="<?php esc_attr_e('Navigasi Mobile', 'fresh-consultant'); ?>">
      <?php foreach ($nav_items as $item) : ?>
        <a class="<?php echo !empty($item['active']) ? 'is-active' : ''; ?>" href="<?php echo esc_url($item['url']); ?>">
          <?php echo esc_html($item['label']); ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <a class="fc-btn fc-btn-primary fc-btn-full" href="<?php echo esc_url($register_url); ?>">
      <?php esc_html_e('Hubungi Kami', 'fresh-consultant'); ?>
    </a>
  </div>
</div>
