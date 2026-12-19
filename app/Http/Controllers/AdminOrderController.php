<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $r)
    {
        return view('admin.orders.index', ['orders' => Order::query()->latest('id')->get()]);
    }

    public function show(Request $r, string $id)
    {
        return view('admin.orders.show', ['order' => Order::findOrFail($id)]);
    }

    /**
     * Admin tidak lagi mengubah status secara bebas: status dikirim dan selesai hanya berubah lewat tombol driver,
     * supaya driver, pendapatan driver, dan pelunasan COD selalu tercatat. Admin hanya bisa menandai lunas,
     * membatalkan (sebelum dijemput), dan mengisi info pengiriman.
     */
    public function update(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $act = (string) $r->input('action', 'info');

        if ($act === 'paid') {
            abort_unless($order->payment_status !== 'paid' && $order->status !== 'dibatalkan', 422, 'Pesanan ini tidak bisa ditandai lunas.');
            $order->markPaid();
            log_activity('Pembayaran dikonfirmasi admin #'.$order->code);

            return back()->with('ok', 'Pembayaran ditandai lunas. Pesanan masuk proses.');
        }

        if ($act === 'cancel') {
            abort_unless(in_array($order->status, ['menunggu', 'diproses'], true) && ! $order->pickup_at, 422, 'Pesanan yang sudah dijemput atau selesai tidak bisa dibatalkan.');
            $order->cancel();
            log_activity('Pesanan #'.$order->code.' dibatalkan admin');

            return back()->with('ok', 'Pesanan dibatalkan dan stok dikembalikan.');
        }

        $d = $r->validate([
            'courier' => 'nullable|string|max:40',
            'tracking_no' => 'nullable|string|max:60',
        ]);
        $order->update($d);

        return back()->with('ok', 'Info pengiriman disimpan');
    }
}
