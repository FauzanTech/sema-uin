<div>
    <article>
        <header class="border-b border-line">
            <div class="mx-auto w-[min(780px,100%-2.5rem)] pt-10 pb-10 sm:pt-14">
                <x-breadcrumb :items="[['label' => 'Rubrik Opini', 'url' => route('opini.index')], ['label' => \Illuminate\Support\Str::limit($opini->judul, 40)]]" class="mb-8" />
                <x-badge variant="gold" :dot="false">{{ $opini->kategori ?? 'Opini' }}</x-badge>
                <h1 x-data x-reveal class="mt-4 text-[clamp(2.1rem,5vw,3.4rem)]">{{ $opini->judul }}</h1>
                <p class="mt-6 text-lg font-semibold">{{ $opini->penulis }}</p>
                @if ($opini->keterangan_penulis)<p class="text-ink-muted">{{ $opini->keterangan_penulis }}</p>@endif
                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-muted">
                    <time datetime="{{ $opini->published_at->toIso8601String() }}">{{ $opini->published_at->translatedFormat('l, d F Y') }}</time>
                    <span>{{ $opini->menitBaca() }} menit baca</span>
                </p>
            </div>
        </header>

        <div class="mx-auto w-[min(720px,100%-2.5rem)] py-12">
            @if ($opini->foto_url)
                <img src="{{ $opini->foto_url }}" alt="Gambar pendamping opini {{ $opini->penulis }}" class="mb-10 max-h-[36rem] w-full rounded-card bg-surface-2 object-contain" fetchpriority="high">
            @endif
            <div class="prose-sema">{!! $isiAman !!}</div>
            <p class="mt-10 rounded-2xl bg-surface-2 p-5 text-sm text-ink-muted">Tulisan ini pandangan pribadi penulis dan tidak selalu mewakili sikap {{ config('sema.nama_pendek') }}.</p>
            <x-bagikan :judul="$opini->judul" class="mt-8" />

            @if ($sepenulis->isNotEmpty())
                <div class="mt-10">
                    <h2 class="font-sans text-lg font-bold tracking-normal">Tulisan lain oleh {{ $opini->penulis }}</h2>
                    <ul class="mt-3 divide-y divide-line">
                        @foreach ($sepenulis as $o)
                            <li class="py-3"><a href="{{ route('opini.tampil', $o->slug) }}" wire:navigate class="font-semibold text-ink no-underline hover:text-primary">{{ $o->judul }}</a><span class="block text-sm text-ink-muted">{{ $o->published_at->translatedFormat('d F Y') }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </article>

    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org', '@type' => 'OpinionNewsArticle', 'headline' => $opini->judul,
        'datePublished' => $opini->published_at->toIso8601String(), 'dateModified' => $opini->updated_at?->toIso8601String(),
        'image' => $opini->foto_url ? [$opini->foto_url] : null,
        'author' => ['@type' => 'Person', 'name' => $opini->penulis],
        'publisher' => ['@type' => 'Organization', 'name' => config('sema.nama')],
    ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

    <x-section bab="Baca juga" judul="Opini terbaru" class="border-t border-line bg-surface" :border="false">
        <x-slot:aksi><x-button variant="secondary" :href="route('opini.kirim')"><x-ikon name="pena" /> Tulis opinimu</x-button></x-slot:aksi>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($terbaru as $o)<x-opini-card :opini="$o" class="!bg-bg" />@endforeach
        </div>
    </x-section>
</div>
