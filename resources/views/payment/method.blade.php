@extends('layouts.app')
@section('title', e('Metode Pembayaran - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<h1 class="pg-title">Metode Pembayaran</h1>
<p class="pg-sub">Pilih metode lain untuk pesanan {{ $order->code }}.</p>
<form class="blk" method="POST" action="{{ route('payment.method.update', $order->code) }}" style="max-width:560px">@csrf
    @foreach (config('shop.payments') as $k => $p)
    <label class="opt"><input type="radio" name="payment" value="{{ $k }}" {{ $order->payment === $k ? 'checked' : '' }}>
        {!! pay_icon($p) !!}
        <span class="opt-t"><b>{{ $p['label'] }}</b><small>{{ $p['desc'] }}</small></span></label>
    @endforeach
    <button class="btn-primary block" style="margin-top:14px">Gunakan Metode Ini</button>
</form>
@endsection
