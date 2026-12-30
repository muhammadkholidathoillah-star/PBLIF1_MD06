/* app.js – skrip kecil untuk semua halaman dalam.
   Semua data sekarang dikelola PHP + MySQL; file ini hanya mengurus pencarian cepat dan toast. */
(function () {
  'use strict';

  /* Pencarian: menyaring baris tabel, pengingat, dan kartu di halaman. */
  var input = document.getElementById('q');
  if (input) {
    var empty = document.getElementById('nf');
    var page = (location.pathname.split('/').pop() || '').replace('.php', '');

    var filter = function () {
      var v = input.value.trim().toLowerCase(), n = 0;
      [].slice.call(document.querySelectorAll('tbody tr, .rem, .grid3 > .card')).forEach(function (el) {
        var ok = !v || el.textContent.toLowerCase().indexOf(v) > -1;
        el.style.display = ok ? '' : 'none';
        if (ok) n++;
      });
      if (empty) empty.hidden = !(v && n === 0);
    };

    input.addEventListener('input', filter);
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && page !== 'riwayat') {
        location.href = 'riwayat.php?q=' + encodeURIComponent(input.value.trim());
      }
    });

    var q = new URLSearchParams(location.search).get('q');
    if (q) { input.value = q; filter(); }
  }

  /* Toast hilang sendiri. */
  var toast = document.querySelector('.toast');
  if (toast) setTimeout(function () { toast.remove(); }, 2200);
})();
