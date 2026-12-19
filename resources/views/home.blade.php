@extends('layouts.app')
@section('content')


<section class="hero {{ site_img('full-hero-1') ? 'has-full' : '' }}" data-slider>
    <?php foreach (config('shop.hero') as $i => $h): ?>
    <?php $__full = site_img('full-hero-'.($i + 1)); ?>
    @if ($__full)
    <div class="slide full s{{ $i }} {{ $i === 0 ? 'on' : '' }}">
        <a href="{{ url($h['link']) }}"><img src="{{ $__full }}" alt="{{ str_replace("\n", ' ', $h['title']).'. '.str_replace("\n", ' ', $h['text']) }}" {!! $i === 0 ? '' : 'loading="lazy"' !!}></a>
    </div>
    @else
    <div class="slide s{{ $i }} {{ $i === 0 ? 'on' : '' }}">
        <div class="slide-txt">
            <small>{{ $h['kicker'] }}</small>
            <h1>{!! nl2br(e($h['title'])) !!}</h1>
            <p>{!! nl2br(e($h['text'])) !!}</p>
            <a class="btn-lime" href="{{ url($h['link']) }}">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</a>
        </div>
        <div class="slide-art">@include('partials.art', ['n' => 'hero-'.($i + 1), 'e' => $h['emoji']])</div>
    </div>
    @endif
    <?php endforeach; ?>
    <button class="nav-a l" data-prev aria-label="Sebelumnya">@include('partials.icon', ['n' => 'left'])</button>
    <button class="nav-a r" data-next aria-label="Berikutnya">@include('partials.icon', ['n' => 'right'])</button>
    <div class="dots"><?php foreach (config('shop.hero') as $i => $h): ?><i class="{{ $i === 0 ? 'on' : '' }}" data-dot="{{ $i }}"></i><?php endforeach; ?></div>
</section>


<?php
// Kartu kategori: urutan, nama tampilan, dan warna latar tiap kartu (ubah di sini)
$kc = [
    'sayuran'      => ['Sayuran Segar',  '#eaf6e4'],
    'bahan-pangan' => ['Bahan Pangan',   '#fdf1dc'],
    'rempah-bumbu' => ['Rempah & Bumbu', '#fde4e9'],
    'buah-buahan'  => ['Buah Segar',     '#eaf6e4'],
];
$bySlug = [];
foreach ($cats as $c) { $bySlug[$c->slug] = $c; }
?>
<section class="kcats-wrap">
    <h2 class="kcats-h">Shop By Categories</h2>
    <div class="kcats">
        <?php foreach ($kc as $slug => $meta): if (! isset($bySlug[$slug])) { continue; } $s = $bySlug[$slug]; ?>
        <a class="kc" style="background:{{ $meta[1] }}" href="{{ route('shop', ['kategori' => $slug]) }}">
            <span class="kc-img">@include('partials.art', ['n' => 'cat-'.$slug, 'e' => $s->emoji, 'alt' => $meta[0]])</span>
            <b>{{ $meta[0] }}</b>
            <small>{{ (int) ($counts[$slug] ?? 0) }} Product</small>
        </a>
        <?php endforeach; ?>
    </div>
</section>


@include('partials.section-head', ['title' => config('shop.sections.deals'), 'link' => route('shop', ['bagian' => 'deals'])])
<div class="grid"><?php foreach ($deals as $p): ?>@include('partials.product-card', ['p' => $p])<?php endforeach; ?></div>

@if ($__i = site_img('full-banner-sayur'))
<a class="banner full" href="{{ route('shop', ['kategori' => 'sayuran']) }}"><img src="{{ $__i }}" alt="Sayur &amp; Buah Segar Pilihan Terbaik. Nikmati kesegaran alami setiap hari" loading="lazy"></a>
@else
<a class="banner b-green" href="{{ route('shop', ['kategori' => 'sayuran']) }}">
    <div><h3>Sayur &amp; Buah Segar<br>Pilihan Terbaik</h3><p>Nikmati kesegaran alami setiap hari</p><span class="btn-dark">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div>
    <div class="b-art">@include('partials.art', ['n' => 'banner-sayur', 'e' => '🍅🥬🥕🫑🍋'])</div>
