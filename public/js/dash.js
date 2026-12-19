(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
  var shell = $('#dshell');

  // Menu samping (HP)
  var burger = $('#dburger'), bg = $('#dbg');
  if (burger && shell) burger.addEventListener('click', function () { shell.classList.toggle('menu-open'); });
  if (bg && shell) bg.addEventListener('click', function () { shell.classList.remove('menu-open'); });

  // Dropdown notifikasi & akun
  $$('[data-pop]').forEach(function (b) {
    b.addEventListener('click', function (e) {
      e.stopPropagation();
      var p = b.parentNode, open = p.classList.contains('open');
      $$('.dpop.open').forEach(function (x) { x.classList.remove('open'); });
      if (!open) p.classList.add('open');
    });
  });
  document.addEventListener('click', function () { $$('.dpop.open').forEach(function (x) { x.classList.remove('open'); }); });

  // Cari fitur: saring menu samping, Enter membuka hasil pertama
  var s = $('#dsearch'), links = $$('#dnav a');
  if (s) {
    s.addEventListener('input', function () {
      var q = s.value.trim().toLowerCase();
      links.forEach(function (a) { a.style.display = (!q || a.textContent.toLowerCase().indexOf(q) > -1) ? '' : 'none'; });
    });
    s.addEventListener('keydown', function (e) {
      if (e.key !== 'Enter') return;
      var f = links.filter(function (a) { return a.style.display !== 'none'; })[0];
      if (f) { e.preventDefault(); location.href = f.href; }
    });
  }

  // Navbar "Dynamic Island": mengecil saat halaman di-scroll
  var top = $('.dtop');
  if (top) {
    var on = false;
    var check = function () {
      var y = window.pageYOffset || document.documentElement.scrollTop;
      if (!on && y > 40) { on = true; top.classList.add('is-scrolled'); }
      else if (on && y < 10) { on = false; top.classList.remove('is-scrolled'); }
    };
    window.addEventListener('scroll', check, { passive: true });
    check();
  }

  // Tombol "Pilih gambar": tampilkan nama file yang dipilih
  $$('.up-pick input[type=file]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var lab = inp.parentNode, t = $('span', lab);
      var n = inp.files && inp.files[0] ? inp.files[0].name : '';
      if (t) t.textContent = n || 'Pilih gambar';
      lab.classList.toggle('has', !!n);
    });
  });
})();
