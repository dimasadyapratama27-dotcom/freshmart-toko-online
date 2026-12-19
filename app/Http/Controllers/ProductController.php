<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends DashBase
{
    private function isMitra(): bool { return Auth::user()->isMitra(); }

    private function query(): Builder
    {
        return $this->isMitra() ? $this->partner()->products() : Product::query();
    }

    private function cats(): array
    {
        return Category::query()->orderBy('id')->pluck('name', 'id')->all();
    }

    private function authorizeProduct(Product $p): void
    {
        if ($this->isMitra()) {
            $this->partner();
        }
    }

    public function index(Request $r)
    {
        $rows = $this->query()->orderBy('id')->get()->map(fn ($p) => [
            $p->image_url ? ['img' => $p->image_url] : ($p->emoji ?: '🛒'),
            $p->name, $p->category ? $p->category->name : '-', rp($p->price).'/'.$p->unit,
            $p->stock <= 10 ? $this->pill($p->stock.' (menipis)', 'st-menunggu') : $p->stock,
            $this->pill($p->is_active ? 'Aktif' : 'Nonaktif', $p->is_active ? 'st-selesai' : 'st-dibatalkan'),
            ['actions' => [
                ['label' => 'Ubah', 'url' => route('dash.products.edit', $p)],
                ['label' => 'Hapus', 'url' => route('dash.products.destroy', $p), 'method' => 'DELETE', 'confirm' => true, 'class' => 'link-red'],
            ]],
        ])->values()->all();

        return $this->page($this->isMitra() ? 'Produk Saya' : 'Produk', [
            ['type' => 'cta', 'label' => '+ Tambah Produk', 'url' => route('dash.products.create')],
            ['type' => 'table', 'cols' => ['', 'Nama', 'Kategori', 'Harga', 'Stok', 'Status', 'Aksi'], 'rows' => $rows],
        ]);
    }

    private function formBlocks(?Product $p, string $action, ?string $method): array
    {
        $exists = $p !== null;
        $g = fn ($k, $d = null) => $exists ? $p->$k : $d;
        $fields = [
            ['name' => 'name', 'label' => 'Nama produk', 'type' => 'text', 'value' => $g('name'), 'required' => true],
            ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'select', 'options' => $this->cats(), 'value' => $g('category_id'), 'required' => true],
            ['name' => 'price', 'label' => 'Harga (Rp)', 'type' => 'number', 'value' => $g('price'), 'required' => true],
            ['name' => 'unit', 'label' => 'Satuan', 'type' => 'text', 'value' => $g('unit', 'kg') ?: 'kg', 'required' => true],
            ['name' => 'stock', 'label' => 'Stok', 'type' => 'number', 'value' => $g('stock', 100), 'required' => true],
            ['name' => 'emoji', 'label' => 'Emoji (jika tanpa foto)', 'type' => 'text', 'value' => $g('emoji')],
            ['name' => 'image', 'label' => 'Foto produk', 'type' => 'file'],
        ];
        if (! $this->isMitra()) {
            $fields[] = ['name' => 'section', 'label' => 'Tampil di bagian beranda', 'type' => 'select', 'options' => ['' => '- tidak -'] + config('shop.sections'), 'value' => $g('section')];
        }
        $fields[] = ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'value' => $g('description')];
        $fields[] = ['name' => 'is_active', 'label' => 'Tampilkan di toko', 'type' => 'checkbox', 'value' => $exists ? (bool) $p->is_active : true];

        return [['type' => 'form', 'action' => $action, 'method' => $method ?? 'POST', 'files' => true, 'submit' => 'Simpan', 'fields' => $fields]];
    }

    public function create(Request $r)
    {
        return $this->page('Tambah Produk', $this->formBlocks(null, route('dash.products.store'), null));
    }

    public function edit(Request $r, string $id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeProduct($product);

        return $this->page('Ubah Produk', $this->formBlocks($product, route('dash.products.update', $product), 'PUT'));
    }

    private function data(Request $r, ?Product $old = null): array
    {
        $rules = [
            'name' => 'required|string|max:120', 'category_id' => 'required|in:'.implode(',', array_keys($this->cats())),
            'price' => 'required|integer|min:0', 'unit' => 'required|string|max:16', 'stock' => 'required|integer|min:0',
            'emoji' => 'nullable|string|max:16', 'description' => 'nullable|string', 'image' => 'nullable|image|max:2048',
        ];
        if (! $this->isMitra()) {
            $rules['section'] = 'nullable|in:'.implode(',', array_keys(config('shop.sections')));
        }
        $d = $r->validate($rules);
        $d['is_active'] = $r->boolean('is_active') ? 1 : 0;
        unset($d['image']);
        if ($r->hasFile('image')) {
            if ($old && ! empty($old->image)) {
                delete_upload($old->image);
            }
            $d['image'] = store_upload($r->file('image'), 'products');
        }

        return $d;
    }

    public function store(Request $r)
    {
        $d = $this->data($r);
        $d['slug'] = Str::slug($d['name']).'-'.Str::lower(Str::random(5));
        $p = Product::create($d);
        $pr = $p->partner;
        log_activity('Produk baru: '.$p->name, $pr ? $pr->id : null);

        return redirect()->route('dash.products.index')->with('ok', 'Produk ditambahkan');
    }

    public function update(Request $r, string $id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeProduct($product);
        $product->update($this->data($r, $product));

        return redirect()->route('dash.products.index')->with('ok', 'Produk diperbarui');
    }

    public function destroy(Request $r, string $id)
    {
        $product = Product::findOrFail($id);
        $this->authorizeProduct($product);
        if (! empty($product->image)) {
            delete_upload($product->image);
        }
        $product->delete();

        return back()->with('ok', 'Produk dihapus');
    }
}
