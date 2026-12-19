@extends('layouts.dash')
@section('title', e('Pesanan'))
@section('content')
<div class="sec-h"><h2>Pesanan</h2></div>
<div class="tbl-wrap"><table class="tbl dtbl">
    <tr><th>Kode</th><th>Pemesan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Tanggal</th><th></th></tr>
    <?php $__e1 = true; foreach ($orders as $o): $__e1 = false; ?>
    <tr><td data-label="Kode"><b>{{ $o->code }}</b></td><td data-label="Pemesan">{{ $o->name }}<br><small class="muted">{{ $o->phone }}</small></td>
        <td data-label="Total">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
        <td data-label="Pembayaran">{{ $o->payment_label }}<br><small class="muted">{{ config('shop.payment_status.'.$o->payment_status) }}</small></td>
        <td data-label="Status"><span class="pill st-{{ $o->status }}">{{ $o->status_label }}</span></td>
        <td data-label="Tanggal">{{ $o->created_at->format('d M Y H:i') }}</td>
        <td data-label=""><div class="t-act"><a class="lnk" href="{{ route('admin.pesanan.show', $o) }}">Detail</a></div></td></tr>
    <?php endforeach; if ($__e1): ?>
    <tr><td colspan="7" class="muted">Belum ada pesanan.</td></tr>
    @endif
</table></div>
@endsection
