/**
 * Apre mailto:asor@asor.info (compatibile Cloudflare, iOS e desktop).
 * Non usa preventDefault sul click: su desktop lascia agire il link nativo.
 */
(function () {
  'use strict';

  var MAIL =
    'mailto:asor@asor.info?subject=' +
    encodeURIComponent('Richiesta dal sito ASOR');

  function findLink(target) {
    if (!target || !target.closest) {
      return null;
    }
    return target.closest('a.asor-mailto-asor, a.asor-topbar-email-link');
  }

  function fixHref(link) {
    if (link) {
      link.setAttribute('href', MAIL);
    }
  }

  function openMail() {
    window.location.href = MAIL;
  }

  document.addEventListener(
    'click',
    function (e) {
      var link = findLink(e.target);
      if (!link) {
        return;
      }
      fixHref(link);
    },
    true
  );

  var touchLink = null;

  document.addEventListener(
    'touchstart',
    function (e) {
      touchLink = findLink(e.target);
      if (touchLink) {
        fixHref(touchLink);
      }
    },
    { passive: true, capture: true }
  );

  document.addEventListener(
    'touchend',
    function (e) {
      var link = findLink(e.target) || touchLink;
      touchLink = null;
      if (!link) {
        return;
      }
      e.preventDefault();
      openMail();
    },
    { passive: false, capture: true }
  );

  function initLinks() {
    var links = document.querySelectorAll('a.asor-mailto-asor, a.asor-topbar-email-link');
    var i;
    for (i = 0; i < links.length; i++) {
      fixHref(links[i]);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLinks);
  } else {
    initLinks();
  }

  window.setTimeout(initLinks, 2000);
})();
