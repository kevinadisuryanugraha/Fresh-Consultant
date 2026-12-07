<?php
/**
 * 404 Error Template.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="main-content" class="fc-main fc-404">
  <div class="fc-container">
    <div class="fc-404-code">404</div>
    <h1>Halaman Tidak Ditemukan</h1>
    <p>Maaf, program pelatihan atau halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
    <a class="fc-btn fc-btn-primary" href="<?php echo esc_url(fc_get_page_url('pelatihan')); ?>">
      <?php esc_html_e('Kembali ke Katalog Pelatihan', 'fresh-consultant'); ?>
    </a>
  </div>
</main>
<?php
get_footer();
