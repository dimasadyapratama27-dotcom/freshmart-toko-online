(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  // Drawer menu (mobile)
  var drawer = $('#drawer');
  $$('[data-drawer]').forEach(function (b) {
    b.addEventListener('click', function () { if (drawer) drawer.hidden = b.dataset.drawer !== 'open'; });
  });

  // Dialog konfirmasi (Batal / Ya): form[data-confirm] -> Keluar, Hapus, dll.
  var cfm = null;
  var buildConfirm = function () {
    var el = document.createElement('div');
    el.className = 'cfm';
    el.hidden = true;
    el.innerHTML = '<div class="cfm-bg" data-cfm="no"></div>' +
      '<div class="cfm-box" role="alertdialog" aria-modal="true" aria-labelledby="cfm-t" aria-describedby="cfm-m">' +
      '<h3 id="cfm-t"></h3><p id="cfm-m"></p>' +
      '<div class="cfm-act"><button type="button" class="cfm-no" data-cfm="no">Batal</button>' +
      '<button type="button" class="cfm-yes" data-cfm="yes">Ya</button></div></div>';
    document.body.appendChild(el);
    return el;
  };
  var askConfirm = function (title, msg, danger, onYes) {
    if (!cfm) cfm = buildConfirm();
    $('#cfm-t', cfm).textContent = title || 'Yakin?';
    $('#cfm-m', cfm).textContent = msg || '';
    $('.cfm-yes', cfm).className = 'cfm-yes' + (danger ? ' danger' : '');
    cfm.hidden = false;
    document.documentElement.classList.add('cfm-open');
    var close = function () {
      cfm.hidden = true;
      document.documentElement.classList.remove('cfm-open');
      cfm.onclick = null;
      document.removeEventListener('keydown', onKey);
    };
    var onKey = function (e) { if (e.key === 'Escape') close(); };
    cfm.onclick = function (e) {
      var t = e.target.closest ? e.target.closest('[data-cfm]') : null;
      if (!t) return;
      var yes = t.getAttribute('data-cfm') === 'yes';
      close();
      if (yes) onYes();
    };
    document.addEventListener('keydown', onKey);
    $('.cfm-no', cfm).focus();
  };
  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (!f || !f.getAttribute || !f.getAttribute('data-confirm')) return;
    e.preventDefault();
    askConfirm(f.getAttribute('data-confirm-title'), f.getAttribute('data-confirm'),
      f.getAttribute('data-confirm-tone') === 'danger', function () { f.submit(); });
  });

  // Toast
  var toast = $('#toast');
  if (toast) setTimeout(function () { toast.style.display = 'none'; }, 2600);

  // Hero slider
  var hero = $('[data-slider]');
  if (hero) {
    var slides = $$('.slide', hero), dots = $$('[data-dot]', hero), i = 0, timer;
    var go = function (n) {
      i = (n + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('on', k === i); });
      dots.forEach(function (d, k) { d.classList.toggle('on', k === i); });
    };
    var auto = function () { clearInterval(timer); timer = setInterval(function () { go(i + 1); }, 5500); };
    $('[data-prev]', hero).addEventListener('click', function () { go(i - 1); auto(); });
    $('[data-next]', hero).addEventListener('click', function () { go(i + 1); auto(); });
    dots.forEach(function (d) { d.addEventListener('click', function () { go(+d.dataset.dot); auto(); }); });
    auto();
  }

  // Testimonial slider
  var t = $('[data-testi]');
  if (t) {
    var items = $$('.t-item', t), tdots = $$('.t-dots i', t), j = 0;
    var show = function (n) {
      j = (n + items.length) % items.length;
      items.forEach(function (e, k) { e.classList.toggle('on', k === j); });
      tdots.forEach(function (e, k) { e.classList.toggle('on', k === j); });
    };
    $('[data-tprev]', t).addEventListener('click', function () { show(j - 1); });
    $('[data-tnext]', t).addEventListener('click', function () { show(j + 1); });
    setInterval(function () { show(j + 1); }, 7000);
  }

  // Brands scroll
  var bn = $('#brandNext'), bw = $('#brands');
  if (bn && bw) bn.addEventListener('click', function () {
    var end = bw.scrollLeft + bw.clientWidth >= bw.scrollWidth - 4;
    bw.scrollTo({ left: end ? 0 : bw.scrollLeft + 220 });
  });

  // Show/hide password
  var eye = $('#eye'), pw = $('#pw');
  if (eye && pw) eye.addEventListener('click', function () { pw.type = pw.type === 'password' ? 'text' : 'password'; });

  // Checkout: isi otomatis dari alamat tersimpan
  var pick = $('#addrPick'), form = $('#coForm');
  if (pick && form) pick.addEventListener('change', function () {
    var o = pick.options[pick.selectedIndex];
    if (!o.value) return;
    form.elements.name.value = o.dataset.name;
    form.elements.phone.value = o.dataset.phone;
    form.elements.address.value = o.dataset.addr;
  });

  var rp = function (n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); };

  // Keranjang: hitung ulang total dari item yang dipilih
  var crt = $('#crt');
  if (crt) {
    var rows = $$('.crt-row', crt), all = $('#selAll'), go = $('#selForm button');
    var calc = function () {
      var sub = 0, n = 0;
      rows.forEach(function (r) { if ($('.sel', r).checked) { sub += +r.dataset.sub; n++; } });
      var t = crt.dataset.ptype, v = +crt.dataset.pval, m = +crt.dataset.pmax, d = 0;
      if (t === 'flat') d = Math.min(v, sub);
      else if (t === 'percent') { d = Math.floor(sub * v / 100); if (m) d = Math.min(d, m); }
      var ship = n ? +crt.dataset.ship : 0;
      $('#sumN').textContent = n;
      $('#sumSub').textContent = rp(sub);
      $('#sumShip').textContent = rp(ship);
      $('#sumDisc').textContent = d ? '- ' + rp(d) : 'Rp 0';
      $('#sumTotal').textContent = rp(sub - d + ship);
      all.checked = n === rows.length;
      go.disabled = !n;
    };
    rows.forEach(function (r) { $('.sel', r).addEventListener('change', calc); });
    all.addEventListener('change', function () { rows.forEach(function (r) { $('.sel', r).checked = all.checked; }); calc(); });
    calc();
  }

  // Pembayaran: ongkir mengikuti metode pengiriman
  var co = $('#coForm');
  if (co && co.dataset.sub) {
    var base = +co.dataset.sub - +co.dataset.disc;
    var upd = function () {
      var r = co.querySelector('input[name=shipping_method]:checked'), p = r ? +r.dataset.price : 0;
      $('#coShip').textContent = rp(p);
      $('#coTotal').textContent = rp(base + p);
    };
    $$('input[name=shipping_method]', co).forEach(function (r) { r.addEventListener('change', upd); });
    upd();
  }

  // Salin nomor pesanan / rekening
  $$('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var orig = b.innerHTML, ok = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
      var done = function () { b.innerHTML = ok; setTimeout(function () { b.innerHTML = orig; }, 1200); };
      if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.copy).then(done, done); else done();
    });
  });

  // Hero: geser (swipe) di HP
  var hs = $('[data-slider]');
  if (hs) {
    var sx = null;
    hs.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    hs.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx; sx = null;
      if (Math.abs(dx) > 40) (dx < 0 ? $('[data-next]', hs) : $('[data-prev]', hs)).click();
    }, { passive: true });
  }

  // Flash Sale: hitung mundur sampai akhir hari
  var cd = $('[data-countdown]');
  if (cd) {
    var left = +cd.dataset.countdown, pad = function (n) { return (n < 10 ? '0' : '') + n; };
    var tick = function () {
      var l = Math.max(0, left);
      $('[data-h]', cd).textContent = pad(Math.floor(l / 3600));
      $('[data-m]', cd).textContent = pad(Math.floor(l % 3600 / 60));
      $('[data-s]', cd).textContent = pad(l % 60);
      left--;
    };
    tick(); setInterval(tick, 1000);
  }

  // Baris produk: tombol geser + ingat posisi setelah tambah/kurangi keranjang
  var rail = $('#rail'), rn = $('#railNext');
  if (rail && rn) rn.addEventListener('click', function () {
    var end = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 4;
    rail.scrollTo({ left: end ? 0 : rail.scrollLeft + rail.clientWidth * 0.8, behavior: 'smooth' });
  });
  // Pulihkan posisi (hanya dipakai bila tambah keranjang jatuh ke cara biasa / muat ulang halaman)
  try {
    var saved = sessionStorage.getItem('kmpPos');
    if (saved) {
      sessionStorage.removeItem('kmpPos');
      var pos = JSON.parse(saved);
      if (rail) rail.scrollLeft = pos.r || 0;
      window.scrollTo({ top: pos.y || 0, left: 0, behavior: 'instant' }); // instan: tanpa animasi dari atas
    }
  } catch (e) {}

  // Tambah / kurangi keranjang tanpa memuat ulang halaman (posisi scroll tidak berubah)
  var showToast = function (text) {
    var t = $('#toast');
    if (!t) { t = document.createElement('div'); t.id = 'toast'; t.className = 'toast'; document.body.appendChild(t); }
    t.textContent = text; t.style.display = '';
    clearTimeout(showToast.h);
    showToast.h = setTimeout(function () { t.style.display = 'none'; }, 2600);
  };
  var plain = function (form) { // cara biasa (muat ulang) + ingat posisi
    try { sessionStorage.setItem('kmpPos', JSON.stringify({ y: window.scrollY, r: rail ? rail.scrollLeft : 0 })); } catch (e) {}
    HTMLFormElement.prototype.submit.call(form);
  };
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form.closest || !form.closest('.card') || form.dataset.busy) return;
    e.preventDefault();
    form.dataset.busy = '1';
    var btns = $$('button', form); btns.forEach(function (b) { b.disabled = true; });
    var cards = $$('.card'), idx = cards.indexOf(form.closest('.card'));
    fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (r) { return r.text(); })
      .then(function (html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var fresh = $$('.card', doc);
        if (fresh.length !== cards.length || idx < 0) throw new Error('layout');
        cards.forEach(function (c, i) { c.innerHTML = fresh[i].innerHTML; }); // semua kartu produk yang sama ikut sinkron
        var hb = $('.cart-btn'), nb = $('.cart-btn', doc);
        if (hb && nb) hb.innerHTML = nb.innerHTML;
        var tb = $('.tabbar'), ntb = $('.tabbar', doc);
        if (tb && ntb) tb.innerHTML = ntb.innerHTML;
        var nt = $('#toast', doc);
        if (nt) showToast(nt.textContent.trim());
      })
      .catch(function () { delete form.dataset.busy; plain(form); });
  });
})();

// Navbar "Dynamic Island": mengecil saat halaman di-scroll
(function () {
  var hdr = document.querySelector('.hdr');
  if (!hdr) return;
  var on = false;
  var check = function () {
    var y = window.pageYOffset || document.documentElement.scrollTop;
    // histeresis supaya tidak berkedip di batas scroll
    if (!on && y > 40) { on = true; hdr.classList.add('is-scrolled'); }
    else if (on && y < 10) { on = false; hdr.classList.remove('is-scrolled'); }
  };
  window.addEventListener('scroll', check, { passive: true });
  check();
})();
