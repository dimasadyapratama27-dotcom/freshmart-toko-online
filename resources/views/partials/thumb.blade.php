<span class="thumb">@if ($p->image_url)<img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy">@else{!! ui_icon($p->emoji ?: '🛒') !!}@endif</span>
