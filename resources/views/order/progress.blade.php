@extends('layouts.app')
@section('title', e('Lacak Pesanan '.$order->code.' - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<?php $owner = auth()->check() && auth()->id() === $order->user_id;
    $steps = $order->timeline();
    $msg = match ($order->status) {
        'dikirim' => 'Pesanan kamu sedang dalam perjalanan.',
        'selesai' => 'Pesanan kamu sudah sampai.',
        'dibatalkan' => 'Pesanan ini dibatalkan.',
        default => 'Pesanan kamu sedang kami siapkan.',
    }; ?>
<div class="{{ $owner ? 'acc' : '' }}">
    @if ($owner)<aside class="acc-side">@include('partials.acc-side', ['sub' => true])</aside>@endif
    <div class="acc-main">
        <h1 class="pg-title">Detail Pesanan</h1>
        <p class="pg-sub">No. Pesanan <b>{{ $order->code }}</b> · <a href="{{ route('order.show', $order->code) }}">Lihat rincian</a></p>
        <div class="blk tl">
            @foreach ($steps as $k => $s)
            <div class="tl-step {{ $s['done'] ? 'done' : '' }}"><i>{!! icon_svg('check') !!}</i><b>{{ $s['label'] }}</b><small>{{ $s['text'] }}</small></div>
            @endforeach
        </div>
        <section class="blk">
            <h2 class="h2s">Informasi Pengiriman</h2>
            <div class="ship-info">
                <div>@if ($order->courier)<p>Kurir: {{ $order->courier }}</p><p>No. Resi: <b>{{ $order->tracking_no ?: '-' }}</b></p>@else<p class="muted">Informasi kurir akan muncul setelah pesanan dikirim.</p>@endif</div>
                @if ($order->courier && $order->tracking_no)<a class="btn-dark" href="https://www.google.com/search?q={{ urlencode($order->courier.' '.$order->tracking_no) }}" target="_blank" rel="noopener">Lacak Paket</a>@endif
            </div>
            <div class="truck"><span class="truck-ico">{!! icon_svg('truck') !!}</span><p>{{ $msg }}<br>Terima kasih telah berbelanja di {{ config('kmp.name') }}.</p><span class="leaf">{!! icon_svg('leaf') !!}</span></div>
        </section>
        <section class="blk">
            <h2 class="h2s">Produk yang Dipesan</h2>
            <div class="pgrid">
                @foreach ($order->items as $it)
                <?php $pp = \App\Models\Product::find($it->product_id); ?>
                <div class="pg-it">@if ($pp)@include('partials.thumb', ['p' => $pp])@else<span class="thumb">{!! icon_svg('cart') !!}</span>@endif<b>{{ $it->name }}</b><small>{{ $it->qty }} {{ $it->unit }}</small><span class="neg">Rp {{ number_format($it->price, 0, ',', '.') }}/{{ $it->unit }}</span></div>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection
