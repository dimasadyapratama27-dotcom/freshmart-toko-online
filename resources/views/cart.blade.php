@extends('layouts.app')
@section('title', e('Keranjang - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<h1 class="pg-title">Keranjang Belanja</h1>
<p class="pg-sub">Cek kembali produk yang kamu pilih sebelum melanjutkan pembayaran.</p>
@if ($items->isEmpty())
    <div class="empty">Keranjang masih kosong. <a href="{{ route('shop') }}">Mulai belanja</a></div>
@else
<div class="crt" id="crt" data-ship="{{ $shipping }}" data-ptype="{{ $promo['type'] ?? '' }}" data-pval="{{ $promo['value'] ?? 0 }}" data-pmax="{{ $promo['max'] ?? 0 }}">
    <div class="crt-head">
        <label class="chk"><input type="checkbox" id="selAll" checked><span>Pilih Semua (<b id="selN">{{ $items->count() }}</b>)</span></label>
        <span>Harga</span><span>Jumlah</span><span>Subtotal</span>
    </div>
    @foreach ($items as $i)
    <div class="crt-row" data-sub="{{ $i['sub'] }}">
        <input type="checkbox" class="sel" name="sel[]" value="{{ $i['p']->id }}" form="selForm" checked aria-label="Pilih {{ $i['p']->name }}">
        <a href="{{ route('product', $i['p']->slug) }}">@include('partials.thumb', ['p' => $i['p']])</a>
        <div class="crt-name"><b>{{ $i['p']->name }}</b><small>{{ $i['qty'] }} {{ $i['p']->unit }}</small>@if ($i['p']->partner)<small class="seller">Dijual oleh {{ $i['p']->partner->name }}</small>@endif</div>
        <span class="crt-price">Rp {{ $i['p']->rupiah }}</span>
        <form class="stepper" method="POST" action="{{ route('cart.update', $i['p']) }}">@csrf @method('PATCH')
            <button name="qty" value="{{ $i['qty'] - 1 }}" aria-label="Kurangi">−</button><span>{{ $i['qty'] }}</span><button name="qty" value="{{ $i['qty'] + 1 }}" aria-label="Tambah">+</button></form>
        <b class="crt-sub">Rp {{ number_format($i['sub'], 0, ',', '.') }}</b>
        <form method="POST" action="{{ route('cart.remove', $i['p']) }}">@csrf @method('DELETE')<button class="trash" aria-label="Hapus {{ $i['p']->name }}">{!! icon_svg('trash') !!}</button></form>
    </div>
    @endforeach

    <form class="promo" method="POST" action="{{ route('cart.promo') }}">@csrf
        <input name="code" value="{{ $promoCode }}" placeholder="Punya kode promo? Masukkan di sini" autocomplete="off">
        <button class="btn-dark">Gunakan</button>
    </form>
    <?php if ($errors->has('code')): $message = $errors->first('code'); ?><p class="err">{{ $message }}</p>@endif
    @if ($promoCode)
    <form method="POST" action="{{ route('cart.promo.remove') }}" class="promo-on">@csrf @method('DELETE')Kode <b>{{ $promoCode }}</b> dipakai · <button class="link-red">Hapus</button></form>
    @endif

    <div class="crt-sum">
        <div><span>Total Belanja (<i id="sumN">{{ $items->count() }}</i> item)</span><b id="sumSub">Rp {{ number_format($subtotal, 0, ',', '.') }}</b></div>
        <div><span>Ongkos Kirim</span><b id="sumShip">Rp {{ number_format($shipping, 0, ',', '.') }}</b></div>
        <div><span>Diskon</span><b class="neg" id="sumDisc">{{ $discount ? '- Rp '.number_format($discount, 0, ',', '.') : 'Rp 0' }}</b></div>
        <div class="tot"><span>Total Pembayaran</span><b id="sumTotal">Rp {{ number_format($total, 0, ',', '.') }}</b></div>
    </div>
    <div class="crt-act">
        <a class="btn-outline-g" href="{{ route('shop') }}">← Lanjut Belanja</a>
        <form id="selForm" method="GET" action="{{ route('checkout') }}"><button class="btn-primary block">Lanjut ke Pembayaran @include('partials.icon', ['n' => 'arrow'])</button></form>
    </div>
</div>
@endif
@endsection
