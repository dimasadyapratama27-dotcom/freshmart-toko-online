@extends('layouts.app')
@section('title', e('Pembayaran Berhasil - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<?php $cod = $order->payment === 'cod' && $order->payment_status !== 'paid'; ?>
<div class="res">
    <div class="res-art ok">@include('partials.logo-icon')<span class="res-badge">{!! icon_svg('check') !!}</span></div>
    <h1 class="res-t ok">{{ $cod ? 'Pesanan Berhasil Dibuat!' : 'Pembayaran Berhasil!' }}</h1>
    <p class="res-p">{{ $cod ? 'Pesanan kamu sudah kami terima. Siapkan pembayaran saat barang diterima.' : 'Pesanan kamu sudah berhasil dibayar.' }}<br>Terima kasih telah berbelanja di {{ config('kmp.name') }}.</p>
    @include('payment._box')
    <a class="btn-primary block" href="{{ route('order.show', $order->code) }}">Lihat Detail Pesanan</a>
    <a class="btn-outline-g block" href="{{ route('home') }}">Kembali ke Beranda</a>
    <div class="res-deco">{!! icon_svg('cart') !!}</div>
</div>
@endsection
