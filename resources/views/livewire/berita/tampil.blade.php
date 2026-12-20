<div>
    <article>
        <header class="border-b border-line">
            <div class="mx-auto w-[min(780px,100%-2.5rem)] pt-10 pb-10 sm:pt-14">
                <x-breadcrumb :items="[['label' => 'Berita', 'url' => url('/berita')], ['label' => \Illuminate\Support\Str::limit($berita->judul, 40)]]" class="mb-8" />
                <x-status-badge :status="$berita->kategori" />
                <h1 x-data x-reveal class="mt-4 text-[clamp(2.1rem,5vw,3.4rem)]">{{ $berita->judul }}</h1>
                @if ($berita->ringkasan)<p x-data x-reveal="60" class="mt-5 text-[1.2rem] text-ink-muted">{{ $berita->ringkasan }}</p>@endif
                <p class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                    <span>{{ $berita->penulis?->name ?? 'Humas SEMA' }}</span>
                    <time datetime="{{ $berita->published_at->toIso8601String() }}">{{ $berita->published_at->translatedFormat('l, d F Y') }}</time>
                    <span>{{ $berita->menitBaca() }} menit baca</span>
                </p>
            </div>
        </header>

        @if ($berita->cover_url)
            <figure class="mx-auto mt-10 w-[min(1120px,100%-2.5rem)]">
                <img src="{{ $berita->cover_url }}" alt="{{ $berita->cover_alt ?? '' }}" class="aspect-[16/8] w-full rounded-card object-cover" fetchpriority="high">
                @if ($berita->cover_alt)<figcaption class="mt-2 text-center text-sm text-ink-muted">{{ $berita->cover_alt }}</figcaption>@endif
            </figure>
        @endif

        <div class="mx-auto w-[min(720px,100%-2.5rem)] py-12">
            <div class="prose-sema">{!! $isiAman !!}</div>

            <div x-data="{ tersalin: false }" class="mt-12 flex flex-wrap items-center gap-3 border-t border-line pt-6">
                <span class="text-sm font-semibold">Bagikan:</span>
                <a href="https://wa.me/?text={{ urlencode($berita->judul.' '.url()->current()) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline hover:bg-surface-2"><x-ikon name="pesan" class="size-4" /> WhatsApp</a>
                <a href="https://x.com/intent/post?text={{ urlencode($berita->judul) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline hover:bg-surface-2"><x-ikon name="x" class="size-4" /> X</a>
                <button type="button" x-on:click="navigator.clipboard.writeText(location.href); tersalin = true; setTimeout(() => tersalin = false, 2000)" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold hover:bg-surface-2"><x-ikon name="tautan" class="size-4" /> <span x-text="tersalin ? 'Tautan tersalin' : 'Salin tautan'">Salin tautan</span></button>
            </div>
        </div>
    </article>

    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $berita->judul,
        'datePublished' => $berita->published_at->toIso8601String(), 'dateModified' => $berita->updated_at?->toIso8601String(),
        'image' => $berita->cover_url ? [$berita->cover_url] : null,
        'author' => ['@type' => 'Organization', 'name' => config('sema.nama')],
        'publisher' => ['@type' => 'Organization', 'name' => config('sema.nama')],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    @if ($terkait->isNotEmpty())
        <x-section bab="Baca juga" judul="Berita terkait" class="border-t border-line bg-surface" :border="false">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($terkait as $b)<x-berita-card :berita="$b" class="!bg-bg" />@endforeach
            </div>
        </x-section>
    @endif
</div>
