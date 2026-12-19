@extends('account.layout')
@section('account')
<h1 class="pg-title">Alamat Saya</h1>
@if ($errors->any())<div class="err box">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<div class="co">
    <div class="cart">
        <?php $__e1 = true; foreach ($addresses as $a): $__e1 = false; ?>
        <div class="sum addr"><span><b>{{ $a->label }}</b> · {{ $a->recipient }} · {{ $a->phone }}<br><small class="muted">{{ $a->address }}</small></span>
            <form method="POST" action="{{ route('account.addresses.destroy', $a) }}" data-confirm="Alamat ini akan dihapus." data-confirm-title="Hapus alamat?" data-confirm-tone="danger">@csrf @method('DELETE')<button class="link-red">Hapus</button></form></div>
        <?php endforeach; if ($__e1): ?>
        <p class="muted">Belum ada alamat tersimpan.</p>
        @endif
    </div>
    <form class="pform" method="POST" action="{{ route('account.addresses.store') }}">@csrf
        <h3 style="margin:0">Tambah Alamat</h3>
        <label>Label (Rumah, Kantor, ...)<input name="label" value="{{ old('label') }}" required></label>
        <label>Nama penerima<input name="recipient" value="{{ old('recipient', auth()->user()->name) }}" required></label>
        <label>Nomor telepon<input name="phone" value="{{ old('phone') }}" inputmode="tel" required></label>
        <label>Alamat lengkap<textarea name="address" rows="3" required>{{ old('address') }}</textarea></label>
        <button class="btn-primary">Simpan Alamat</button>
    </form>
</div>
@endsection
