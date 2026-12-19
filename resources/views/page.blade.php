@extends('layouts.app')
@section('title', e($title.' - '.config('kmp.name')))
@section('content')
<div class="sec-h"><h2>{{ $title }}</h2></div>
<div class="prose">
    @if ($body)<p>{{ $body }}</p>@endif
    @if ($faqs)
    <div class="faq">@foreach ($faqs as $f)<details open><summary>{{ $f['q'] }} @include('partials.icon', ['n' => 'right'])</summary><p>{{ $f['a'] }}</p></details>@endforeach</div>
    @endif
    <p><a class="btn-dark sm" href="{{ route('home') }}">Kembali ke Beranda</a></p>
</div>
@endsection
