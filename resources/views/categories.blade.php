@extends('layouts.app')
@section('title', e('Kategori - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
@if ($__i = site_img('full-banner-kategori'))
<div class="cat-hero-full"><img src="{{ $__i }}" alt="Semua Kategori. Temukan kebutuhan harian Anda dengan mudah!"></div>
@else
<section class="cat-hero">
    <div><h1>Semua Kategori</h1><p>Temukan kebutuhan harian Anda dengan mudah!</p></div>
    <span class="cat-hero-ico">@include('partials.art', ['n' => 'cat-sayuran', 'e' => '🧺🥬🥕'])</span>
</section>
@endif
<div class="cat-list">
    @foreach ($all as $i => $c)
    <a class="cat-row" href="{{ route('shop', ['kategori' => $c->slug]) }}">
        <span class="cat-sq c{{ $i % 6 }}">@include('partials.art', ['n' => 'cat-'.$c->slug, 'e' => $c->emoji, 'alt' => $c->name])</span>
        <span class="cat-t"><b>{{ $c->name }}</b><small>{{ config('shop.category_desc.'.$c->slug) }}</small></span>
        @include('partials.icon', ['n' => 'right'])
    </a>
    @endforeach
</div>
@endsection
