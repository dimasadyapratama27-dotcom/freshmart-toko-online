<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

abstract class DashBase extends Controller
{
    protected function page(string $title, array $blocks, ?string $sub = null, array $stats = [])
    {
        return view('dash.page', compact('title', 'sub', 'blocks', 'stats'));
    }

    protected function partner(): Partner
    {
        $p = Auth::user()->partner;
        abort_unless($p, 403, 'Akun ini belum dihubungkan dengan mitra. Hubungi admin.');

        return $p;
    }

    protected function pill(string $text, string $cls = ''): array { return ['pill' => $text, 'cls' => $cls]; }

    protected function statusPill(string $s): array
    {
        return ['pill' => config('shop.statuses.'.$s, $s), 'cls' => 'st-'.$s];
    }

    protected function payPill(string $s): array
    {
        $cls = ['paid' => 'st-selesai', 'unpaid' => 'st-menunggu', 'failed' => 'st-dibatalkan'][$s] ?? '';

        return ['pill' => config('shop.payment_status.'.$s, $s), 'cls' => $cls];
    }

    /** Nama mitra yang produknya ada di pesanan (tanpa data pembeli). */
    protected function partnerNames(Order $o, bool $withLocation = false): string
    {
        $names = [];
        foreach ($o->items as $i) {
            $pr = Product::find($i->product_id);
            $p = $pr ? $pr->partner : null;
            if ($p) {
                $names[] = $p->name.($withLocation ? ' ('.$p->location.')' : '');
            }
        }

        return implode('; ', array_unique($names)) ?: '-';
    }

    protected function itemsText(Order $o): string
    {
        return $o->items->map(fn ($i) => $i->name.' ×'.$i->qty)->implode(', ');
    }

    protected function drivers(): array
    {
        return User::query()->where('role', 'driver')->where('active', 1)->pluck('name', 'id')->all();
    }

    protected function mine(Collection $c): array { return $c->values()->all(); }
}
