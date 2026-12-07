(function () {
  'use strict';

  var icons = {
    success: '✓',
    error: '✕',
    info: 'i'
  };

  window.fcShowToast = function (type, title, message, duration) {
    var container = document.getElementById('fc-toast-container');
    if (!container) return;

    var safeType = icons[type] ? type : 'info';
    var delay = typeof duration === 'number' ? duration : (safeType === 'error' ? 7000 : 5000);

    var toast = document.createElement('div');
    toast.className = 'fc-toast fc-toast-' + safeType;
    toast.setAttribute('role', safeType === 'error' ? 'alert' : 'status');

    var iconEl = document.createElement('div');
    iconEl.className = 'fc-toast-icon';
    iconEl.textContent = icons[safeType];

    var bodyEl = document.createElement('div');
    bodyEl.className = 'fc-toast-body';
    var strongEl = document.createElement('strong');
    strongEl.textContent = title || '';
    var msgEl = document.createElement('p');
    msgEl.textContent = message || '';
    bodyEl.appendChild(strongEl);
    bodyEl.appendChild(msgEl);

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'fc-toast-close';
    closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
    closeBtn.textContent = '×';

    var progress = document.createElement('div');
    progress.className = 'fc-toast-progress';
    progress.style.animationDuration = delay + 'ms';

    toast.appendChild(iconEl);
    toast.appendChild(bodyEl);
    toast.appendChild(closeBtn);
    toast.appendChild(progress);
    container.appendChild(toast);

    var removed = false;
    function dismiss() {
      if (removed) return;
      removed = true;
      toast.classList.add('is-exiting');
      setTimeout(function () {
        if (toast.parentNode) toast.parentNode.removeChild(toast);
      }, 240);
    }

    closeBtn.addEventListener('click', dismiss);
    setTimeout(dismiss, delay);
  };
})();
