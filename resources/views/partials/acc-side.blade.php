<?php $u = auth()->user();
    $f = request()->query('status', 'semua');
    $onOrders = request()->routeIs('account.orders') || request()->routeIs('order.*') || ($sub ?? false);
    $link = fn ($label, $url, $on = false) => '<a class="'.($on ? 'on' : '').'" href="'.$url.'">'.$label.'</a>'; ?>
<div class="acc-prof"><span class="acc-av">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span><div><b>{{ $u->name }}</b><small>{{ $u->email }}</small></div></div>
<nav class="acc-menu">
    <a href="{{ route('home') }}">{!! icon_svg('home') !!} Beranda</a>
    <a class="{{ $onOrders ? 'on' : '' }}" href="{{ route('account.orders') }}">{!! icon_svg('box') !!} Pesanan Saya</a>
    @if ($onOrders)
    <div class="acc-sub">
        <a class="{{ request()->routeIs('account.orders') && $f === 'semua' ? 'on' : '' }}" href="{{ route('account.orders') }}">Semua Pesanan</a>
        <a class="{{ $f === 'proses' ? 'on' : '' }}" href="{{ route('account.orders', ['status' => 'proses']) }}">Dalam Proses</a>
        <a class="{{ $f === 'dikirim' ? 'on' : '' }}" href="{{ route('account.orders', ['status' => 'dikirim']) }}">Dikirim</a>
        <a class="{{ $f === 'selesai' ? 'on' : '' }}" href="{{ route('account.orders', ['status' => 'selesai']) }}">Selesai</a>
        <a class="{{ $f === 'dibatalkan' ? 'on' : '' }}" href="{{ route('account.orders', ['status' => 'dibatalkan']) }}">Dibatalkan</a>
    </div>
    @endif
    <a class="{{ request()->routeIs('account.wishlist') ? 'on' : '' }}" href="{{ route('account.wishlist') }}">{!! icon_svg('heart') !!} Favorit</a>
    <a class="{{ request()->routeIs('account.addresses') ? 'on' : '' }}" href="{{ route('account.addresses') }}">@include('partials.icon', ['n' => 'pin']) Alamat Saya</a>
    <a class="{{ request()->routeIs('account.payments') ? 'on' : '' }}" href="{{ route('account.payments') }}">{!! icon_svg('card') !!} Metode Pembayaran</a>
    <a href="{{ route('page', 'bantuan') }}">{!! icon_svg('help') !!} Bantuan</a>
    <a class="{{ request()->routeIs('account.settings') ? 'on' : '' }}" href="{{ route('account.settings') }}">{!! icon_svg('cog') !!} Pengaturan</a>
</nav>
<form method="POST" action="{{ route('logout') }}" data-confirm="Kamu akan keluar dari akun ini." data-confirm-title="Keluar dari akun?">@csrf<button class="btn-dark block">Keluar</button></form>
