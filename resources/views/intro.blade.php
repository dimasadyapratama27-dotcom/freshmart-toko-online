<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="{{ config('kmp.name') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <title>{{ config('kmp.name') }} - Belanja Mudah Hidup Lebih Sehat</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset_v('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset_v('css/intro.css') }}">
    <link rel="preload" as="image" href="{{ asset('images/intro.jpg') }}" media="(min-width:768px)">
    <link rel="preload" as="image" href="{{ asset('images/intro-m.jpg') }}" media="(max-width:767px)">
</head>
<body class="intro-body">
@include('partials.svg-defs')
<main class="intro">
    <picture class="intro-pic">
        <source media="(max-width:767px)" srcset="{{ asset('images/intro-m.jpg') }}">
        <img src="{{ asset('images/intro.jpg') }}" alt="Belanja sayur segar di FreshMart" fetchpriority="high">
    </picture>

    <header class="intro-nav">
        <a class="logo intro-logo" href="{{ url('/').'?mulai=1' }}">@include('partials.logo')</a>
    </header>

    <section class="intro-card">
        <h1>Belanja <em>Mudah</em><br>Hidup Lebih <em>Sehat</em></h1>
        <p>Kebutuhan Pokok dan Segar<br>dalam Satu Tempat</p>
        <a class="intro-btn" href="{{ url('/').'?mulai=1' }}">Get started
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </section>
</main>
</body>
</html>
