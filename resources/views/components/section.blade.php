{{-- Bagian halaman dengan motif "Bab" (Tahap 1). --}}
@props([
    'id' => null,
    'bab' => null,      // label kecil di atas judul, mis. "Bab I" atau "Pengurus"
    'judul' => null,
    'deskripsi' => null,
    'border' => true,
])

<section @if ($id) id="{{ $id }}" @endif
         @if ($id && $judul) aria-labelledby="{{ $id }}-judul" @endif
         {{ $attributes->class(['py-[clamp(3.5rem,8vw,6rem)]', 'border-b border-line' => $border]) }}>
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
        @if ($judul)
            <div x-data x-reveal class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <div class="grid max-w-[62ch] gap-3">
                    @if ($bab)
                        <p class="flex items-center gap-3 font-display italic text-accent-ink after:h-px after:w-12 after:bg-accent">{{ $bab }}</p>
                    @endif
                    <h2 @if ($id) id="{{ $id }}-judul" @endif class="text-[clamp(2rem,4.5vw,3rem)]">{{ $judul }}</h2>
                    @if ($deskripsi)
                        <p class="text-ink-muted">{{ $deskripsi }}</p>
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
