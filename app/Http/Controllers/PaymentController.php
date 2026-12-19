<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function find(string $code): Order
    {
        $o = Order::accessible($code);
        abort_unless($o, 404);

        return $o;
    }

    public function show(Request $r, string $code)
    {
        $order = $this->find($code);
        if ($order->payment_status === 'paid' || ($order->payment === 'cod' && $order->payment_status !== 'failed')) {
            $v = 'payment.success';
        } elseif ($order->payment_status === 'failed') {
            $v = 'payment.failed';
        } else {
            $v = 'payment.pending';
        }

        return view($v, ['order' => $order]);
    }

    /** Hanya untuk demo (payment_simulation = true di config/shop.php). Ganti dengan gateway pembayaran sungguhan di produksi. */
    public function simulate(Request $r, string $code)
    {
        abort_unless(config('shop.payment_simulation'), 404);
        $order = $this->find($code);
        if ($r->input('result') === 'berhasil') {
            $order->markPaid();
            log_activity('Pembayaran diterima #'.$order->code);
        } else {
            $order->update(['payment_status' => 'failed']);
            if ($order->payment !== 'cod' && $order->status === 'menunggu') {
                $order->cancel();
                log_activity('Pesanan #'.$order->code.' dibatalkan: pembayaran gagal');
            }
        }

        return redirect()->route('payment.show', $code);
    }

    public function retry(Request $r, string $code)
    {
        $order = $this->find($code);
        if (! $order->reopen()) {
            return redirect()->route('payment.show', $code)->withErrors(['stock' => 'Stok sudah tidak mencukupi. Silakan buat pesanan baru.']);
        }
        $order->update(['payment_status' => 'unpaid']);

        return redirect()->route('payment.show', $code);
    }

    public function method(Request $r, string $code)
    {
        $order = $this->find($code);
        abort_unless(in_array($order->status, ['menunggu', 'dibatalkan'], true), 422, 'Metode pembayaran tidak bisa diubah setelah pesanan diproses.');

        return view('payment.method', ['order' => $order]);
    }

    public function changeMethod(Request $r, string $code)
    {
        $d = $r->validate(['payment' => 'required|in:'.implode(',', array_keys(config('shop.payments')))]);
        $order = $this->find($code);
        abort_unless(in_array($order->status, ['menunggu', 'dibatalkan'], true), 422, 'Metode pembayaran tidak bisa diubah setelah pesanan diproses.');
        if (! $order->reopen()) {
            return redirect()->route('payment.show', $code)->withErrors(['stock' => 'Stok sudah tidak mencukupi. Silakan buat pesanan baru.']);
        }
        $upd = $d + ['payment_status' => 'unpaid'];
        if ($d['payment'] === 'cod') {
            // COD tidak perlu menunggu bayar: langsung diproses
            $upd += ['status' => 'diproses', 'processed_at' => $order->processed_at ?? now(), 'expires_at' => null];
        } else {
            $upd += ['expires_at' => Order::deadlineFromNow()];
        }
        $order->update($upd);

        return redirect()->route('payment.show', $code);
    }
}
