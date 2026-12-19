@extends('layouts.app')
@section('title', e($title.' - '.config('kmp.name')))
@section('content')
<div class="sec-h"><h2>{{ $title }}</h2><span class="muted">{{ $products->count() }} produk</span></div>
<div class="chips">
    @foreach ($cats as $s)<a class="chip {{ $active === $s->slug ? 'on' : '' }}" href="{{ route('shop', ['kategori' => $s->slug]) }}">{{ $s->name }}</a>@endforeach
</div>
@if ($products->isEmpty())
    <div class="empty">Produk tidak ditemukan. <a href="{{ route('shop') }}">Lihat semua produk</a></div>
@else
    <div class="grid">@foreach ($products as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
@endif
@endsection
