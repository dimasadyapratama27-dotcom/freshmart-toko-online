<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function selected(Request $r): ?array
    {
        $ids = array_values(array_filter(array_map('intval', (array) $r->input('sel', []))));

        return $ids ?: null;
    }

    public function show(Request $r)
    {
        $items = Cart::items($this->selected($r));
        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }
        $sub = $items->sum('sub');
        $promo = Cart::promo();
        $u = Auth::user();

        return view('checkout', [
            'items' => $items, 'sel' => $items->pluck('p.id')->all(), 'sub' => $sub, 'discount' => Cart::discount($sub),
            'promoCode' => $promo['code'] ?? null,
            'addresses' => $u ? $u->addresses : collect(),
        ]);
    }

    public function store(Request $r)
    {
        $items = Cart::items($this->selected($r));
        if ($items->isEmpty()) {
            return redirect()->route('cart');
        }
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'address' => 'required|string|max:500',
            'shipping_method' => 'required|in:'.implode(',', array_keys(config('shop.shipping'))),
            'payment' => 'required|in:'.implode(',', array_keys(config('shop.payments'))),
            'note' => 'nullable|string|max:300',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ], ['phone.regex' => 'Nomor telepon tidak valid.', 'lat.between' => 'Titik lokasi tidak valid.', 'lng.between' => 'Titik lokasi tidak valid.']);
        // Titik lokasi opsional, tapi harus lengkap (lat + lng) atau tidak sama sekali.
        $d['lat'] ??= null;
        $d['lng'] ??= null;
        if ($d['lat'] === null || $d['lng'] === null) {
            $d['lat'] = $d['lng'] = null;
        } else {
            $d['lat'] = round((float) $d['lat'], 7);
            $d['lng'] = round((float) $d['lng'], 7);
        }
        foreach ($items as $i) {
            if ($i['qty'] > $i['p']->stock) {
                return back()->withInput()->withErrors(['stock' => 'Stok '.$i['p']->name.' tinggal '.$i['p']->stock.' '.$i['p']->unit.'. Kurangi jumlah di keranjang.']);
            }
        }
        $sub = $items->sum('sub');
        $discount = Cart::discount($sub);
        $ship = Cart::shipping($d['shipping_method']);

        $order = DB::transaction(function () use ($d, $items, $sub, $ship, $discount) {
            $prefix = 'FM'.date('Ymd').'-';
            $n = Order::query()->where('code', 'like', $prefix.'%')->count() + 1;
            $order = Order::create($d + [
                'code' => $prefix.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
                'user_id' => Auth::id(),
                'subtotal' => $sub, 'shipping' => $ship, 'discount' => $discount,
                'promo_code' => $discount > 0 ? session('promo') : null,
                'total' => $sub - $discount + $ship,
                'status' => $d['payment'] === 'cod' ? 'diproses' : 'menunggu', 'payment_status' => 'unpaid',
                'processed_at' => $d['payment'] === 'cod' ? now() : null,
                'expires_at' => $d['payment'] === 'cod' ? null : Order::deadlineFromNow(),
            ]);
            foreach ($items as $i) {
                OrderItem::create([
                    'order_id' => $order->id, 'product_id' => $i['p']->id, 'name' => $i['p']->name,
                    'price' => $i['p']->price, 'qty' => $i['qty'], 'unit' => $i['p']->unit,
                ]);
                $i['p']->decrement('stock', $i['qty']);
            }

            return $order;
        });

        log_activity('Pesanan baru #'.$order->code);
        Cart::remove($items->pluck('p.id')->all());
        session()->forget('promo');
        Order::grant($order->code);

        return redirect()->route('payment.show', $order->code);
    }

    public function order(Request $r, string $code)
    {
        $order = Order::accessible($code);

        return $order ? view('order.show', ['order' => $order]) : redirect()->route('track');
    }

    public function progress(Request $r, string $code)
    {
        $order = Order::accessible($code);

        return $order ? view('order.progress', ['order' => $order]) : redirect()->route('track');
    }

    public function trackForm(Request $r)
    {
        return view('order.track');
    }

    public function trackFind(Request $r)
    {
        $r->validate(['code' => 'required|string', 'phone' => 'required|string']);
        $order = Order::query()->where('code', strtoupper(trim((string) $r->input('code'))))->first();
        $digits = fn ($s) => preg_replace('/\D/', '', (string) $s);
        if (! $order || $digits($order->phone) !== $digits($r->input('phone'))) {
            return back()->withErrors(['code' => 'Pesanan tidak ditemukan. Periksa nomor pesanan dan nomor telepon.'])->withInput();
        }
        Order::grant($order->code);

        return redirect()->route('order.show', $order->code);
    }
}
