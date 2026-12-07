<?php
/**
 * Template Name: Pendaftaran Pelatihan
 * Multi-Step Training Registration Wizard Page (Matches Mockup 3).
 *
 * @package FreshConsultant
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="main-content" class="fc-main fc-reg-page">
  <div class="fc-container">
    <section class="fc-wizard-card" aria-label="<?php esc_attr_e('Formulir Pendaftaran Pelatihan', 'fresh-consultant'); ?>">
      <div class="fc-wizard-aside">
        <div class="fc-wizard-aside-copy">
          <h1>Pendaftaran<br>Pelatihan</h1>
          <p>Lengkapi data secara bertahap</p>
        </div>

        <div class="fc-wizard-illustration">
          <img src="<?php echo esc_url(fc_asset_url('images/brand/hero-team.png')); ?>" alt="<?php esc_attr_e('Tim Instruktur Fresh Consultant', 'fresh-consultant'); ?>">
        </div>
      </div>

      <div class="fc-wizard-main">
        <h2 class="fc-wizard-title">Daftarkan kebutuhan pelatihan Anda</h2>

        <div class="fc-progress-segments" aria-hidden="true">
          <div class="fc-progress-seg is-active"></div>
          <div class="fc-progress-seg"></div>
          <div class="fc-progress-seg"></div>
        </div>

        <div class="fc-progress-meta">
          <span id="fc-step-counter">Langkah 1 dari 3</span>
          <span id="fc-step-label">Kebutuhan Pelatihan</span>
        </div>

        <form id="fc-wizard-form" novalidate>
          <?php get_template_part('template-parts/form-step-1'); ?>
          <?php get_template_part('template-parts/form-step-2'); ?>
          <?php get_template_part('template-parts/form-step-3'); ?>
        </form>
      </div>
    </section>
  </div>
</main>
<?php
get_footer();
