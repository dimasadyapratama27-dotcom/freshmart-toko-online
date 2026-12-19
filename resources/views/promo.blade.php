@extends('layouts.app')
@section('title', e('Promo - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<h1 class="pg-title">Promo</h1>
<p class="pg-sub">Penawaran terbaik untuk belanja hemat setiap hari.</p>
<?php
$__pb = [
    ['img' => 'full-banner-promo-30', 'href' => route('shop', ['kategori' => 'sayuran']), 'alt' => 'Get 30% OFF All Vegetable Products. Hanya untuk pembelian tertentu'],
    ['img' => 'full-banner-monthly', 'href' => route('shop', ['bagian' => 'monthly']), 'alt' => 'Diskon Spesial Minggu Ini. Lengkapi kebutuhan dapurmu dengan hemat!'],
    ['img' => 'full-banner-beras', 'href' => route('shop', ['kategori' => 'bahan-pangan']), 'alt' => 'Beras & Kacang Langsung dari Petani!'],
];
$__full = site_img('full-banner-promo-30') && site_img('full-banner-monthly') && site_img('full-banner-beras');
?>
<div class="promo-banners">
<?php if ($__full): foreach ($__pb as $b): ?>
    <a class="banner full" href="{{ $b['href'] }}"><img src="{{ site_img($b['img']) }}" alt="{{ $b['alt'] }}" loading="lazy"></a>
<?php endforeach; else: ?>
    <a class="banner b-purple" href="{{ route('shop', ['kategori' => 'sayuran']) }}"><div><h3><span class="y">Get 30% OFF</span> All<br>Vegetable Products</h3><p>Hanya untuk pembelian tertentu</p><span class="btn-white">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div><div class="b-art">@include('partials.art', ['n' => 'banner-promo-30', 'e' => '🥬🫑🍅'])</div></a>
    <a class="banner b-crimson" href="{{ route('shop', ['bagian' => 'monthly']) }}"><div><h3>Diskon Spesial<br>Minggu Ini</h3><p>Lengkapi kebutuhan dapurmu dengan hemat!</p><span class="btn-white">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div><div class="b-art">@include('partials.art', ['n' => 'banner-monthly', 'e' => '🍅🫑🥬🍋🥕'])</div></a>
    <a class="banner b-orange" href="{{ route('shop', ['kategori' => 'bahan-pangan']) }}"><div><h3>Beras &amp; Kacang<br>Langsung dari Petani!</h3></div><div class="b-art">@include('partials.art', ['n' => 'banner-beras', 'e' => '🍚'])</div></a>
@endif
</div>

<div class="sec-h"><h2>Kode Promo</h2></div>
<div class="codes">
    @foreach ($codes as $p)
    <div class="code-card">
        <div><b>{{ $p->code }}</b><small>{{ $p->type === 'flat' ? 'Potongan Rp '.number_format($p->value, 0, ',', '.') : 'Diskon '.$p->value.'%'.($p->max_discount ? ' (maks Rp '.number_format($p->max_discount, 0, ',', '.').')' : '') }}</small></div>
        @include('partials.copy', ['text' => $p->code])
    </div>
    @endforeach
</div>
<p class="muted">Masukkan kode di halaman Keranjang sebelum pembayaran.</p>

@include('partials.section-head', ['title' => 'Monthly Grocery Deal', 'link' => route('shop', ['bagian' => 'monthly'])])
<div class="grid">@foreach ($monthly as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
@include('partials.section-head', ['title' => 'Limited Products', 'link' => route('shop', ['bagian' => 'limited'])])
<div class="grid">@foreach ($limited as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
@endsection
