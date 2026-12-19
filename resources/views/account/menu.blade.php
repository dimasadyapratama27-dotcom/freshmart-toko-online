@extends('layouts.app')
@section('title', e('Akun - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<div class="acc-page">
    <aside class="acc-side">@include('partials.acc-side', ['sub' => false])</aside>
    <a class="acc-promo" href="{{ route('shop') }}"><div><b>Belanja Mudah<br>Setiap Hari</b><small>di {{ config('kmp.name') }}</small></div><span>{!! icon_svg('leaf') !!}</span></a>
</div>
@endsection
