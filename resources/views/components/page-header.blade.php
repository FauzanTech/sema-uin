{{--
    Kepala halaman: breadcrumb (+ JSON-LD), label "bab", judul ekspresif, deskripsi.
    Motif garis-kisi halus di latar hanya dekorasi CSS (tanpa animasi).
--}}
@props([
    'judul',
    'bab' => null,
    'deskripsi' => null,
    'breadcrumb' => [],   // [['label' => 'Regulasi', 'url' => '/regulasi'], ['label' => 'Detail']]
])

<header {{ $attributes->class('relative overflow-hidden border-b border-line') }}>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[linear-gradient(to_right,var(--line)_1px,transparent_1px),linear-gradient(to_bottom,var(--line)_1px,transparent_1px)] bg-[size:56px_56px] opacity-40 [mask-image:radial-gradient(ellipse_at_top_right,black_10%,transparent_65%)]"></div>

    <div class="relative mx-auto w-[min(1120px,100%-2.5rem)] pt-10 pb-12 sm:pt-14 sm:pb-16">
        @if ($breadcrumb)
            <x-breadcrumb :items="$breadcrumb" class="mb-8" />
        @endif

        <div class="grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
            <div class="max-w-[68ch]">
                @if ($bab)
                    <p x-data x-reveal class="flex items-center gap-3 font-display italic text-accent-ink after:h-px after:w-12 after:bg-accent">{{ $bab }}</p>
                @endif
                <h1 x-data x-reveal="60" class="mt-3 text-[clamp(2.4rem,6vw,4.25rem)]">{{ $judul }}</h1>
                @if ($deskripsi)
                    <p x-data x-reveal="120" class="mt-5 text-[clamp(1.05rem,1.8vw,1.2rem)] text-ink-muted">{{ $deskripsi }}</p>
                @endif
            </div>

            @isset($aksi)
                <div x-data x-reveal="180" class="flex flex-wrap gap-3">{{ $aksi }}</div>
            @endisset
        </div>

        {{ $slot }}
    </div>
</header>
