/* Pembuat QR Code mandiri (tanpa library). Mode byte, koreksi error M. API: KMPQR.matrix(teks), KMPQR.draw(canvas, teks, px) */
(function (w) {
  'use strict';
  var ECC = [-1,10,16,26,18,24,16,18,22,22,26,30,22,22,24,24,28,28,26,26,26,26,28,28,28,28,28,28,28,28,28,28,28,28,28,28,28,28,28,28,28];
  var BLK = [-1,1,1,1,2,2,4,4,4,5,5,5,8,9,9,10,10,11,13,14,16,17,17,18,20,21,23,25,26,28,29,31,33,35,37,38,40,43,45,47,49];

  function rawModules(v) {
    var r = (16 * v + 128) * v + 64;
    if (v >= 2) { var n = Math.floor(v / 7) + 2; r -= (25 * n - 10) * n - 55; if (v >= 7) r -= 36; }
    return r;
  }
  function dataCodewords(v) { return Math.floor(rawModules(v) / 8) - ECC[v] * BLK[v]; }
  function alignPos(v) {
    if (v === 1) return [];
    var n = Math.floor(v / 7) + 2, size = v * 4 + 17;
    var step = v === 32 ? 26 : Math.ceil((v * 4 + 4) / (n * 2 - 2)) * 2;
    var r = [6];
    for (var p = size - 7; r.length < n; p -= step) r.splice(1, 0, p);
    return r;
  }
  function gfMul(x, y) {
    var z = 0;
    for (var i = 7; i >= 0; i--) { z = (z << 1) ^ ((z >>> 7) * 0x11D); z ^= ((y >>> i) & 1) * x; }
    return z & 0xFF;
  }
  function rsDivisor(d) {
    var r = [], i, j;
    for (i = 0; i < d - 1; i++) r.push(0);
    r.push(1);
    var root = 1;
    for (i = 0; i < d; i++) {
      for (j = 0; j < d; j++) { r[j] = gfMul(r[j], root); if (j + 1 < d) r[j] ^= r[j + 1]; }
      root = gfMul(root, 2);
    }
    return r;
  }
  function rsRemainder(data, div) {
    var r = div.map(function () { return 0; });
    data.forEach(function (b) {
      var f = b ^ r.shift();
      r.push(0);
      div.forEach(function (c, i) { r[i] ^= gfMul(c, f); });
    });
    return r;
  }
  function utf8(s) { return unescape(encodeURIComponent(s)).split('').map(function (c) { return c.charCodeAt(0); }); }

  function matrix(text) {
    var bytes = utf8(text), v, bits = [];
    for (v = 1; v <= 40; v++) {
      if ((4 + (v < 10 ? 8 : 16) + bytes.length * 8) <= dataCodewords(v) * 8) break;
    }
    if (v > 40) throw new Error('Data terlalu panjang');
    function put(val, len) { for (var i = len - 1; i >= 0; i--) bits.push((val >>> i) & 1); }
    put(4, 4); put(bytes.length, v < 10 ? 8 : 16);
    bytes.forEach(function (b) { put(b, 8); });
    var cap = dataCodewords(v) * 8;
    put(0, Math.min(4, cap - bits.length));
    while (bits.length % 8) bits.push(0);
    for (var pad = 0xEC; bits.length < cap; pad ^= 0xEC ^ 0x11) put(pad, 8);
    var data = [];
    for (var i = 0; i < bits.length; i += 8) { var b = 0; for (var k = 0; k < 8; k++) b = (b << 1) | bits[i + k]; data.push(b); }

    // Bagi ke blok + koreksi error + interleave
    var nb = BLK[v], el = ECC[v], raw = Math.floor(rawModules(v) / 8);
    var shortN = nb - raw % nb, shortLen = Math.floor(raw / nb);
    var div = rsDivisor(el), blocks = [], pos = 0;
    for (i = 0; i < nb; i++) {
      var dl = shortLen - el + (i < shortN ? 0 : 1);
      var d = data.slice(pos, pos + dl); pos += dl;
      var e = rsRemainder(d, div);
      if (i < shortN) d.push(0);
      blocks.push(d.concat(e));
    }
    var all = [];
    for (i = 0; i < blocks[0].length; i++) {
      blocks.forEach(function (blk, j) { if (i !== shortLen - el || j >= shortN) all.push(blk[i]); });
    }

    var size = v * 4 + 17, mod = [], fn = [], x, y;
    for (y = 0; y < size; y++) { mod.push(new Array(size).fill(false)); fn.push(new Array(size).fill(false)); }
    function setFn(px, py, dark) { mod[py][px] = dark; fn[py][px] = true; }
    for (i = 0; i < size; i++) { setFn(6, i, i % 2 === 0); setFn(i, 6, i % 2 === 0); }
    function finder(cx, cy) {
      for (var dy = -4; dy <= 4; dy++) for (var dx = -4; dx <= 4; dx++) {
        var dist = Math.max(Math.abs(dx), Math.abs(dy)), xx = cx + dx, yy = cy + dy;
        if (xx >= 0 && xx < size && yy >= 0 && yy < size) setFn(xx, yy, dist !== 2 && dist !== 4);
      }
    }
    finder(3, 3); finder(size - 4, 3); finder(3, size - 4);
    var ap = alignPos(v), n = ap.length;
    for (i = 0; i < n; i++) for (var j = 0; j < n; j++) {
      if ((i === 0 && j === 0) || (i === 0 && j === n - 1) || (i === n - 1 && j === 0)) continue;
      for (var dy = -2; dy <= 2; dy++) for (var dx = -2; dx <= 2; dx++) setFn(ap[i] + dx, ap[j] + dy, Math.max(Math.abs(dx), Math.abs(dy)) !== 1);
    }
    function bit(x, i) { return ((x >>> i) & 1) !== 0; }
    function formatBits(mask) {
      var d = (0 << 3) | mask, r = d; // M = 0
      for (var q = 0; q < 10; q++) r = (r << 1) ^ ((r >>> 9) * 0x537);
      var b = ((d << 10) | r) ^ 0x5412;
      for (q = 0; q <= 5; q++) setFn(8, q, bit(b, q));
      setFn(8, 7, bit(b, 6)); setFn(8, 8, bit(b, 7)); setFn(7, 8, bit(b, 8));
      for (q = 9; q < 15; q++) setFn(14 - q, 8, bit(b, q));
      for (q = 0; q < 8; q++) setFn(size - 1 - q, 8, bit(b, q));
      for (q = 8; q < 15; q++) setFn(8, size - 15 + q, bit(b, q));
      setFn(8, size - 8, true);
    }
    formatBits(0);
    if (v >= 7) {
      var rem = v;
      for (i = 0; i < 12; i++) rem = (rem << 1) ^ ((rem >>> 11) * 0x1F25);
      var vb = (v << 12) | rem;
      for (i = 0; i < 18; i++) { var bt = bit(vb, i), a = size - 11 + i % 3, c = Math.floor(i / 3); setFn(a, c, bt); setFn(c, a, bt); }
    }
    // Tempatkan codeword (zig-zag)
    var idx = 0;
    for (var right = size - 1; right >= 1; right -= 2) {
      if (right === 6) right = 5;
      for (var vert = 0; vert < size; vert++) for (j = 0; j < 2; j++) {
        x = right - j; y = ((right + 1) & 2) === 0 ? size - 1 - vert : vert;
        if (!fn[y][x] && idx < all.length * 8) { mod[y][x] = bit(all[idx >>> 3], 7 - (idx & 7)); idx++; }
      }
    }
    function applyMask(m) {
      for (var yy = 0; yy < size; yy++) for (var xx = 0; xx < size; xx++) {
        var inv;
        switch (m) {
          case 0: inv = (xx + yy) % 2 === 0; break;
          case 1: inv = yy % 2 === 0; break;
          case 2: inv = xx % 3 === 0; break;
          case 3: inv = (xx + yy) % 3 === 0; break;
          case 4: inv = (Math.floor(xx / 3) + Math.floor(yy / 2)) % 2 === 0; break;
          case 5: inv = xx * yy % 2 + xx * yy % 3 === 0; break;
          case 6: inv = (xx * yy % 2 + xx * yy % 3) % 2 === 0; break;
          default: inv = ((xx + yy) % 2 + xx * yy % 3) % 2 === 0;
        }
        if (!fn[yy][xx] && inv) mod[yy][xx] = !mod[yy][xx];
      }
    }
    function penalty() {
      var p = 0, r, c, run, line, dark = 0;
      function runs(get) {
        var s = 0, rr, cc, cnt, prev;
        for (rr = 0; rr < size; rr++) {
          cnt = 0; prev = null; line = '';
          for (cc = 0; cc < size; cc++) {
            var d = get(rr, cc); line += d ? '1' : '0';
            if (d === prev) { cnt++; if (cnt === 5) s += 3; else if (cnt > 5) s++; } else { prev = d; cnt = 1; }
          }
          s += 40 * (line.split('101110100000').length - 1 + line.split('000010111010').length - 1);
        }
        return s;
      }
      p += runs(function (a, b) { return mod[a][b]; });
      p += runs(function (a, b) { return mod[b][a]; });
      for (r = 0; r < size - 1; r++) for (c = 0; c < size - 1; c++) {
        var q = mod[r][c]; if (q === mod[r][c + 1] && q === mod[r + 1][c] && q === mod[r + 1][c + 1]) p += 3;
      }
      for (r = 0; r < size; r++) for (c = 0; c < size; c++) if (mod[r][c]) dark++;
      p += Math.floor(Math.abs(dark * 20 - size * size * 10) / (size * size)) * 10;
      return p;
    }
    var best = 0, bestP = Infinity;
    for (i = 0; i < 8; i++) {
      applyMask(i); formatBits(i);
      var pn = penalty(); if (pn < bestP) { bestP = pn; best = i; }
      applyMask(i); // balik (XOR)
    }
    applyMask(best); formatBits(best);
    return mod;
  }

  function draw(canvas, text, px) {
    var m = matrix(text), n = m.length, quiet = 4, scale = Math.max(1, Math.floor((px || 300) / (n + quiet * 2)));
    var total = (n + quiet * 2) * scale;
    canvas.width = canvas.height = total;
    var g = canvas.getContext('2d');
    g.fillStyle = '#fff'; g.fillRect(0, 0, total, total);
    g.fillStyle = '#000';
    for (var y = 0; y < n; y++) for (var x = 0; x < n; x++) if (m[y][x]) g.fillRect((x + quiet) * scale, (y + quiet) * scale, scale, scale);
  }
  w.KMPQR = { matrix: matrix, draw: draw };
  if (typeof module !== 'undefined') module.exports = w.KMPQR;
})(typeof window !== 'undefined' ? window : (typeof globalThis !== 'undefined' ? globalThis : this));
