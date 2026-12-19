@extends('layouts.app')
@section('title', e('Pembayaran - '.config('kmp.name')))
@section('compactfooter', '1')
@section('content')
<h1 class="pg-title">Pembayaran</h1>
<p class="pg-sub">Pilih metode pembayaran dan selesaikan pesananmu.</p>
@if ($errors->any())<div class="err box">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('checkout.store') }}" id="coForm" class="co2" data-sub="{{ $sub }}" data-disc="{{ $discount }}">
    @csrf
    @foreach ($sel as $id)<input type="hidden" name="sel[]" value="{{ $id }}">@endforeach
    <div class="co2-main">
        <section class="blk">
            <div class="blk-h"><h2>1. Alamat Pengiriman</h2>
                @if ($addresses->isNotEmpty())<select id="addrPick" aria-label="Pilih alamat tersimpan"><option value="">Ubah</option>
                    @foreach ($addresses as $a)<option value="{{ $a->id }}" data-name="{{ $a->recipient }}" data-phone="{{ $a->phone }}" data-addr="{{ $a->address }}">{{ $a->label }} - {{ $a->recipient }}</option>@endforeach</select>
                @else<a href="{{ route('account.addresses') }}">Tambah Alamat</a>@endif
            </div>
            <div class="addr-card">
                <input name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="Nama penerima" required aria-label="Nama penerima">
                <input name="phone" value="{{ old('phone') }}" placeholder="Nomor telepon / WhatsApp" inputmode="tel" required aria-label="Nomor telepon">
                <textarea name="address" rows="2" placeholder="Alamat lengkap (jalan, RT/RW, kecamatan, kota)" required aria-label="Alamat lengkap">{{ old('address') }}</textarea>
                <input name="note" value="{{ old('note') }}" placeholder="Catatan untuk penjual (opsional)" maxlength="300" aria-label="Catatan">
            </div>
            <div class="geo" data-pick-map data-center="{{ config('kmp.store.lat').','.config('kmp.store.lng') }}">
                <div class="geo-h"><b>@include('partials.icon', ['n' => 'pin']) Titik lokasi rumah</b><small>Tandai rumah Anda di peta supaya driver mudah menemukannya.</small></div>
                <div class="geo-row">
                    <button type="button" class="geo-btn" data-geo-btn>@include('partials.icon', ['n' => 'pin']) Pakai lokasi saya</button>
                    <button type="button" class="geo-btn ghost" data-geo-clear hidden>Hapus titik</button>
                    <a class="geo-link" data-geo-link href="#" target="_blank" rel="noopener" hidden>Lihat di Google Maps</a>
                </div>
                <p class="geo-msg" data-geo-msg role="status" aria-live="polite">Atau ketuk peta di bawah untuk menaruh pin, lalu geser sampai tepat.</p>
                {!! leaflet_assets() !!}
                <div class="geo-map" aria-label="Peta untuk menandai lokasi rumah"></div>
                <input type="hidden" name="lat" data-lat value="{{ old('lat') }}">
                <input type="hidden" name="lng" data-lng value="{{ old('lng') }}">
            </div>
        </section>
        <section class="blk">
            <div class="blk-h"><h2>2. Metode Pengiriman</h2></div>
            @foreach (config('shop.shipping') as $k => $s)
            <label class="opt"><input type="radio" name="shipping_method" value="{{ $k }}" data-price="{{ $s['price'] }}" {{ old('shipping_method', 'reguler') === $k ? 'checked' : '' }}>
                <span class="opt-t"><b>{{ $s['label'] }}</b><small>Estimasi tiba: {{ $s['eta'] }}</small></span><b>Rp {{ number_format($s['price'], 0, ',', '.') }}</b></label>
            @endforeach
        </section>
        <section class="blk">
            <div class="blk-h"><h2>3. Metode Pembayaran</h2></div>
            @foreach (config('shop.payments') as $k => $p)
            <label class="opt"><input type="radio" name="payment" value="{{ $k }}" {{ old('payment', 'transfer') === $k ? 'checked' : '' }}>
                {!! pay_icon($p) !!}
                <span class="opt-t"><b>{{ $p['label'] }}</b><small>{{ $p['desc'] }}</small></span></label>
            @endforeach
        </section>
    </div>
    <aside class="co2-side">
        <div class="blk sum-blk">
            <h2>Ringkasan Pesanan</h2>
            @foreach ($items as $i)
            <div class="sum-it">@include('partials.thumb', ['p' => $i['p']])<span class="sit"><span class="sit-top"><b>{{ $i['p']->name }}</b><span class="amt">Rp {{ number_format($i['sub'], 0, ',', '.') }}</span></span><small>{{ $i['qty'] }} {{ $i['p']->unit }}</small></span></div>
            @endforeach
            <div class="sum"><span>Subtotal</span><span>Rp {{ number_format($sub, 0, ',', '.') }}</span></div>
            <div class="sum"><span>Ongkos Kirim</span><span id="coShip">Rp 8.000</span></div>
            <div class="sum"><span>Diskon</span><span class="neg">{{ $discount ? '- Rp '.number_format($discount, 0, ',', '.') : 'Rp 0' }}</span></div>
            <div class="sum tot"><span>Total Pembayaran</span><b id="coTotal">Rp {{ number_format($sub - $discount + 8000, 0, ',', '.') }}</b></div>
            <button class="btn-primary block">{!! icon_svg('lock') !!} Bayar Sekarang</button>
            <p class="secure">Transaksi aman dan terenkripsi</p>
        </div>
        <div class="tip"><span>＋</span><div><b>Belanja Lebih Mudah</b><p>Nikmati produk segar berkualitas dengan proses pembayaran yang aman dan terpercaya.</p></div></div>
    </aside>
</form>
@endsection
