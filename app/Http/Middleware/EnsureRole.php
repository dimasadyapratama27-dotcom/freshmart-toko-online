<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Pembatas role. Pemakaian di route: EnsureRole::class.':admin,mitra' ("mitra" = semua role mitra_*). */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        $ok = false;
        foreach ($roles as $r) {
            if ($u && $u->active && ($r === 'mitra' ? $u->isMitra() : $u->role === $r)) {
                $ok = true;
            }
        }
        abort_unless($ok, 403, 'Anda tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
