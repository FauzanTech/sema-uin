<div>
    <x-page-header
        bab="Aspirasi Ditindaklanjuti"
        :judul="$aspirasi->judul"
        :breadcrumb="[['label' => 'Aspirasi', 'url' => url('/aspirasi')], ['label' => 'Ditindaklanjuti', 'url' => url('/aspirasi/ditindaklanjuti')], ['label' => \Illuminate\Support\Str::limit($aspirasi->judul, 40)]]">
        <div class="mt-6 flex flex-wrap items-center gap-2">
            <x-status-badge :status="$aspirasi->status" />
            <x-badge variant="outline" :dot="false">{{ $aspirasi->kategori->nama }}</x-badge>
            @if ($aspirasi->fakultas)<x-badge variant="outline" :dot="false">{{ $aspirasi->fakultas->nama }}</x-badge>@endif
        </div>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
            <div class="grid gap-6">
                <article x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                    <h2 class="font-sans text-lg font-bold tracking-normal">Ringkasan & hasil tindak lanjut</h2>
                    <p class="mt-4 text-[1.05rem] leading-relaxed">{{ $aspirasi->ringkasan_publik }}</p>
                    <p class="mt-6 rounded-2xl bg-surface-2 px-4 py-3 text-sm text-ink-muted">
                        <x-ikon name="gembok" class="mr-1 inline size-4 align-[-3px]" />
                        Ringkasan ini disunting SEMA. Isi asli dan identitas pengirim tidak dipublikasikan.
                    </p>
                </article>

                @if ($aspirasi->tanggapanPublik->isNotEmpty())
                    <section x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <h2 class="font-sans text-lg font-bold tracking-normal">Tanggapan resmi</h2>
                        <div class="mt-5 grid gap-4">
                            @foreach ($aspirasi->tanggapanPublik as $t)
                                <div class="border-l-4 border-accent pl-4">
                                    <p class="leading-relaxed whitespace-pre-line">{{ $t->isi }}</p>
                                    <p class="mt-1 text-sm text-ink-muted">{{ $t->created_at->translatedFormat('d F Y') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <aside class="grid gap-5 lg:sticky lg:top-24">
                <div x-data x-reveal class="rounded-card border border-line bg-surface p-6">
                    <h2 class="mb-5 font-sans text-base font-bold tracking-normal">Perjalanan</h2>
                    <x-timeline :aspirasi="$aspirasi" />
                </div>
                @if ($aspirasi->komisi)
                    <a href="{{ url('/komisi/'.$aspirasi->komisi->slug) }}" wire:navigate class="group flex items-center justify-between gap-4 rounded-card border border-line bg-surface p-5 no-underline hover:border-line-strong">
                        <span>
                            <span class="block text-sm text-ink-muted">Dikawal oleh</span>
                            <span class="block font-semibold text-ink">{{ $aspirasi->komisi->nama }}</span>
                        </span>
                        <x-ikon name="panah-kanan" class="text-primary transition-transform group-hover:translate-x-1" />
                    </a>
                @endif
            </aside>
        </div>
    </section>

    @if ($terkait->isNotEmpty())
        <x-section bab="Kategori serupa" judul="Aspirasi lain yang dikawal" class="border-t border-line bg-surface" :border="false">
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($terkait as $a)
                    <x-aspirasi-card :aspirasi="$a" x-data x-reveal="{{ $loop->index * 70 }}" class="!bg-bg" />
                @endforeach
            </div>
        </x-section>
    @endif
</div>
