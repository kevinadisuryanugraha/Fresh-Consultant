(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    var tabButtons = document.querySelectorAll('.fc-tab-btn[data-tab]');
    var blocks = document.querySelectorAll('.fc-detail-block[data-tab-section]');
    if (!tabButtons.length || !blocks.length) return;

    function activateTab(tabKey, updateHash) {
      tabButtons.forEach(function (btn) {
        var active = btn.getAttribute('data-tab') === tabKey;
        btn.classList.toggle('is-active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      blocks.forEach(function (block) {
        var section = block.getAttribute('data-tab-section');
        var visible = tabKey === 'overview' || section === tabKey;
        block.classList.toggle('is-hidden', !visible);
      });

      if (updateHash && window.history && window.history.replaceState) {
        window.history.replaceState(null, '', '#' + tabKey);
      }
    }

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-tab');
        activateTab(target, true);
      });
    });

    var hash = (window.location.hash || '').replace('#', '');
    var validHashes = ['overview', 'kurikulum', 'persyaratan', 'fasilitas', 'method', 'jadwal'];
    if (validHashes.indexOf(hash) !== -1) {
      activateTab(hash, false);
    }
  });
})();
