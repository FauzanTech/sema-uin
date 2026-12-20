{{-- Bagian halaman: label "bab" berbentuk pil, judul tipografi campur, dekorasi piksel opsional. --}}
@props([
    'id' => null,
    'bab' => null,
    'judul' => null,
    'deskripsi' => null,
    'border' => true,
    'piksel' => false,
])

<section @if ($id) id="{{ $id }}" @endif
         @if ($id && $judul) aria-labelledby="{{ $id }}-judul" @endif
         {{ $attributes->class(['relative py-[clamp(4rem,9vw,7rem)]', 'border-b border-line' => $border]) }}>
    @if ($piksel)
        <x-piksel :seed="$id ?? $judul" />
    @endif

    <div class="relative mx-auto w-[min(1180px,100%-2.5rem)]">
        @if ($judul)
            <div x-data x-reveal class="mb-12 flex flex-wrap items-end justify-between gap-6">
                <div class="grid max-w-[64ch] gap-4">
                    @if ($bab)
                        <p class="inline-flex w-fit items-center gap-2 rounded-full border border-line px-3 py-1 text-xs font-bold tracking-[0.18em] text-accent-ink uppercase">
                            <span class="size-1.5 rounded-full bg-accent"></span>{{ $bab }}
                        </p>
                    @endif
                    <h2 @if ($id) id="{{ $id }}-judul" @endif class="text-[clamp(2.2rem,5.5vw,4rem)]">{{ \App\Support\Gaya::judul($judul) }}</h2>
                    @if ($deskripsi)
                        <p class="text-[1.05rem] text-ink-muted">{{ $deskripsi }}</p>
                    @endif
                </div>

                @isset($aksi)
                    <div class="shrink-0">{{ $aksi }}</div>
                @endisset
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
