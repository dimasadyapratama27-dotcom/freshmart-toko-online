@extends('layouts.app')
@section('title', e('Masuk - '.config('kmp.name')))
@section('content')
<div class="auth-wrap"><div class="login-card">
    <h2>Masuk</h2>
    @if (session('info'))<p class="auth-note">{{ session('info') }}</p>@endif
    <p class="muted">Satu halaman untuk semua: pembeli, admin, driver, dan mitra.</p>
    <form method="POST" action="{{ route('customer.login') }}" novalidate>@csrf
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'mail'])</span><span class="fl">Email Address</span>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required></label>
        <?php if ($errors->has('email')): $message = $errors->first('email'); ?><p class="err">{{ $message }}</p>@endif
        <label class="field"><span class="fi">@include('partials.icon', ['n' => 'lock'])</span><span class="fl">Password</span>
            <input type="password" name="password" id="pw" placeholder="Masukkan password" autocomplete="current-password" required>
            <button type="button" class="eye" id="eye" aria-label="Tampilkan password">@include('partials.icon', ['n' => 'eye'])</button></label>
        <div class="row"><label class="chk"><input type="checkbox" name="remember" value="1" checked> Ingat saya</label><a href="{{ route('page', 'lupa-password') }}">Lupa password?</a></div>
        <button class="btn-primary block">@include('partials.icon', ['n' => 'arrow']) Masuk</button>
        <div class="or"><span>atau</span></div>
        <a class="btn-outline-g block" href="{{ route('customer.register') }}">Buat Akun Baru</a>
    </form>
</div></div>
@endsection
