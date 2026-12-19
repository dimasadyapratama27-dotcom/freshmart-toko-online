<?php

/**
 * Fungsi bantu global FreshMart.
 * Dimuat dari App\Providers\AppServiceProvider::register().
 */

use App\Models\ActivityLog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/** Format rupiah: 12000 -> "Rp 12.000". */
function rp($n): string
{
    return 'Rp '.number_format((int) $n, 0, ',', '.');
}

/** Catat aktivitas (tampil di Log Aktivitas dan Notifikasi). */
function log_activity(string $text, ?int $partnerId = null): void
{
    ActivityLog::create(['user_id' => auth()->id(), 'partner_id' => $partnerId, 'text' => $text]);
}

/** Baca pengaturan sistem dari tabel settings. */
function setting(string $key, $default = null)
{
    try {
        $v = DB::table('settings')->where('key', $key)->value('value');

        return $v !== null ? $v : $default;
    } catch (Throwable $e) {
        return $default;
    }
}

/** Simpan pengaturan sistem (insert atau update). */
function setting_put(string $key, $value): void
{
    DB::table('settings')->updateOrInsert(['key' => $key], ['value' => (string) $value]);
}

/** Cari gambar di public/images (jpg, jpeg, png, webp, svg). Mengembalikan URL atau null. */
function site_img(string $name): ?string
{
    // Gambar kategori yang diunggah admin (public/uploads/categories/cat-<slug>.<ext>) didahulukan.
    if (str_starts_with($name, 'cat-')) {
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $ext) {
            $f = public_path("uploads/categories/{$name}.{$ext}");
            if (is_file($f)) {
                return asset("uploads/categories/{$name}.{$ext}").'?v='.filemtime($f);
            }
        }
    }
    foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $ext) {
        if (is_file(public_path("images/{$name}.{$ext}"))) {
            return asset("images/{$name}.{$ext}");
        }
    }

    return null;
}

/** Simpan file unggahan ke public/uploads/<dir>. Mengembalikan path relatif (mis. "products/abc.jpg"). */
function store_upload(UploadedFile $file, string $dir, ?string $baseName = null): string
{
    $ext = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');
    $name = ($baseName ?? bin2hex(random_bytes(8))).'.'.$ext;
    $file->move(public_path('uploads/'.$dir), $name);

    return $dir.'/'.$name;
}

/** Hapus file unggahan (path relatif terhadap public/uploads). */
function delete_upload(?string $rel): void
{
    if ($rel && ! str_contains($rel, '..')) {
        $f = public_path('uploads/'.$rel);
        if (is_file($f)) {
            @unlink($f);
        }
    }
}

function pay_icon(array $p, string $cls = ''): string
{
    if (! empty($p['img'])) {
        return '<span class="pay-ico logo '.e($cls).'"><img src="'.e(asset($p['img'])).'" alt="'.e($p['label'] ?? '').'"></span>';
    }
    return '<span class="pay-ico '.e($cls).'" style="background:'.e($p['bg'] ?? '#dff3e6').'">'.ui_icon($p['icon'] ?? '💳').'</span>';
}

function wished_ids(): array
{
    static $ids = null;
    if ($ids === null) {
        $ids = [];
        if (auth()->check()) {
            foreach (DB::table('wishlists')->where('user_id', auth()->id())->pluck('product_id') as $pid) {
                $ids[(int) $pid] = true;
            }
        }
    }

    return $ids;
}

function qris_crc16(string $s): int
{
    $c = 0xFFFF;
    for ($i = 0, $n = strlen($s); $i < $n; $i++) {
        $c ^= ord($s[$i]) << 8;
        for ($j = 0; $j < 8; $j++) {
            $c = ($c & 0x8000) ? ((($c << 1) ^ 0x1021) & 0xFFFF) : (($c << 1) & 0xFFFF);
        }
    }

    return $c;
}

function qris_dynamic(string $static, int $amount): string
{
    $static = trim($static);
    $items = [];
    $i = 0;
    $n = strlen($static);
    while ($i + 4 <= $n) {
        $tag = substr($static, $i, 2);
        $len = (int) substr($static, $i + 2, 2);
        $val = substr($static, $i + 4, $len);
        $i += 4 + $len;
        if ($tag === '63' || $tag === '54') {
            continue;
        }
        if ($tag === '01') {
            $val = '12';
        }
        $items[] = [$tag, $val];
    }
    $amt = (string) max(0, $amount);
    $parts = [];
    $added = false;
    foreach ($items as [$t, $v]) {
        if (! $added && strcmp($t, '54') > 0) {
            $parts[] = '54'.sprintf('%02d', strlen($amt)).$amt;
            $added = true;
        }
        $parts[] = $t.sprintf('%02d', strlen($v)).$v;
    }
    if (! $added) {
        $parts[] = '54'.sprintf('%02d', strlen($amt)).$amt;
    }
    $body = implode('', $parts).'6304';

    return $body.strtoupper(sprintf('%04x', qris_crc16($body)));
}

