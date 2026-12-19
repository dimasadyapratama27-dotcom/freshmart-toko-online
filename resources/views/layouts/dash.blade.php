<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b6b4d">
    <title>@yield('title', 'Dashboard') - {{ config('kmp.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dash.css') }}">
</head>
<body class="dash">
@include('partials.svg-defs')
<?php $u = auth()->user();
    $menu = config('dash.menus.'.$u->role, []);
    $tabs = config('dash.tabs.'.$u->role, []);
    $seeAll = $u->role === 'admin';
    $nq = \App\Models\ActivityLog::query()->latest()->take(5);
    if (! $seeAll) {
        $pid = $u->partner ? $u->partner->id : 0;
        $nq->whereRaw('(user_id = ? OR partner_id = ?)', [$u->id, $pid]);
    }
    $notes = $nq->get();
    $fresh = $notes->contains(fn ($n) => $n->created_at->gt(now()->subDay()));
    $isOn = fn ($r) => request()->routeIs($r, str_ends_with($r, '.index') ? substr($r, 0, -6).'.*' : $r); ?>
<div class="dshell" id="dshell">
    <aside class="dside" id="dside">
        <a class="dlogo" href="{{ route('dash.home') }}">@include('partials.logo-icon')<span><b>{{ config('kmp.name') }}</b><small>{{ config('kmp.tagline') }}</small></span></a>
        <nav class="dnav" id="dnav">
            @foreach ($menu as [$label, $route, $icon])
            <a class="{{ $isOn($route) ? 'on' : '' }}" href="{{ route($route) }}">@include('partials.icon', ['n' => $icon])<span>{{ $label }}</span></a>
            @endforeach
        </nav>
        <form class="dlogout" method="POST" action="{{ route('logout') }}" data-confirm="Kamu akan keluar dari akun ini." data-confirm-title="Keluar dari akun?">@csrf
            <button type="submit">@include('partials.icon', ['n' => 'out'])<span>Keluar</span></button>
        </form>
    </aside>
    <div class="dbg" id="dbg"></div>

    <div class="dmain">
        <header class="dtop">
            <button class="dburger" id="dburger" aria-label="Menu">@include('partials.icon', ['n' => 'menu'])</button>
            <a class="dm-logo" href="{{ route('dash.home') }}">@include('partials.logo-icon')<span class="dm-name"><b>{{ config('kmp.name') }}</b><small>{{ config('kmp.tagline') }}</small></span></a>
            <label class="dsearch">@include('partials.icon', ['n' => 'search'])<input id="dsearch" type="search" placeholder="Cari fitur..." autocomplete="off"></label>
            <div class="dright">
                <div class="dpop">
                    <button class="dbell" data-pop aria-label="Notifikasi">@include('partials.icon', ['n' => 'bell'])@if ($fresh)<i class="dot"></i>@endif</button>
                    <div class="dmenu dnotif">
                        <b>Notifikasi</b>
                        <?php $__e1 = true; foreach ($notes as $n): $__e1 = false; ?><div class="dn-i"><span>{!! ui_icon(\App\Support\DashData::icon($n->text)) !!}</span><span>{{ $n->text }}<small>{{ $n->created_at->diffForHumans() }}</small></span></div><?php endforeach; if ($__e1): ?><p class="muted">Belum ada notifikasi.</p>@endif
                        <a href="{{ route('dash.notifications') }}">Lihat semua</a>
                    </div>
                </div>
                <div class="dpop dprof">
                    <button class="dav" data-pop aria-label="Akun">
                        <span class="av">@if ($u->photo_url)<img src="{{ $u->photo_url }}" alt="">@else{{ $u->initial }}@endif</span>
                        <span class="avn">{{ Str::limit($u->role_label, 16) }}</span>@include('partials.icon', ['n' => 'down'])
                    </button>
                    <div class="dmenu">
                        <b>{{ $u->name }}</b><small>{{ $u->email }}</small>
                        <a href="{{ route('dash.settings') }}">Pengaturan</a>
                        <a href="{{ route('home') }}" target="_blank">Lihat Toko</a>
                        <form method="POST" action="{{ route('logout') }}" data-confirm="Kamu akan keluar dari akun ini." data-confirm-title="Keluar dari akun?">@csrf<button>Keluar</button></form>
                    </div>
                </div>
            </div>
        </header>
        @if (session('ok'))<div class="toast" id="toast">{{ session('ok') }}</div>@endif
        <main class="dcont">@yield('content')</main>
    </div>
</div>
<nav class="dtab" aria-label="Menu utama">
    @foreach ($tabs as [$label, $route, $icon])
    <a class="{{ $isOn($route) ? 'on' : '' }}" href="{{ route($route) }}">@include('partials.icon', ['n' => $icon])<span>{{ $label }}</span></a>
    @endforeach
</nav>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/dash.js') }}"></script>
</body>
</html>
