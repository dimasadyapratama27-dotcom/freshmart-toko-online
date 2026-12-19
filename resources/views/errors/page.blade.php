@extends('layouts.app')
@section('title', e($title.' - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<div class="res">
    <div class="res-art bad">@include('partials.logo-icon')<span class="res-badge">{{ $code }}</span></div>
    <h1 class="res-t bad">{{ $title }}</h1>
    @if ($message)<p class="res-p">{{ $message }}</p>@endif
    <a class="btn-primary block" href="{{ route('home') }}">Kembali ke Beranda</a>
</div>
@endsection
