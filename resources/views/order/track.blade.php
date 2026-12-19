@extends('layouts.app')
@section('title', e('Track Order - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<div class="auth-wrap"><div class="login-card">
    <h2>Track Order</h2>
    <p class="muted">Masukkan nomor pesanan dan nomor telepon yang Anda pakai saat memesan.</p>
    <form method="POST" action="{{ route('track.find') }}">@csrf
        <label class="field"><span class="fl">Nomor Pesanan</span><input name="code" value="{{ old('code') }}" placeholder="FM20250516-0012" required></label>
        <?php if ($errors->has('code')): $message = $errors->first('code'); ?><p class="err">{{ $message }}</p>@endif
        <label class="field"><span class="fl">Nomor Telepon</span><input name="phone" value="{{ old('phone') }}" inputmode="tel" required></label>
        <button class="btn-primary block">Lacak Pesanan</button>
    </form>
</div></div>
@endsection
