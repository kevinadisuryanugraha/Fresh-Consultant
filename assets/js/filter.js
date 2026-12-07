(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('fc-catalog-filter-form');
    if (!form) return;

    var searchInput = document.getElementById('fc-filter-q');
    var selects = form.querySelectorAll('.fc-filter-select');
    var resetBtn = document.getElementById('fc-filter-reset');
    var statusEl = document.getElementById('fc-filter-status');

    var certSection = document.getElementById('sertifikasi');
    var nonCertSection = document.getElementById('non-sertifikasi');
    var certGrid = document.getElementById('fc-grid-cert');
    var nonCertGrid = document.getElementById('fc-grid-noncert');
    var certPagination = document.getElementById('fc-pagination-cert');
    var nonCertPagination = document.getElementById('fc-pagination-noncert');

    var state = {
      q: searchInput ? searchInput.value.trim() : '',
      kategori: (document.getElementById('fc-filter-kategori') || {}).value || '',
      metode: (document.getElementById('fc-filter-metode') || {}).value || '',
      sertifikat: (document.getElementById('fc-filter-sertifikat') || {}).value || '',
      lokasi: (document.getElementById('fc-filter-lokasi') || {}).value || '',
      urutan: (document.getElementById('fc-filter-urutan') || {}).value || 'terbaru',
      page_cert: 1,
      page_noncert: 1
    };

    function hasActiveFilters() {
      return Boolean(state.q || state.kategori || state.metode || state.sertifikat || state.lokasi || (state.urutan && state.urutan !== 'terbaru'));
    }

    function updateResetButton() {
      if (!resetBtn) return;
      resetBtn.classList.toggle('is-visible', hasActiveFilters());
    }

    function syncUrl() {
      if (!window.history || !window.history.replaceState) return;
      var params = new URLSearchParams();
      if (state.q) params.set('q', state.q);
      if (state.kategori) params.set('kategori', state.kategori);
      if (state.metode) params.set('metode', state.metode);
      if (state.sertifikat) params.set('sertifikat', state.sertifikat);
      if (state.lokasi) params.set('lokasi', state.lokasi);
      if (state.urutan && state.urutan !== 'terbaru') params.set('urutan', state.urutan);
      if (state.page_cert > 1) params.set('page_cert', String(state.page_cert));
      if (state.page_noncert > 1) params.set('page_noncert', String(state.page_noncert));
      var qs = params.toString();
      var nextUrl = window.location.pathname + (qs ? '?' + qs : '') + window.location.hash;
      window.history.replaceState(null, '', nextUrl);
    }

    function applyFilterRequest(scrollTarget) {
      updateResetButton();
      syncUrl();

      if (!window.fcData || !window.fcData.ajaxUrl) {
        form.submit();
        return;
      }

      if (certGrid) certGrid.classList.add('is-updating');
      if (nonCertGrid) nonCertGrid.classList.add('is-updating');

      var body = new URLSearchParams();
      body.set('action', 'fc_filter_trainings');
      body.set('nonce', window.fcData.filterNonce || '');
      Object.keys(state).forEach(function (k) {
        body.set(k, String(state[k]));
      });

      fetch(window.fcData.ajaxUrl, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
        body: body.toString()
      })
        .then(function (res) { return res.json(); })
        .then(function (payload) {
          if (!payload || !payload.success || !payload.data) {
            throw new Error('Invalid AJAX response');
          }
          var d = payload.data;
          if (certSection) certSection.style.display = d.show_cert ? '' : 'none';
          if (nonCertSection) nonCertSection.style.display = d.show_noncert ? '' : 'none';

          if (certGrid && d.sertifikasi) certGrid.innerHTML = d.sertifikasi.cards_html;
          if (certPagination && d.sertifikasi) certPagination.innerHTML = d.sertifikasi.pagination_html;

          if (nonCertGrid && d.non_sertifikasi) nonCertGrid.innerHTML = d.non_sertifikasi.cards_html;
          if (nonCertPagination && d.non_sertifikasi) nonCertPagination.innerHTML = d.non_sertifikasi.pagination_html;

          if (statusEl) {
            statusEl.textContent = hasActiveFilters()
              ? 'Menampilkan ' + d.total_all + ' program pelatihan sesuai filter'
              : '';
          }

          if (window.fcRevealElements) {
            window.fcRevealElements(document);
          }

          if (scrollTarget) {
            var el = document.getElementById(scrollTarget);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
          }
        })
        .catch(function () {
          if (window.fcShowToast) {
            window.fcShowToast('error', 'Gagal Memuat Data', 'Silakan muat ulang halaman untuk memperbarui katalog.');
          }
        })
        .finally(function () {
          if (certGrid) certGrid.classList.remove('is-updating');
          if (nonCertGrid) nonCertGrid.classList.remove('is-updating');
        });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      state.q = searchInput ? searchInput.value.trim() : '';
      state.page_cert = 1;
      state.page_noncert = 1;
      applyFilterRequest();
    });

    selects.forEach(function (select) {
      select.addEventListener('change', function () {
        state[select.name] = select.value;
        state.page_cert = 1;
        state.page_noncert = 1;
        applyFilterRequest();
      });
    });

    if (resetBtn) {
      resetBtn.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        selects.forEach(function (select) {
          select.value = select.name === 'urutan' ? 'terbaru' : '';
        });
        state.q = '';
        state.kategori = '';
        state.metode = '';
        state.sertifikat = '';
        state.lokasi = '';
        state.urutan = 'terbaru';
        state.page_cert = 1;
        state.page_noncert = 1;
        applyFilterRequest();
      });
    }

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.fc-page-btn[data-page]');
      if (!btn || btn.disabled) return;
      var section = btn.getAttribute('data-section');
      var targetPage = parseInt(btn.getAttribute('data-page'), 10);
      if (!targetPage || targetPage < 1) return;

      if (section === 'cert') {
        state.page_cert = targetPage;
        applyFilterRequest('sertifikasi');
      } else if (section === 'noncert') {
        state.page_noncert = targetPage;
        applyFilterRequest('non-sertifikasi');
      }
    });

    updateResetButton();
  });
})();
