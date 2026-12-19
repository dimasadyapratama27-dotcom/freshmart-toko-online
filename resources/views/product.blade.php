@extends('layouts.app')
@section('title', e($product->name.' - '.config('kmp.name')))
@section('content')
<div class="pd">
    <div class="pd-img">@if ($product->image_url)<img src="{{ $product->image_url }}" alt="{{ $product->name }}">@else<span class="emo big">{!! ui_icon('🍃') !!}</span>@endif</div>
    <div class="pd-info">
        <a class="muted" href="{{ route('shop', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        <h1>{{ $product->name }}</h1>
        <div class="pd-price"><b>Rp {{ $product->rupiah }}</b><small>/{{ $product->unit }}</small></div>
        @if ($product->partner)<p class="seller-box">{!! icon_svg('handshake') !!} Dijual oleh <b>{{ $product->partner->name }}</b> · {{ $product->partner->location }}</p>@endif
        <p class="muted">Stok: {{ $product->stock }} {{ $product->unit }}</p>
        <p>{{ $product->description ?: 'Produk segar pilihan, dikirim dalam kondisi terbaik langsung ke rumah Anda.' }}</p>
        <form method="POST" action="{{ route('cart.add', $product) }}" class="pd-buy">@csrf
            <input type="number" name="qty" value="1" min="1" max="99" aria-label="Jumlah">
            <button class="btn-primary">@include('partials.icon', ['n' => 'cart']) Tambah ke Keranjang</button>
        </form>
        @if (auth()->check())
        <form method="POST" action="{{ route('account.wishlist.toggle', $product) }}">@csrf
            <button class="btn-outline-g sm">{!! $wished ? icon_svg('heart-fill').' Hapus dari Wishlist' : icon_svg('heart').' Simpan ke Wishlist' !!}</button></form>
        @else
        <a class="muted" href="{{ route('customer.login') }}">Masuk untuk menyimpan ke wishlist</a>
        @endif
    </div>
</div>
@if ($related->isNotEmpty())
@include('partials.section-head', ['title' => 'Produk Serupa'])
<div class="grid">@foreach ($related as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
@endif
@endsection
