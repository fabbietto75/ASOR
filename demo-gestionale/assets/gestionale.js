/* Gestionale ASOR – piccole funzioni dell'interfaccia */
document.addEventListener('click', function (e) {
  var c = e.target.closest('[data-conferma]');
  if (c && !window.confirm(c.getAttribute('data-conferma'))) { e.preventDefault(); return; }
  var k = e.target.closest('[data-copia]');
  if (k) {
    e.preventDefault();
    var el = document.querySelector(k.getAttribute('data-copia'));
    var t = el ? (el.value || el.textContent) : '';
    (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function () {
      var o = k.textContent; k.textContent = 'Copiato ✓'; setTimeout(function () { k.textContent = o; }, 1600);
    }).catch(function () { if (el && el.select) { el.select(); document.execCommand('copy'); } });
  }
  var all = e.target.closest('[data-seleziona]');
  if (all) {
    var box = document.querySelectorAll(all.getAttribute('data-seleziona'));
    var on = all.checked;
    box.forEach(function (b) { b.checked = on; });
  }
});
document.addEventListener('click', function (e) {
  var s = document.getElementById('g-side');
  if (s && s.classList.contains('is-open') && !s.contains(e.target) && !e.target.closest('.g-burger')) s.classList.remove('is-open');
});