</a>
@endif


@include('partials.section-head', ['title' => 'Produk Pilihan', 'link' => route('shop', ['bagian' => 'featured'])])
<div class="grid"><?php foreach ($featured as $p): ?>@include('partials.product-card', ['p' => $p])<?php endforeach; ?></div>

@if ($__i = site_img('full-banner-organik'))
<a class="banner full" href="{{ route('shop', ['kategori' => 'buah-buahan']) }}"><img src="{{ $__i }}" alt="Produk &amp; Organik Untuk Hidup Lebih Sehat. Pilihan terbaik untuk keluarga Anda" loading="lazy"></a>
@else
<a class="banner b-organic" href="{{ route('shop', ['kategori' => 'buah-buahan']) }}">
    <div><h3>Produk &amp; Organik<br>Untuk Hidup Lebih Sehat</h3><p>Pilihan terbaik untuk keluarga Anda</p><span class="btn-dark">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div>
    <div class="b-art">@include('partials.art', ['n' => 'banner-organik', 'e' => '🧺🥕🍎'])</div>
    <span class="seal">100%<br>ORGANIK</span>
</a>
@endif


@include('partials.section-head', ['title' => config('shop.sections.limited'), 'link' => route('shop', ['bagian' => 'limited'])])
<div class="grid"><?php foreach ($limited as $p): ?>@include('partials.product-card', ['p' => $p])<?php endforeach; ?></div>


<h2 class="center">What our customers are saying</h2>
<section class="testi" data-testi>
    <?php foreach (config('shop.testimonials') as $i => $t): ?>
    <div class="t-item {{ $i === 0 ? 'on' : '' }}">
        <div class="t-who"><span class="avatar">@include('partials.art', ['n' => 'avatar-'.($i + 1), 'e' => $t['emoji']])</span><b>{{ $t['name'] }}</b><small>{{ $t['role'] }}</small><span class="stars" aria-label="Rating {{ $t['rating'] ?? 5 }} dari 5">{!! str_repeat(icon_svg('star'), (int) ($t['rating'] ?? 5)) !!}</span></div>
        <p>“{{ $t['text'] }}”</p>
    </div>
    <?php endforeach; ?>
    <div class="t-ctl"><button data-tprev aria-label="Sebelumnya">@include('partials.icon', ['n' => 'left'])</button><button data-tnext aria-label="Berikutnya">@include('partials.icon', ['n' => 'right'])</button>
        <span class="t-dots"><?php foreach (config('shop.testimonials') as $i => $t): ?><i class="{{ $i === 0 ? 'on' : '' }}"></i><?php endforeach; ?></span></div>
</section>


<div class="promo2">
    @if (site_img('full-banner-promo-30') && site_img('full-banner-beras'))
    <a class="banner full" href="{{ route('shop', ['kategori' => 'sayuran']) }}"><img src="{{ site_img('full-banner-promo-30') }}" alt="Get 30% OFF All Vegetable Products. Hanya untuk pembelian tertentu" loading="lazy"></a>
    <a class="banner full" href="{{ route('shop', ['kategori' => 'bahan-pangan']) }}"><img src="{{ site_img('full-banner-beras') }}" alt="Beras &amp; Kacang Langsung dari Petani!" loading="lazy"></a>
    @else
    <a class="banner b-purple" href="{{ route('shop', ['kategori' => 'sayuran']) }}">
        <div><h3><span class="y">Get 30% OFF</span> All<br>Vegetable Products</h3><p>Hanya untuk pembelian tertentu</p><span class="btn-white">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div>
        <div class="b-art">@include('partials.art', ['n' => 'banner-promo-30', 'e' => '🥬🫑🍅'])</div>
    </a>
    <a class="banner b-orange" href="{{ route('shop', ['kategori' => 'bahan-pangan']) }}">
        <div><h3>Beras &amp; Kacang<br>Langsung dari Petani!</h3></div>
        <div class="b-art">@include('partials.art', ['n' => 'banner-beras', 'e' => '🍚'])</div>
    </a>
    @endif
</div>


