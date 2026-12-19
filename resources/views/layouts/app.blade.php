<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b6b4d">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ config('kmp.name') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>@yield('title', config('kmp.name').' - Sayur, Buah & Hasil Tani Segar')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset_v('css/app.css') }}">
</head>
@php $hideTabbar = ! auth()->check() && request()->routeIs('home'); @endphp
<body class="{{ $hideTabbar ? 'no-tabbar' : '' }}">
@include('partials.svg-defs')
<header class="hdr">
    <div class="wrap hdr-in">
        <button class="icon-btn menu-btn" data-drawer="open" aria-label="Menu">@include('partials.icon', ['n' => 'menu'])</button>
        <a class="logo" href="{{ route('home') }}">@include('partials.logo')</a>
        <nav class="nav-desk">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ route('shop', ['bagian' => 'featured']) }}">Best Seller</a>
            <a href="{{ route('promo') }}">Promo</a>
            <a href="{{ route('page', 'faq') }}">FAQ</a>
            <a href="{{ route('home') }}#lokasi">Lokasi</a>
        </nav>
        <form class="search" action="{{ route('shop') }}" method="GET">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk, kategori, atau merek...">
            <button aria-label="Cari">@include('partials.icon', ['n' => 'search'])</button>
        </form>
        <a class="hbtn" href="{{ auth()->check() ? (auth()->user()->role !== 'konsumen' ? route('dash.home') : route('account.orders')) : route('customer.login') }}">
            @include('partials.icon', ['n' => 'user'])<span>{{ auth()->check() ? Str::limit(explode(' ', auth()->user()->name)[0], 8, '') : 'Masuk' }}</span></a>
        <a class="hbtn cart-btn" href="{{ route('cart') }}">
            @include('partials.icon', ['n' => 'cart'])
            @if ($cartCount > 0)<b class="badge">{{ $cartCount }}</b>@endif<span>Keranjang</span></a>
    </div>
</header>

<div class="drawer" id="drawer" hidden>
    <div class="drawer-bg" data-drawer="close"></div>
    <aside class="drawer-box">
        <div class="drawer-top"><a class="logo" href="{{ route('home') }}">@include('partials.logo')</a>
            <button class="icon-btn" data-drawer="close" aria-label="Tutup">{!! icon_svg('x') !!}</button></div>
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('shop') }}">Semua Produk</a>
        <a href="{{ route('shop', ['kategori' => 'sayuran']) }}">Sayuran</a>
        <a href="{{ route('shop', ['kategori' => 'buah-buahan']) }}">Buah-buahan</a>
        <a href="{{ route('shop', ['kategori' => 'bahan-pangan']) }}">Bahan Pangan</a>
        <a href="{{ route('shop', ['kategori' => 'rempah-bumbu']) }}">Rempah &amp; Bumbu</a>
        <a href="{{ route('shop', ['bagian' => 'monthly']) }}">Promo</a>
        <a href="{{ route('page', 'faq') }}">FAQ</a>
        <a href="{{ route('home') }}#lokasi">Lokasi Toko</a>
        <a href="{{ route('cart') }}">Keranjang</a>
        <a href="{{ route('track') }}">Track Order</a>
        @if (auth()->check())
            <a href="{{ route('account.orders') }}">Akun Saya</a>
            <form method="POST" action="{{ route('logout') }}" data-confirm="Kamu akan keluar dari akun ini." data-confirm-title="Keluar dari akun?">@csrf<button class="drawer-out">Keluar</button></form>
        @else
            <a href="{{ route('customer.login') }}">Masuk / Daftar</a>
        @endif
    </aside>
</div>

@if (session('ok'))<div class="toast" id="toast">{{ session('ok') }}</div>@endif

<main class="wrap main">@yield('content')</main>

<footer class="wrap">
@hasSection('compactfooter')
    <div class="foot foot-c2">
        <a class="logo light" href="{{ route('home') }}">@include('partials.logo')</a>
        <nav class="foot-links"><a href="{{ route('page', 'tentang-kami') }}">Tentang Kami</a><i>|</i><a href="{{ route('page', 'bantuan') }}">Bantuan</a><i>|</i><a href="{{ route('page', 'syarat-ketentuan') }}">Syarat &amp; Ketentuan</a><i>|</i><a href="{{ route('page', 'kebijakan-privasi') }}">Kebijakan Privasi</a></nav>
        <div class="soc"><a class="s-fb" href="{{ social_url('facebook') }}" target="_blank" rel="noopener" aria-label="Facebook">{!! social_svg('fb') !!}</a><a class="s-ig" href="{{ social_url('instagram') }}" target="_blank" rel="noopener" aria-label="Instagram">{!! social_svg('ig') !!}</a><a class="s-yt" href="{{ social_url('youtube') }}" target="_blank" rel="noopener" aria-label="YouTube">{!! social_svg('yt') !!}</a></div>
    </div>
@else
    <div class="foot">
        <div class="foot-grid">
            <div>
                <a class="logo light" href="{{ route('home') }}">@include('partials.logo')</a>
                <p class="foot-c">@include('partials.icon', ['n' => 'phone']) {{ config('kmp.phone') }}</p>
                <p class="foot-c">@include('partials.icon', ['n' => 'mail']) {{ config('kmp.email') }}</p>
                <div class="soc"><a class="s-wa" href="https://wa.me/{{ config('kmp.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp">{!! social_svg('wa') !!}</a><a class="s-ig" href="{{ social_url('instagram') }}" target="_blank" rel="noopener" aria-label="Instagram">{!! social_svg('ig') !!}</a><a class="s-tt" href="{{ social_url('tiktok') }}" target="_blank" rel="noopener" aria-label="TikTok">{!! social_svg('tt') !!}</a></div>
            </div>
            <div><h4>Menu</h4>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('shop') }}">Shop</a>
                <a href="{{ route('shop') }}">Categories</a>
                <a href="{{ route('shop', ['bagian' => 'featured']) }}">Best Seller</a>
                <a href="{{ route('track') }}">Track Order</a>
                <a href="{{ route('page', 'tentang-kami') }}">Our Story</a></div>
            <div><h4>Layanan</h4>
                <a href="{{ route('page', 'tentang-kami') }}">Tentang Kami</a>
                <a href="{{ route('page', 'cara-pembelian') }}">Cara Pemesanan</a>
                <a href="{{ route('page', 'pengiriman') }}">Pengiriman</a>
                <a href="{{ route('page', 'faq') }}">FAQ</a></div>
            <div><h4>Akun</h4>
                <a href="{{ route('customer.login') }}">Login / Daftar</a>
                <a href="{{ route('account.orders') }}">Pesanan Saya</a>
                <a href="{{ route('account.wishlist') }}">Wishlist</a>
                <a href="{{ route('account.addresses') }}">Alamat</a>
                <a href="{{ route('account.settings') }}">Pengaturan</a></div>
        </div>
        <div class="foot-bot">
            <span>© {{ date('Y') }} {{ config('kmp.name') }}. Semua hak dilindungi.</span>
            <span class="pay">@foreach (['visa' => 'VISA', 'gopay' => 'GoPay', 'ovo' => 'OVO', 'qris' => 'QRIS'] as $f => $n)<i><img src="{{ asset('images/pay/' . $f . '.png') }}" alt="{{ $n }}" loading="lazy"></i>@endforeach</span>
        </div>
    </div>
@endif
</footer>
@unless ($hideTabbar)
@include('partials.tabbar')
@endunless
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
