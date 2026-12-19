@extends('account.layout')
@section('account')
<h1 class="pg-title">Pengaturan</h1>
@if ($errors->any())<div class="err box">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form class="pform" method="POST" action="{{ route('account.settings.update') }}">@csrf @method('PUT')
    <label>Nama<input name="name" value="{{ old('name', $user->name) }}" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" required></label>
    <label>Password baru (kosongkan jika tidak diganti)<input type="password" name="password" autocomplete="new-password"></label>
    <label>Ulangi password baru<input type="password" name="password_confirmation" autocomplete="new-password"></label>
    <button class="btn-primary">Simpan</button>
</form>
@endsection
