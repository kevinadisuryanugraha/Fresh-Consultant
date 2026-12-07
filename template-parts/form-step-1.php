<?php
/**
 * Registration Wizard Step 1: Informasi Pelatihan (Matches Mockup 3).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;
?>
<div class="fc-wizard-step is-active" data-step="1">
  <h2 class="fc-step-section-title">Informasi Pelatihan</h2>

  <div class="fc-form-row-2">
    <div class="fc-field">
      <label class="fc-label" for="wiz-judul">Judul Pelatihan</label>
      <input id="wiz-judul" class="fc-input" type="text" name="judul_pelatihan" placeholder="Masukan judul pelatihan" required>
      <span class="fc-error-msg"></span>
    </div>

    <div class="fc-field">
      <label class="fc-label" for="wiz-jumlah">Jumlah Peserta</label>
      <input id="wiz-jumlah" class="fc-input" type="number" min="1" name="jumlah_peserta" placeholder="Contoh : 10 Peserta" required>
      <span class="fc-error-msg"></span>
    </div>
  </div>

  <div class="fc-field">
    <label class="fc-label" for="wiz-perusahaan">Nama Perusahaan<span class="fc-required">*</span></label>
    <input id="wiz-perusahaan" class="fc-input" type="text" name="nama_perusahaan" placeholder="Masukan nama perusahaan" required>
    <span class="fc-error-msg"></span>
  </div>

  <div class="fc-wizard-actions is-first-step">
    <button type="button" class="fc-btn fc-btn-primary" data-wizard-next>
      <span>Selanjutnya</span>
      <?php echo fc_icon_svg('chevron-right'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </button>
  </div>
</div>
