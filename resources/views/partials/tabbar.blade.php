<?php $tabs = [
        ['Beranda', 'home', 'home', ['home']],
        ['Kategori', 'categories', 'grid', ['categories', 'shop']],
        ['Promo', 'promo', 'tag', ['promo']],
        ['Akun', 'account.menu', 'user', ['account.*', 'customer.*', 'order.*', 'payment.*', 'track*']],
        ['Keranjang', 'cart', 'cart', ['cart', 'checkout']],
    ]; ?>
<nav class="tabbar" aria-label="Navigasi utama">
    @foreach ($tabs as [$label, $route, $icon, $on])
    <a class="{{ request()->routeIs(...$on) ? 'on' : '' }}" href="{{ route($route) }}">
        @include('partials.icon', ['n' => $icon])
        @if ($icon === 'cart' && $cartCount > 0)<b class="badge">{{ $cartCount }}</b>@endif
        <span>{{ $label }}</span>
    </a>
    @endforeach
</nav>
