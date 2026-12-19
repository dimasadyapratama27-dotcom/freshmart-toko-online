<?php

namespace App\Http\Middleware;

use App\Models\Order;
use Closure;
use Illuminate\Http\Request;
use Throwable;

/**
 * Dijalankan pada setiap permintaan web:
 *  1. akun yang dinonaktifkan admin otomatis dikeluarkan,
 *  2. pesanan yang lewat batas bayar dibatalkan otomatis (stok dikembalikan),
 *  3. Pengaturan Sistem (tabel settings) menimpa nilai bawaan di config.
 */
class AppBoot
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if ($u && ! $u->active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        try {
            Order::expireOverdue();

            foreach (['reguler' => 'ship_reguler', 'express' => 'ship_express'] as $k => $key) {
                $v = setting($key);
                if ($v !== null) {
                    config(["shop.shipping.$k.price" => (int) $v]);
                }
            }
            foreach (['phone', 'email', 'whatsapp'] as $key) {
                $v = setting($key);
                if ($v) {
                    config(["kmp.$key" => $v]);
                }
            }
        } catch (Throwable $e) {
            // tabel belum dimigrasi: abaikan
        }

        return $next($request);
    }
}
