@extends('layouts.app')
@section('title', e('Detail Pesanan '.$order->code.' - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<?php $owner = auth()->check() && auth()->id() === $order->user_id;
    $wa = 'https://wa.me/'.config('kmp.whatsapp').'?text='.rawurlencode("Halo ".config('kmp.name').", saya ingin menanyakan pesanan {$order->code}"); ?>
<div class="{{ $owner ? 'acc' : '' }}">
    @if ($owner)<aside class="acc-side">@include('partials.acc-side', ['sub' => true])</aside>@endif
    <div class="acc-main">
        <h1 class="pg-title">Detail Pesanan</h1>
        <section class="blk od-head">
            <div class="od-grid">
                <div><small>No. Pesanan</small><b>{{ $order->code }}</b> @include('partials.copy', ['text' => $order->code])</div>
                <div><small>Tanggal Pesanan</small><span>{{ $order->created_at->format('d M Y, H:i') }}</span></div>
                <span class="pill big st-{{ $order->status }}">{{ $order->status_label }}</span>
            </div>
            <div class="od-addr"><small>Alamat Pengiriman</small><b>{{ $order->name }}</b><br><b>{{ $order->phone }}</b><p>{{ $order->address }}</p></div>
            <div class="od-meta">
                <div><span class="pay-ico sm">{!! icon_svg('truck') !!}</span><span><small>Metode Pengiriman</small><b>{{ $order->shipping_label }}</b></span></div>
                <div>{!! pay_icon(config('shop.payments.'.$order->payment) ?: ['icon' => '💳'], 'sm') !!}<span><small>Metode Pembayaran</small><b>{{ $order->payment_label }}</b><small class="muted">{{ config('shop.payment_status.'.$order->payment_status) }}</small></span></div>
            </div>
        </section>
        <div class="od-cols">
            <section>
                <h2 class="h2s">Produk yang Dipesan</h2>
                <div class="blk">
                    @foreach ($order->items as $it)
                    <?php $pp = \App\Models\Product::find($it->product_id); ?>
                    <div class="sum-it">@if ($pp)@include('partials.thumb', ['p' => $pp])@else<span class="thumb">{!! icon_svg('cart') !!}</span>@endif<span class="sit"><span class="sit-top"><b>{{ $it->name }}</b><span class="amt">Rp {{ number_format($it->price * $it->qty, 0, ',', '.') }}</span></span><small>{{ $it->qty }} {{ $it->unit }}</small></span></div>
                    @endforeach
                </div>
            </section>
            <aside class="blk sum-blk">
                <h2>Ringkasan Pembayaran</h2>
                <div class="sum"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                <div class="sum"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping, 0, ',', '.') }}</span></div>
                <div class="sum"><span>Diskon</span><span class="neg">{{ $order->discount ? '- Rp '.number_format($order->discount, 0, ',', '.') : 'Rp 0' }}</span></div>
                <div class="sum tot"><span>Total Pembayaran</span><b class="neg">Rp {{ number_format($order->total, 0, ',', '.') }}</b></div>
                @if ($order->payment_status !== 'paid' && $order->payment !== 'cod' && $order->status !== 'dibatalkan')<a class="btn-primary block" href="{{ route('payment.show', $order->code) }}">Bayar Sekarang</a>@endif
                <a class="btn-primary block" href="{{ route('order.progress', $order->code) }}">{!! icon_svg('truck') !!} Lacak Pesanan</a>
                <a class="btn-outline-g block" href="{{ $wa }}" target="_blank" rel="noopener">Hubungi Penjual</a>
            </aside>
        </div>
    </div>
</div>
@endsection
