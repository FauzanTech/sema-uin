@props(['opini'])

<article {{ $attributes->class('group relative flex flex-col overflow-hidden rounded-card border border-line bg-surface kartu-cetak') }}>
    <div class="relative aspect-[16/10] overflow-hidden bg-primary-soft">
        @if ($opini->foto_url)
            <img src="{{ $opini->foto_url }}" alt="" loading="lazy" decoding="async" class="size-full object-cover object-[50%_25%] transition-transform duration-500 group-hover:scale-[1.07] motion-reduce:group-hover:scale-100">
        @else
            <div class="grid size-full place-items-center text-primary/40" aria-hidden="true"><x-ikon name="pena" class="size-14" /></div>
        @endif
        @if ($opini->kategori)<x-badge variant="gold" :dot="false" class="absolute top-4 left-4">{{ $opini->kategori }}</x-badge>@endif
    </div>
    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <h3 class="font-sans text-[1.1rem] leading-snug font-bold tracking-normal">
            <a href="{{ route('opini.tampil', $opini->slug) }}" wire:navigate class="text-ink no-underline after:absolute after:inset-0 group-hover:text-primary">{{ $opini->judul }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-[0.95rem] text-ink-muted">{{ $opini->ringkasanAtauPotongan() }}</p>
        <div class="mt-auto pt-5 text-sm">
            <p class="font-semibold">{{ $opini->penulis }}</p>
            <p class="text-ink-muted">{{ $opini->published_at->translatedFormat('d F Y') }} · {{ $opini->menitBaca() }} menit baca</p>
        </div>
    </div>
</article>
