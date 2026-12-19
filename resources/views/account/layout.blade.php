@extends('layouts.app')
@section('title', e('Akun Saya - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<div class="acc">
    <aside class="acc-side">@include('partials.acc-side')</aside>
    <div class="acc-main">@yield('account')</div>
</div>
@endsection
