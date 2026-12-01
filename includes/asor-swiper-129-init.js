/**
 * Carousel #acm-features-129 — Swiper 3.4 (breakpoint = larghezza MAX, non min).
 * Mobile/tablet: 1 slide; desktop largo: 4 slide.
 */
(function () {
  'use strict';

  var swiper129Instance = null;
  var paginationBound = false;
  var equalHeightBlocker = null;
  var initAttempts = 0;
  var maxAttempts = 40;

  function getSlidesPerView() {
    var w = window.innerWidth || document.documentElement.clientWidth || 0;
    if (w <= 991) return 1;
    if (w <= 1199) return 2;
    return 4;
  }

  function clearEqualHeightOn129() {
    var root = document.querySelector('#acm-features-129');
    if (!root) return;
    var wrapper = root.querySelector('.swiper-wrapper');
    if (wrapper) {
      wrapper.classList.remove('equal-height');
      wrapper.style.minHeight = '';
      wrapper.style.height = '';
    }
    root.querySelectorAll(
      '.container, .relative, .swiper-wrapper, .swiper-container, .swiper-slide, .asor-129-slide, .asor-129-photo, .asor-129-photo a'
    ).forEach(function (el) {
      el.style.minHeight = '';
      el.style.height = '';
    });
  }

  function blockEqualHeightScript() {
    if (equalHeightBlocker || !window.jQuery) return;
    equalHeightBlocker = window.setInterval(clearEqualHeightOn129, 400);
  }

  function bindPagination(swiper) {
    if (paginationBound || !swiper) return;
    var pagEl = document.querySelector('#acm-features-129 .swiper-pagination');
    if (!pagEl) return;
    pagEl.addEventListener(
      'click',
      function (e) {
        var bullet = e.target.closest('.swiper-pagination-bullet');
        if (!bullet) return;
        e.preventDefault();
        e.stopPropagation();
        var bullets = pagEl.querySelectorAll('.swiper-pagination-bullet');
        var idx = Array.prototype.indexOf.call(bullets, bullet);
        if (idx >= 0 && typeof swiper.slideTo === 'function') {
          swiper.slideTo(idx, 300);
        }
      },
      true
    );
    paginationBound = true;
  }

  function initFeatures129Swiper() {
    if (typeof Swiper === 'undefined') {
      initAttempts += 1;
      if (initAttempts < maxAttempts) {
        window.setTimeout(initFeatures129Swiper, 100);
      }
      return;
    }

    var container = document.querySelector('#acm-features-129 .swiper-container');
    if (!container) return;

    clearEqualHeightOn129();

    /* Dic 2026: le 4 schede sono sempre visibili insieme (griglia CSS in
       asor-home-2026-12.css) su PC, tablet e telefono: niente carosello. */
    var root129 = document.querySelector('#acm-features-129');
    if (root129 && root129.classList.contains('asor-129-grid')) {
      if (swiper129Instance && typeof swiper129Instance.destroy === 'function') {
        swiper129Instance.destroy(true, true);
        swiper129Instance = null;
      }
      root129.classList.add('asor-129-swiper-ready');
      return;
    }

    if (swiper129Instance && typeof swiper129Instance.destroy === 'function') {
      swiper129Instance.destroy(true, true);
      swiper129Instance = null;
      paginationBound = false;
    }

    var paginationEl = document.querySelector('#acm-features-129 .swiper-pagination');
    var slidesPerView = getSlidesPerView();
    var spaceBetween = slidesPerView === 1 ? 10 : slidesPerView === 2 ? 16 : 30;

    swiper129Instance = new Swiper(container, {
      pagination: paginationEl || '#acm-features-129 .swiper-pagination',
      paginationClickable: true,
      nextButton: '#acm-features-129 .swiper-button-next',
      prevButton: '#acm-features-129 .swiper-button-prev',
      slidesPerView: slidesPerView,
      spaceBetween: spaceBetween,
      simulateTouch: true,
      touchRatio: 1,
      resistanceRatio: 0.85,
      speed: 300,
      observer: true,
      observeParents: true,
      onInit: function (swiper) {
        var root = document.querySelector('#acm-features-129');
        if (root) root.classList.add('asor-129-swiper-ready');
        if (swiper && typeof swiper.update === 'function') {
          swiper.update(true);
        }
      }
    });

    bindPagination(swiper129Instance);

    window.setTimeout(function () {
      clearEqualHeightOn129();
      if (swiper129Instance && typeof swiper129Instance.update === 'function') {
        swiper129Instance.update(true);
      }
    }, 120);
  }

  function scheduleInit() {
    initAttempts = 0;
    window.setTimeout(initFeatures129Swiper, 50);
    window.setTimeout(initFeatures129Swiper, 400);
    window.setTimeout(initFeatures129Swiper, 1200);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', scheduleInit);
  } else {
    scheduleInit();
  }
  window.addEventListener('load', scheduleInit);
  window.addEventListener('resize', function () {
    window.setTimeout(initFeatures129Swiper, 200);
  });

  blockEqualHeightScript();
})();
