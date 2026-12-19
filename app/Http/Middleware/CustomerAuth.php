<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Untuk checkout: pembeli diminta masuk dulu, lalu dikembalikan ke halaman checkout (keranjang tetap aman). */
class CustomerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()) {
            session(['url.intended' => $request->isMethod('GET') ? $request->fullUrl() : route('checkout')]);

            return redirect()->route('customer.login')
                ->with('info', 'Masuk atau buat akun dulu untuk melanjutkan checkout. Keranjangmu tetap aman.');
        }

        return $next($request);
    }
}
