@extends('layouts.app')
@section('title', e('Pembayaran Gagal - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<div class="res">
    <div class="res-art bad">@include('partials.logo-icon')<span class="res-badge">{!! icon_svg('x') !!}</span></div>
    <?php $__late = $order->expires_at && $order->expires_at->lt(now()); ?>
    @if ($__late)
    <h1 class="res-t bad">Waktu Pembayaran Habis</h1>
    <p class="res-p">Pesanan dibatalkan karena belum dibayar sampai batas waktu.<br>Kamu bisa membukanya lagi bila stok masih tersedia.</p>
    @else
    <h1 class="res-t bad">Pembayaran Gagal!</h1>
    <p class="res-p">Maaf, pembayaran kamu tidak berhasil diproses.<br>Silakan coba lagi atau pilih metode pembayaran lain.</p>
    @endif
    @include('payment._box')
    <form method="POST" action="{{ route('payment.retry', $order->code) }}">@csrf<button class="btn-red block">{!! $__late ? 'Buka Pesanan Lagi' : 'Coba Bayar Lagi' !!}</button></form>
    <a class="btn-red-o block" href="{{ route('payment.method', $order->code) }}">Pilih Metode Pembayaran Lain</a>
    <div class="tip bad"><span>!</span><div><p>Jika masalah berlanjut, hubungi Customer Service kami.</p><a href="https://wa.me/{{ config('kmp.whatsapp') }}" target="_blank" rel="noopener">Hubungi via WhatsApp</a></div><i>{!! icon_svg('leaf') !!}</i></div>
</div>
@endsection
