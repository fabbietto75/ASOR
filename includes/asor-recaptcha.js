/**
 * reCAPTCHA v2 — caricamento API + render esplicito (senza classe g-recaptcha fino al render).
 */
(function () {
  'use strict';

  var API_SRC = 'https://www.google.com/recaptcha/api.js?onload=asorRecaptchaOnload&render=explicit';

  window.asorRecaptchaWidgets = window.asorRecaptchaWidgets || [];

  function markLoadError(el) {
    if (!el) {
      return;
    }
    el.setAttribute('data-asor-error', '1');
    var wrap = el.closest('.asor-recaptcha-wrap');
    var hint = wrap && wrap.querySelector('.asor-recaptcha-hint');
    if (hint) {
      hint.textContent =
        'Captcha non disponibile. Ricarica la pagina o scrivi a asor@asor.info';
      hint.style.display = 'block';
    }
  }

  window.asorRecaptchaOnload = function () {
    var nodes = document.querySelectorAll('.asor-g-recaptcha[data-sitekey]');
    var i;
    for (i = 0; i < nodes.length; i++) {
      var el = nodes[i];
      if (el.getAttribute('data-asor-rendered') === '1') {
        continue;
      }
      var sitekey = el.getAttribute('data-sitekey');
      if (!sitekey || sitekey.indexOf('INCOLLA') !== -1) {
        markLoadError(el);
        continue;
      }
      try {
        var widgetId = window.grecaptcha.render(el, {
          sitekey: sitekey,
          theme: el.getAttribute('data-theme') || 'light',
          callback: function () {
            el.removeAttribute('data-asor-error');
            var hint = el.closest('.asor-recaptcha-wrap');
            if (hint) {
              var h = hint.querySelector('.asor-recaptcha-hint');
              if (h) {
                h.style.display = 'none';
              }
            }
          },
          'expired-callback': function () {
            window.grecaptcha.reset(widgetId);
          },
          'error-callback': function () {
            markLoadError(el);
          }
        });
        el.setAttribute('data-widget-id', String(widgetId));
        el.setAttribute('data-asor-rendered', '1');
        el.classList.add('g-recaptcha');
        window.asorRecaptchaWidgets.push(widgetId);
      } catch (err) {
        markLoadError(el);
      }
    }
  };

  function loadRecaptchaApi() {
    if (window.asorRecaptchaApiRequested) {
      return;
    }
    window.asorRecaptchaApiRequested = true;

    if (typeof window.grecaptcha !== 'undefined' && typeof window.grecaptcha.render === 'function') {
      window.asorRecaptchaOnload();
      return;
    }

    if (document.getElementById('asor-recaptcha-api-script')) {
      return;
    }

    var script = document.createElement('script');
    script.id = 'asor-recaptcha-api-script';
    script.src = API_SRC;
    script.async = true;
    script.defer = true;
    script.setAttribute('data-cfasync', 'false');
    script.onerror = function () {
      var stuck = document.querySelector('.asor-g-recaptcha[data-sitekey]');
      markLoadError(stuck);
    };
    document.head.appendChild(script);
  }

  function scheduleRenderAttempts() {
    loadRecaptchaApi();
    window.setTimeout(function () {
      if (typeof window.grecaptcha !== 'undefined') {
        window.asorRecaptchaOnload();
      }
    }, 600);
    window.setTimeout(function () {
      if (typeof window.grecaptcha !== 'undefined') {
        window.asorRecaptchaOnload();
      }
    }, 2000);
    window.setTimeout(function () {
      var stuck = document.querySelector('.asor-g-recaptcha[data-sitekey]:not([data-asor-rendered])');
      if (stuck) {
        markLoadError(stuck);
      }
    }, 15000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', scheduleRenderAttempts);
  } else {
    scheduleRenderAttempts();
  }
})();
