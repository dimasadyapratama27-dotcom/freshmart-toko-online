<div class="sec-h">
    <h2>{{ $title }}</h2>
    @if (isset($link))<a href="{{ $link }}">Lihat Semua @include('partials.icon', ['n' => 'arrow'])</a>@endif
</div>
