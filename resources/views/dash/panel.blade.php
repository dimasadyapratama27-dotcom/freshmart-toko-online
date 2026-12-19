<?php $t = $p['type']; ?>
@if (in_array($t, ['line', 'bars'], true))
    <section class="dcard"><h3>{{ $p['title'] }}</h3>@include('dash.chart', ['c' => $p])</section>

@elseif ($t === 'list')
    <section class="dcard">
        <div class="dc-h"><h3>{{ $p['title'] }}</h3>@if (! empty($p['link']))<a href="{{ $p['link'][1] }}">{{ $p['link'][0] }} →</a>@endif</div>
        <?php $__e1 = true; foreach ($p['items'] as $it): $__e1 = false; ?>
            @if (! empty($it['url']))<a class="d-li" href="{{ $it['url'] }}">@else<div class="d-li">@endif
                <span class="li-ico">{!! ui_icon($it['icon']) !!}</span><span class="li-t"><b>{{ $it['title'] }}</b><small>{{ $it['sub'] }}</small></span>
            @if (! empty($it['url']))</a>@else</div>@endif
        <?php endforeach; if ($__e1): ?>
            <p class="muted">Belum ada data.</p>
        @endif
    </section>

@elseif ($t === 'top')
    <section class="dcard">
        <h3>{{ $p['title'] }}</h3>
        <div class="d-top"><?php $__e2 = true; foreach ($p['items'] as $it): $__e2 = false; ?>
            <div class="d-top-i"><span class="thumb big">@if ($it['img'])<img src="{{ $it['img'] }}" alt="">@else{!! ui_icon($it['emoji']) !!}@endif</span><b>{{ $it['title'] }}</b><small>{{ $it['sub'] }}</small></div>
        <?php endforeach; if ($__e2): ?><p class="muted">Belum ada penjualan.</p>@endif</div>
    </section>

@elseif ($t === 'products')
    <section class="dcard">
        <div class="dc-h"><h3>{{ $p['title'] }}</h3><a href="{{ $p['link'][1] }}">{{ $p['link'][0] }} →</a></div>
        <div class="d-prods"><?php $__e3 = true; foreach ($p['items'] as $it): $__e3 = false; ?>
            <a class="d-prod" href="{{ $p['link'][1] }}"><span class="thumb xl">@if ($it['img'])<img src="{{ $it['img'] }}" alt="">@else{!! ui_icon($it['emoji']) !!}@endif</span><b>{{ $it['title'] }}</b><small>{{ $it['sub'] }}</small></a>
        <?php endforeach; if ($__e3): ?><p class="muted">Belum ada produk.</p>@endif</div>
    </section>

@elseif ($t === 'menu')
    <section class="dcard">
        <h3>{{ $p['title'] }}</h3>
        <div class="m-grid">@foreach ($menu as $m)<a class="m-tile" href="{{ route($m[1]) }}"><span>@include('partials.icon', ['n' => $m[2]])</span><b>{{ $m[0] }}</b></a>@endforeach</div>
    </section>

@elseif ($t === 'banner')
@if (! empty($p['img']) && ! empty($p['baked']))
    <section class="d-banner full"><a href="{{ $p['btn'][1] }}" aria-label="{{ $p['title'].' - '.$p['text'] }}"><img src="{{ $p['img'] }}" alt="{{ $p['title'].' - '.$p['text'] }}"></a></section>
@elseif (! empty($p['img']))
    <section class="d-banner photo">
        <img class="d-hero-bg" src="{{ $p['img'] }}" alt="">
        <div><h3>{{ $p['title'] }}</h3><p>{{ $p['text'] }}</p><a class="btn-primary inline" href="{{ $p['btn'][1] }}">{{ $p['btn'][0] }} @include('partials.icon', ['n' => 'arrow'])</a></div>
    </section>
@else
    <section class="d-banner">
        <div><h3>{{ $p['title'] }}</h3><p>{{ $p['text'] }}</p><a class="btn-primary inline" href="{{ $p['btn'][1] }}">{{ $p['btn'][0] }} @include('partials.icon', ['n' => 'arrow'])</a></div>
        <span class="bn-art">{!! ui_icon($p['emoji']) !!}</span>
    </section>
@endif

@elseif ($t === 'tasks')
    <section class="dcard">
        <div class="dc-h"><h3>{{ $p['title'] }}</h3>@if (! empty($p['link']))<a href="{{ $p['link'][1] }}">{{ $p['link'][0] }} →</a>@endif</div>
        <?php $__e4 = true; foreach ($p['items'] as $it): $__e4 = false; ?><div class="d-li"><span class="li-ico">{!! ui_icon($it['icon']) !!}</span><span class="li-t"><b>{{ $it['title'] }}</b><small>{{ $it['sub'] }}</small></span></div><?php endforeach; if ($__e4): ?><p class="muted">Tidak ada tugas saat ini.</p>@endif
        @if (! empty($p['nav']))<a class="btn-primary block nav-btn" href="{{ $p['nav'] }}" target="_blank" rel="noopener">Navigasi</a>@endif
    </section>

@elseif ($t === 'map')
    <section class="dcard">
        <h3>{{ $p['title'] }}</h3>
        <svg class="d-map" viewBox="0 0 400 200" role="img" aria-label="Peta ilustrasi">
            <rect width="400" height="200" fill="#eef5ee"/>
            <path d="M0 150 L120 110 L220 130 L400 70" stroke="#fff" stroke-width="12" fill="none"/>
            <path d="M80 0 L110 200M260 0 L230 200M0 60 L400 100" stroke="#fff" stroke-width="7" fill="none"/>
            <path d="M0 175 Q120 150 200 190 T400 160" stroke="#bfe0f5" stroke-width="16" fill="none" opacity=".8"/>
            <g fill="#7c4dff"><circle cx="120" cy="70" r="9"/></g><g fill="#e53935"><circle cx="290" cy="120" r="9"/></g><g fill="#1e88e5"><circle cx="210" cy="40" r="7"/></g>
        </svg>
    </section>

@elseif ($t === 'info')
    <section class="dinfo dcard">@foreach ($p['rows'] as [$k, $v])<div><small>{{ $k }}</small><b>{{ $v }}</b></div>@endforeach</section>

@elseif ($t === 'note')
    <section class="dcard"><p>{{ $p['text'] }}</p></section>
@endif
