<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\DashData;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MitraController extends DashBase
{
    public function profile(Request $r)
    {
        $p = $this->partner();

        return $this->page('Profil Mitra', [
            ['type' => 'info', 'rows' => [['Nama Mitra', $p->name], ['Alamat', $p->location], ['Deskripsi', $p->description ?: '-']]],
            ['type' => 'form', 'title' => 'Ubah Profil Usaha', 'action' => route('dash.partner.profile.update'), 'method' => 'PUT', 'submit' => 'Simpan', 'fields' => [
                ['name' => 'name', 'label' => 'Nama usaha', 'type' => 'text', 'value' => $p->name, 'required' => true],
                ['name' => 'location', 'label' => 'Alamat / lokasi', 'type' => 'text', 'value' => $p->location, 'required' => true],
                ['name' => 'phone', 'label' => 'Telepon', 'type' => 'text', 'value' => $p->phone],
                ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $p->description],
            ]],
        ], 'Nama dan lokasi ini tampil ke pembeli sebagai "Dijual oleh ...".');
    }

    public function updateProfile(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:120', 'location' => 'required|string|max:200', 'phone' => 'nullable|string|max:32', 'description' => 'nullable|string|max:500']);
        $this->partner()->update($d);

        return back()->with('ok', 'Profil usaha disimpan');
    }

    public function orders(Request $r)
    {
        $p = $this->partner();
        $items = OrderItem::query()->whereIn('product_id', $p->products()->pluck('id')->all())->latest('id')->take(300)->get()
            ->filter(fn ($i) => $i->order)->groupBy('order_id');
        $rows = [];
        $cnt = ['prep' => 0, 'ready' => 0, 'picked' => 0];
        foreach ($items as $g) {
            $o = $g->first()->order;
            $act = [];
            $rank = 5;
            if ($o->status === 'dibatalkan') {
                $step = $this->pill('Dibatalkan', 'st-dibatalkan');
            } elseif ($o->status === 'menunggu') {
                $step = $this->pill('Menunggu pembayaran', 'st-menunggu');
                $rank = 4;
            } elseif ($o->pickup_at) {
                $step = $this->pill('Sudah dijemput', 'st-selesai');
                $cnt['picked']++;
                $rank = 3;
            } elseif ($o->ready_at) {
                $step = $this->pill('Siap dijemput', 'st-diproses');
                $cnt['ready']++;
                $rank = 2;
            } else {
                $step = $this->pill('Perlu disiapkan', 'st-menunggu');
                $act = [['label' => 'Barang Siap', 'url' => route('dash.orders.ready', $o), 'method' => 'PATCH', 'class' => 'btn-mini',
                    'confirm' => 'Pastikan semua barang sudah dikemas. Setelah ini driver bisa menjemput pesanan.', 'confirm_title' => 'Tandai barang siap dijemput?', 'confirm_tone' => 'ok']];
                $cnt['prep']++;
                $rank = 1;
            }
            $rows[] = ['rank' => $rank, 'id' => $o->id, 'cells' => [$o->code, $g->map(fn ($i) => $i->name.' ×'.$i->qty)->implode(', '), rp($g->sum(fn ($i) => $i->price * $i->qty)), $this->statusPill($o->status),
                $step, $o->created_at->format('d M Y'), ['actions' => $act]]];
        }
        usort($rows, fn ($x, $y) => [$x['rank'], -$x['id']] <=> [$y['rank'], -$y['id']]);
        $rows = array_map(fn ($x) => $x['cells'], array_slice($rows, 0, 60));

        return $this->page('Pesanan', [['type' => 'table', 'cols' => ['Kode', 'Produk Anda', 'Nilai', 'Status', 'Kesiapan', 'Tanggal', 'Aksi'], 'rows' => $rows]],
            'Siapkan barang, lalu tekan "Barang Siap" agar driver bisa menjemput. Data pembeli tidak ditampilkan.', [
                ['label' => 'Perlu disiapkan', 'value' => $cnt['prep'], 'delta' => null, 'icon' => '📦'],
                ['label' => 'Siap dijemput', 'value' => $cnt['ready'], 'delta' => null, 'icon' => '🚚'],
                ['label' => 'Sudah dijemput', 'value' => $cnt['picked'], 'delta' => null, 'icon' => '✅'],
            ]);
    }

    /** Mitra menandai barang siap dijemput. Driver baru bisa mengambil pesanan setelah ini. */
    public function ready(Request $r, string $id)
    {
        $p = $this->partner();
        $order = Order::findOrFail($id);
        $mine = OrderItem::query()->where('order_id', $order->id)->whereIn('product_id', $p->products()->pluck('id')->all())->count();
        abort_unless($mine > 0, 403, 'Pesanan ini tidak berisi produk Anda.');
        abort_unless($order->status === 'diproses' && ! $order->pickup_at, 422, 'Pesanan ini tidak sedang menunggu disiapkan.');
        if (! $order->ready_at) {
            $order->update(['ready_at' => now()]);
            log_activity($p->name.' menandai pesanan #'.$order->code.' siap dijemput', $p->id);
        }

        return back()->with('ok', 'Barang ditandai siap dijemput');
    }

    public function sales(Request $r)
    {
        $p = $this->partner();
        $items = $p->soldItems();
        $total = (int) $items->sum(fn ($i) => $i->price * $i->qty);
        $com = (int) setting('commission', 10);
        $qty = DashData::bucket($items, fn ($i) => $i->order->created_at, fn ($i) => $i->qty);
        $byProduct = $items->groupBy('product_id')->map(fn ($g) => [$g->first()->name, $g->sum('qty'), rp($g->sum(fn ($i) => $i->price * $i->qty)), $g->sum('qty')])
            ->sortByDesc(3)->values()->map(fn ($x) => array_slice($x, 0, 3))->all();
        $payouts = Finance::query()->where('partner_id', $p->id)->where('type', 'keluar')->orderBy('occurred_on', 'desc')->take(20)->get()
            ->map(fn ($f) => [Carbon::parse($f->occurred_on)->format('d M Y'), $f->note, rp($f->amount)])->values()->all();

        return $this->page('Penjualan', [
            ['type' => 'chart', 'chart' => ['type' => 'bars', 'title' => 'Penjualan Bulanan (jumlah terjual)', 'labels' => DashData::labels(), 'series' => [['name' => 'Terjual', 'color' => '#0b8a5f', 'values' => $qty]]]],
            ['type' => 'table', 'title' => 'Penjualan per Produk', 'cols' => ['Produk', 'Terjual', 'Pendapatan'], 'rows' => $byProduct, 'empty' => 'Belum ada penjualan.'],
            ['type' => 'table', 'title' => 'Pembayaran dari FreshMart', 'cols' => ['Tanggal', 'Keterangan', 'Jumlah'], 'rows' => $payouts, 'empty' => 'Belum ada pembayaran.'],
        ], 'Penjualan dari pesanan yang sudah dibayar. Komisi FreshMart '.$com.'%.', [
            ['label' => 'Total Penjualan', 'value' => rp($total), 'icon' => '💰'], ['label' => 'Barang Terjual', 'value' => $items->sum('qty'), 'icon' => '📦'],
            ['label' => 'Saldo (belum dibayar)', 'value' => rp($p->balance()), 'icon' => '🏦'],
        ]);
    }
}