<div class="flash-h">
    <div>
        <span class="flash-pill">Flash Sale</span>
        <h2>{{ config('shop.sections.segar') }}</h2>
    </div>
    <div class="flash-end">@include('partials.icon', ['n' => 'clock']) Berakhir dalam
        <span class="cd" data-countdown="{{ max(0, strtotime('tomorrow') - time()) }}"><b data-h>00</b><i>:</i><b data-m>00</b><i>:</i><b data-s>00</b></span>
    </div>
</div>
<div class="rail-wrap">
    <div class="rail" id="rail"><?php foreach ($segar as $p): ?>@include('partials.product-card', ['p' => $p])<?php endforeach; ?></div>
    <button class="rail-next" id="railNext" aria-label="Geser ke kanan">@include('partials.icon', ['n' => 'right'])</button>
</div>


<div class="sec-h"><h2>{{ config('shop.sections.monthly') }}</h2></div>
@if ($__i = site_img('full-banner-monthly'))
<a class="banner full" href="{{ route('shop', ['bagian' => 'monthly']) }}"><img src="{{ $__i }}" alt="Diskon Spesial Minggu Ini. Lengkapi kebutuhan dapurmu dengan hemat!" loading="lazy"></a>
@else
<a class="banner b-crimson" href="{{ route('shop', ['bagian' => 'monthly']) }}">
    <div><h3>Diskon Spesial<br>Minggu Ini</h3><p>Lengkapi kebutuhan dapurmu dengan hemat!</p><span class="btn-white">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div>
    <div class="b-art">@include('partials.art', ['n' => 'banner-monthly', 'e' => '🍅🫑🥬🍋🥕'])</div>
</a>
@endif
<div class="grid"><?php foreach ($monthly as $p): ?>@include('partials.product-card', ['p' => $p])<?php endforeach; ?></div>


<?php $st = config('kmp.store'); $stDest = $st['lat'].','.$st['lng'];
    $stWa = 'https://wa.me/'.config('kmp.whatsapp').'?text='.rawurlencode('Halo '.config('kmp.name').', saya ingin bertanya.'); ?>
<section class="loc" id="lokasi">
    <div class="loc-info">
        <h2>Lokasi Toko</h2>
        <p class="loc-name"><b>{{ $st['name'] }}</b></p>
        <p class="loc-addr">{{ $st['address'] }}</p>
        <p class="muted">{{ config('kmp.phone') }}</p>
        <div class="loc-btns">
            <a class="go" href="{{ 'https://www.google.com/maps/dir/?api=1&destination='.$stDest }}" target="_blank" rel="noopener">@include('partials.icon', ['n' => 'pin']) Petunjuk Arah</a>
            <a class="wa" href="{{ $stWa }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </div>
    <div class="loc-map"><iframe title="Peta lokasi {{ $st['name'] }}" src="{{ 'https://maps.google.com/maps?q='.$stDest.'&z=17&output=embed' }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
</section>

<h2 class="center faq-h">Answers to Common Questions</h2>
<div class="faq">
    <?php foreach (config('shop.faqs') as $f): ?>
    <details><summary>{{ $f['q'] }} @include('partials.icon', ['n' => 'right'])</summary><p>{{ $f['a'] }}</p></details>
    <?php endforeach; ?>
</div>
<a class="btn-dark sm" href="{{ route('page', 'faq') }}">Lihat Semua FAQ</a>


@if ($__i = site_img('full-banner-cashback'))
<a class="banner full" href="{{ route('shop') }}"><img src="{{ $__i }}" alt="Get 20% Cashback on {{ config('kmp.name') }} Orders. Semua produk pilihan untuk Anda" loading="lazy"></a>
@else
<a class="banner b-cashback" href="{{ route('shop') }}">
    <div class="c-art">@include('partials.art', ['n' => 'banner-cashback', 'e' => ''])</div>
    <div class="c"><h3>Get 20% Cashback on<br>{{ config('kmp.name') }} Orders</h3><p>Semua produk pilihan untuk Anda</p><span class="btn-outline-g">Belanja Sekarang @include('partials.icon', ['n' => 'arrow'])</span></div>
</a>
@endif
@endsection
