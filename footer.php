<?php
/**
 * Global Footer Template.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$catalog_url = fc_get_page_url('pelatihan');
$social_links = [
    ['label' => 'LinkedIn',  'icon' => 'linkedin',  'url' => 'https://www.linkedin.com/company/fresh-consultant/'],
    ['label' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/fresh_consultant'],
    ['label' => 'Facebook',  'icon' => 'facebook',  'url' => 'https://www.facebook.com/fresh.consultant.yogyakarta/'],
    ['label' => 'YouTube',   'icon' => 'youtube',   'url' => 'https://www.youtube.com/@FreshConsultant'],
    ['label' => 'TikTok',    'icon' => 'tiktok',    'url' => 'https://www.tiktok.com/@fresh_consultant'],
];
?>
<footer id="site-footer" class="fc-footer">
  <div class="fc-container">
    <div class="fc-footer-grid">
      <div>
        <img class="fc-footer-logo" src="<?php echo esc_url(fc_asset_url('images/brand/logo-white.svg')); ?>" alt="Fresh Consultant" width="150" height="44">
        <p class="fc-footer-company">PT FRESH GALANG MANDIRI</p>
        <p class="fc-footer-address">
          No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
        </p>

        <hr class="fc-footer-divider">

        <div class="fc-footer-badges">
          <div class="fc-footer-badge-group">
            <span>Terdaftar di</span>
            <div class="fc-badge-row">
              <img class="fc-badge-alpk3" src="<?php echo esc_url(fc_asset_url('images/brand/alpk3-indonesia.svg')); ?>" alt="ALPK3 Indonesia" width="130" height="40">
            </div>
          </div>
          <div class="fc-footer-badge-group">
            <span>Tersertifikasi</span>
            <div class="fc-badge-row">
              <img class="fc-badge-iso" src="<?php echo esc_url(fc_asset_url('images/brand/iso-9001.svg')); ?>" alt="ISO 9001:2015" width="42" height="42">
              <img class="fc-badge-iso" src="<?php echo esc_url(fc_asset_url('images/brand/iso-45001.svg')); ?>" alt="ISO 45001:2018" width="42" height="42">
            </div>
          </div>
        </div>
      </div>

      <div>
        <h2 class="fc-footer-title">Navigasi</h2>
        <?php if (function_exists('has_nav_menu') && has_nav_menu('footer')) : ?>
          <?php
          wp_nav_menu([
              'theme_location' => 'footer',
              'container'      => false,
              'menu_class'     => 'fc-footer-links',
              'depth'          => 1,
          ]);
          ?>
        <?php else : ?>
          <ul class="fc-footer-links">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a></li>
            <li><a href="<?php echo esc_url($catalog_url . '#tentang-kami'); ?>">Tentang Kami</a></li>
            <li><a href="<?php echo esc_url(fc_get_page_url('pendaftaran')); ?>">Kontak</a></li>
            <li><a href="<?php echo esc_url($catalog_url . '#non-sertifikasi'); ?>">Artikel</a></li>
            <li><a href="<?php echo esc_url($catalog_url . '#sertifikasi'); ?>">Aktivitas</a></li>
          </ul>
        <?php endif; ?>
      </div>

      <div>
        <h2 class="fc-footer-title">Butuh bantuan?</h2>
        <div class="fc-footer-contact-list">
          <div class="fc-footer-contact-item">
            <span class="fc-footer-contact-icon">
              <?php echo fc_icon_svg('phone'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </span>
            <div>
              <small>Kontak</small>
              <a href="tel:+622744221986">(0274) 422-1986</a>
            </div>
          </div>
          <div class="fc-footer-contact-item">
            <span class="fc-footer-contact-icon">
              <?php echo fc_icon_svg('mail'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </span>
            <div>
              <small>Email</small>
              <a href="mailto:fresh_consultant@yahoo.com">fresh_consultant@yahoo.com</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="fc-footer-bottom">
      <p class="fc-footer-copy">Copyright <?php echo esc_html(gmdate('Y')); ?>. PT FRESH GALANG MANDIRI</p>
      <div class="fc-social-list" aria-label="<?php esc_attr_e('Media Sosial', 'fresh-consultant'); ?>">
        <?php foreach ($social_links as $soc) : ?>
          <a class="fc-social-link" href="<?php echo esc_url($soc['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr($soc['label']); ?>">
            <?php echo fc_icon_svg($soc['icon']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</footer>

<?php get_template_part('template-parts/toast-container'); ?>
<?php wp_footer(); ?>
</body>
</html>
