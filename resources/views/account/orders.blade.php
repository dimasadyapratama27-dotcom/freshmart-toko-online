@extends('account.layout')
@section('account')
<h1 class="pg-title">Pesanan Saya</h1>
@if ($orders->isEmpty())
    <div class="empty">Belum ada pesanan{{ $filter !== 'semua' ? ' pada kategori ini' : '' }}. <a href="{{ route('shop') }}">Mulai belanja</a></div>
@else
<div class="ord-list">
    @foreach ($orders as $o)
    <a class="ord-card" href="{{ route('order.show', $o->code) }}">
        <div class="ord-top"><b>{{ $o->code }}</b><span class="pill st-{{ $o->status }}">{{ $o->status_label }}</span></div>
        <div class="ord-mid">@foreach ($o->items->take(4) as $it)<?php $__pp = \App\Models\Product::find($it->product_id); ?><span class="thumb sm">@if ($__pp && $__pp->image_url)<img src="{{ $__pp->image_url }}" alt="{{ $it->name }}" loading="lazy">@else{!! ui_icon($__pp ? $__pp->emoji : '🛒') !!}@endif</span>@endforeach<small class="muted">{{ $o->items->count() }} produk · {{ $o->created_at->format('d M Y, H:i') }}</small></div>
        <div class="ord-bot"><span>Total Pembayaran</span><b>Rp {{ number_format($o->total, 0, ',', '.') }}</b></div>
    </a>
    @endforeach
</div>
@endif
@endsection