function leaflet_assets(): string
{
    static $done = false;
    if ($done) {
        return '';
    }
    $done = true;

    return '<link rel="stylesheet" href="'.e(asset('vendor/leaflet/leaflet.css')).'">'
        .'<script src="'.e(asset('vendor/leaflet/leaflet.js')).'"></script>'
        .'<script src="'.e(asset('js/geo.js')).'"></script>';
}

function maps_nav_url($lat, $lng, ?string $address = null): string
{
    if (is_numeric($lat) && is_numeric($lng) && ((float) $lat !== 0.0 || (float) $lng !== 0.0)) {
        return 'https://www.google.com/maps/dir/?api=1&travelmode=driving&destination='.rtrim(rtrim(sprintf('%.7F', (float) $lat), '0'), '.').','.rtrim(rtrim(sprintf('%.7F', (float) $lng), '0'), '.');
    }

    return 'https://www.google.com/maps/search/?api=1&query='.urlencode((string) $address);
}

function map_marker(string $type, $lat, $lng, string $title, string $text = '', ?string $url = null): array
{
    return ['type' => $type, 'lat' => (float) $lat, 'lng' => (float) $lng, 'title' => $title, 'text' => $text, 'url' => $url];
}

function store_marker(): array
{
    $s = config('kmp.store');

    return map_marker('store', $s['lat'], $s['lng'], (string) $s['name'], (string) $s['address'], maps_nav_url($s['lat'], $s['lng']));
}

function icon_svg(string $n, string $cls = ''): string
{
    static $paths = [

 'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
 'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
 'cart' => '<path d="M8.3 8.6 10.6 3.8M15.7 8.6 13.4 3.8"/><rect x="3" y="8.6" width="18" height="3.2" rx="1"/><path d="M4.6 11.8l1.3 7.4a1.4 1.4 0 0 0 1.4 1.2h9.4a1.4 1.4 0 0 0 1.4-1.2l1.3-7.4"/><path d="M9.7 11.8v8.6M14.3 11.8v8.6M5.3 15.2h13.4"/>',
 'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
 'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
 'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
 'left' => '<path d="m15 6-6 6 6 6"/>',
 'right' => '<path d="m9 6 6 6-6 6"/>',
 'down' => '<path d="m6 9 6 6 6-6"/>',
 'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
 'lock' => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
 'eye' => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
 'home' => '<path d="m3 11 9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
 'shield' => '<path d="M12 3 4 6v6c0 4.5 3.2 8 8 9 4.8-1 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
 'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
 'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
 'tag' => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9z"/><circle cx="8" cy="8" r="1.5"/>',
 'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17.5" cy="9" r="2.5"/><path d="M17 14.5a5 5 0 0 1 4.5 5"/>',
 'store' => '<path d="M3 9 5 4h14l2 5"/><path d="M4 9v11h16V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>',
 'box' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9z"/><path d="M12 12v9M4 7.5 12 12l8-4.5"/>',
 'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/>',
 'truck' => '<path d="M2 6h11v10H2zM13 10h4l3 3v3h-7"/><circle cx="6.5" cy="18" r="1.8"/><circle cx="16.5" cy="18" r="1.8"/>',
 'card' => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/>',
 'percent' => '<path d="M19 5 5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
 'chart' => '<path d="M4 20V4M4 20h16"/><path d="m7 15 4-5 3 3 5-7"/>',
 'history' => '<path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 2"/>',
 'sliders' => '<path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/>',
 'cog' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/>',
 'bell' => '<path d="M6 17V11a6 6 0 0 1 12 0v6l2 2H4z"/><path d="M10 21a2 2 0 0 0 4 0"/>',
 'megaphone' => '<path d="M3 11v3h4l8 5V6L7 11z"/><path d="M18 9a4 4 0 0 1 0 6"/>',
 'wallet' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M3 7a2 2 0 0 1 2-2h13v2"/><circle cx="16.5" cy="13.5" r="1.2"/>',
 'warehouse' => '<path d="M3 21V9l9-5 9 5v12"/><path d="M8 21v-7h8v7M8 17h8"/>',
 'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>',
 'car' => '<path d="M4 16v-5l2-5h12l2 5v5z"/><circle cx="8" cy="17" r="1.6"/><circle cx="16" cy="17" r="1.6"/>',
 'plus' => '<path d="M12 5v14M5 12h14"/>',
 'minus' => '<path d="M5 12h14"/>',
 'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
 'bag' => '<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
 'pin' => '<path d="M12 21.5s-7-6.2-7-11.5a7 7 0 0 1 14 0c0 5.3-7 11.5-7 11.5z"/><circle cx="12" cy="10" r="2.7"/>',
 'out' => '<path d="M15 4h4a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1h-4M10 8l-4 4 4 4M6 12h10"/>',
 'trash' => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>',
 'handshake' => '<path d="m2 12 4-4 4 1 3-2 4 3 5-1"/><path d="m2 12 6 6a2 2 0 0 0 3 0l1-1 1 1a2 2 0 0 0 3 0l6-6"/><path d="m11 9 4 3"/>',
 'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
 'check-circle' => '<circle cx="12" cy="12" r="9"/><path d="m8 12.5 3 3 5-6"/>',
 'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
 'heart' => '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
 'heart-fill' => '<path fill="currentColor" d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/>',
 'help' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.5 2.5 0 1 1 3.5 2.3c-.7.4-1 .9-1 1.7M12 17h.01"/>',
 'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
 'inbox' => '<path d="M12 3v11M8 10l4 4 4-4"/><path d="M4 14v5a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-5"/>',
 'outbox' => '<path d="M12 14V3M8 7l4-4 4 4"/><path d="M4 14v5a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-5"/>',
 'bank' => '<path d="M3 10 12 4l9 6zM5 10v8M9.5 10v8M14.5 10v8M19 10v8M3 20h18"/>',
 'cash' => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.8"/><path d="M6 9v.01M18 15v.01"/>',
 'laptop' => '<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>',
 'leaf' => '<path d="M5 19c0-8 5-13 15-14 0 10-5 15-13 15"/><path d="M5 19c2-5 5-8 9-10"/>',
 'copy' => '<rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/>',
 'star' => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
    ];

    return '<svg class="ico'.($cls ? ' '.e($cls) : '').'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($paths[$n] ?? '').'</svg>';
}

