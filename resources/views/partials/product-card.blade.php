<?php
$__qty = (int) $p->in_cart;
$__old = $p->old_rupiah;
$__out = (int) $p->stock <= 0;
$__u = e($p->unit);
$__wish = isset(wished_ids()[(int) $p->id]);
?>
<div class="card pc">
    @if ($p->badges)
    <div class="card-badges">@foreach ($p->badges as $b)<span class="bdg bdg-{{ $b[1] }}">{{ $b[0] }}</span>@endforeach</div>
    @endif
    @if (auth()->check())
    <form class="wish-f" method="POST" action="{{ route('account.wishlist.toggle', $p) }}">@csrf
        <button class="wish{!! $__wish ? ' on' : '' !!}" aria-label="{!! $__wish ? 'Hapus '.e($p->name).' dari favorit' : 'Simpan '.e($p->name).' ke favorit' !!}">{!! icon_svg($__wish ? 'heart-fill' : 'heart') !!}</button>
    </form>
    @else
    <a class="wish" href="{{ route('customer.login') }}" aria-label="Masuk untuk menyimpan {{ $p->name }} ke favorit">{!! icon_svg('heart') !!}</a>
    @endif
    <a class="card-img" href="{{ route('product', $p->slug) }}" aria-label="{{ $p->name }}">
        @if ($p->image_url)
            <img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">
        @else
            <span class="emo">{!! ui_icon('🍃') !!}</span>
        @endif
    </a>
    <div class="card-body">
    @if ($p->category)<span class="card-cat">{{ $p->category->name }}</span>@endif
    <a class="card-name" href="{{ route('product', $p->slug) }}"><span>{{ $p->name }}</span></a>
    <div class="card-price"><b>Rp {{ $p->rupiah }}</b><span class="card-per">/ {!! $__u !!}</span>@if ($__old)<s>Rp {{ $__old }}</s>@endif</div>
    @if ($__out)
        <button class="add-bag" disabled>Stok Habis</button>
    @elseif ($__qty > 0)
        <div class="in-bag">
            <form method="POST" action="{{ route('cart.update', $p) }}">@csrf @method('PATCH')
                <input type="hidden" name="qty" value="{{ $__qty - 1 }}">
                <button class="qb" aria-label="Kurangi {{ $p->name }}">@include('partials.icon', ['n' => 'minus'])</button>
            </form>
            <span class="in-bag-n"><b>{{ $__qty }}</b> {!! $__u !!}</span>
            <form method="POST" action="{{ route('cart.update', $p) }}">@csrf @method('PATCH')
                <input type="hidden" name="qty" value="{{ min(99, $__qty + 1) }}">
                <button class="qb" aria-label="Tambah {{ $p->name }}">@include('partials.icon', ['n' => 'plus'])</button>
            </form>
            <a class="to-bag" href="{{ route('cart') }}" aria-label="Lihat keranjang">@include('partials.icon', ['n' => 'bag'])</a>
        </div>
    @else
        <form method="POST" action="{{ route('cart.add', $p) }}">@csrf
            <button class="add-bag" aria-label="Tambah {{ $p->name }} ke keranjang">@include('partials.icon', ['n' => 'plus']) Keranjang</button>
        </form>
    @endif
    </div>
</div>
