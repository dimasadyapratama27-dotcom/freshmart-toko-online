<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Promo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AdminController extends DashBase
{
    private function staffRoles(): array
    {
        $r = config('dash.roles');
        unset($r['konsumen']);

        return $r;
    }

    /* ---------- Manajemen Akun & Peran ---------- */

    public function users(Request $r)
    {
        $roles = $this->staffRoles();
        $rows = User::query()->where('role', '!=', 'konsumen')->orderBy('role')->orderBy('name')->get()->map(fn ($u) => [
            $u->name, $u->email,
            ['select' => ['url' => route('dash.users.update', $u), 'method' => 'PUT', 'name' => 'role', 'options' => $roles, 'selected' => $u->role, 'button' => 'Ubah']],
            $this->pill($u->active ? 'Aktif' : 'Nonaktif', $u->active ? 'st-selesai' : 'st-dibatalkan'),
            ['actions' => [['label' => $u->active ? 'Nonaktifkan' : 'Aktifkan', 'url' => route('dash.users.toggle', $u), 'method' => 'PATCH']]],
        ])->values()->all();

        return $this->page('Manajemen Akun & Peran', [
            ['type' => 'form', 'title' => 'Tambah Akun', 'action' => route('dash.users.store'), 'submit' => 'Buat Akun', 'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'role', 'label' => 'Peran', 'type' => 'select', 'options' => $roles, 'required' => true],
                ['name' => 'password', 'label' => 'Password awal (min. 6)', 'type' => 'text', 'required' => true],
            ]],
            ['type' => 'table', 'title' => 'Akun Dashboard', 'cols' => ['Nama', 'Email', 'Peran', 'Status', 'Aksi'], 'rows' => $rows],
        ], 'Buat akun, ubah peran, dan aktifkan/nonaktifkan akun pengguna.');
    }

    public function storeUser(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|unique:users,email',
            'role' => 'required|in:'.implode(',', array_keys($this->staffRoles())), 'password' => 'required|string|min:6',
        ], ['email.unique' => 'Email sudah dipakai.']);
        User::create(['name' => $d['name'], 'email' => $d['email'], 'role' => $d['role'], 'password' => $d['password'], 'active' => 1]);
        log_activity('Akun baru: '.$d['name'].' ('.config('dash.roles.'.$d['role']).')');

        return back()->with('ok', 'Akun dibuat');
    }

    public function updateUser(Request $r, string $id)
    {
        $user = User::findOrFail($id);
        $d = $r->validate(['role' => 'required|in:'.implode(',', array_keys($this->staffRoles()))]);
        if ($user->id === Auth::id()) {
            return back()->withErrors(['role' => 'Peran akun Anda sendiri tidak bisa diubah.']);
        }
        $user->update($d);

        return back()->with('ok', 'Peran diperbarui');
    }

    public function toggleUser(Request $r, string $id)
    {
        $user = User::findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->withErrors(['role' => 'Akun Anda sendiri tidak bisa dinonaktifkan.']);
        }
        $user->update(['active' => $user->active ? 0 : 1]);

        return back()->with('ok', 'Status akun diperbarui');
    }

    /* ---------- Kategori ---------- */

    public function categories(Request $r)
    {
        $rows = [];
        foreach (Category::query()->orderBy('id')->get() as $c) {
            $prods = $c->products()->count();
            $img = site_img('cat-'.$c->slug);
            $actions = [];
            if ($prods === 0) {
                $actions[] = ['label' => 'Hapus', 'url' => route('dash.categories.destroy', $c), 'method' => 'DELETE', 'confirm' => true, 'class' => 'link-red'];
            }
            $rows[] = [
                $img ? ['img' => $img] : '🌿',
                $c->name, $prods,
                ['upload' => ['url' => route('dash.categories.image', $c), 'name' => 'image', 'button' => 'Simpan']],
                ['actions' => $actions],
            ];
        }

        return $this->page('Kategori', [
            ['type' => 'form', 'title' => 'Tambah Kategori', 'action' => route('dash.categories.store'), 'submit' => 'Tambah', 'files' => true, 'fields' => [
                ['name' => 'name', 'label' => 'Nama kategori', 'type' => 'text', 'required' => true],
                ['name' => 'image', 'label' => 'Gambar kategori (JPG, PNG, atau WEBP, maks. 2 MB)', 'type' => 'file'],
            ]],
            ['type' => 'table', 'title' => 'Daftar Kategori', 'cols' => ['Gambar', 'Kategori', 'Produk', 'Ganti Gambar', 'Aksi'], 'rows' => $rows],
        ], 'Kategori produk toko. Kategori yang masih punya produk tidak bisa dihapus.');
    }

    private function imageMessages(): array
    {
        return [
            'image.required' => 'Pilih gambar terlebih dahulu.',
            'image.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /** Simpan gambar kategori sebagai uploads/categories/cat-<slug>.<ext>; gambar lama dengan ekstensi lain dihapus. */
    private function saveCategoryImage(Request $r, Category $c): void
    {
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $ext) {
            delete_upload('categories/cat-'.$c->slug.'.'.$ext);
        }
        store_upload($r->file('image'), 'categories', 'cat-'.$c->slug);
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['name' => 'required|string|max:60', 'image' => 'nullable|image|max:2048'], $this->imageMessages());
        $slug = Str::slug($d['name']);
        if (Category::query()->where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(3));
        }
        $c = Category::create(['name' => $d['name'], 'slug' => $slug]);
        if ($r->hasFile('image')) {
            $this->saveCategoryImage($r, $c);
        }
        log_activity('Kategori baru: '.$c->name);

        return back()->with('ok', 'Kategori ditambahkan');
    }

    public function updateCategoryImage(Request $r, string $id)
    {
        $c = Category::findOrFail($id);
        $r->validate(['image' => 'required|image|max:2048'], $this->imageMessages());
        $this->saveCategoryImage($r, $c);
        log_activity('Gambar kategori diperbarui: '.$c->name);

        return back()->with('ok', 'Gambar kategori diperbarui');
    }

    public function destroyCategory(Request $r, string $id)
    {
        $c = Category::findOrFail($id);
        if ($c->products()->count() > 0) {
            return back()->withErrors(['name' => 'Kategori masih dipakai produk, tidak bisa dihapus.']);
        }
        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $ext) {
            delete_upload('categories/cat-'.$c->slug.'.'.$ext);
        }
        $c->delete();

        return back()->with('ok', 'Kategori dihapus');
    }

    /* ---------- Pembayaran ---------- */

    public function payments(Request $r)
    {
        $rows = Order::query()->latest('id')->take(80)->get()->map(fn ($o) => [
            $o->code, $o->name, $o->payment_label, rp($o->total), $this->payPill($o->payment_status), $this->statusPill($o->status),
            ['actions' => ($o->payment_status !== 'paid' && $o->status !== 'dibatalkan') ? [['label' => 'Tandai Lunas', 'url' => route('dash.payments.paid', $o), 'method' => 'PATCH']] : []],
        ])->values()->all();

        return $this->page('Pembayaran', [['type' => 'table', 'cols' => ['Kode', 'Pembeli', 'Metode', 'Total', 'Pembayaran', 'Status', 'Aksi'], 'rows' => $rows]], 'Konfirmasi pembayaran transfer/e-wallet yang sudah masuk.');
    }

    public function markPaid(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        $order->markPaid();
        log_activity('Pembayaran diterima #'.$order->code);

        return back()->with('ok', 'Pembayaran dikonfirmasi, pesanan diproses');
    }

    /* ---------- Promo ---------- */

    public function promos(Request $r)
    {
        $rows = Promo::query()->orderBy('id')->get()->map(fn ($p) => [
            $p->code, $p->type === 'flat' ? 'Potongan' : 'Persen', $p->type === 'flat' ? rp($p->value) : $p->value.'%', $p->max_discount ? rp($p->max_discount) : '-',
            $this->pill($p->active ? 'Aktif' : 'Nonaktif', $p->active ? 'st-selesai' : 'st-dibatalkan'),
            ['actions' => [
                ['label' => $p->active ? 'Nonaktifkan' : 'Aktifkan', 'url' => route('dash.promos.toggle', $p), 'method' => 'PATCH'],
                ['label' => 'Hapus', 'url' => route('dash.promos.destroy', $p), 'method' => 'DELETE', 'confirm' => true, 'class' => 'link-red'],
            ]],
        ])->values()->all();

        return $this->page('Promo & Kode Promo', [
            ['type' => 'form', 'title' => 'Tambah Kode Promo', 'action' => route('dash.promos.store'), 'submit' => 'Simpan', 'fields' => [
                ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'required' => true],
                ['name' => 'type', 'label' => 'Jenis', 'type' => 'select', 'options' => ['flat' => 'Potongan rupiah', 'percent' => 'Persen'], 'required' => true],
                ['name' => 'value', 'label' => 'Nilai (Rp atau %)', 'type' => 'number', 'required' => true],
                ['name' => 'max_discount', 'label' => 'Maks. potongan (Rp, untuk persen)', 'type' => 'number'],
            ]],
            ['type' => 'table', 'title' => 'Kode Promo', 'cols' => ['Kode', 'Jenis', 'Nilai', 'Maks', 'Status', 'Aksi'], 'rows' => $rows],
        ], 'Kode promo dipakai pembeli di halaman Keranjang.');
    }

    public function storePromo(Request $r)
    {
        $d = $r->validate(['code' => 'required|string|max:32', 'type' => 'required|in:flat,percent', 'value' => 'required|integer|min:1', 'max_discount' => 'nullable|integer|min:0']);
        $d['code'] = strtoupper(trim($d['code']));
        if (Promo::query()->where('code', $d['code'])->exists()) {
            return back()->withErrors(['code' => 'Kode sudah ada.'])->withInput();
        }
        Promo::create($d + ['active' => 1]);

        return back()->with('ok', 'Kode promo ditambahkan');
    }

    public function togglePromo(Request $r, string $id)
    {
        $p = Promo::findOrFail($id);
        $p->update(['active' => $p->active ? 0 : 1]);

        return back()->with('ok', 'Status promo diperbarui');
    }

    public function destroyPromo(Request $r, string $id)
    {
        Promo::findOrFail($id)->delete();

        return back()->with('ok', 'Kode promo dihapus');
    }

    /* ---------- Pengaturan Sistem ---------- */

    public function system(Request $r)
    {
        $f = fn ($name, $label, $val, $type = 'number') => ['name' => $name, 'label' => $label, 'type' => $type, 'value' => $val, 'required' => true];

        return $this->page('Pengaturan Sistem', [['type' => 'form', 'title' => 'Pengaturan Toko', 'action' => route('dash.system.update'), 'method' => 'PUT', 'submit' => 'Simpan Pengaturan', 'fields' => [
            $f('commission', 'Komisi FreshMart dari penjualan mitra (%)', setting('commission', 10)),
            $f('driver_fee', 'Upah driver per tugas (Rp)', setting('driver_fee', 10000)),
            $f('ship_reguler', 'Ongkir Reguler (Rp)', config('shop.shipping.reguler.price')),
            $f('ship_express', 'Ongkir Express (Rp)', config('shop.shipping.express.price')),
            $f('phone', 'Telepon toko', config('kmp.phone'), 'text'),
            $f('email', 'Email toko', config('kmp.email'), 'text'),
            $f('whatsapp', 'WhatsApp (format 62812...)', config('kmp.whatsapp'), 'text'),
        ]]], 'Nilai di sini dipakai di seluruh toko dan dasbor.');
    }

    public function updateSystem(Request $r)
    {
        $d = $r->validate([
            'commission' => 'required|integer|between:0,100', 'driver_fee' => 'required|integer|min:0',
            'ship_reguler' => 'required|integer|min:0', 'ship_express' => 'required|integer|min:0',
            'phone' => 'required|string|max:40', 'email' => 'required|email', 'whatsapp' => 'required|string|max:20',
        ]);
        foreach ($d as $k => $v) {
            setting_put($k, $v);
        }
        log_activity('Pengaturan sistem diperbarui');

        return back()->with('ok', 'Pengaturan disimpan');
    }
}
