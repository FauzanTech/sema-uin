@props(['komisi', 'ketua' => null, 'jumlah' => null])

<x-card :href="url('/komisi/'.$komisi->slug)" {{ $attributes->class('flex h-full flex-col') }}>
    <div class="flex items-center justify-between gap-3">
        <span class="grid size-12 place-items-center rounded-2xl bg-primary-soft text-primary"><x-ikon :name="$komisi->ikon()" class="size-6" /></span>
        @if ($jumlah !== null)<span class="text-sm text-ink-muted">{{ $jumlah }} anggota</span>@endif
    </div>
    <h3 class="mt-5 font-sans text-[1.1rem] leading-snug font-bold tracking-normal">{{ $komisi->judulSingkat() }}</h3>
    <p class="mt-2 text-[0.95rem] leading-relaxed text-ink-muted">{{ $komisi->deskripsi }}</p>
    @if ($ketua)
        <div class="mt-auto pt-5">
            <div class="flex items-center gap-3 border-t border-line pt-4">
                <x-avatar :anggota="$ketua" class="size-12 object-top text-base" />
                <div class="leading-tight">
                    <p class="text-sm font-semibold">{{ $ketua->nama }}</p>
                    <p class="text-xs text-ink-muted">Ketua {{ $komisi->namaDanBidang()[0] }}</p>
                </div>
            </div>
        </div>
    @endif
</x-card>
