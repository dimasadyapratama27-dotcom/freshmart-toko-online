@extends('account.layout')
@section('account')
<h1 class="pg-title">Metode Pembayaran</h1>
<p class="pg-sub">Metode yang bisa dipilih saat checkout.</p>
<div class="blk" style="max-width:560px">
    @foreach (config('shop.payments') as $p)
    <div class="opt">{!! pay_icon($p) !!}<span class="opt-t"><b>{{ $p['label'] }}</b><small>{{ $p['desc'] }}</small></span></div>
    @endforeach
</div>
@endsection
