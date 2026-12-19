@if (! is_array($cell)){!! ui_icon($cell) !!}
@elseif (isset($cell['pill']))<span class="pill {{ $cell['cls'] ?? '' }}">{{ $cell['pill'] }}</span>
@elseif (isset($cell['img']))<img class="t-img" src="{{ $cell['img'] }}" alt="">
@elseif (isset($cell['link']))<a class="lnk" href="{{ $cell['link'][1] }}">{{ $cell['link'][0] }}</a>
@elseif (isset($cell['actions']))
<div class="t-act">
    @foreach ($cell['actions'] as $a)
        <?php $m = strtoupper($a['method'] ?? 'GET'); ?>
        @if ($m === 'GET')
            <a class="lnk" href="{{ $a['url'] }}" @if (str_starts_with($a['url'], 'http')) target="_blank" rel="noopener" @endif>{{ $a['label'] }}</a>
        @else
            <form class="inl" method="POST" action="{{ $a['url'] }}" @if (! empty($a['confirm'])) data-confirm="{{ is_string($a['confirm']) ? $a['confirm'] : 'Data yang dihapus tidak bisa dikembalikan.' }}" data-confirm-title="{{ $a['confirm_title'] ?? 'Hapus data ini?' }}" data-confirm-tone="{{ $a['confirm_tone'] ?? 'danger' }}" @endif>
                @csrf @if ($m !== 'POST') {!! method_field($m) !!} @endif
                <button class="{{ $a['class'] ?? 'lnk' }}">{{ $a['label'] }}</button>
            </form>
        @endif
    @endforeach
</div>
@elseif (isset($cell['upload']))
<?php $s = $cell['upload']; ?>
<form class="inl up-inl" method="POST" action="{{ $s['url'] }}" enctype="multipart/form-data">
    @csrf
    <label class="up-pick"><input type="file" name="{{ $s['name'] }}" accept="image/png,image/jpeg,image/webp"><span>Pilih gambar</span></label>
    <button class="btn-mini">{{ $s['button'] ?? 'Simpan' }}</button>
</form>
@elseif (isset($cell['select']))
<?php $s = $cell['select']; ?>
<form class="inl" method="POST" action="{{ $s['url'] }}">
    @csrf @if (strtoupper($s['method'] ?? 'POST') !== 'POST') {!! method_field($s['method']) !!} @endif
    <select name="{{ $s['name'] }}">@foreach ($s['options'] as $v => $l)<option value="{{ $v }}" {!! ((string) ($s['selected'] ?? '') === (string) $v) ? 'selected' : '' !!}>{{ $l }}</option>@endforeach</select>
    <button class="btn-mini">{{ $s['button'] ?? 'Simpan' }}</button>
</form>
@elseif (isset($cell['input']))
<?php $s = $cell['input']; ?>
<form class="inl" method="POST" action="{{ $s['url'] }}">
    @csrf @if (strtoupper($s['method'] ?? 'POST') !== 'POST') {!! method_field($s['method']) !!} @endif
    <input class="mini-in" type="number" min="0" name="{{ $s['name'] }}" value="{{ $s['value'] }}">
    <button class="btn-mini">{{ $s['button'] ?? 'Simpan' }}</button>
</form>
@endif
