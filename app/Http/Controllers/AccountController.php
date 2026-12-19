<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function menu(Request $r)
    {
        return view('account.menu');
    }

    public function orders(Request $r)
    {
        $filter = $r->query('status', 'semua');
        $q = Auth::user()->orders()->latest('id');
        $map = ['proses' => ['menunggu', 'diproses'], 'dikirim' => ['dikirim'], 'selesai' => ['selesai'], 'dibatalkan' => ['dibatalkan']];
        if (isset($map[$filter])) {
            $q->whereIn('status', $map[$filter]);
        }

        return view('account.orders', ['orders' => $q->get(), 'filter' => $filter]);
    }

    public function payments(Request $r)
    {
        return view('account.payments');
    }

    public function wishlist(Request $r)
    {
        return view('account.wishlist', ['products' => Auth::user()->wishlist()->where('products.is_active', 1)->get()]);
    }

    public function toggleWishlist(Request $r, string $id)
    {
        $product = Product::findOrFail($id);
        $saved = Auth::user()->toggleWishlist($product->id);

        return back()->with('ok', $saved ? 'Disimpan ke wishlist' : 'Dihapus dari wishlist');
    }

    public function addresses(Request $r)
    {
        return view('account.addresses', ['addresses' => Auth::user()->addresses()->latest()->get()]);
    }

    public function storeAddress(Request $r)
    {
        $d = $r->validate([
            'label' => 'required|string|max:40',
            'recipient' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'address' => 'required|string|max:500',
        ]);
        Address::create($d + ['user_id' => Auth::id()]);

        return back()->with('ok', 'Alamat disimpan');
    }

    public function destroyAddress(Request $r, string $id)
    {
        $a = Address::findOrFail($id);
        abort_unless($a->user_id === Auth::id(), 403);
        $a->delete();

        return back()->with('ok', 'Alamat dihapus');
    }

    public function settings(Request $r)
    {
        return view('account.settings', ['user' => Auth::user()]);
    }

    public function updateSettings(Request $r)
    {
        $u = Auth::user();
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,'.$u->id,
            'password' => 'nullable|string|min:6|confirmed',
        ], ['password.confirmed' => 'Konfirmasi password tidak sama.']);
        $u->name = $d['name'];
        $u->email = $d['email'];
        if (! empty($d['password'])) {
            $u->password = $d['password'];
        }
        $u->save();

        return back()->with('ok', 'Pengaturan disimpan');
    }
}
