@extends('layouts.dash')
@section('title', e('Dashboard'))
@section('content')
<?php $h = $d['hero'];
    $menu = collect(config('dash.menus.'.auth()->user()->role, []))->reject(fn ($m) => $m[1] === 'dash.home')->values(); ?>
@if (! empty($h['baked']) && $h['img'])
<section class="d-hero full">
    @if ($h['btn'])<a href="{{ $h['btn'][1] }}" aria-label="{{ $h['title'].' '.$h['text'].' '.$h['btn'][0] }}"><img src="{{ $h['img'] }}" alt="{{ $h['title'].' '.$h['text'] }}"></a>
    @else<img src="{{ $h['img'] }}" alt="{{ $h['title'].' '.$h['text'] }}">@endif
</section>
@elseif ($h['img'])
<section class="d-hero photo">
    <img class="d-hero-bg" src="{{ $h['img'] }}" alt="">
    <div class="d-hero-t">
        <h1>{{ $h['title'] }}</h1>
        <p>{{ $h['text'] }}</p>
        @if ($h['btn'])<a class="btn-primary inline" href="{{ $h['btn'][1] }}">{{ $h['btn'][0] }} @include('partials.icon', ['n' => 'arrow'])</a>@endif
    </div>
</section>
@else
<section class="d-hero">
    <div class="d-hero-t">
        <h1>{{ $h['title'] }}</h1>
        <p>{{ $h['text'] }}</p>
        @if ($h['btn'])<a class="btn-primary inline" href="{{ $h['btn'][1] }}">{{ $h['btn'][0] }} @include('partials.icon', ['n' => 'arrow'])</a>@endif
    </div>
    <div class="d-hero-art">@if ($h['img'])<img src="{{ $h['img'] }}" alt="">@else<span>{!! ui_icon($h['emoji']) !!}</span>@endif</div>
</section>
@endif
@if ($d['stats'])<div class="d-stats n{{ count($d['stats']) }}">@foreach ($d['stats'] as $s)@include('dash.stat', ['s' => $s])@endforeach</div>@endif
<div class="d-panels">
    @foreach ($d['panels'] as $p)
    <div class="d-panel p-{{ $p['show'] }} t-{{ $p['type'] }}">@include('dash.panel', ['p' => $p, 'menu' => $menu])</div>
    @endforeach
</div>
@endsection
