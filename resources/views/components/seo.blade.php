@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
])

@php
    $site = config('app.name');
    $fullTitle = $title ? "{$title} — {$site}" : "{$site} — Senat Mahasiswa";
    $description ??= 'Website resmi Senat Mahasiswa: produk hukum, agenda sidang, pengawasan, dan kotak aspirasi mahasiswa.';
    $url = url()->current();
@endphp

<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $url }}">

<meta property="og:site_name" content="{{ $site }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:locale" content="id_ID">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
    <meta name="twitter:card" content="summary_large_image">
@else
    <meta name="twitter:card" content="summary">
@endif
