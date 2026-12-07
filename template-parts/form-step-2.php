<?php
/**
 * Registration Wizard Step 2: Data Kontak & Jadwal.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;
?>
<div class="fc-wizard-step" data-step="2">
  <h2 class="fc-step-section-title">Data Kontak &amp; Jadwal</h2>

  <div class="fc-form-row-2">
    <div class="fc-field">
      <label class="fc-label" for="wiz-nama">Nama Lengkap<span class="fc-required">*</span></label>
      <input id="wiz-nama" class="fc-input" type="text" name="nama_lengkap" autocomplete="name" placeholder="Masukan nama lengkap" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="wiz-email">Email<span class="fc-required">*</span></label>
      <input id="wiz-email" class="fc-input" type="email" name="email" autocomplete="email" placeholder="Masukan email perusahaan/pribadi" required>
      <span class="fc-error-msg"></span>
    </div>
  </div>

  <div class="fc-form-row-2">
    <div class="fc-field">
      <label class="fc-label" for="wiz-hp">No. HP / WhatsApp<span class="fc-required">*</span></label>
      <input id="wiz-hp" class="fc-input" type="tel" name="no_hp" autocomplete="tel" placeholder="Contoh: 081234567890" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="wiz-kota">Kota Pelatihan<span class="fc-required">*</span></label>
      <input id="wiz-kota" class="fc-input" type="text" name="kota_pelatihan" placeholder="Contoh: Yogyakarta / Online" required>
      <span class="fc-error-msg"></span>
    </div>
  </div>

  <div class="fc-field">
    <label class="fc-label" for="wiz-pesan">Catatan / Kebutuhan Khusus<span class="fc-required">*</span></label>
    <textarea id="wiz-pesan" class="fc-textarea" name="pesan" placeholder="Tuliskan jadwal yang diinginkan atau kebutuhan khusus pelatihan" required></textarea>
    <span class="fc-error-msg"></span>
  </div>

  <div class="fc-wizard-actions">
    <button type="button" class="fc-btn fc-btn-outline" data-wizard-prev>
      <?php echo fc_icon_svg('chevron-left'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <span>Kembali</span>
    </button>
    <button type="button" class="fc-btn fc-btn-primary" data-wizard-next>
      <span>Selanjutnya</span>
      <?php echo fc_icon_svg('chevron-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </button>
  </div>
</div>
