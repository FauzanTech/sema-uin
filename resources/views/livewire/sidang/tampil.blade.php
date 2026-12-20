@php $n = $sidang->notulensi; @endphp

<div>
    <x-page-header
        :bab="$sidang->jenis->label()"
        :judul="$sidang->judul"
        :breadcrumb="[['label' => 'Sidang & Rapat', 'url' => url('/sidang')], ['label' => \Illuminate\Support\Str::limit($sidang->judul, 40)]]">
        <div class="mt-8 grid gap-3 sm:grid-cols-3">
            @foreach ([['kalender', 'Tanggal', $sidang->mulai_at->translatedFormat('l, d F Y')], ['jam', 'Waktu', $sidang->mulai_at->format('H.i').($sidang->selesai_at ? '–'.$sidang->selesai_at->format('H.i') : '').' '.$sidang->mulai_at->format('T')], ['lokasi', 'Tempat', $sidang->lokasi]] as [$ikon, $label, $nilai])
                <div class="flex items-center gap-3 rounded-2xl border border-line bg-surface p-4">
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-primary-soft text-primary"><x-ikon :name="$ikon" /></span>
                    <div class="leading-tight"><p class="text-sm text-ink-muted">{{ $label }}</p><p class="font-semibold">{{ $nilai }}</p></div>
                </div>
            @endforeach
        </div>
        <div class="mt-5 flex flex-wrap items-center gap-2">
            <x-status-badge :status="$sidang->status" />
            @if ($sidang->komisi)<a href="{{ url('/komisi/'.$sidang->komisi->slug) }}" wire:navigate class="no-underline"><x-badge variant="outline" :dot="false">{{ $sidang->komisi->nama }}</x-badge></a>@endif
            <x-badge variant="outline" :dot="false">Periode {{ $sidang->periode->nama }}</x-badge>
        </div>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
            <div class="grid min-w-0 gap-6">
                @if ($sidang->agenda)
                    <div x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <h2 class="font-sans text-lg font-bold tracking-normal">Agenda</h2>
                        <ol class="mt-4 grid gap-2">
                            @foreach (preg_split('/\R|(?<=\.)\s+|,\s+/', trim($sidang->agenda), -1, PREG_SPLIT_NO_EMPTY) as $i => $poin)
                                <li class="flex gap-3 rounded-xl bg-surface-2 px-4 py-2.5"><span class="font-mono text-sm text-accent-ink">{{ $i + 1 }}</span> {{ rtrim(ucfirst(trim($poin)), '.') }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if ($n)
                    <article x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 class="font-sans text-lg font-bold tracking-normal">Notulensi</h2>
                            @if ($n->file_path)
                                <x-button variant="secondary" size="sm" :href="route('notulensi.unduh', $sidang->slug)" :navigate="false" target="_blank"><x-ikon name="dokumen" /> PDF bertanda tangan</x-button>
                            @endif
                        </div>
                        @if ($n->persenKehadiran() !== null)
                            <div class="mt-5">
                                <div class="flex justify-between text-sm"><span class="text-ink-muted">Kehadiran anggota</span><span class="font-semibold">{{ $n->hadir }}/{{ $n->total_anggota }} ({{ $n->persenKehadiran() }}%)</span></div>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-surface-2"><div class="h-full rounded-full bg-primary" style="width: {{ $n->persenKehadiran() }}%"></div></div>
                            </div>
                        @endif
                        @if ($n->daftarKeputusan())
                            <div class="mt-6 rounded-2xl border-l-4 border-accent bg-accent-soft p-5">
                                <p class="text-sm font-bold text-accent-ink">Keputusan sidang</p>
                                <ol class="mt-3 grid list-decimal gap-2 pl-5">
                                    @foreach ($n->daftarKeputusan() as $k)<li>{{ $k }}</li>@endforeach
                                </ol>
                            </div>
                        @endif
                        @if ($n->isi)
                            <div class="prose-sema mt-6">{!! \App\Support\Html::bersihkan($n->isi) !!}</div>
                        @endif
                        @if ($n->disahkan_at)<p class="mt-6 text-sm text-ink-muted">Disahkan {{ $n->disahkan_at->translatedFormat('d F Y') }}</p>@endif
                    </article>
                @elseif ($sidang->status === \App\Enums\StatusSidang::Selesai)
                    <x-empty-state judul="Notulensi sedang disusun">Notulensi akan dipublikasikan setelah disahkan pimpinan sidang.</x-empty-state>
                @else
                    <div class="flex gap-4 rounded-card bg-primary p-6 text-on-primary sm:p-8">
                        <x-ikon name="grup" class="size-8 text-accent" />
                        <div>
                            <h2 class="font-sans text-lg font-bold tracking-normal text-on-primary">Sidang ini terbuka untuk mahasiswa</h2>
                            <p class="mt-1 opacity-90">Datang tepat waktu dan bawa kartu mahasiswa. Hak bicara peninjau diatur oleh tata tertib sidang.</p>
                        </div>
                    </div>
                @endif

                @if ($sidang->galeri->isNotEmpty())
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($sidang->galeri as $g)
                            <a href="{{ url('/galeri/'.$g->slug) }}" wire:navigate class="group relative block aspect-video overflow-hidden rounded-card bg-surface-2">
                                @if ($g->sampul)<img src="{{ $g->sampul->url }}" alt="{{ $g->sampul->alt_text }}" loading="lazy" class="size-full object-cover transition-transform duration-500 group-hover:scale-105">@endif
                                <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 p-4 font-semibold text-white">Dokumentasi: {{ $g->judul }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <aside class="grid gap-5 lg:sticky lg:top-24">
                @if ($sidang->regulasi->isNotEmpty())
                    <div class="rounded-card border border-line bg-surface p-6">
                        <h2 class="font-sans text-base font-bold tracking-normal">Produk hukum yang disahkan</h2>
                        <ul class="mt-3 grid gap-3">
                            @foreach ($sidang->regulasi as $r)
                                <li><a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="block text-sm font-semibold leading-snug text-ink no-underline hover:text-primary">{{ $r->judul }}</a><span class="font-mono text-xs text-ink-muted">{{ $r->nomor }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($lain->isNotEmpty())
                    <div class="rounded-card border border-line bg-surface p-6">
                        <h2 class="font-sans text-base font-bold tracking-normal">Agenda berikutnya</h2>
                        <ul class="mt-3 grid gap-4">
                            @foreach ($lain as $s)
                                <li><a href="{{ url('/sidang/'.$s->slug) }}" wire:navigate class="block text-sm font-semibold leading-snug text-ink no-underline hover:text-primary">{{ $s->judul }}</a><span class="text-xs text-ink-muted">{{ $s->mulai_at->translatedFormat('d M, H.i') }} · {{ $s->lokasi }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</div>
