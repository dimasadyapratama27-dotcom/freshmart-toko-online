@extends('layouts.app')
@section('title', e('Daftar - '.config('kmp.name')))
@section('content')
<div class="auth-wrap"><div class="login-card">
    <h2>Daftar</h2>
    @if (session('info'))<p class="auth-note">{{ session('info') }}</p>@endif
    <p class="muted">Buat akun untuk belanja lebih cepat dan melacak pesanan.</p>
    @if ($errors->any())<div class="err box">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    <form class="ff" method="POST" action="{{ route('customer.register') }}" novalidate>@csrf
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'user'])</span><span class="fl">Nama Lengkap</span><input placeholder=" " name="name" value="{{ old('name') }}" required></label>
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'mail'])</span><span class="fl">Email Address</span><input placeholder=" " type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'lock'])</span><span class="fl">Password</span><input placeholder=" " type="password" name="password" id="pw" required>
            <button type="button" class="eye" id="eye" aria-label="Tampilkan password">@include('partials.icon', ['n' => 'eye'])</button></label>
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'lock'])</span><span class="fl">Ulangi Password</span><input placeholder=" " type="password" name="password_confirmation" required></label>
        <button class="btn-primary block">Daftar</button>
        <div class="or"><span>sudah punya akun?</span></div>
        <a class="btn-outline-g block" href="{{ route('customer.login') }}">Masuk</a>
    </form>
</div></div>
@endsection
