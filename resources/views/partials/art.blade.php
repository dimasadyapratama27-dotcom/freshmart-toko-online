<?php $__src = site_img($n); ?>
@if ($__src)<img src="{{ $__src }}" alt="{{ $alt ?? '' }}" loading="lazy">@else{!! ui_icon($e ?? '') !!}@endif
