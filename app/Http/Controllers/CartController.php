<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $r)
    {
        $items = Cart::items();
        $subtotal = $items->sum('sub');
        $discount = Cart::discount($subtotal);
        $shipping = $items->isEmpty() ? 0 : Cart::shipping('reguler');
        $promo = Cart::promo();

        return view('cart', [
            'items' => $items, 'subtotal' => $subtotal, 'discount' => $discount, 'shipping' => $shipping,
            'total' => $subtotal - $discount + $shipping, 'promo' => $promo, 'promoCode' => $promo['code'] ?? null,
        ]);
    }

    public function add(Request $r, string $id)
    {
        $product = Product::findOrFail($id);
        abort_unless($product->is_active, 404);
        $cart = session('cart', []);
        $cart[$product->id] = min(99, ($cart[$product->id] ?? 0) + max(1, (int) $r->input('qty', 1)));
        session(['cart' => $cart]);

        return back()->with('ok', $product->name.' ditambahkan ke keranjang');
    }

    public function update(Request $r, string $id)
    {
        $cart = session('cart', []);
        $pid = (int) $id;
        $qty = (int) $r->input('qty', 1);
        if ($qty > 0) {
            $cart[$pid] = min($qty, 99);
        } else {
            unset($cart[$pid]);
        }
        session(['cart' => $cart]);

        return back();
    }

    public function remove(Request $r, string $id)
    {
        Cart::remove([(int) $id]);

        return back();
    }

    public function applyPromo(Request $r)
    {
        $code = strtoupper(trim((string) $r->input('code')));
        if (! Promo::query()->where('code', $code)->where('active', 1)->exists()) {
            return back()->withErrors(['code' => 'Kode promo tidak valid.']);
        }
        session(['promo' => $code]);

        return back()->with('ok', "Kode promo $code dipakai");
    }

    public function removePromo(Request $r)
    {
        session()->forget('promo');

        return back();
    }
}
