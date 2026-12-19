<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerController extends DashBase
{
    public function index(Request $r)
    {
        $admin = Auth::user()->role === 'admin';
        $rows = [];
        foreach (Partner::query()->orderBy('id')->get() as $p) {
            $row = [$p->name, $p->location, $p->user ? $p->user->email : '-', $p->products()->count(),
                $this->pill($p->status === 'aktif' ? 'Aktif' : 'Nonaktif', $p->status === 'aktif' ? 'st-selesai' : 'st-dibatalkan')];
            if ($admin) {
                $row[] = ['actions' => [['label' => $p->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan', 'url' => route('dash.partners.toggle', $p), 'method' => 'PATCH']]];
            }
            $rows[] = $row;
        }
        $cols = ['Nama Mitra', 'Lokasi', 'Akun', 'Produk', 'Status'];
        if ($admin) {
            $cols[] = 'Aksi';
        }

        return $this->page('Mitra', [['type' => 'table', 'title' => 'Daftar Mitra', 'cols' => $cols, 'rows' => $rows]], 'Mitra penyedia produk '.config('kmp.name').': '.config('kmp.partner').'.');
    }

    public function toggle(Request $r, string $id)
    {
        $p = Partner::findOrFail($id);
        $p->update(['status' => $p->status === 'aktif' ? 'nonaktif' : 'aktif']);

        return back()->with('ok', 'Status mitra diperbarui');
    }
}
