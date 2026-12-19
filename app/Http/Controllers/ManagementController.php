<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Finance;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ManagementController extends DashBase
{
    public function members(Request $r)
    {
        $all = User::query()->where('role', '!=', 'admin')->orderBy('role')->orderBy('name')->get();
        $rows = $all->map(fn ($u) => [$u->name, $u->role_label, $u->email, $u->phone ?: '-', $this->pill($u->active ? 'Aktif' : 'Nonaktif', $u->active ? 'st-selesai' : 'st-dibatalkan')])->values()->all();

        return $this->page('Pengguna', [['type' => 'table', 'cols' => ['Nama', 'Peran', 'Email', 'Telepon', 'Status'], 'rows' => $rows]], 'Seluruh pengguna FreshMart: mitra, driver, dan konsumen.', [
            ['label' => 'Total Pengguna', 'value' => $all->count(), 'icon' => '👥'],
            ['label' => 'Mitra', 'value' => $all->filter(fn ($u) => $u->isMitra())->count(), 'icon' => '🤝'],
            ['label' => 'Konsumen', 'value' => $all->filter(fn ($u) => $u->role === 'konsumen')->count(), 'icon' => '🛒'],
        ]);
    }

    public function finance(Request $r)
    {
        $in = (int) Finance::query()->where('type', 'masuk')->sum('amount');
        $out = (int) Finance::query()->where('type', 'keluar')->sum('amount');
        $rows = Finance::query()->orderBy('occurred_on', 'desc')->orderBy('id', 'desc')->take(40)->get()->map(fn ($f) => [
            Carbon::parse($f->occurred_on)->format('d M Y'), $this->pill($f->type === 'masuk' ? 'Masuk' : 'Keluar', $f->type === 'masuk' ? 'st-selesai' : 'st-menunggu'), $f->note, rp($f->amount),
        ])->values()->all();
        $partners = [];
        foreach (Partner::query()->orderBy('id')->get() as $p) {
            $partners[$p->id] = $p->name.' (saldo '.rp($p->balance()).')';
        }

        return $this->page('Keuangan', [
            ['type' => 'form', 'title' => 'Bayar Mitra', 'action' => route('dash.finance.payout'), 'submit' => 'Catat Pembayaran', 'fields' => [
                ['name' => 'partner_id', 'label' => 'Mitra', 'type' => 'select', 'options' => $partners, 'required' => true],
                ['name' => 'amount', 'label' => 'Jumlah (Rp)', 'type' => 'number', 'required' => true],
                ['name' => 'note', 'label' => 'Catatan', 'type' => 'text'],
            ]],
            ['type' => 'form', 'title' => 'Catat Pengeluaran', 'action' => route('dash.finance.expense'), 'submit' => 'Simpan', 'fields' => [
                ['name' => 'amount', 'label' => 'Jumlah (Rp)', 'type' => 'number', 'required' => true],
                ['name' => 'note', 'label' => 'Keterangan', 'type' => 'text', 'required' => true],
                ['name' => 'occurred_on', 'label' => 'Tanggal', 'type' => 'date', 'value' => now()->toDateString(), 'required' => true],
            ]],
            ['type' => 'table', 'title' => 'Buku Kas Terakhir', 'cols' => ['Tanggal', 'Jenis', 'Keterangan', 'Jumlah'], 'rows' => $rows],
        ], 'Pemasukan dari penjualan, pembayaran ke mitra, dan biaya operasional.', [
            ['label' => 'Pemasukan', 'value' => rp($in), 'icon' => '📥'], ['label' => 'Pengeluaran', 'value' => rp($out), 'icon' => '📤'], ['label' => 'Saldo Kas', 'value' => rp($in - $out), 'icon' => '💰'],
        ]);
    }

    public function storeExpense(Request $r)
    {
        $d = $r->validate(['amount' => 'required|integer|min:1', 'note' => 'required|string|max:200', 'occurred_on' => 'required|date']);
        Finance::create($d + ['type' => 'keluar']);
        log_activity('Pengeluaran dicatat: '.$d['note']);

        return back()->with('ok', 'Pengeluaran dicatat');
    }

    public function payPartner(Request $r)
    {
        $d = $r->validate(['partner_id' => 'required|exists:partners,id', 'amount' => 'required|integer|min:1', 'note' => 'nullable|string|max:200']);
        $p = Partner::findOrFail($d['partner_id']);
        if ($d['amount'] > $p->balance()) {
            return back()->withInput()->withErrors(['amount' => 'Jumlah melebihi saldo mitra ('.rp($p->balance()).').']);
        }
        Finance::create(['type' => 'keluar', 'amount' => $d['amount'], 'partner_id' => $p->id, 'occurred_on' => now()->toDateString(), 'note' => 'Pembayaran ke '.$p->name.($d['note'] ? ' - '.$d['note'] : '')]);
        log_activity('Pembayaran ke mitra '.$p->name.' '.rp($d['amount']), $p->id);

        return back()->with('ok', 'Pembayaran mitra dicatat');
    }

    public function announcements(Request $r)
    {
        $rows = Announcement::query()->orderBy('published_on', 'desc')->orderBy('id', 'desc')->get()->map(fn ($a) => [
            Carbon::parse($a->published_on)->format('d M Y'), $a->title, $a->body ?: '-',
            ['actions' => [['label' => 'Hapus', 'url' => route('dash.announcements.destroy', $a), 'method' => 'DELETE', 'confirm' => true, 'class' => 'link-red']]],
        ])->values()->all();

        return $this->page('Pengumuman', [
            ['type' => 'form', 'title' => 'Buat Pengumuman', 'action' => route('dash.announcements.store'), 'submit' => 'Terbitkan', 'fields' => [
                ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                ['name' => 'published_on', 'label' => 'Tanggal', 'type' => 'date', 'value' => now()->toDateString(), 'required' => true],
                ['name' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
            ]],
            ['type' => 'table', 'title' => 'Daftar Pengumuman', 'cols' => ['Tanggal', 'Judul', 'Isi', 'Aksi'], 'rows' => $rows],
        ]);
    }

    public function storeAnnouncement(Request $r)
    {
        $d = $r->validate(['title' => 'required|string|max:150', 'published_on' => 'required|date', 'body' => 'nullable|string|max:1000']);
        Announcement::create($d);
        log_activity('Pengumuman baru: '.$d['title']);

        return back()->with('ok', 'Pengumuman terbit');
    }

    public function destroyAnnouncement(Request $r, string $id)
    {
        Announcement::findOrFail($id)->delete();

        return back()->with('ok', 'Pengumuman dihapus');
    }
}
