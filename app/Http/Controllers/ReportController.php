<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Finance;
use App\Models\Order;
use App\Models\Partner;
use App\Models\User;
use App\Support\DashData;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends DashBase
{
    public function index(Request $r)
    {
        $u = Auth::user();
        if ($u->isMitra()) {
            return $this->mitraReport();
        }
        $t = $r->query('tab');
        $tab = in_array($t, ['finance', 'activity'], true) ? $t : 'sales';
        $tabs = ['type' => 'tabs', 'items' => [
            ['Penjualan', route('dash.report'), $tab === 'sales'],
            ['Keuangan', route('dash.report', ['tab' => 'finance']), $tab === 'finance'],
            ['Aktivitas', route('dash.report', ['tab' => 'activity']), $tab === 'activity'],
        ]];
        if ($tab === 'finance') {
            return $this->finance($tabs);
        }
        if ($tab === 'activity') {
            return $this->page('Laporan', [$tabs, $this->logTable(100)], 'Riwayat aktivitas sistem.');
        }

        return $this->sales($tabs);
    }

    private function sales(array $tabs)
    {
        $paid = Order::query()->where('payment_status', 'paid')->get();
        $rev = DashData::bucket($paid, fn ($o) => $o->created_at, fn ($o) => $o->total);
        $cnt = DashData::bucket($paid, fn ($o) => $o->created_at, fn () => 1);
        $rows = [];
        foreach (DashData::labels() as $i => $l) {
            $rows[] = [$l, $cnt[$i], rp($rev[$i]), $cnt[$i] ? rp(intdiv($rev[$i], $cnt[$i])) : '-'];
        }
        $com = (int) setting('commission', 10);
        $byPartner = [];
        foreach (Partner::query()->orderBy('id')->get() as $p) {
            $it = $p->soldItems();
            $rv = (int) $it->sum(fn ($i) => $i->price * $i->qty);
            $byPartner[] = [$p->name, $it->sum('qty'), rp($rv), rp(intdiv($rv * $com, 100))];
        }

        return $this->page('Laporan', [
            $tabs,
            ['type' => 'chart', 'chart' => ['type' => 'line', 'title' => 'Penjualan (juta Rupiah)', 'labels' => DashData::labels(), 'series' => [['name' => 'Penjualan', 'color' => '#0b6b4d', 'values' => DashData::juta($rev)]]]],
            ['type' => 'table', 'title' => 'Penjualan per Bulan', 'cols' => ['Bulan', 'Pesanan Lunas', 'Pendapatan', 'Rata-rata/Pesanan'], 'rows' => $rows],
            ['type' => 'table', 'title' => 'Penjualan per Mitra', 'cols' => ['Mitra', 'Terjual', 'Pendapatan', 'Komisi FreshMart ('.$com.'%)'], 'rows' => $byPartner],
        ], 'Berdasarkan pesanan yang sudah dibayar (6 bulan terakhir).');
    }

    private function finance(array $tabs)
    {
        $in = Finance::query()->where('type', 'masuk')->get();
        $out = Finance::query()->where('type', 'keluar')->get();
        $d = fn ($f) => Carbon::parse($f->occurred_on);
        $a = DashData::bucket($in, $d, fn ($f) => $f->amount);
        $b = DashData::bucket($out, $d, fn ($f) => $f->amount);
        $rows = [];
        foreach (DashData::labels() as $i => $l) {
            $rows[] = [$l, rp($a[$i]), rp($b[$i]), rp($a[$i] - $b[$i])];
        }

        return $this->page('Laporan', [
            $tabs,
            ['type' => 'chart', 'chart' => ['type' => 'bars', 'title' => 'Pemasukan vs Pengeluaran (juta Rupiah)', 'labels' => DashData::labels(), 'series' => [
                ['name' => 'Pemasukan', 'color' => '#0b8a5f', 'values' => DashData::juta($a)], ['name' => 'Pengeluaran', 'color' => '#f5b81c', 'values' => DashData::juta($b)],
            ]]],
            ['type' => 'table', 'title' => 'Keuangan per Bulan', 'cols' => ['Bulan', 'Pemasukan', 'Pengeluaran', 'Selisih'], 'rows' => $rows],
        ], 'Ringkasan kas FreshMart 6 bulan terakhir.', [
            ['label' => 'Total Pemasukan', 'value' => rp($in->sum('amount')), 'icon' => '📥'], ['label' => 'Total Pengeluaran', 'value' => rp($out->sum('amount')), 'icon' => '📤'],
        ]);
    }

    private function logTable(int $n): array
    {
        $logs = ActivityLog::query()->latest()->take($n)->get();
        $names = User::query()->whereIn('id', $logs->pluck('user_id')->filter()->values()->all())->pluck('name', 'id')->all();
        $rows = $logs->map(fn ($l) => [$l->created_at->format('d M Y H:i'), $names[$l->user_id] ?? 'Sistem', $l->text])->values()->all();

        return ['type' => 'table', 'cols' => ['Waktu', 'Pengguna', 'Aktivitas'], 'rows' => $rows, 'empty' => 'Belum ada aktivitas.'];
    }

    /** Log Aktivitas (Admin). */
    public function activity(Request $r)
    {
        return $this->page('Log Aktivitas', [$this->logTable(150)], 'Catatan aktivitas penting di toko dan dasbor.');
    }

    private function mitraReport()
    {
        $p = $this->partner();
        $items = $p->soldItems();
        $com = (int) setting('commission', 10);
        $qty = DashData::bucket($items, fn ($i) => $i->order->created_at, fn ($i) => $i->qty);
        $rev = DashData::bucket($items, fn ($i) => $i->order->created_at, fn ($i) => $i->price * $i->qty);
        $rows = [];
        foreach (DashData::labels() as $i => $l) {
            $rows[] = [$l, $qty[$i], rp($rev[$i]), rp(intdiv($rev[$i] * (100 - $com), 100))];
        }
        $byProduct = $items->groupBy('product_id')->map(fn ($g) => [$g->first()->name, $g->sum('qty'), rp($g->sum(fn ($i) => $i->price * $i->qty))])
            ->sortByDesc(1)->values()->all();

        return $this->page('Laporan', [
            ['type' => 'chart', 'chart' => ['type' => 'bars', 'title' => 'Barang Terjual per Bulan', 'labels' => DashData::labels(), 'series' => [['name' => 'Terjual', 'color' => '#0b8a5f', 'values' => $qty]]]],
            ['type' => 'table', 'title' => 'Penjualan per Bulan', 'cols' => ['Bulan', 'Terjual', 'Pendapatan', 'Bersih (setelah komisi '.$com.'%)'], 'rows' => $rows],
            ['type' => 'table', 'title' => 'Per Produk', 'cols' => ['Produk', 'Terjual', 'Pendapatan'], 'rows' => $byProduct],
        ], 'Laporan penjualan produk '.$p->name.' (tanpa data pembeli).');
    }
}
