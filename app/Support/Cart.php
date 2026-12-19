<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Support\Collection;

class Cart
{
    /** @return Collection daftar ['p' => Product, 'qty' => int, 'sub' => int] */
    public static function items(?array $only = null): Collection
    {
        $cart = session('cart', []);
        $ids = $only ? array_values(array_intersect(array_keys($cart), $only)) : array_keys($cart);
        $rows = Product::whereIn('id', $ids)->where('is_active', 1)->orderBy('id')->get();

        return $rows->map(fn ($p) => ['p' => $p, 'qty' => $cart[$p->id], 'sub' => $p->price * $cart[$p->id]])->values();
    }

    public static function shipping(string $method = 'reguler'): int
    {
        return (int) config("shop.shipping.$method.price", config('shop.shipping.reguler.price'));
    }

    /** Kode promo aktif di sesi: ['code','type','value','max'] atau null. */
    public static function promo(): ?array
    {
        $code = session('promo');
        if (! $code) {
            return null;
        }
        $p = Promo::where('code', $code)->where('active', 1)->first();

        return $p ? ['code' => $p->code, 'type' => $p->type, 'value' => $p->value, 'max' => $p->max_discount] : null;
    }

    public static function discount(int $subtotal): int
    {
        $p = self::promo();
        if (! $p || $subtotal <= 0) {
            return 0;
        }
        $d = $p['type'] === 'flat' ? $p['value'] : intdiv($subtotal * $p['value'], 100);
        if ($p['max']) {
            $d = min($d, $p['max']);
        }

        return min($d, $subtotal);
    }

    public static function remove(array $ids): void
    {
        $cart = session('cart', []);
        foreach ($ids as $id) {
            unset($cart[$id]);
        }
        session(['cart' => $cart]);
    }
}
