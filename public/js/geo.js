// Peta lokasi (Leaflet + OpenStreetMap, tanpa API key).
//  - [data-pick-map]: pembeli menandai titik rumah (tombol "Pakai lokasi saya", ketuk peta, atau geser pin)
//  - [data-view-map]: peta tampil saja untuk driver/admin (penanda toko dan pelanggan)
(function () {
  // Skrip ini dimuat di tengah halaman (sebelum elemen peta): tunggu DOM siap.
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', start); } else { start(); }
  function start() {
  if (typeof L === 'undefined') return;
  var $ = function (s, c) { return (c || document).querySelector(s); };

  var TILES = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
  var ATTR = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';

  var pin = function (kind) {
    return L.divIcon({
      className: 'geo-pin ' + kind,
      html: '<svg viewBox="0 0 38 46" aria-hidden="true"><path class="pf" d="M19 45C19 45 3 29 3 17a16 16 0 0 1 32 0c0 12-16 28-16 28z" stroke="#fff" stroke-width="2"/><circle cx="19" cy="17" r="6" fill="#fff"/></svg>',
      iconSize: [38, 46], iconAnchor: [19, 44], popupAnchor: [0, -40]
    });
  };
  var baseMap = function (el, center, zoom) {
    var m = L.map(el, { scrollWheelZoom: false }).setView(center, zoom);
    L.tileLayer(TILES, { maxZoom: 19, attribution: ATTR }).addTo(m);
    // Peta di dalam kartu/tab kadang diukur sebelum tampil: ukur ulang.
    setTimeout(function () { m.invalidateSize(); }, 250);
    return m;
  };
  var r7 = function (n) { return Math.round(n * 1e7) / 1e7; };

  // ---------- Pembeli: tandai titik rumah ----------
  document.querySelectorAll('[data-pick-map]').forEach(function (box) {
    var mapEl = $('.geo-map', box), latI = $('[data-lat]', box), lngI = $('[data-lng]', box);
    var btn = $('[data-geo-btn]', box), clr = $('[data-geo-clear]', box), msg = $('[data-geo-msg]', box), link = $('[data-geo-link]', box);
    var c = (box.dataset.center || '-6.1527641,106.9859557').split(',').map(Number);
    var map = baseMap(mapEl, c, 15), marker = null, ring = null;

    var say = function (t, bad) { msg.textContent = t; msg.classList.toggle('bad', !!bad); };
    var write = function (ll) {
      latI.value = r7(ll.lat); lngI.value = r7(ll.lng);
      link.href = 'https://www.google.com/maps/search/?api=1&query=' + latI.value + ',' + lngI.value;
      link.hidden = false; clr.hidden = false;
    };
    var setPoint = function (lat, lng, zoom, acc) {
      var ll = L.latLng(lat, lng);
      if (!marker) {
        marker = L.marker(ll, { draggable: true, icon: pin('customer'), title: 'Titik rumah Anda' }).addTo(map);
        marker.on('dragend', function () {
          write(marker.getLatLng());
          if (ring) { map.removeLayer(ring); ring = null; }
          say('Titik digeser. Pastikan pin tepat di depan rumah Anda.');
        });
      } else {
        marker.setLatLng(ll);
      }
      if (ring) { map.removeLayer(ring); ring = null; }
      if (acc) ring = L.circle(ll, { radius: acc, color: '#0b6b4d', weight: 1, fillOpacity: 0.08 }).addTo(map);
      map.setView(ll, zoom || map.getZoom());
      write(ll);
    };

    map.on('click', function (e) {
      setPoint(e.latlng.lat, e.latlng.lng);
      say('Titik ditandai. Geser pin bila perlu.');
    });

    btn.addEventListener('click', function () {
      if (!navigator.geolocation) return say('Browser ini tidak mendukung lokasi. Ketuk peta untuk menandai rumah Anda.', true);
      if (window.isSecureContext === false) return say('Lokasi otomatis hanya jalan di alamat HTTPS. Ketuk peta untuk menandai rumah Anda.', true);
      var label = btn.textContent;
      btn.disabled = true; btn.textContent = 'Mencari lokasi…'; say('Mohon izinkan akses lokasi bila browser bertanya.');
      navigator.geolocation.getCurrentPosition(function (p) {
        btn.disabled = false; btn.textContent = label;
        setPoint(p.coords.latitude, p.coords.longitude, 17, p.coords.accuracy);
        var a = Math.round(p.coords.accuracy);
        say('Lokasi ditandai (akurasi sekitar ' + a + ' m).' + (a > 100 ? ' Akurasi kurang baik: geser pin ke rumah Anda.' : ' Geser pin bila kurang tepat.'));
      }, function (err) {
        btn.disabled = false; btn.textContent = label;
        say(err.code === 1 ? 'Izin lokasi ditolak. Aktifkan izin lokasi di browser, atau ketuk peta untuk menandai manual.'
          : err.code === 3 ? 'Mencari lokasi terlalu lama. Coba lagi, atau ketuk peta untuk menandai manual.'
          : 'Lokasi tidak ditemukan. Ketuk peta untuk menandai manual.', true);
      }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
    });

    clr.addEventListener('click', function () {
      if (marker) { map.removeLayer(marker); marker = null; }
      if (ring) { map.removeLayer(ring); ring = null; }
      latI.value = ''; lngI.value = ''; link.hidden = true; clr.hidden = true;
      map.setView(c, 15); say('Titik dihapus.');
    });

    // Pulihkan titik bila halaman dimuat ulang karena ada error isian
    if (latI.value && lngI.value && isFinite(+latI.value) && isFinite(+lngI.value)) {
      setPoint(+latI.value, +lngI.value, 17); say('Titik lokasi tersimpan. Geser pin bila perlu.');
    }
  });

  // ---------- Driver / admin: lihat penanda ----------
  document.querySelectorAll('[data-view-map]').forEach(function (el) {
    var list;
    try { list = JSON.parse(el.dataset.viewMap) || []; } catch (e) { list = []; }
    if (!list.length) return;
    var map = baseMap(el, [list[0].lat, list[0].lng], 15), pts = [];
    list.forEach(function (m) {
      var ll = L.latLng(m.lat, m.lng); pts.push(ll);
      // Isi popup dibuat lewat DOM (textContent) supaya nama/alamat pembeli tidak bisa menyisipkan HTML.
      var box = document.createElement('div'); box.className = 'geo-pop';
      var t = document.createElement('b'); t.textContent = m.title; box.appendChild(t);
      if (m.text) { var p = document.createElement('p'); p.textContent = m.text; box.appendChild(p); }
      if (m.url) {
        var a = document.createElement('a'); a.href = m.url; a.target = '_blank'; a.rel = 'noopener';
        a.textContent = 'Buka rute di Google Maps'; box.appendChild(a);
      }
      L.marker(ll, { icon: pin(m.type), title: m.title }).addTo(map).bindPopup(box);
    });
    if (pts.length > 1) map.fitBounds(L.latLngBounds(pts), { padding: [40, 40], maxZoom: 16 });
  });
  }
})();
