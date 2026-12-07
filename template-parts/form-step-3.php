<?php
/**
 * Registration Wizard Step 3: Konfirmasi & Kirim.
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;
?>
<div class="fc-wizard-step" data-step="3">
  <h2 class="fc-step-section-title">Konfirmasi Data Pendaftaran</h2>

  <div class="fc-review-box">
    <div class="fc-review-item">
      <small>Judul Pelatihan</small>
      <strong id="fc-review-judul">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Jumlah Peserta</small>
      <strong id="fc-review-jumlah">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Nama Perusahaan</small>
      <strong id="fc-review-perusahaan">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Nama Lengkap</small>
      <strong id="fc-review-nama">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Email</small>
      <strong id="fc-review-email">-</strong>
    </div>
    <div class="fc-review-item">
      <small>No. HP / WhatsApp</small>
      <strong id="fc-review-hp">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Kota Pelatihan</small>
      <strong id="fc-review-kota">-</strong>
    </div>
    <div class="fc-review-item">
      <small>Catatan</small>
      <strong id="fc-review-pesan">-</strong>
    </div>
  </div>

  <div class="fc-wizard-actions">
    <button type="button" class="fc-btn fc-btn-outline" data-wizard-prev>
      <?php echo fc_icon_svg('chevron-left'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
      <span>Kembali</span>
    </button>
    <button type="submit" class="fc-btn fc-btn-primary">
      <span>Kirim Pendaftaran</span>
    </button>
  </div>
</div>
