(function () {
  'use strict';

  var DRAFT_KEY = 'fc_wizard_draft_v1';

  var rules = {
    judul_pelatihan: function (val) {
      return val.trim().length >= 3 ? '' : 'Judul pelatihan wajib diisi (minimal 3 karakter).';
    },
    jumlah_peserta: function (val) {
      var n = parseInt(val, 10);
      return (!isNaN(n) && n >= 1) ? '' : 'Jumlah peserta minimal 1 orang.';
    },
    nama_perusahaan: function (val) {
      return val.trim().length >= 2 ? '' : 'Nama perusahaan wajib diisi.';
    },
    nama_lengkap: function (val) {
      return val.trim().length >= 2 ? '' : 'Nama lengkap wajib diisi.';
    },
    email: function (val) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()) ? '' : 'Format email tidak valid.';
    },
    no_hp: function (val) {
      var digits = val.replace(/\D+/g, '');
      return digits.length >= 9 ? '' : 'Nomor HP tidak valid (minimal 9 digit).';
    },
    kota_pelatihan: function (val) {
      return val.trim().length >= 2 ? '' : 'Kota pelatihan wajib diisi.';
    },
    pesan: function (val) {
      return val.trim().length >= 3 ? '' : 'Pesan wajib diisi.';
    }
  };

  function validateInput(input, showSuccess) {
    var field = input.closest('.fc-field');
    if (!field) return true;
    var errEl = field.querySelector('.fc-error-msg');
    var name = input.getAttribute('name') || '';
    var required = input.hasAttribute('required');
    var val = input.value || '';

    var msg = '';
    if (rules[name]) {
      if (required || val.trim() !== '') {
        msg = rules[name](val);
      }
    } else if (required && val.trim() === '') {
      msg = 'Kolom ini wajib diisi.';
    }

    if (msg) {
      field.classList.add('is-error');
      field.classList.remove('is-valid');
      if (errEl) errEl.textContent = msg;
      return false;
    }

    field.classList.remove('is-error');
    if (showSuccess && val.trim() !== '') {
      field.classList.add('is-valid');
    } else {
      field.classList.remove('is-valid');
    }
    if (errEl) errEl.textContent = '';
    return true;
  }

  function attachRealtimeValidation(container) {
    container.querySelectorAll('.fc-input, .fc-textarea').forEach(function (input) {
      var touched = false;
      input.addEventListener('blur', function () {
        touched = true;
        validateInput(input, true);
      });
      input.addEventListener('input', function () {
        if (touched || input.closest('.fc-field.is-error')) {
          validateInput(input, true);
        }
      });
    });
  }

  function validateContainer(container) {
    var inputs = container.querySelectorAll('.fc-input, .fc-textarea');
    var firstInvalid = null;
    inputs.forEach(function (input) {
      var ok = validateInput(input, true);
      if (!ok && !firstInvalid) firstInvalid = input;
    });
    if (firstInvalid) {
      firstInvalid.focus();
      firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return false;
    }
    return true;
  }

  function submitFormData(form, formSource, onSuccess) {
    var submitBtn = form.querySelector('[type="submit"]');
    var originalText = submitBtn ? submitBtn.textContent : '';
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = 'Mengirim...';
    }

    var body = new URLSearchParams();
    body.set('action', 'fc_submit_registration');
    body.set('nonce', (window.fcData && window.fcData.registerNonce) || '');
    body.set('form_source', formSource);
    new FormData(form).forEach(function (val, key) {
      body.set(key, String(val));
    });

    var ajaxUrl = window.fcData && window.fcData.ajaxUrl;
    if (!ajaxUrl) {
      if (window.fcShowToast) {
        window.fcShowToast('success', 'Pendaftaran Berhasil!', 'Data pendaftaran Anda telah tercatat.');
      }
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
      if (onSuccess) onSuccess();
      return;
    }

    fetch(ajaxUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: body.toString()
    })
      .then(function (res) { return res.json(); })
      .then(function (payload) {
        if (payload && payload.success) {
          if (window.fcShowToast) {
            window.fcShowToast('success', payload.data.title || 'Pendaftaran Berhasil!', payload.data.message || '');
          }
          if (onSuccess) onSuccess();
        } else {
          var errMsg = (payload && payload.data && payload.data.message) || 'Mohon periksa kembali isian formulir Anda.';
          if (window.fcShowToast) {
            window.fcShowToast('error', 'Terjadi Kesalahan', errMsg);
          }
        }
      })
      .catch(function () {
        if (window.fcShowToast) {
          window.fcShowToast('error', 'Terjadi Kesalahan', 'Koneksi terganggu. Silakan coba beberapa saat lagi.');
        }
      })
      .finally(function () {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
    // 1. Detail Sidebar Quick Registration Form
    var sidebarForm = document.getElementById('fc-sidebar-registration-form');
    if (sidebarForm) {
      attachRealtimeValidation(sidebarForm);
      sidebarForm.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validateContainer(sidebarForm)) {
          if (window.fcShowToast) {
            window.fcShowToast('error', 'Formulir Belum Lengkap', 'Lengkapi seluruh kolom bertanda bintang (*) dengan benar.');
          }
          return;
        }
        submitFormData(sidebarForm, 'detail-sidebar', function () {
          sidebarForm.reset();
          sidebarForm.querySelectorAll('.fc-field').forEach(function (f) {
            f.classList.remove('is-valid', 'is-error');
          });
        });
      });
    }

    // 2. 3-Step Registration Wizard
    var wizardForm = document.getElementById('fc-wizard-form');
    if (!wizardForm) return;

    attachRealtimeValidation(wizardForm);

    var steps = wizardForm.querySelectorAll('.fc-wizard-step');
    var segs = document.querySelectorAll('.fc-progress-seg');
    var stepCounterEl = document.getElementById('fc-step-counter');
    var stepTitleEl = document.getElementById('fc-step-label');
    var stepLabels = {
      1: 'Kebutuhan Pelatihan',
      2: 'Data Kontak & Jadwal',
      3: 'Konfirmasi Data'
    };

    var currentStep = 1;

    // Prefill from ?pelatihan= or localStorage draft
    try {
      var saved = JSON.parse(localStorage.getItem(DRAFT_KEY) || '{}');
      if (saved && typeof saved === 'object') {
        Object.keys(saved).forEach(function (name) {
          var el = wizardForm.elements.namedItem(name);
          if (el && typeof el.value === 'string' && !el.value) {
            el.value = String(saved[name]);
          }
        });
      }
    } catch (err) {
      // Ignore storage errors
    }

    var params = new URLSearchParams(window.location.search);
    var prefillTraining = params.get('pelatihan');
    if (prefillTraining) {
      var titleInput = wizardForm.querySelector('[name="judul_pelatihan"]');
      if (titleInput) titleInput.value = prefillTraining;
    }

    function saveDraft() {
      try {
        var data = {};
        new FormData(wizardForm).forEach(function (val, key) {
          data[key] = String(val);
        });
        localStorage.setItem(DRAFT_KEY, JSON.stringify(data));
      } catch (err) {
        // Ignore storage errors
      }
    }

    wizardForm.addEventListener('input', saveDraft);

    function populateReview() {
      var map = {
        judul_pelatihan: 'fc-review-judul',
        jumlah_peserta: 'fc-review-jumlah',
        nama_perusahaan: 'fc-review-perusahaan',
        nama_lengkap: 'fc-review-nama',
        email: 'fc-review-email',
        no_hp: 'fc-review-hp',
        kota_pelatihan: 'fc-review-kota',
        pesan: 'fc-review-pesan'
      };
      Object.keys(map).forEach(function (fieldName) {
        var input = wizardForm.querySelector('[name="' + fieldName + '"]');
        var target = document.getElementById(map[fieldName]);
        if (target) {
          var v = input && input.value ? input.value.trim() : '-';
          target.textContent = v || '-';
        }
      });
    }

    function goToStep(stepNum) {
      currentStep = stepNum;
      steps.forEach(function (panel) {
        var s = parseInt(panel.getAttribute('data-step'), 10);
        panel.classList.toggle('is-active', s === currentStep);
      });
      segs.forEach(function (seg, idx) {
        var segStep = idx + 1;
        seg.classList.toggle('is-done', segStep < currentStep);
        seg.classList.toggle('is-active', segStep === currentStep);
      });
      if (stepCounterEl) stepCounterEl.textContent = 'Langkah ' + currentStep + ' dari 3';
      if (stepTitleEl) stepTitleEl.textContent = stepLabels[currentStep] || '';
      if (currentStep === 3) populateReview();
    }

    wizardForm.querySelectorAll('[data-wizard-next]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var activePanel = wizardForm.querySelector('.fc-wizard-step.is-active');
        if (activePanel && !validateContainer(activePanel)) {
          if (window.fcShowToast) {
            window.fcShowToast('error', 'Data Belum Valid', 'Mohon lengkapi kolom wajib sebelum melanjutkan.');
          }
          return;
        }
        saveDraft();
        if (currentStep < 3) goToStep(currentStep + 1);
      });
    });

    wizardForm.querySelectorAll('[data-wizard-prev]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (currentStep > 1) goToStep(currentStep - 1);
      });
    });

    wizardForm.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!validateContainer(wizardForm)) return;
      submitFormData(wizardForm, 'wizard', function () {
        try { localStorage.removeItem(DRAFT_KEY); } catch (err) {}
        wizardForm.reset();
        wizardForm.querySelectorAll('.fc-field').forEach(function (f) {
          f.classList.remove('is-valid', 'is-error');
        });
        goToStep(1);
      });
    });

    goToStep(1);
  });
})();
