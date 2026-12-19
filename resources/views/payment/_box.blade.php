<div class="res-box">
    <div class="res-row"><div><small>No. Pesanan</small><b>{{ $order->code }}</b></div>@include('partials.copy', ['text' => $order->code])</div>
    <div class="res-row"><small>Total Pembayaran</small><b>Rp {{ number_format($order->total, 0, ',', '.') }}</b></div>
</div>
