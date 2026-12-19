@if ($b['type'] === 'form')
<form class="dblk dform" method="POST" action="{{ $b['action'] }}" @if (! empty($b['files'])) enctype="multipart/form-data" @endif>
    @csrf
    @if (strtoupper($b['method'] ?? 'POST') !== 'POST') {!! method_field($b['method']) !!} @endif
    @if (! empty($b['title']))<h2 class="h2s">{{ $b['title'] }}</h2>@endif
    <div class="fgrid">
        @foreach ($b['fields'] as $f)
        <?php $t = $f['type']; $val = old($f['name'], $f['value'] ?? null); ?>
        @if ($t === 'checkbox')
            <label class="chk wide"><input type="checkbox" name="{{ $f['name'] }}" value="1" {!! ($val) ? 'checked' : '' !!}> {{ $f['label'] }}</label>
        @else
            <label class="fld {{ $t === 'textarea' ? 'wide' : '' }}"><span>{{ $f['label'] }}</span>
                @if ($t === 'select')
                    <select name="{{ $f['name'] }}" {!! (! empty($f['required'])) ? 'required' : '' !!}>@foreach ($f['options'] as $v => $l)<option value="{{ $v }}" {!! ((string) $val === (string) $v) ? 'selected' : '' !!}>{{ $l }}</option>@endforeach</select>
                @elseif ($t === 'textarea')
                    <textarea name="{{ $f['name'] }}" rows="3">{{ $val }}</textarea>
                @else
                    <input type="{{ $t }}" name="{{ $f['name'] }}" value="{{ in_array($t, ['password', 'file'], true) ? '' : $val }}" {!! (! empty($f['required'])) ? 'required' : '' !!} {!! (! empty($f['readonly'])) ? 'readonly' : '' !!} @if ($t === 'file') accept="image/*" @endif @if ($t === 'number') min="0" @endif>
                @endif
            </label>
        @endif
        @endforeach
    </div>
    <button class="btn-primary">{{ $b['submit'] ?? 'Simpan' }}</button>
</form>

@elseif ($b['type'] === 'table')
<section class="dblk">
    @if (! empty($b['title']))<div class="sec-h"><h2>{{ $b['title'] }}</h2></div>@endif
    <div class="tbl-wrap"><table class="tbl dtbl">
        <tr>@foreach ($b['cols'] as $c)<th>{{ $c }}</th>@endforeach</tr>
        <?php $__e1 = true; foreach ($b['rows'] as $row): $__e1 = false; ?>
        <tr>@foreach (array_values($row) as $__ci => $cell)<td data-label="{{ $b['cols'][$__ci] ?? '' }}">@include('dash.cell', ['cell' => $cell])</td>@endforeach</tr>
        <?php endforeach; if ($__e1): ?>
        <tr><td colspan="{{ count($b['cols']) }}" class="muted">{{ $b['empty'] ?? 'Belum ada data.' }}</td></tr>
        @endif
    </table></div>
</section>

@elseif ($b['type'] === 'geomap')
<section class="dblk dcard">
    <div class="dc-h"><h3>{{ $b['title'] ?? 'Peta' }}</h3></div>
    {!! leaflet_assets() !!}
    <div class="geo-map tall" data-view-map="{{ json_encode($b['markers'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}" aria-label="Peta"></div>
    <div class="geo-legend"><span><i class="st"></i>Toko</span><span><i></i>Pelanggan</span><span>Ketuk pin untuk membuka rute di Google Maps.</span></div>
    @if (! empty($b['note']))<p class="muted">{{ $b['note'] }}</p>@endif
</section>

@elseif ($b['type'] === 'cta')
<p><a class="btn-primary inline" href="{{ $b['url'] }}">{{ $b['label'] }}</a></p>

@elseif ($b['type'] === 'tabs')
<div class="chips">@foreach ($b['items'] as [$label, $url, $on])<a class="chip {{ $on ? 'on' : '' }}" href="{{ $url }}">{{ $label }}</a>@endforeach</div>

@elseif ($b['type'] === 'chart')
<section class="dblk dcard"><h3>{{ $b['chart']['title'] ?? '' }}</h3>@include('dash.chart', ['c' => $b['chart']])</section>

@elseif ($b['type'] === 'info')
<section class="dblk dinfo">@foreach ($b['rows'] as [$k, $v])<div><small>{{ $k }}</small><b>{{ $v }}</b></div>@endforeach</section>

@elseif ($b['type'] === 'photo')
<?php $pu = $b['user']; ?>
<section class="dblk photo-blk">
    <h2 class="h2s">Foto Profil</h2>
    <div class="ph-row">
        <span class="avatar-lg">@if ($pu->photo_url)<img src="{{ $pu->photo_url }}" alt="Foto profil">@else{{ $pu->initial }}@endif</span>
        <div class="ph-act">
            <form method="POST" action="{{ route('dash.settings.photo') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="photo" accept="image/png,image/jpeg,image/webp" required>
                <button class="btn-primary">Simpan Foto</button>
            </form>
            <small class="muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
            @if ($pu->photo)
            <form method="POST" action="{{ route('dash.settings.photo.delete') }}" data-confirm="Foto profil akan dihapus." data-confirm-title="Hapus foto profil?" data-confirm-tone="danger">@csrf @method('DELETE')<button class="btn-red-o inl-btn">Hapus Foto</button></form>
            @endif
        </div>
    </div>
</section>
@endif
