/**
 * ASOR performance: lazy images, connessioni lente, scroll passivo.
 */
(function () {
  'use strict';

  var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
  if (conn && (conn.saveData || conn.effectiveType === 'slow-2g' || conn.effectiveType === '2g')) {
    document.documentElement.classList.add('asor-save-data');
  }

  function isAboveFold(img) {
    var rect = img.getBoundingClientRect();
    return rect.top < window.innerHeight + 80 && rect.bottom > -80;
  }

  function enhanceImages() {
    var imgs = document.querySelectorAll('img:not([loading])');
    for (var i = 0; i < imgs.length; i++) {
      var img = imgs[i];
      if (img.getAttribute('fetchpriority') === 'high') {
        continue;
      }
      if (img.closest('.ja-slideshow, .hero-bg, .item-image, .slideshow')) {
        if (isAboveFold(img)) {
          img.setAttribute('loading', 'eager');
        } else {
          img.setAttribute('loading', 'lazy');
        }
      } else {
        img.setAttribute('loading', 'lazy');
      }
      if (!img.hasAttribute('decoding')) {
        img.setAttribute('decoding', 'async');
      }
    }
  }

  function addMissingLinkTitles() {
    var links = document.querySelectorAll('a[href]:not([title])');
    for (var k = 0; k < links.length; k++) {
      var link = links[k];
      var label = (link.getAttribute('aria-label') || link.textContent || '').replace(/\s+/g, ' ').trim();
      if (label.length < 2 || label.length > 140) {
        continue;
      }
      link.setAttribute('title', label);
    }
  }

  function onReady() {
    enhanceImages();
    addMissingLinkTitles();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', onReady);
  } else {
    onReady();
  }

  /* Polyfill minimo per CSS differiti (vecchi browser) */
  if (!('onload' in document.createElement('link'))) {
    var links = document.querySelectorAll('link[rel="preload"][as="style"]');
    for (var j = 0; j < links.length; j++) {
      var l = links[j];
      l.rel = 'stylesheet';
    }
  }

  var supportsPassive = false;
  try {
    var opts = Object.defineProperty({}, 'passive', {
      get: function () {
        supportsPassive = true;
      }
    });
    window.addEventListener('test-passive', null, opts);
    window.removeEventListener('test-passive', null, opts);
  } catch (e) {}

  if (supportsPassive) {
    document.addEventListener('touchstart', function () {}, { passive: true });
    document.addEventListener('touchmove', function () {}, { passive: true });
  }
})();
