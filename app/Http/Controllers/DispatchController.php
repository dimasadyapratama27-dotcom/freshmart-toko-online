<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DispatchController extends DashBase
{
    public function index(Request $r)
    {
        $drivers = ['' => '- pilih driver -'] + $this->drivers();
        $rows = Order::query()->where('status', 'diproses')->whereNull('pickup_at')->orderBy('id')->get()->map(fn ($o) => [
            $o->code, $this->partnerNames($o, true), $this->itemsText($o), $o->created_at->format('d M Y'),
            $o->isReady() ? $this->pill('Siap dijemput', 'st-diproses') : $this->pill('Belum siap', 'st-menunggu'),
            $o->driver_id ? $this->pill('Sudah ada driver', 'st-selesai') : $this->pill('Belum ada driver', 'st-menunggu'),
            ['select' => ['url' => route('dash.assign.update', $o), 'method' => 'PATCH', 'name' => 'driver_id', 'options' => $drivers, 'selected' => $o->driver_id, 'button' => 'Tugaskan']],
        ])->values()->all();

        return $this->page('Penugasan Driver', [['type' => 'table', 'cols' => ['Kode', 'Mitra (lokasi jemput)', 'Barang', 'Tanggal', 'Kesiapan', 'Status', 'Driver'], 'rows' => $rows, 'empty' => 'Tidak ada pesanan yang menunggu driver.']],
            'Driver bisa mengambil tugas sendiri. Di sini Anda bisa menugaskan atau mengganti driver selama barang belum dijemput.');
    }

    public function update(Request $r, string $id)
    {
        $order = Order::findOrFail($id);
        abort_unless($order->status === 'diproses' && ! $order->pickup_at, 422, 'Pesanan ini sudah dijemput atau tidak sedang diproses.');
        $d = $r->validate(['driver_id' => 'required|exists:users,id']);
        $drv = User::query()->where('id', $d['driver_id'])->where('role', 'driver')->where('active', 1)->first();
        abort_unless($drv, 404);
        $order->update(['pickup_driver_id' => $drv->id, 'driver_id' => $drv->id]);
        log_activity($drv->name.' ditugaskan untuk pesanan #'.$order->code);

        return back()->with('ok', 'Driver ditugaskan');
    }
}
