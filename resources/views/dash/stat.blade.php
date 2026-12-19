<div class="d-stat">
    <span class="d-ico">{!! ui_icon($s['icon']) !!}</span>
    <div><small>{{ $s['label'] }}</small><b>{{ $s['value'] }}</b>
        @if (($s['delta'] ?? null) !== null)<em class="{{ $s['delta'] >= 0 ? 'up' : 'dn' }}">{{ $s['delta'] >= 0 ? '↑' : '↓' }} {{ abs($s['delta']) }}%</em>@endif
    </div>
</div>
