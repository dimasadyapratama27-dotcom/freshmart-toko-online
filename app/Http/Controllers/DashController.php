<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\DashData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashController extends DashBase
{
    public function home(Request $r)
    {
        return view('dash.home', ['d' => DashData::for(Auth::user())]);
    }

    public function notifications(Request $r)
    {
        $u = Auth::user();
        $q = ActivityLog::query()->latest()->take(60);
        if ($u->role !== 'admin') {
            $pid = $u->partner ? $u->partner->id : 0;
            $q->whereRaw('(user_id = ? OR partner_id = ?)', [$u->id, $pid]);
        }
        $rows = $q->get()->map(fn ($l) => [$l->created_at->format('d M Y H:i'), $l->text])->values()->all();

        return $this->page('Notifikasi', [['type' => 'table', 'cols' => ['Waktu', 'Pemberitahuan'], 'rows' => $rows, 'empty' => 'Belum ada notifikasi.']], 'Aktivitas terbaru yang berkaitan dengan Anda.');
    }
}
