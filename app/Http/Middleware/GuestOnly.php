<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Halaman login/daftar hanya untuk yang belum masuk. Yang sudah masuk diarahkan sesuai role. */
class GuestOnly
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        if ($u) {
            return redirect()->route($u->role !== 'konsumen' ? 'dash.home' : 'account.orders');
        }

        return $next($request);
    }
}
