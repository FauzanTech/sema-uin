@props(['sidang'])

<a href="{{ url('/sidang/'.$sidang->slug) }}" wire:navigate {{ $attributes->class('group flex gap-4 rounded-2xl border border-line bg-surface p-4 no-underline transition-[border-color,box-shadow] hover:border-line-strong hover:shadow-card sm:p-5') }}>
    <div class="w-16 shrink-0 rounded-2xl bg-accent-soft py-2 text-center leading-tight text-accent-ink">
        <span class="block text-[0.7rem] font-bold uppercase">{{ $sidang->mulai_at->translatedFormat('D') }}</span>
        <span class="block font-display text-3xl font-semibold">{{ $sidang->mulai_at->format('d') }}</span>
        <span class="block text-[0.7rem] font-bold uppercase">{{ $sidang->mulai_at->translatedFormat('M Y') }}</span>
    </div>
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            <x-status-badge :status="$sidang->status" />
            <x-badge variant="outline" :dot="false">{{ $sidang->jenis->label() }}</x-badge>
            @if ($sidang->relationLoaded('notulensi') && $sidang->notulensi)
                <x-badge variant="gold" :dot="false">Notulensi tersedia</x-badge>
            @endif
        </div>
        <p class="mt-2 font-semibold leading-snug text-ink group-hover:text-primary">{{ $sidang->judul }}</p>
        <p class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-ink-muted">
            <span class="inline-flex items-center gap-1"><x-ikon name="jam" class="size-4" /> {{ $sidang->mulai_at->format('H.i T') }}</span>
            <span class="inline-flex items-center gap-1"><x-ikon name="lokasi" class="size-4" /> {{ $sidang->lokasi }}</span>
        </p>
    </div>
    <x-ikon name="chevron-kanan" class="hidden self-center text-ink-muted transition-transform group-hover:translate-x-1 sm:block" />
</a>
