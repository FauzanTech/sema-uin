{{--
    Kepala halaman: breadcrumb (+ JSON-LD), label pil, judul besar tipografi
    campur, deskripsi, cahaya & piksel dekoratif (statis).
--}}
@props([
    'judul',
    'bab' => null,
    'deskripsi' => null,
    'breadcrumb' => [],
])

@php
    $panjang = mb_strlen(strip_tags((string) $judul));
    $ukuran = $panjang > 60 ? 'text-[clamp(2rem,4.5vw,3.25rem)]' : ($panjang > 32 ? 'text-[clamp(2.4rem,6vw,4.5rem)]' : 'text-[clamp(2.8rem,8vw,6rem)]');
@endphp

<header {{ $attributes->class('relative overflow-hidden border-b border-line') }}>
    <div aria-hidden="true" class="pointer-events-none absolute -top-40 -right-40 size-[36rem] rounded-full bg-[radial-gradient(circle,color-mix(in_oklab,var(--primary)_22%,transparent),transparent_65%)]"></div>
    <x-piksel :seed="$judul" :jumlah="12" />

    <div class="relative mx-auto w-[min(1180px,100%-2.5rem)] pt-10 pb-14 sm:pt-14 sm:pb-20">
        @if ($breadcrumb)
            <x-breadcrumb :items="$breadcrumb" class="mb-10" />
        @endif

        <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
            <div class="max-w-[72ch]">
                @if ($bab)
                    <p x-data x-reveal class="inline-flex items-center gap-2 rounded-full border border-line bg-surface/60 px-3 py-1 text-xs font-bold tracking-[0.18em] text-accent-ink uppercase backdrop-blur">
                        <span class="size-1.5 rounded-full bg-accent"></span>{{ $bab }}
                    </p>
                @endif
                <h1 x-data x-reveal="60" class="mt-5 {{ $ukuran }}">{{ \App\Support\Gaya::judul($judul) }}</h1>
                @if ($deskripsi)
                    <p x-data x-reveal="120" class="mt-6 max-w-[60ch] text-[clamp(1.05rem,1.8vw,1.25rem)] text-ink-muted">{{ $deskripsi }}</p>
                @endif
            </div>

            @isset($aksi)
                <div x-data x-reveal="180" class="flex flex-wrap gap-3">{{ $aksi }}</div>
            @endisset
        </div>

        {{ $slot }}
    </div>
</header>
