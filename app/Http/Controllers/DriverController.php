<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\DashData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends DashBase
{
    private function fee(): int { return (int) setting('driver_fee', 10000); }

    private function own(Order $o, string $col): void
    {
        abort_unless($o->$col === Auth::id(), 403, 'Tugas ini bukan untuk Anda.');
    }

    /** Halaman Tugas: tugas saya (jemput di mitra, singgah di toko, antar ke pembeli) dan tugas yang tersedia untuk diambil. */
    public function deliveries(Request $r)
    {
        $markers = [];
        $noPin = [];
        $mine = Order::query()->where('driver_id', Auth::id())->whereIn('status', ['diproses', 'dikirim'])->orderBy('id')->get()->map(function ($o) use (&$markers, &$noPin) {
            if (! $o->pickup_at) {
                $where = 'Jemput di: '.$this->partnerNames($o, true);
                if ($o->ready_at) {
                    $status = $this->pill('Jemput di mitra', 'st-diproses');
                    $act = [['label' => 'Selesai Jemput', 'url' => route('dash.driver.pickups.done', $o), 'method' => 'PATCH', 'class' => 'btn-mini']];
                } else {
                    $status = $this->pill('Menunggu barang siap', 'st-menunggu');
                    $act = [];
                }
            } else {
                $where = $o->address;
                $act = [$o->status === 'diproses'
                    ? ['label' => 'Mulai Antar', 'url' => route('dash.driver.start', $o), 'method' => 'PATCH', 'class' => 'btn-mini']
                    : ['label' => 'Selesai', 'url' => route('dash.driver.finish', $o), 'method' => 'PATCH', 'class' => 'btn-mini']];
                $nav = maps_nav_url($o->lat, $o->lng, (string) $o->address);
                $act[] = ['label' => 'Navigasi', 'url' => $nav, 'method' => 'GET'];
                if ($o->lat !== null && $o->lng !== null) {
                    $markers[] = map_marker('customer', $o->lat, $o->lng, $o->name.' · '.$o->code, $o->address, $nav);
                } else {
                    $noPin[] = $o->code;
                }
                $status = $o->status === 'diproses' ? $this->pill('Siap diantar', 'st-diproses') : $this->statusPill($o->status);
            }

            return [$o->code, $where, $o->items->sum('qty').' item', $o->payment === 'cod' ? 'COD '.rp($o->total) : 'Lunas', $status, ['actions' => $act]];
        })->values()->all();

        $open = Order::query()->where('status', 'diproses')->whereNull('driver_id')->whereNull('pickup_at')->whereNotNull('ready_at')->orderBy('id')->get()->map(fn ($o) => [
            $o->code, $this->partnerNames($o, true), $this->itemsText($o), $o->created_at->format('d M Y'),
            ['actions' => [['label' => 'Ambil', 'url' => route('dash.driver.claim', $o), 'method' => 'PATCH', 'class' => 'btn-mini']]],
        ])->values()->all();

        $mapBlock = [];
        if ($markers) {
            // Peta tampil setelah barang dijemput (alamat pembeli juga baru tampil saat itu).
            array_unshift($markers, store_marker());
            $mapBlock[] = ['type' => 'geomap', 'title' => 'Peta Pengantaran', 'markers' => $markers,
                'note' => $noPin ? 'Pembeli belum menandai titik di peta untuk: '.implode(', ', $noPin).'. Tombol Navigasi memakai alamat tulisan.' : null];
        }

        return $this->page('Tugas', array_merge($mapBlock, [
            ['type' => 'table', 'title' => 'Tugas Saya', 'cols' => ['Kode', 'Lokasi', 'Barang', 'Tagihan', 'Status', 'Aksi'], 'rows' => $mine, 'empty' => 'Belum ada tugas yang Anda ambil.'],
            ['type' => 'table', 'title' => 'Tugas Tersedia', 'cols' => ['Kode', 'Mitra (lokasi jemput)', 'Barang', 'Tanggal', 'Aksi'], 'rows' => $open, 'empty' => 'Belum ada pesanan yang barangnya siap dijemput.'],
        ]), 'Ambil pesanan yang barangnya sudah siap, jemput di mitra, lalu antar ke pembeli. Alamat pembeli tampil setelah barang dijemput.');
    }

    /** Ambil tugas. Satu pesanan hanya bisa diambil satu driver: pembaruan bersyarat mencegah dua driver mengambil bersamaan. */
    public function claim(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $n = Order::where('id', $order->id)
            ->where('status', 'diproses')
            ->whereNull('driver_id')
            ->whereNull('pickup_at')
            ->whereNotNull('ready_at')
            ->update(['pickup_driver_id' => Auth::id(), 'driver_id' => Auth::id(), 'updated_at' => now()]);
        if ($n < 1) {
            return back()->withErrors(['task' => 'Pesanan ini sudah diambil driver lain atau tidak tersedia lagi.']);
        }
        log_activity(Auth::user()->name.' mengambil pesanan #'.$order->code);

        return back()->with('ok', 'Pesanan diambil. Silakan jemput barang di mitra.');
    }

    public function donePickup(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $this->own($order, 'driver_id');
        abort_unless($order->status === 'diproses' && ! $order->pickup_at, 422, 'Pesanan ini tidak sedang menunggu penjemputan.');
        abort_unless($order->ready_at, 422, 'Mitra belum menandai barang siap dijemput.');
        $order->update(['pickup_at' => now()]);
        log_activity('Barang dijemput dari mitra #'.$order->code);

        return back()->with('ok', 'Penjemputan selesai. Silakan antar ke pembeli.');
    }

    public function start(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $this->own($order, 'driver_id');
        abort_unless($order->pickup_at, 422, 'Barang belum dijemput.');
        abort_unless($order->status === 'diproses', 422, 'Pesanan ini tidak sedang menunggu diantar.');
        $order->update(['status' => 'dikirim', 'shipped_at' => now(), 'courier' => 'Kurir FreshMart - '.Auth::user()->name]);
        log_activity('Pengiriman dimulai #'.$order->code);

        return back()->with('ok', 'Pengantaran dimulai');
    }

    public function finish(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $this->own($order, 'driver_id');
        abort_unless($order->status === 'dikirim', 422, 'Pesanan belum dalam pengantaran.');
        $d = ['status' => 'selesai', 'delivered_at' => now()];
        if ($order->payment === 'cod' && $order->payment_status !== 'paid') {
            $d += ['payment_status' => 'paid', 'paid_at' => now()];
        }
        $order->update($d);
        log_activity('Pesanan #'.$order->code.' sampai di tujuan');

        return back()->with('ok', 'Pesanan selesai diantar');
    }

    public function history(Request $r)
    {
        $fee = $this->fee();
        $rows = [];
        foreach (Order::query()->where('pickup_driver_id', Auth::id())->whereNotNull('pickup_at')->get() as $o) {
            $rows[] = ['t' => $o->pickup_at->toDateTimeString(), 'r' => ['Jemput', $o->code, $o->pickup_at->format('d M Y H:i'), rp($fee)]];
        }
        foreach (Order::query()->where('driver_id', Auth::id())->whereNotNull('delivered_at')->get() as $o) {
            $rows[] = ['t' => $o->delivered_at->toDateTimeString(), 'r' => ['Antar', $o->code, $o->delivered_at->format('d M Y H:i'), rp($fee)]];
        }
        usort($rows, fn ($a, $b) => strcmp($b['t'], $a['t']));
        $rows = array_map(fn ($x) => $x['r'], array_slice($rows, 0, 100));

        return $this->page('Riwayat', [['type' => 'table', 'cols' => ['Jenis', 'Kode', 'Selesai', 'Upah'], 'rows' => $rows, 'empty' => 'Belum ada riwayat.']]);
    }

    public function earnings(Request $r)
    {
        $fee = $this->fee();
        $picks = Order::query()->where('pickup_driver_id', Auth::id())->whereNotNull('pickup_at')->get();
        $sends = Order::query()->where('driver_id', Auth::id())->whereNotNull('delivered_at')->get();
        $a = DashData::bucket($picks, fn ($o) => $o->pickup_at, fn () => 1);
        $b = DashData::bucket($sends, fn ($o) => $o->delivered_at, fn () => 1);
        $rows = [];
        foreach (DashData::labels() as $i => $l) {
            $rows[] = [$l, $a[$i], $b[$i], rp(($a[$i] + $b[$i]) * $fee)];
        }
        $today = $picks->filter(fn ($o) => $o->pickup_at->isToday())->count() + $sends->filter(fn ($o) => $o->delivered_at->isToday())->count();
        $month = end($a) + end($b);

        return $this->page('Pendapatan', [['type' => 'table', 'title' => 'Pendapatan per Bulan', 'cols' => ['Bulan', 'Jemput', 'Antar', 'Pendapatan'], 'rows' => $rows]], 'Upah per tugas: '.rp($fee).' (diatur Admin).', [
            ['label' => 'Hari Ini', 'value' => rp($today * $fee), 'icon' => '📅'], ['label' => 'Bulan Ini', 'value' => rp($month * $fee), 'icon' => '🗓️'], ['label' => 'Total', 'value' => rp(($picks->count() + $sends->count()) * $fee), 'icon' => '💰'],
        ]);
    }

    public function profile(Request $r)
    {
        $u = Auth::user();

        return $this->page('Profil Driver', [['type' => 'form', 'title' => 'Data Kendaraan', 'action' => route('dash.driver.profile.update'), 'method' => 'PUT', 'submit' => 'Simpan', 'fields' => [
            ['name' => 'vehicle', 'label' => 'Jenis kendaraan', 'type' => 'text', 'value' => $u->vehicle, 'required' => true],
            ['name' => 'plate', 'label' => 'Plat nomor', 'type' => 'text', 'value' => $u->plate, 'required' => true],
            ['name' => 'phone', 'label' => 'Telepon', 'type' => 'text', 'value' => $u->phone],
        ]]]);
    }

    public function updateProfile(Request $r)
    {
        Auth::user()->update($r->validate(['vehicle' => 'required|string|max:40', 'plate' => 'required|string|max:20', 'phone' => 'nullable|string|max:32']));

        return back()->with('ok', 'Profil driver disimpan');
    }
}
