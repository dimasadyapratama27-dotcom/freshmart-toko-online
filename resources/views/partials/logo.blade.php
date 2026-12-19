<?php $__lg = site_img('logo'); ?>
@if ($__lg)<img class="logo-img" src="{{ $__lg }}" alt="{{ config('kmp.name') }}">@else @include('partials.logo-icon')@endif<span class="logo-wrap">@if (! $__lg)<span class="logo-txt">{{ config('kmp.name') }}</span>@endif<small class="logo-sub">{{ config('kmp.tagline') }}</small></span>
