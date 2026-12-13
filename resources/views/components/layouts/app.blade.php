@props([
    'title' => config('site.name').' ー '.config('site.full_name'),
    'description' => config('site.description'),
    'image' => config('site.og_image', 'hero_slide/bg-hero-1.webp'),
    'type' => 'website',
    'canonical' => null,
    'noindex' => false,
])

@php
    // Canonical: URL saat ini tanpa query string (mis. ?periode=... di halaman struktur tidak membuat duplikat).
    $canonicalUrl = $canonical ?? url()->current();
    $image = $image ?: 'hero_slide/bg-hero-1.webp';
    $imageUrl = str_starts_with($image, 'http') ? $image : img_asset($image);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="icon" href="{{ img_asset('hero_logo/HIMASIF.webp') }}" type="image/webp">

    {{-- SEO: canonical + robots --}}
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @else
        <link rel="canonical" href="{{ $canonicalUrl }}">
        <meta name="robots" content="index, follow">
    @endif

    {{-- Open Graph (Facebook, WhatsApp, LinkedIn, Telegram, dll.) --}}
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:locale" content="{{ config('site.og_locale', 'id_ID') }}">
    <meta property="og:type" content="{{ $type }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:image:alt" content="{{ config('site.full_name') }}">

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $imageUrl }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS/JS khusus halaman (mis. struktur). Diletakkan setelah app.css agar override menang. --}}
    @stack('head')
</head>
<body>
    {{-- Page loader: disembunyikan oleh resources/js/modules/loader.js --}}
    <div id="himasif-loader">
        <div class="loader-content">
            <div class="loader-logo">
                <div class="loader-ring"></div>
                <img src="{{ img_asset('hero_logo/HIMASIF.webp') }}" alt="Logo HIMASIF">
            </div>

            <h2>HIMASIF</h2>
            <p>HIMPUNAN MAHASISWA SISTEM INFORMASI</p>

            <div class="loader-progress"><span></span></div>

            <small>MEMUAT WEBSITE</small>
        </div>
    </div>

    <div class="page-wrapper">
        <x-layouts.header />

        <main class="main-section">
            {{ $slot }}
        </main>

        <button type="button" class="button-back-to-top back-to-top" id="backToTop" aria-label="Kembali ke atas">
            <x-icon.arrow-up class="svg-back-to-top" />
        </button>

        <x-layouts.footer />
    </div>
</body>
</html>
