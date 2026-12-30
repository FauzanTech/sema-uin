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
            var dark = s ? s === 'dark' : true; // gelap sebagai bawaan
            d.classList.toggle('dark', dark);
            d.classList.add('js');
            // Splash hanya sekali per sesi dan tidak untuk pengguna reduced-motion.
            try {
                if (!sessionStorage.getItem('sema-splash') && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    d.classList.add('splash');
                    sessionStorage.setItem('sema-splash', '1');
                    setTimeout(function () { d.classList.remove('splash'); }, 2400);
                }
            } catch (e) {}
        })();
    </script>

    <x-seo :title="$title" :description="$description" :type="$type" :image="$image" :noindex="$noindex" />
    <link rel="alternate" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <meta name="theme-color" content="#292E44">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=inter-tight:400,600,800,900|fraunces:500i,600i|plus-jakarta-sans:400,400i,500,600,700|jetbrains-mono:500&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="grain min-h-dvh flex flex-col">
    <x-splash />

    <a href="#konten"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary focus:font-semibold">
        Lewati ke konten utama
    </a>

    <x-layouts.partials.navbar />

    <main id="konten" class="flex-1" tabindex="-1">
        {{ $slot }}
    </main>

    <x-layouts.partials.footer />

    @if (config('sema.kontak.whatsapp'))
        <a href="https://wa.me/{{ config('sema.kontak.whatsapp') }}" target="_blank" rel="noopener"
           class="fixed right-4 bottom-4 z-30 inline-flex size-14 items-center justify-center gap-2 rounded-full bg-[#0B7A4B] font-semibold text-white no-underline shadow-card transition-transform duration-300 hover:-translate-y-0.5 sm:right-6 sm:bottom-6 lg:w-auto lg:px-5">
            <x-ikon name="whatsapp" class="size-6" /><span class="sr-only lg:not-sr-only">Tanya SEMA</span>
        </a>
    @endif

    @livewireScriptConfig
</body>
</html>
