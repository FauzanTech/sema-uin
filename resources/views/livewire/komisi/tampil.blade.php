<div>
    <x-page-header
        :bab="$namaKomisi"
        :judul="$bidang ?? $namaKomisi"
        :deskripsi="$komisi->deskripsi"
        :breadcrumb="[['label' => 'Struktur', 'url' => url('/struktur')], ['label' => $komisi->nama]]">
        <x-slot:aksi>
            <x-button variant="accent" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim aspirasi</x-button>
        </x-slot:aksi>
        <dl class="mt-10 grid max-w-2xl grid-cols-3 divide-x divide-line overflow-hidden rounded-card border border-line bg-surface">
            @foreach ([[$anggota->count(), 'Anggota'], [$jumlahAspirasi, 'Aspirasi ditangani'], [$regulasi->count(), 'Regulasi diusulkan']] as [$n, $l])
                <div class="p-4 sm:p-5"><dt class="text-sm text-ink-muted">{{ $l }}</dt><dd class="mt-1 font-display text-3xl font-semibold tabular-nums">{{ $n }}</dd></div>
            @endforeach
        </dl>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4.5rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
            <div class="grid gap-8">
                @if ($komisi->tugas)
                    <div x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <h2 class="font-sans text-xl font-bold tracking-normal">Tugas & ruang lingkup</h2>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                            @foreach ($komisi->tugas as $t)
                                <li class="flex gap-3 rounded-2xl bg-surface-2 p-4"><x-ikon name="centang" class="mt-0.5 size-5 text-primary" /> <span class="leading-relaxed">{{ $t }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h2 class="mb-5 font-sans text-xl font-bold tracking-normal">Anggota periode {{ $periode?->nama }}</h2>
                    @if ($anggota->isEmpty())
                        <x-empty-state judul="Belum ada anggota" />
                    @else
                        <ul class="grid gap-4 sm:grid-cols-2">
                            @foreach ($anggota as $m)
                                <li x-data x-reveal="{{ ($loop->index % 2) * 60 }}" @class(['flex items-center gap-4 rounded-2xl border p-4', 'border-primary bg-primary-soft' => $m->jabatan === \App\Enums\JabatanAnggota::KetuaKomisi, 'border-line bg-surface' => $m->jabatan !== \App\Enums\JabatanAnggota::KetuaKomisi])>
                                    <x-avatar :anggota="$m->anggota" class="size-14 shrink-0 text-lg" />
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">{{ $m->anggota->nama }}</p>
                                        <p class="text-sm text-ink-muted">{{ $m->jabatan->label() }} · {{ $m->anggota->fakultas?->singkatan }}{{ $m->anggota->angkatan ? " '".substr($m->anggota->angkatan, -2) : '' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                @if ($aspirasi->isNotEmpty())
                    <div>
                        <div class="mb-5 flex items-center justify-between gap-3">
                            <h2 class="font-sans text-xl font-bold tracking-normal">Aspirasi yang dikawal</h2>
                            <a href="{{ url('/aspirasi/ditindaklanjuti') }}" wire:navigate class="text-sm font-semibold text-primary">Semua →</a>
                        </div>
                        <div class="grid gap-5 md:grid-cols-3">
                            @foreach ($aspirasi as $a)<x-aspirasi-card :aspirasi="$a" />@endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="grid gap-5 lg:sticky lg:top-24">
                <div class="rounded-card border border-line bg-surface p-6">
                    <h2 class="font-sans text-base font-bold tracking-normal">Regulasi yang diusulkan</h2>
                    @forelse ($regulasi as $r)
                        <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="mt-4 block border-t border-line pt-4 no-underline first-of-type:border-0 first-of-type:pt-0">
                            <p class="font-semibold leading-snug text-ink hover:text-primary">{{ $r->judul }}</p>
                            <p class="mt-1 flex items-center gap-2 text-sm text-ink-muted"><span class="font-mono text-xs">{{ $r->nomor ?? '—' }}</span> <x-status-badge :status="$r->status" /></p>
                        </a>
                    @empty
                        <p class="mt-3 text-sm text-ink-muted">Belum ada.</p>
                    @endforelse
                </div>
                <div class="rounded-card border border-line bg-surface p-6">
                    <h2 class="font-sans text-base font-bold tracking-normal">Rapat komisi</h2>
                    @forelse ($rapat as $s)
                        <a href="{{ url('/sidang/'.$s->slug) }}" wire:navigate class="mt-4 flex gap-3 no-underline">
                            <span class="w-12 shrink-0 rounded-xl bg-accent-soft py-1 text-center leading-tight text-accent-ink"><span class="block font-display text-xl font-semibold">{{ $s->mulai_at->format('d') }}</span><span class="block text-[0.65rem] font-bold uppercase">{{ $s->mulai_at->translatedFormat('M') }}</span></span>
                            <span class="text-sm font-semibold leading-snug text-ink hover:text-primary">{{ $s->judul }}</span>
                        </a>
                    @empty
                        <p class="mt-3 text-sm text-ink-muted">Belum ada rapat yang dipublikasikan.</p>
                    @endforelse
                </div>
                <nav aria-label="Komisi lain" class="rounded-card border border-line bg-surface p-6">
                    <h2 class="font-sans text-base font-bold tracking-normal">Komisi lain</h2>
                    <ul class="mt-3 grid gap-2">
                        @foreach ($komisiLain as $k)
                            <li><a href="{{ url('/komisi/'.$k->slug) }}" wire:navigate class="flex items-center justify-between rounded-xl px-3 py-2 text-ink no-underline hover:bg-surface-2"><span><strong class="font-display text-lg text-primary">{{ $k->singkatan }}</strong> · {{ $k->namaDanBidang()[1] }}</span><x-ikon name="chevron-kanan" class="size-4" /></a></li>
                        @endforeach
                    </ul>
                </nav>
            </aside>
        </div>
    </section>
</div>
