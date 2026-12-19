<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Dashboard khusus staf: admin, driver, mitra. Konsumen tidak boleh masuk. */
class EnsureStaff
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();
        abort_unless(
            $u && $u->active && $u->role !== 'konsumen' && config('dash.roles.'.$u->role),
            403,
            'Halaman ini khusus pengguna dashboard.'
        );

        return $next($request);
    }
}
