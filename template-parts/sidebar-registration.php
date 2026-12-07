<?php
/**
 * Sticky Detail Page Sidebar Registration Card (Matches Mockup 2).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

$training_title = (string) ($args['training_title'] ?? '');
?>
<aside id="fc-sidebar-card" class="fc-sidebar-card" data-fc-animate="right">
  <form id="fc-sidebar-registration-form" class="fc-sidebar-form" novalidate>
    <input type="hidden" name="judul_pelatihan" value="<?php echo esc_attr($training_title); ?>">
    <input type="hidden" name="jumlah_peserta" value="1">

    <div class="fc-field">
      <label class="fc-label" for="sb-nama">Nama Lengkap<span class="fc-required">*</span></label>
      <input id="sb-nama" class="fc-input" type="text" name="nama_lengkap" autocomplete="name" placeholder="Masukan nama lengkap" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="sb-perusahaan">Nama Perusahaan<span class="fc-required">*</span></label>
      <input id="sb-perusahaan" class="fc-input" type="text" name="nama_perusahaan" autocomplete="organization" placeholder="Masukan nama perusahaan" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="sb-email">Email<span class="fc-required">*</span></label>
      <input id="sb-email" class="fc-input" type="email" name="email" autocomplete="email" placeholder="Masukan email" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="sb-hp">No Hp<span class="fc-required">*</span></label>
      <input id="sb-hp" class="fc-input" type="tel" name="no_hp" autocomplete="tel" placeholder="Masukan nomor HP Anda" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="sb-kota">Kota Pelatihan<span class="fc-required">*</span></label>
      <input id="sb-kota" class="fc-input" type="text" name="kota_pelatihan" placeholder="Masukan kota pilihan" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="sb-pesan">Pesan<span class="fc-required">*</span></label>
      <textarea id="sb-pesan" class="fc-textarea" name="pesan" placeholder="Masukan pesan" required></textarea>
      <span class="fc-error-msg"></span>
    </div>

    <button type="submit" class="fc-btn fc-btn-primary fc-btn-full">
      <?php esc_html_e('Daftar Pelatihan Sekarang', 'fresh-consultant'); ?>
    </button>
  </form>
</aside>
