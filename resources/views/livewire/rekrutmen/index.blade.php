<div>
    <x-page-header
        bab="Open Recruitment"
        judul="Ikut duduk di kursi senat"
        deskripsi="Kami mencari mahasiswa yang peduli, kritis, dan siap bekerja untuk kepentingan bersama. Lihat rekrutmen yang sedang dibuka dan daftar online."
        :breadcrumb="[['label' => 'Open Recruitment']]" />

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-10">
            @forelse ($buka as $r)
                <article x-data x-reveal class="grid overflow-hidden rounded-card border border-line bg-surface lg:grid-cols-[1.2fr_1fr]">
                    <div class="p-6 sm:p-10">
                        <x-badge variant="ok">Pendaftaran dibuka</x-badge>
                        <h2 class="mt-4 text-[clamp(1.8rem,4vw,2.6rem)]">{{ $r->judul }}</h2>
                        @if ($r->ringkasan)<p class="mt-3 text-[1.05rem] text-ink-muted">{{ $r->ringkasan }}</p>@endif
                        @if ($r->deskripsi)<div class="prose-sema mt-6">{!! \App\Support\Html::bersihkan($r->deskripsi) !!}</div>@endif
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <x-button variant="accent" :href="url('/rekrutmen/'.$r->slug.'/daftar')"><x-ikon name="kirim" /> Daftar sekarang</x-button>
                            <span class="text-sm text-ink-muted">{{ $r->pendaftar_count }} pendaftar sejauh ini</span>
                        </div>
                    </div>
                    <div class="flex flex-col gap-6 bg-primary p-6 text-on-primary sm:p-10">
                        <div x-data="{ sisa: {{ max(0, now()->diffInSeconds($r->tutup_at, false)) }}, get h() { return Math.floor(this.sisa / 86400) }, get j() { return Math.floor(this.sisa % 86400 / 3600) }, get m() { return Math.floor(this.sisa % 3600 / 60) } }"
                             x-init="setInterval(() => sisa = Math.max(0, sisa - 60), 60000)">
                            <p class="text-sm font-semibold text-accent">Ditutup dalam</p>
                            <div class="mt-2 flex gap-3">
                                @foreach (['h' => 'hari', 'j' => 'jam', 'm' => 'menit'] as $k => $l)
                                    <div class="min-w-16 rounded-2xl bg-white/10 px-3 py-2 text-center"><p class="font-display text-4xl font-semibold tabular-nums" x-text="{{ $k }}">–</p><p class="text-xs opacity-80">{{ $l }}</p></div>
                                @endforeach
                            </div>
                            <p class="mt-3 text-sm opacity-90">{{ $r->buka_at->translatedFormat('d M') }} – {{ $r->tutup_at->translatedFormat('d M Y, H.i') }}</p>
                        </div>
                        @if ($r->persyaratan)
                            <div>
                                <p class="text-sm font-semibold text-accent">Persyaratan</p>
                                <ul class="mt-3 grid gap-2">
                                    @foreach ($r->persyaratan as $s)<li class="flex gap-2 text-[0.95rem]"><x-ikon name="centang" class="mt-1 size-4 text-accent" /> {{ is_array($s) ? ($s['item'] ?? '') : $s }}</li>@endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="grid place-items-center rounded-card border border-dashed border-line-strong px-6 py-16 text-center">
                    <span class="grid size-14 place-items-center rounded-2xl bg-primary-soft text-primary"><x-ikon name="grup" class="size-7" /></span>
                    <p class="mt-5 text-lg font-semibold">Belum ada rekrutmen yang dibuka</p>
                    <p class="mt-1 max-w-[46ch] text-ink-muted">Ikuti media sosial kami supaya tidak ketinggalan pengumuman rekrutmen berikutnya.</p>
                </div>
            @endforelse

            @if ($segera->isNotEmpty())
                <div>
                    <h2 class="mb-4 font-sans text-xl font-bold tracking-normal">Segera dibuka</h2>
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($segera as $r)
                            <div class="rounded-card border border-line bg-surface p-6"><x-badge variant="info">Mulai {{ $r->buka_at->translatedFormat('d F Y') }}</x-badge><p class="mt-3 text-lg font-semibold">{{ $r->judul }}</p><p class="mt-1 text-ink-muted">{{ $r->ringkasan }}</p></div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($selesai->isNotEmpty())
                <div>
                    <h2 class="mb-4 font-sans text-xl font-bold tracking-normal">Rekrutmen sebelumnya</h2>
                    <ul class="grid gap-3 md:grid-cols-3">
                        @foreach ($selesai as $r)
                            <li class="rounded-2xl border border-line bg-surface p-4"><p class="font-semibold">{{ $r->judul }}</p><p class="text-sm text-ink-muted">Ditutup {{ $r->tutup_at->translatedFormat('d M Y') }} · {{ $r->pendaftar_count }} pendaftar</p></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
</div>
