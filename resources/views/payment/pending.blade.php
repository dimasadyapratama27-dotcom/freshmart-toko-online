@extends('layouts.app')
@section('title', e('Selesaikan Pembayaran - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<?php $wa = 'https://wa.me/'.config('kmp.whatsapp').'?text='.rawurlencode("Halo ".config('kmp.name').", saya sudah membayar pesanan {$order->code} sebesar Rp ".number_format($order->total, 0, ',', '.')); ?>
<div class="res">
    <div class="res-art">@include('partials.logo-icon')</div>
    <h1 class="res-t">Selesaikan Pembayaran</h1>
    <p class="res-p">Metode: <b>{{ $order->payment_label }}</b>. Pesanan diproses setelah pembayaran kami konfirmasi.</p>
    @if ($order->expires_at)
    <div class="pay-due" id="pay-due" data-due="{{ $order->expires_at->format('c') }}">
        {!! icon_svg('clock') !!}
        <div><small>Bayar sebelum</small><b>{{ $order->expires_at->translatedFormat('d M Y, H:i') }} WIB</b></div>
        <em id="pay-left">…</em>
    </div>
    <script>
    (function () {
        var box = document.getElementById('pay-due'), out = document.getElementById('pay-left');
        var due = new Date(box.getAttribute('data-due')).getTime();
        function tick() {
            var s = Math.floor((due - Date.now()) / 1000);
            if (s <= 0) { box.className += ' late'; out.textContent = 'Waktu habis'; return; }
            var h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60);
            out.textContent = h > 0 ? h + ' jam ' + m + ' mnt' : m + ' mnt ' + (s % 60) + ' dtk';
            setTimeout(tick, h > 0 ? 30000 : 1000);
        }
        tick();
    })();
    </script>
    @endif
    @include('payment._box')
    @if ($order->payment === 'transfer')
    <div class="res-box">@foreach (config('shop.bank_accounts') as $b)<div class="res-row"><div><small>{{ $b[0] }} a.n. {{ $b[2] }}</small><b>{{ $b[1] }}</b></div>@include('partials.copy', ['text' => $b[1]])</div>@endforeach</div>
    @elseif ($order->payment === 'qris')
    <?php $qp = config('shop.qris.payload') ? qris_dynamic((string) config('shop.qris.payload'), (int) $order->total) : ''; $qn = 'Rp '.number_format($order->total, 0, ',', '.'); ?>
    <div class="res-box qris-box">
        @if ($qp)
        <canvas id="qris-canvas" data-payload="{{ $qp }}" width="300" height="300"></canvas>
        <img id="qris-static" src="{{ asset(config('shop.qris.image')) }}" alt="QRIS {{ config('shop.qris.name') }}" style="display:none">
        <small id="qris-note">Scan QRIS ini dengan e-wallet atau mobile banking apa saja. Nominal <b>{{ $qn }}</b> terisi otomatis.</small>
        <small id="qris-note-static" style="display:none">Scan QRIS ini lalu masukkan nominal <b>{{ $qn }}</b>.</small>
        <script src="{{ asset('js/qr.js') }}"></script>
        <script>
        (function () {
            var c = document.getElementById('qris-canvas');
            try { KMPQR.draw(c, c.getAttribute('data-payload'), 300); }
            catch (err) {
                c.style.display = 'none';
                document.getElementById('qris-static').style.display = 'block';
                document.getElementById('qris-note').style.display = 'none';
                document.getElementById('qris-note-static').style.display = 'block';
            }
        })();
        </script>
        @else
        <img src="{{ asset(config('shop.qris.image')) }}" alt="QRIS {{ config('shop.qris.name') }}">
        <small>Scan QRIS ini lalu masukkan nominal <b>{{ $qn }}</b>.</small>
        @endif
    </div>
    @else
    <p class="res-p">Tim kami akan mengirim tautan pembayaran {{ $order->payment_label }} lewat WhatsApp ke {{ $order->phone }}.</p>
    @endif
    <a class="btn-primary block" href="{{ $wa }}" target="_blank" rel="noopener">Konfirmasi Pembayaran via WhatsApp</a>
    <a class="btn-outline-g block" href="{{ route('order.show', $order->code) }}">Lihat Detail Pesanan</a>
    <a class="btn-outline-g block" href="{{ route('payment.method', $order->code) }}">Ganti Metode Pembayaran</a>
    @if (config('shop.payment_simulation'))
    <div class="sim"><b>Mode simulasi (demo)</b><p>Coba tampilan hasil pembayaran:</p>
        <form method="POST" action="{{ route('payment.simulate', $order->code) }}">@csrf
            <button class="btn-primary" name="result" value="berhasil">Simulasi Berhasil</button>
            <button class="btn-red" name="result" value="gagal">Simulasi Gagal</button></form></div>
    @endif
</div>
@endsection
