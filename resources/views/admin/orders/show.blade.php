@extends('layouts.dash')
@section('title', e('Pesanan '.$order->code))
@section('content')
<?php
$rp = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');
$driver = $order->driver_id ? \App\Models\User::find($order->driver_id) : null;
$canceled = $order->status === 'dibatalkan';
$steps = [
    ['Pesanan dibuat', $order->created_at],
    ['Pembayaran diterima', $order->paid_at],
    ['Diproses', $order->processed_at],
    ['Barang siap dijemput', $order->ready_at ?: $order->pickup_at],
    ['Dijemput driver', $order->pickup_at],
    ['Dalam pengantaran', $order->shipped_at],
    ['Selesai', $order->delivered_at],
];
$canPay = $order->payment_status !== 'paid' && ! $canceled;
$canCancel = in_array($order->status, ['menunggu', 'diproses'], true) && ! $order->pickup_at;
$payCls = ['paid' => 'st-selesai', 'unpaid' => 'st-menunggu', 'failed' => 'st-dibatalkan'][$order->payment_status] ?? '';
?>
<div class="dp-head">
    <a class="od-back" href="{{ route('admin.pesanan.index') }}">{!! icon_svg('arrow-left') !!} Semua pesanan</a>
    <div class="od-title">
        <h1>{{ $order->code }}</h1>
        <span class="pill big st-{{ $order->status }}">{{ $order->status_label }}</span>
    </div>
    <p>Dibuat {{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->name }}</p>
</div>

@if ($canceled)
<div class="od-alert bad">{!! icon_svg('x') !!}<div><b>Pesanan dibatalkan</b><span>Stok produk sudah dikembalikan.</span></div></div>
@elseif ($order->status === 'menunggu' && $order->expires_at)
<div class="od-alert warn">{!! icon_svg('clock') !!}<div><b>Menunggu pembayaran</b><span>Dibatalkan otomatis jika belum dibayar sebelum {{ $order->expires_at->translatedFormat('d M Y, H:i') }}.</span></div></div>
@endif

<div class="od">
    <div class="od-main">
        <section class="dcard">
            <h3>Rincian pesanan</h3>
            <div class="od-items">
                @foreach ($order->items as $i)
                <div class="od-it">
                    <div><b>{{ $i->name }}</b><small>{{ $i->qty }} {{ $i->unit }} × {{ $rp($i->price) }}</small></div>
                    <span>{{ $rp($i->price * $i->qty) }}</span>
                </div>
                @endforeach
            </div>
            <div class="od-sum">
                <div><span>Subtotal</span><span>{{ $rp($order->subtotal) }}</span></div>
                <div><span>Ongkos kirim ({{ $order->shipping_label }})</span><span>{{ $rp($order->shipping) }}</span></div>
                @if ($order->discount > 0)<div><span>Diskon {{ $order->promo_code }}</span><span>− {{ $rp($order->discount) }}</span></div>@endif
                <div class="tot"><span>Total</span><b>{{ $rp($order->total) }}</b></div>
            </div>
        </section>

        <section class="dcard">
            <h3>Pembeli dan pengiriman</h3>
            <dl class="od-dl">
                <div><dt>Nama</dt><dd>{{ $order->name }}</dd></div>
                <div><dt>Telepon</dt><dd>{{ $order->phone }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $order->address }}</dd></div>
                <div><dt>Pembayaran</dt><dd>{{ $order->payment_label }} <span class="pill {{ $payCls }}">{{ config('shop.payment_status.'.$order->payment_status) }}</span></dd></div>
                @if ($order->note)<div><dt>Catatan</dt><dd>{{ $order->note }}</dd></div>@endif
            </dl>
            @if ($order->lat !== null && $order->lng !== null)
            <?php $__nav = maps_nav_url($order->lat, $order->lng, (string) $order->address); ?>
            {!! leaflet_assets() !!}
            <div class="geo-map" data-view-map="{{ json_encode([store_marker(), map_marker('customer', $order->lat, $order->lng, $order->name.' · '.$order->code, (string) $order->address, $__nav)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}" aria-label="Peta lokasi pembeli"></div>
            <a class="od-link" href="{{ $__nav }}" target="_blank" rel="noopener">{!! icon_svg('pin') !!} Buka rute di Google Maps</a>
            @else
            <p class="muted od-nopin">Pembeli belum menandai titik lokasi di peta.</p>
            @endif
        </section>
    </div>

    <aside class="od-side">
        <section class="dcard">
            <h3>Progres pesanan</h3>
            <ol class="od-steps">
                @foreach ($steps as [$label, $at])
                <li class="{!! $at ? 'done' : '' !!}"><i>{!! $at ? icon_svg('check') : '' !!}</i><div><b>{{ $label }}</b><small>{!! $at ? e($at->translatedFormat('d M Y, H:i')) : 'Belum' !!}</small></div></li>
                @endforeach
            </ol>
            @if ($driver)<p class="od-drv">{!! icon_svg('truck') !!} Driver: <b>{{ $driver->name }}</b></p>@endif
        </section>

        @if ($canPay || $canCancel)
        <section class="dcard">
            <h3>Tindakan</h3>
            <div class="od-acts">
                @if ($canPay)
                <form method="POST" action="{{ route('admin.pesanan.update', $order) }}" data-confirm="Pesanan akan masuk proses dan bisa disiapkan mitra." data-confirm-title="Tandai pesanan ini lunas?" data-confirm-tone="ok">@csrf @method('PATCH')
                    <input type="hidden" name="action" value="paid"><button class="od-btn ok">Tandai lunas</button></form>
                @endif
                @if ($canCancel)
                <form method="POST" action="{{ route('admin.pesanan.update', $order) }}" data-confirm="Stok produk akan dikembalikan. Pesanan tidak bisa dibuka lagi." data-confirm-title="Batalkan pesanan ini?" data-confirm-tone="danger">@csrf @method('PATCH')
                    <input type="hidden" name="action" value="cancel"><button class="od-btn danger">Batalkan pesanan</button></form>
                @endif
            </div>
            <p class="od-hint">Status dikirim dan selesai hanya berubah lewat tombol driver.</p>
        </section>
        @endif

        <section class="dcard">
            <h3>Info pengiriman</h3>
            <form class="od-form" method="POST" action="{{ route('admin.pesanan.update', $order) }}">@csrf @method('PATCH')
                <input type="hidden" name="action" value="info">
                <label>Kurir<input name="courier" value="{{ old('courier', $order->courier) }}" placeholder="Kurir FreshMart"></label>
                <label>No. resi<input name="tracking_no" value="{{ old('tracking_no', $order->tracking_no) }}" placeholder="Opsional"></label>
                <button class="od-btn">Simpan</button>
            </form>
        </section>
    </aside>
</div>
@endsection
