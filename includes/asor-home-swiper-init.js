/**
 * Swiper home — init dopo DOM (non blocca il parser in mezzo alla pagina).
 */
(function () {
  'use strict';

  function init() {
    if (typeof Swiper === 'undefined') {
      return;
    }

    var heroEl = document.querySelector('#acm-slideshow-89 .swiper-container');
    if (heroEl && !heroEl.swiper) {
      new Swiper('#acm-slideshow-89 .swiper-container', {
        spaceBetween: 30
      });
    }

    var f92 = document.querySelector('#acm-features-92 .swiper-container');
    if (f92 && !f92.swiper) {
      new Swiper('#acm-features-92 .swiper-container', {
        pagination: '#acm-features-92 .swiper-pagination',
        paginationClickable: true,
        nextButton: '#acm-features-92 .swiper-button-next',
        prevButton: '#acm-features-92 .swiper-button-prev',
        slidesPerView: 4,
        spaceBetween: 30,
        breakpoints: {
          1024: { slidesPerView: 2, spaceBetween: 20 },
          768: { slidesPerView: 2, spaceBetween: 20 },
          640: { slidesPerView: 1, spaceBetween: 10 },
          320: { slidesPerView: 1, spaceBetween: 10 }
        }
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
