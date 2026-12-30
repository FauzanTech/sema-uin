<div>
    <x-page-header
        :bab="$regulasi->jenis->label()"
        :judul="$regulasi->judul"
        :breadcrumb="[['label' => 'Law & Track', 'url' => url('/regulasi')], ['label' => \Illuminate\Support\Str::limit($regulasi->judul, 42)]]">
        <div class="mt-6 flex flex-wrap items-center gap-3">
            <x-status-badge :status="$regulasi->status" />
            @if ($regulasi->nomor)<span class="rounded-full bg-surface-2 px-3 py-1 font-mono text-sm">{{ $regulasi->nomor }}</span>@endif
        </div>
        @if ($regulasi->status === \App\Enums\StatusRegulasi::Dicabut || $regulasi->status === \App\Enums\StatusRegulasi::Diubah)
            <div role="note" class="mt-6 flex max-w-2xl gap-3 rounded-2xl border border-bad/30 bg-bad-soft p-4 text-[0.95rem]">
                <x-ikon name="peringatan" class="mt-0.5 text-bad" />
                <div>
                    <p class="font-semibold text-bad">{{ $regulasi->status === \App\Enums\StatusRegulasi::Dicabut ? 'Regulasi ini sudah dicabut dan tidak berlaku lagi.' : 'Sebagian isi regulasi ini telah diubah.' }}</p>
                    @foreach ($regulasi->dirujukOleh as $r)
                        <p class="mt-1">{{ ucfirst($r->pivot->jenis) }} oleh <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="font-semibold text-ink underline">{{ $r->judul }}</a></p>
                    @endforeach
                </div>
            </div>
        @endif
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-8 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
            <div class="grid min-w-0 gap-6">
                @if ($regulasi->ringkasan)
                    <div x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <h2 class="font-sans text-lg font-bold tracking-normal">Ringkasan</h2>
                        <p class="mt-3 text-[1.05rem] leading-relaxed">{{ $regulasi->ringkasan }}</p>
                    </div>
                @endif

                @if ($terkini)
                    <x-pdf-viewer x-data x-reveal
                        :src="route('regulasi.pratinjau', $regulasi->slug)"
                        :unduh="route('regulasi.unduh', $regulasi->slug)"
                        :judul="($regulasi->nomor ?? $regulasi->jenis->label()).' · versi '.$terkini->nomor_versi"
                        :info="$terkini->ukuranTerbaca().($terkini->jumlah_halaman ? ' · '.$terkini->jumlah_halaman.' halaman' : '')" />
                @else
                    <x-empty-state judul="Naskah PDF belum diunggah">Dokumen resmi akan tersedia setelah ditandatangani pimpinan sidang.</x-empty-state>
                @endif

                @if ($regulasi->versi->count() > 1)
                    <div x-data x-reveal class="rounded-card border border-line bg-surface p-6 sm:p-8">
                        <h2 class="font-sans text-lg font-bold tracking-normal">Riwayat versi</h2>
                        <ol class="mt-5 grid gap-3">
                            @foreach ($regulasi->versi as $v)
                                <li class="flex flex-wrap items-center justify-between gap-3 rounded-2xl {{ $v->is_terkini ? 'bg-primary-soft' : 'bg-surface-2' }} p-4">
                                    <div class="min-w-0">
                                        <p class="font-semibold">Versi {{ $v->nomor_versi }} @if ($v->is_terkini)<x-badge variant="ok" class="ml-1">Terkini</x-badge>@endif</p>
                                        <p class="text-sm text-ink-muted">{{ $v->created_at->translatedFormat('d M Y') }} · {{ $v->catatan_perubahan }}</p>
                                        <p class="mt-1 truncate font-mono text-[0.7rem] text-ink-muted" title="SHA-256 untuk verifikasi keaslian dokumen">SHA-256 {{ $v->file_sha256 }}</p>
                                    </div>
                                    <a href="{{ route('regulasi.unduh', [$regulasi->slug, $v->nomor_versi]) }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-line-strong bg-surface px-3 text-sm font-semibold text-ink no-underline hover:text-primary"><x-ikon name="unduh" class="size-4" /> v{{ $v->nomor_versi }}</a>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </div>

            <aside class="grid gap-5 lg:sticky lg:top-24">
                <dl x-data x-reveal class="grid gap-4 rounded-card border border-line bg-surface p-6 text-[0.95rem]">
                    @foreach (array_filter([
                        'Jenis' => $regulasi->jenis->label(),
                        'Nomor' => $regulasi->nomor,
                        'Penerbit' => $regulasi->penerbit,
                        'Tahun' => $regulasi->tahun,
                        'Ditetapkan' => $regulasi->tanggal_ditetapkan?->translatedFormat('d F Y'),
                        'Pengusul' => $regulasi->komisi?->nama,
                        'Diunduh' => number_format($regulasi->jumlah_unduh, 0, ',', '.').' kali',
                    ]) as $label => $nilai)
                        <div class="flex justify-between gap-4 border-b border-line pb-3 last:border-0 last:pb-0">
                            <dt class="text-ink-muted">{{ $label }}</dt>
                            <dd class="text-right font-medium">{{ $nilai }}</dd>
                        </div>
                    @endforeach
                    @if ($regulasi->sidang)
                        <div class="rounded-2xl bg-surface-2 p-4">
                            <dt class="text-sm text-ink-muted">Disahkan dalam</dt>
                            <dd class="mt-1"><a href="{{ url('/sidang/'.$regulasi->sidang->slug) }}" wire:navigate class="font-semibold text-primary">{{ $regulasi->sidang->judul }}</a></dd>
                        </div>
                    @endif
                </dl>

                @if ($regulasi->terkait->isNotEmpty())
                    <div class="rounded-card border border-line bg-surface p-6">
                        <h2 class="font-sans text-base font-bold tracking-normal">Regulasi terkait</h2>
                        <ul class="mt-3 grid gap-3">
                            @foreach ($regulasi->terkait as $r)
                                <li class="text-sm"><span class="text-ink-muted">{{ ucfirst($r->pivot->jenis) }}:</span> <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="font-semibold text-ink hover:text-primary">{{ $r->judul }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($serupa->isNotEmpty())
                    <div class="rounded-card border border-line bg-surface p-6">
                        <h2 class="font-sans text-base font-bold tracking-normal">{{ $regulasi->jenis->label() }} lainnya</h2>
                        <ul class="mt-3 grid gap-3">
                            @foreach ($serupa as $r)
                                <li><a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="block text-sm font-semibold leading-snug text-ink no-underline hover:text-primary">{{ $r->judul }}</a><x-status-badge :status="$r->status" class="mt-1" /></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </section>
</div>
