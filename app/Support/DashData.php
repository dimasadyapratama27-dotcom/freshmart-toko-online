<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

class DashData
{
    public static function months(int $n = 6): array
    {
        $names = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $out = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $out[] = ['key' => $d->format('Y-m'), 'label' => $names[$d->month - 1]];
        }

        return $out;
    }

    public static function labels(): array
    {
        return array_column(self::months(), 'label');
    }

    /** Jumlahkan nilai per bulan (6 bulan terakhir). */
    public static function bucket($rows, callable $date, callable $val): array
    {
        $acc = array_fill_keys(array_column(self::months(), 'key'), 0);
        foreach ($rows as $r) {
            $k = $date($r)->format('Y-m');
            if (isset($acc[$k])) {
                $acc[$k] += $val($r);
            }
        }

        return array_values($acc);
    }

    public static function delta(array $v): ?int
    {
        $n = count($v);

        return $n > 1 && $v[$n - 2] > 0 ? (int) round(($v[$n - 1] - $v[$n - 2]) / $v[$n - 2] * 100) : null;
    }

    public static function short($n): string
    {
        $n = (int) $n;
        if ($n >= 1000000) {
            return 'Rp '.rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',').' jt';
        }

        return $n >= 1000 ? 'Rp '.round($n / 1000).' rb' : 'Rp '.$n;
    }

    public static function juta(array $v): array
    {
        return array_map(fn ($x) => round($x / 1000000, 1), $v);
    }

    private static function stat(string $label, $value, ?int $delta, string $icon): array
    {
        return ['label' => $label, 'value' => $value, 'delta' => $delta, 'icon' => $icon];
    }

    public static function icon(string $t): string
    {
        if (strpos($t, 'Pesanan') !== false) {
            return '🧾';
        }
        if (strpos($t, 'Mitra') !== false) {
            return '🤝';
        }
        if (strpos($t, 'Pembayaran') !== false) {
            return '💳';
        }
        if (stripos($t, 'jemput') !== false) {
            return '📦';
        }
        if (stripos($t, 'Pengiriman') !== false || stripos($t, 'antar') !== false) {
            return '🚚';
        }

        return '🔔';
    }

    public static function logItems(Collection $logs): array
    {
        return $logs->map(fn ($l) => ['icon' => self::icon($l->text), 'title' => $l->text, 'sub' => $l->created_at->diffForHumans()])->values()->all();
    }

    private static function hero(User $u, string $title, string $text, ?array $btn, string $emoji, bool $baked = false): array
    {
        // $baked = true: teks & tombol sudah menjadi bagian dari gambar banner (admin, driver), tampilkan gambar apa adanya.
        return ['title' => $title, 'text' => $text, 'btn' => $btn, 'emoji' => $emoji, 'baked' => $baked, 'img' => site_img('dash/hero-'.$u->role)];
    }

    public static function for(User $u): array
    {
        if ($u->role === 'admin') {
            return self::admin($u);
        }
        if ($u->isMitra()) {
            return self::mitra($u);
        }
        if ($u->role === 'driver') {
            return self::driver($u);
        }
        abort(403, 'Peran akun ini sudah tidak digunakan. Hubungi admin.');
    }

    private static function admin(User $u): array
    {
        $paid = Order::where('payment_status', 'paid')->get();
        $sales = self::bucket($paid, fn ($o) => $o->created_at, fn ($o) => $o->total);
        $cnt = self::bucket(Order::get(), fn ($o) => $o->created_at, fn () => 1);

        return [
            'hero' => self::hero($u, 'Selamat Datang, Admin!', 'Kelola sistem '.config('kmp.name').' dengan mudah dan efisien.', ['Lihat Detail', route('dash.report')], '👨‍💻', true),
            'stats' => [
                self::stat('Total Mitra', Partner::count(), null, '🤝'),
                self::stat('Total Produk', number_format(Product::count(), 0, ',', '.'), null, '📦'),
                self::stat('Total Pesanan', Order::count(), self::delta($cnt), '🛒'),
                self::stat('Total Pendapatan', rp($paid->sum('total')), self::delta($sales), '💰'),
            ],
            'panels' => [
                ['show' => 'd', 'type' => 'line', 'title' => 'Tren Penjualan', 'labels' => self::labels(), 'series' => [
                    ['name' => 'Penjualan', 'color' => '#0b6b4d', 'values' => self::juta($sales)],
                    ['name' => 'Pesanan', 'color' => '#8be04e', 'values' => $cnt],
                ]],
                ['show' => 'd', 'type' => 'list', 'title' => 'Aktivitas Terbaru', 'link' => ['Lihat Semua', route('dash.activity')], 'items' => self::logItems(ActivityLog::latest()->take(4)->get())],
                ['show' => 'm', 'type' => 'menu', 'title' => 'Menu Utama'],
                ['show' => 'm', 'type' => 'banner', 'title' => config('kmp.name'), 'text' => 'Belanja Segar, Hidup Lebih Sehat', 'btn' => ['Lihat Detail', route('dash.report')], 'emoji' => '🌾', 'img' => site_img('dash/banner-admin'), 'baked' => true],
            ],
        ];
    }

    private static function mitra(User $u): array
    {
        $group = config('dash.mitra_group.'.$u->role);
        $p = $u->partner;
        $hero = self::hero($u, 'Selamat Datang, '.($p ? $p->name : $u->name).'!', 'Bersama meningkatkan usaha '.$group.'.', null, config('dash.banners.'.$u->role.'.1', '🌾'));
        if (! $p) {
            return ['hero' => $hero, 'stats' => [], 'panels' => [['show' => 'all', 'type' => 'note', 'text' => 'Akun ini belum dihubungkan dengan data mitra. Hubungi admin.']]];
        }
        $items = $p->soldItems();
        $sales = (int) $items->sum(fn ($i) => $i->price * $i->qty);
        $monthly = self::bucket($items, fn ($i) => $i->order->created_at, fn ($i) => $i->qty);
        $top = [];
        foreach ($items->groupBy('product_id')->map(fn ($g) => ['pid' => $g->first()->product_id, 'name' => $g->first()->name, 'sold' => $g->sum('qty')])->sortByDesc('sold')->take(3) as $t) {
            $pr = Product::find($t['pid']);
            $top[] = ['title' => $t['name'], 'sub' => $t['sold'].' terjual', 'img' => $pr ? $pr->image_url : null, 'emoji' => ($pr && $pr->emoji) ? $pr->emoji : '🛒'];
        }
        $mine = $p->products()->latest()->take(4)->get()->map(fn ($x) => ['title' => $x->name, 'sub' => rp($x->price).'/'.$x->unit, 'img' => $x->image_url, 'emoji' => $x->emoji ?: '🛒'])->values()->all();

        return [
            'hero' => $hero,
            'stats' => [
                self::stat('Total Produk', $p->products()->count(), null, '📦'),
                self::stat('Pesanan', $items->pluck('order_id')->unique()->count(), null, '🧾'),
                self::stat('Penjualan', self::short($sales), null, '💰'),
            ],
            'panels' => [
                ['show' => 'd', 'type' => 'info', 'rows' => [['Nama Mitra', $p->name], ['Alamat', $p->location], ['Deskripsi', $p->description ?: '-']]],
                ['show' => 'd', 'type' => 'top', 'title' => 'Produk Terlaris', 'items' => $top],
                ['show' => 'd', 'type' => 'bars', 'title' => 'Penjualan Bulanan', 'labels' => self::labels(), 'series' => [['name' => 'Terjual', 'color' => '#0b8a5f', 'values' => $monthly]]],
                ['show' => 'm', 'type' => 'products', 'title' => 'Produk Saya', 'link' => ['Lihat Semua', route('dash.products.index')], 'items' => $mine],
            ],
        ];
    }

    private static function driver(User $u): array
    {
        $fee = (int) setting('driver_fee', 10000);
        $picks = Order::where('driver_id', $u->id)->whereNull('pickup_at')->whereIn('status', ['diproses', 'dikirim'])->get();
        $sends = Order::where('driver_id', $u->id)->whereNotNull('pickup_at')->whereIn('status', ['diproses', 'dikirim'])->get();
        $today = date('Y-m-d');
        $done = Order::where('pickup_driver_id', $u->id)->whereDate('pickup_at', $today)->count()
            + Order::where('driver_id', $u->id)->whereDate('delivered_at', $today)->count();
        $tasks = [];
        foreach ($sends as $o) {
            $tasks[] = ['icon' => '🚚', 'title' => 'Antar Pesanan', 'sub' => $o->address];
        }
        foreach ($picks as $o) {
            $tasks[] = ['icon' => '📦', 'title' => 'Jemput Pesanan', 'sub' => '#'.$o->code];
        }
        $first = $sends->first();

        return [
            'hero' => self::hero($u, 'Selamat Datang, Driver!', 'Siap mengantar pesanan dengan aman.', ['Lihat Tugas', route('dash.driver.deliveries')], '🛵', true),
            'stats' => [
                self::stat('Tugas Hari Ini', $picks->count() + $sends->count() + $done, null, '📋'),
                self::stat('Pengantaran', $done, null, '✅'),
                self::stat('Pendapatan', rp($done * $fee), null, '💰'),
            ],
            'panels' => [
                ['show' => 'all', 'type' => 'tasks', 'title' => 'Tugas Hari ini', 'link' => ['Lihat Semua', route('dash.driver.deliveries')], 'items' => array_slice($tasks, 0, 4),
                    'nav' => $first ? maps_nav_url($first->lat, $first->lng, (string) $first->address) : null],
                ['show' => 'd', 'type' => 'map', 'title' => 'Lokasi Pengantaran'],
            ],
        ];
    }
}
