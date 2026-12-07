(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    function resetPageTransitionState() {
      document.body.classList.remove('fc-page-loading', 'fc-page-leaving');
      document.body.classList.add('fc-page-ready');
    }

    resetPageTransitionState();
    window.addEventListener('pageshow', resetPageTransitionState);

    var header = document.getElementById('site-header');
    function updateStickyHeader() {
      if (!header) return;
      if (window.scrollY > 40) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    }
    updateStickyHeader();
    window.addEventListener('scroll', updateStickyHeader, { passive: true });

    // Header Search Toggle
    var searchToggle = document.getElementById('fc-header-search-toggle');
    var searchBar = document.getElementById('fc-header-search-bar');
    var searchInput = document.getElementById('fc-header-search-input');
    if (searchToggle && searchBar) {
      searchToggle.addEventListener('click', function () {
        var open = searchBar.classList.toggle('is-open');
        searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && searchInput) {
          setTimeout(function () { searchInput.focus(); }, 60);
        }
      });
    }

    // Mobile Drawer
    var burger = document.getElementById('fc-mobile-open');
    var drawer = document.getElementById('fc-mobile-drawer');
    var drawerClose = document.getElementById('fc-mobile-close');

    function setDrawer(open) {
      if (!drawer) return;
      drawer.classList.toggle('is-open', open);
      drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
      document.body.style.overflow = open ? 'hidden' : '';
    }

    if (burger) burger.addEventListener('click', function () { setDrawer(true); });
    if (drawerClose) drawerClose.addEventListener('click', function () { setDrawer(false); });
    if (drawer) {
      drawer.addEventListener('click', function (e) {
        if (e.target === drawer) setDrawer(false);
      });
      drawer.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () { setDrawer(false); });
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        setDrawer(false);
        if (searchBar) searchBar.classList.remove('is-open');
      }
    });

    // Smooth Page Transitions on internal navigation (delegated for AJAX cards)
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reducedMotion) {
      document.addEventListener('click', function (e) {
        var anchor = e.target.closest('a[href]');
        if (!anchor) return;

        var href = anchor.getAttribute('href') || '';
        if (
          e.defaultPrevented ||
          e.ctrlKey || e.metaKey || e.shiftKey || e.altKey ||
          anchor.target === '_blank' ||
          href === '' ||
          href.charAt(0) === '#' ||
          href.indexOf('mailto:') === 0 ||
          href.indexOf('tel:') === 0 ||
          href.indexOf('javascript:') === 0
        ) {
          return;
        }
        try {
          var targetUrl = new URL(anchor.href, window.location.href);
          if (targetUrl.origin !== window.location.origin) return;
          if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
            return;
          }
          e.preventDefault();
          document.body.classList.add('fc-page-leaving');
          setTimeout(function () {
            window.location.href = targetUrl.href;
          }, 160);
        } catch (err) {
          // Ignore malformed URLs
        }
      });
    }
  });
})();
