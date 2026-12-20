@props([
    'title' => null,
    'description' => null,
    'type' => 'website',
    'image' => null,
    'noindex' => false,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{--
        Dark mode tanpa kedip: dijalankan sinkron sebelum CSS/HTML body dirender.
        Jangan dipindah ke file JS eksternal (module script berjalan terlambat).
    --}}
    <script>
        (function () {
            var d = document.documentElement;
            var s = localStorage.getItem('theme');
            var dark = s ? s === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            d.classList.toggle('dark', dark);
            d.classList.add('js');
        })();
    </script>

    <x-seo :title="$title" :description="$description" :type="$type" :image="$image" :noindex="$noindex" />
    <link rel="alternate" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <meta name="theme-color" content="#F7F5EF" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0D1210" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=fraunces:500,500i,600,700|plus-jakarta-sans:400,400i,500,600,700|jetbrains-mono:500&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-dvh flex flex-col">
    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary focus:font-semibold">
        Lewati ke konten utama
    </a>

    <x-layouts.partials.navbar />

    <main id="konten" class="flex-1" tabindex="-1">
        {{ $slot }}
    </main>

    <x-layouts.partials.footer />

    @livewireScriptConfig
</body>
</html>
