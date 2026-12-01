/**
 * Validazione form contatti ASOR (captcha matematico PHP, senza Google).
 */
(function () {
  'use strict';

  function $(sel, root) {
    return (root || document).querySelector(sel);
  }

  function showError(id, msg) {
    var el = document.getElementById(id);
    if (el) {
      el.textContent = msg || '';
    }
  }

  function getCaptchaNumbers(form) {
    var wrap = form.querySelector('.asor-math-captcha-wrap');
    if (!wrap) {
      return null;
    }
    var a = parseInt(wrap.getAttribute('data-captcha-a') || '', 10);
    var b = parseInt(wrap.getAttribute('data-captcha-b') || '', 10);
    if (isNaN(a) || isNaN(b)) {
      return null;
    }
    return { a: a, b: b, sum: a + b };
  }

  function validateMathCaptcha(form) {
    var mathEl = $('#asor_math_answer', form);
    var math = mathEl ? String(mathEl.value || '').trim() : '';
    var nums = getCaptchaNumbers(form);

    if (!nums) {
      showError('error_captcha_code', 'Captcha non disponibile: ricarica la pagina.');
      return false;
    }

    if (math === '' || isNaN(parseInt(math, 10))) {
      showError('error_captcha_code', 'Inserisci il risultato del calcolo anti-spam.');
      return false;
    }

    if (parseInt(math, 10) !== nums.sum) {
      showError(
        'error_captcha_code',
        'Calcolo errato: ' + nums.a + ' + ' + nums.b + ' = ' + nums.sum + '. Correggi e riprova.'
      );
      return false;
    }

    showError('error_captcha_code', '');
    return true;
  }

  function validateHomeForm(form) {
    var ok = true;
    var email = ($('#contact_email', form) || {}).value || '';
    var name = ($('#contact_name', form) || {}).value || '';
    var subject = ($('#contact_subject', form) || {}).value || '';
    var message = ($('#contact_text', form) || {}).value || '';
    var privacy = $('#term_condition', form);

    var emailRe = /^[a-zA-Z0-9._-]+@([a-zA-Z0-9.-]+\.)+[a-zA-Z0-9.-]{2,}$/;
    if (!emailRe.test(email)) {
      showError('error_email', email === '' ? 'Inserisci la tua email.' : "L'email inserita non è valida.");
      ok = false;
    } else {
      showError('error_email', '');
    }

    if (name.trim() === '') {
      showError('error_name', 'Inserisci nome e cognome.');
      ok = false;
    } else {
      showError('error_name', '');
    }

    if (subject.trim() === '') {
      showError('error_subject', "Inserisci l'oggetto del messaggio.");
      ok = false;
    } else {
      showError('error_subject', '');
    }

    if (message.trim().length < 5 || message.length > 1000) {
      showError('error_text', 'Il messaggio deve contenere da 5 a 1000 caratteri.');
      ok = false;
    } else {
      showError('error_text', '');
    }

    if (!privacy || !privacy.checked) {
      showError('error_term_condition', 'Devi accettare la privacy policy.');
      ok = false;
    } else {
      showError('error_term_condition', '');
    }

    if (!validateMathCaptcha(form)) {
      ok = false;
    }

    return ok;
  }

  function validateContactForm(form) {
    var ok = true;
    var nome = ($('#nome', form) || {}).value || '';
    var email = ($('#email', form) || {}).value || '';
    var oggetto = ($('#oggetto', form) || {}).value || '';
    var messaggio = ($('#messaggio', form) || {}).value || '';
    var privacy = $('#accetto_linformativa_sulla_privacy', form);

    if (nome.trim().length < 3) {
      ok = false;
    }
    if (!/^\S+@\S+\.\S+$/.test(email)) {
      ok = false;
    }
    if (oggetto.trim() === '' || messaggio.trim().length < 4) {
      ok = false;
    }
    if (!privacy || !privacy.checked) {
      ok = false;
    }
    if (!validateMathCaptcha(form)) {
      ok = false;
    }

    if (!ok) {
      alert('Compila tutti i campi obbligatori e il calcolo anti-spam.');
    }

    return ok;
  }

  function bindHomeForm() {
    var form = document.getElementById('ja_quicks_contact');
    var btn = document.getElementById('ac-submit');
    if (!form || !btn) {
      return;
    }

    btn.setAttribute('type', 'button');
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (validateHomeForm(form)) {
        form.submit();
      }
    });

    form.addEventListener('submit', function (e) {
      if (!validateHomeForm(form)) {
        e.preventDefault();
      }
    });
  }

  function bindContactForm() {
    var form = document.getElementById('display-section1');
    if (!form) {
      return;
    }

    form.addEventListener('submit', function (e) {
      if (!validateContactForm(form)) {
        e.preventDefault();
      }
    });
  }

  function init() {
    bindHomeForm();
    bindContactForm();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
