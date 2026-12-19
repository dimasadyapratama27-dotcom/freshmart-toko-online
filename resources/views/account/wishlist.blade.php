@extends('account.layout')
@section('account')
<h1 class="pg-title">Favorit</h1>
@if ($products->isEmpty())
    <div class="empty">Belum ada favorit. Buka halaman produk lalu tekan "Simpan ke Wishlist".</div>
@else
    <div class="grid">@foreach ($products as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
@endif
@endsection
