@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
    'noindex' => false,
])

@php
    $site = config('sema.nama');
    $fullTitle = $title ? "{$title} — ".config('sema.nama_pendek') : $site;
    $description ??= 'Website resmi Senat Mahasiswa Fakultas Syariah dan Hukum UIN Alauddin Makassar: aspirasi, opini, Law & Track, dan berita.';
    $url = url()->current();
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $url }}">
@if ($noindex)
    <meta name="robots" content="noindex, nofollow">
@endif

<meta property="og:site_name" content="{{ $site }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:locale" content="id_ID">
@php $image ??= file_exists(public_path('og-image.jpg')) ? asset('og-image.jpg') : null; @endphp
@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">
@else
    <meta name="twitter:card" content="summary">
@endif

@if (request()->is('/'))
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $site,
    'alternateName' => config('sema.nama_pendek'),
    'logo' => asset('images/logo-sema.webp'),
    'url' => url('/'),
    'email' => config('sema.kontak.email'),
    'sameAs' => array_values(config('sema.sosial')),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