function ui_icon($v, string $cls = ''): string
{
    $s = trim((string) $v);
    if ($s === '') {
        return '';
    }
    static $map = [
        '💰' => 'wallet', '👛' => 'wallet', '📦' => 'box', '🧾' => 'receipt', '🤝' => 'handshake', '🛒' => 'cart', '💳' => 'card',
        '🚚' => 'truck', '🛵' => 'truck', '🔔' => 'bell', '✅' => 'check-circle', '✓' => 'check', '✕' => 'x', '📋' => 'clipboard',
        '🏦' => 'bank', '💵' => 'cash', '📅' => 'calendar', '🗓' => 'calendar', '👥' => 'users', '📥' => 'inbox', '📤' => 'outbox',
        '👨‍💻' => 'laptop', '👩' => 'user', '👨' => 'user', '🌾' => 'leaf', '🌿' => 'leaf', '🔒' => 'lock', '🗑' => 'trash',
        '🏠' => 'home', '♡' => 'heart', '♥' => 'heart-fill', '⚙' => 'cog', '❓' => 'help', '📍' => 'pin', '🏪' => 'store',
    ];
    $key = preg_replace('/\x{FE0F}/u', '', $s);
    if (isset($map[$key])) {
        return icon_svg($map[$key], $cls);
    }
    // Hanya emoji/simbol (tanpa huruf/angka) -> ikon daun; selain itu tampilkan sebagai teks.
    if (! preg_match('/[\p{L}\p{N}]/u', $s) && preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', $s)) {
        return icon_svg('leaf', $cls);
    }

    return e($s);
}

function social_svg(string $n): string
{
    static $svg = [
        'wa' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><g transform="translate(6 6) scale(.5)"><path fill="#fff" d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></g>',
        'ig' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="#fff" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="#fff" stroke-width="2"/><circle cx="17.4" cy="6.6" r="1.2" fill="#fff"/>',
        'tt' => '<path fill="#fff" d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>',
        'fb' => '<path fill="#fff" d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'yt' => '<rect x="2.5" y="5.5" width="19" height="13" rx="4" fill="#fff"/><path d="M10 9.2v5.6l5-2.8z" fill="#ff0000"/>',
    ];

    return isset($svg[$n]) ? '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">'.$svg[$n].'</svg>' : '';
}

function social_url(string $k): string
{
    $v = (string) config('kmp.social.'.$k, '');

    return $v !== '' ? $v : '#';
}

/** URL aset + versi (waktu ubah file) agar cache browser ikut diperbarui. */
function asset_v(string $path): string
{
    $f = public_path($path);

    return asset($path).'?v='.(is_file($f) ? filemtime($f) : time());
}
