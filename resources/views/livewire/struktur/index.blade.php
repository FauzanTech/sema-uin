<div>
    <x-page-header
        bab="Struktur & Anggota"
        judul="Wajah-wajah yang mewakilimu"
        :deskripsi="$periodeAktif ? 'Susunan pengurus Senat Mahasiswa periode '.$periodeAktif->nama.($periodeAktif->tema ? ' — “'.$periodeAktif->tema.'”.' : '.') : null"
        :breadcrumb="[['label' => 'Struktur & Anggota']]">
        <x-slot:aksi>
            <label for="pilih-periode" class="sr-only">Pilih periode</label>
            <div class="relative">
                <select id="pilih-periode" wire:model.live="periode" class="min-h-11 appearance-none rounded-full border border-line-strong bg-surface pr-10 pl-5 font-semibold focus:border-primary focus:outline-none">
                    @foreach ($this->daftarPeriode as $p)
                        <option value="{{ $p->slug }}" @selected($periodeAktif?->id === $p->id)>Periode {{ $p->nama }}{{ $p->is_aktif ? ' (aktif)' : '' }}</option>
                    @endforeach
                </select>
                <x-ikon name="chevron-bawah" class="pointer-events-none absolute top-1/2 right-4 size-4 -translate-y-1/2" />
            </div>
        </x-slot:aksi>

        <dl class="mt-10 flex flex-wrap gap-x-10 gap-y-4">
            @foreach ([[$jumlahAnggota, 'pengurus'], [$komisi->count(), 'komisi'], [$jumlahFakultas, 'fakultas terwakili']] as [$n, $label])
                <div class="flex items-baseline gap-2"><dd class="font-display text-4xl font-semibold tabular-nums">{{ $n }}</dd><dt class="text-ink-muted">{{ $label }}</dt></div>
            @endforeach
        </dl>
    </x-page-header>

    <div wire:loading.class="opacity-50" wire:target="periode" class="transition-opacity">
        @if ($pimpinan->isEmpty() && $perKomisi->isEmpty())
            <section class="py-16"><div class="mx-auto w-[min(1120px,100%-2.5rem)]"><x-empty-state judul="Data pengurus periode ini belum tersedia" /></div></section>
        @else
            {{-- BAGAN --}}
            <x-section id="bagan" bab="Hierarki" judul="Bagan organisasi" class="bg-surface">
                <div class="overflow-x-auto pb-2">
                    <div class="mx-auto grid min-w-[44rem] justify-items-center gap-0 text-center">
                        @php
                            $ketua = $pimpinan->first();
                            $wakil = $pimpinan->slice(1);
                        @endphp
                        @if ($ketua)
                            <div class="rounded-2xl bg-primary px-6 py-3 text-on-primary shadow-card">
                                <p class="text-xs font-semibold text-accent">{{ $ketua->jabatan->label() }}</p>
                                <p class="font-bold">{{ $ketua->anggota->nama }}</p>
                            </div>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        @if ($wakil->isNotEmpty())
                            <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[12%] before:left-[12%] before:h-0.5 before:bg-line-strong">
                                @foreach ($wakil as $w)
                                    <div class="relative rounded-2xl border border-line-strong bg-bg px-4 py-2.5 before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong">
                                        <p class="text-xs font-semibold text-accent-ink">{{ $w->jabatan->label() }}</p>
                                        <p class="text-sm font-semibold">{{ $w->anggota->nama }}</p>
                                    </div>
                                @endforeach
                            </div>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[16%] before:left-[16%] before:h-0.5 before:bg-line-strong">
                            @foreach ($komisi as $k)
                                @php $ketuaK = $perKomisi->get($k->id)?->first(); @endphp
                                <a href="#komisi-{{ $k->singkatan }}" class="relative min-w-40 rounded-2xl border border-line bg-surface px-4 py-2.5 no-underline before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong hover:border-primary">
                                    <p class="font-display text-2xl font-semibold text-primary">{{ $k->singkatan }}</p>
                                    <p class="text-xs text-ink-muted">{{ $k->namaDanBidang()[1] }}</p>
                                    @if ($ketuaK)<p class="mt-1 text-sm font-semibold text-ink">{{ $ketuaK->anggota->nama }}</p>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-section>

            {{-- PIMPINAN --}}
            <x-section id="pimpinan" bab="Pimpinan" judul="Pimpinan Senat Mahasiswa">
                <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($pimpinan as $k)
                        <li x-data x-reveal="{{ $loop->index * 70 }}" class="group overflow-hidden rounded-card border border-line bg-surface">
                            <x-avatar :anggota="$k->anggota" class="aspect-[4/5] w-full text-6xl transition-transform duration-500 group-hover:scale-[1.02] motion-reduce:group-hover:scale-100" rounded="rounded-none" />
                            <div class="p-5">
                                <x-badge variant="gold" :dot="false">{{ $k->jabatan->label() }}</x-badge>
                                <h3 class="mt-2 font-sans text-lg font-bold leading-snug tracking-normal">{{ $k->anggota->nama }}</h3>
                                <p class="mt-1 text-sm text-ink-muted">{{ $k->anggota->fakultas?->singkatan }}@if ($k->anggota->prodi) · {{ $k->anggota->prodi }}@endif</p>
                                @if ($k->anggota->bio)<p class="mt-3 text-[0.95rem] leading-relaxed">{{ $k->anggota->bio }}</p>@endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-section>

            {{-- KOMISI --}}
            @foreach ($komisi as $k)
                @php
                    $daftar = $perKomisi->get($k->id, collect());
                    [$nama, $bidang] = $k->namaDanBidang();
                @endphp
                <x-section :id="'komisi-'.$k->singkatan" :bab="$nama" :judul="$bidang ?? $nama" :deskripsi="$k->deskripsi" :class="$loop->odd ? 'bg-surface' : ''">
                    <x-slot:aksi><x-button variant="secondary" :href="url('/komisi/'.$k->slug)">Profil komisi <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>
                    @if ($daftar->isEmpty())
                        <x-empty-state judul="Belum ada anggota" />
                    @else
                        <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($daftar as $m)
                                <li x-data x-reveal="{{ ($loop->index % 3) * 60 }}" class="flex items-center gap-4 rounded-2xl border border-line {{ $loop->parent->odd ? 'bg-bg' : 'bg-surface' }} p-4">
                                    <x-avatar :anggota="$m->anggota" class="size-14 shrink-0 text-lg" />
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold">{{ $m->anggota->nama }}</p>
                                        <p class="text-sm text-ink-muted">{{ $m->jabatan->label() }} · {{ $m->anggota->fakultas?->singkatan }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-section>
            @endforeach
        @endif
    </div>
</div>
