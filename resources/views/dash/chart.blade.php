<?php $type = $c['type'];
    $labels = $c['labels'];
    $series = $c['series'];
    $n = max(1, count($labels));
    $W = 420; $H = 200; $pl = 40; $pr = 10; $pt = 14; $pb = 26;
    $iw = $W - $pl - $pr; $ih = $H - $pt - $pb;
    $max = max(1, (float) ($type === 'line' ? collect($series[0]['values'])->max() : collect($series)->flatMap(fn ($s) => $s['values'])->max()));
    $mag = 10 ** floor(log10($max));
    $top = max(1, ceil($max / $mag) * $mag);
    $fmt = fn ($v) => rtrim(rtrim(number_format($v, 1, ',', '.'), '0'), ','); ?>
<svg class="dchart" viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="{{ $c['title'] ?? 'Grafik' }}">
    @for ($g = 0; $g <= 4; $g++)
        <?php $y = $pt + $ih - ($ih * $g / 4); ?>
        <line x1="{{ $pl }}" x2="{{ $W - $pr }}" y1="{{ $y }}" y2="{{ $y }}" class="gl"/>
        <text x="{{ $pl - 6 }}" y="{{ $y + 3 }}" class="gt" text-anchor="end">{{ $fmt($top * $g / 4) }}</text>
    @endfor
    <?php foreach ($labels as $i => $l): ?>
        <?php $lx = $type === 'line' ? ($pl + ($n > 1 ? $i * $iw / ($n - 1) : $iw / 2)) : ($pl + ($i + .5) * $iw / $n); ?>
        <text x="{{ round($lx, 1) }}" y="{{ $H - 8 }}" class="gt" text-anchor="middle">{{ $l }}</text>
    <?php endforeach; ?>

    @if ($type === 'line')
        <?php foreach ($series as $si => $s): ?>
            <?php $sc = $si === 0 ? $top : max(1, (float) max($s['values'] ?: [1]));
                $pts = [];
                foreach ($s['values'] as $i => $v) {
                    $pts[] = [round($pl + ($n > 1 ? $i * $iw / ($n - 1) : $iw / 2), 1), round($pt + $ih - min(1, $v / $sc) * $ih, 1)];
                }
                $line = implode(' ', array_map(fn ($p) => $p[0].','.$p[1], $pts));
                $base = $pt + $ih; ?>
            @if ($si === 0 && count($pts) > 1)
                <polygon points="{{ $pts[0][0] }},{{ $base }} {{ $line }} {{ end($pts)[0] }},{{ $base }}" fill="{{ $s['color'] }}" opacity=".10"/>
            @endif
            <polyline points="{{ $line }}" fill="none" stroke="{{ $s['color'] }}" stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round"/>
            <?php foreach ($pts as $i => $p): ?><circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3" fill="#fff" stroke="{{ $s['color'] }}" stroke-width="2"><title>{{ $labels[$i] }}: {{ $s['values'][$i] }} ({{ $s['name'] }})</title></circle><?php endforeach; ?>
        <?php endforeach; ?>
    @else
        <?php $ns = count($series); $gw = $iw / $n; $bw = min(18, $gw * .7 / $ns); ?>
        <?php foreach ($labels as $i => $l): ?>
            <?php foreach ($series as $si => $s): ?>
                <?php $v = $s['values'][$i] ?? 0;
                    $bh = $top > 0 ? $v / $top * $ih : 0;
                    $bx = $pl + $i * $gw + ($gw - $ns * $bw) / 2 + $si * $bw; ?>
                <rect x="{{ round($bx, 1) }}" y="{{ round($pt + $ih - $bh, 1) }}" width="{{ round($bw - 1.5, 1) }}" height="{{ round($bh, 1) }}" rx="2" fill="{{ $s['color'] }}"><title>{{ $l }}: {{ $v }} ({{ $s['name'] }})</title></rect>
            <?php endforeach; ?>
        <?php endforeach; ?>
    @endif
</svg>
<div class="dleg"><?php foreach ($series as $s): ?><span><i style="background:{{ $s['color'] }}"></i>{{ $s['name'] }}</span><?php endforeach; ?></div>
