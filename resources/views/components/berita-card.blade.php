@props(['berita', 'besar' => false])

<article {{ $attributes->class(['group relative flex flex-col overflow-hidden rounded-card border border-line bg-surface transition-[box-shadow,border-color] hover:border-line-strong hover:shadow-card', 'lg:flex-row' => $besar]) }}>
    <div @class(['relative overflow-hidden bg-primary-soft', 'aspect-[16/10]' => ! $besar, 'aspect-[16/10] lg:aspect-auto lg:w-3/5' => $besar])>
        @if ($berita->cover_url)
            <img src="{{ $berita->cover_url }}" alt="{{ $berita->cover_alt ?? '' }}" loading="{{ $besar ? 'eager' : 'lazy' }}" decoding="async" class="size-full object-cover transition-transform duration-500 group-hover:scale-[1.03] motion-reduce:group-hover:scale-100">
        @else
            <div class="grid size-full place-items-center bg-[radial-gradient(circle_at_30%_20%,var(--accent-soft),transparent_55%)] p-6" aria-hidden="true">
                <span class="font-display text-[clamp(3rem,8vw,5rem)] font-semibold leading-none text-primary/30">{{ mb_substr($berita->kategori->label(), 0, 1) }}</span>
            </div>
        @endif
        <x-status-badge :status="$berita->kategori" class="absolute top-4 left-4 !bg-surface/90 backdrop-blur" />
    </div>
    <div @class(['flex flex-1 flex-col p-5 sm:p-6', 'lg:justify-center lg:p-10' => $besar])>
        <p class="text-sm text-ink-muted"><time datetime="{{ $berita->published_at->toDateString() }}">{{ $berita->published_at->translatedFormat('d F Y') }}</time> · {{ $berita->menitBaca() }} menit baca</p>
        <h3 @class(['mt-2 font-sans font-bold leading-snug tracking-normal', 'text-[clamp(1.4rem,3vw,2rem)] font-display font-semibold' => $besar, 'text-[1.1rem]' => ! $besar])>
            <a href="{{ url('/berita/'.$berita->slug) }}" wire:navigate class="text-ink no-underline after:absolute after:inset-0 group-hover:text-primary">{{ $berita->judul }}</a>
        </h3>
        <p @class(['mt-2 text-[0.95rem] text-ink-muted', 'line-clamp-3' => ! $besar, 'line-clamp-4' => $besar])>{{ $berita->ringkasanAtauPotongan() }}</p>
        <span class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-primary">Baca <x-ikon name="panah-kanan" class="size-4 transition-transform group-hover:translate-x-1" /></span>
    </div>
</article>
