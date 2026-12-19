<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    private function section(string $s): Collection
    {
        return Product::query()->where('is_active', 1)->where('section', $s)->orderBy('id')->get();
    }

    /** Halaman pembuka (sebelum landing page). */
    public function intro(Request $r)
    {
        return view('intro');
    }

    /** Tombol "Get started": tandai intro sudah dilihat, lanjut ke landing page. */
    public function start(Request $r)
    {
        session(['intro_seen' => 1]);

        return redirect()->route('home');
    }

    public function home(Request $r)
    {
        // Tombol "Get started" membawa ?mulai=1 supaya tetap jalan walau cookie/session diblokir (mis. di preview editor).
        if ($r->query('mulai')) {
            session(['intro_seen' => 1]);
        }

        // Pengunjung baru (belum login & belum menekan Get started) melihat halaman pembuka dulu.
        if (! session('intro_seen') && empty($r->query('mulai')) && ! auth()->check()) {
            return view('intro');
        }

        $cats = Category::query()->orderBy('id')->get();
        $counts = [];
        foreach ($cats as $c) {
            $counts[$c->slug] = count(Product::query()->where('is_active', 1)->where('category_id', $c->id)->get());
        }

        return view('home', [
            'cats' => $cats,
            'counts' => $counts,
            'deals' => $this->section('deals'),
            'featured' => $this->section('featured'),
            'limited' => $this->section('limited'),
            'segar' => $this->section('segar'),
            'monthly' => $this->section('monthly'),
        ]);
    }

    public function index(Request $r)
    {
        $q = Product::query()->where('is_active', 1);
        $title = 'Semua Produk';
        $s = trim((string) $r->query('q'));
        if ($s !== '') {
            $q->where('name', 'like', "%{$s}%");
            $title = "Hasil pencarian: {$s}";
        }
        $slug = $r->query('kategori');
        if ($slug) {
            $cat = Category::query()->where('slug', $slug)->first();
            if ($cat) {
                $q->where('category_id', $cat->id);
                $title = $cat->name;
            }
        }
        $b = $r->query('bagian');
        if ($b) {
            $q->where('section', $b);
            $title = config("shop.sections.$b", $title);
        }

        return view('shop', [
            'title' => $title,
            'products' => $q->orderBy('id')->get(),
            'cats' => Category::query()->orderBy('id')->get(),
            'active' => $r->query('kategori'),
        ]);
    }

    public function show(Request $r, string $slug)
    {
        $product = Product::query()->where('slug', $slug)->first();
        abort_unless($product && $product->is_active, 404);
        $u = Auth::user();

        return view('product', [
            'product' => $product,
            'related' => Product::query()->where('is_active', 1)->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)->orderBy('id')->take(4)->get(),
            'wished' => $u ? $u->hasWished($product->id) : false,
        ]);
    }

    public function categories(Request $r)
    {
        return view('categories', [
            'all' => Category::query()->orderBy('id')->get(),
        ]);
    }

    public function promo(Request $r)
    {
        return view('promo', [
            'monthly' => $this->section('monthly'),
            'limited' => $this->section('limited'),
            'codes' => Promo::query()->where('active', 1)->get(),
        ]);
    }
}
