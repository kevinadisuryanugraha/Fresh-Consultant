(function () {
  'use strict';

  function revealElements(root) {
    var nodes = Array.prototype.slice.call((root || document).querySelectorAll('[data-fc-animate]'));
    if (!nodes.length) return;

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      nodes.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }

    function showNode(el) {
      if (el.classList.contains('is-visible')) return;
      var delay = el.getAttribute('data-fc-delay') || '0';
      el.style.transitionDelay = delay + 'ms';
      el.classList.add('is-visible');
    }

    function checkVisibleInViewport() {
      var thresholdY = window.innerHeight + 80;
      nodes.forEach(function (el) {
        if (el.classList.contains('is-visible')) return;
        var rect = el.getBoundingClientRect();
        if (rect.top <= thresholdY) {
          showNode(el);
        }
      });
    }

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          showNode(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.05, rootMargin: '0px 0px 40px 0px' });

    nodes.forEach(function (el) {
      observer.observe(el);
    });

    checkVisibleInViewport();
    window.addEventListener('scroll', checkVisibleInViewport, { passive: true });
  }

  window.fcRevealElements = revealElements;
  document.addEventListener('DOMContentLoaded', function () {
    revealElements(document);
  });
})();
