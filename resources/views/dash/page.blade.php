@extends('layouts.dash')
@section('title', e($title))
@section('content')
<div class="dp-head"><h1>{{ $title }}</h1>@if ($sub)<p>{{ $sub }}</p>@endif</div>
@if ($errors->any())<div class="err box">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
@if ($stats)<div class="d-stats n{{ count($stats) }}">@foreach ($stats as $s)@include('dash.stat', ['s' => $s])@endforeach</div>@endif
@foreach ($blocks as $b)@include('dash.block', ['b' => $b])@endforeach
@endsection
