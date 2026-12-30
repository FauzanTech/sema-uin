<div>
    <x-page-header
        bab="Pengurus"
        judul="Mereka yang *mewakilimu*"
        :deskripsi="$periodeAktif ? 'Susunan pimpinan, komisi, dan anggota '.config('sema.nama_pendek').' periode '.$periodeAktif->nama.'.' : null"
        :breadcrumb="[['label' => 'Pengurus']]">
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
        @if ($periodeAktif?->foto_bersama_url)
            <img src="{{ $periodeAktif->foto_bersama_url }}" alt="{{ $periodeAktif->foto_bersama_caption ?? 'Foto bersama pengurus' }}" class="mt-10 aspect-[16/9] w-full rounded-card object-cover object-[50%_35%] lg:aspect-[21/9]" fetchpriority="high">
        @endif
    </x-page-header>

    <nav aria-label="Lompat ke bagian" class="sticky top-[5.25rem] z-30 border-b border-line bg-bg/90 backdrop-blur-md">
        <ul class="mx-auto flex w-[min(1180px,100%-2.5rem)] gap-2 overflow-x-auto py-3 [scrollbar-width:none]">
            <li><a href="#pimpinan" class="inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-primary hover:text-primary">Pimpinan</a></li>
            @foreach ($komisi as $k)
                <li><a href="#komisi-{{ $k->slug }}" class="inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-primary hover:text-primary">{{ $k->namaDanBidang()[0] }}</a></li>
            @endforeach
            <li><a href="#bagan" class="inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-primary hover:text-primary">Bagan</a></li>
        </ul>
    </nav>

    <div wire:loading.class="opacity-50" wire:target="periode" class="transition-opacity">
        @if ($pimpinan->isEmpty() && $perKomisi->isEmpty())
            <section class="py-16"><div class="mx-auto w-[min(1180px,100%-2.5rem)]"><x-empty-state judul="Data pengurus periode ini belum tersedia" /></div></section>
        @else
            <x-section id="pimpinan" judul="Pimpinan" class="scroll-mt-32 !py-[clamp(3rem,7vw,5rem)]">
                <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:gap-6">
                    @foreach ($pimpinan as $k)
                        <li wire:key="p-{{ $k->id }}"><x-kartu-pengurus :keanggotaan="$k" :eager="$loop->index < 3" class="h-full" /></li>
                    @endforeach
                </ul>
            </x-section>

            @foreach ($komisi as $kom)
                @php $daftar = $perKomisi->get($kom->id, collect()); @endphp
                <x-section :id="'komisi-'.$kom->slug" :judul="$kom->judulSingkat()" :deskripsi="$kom->deskripsi" wire:key="k-{{ $kom->id }}" class="scroll-mt-32 !py-[clamp(3rem,7vw,5rem)]">
                    <x-slot:aksi><x-button variant="secondary" :href="url('/komisi/'.$kom->slug)">Profil komisi <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>
                    @if ($daftar->isEmpty())
                        <x-empty-state judul="Belum ada anggota" />
                    @else
                        <ul class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
                            @foreach ($daftar as $m)
                                <li wire:key="m-{{ $m->id }}"><x-kartu-pengurus :keanggotaan="$m" class="h-full" /></li>
                            @endforeach
                        </ul>
                    @endif
                </x-section>
            @endforeach

            <x-section id="bagan" judul="Bagan *organisasi*" class="scroll-mt-40 bg-surface" :border="false">
                <div class="overflow-x-auto pb-2">
                    <div class="mx-auto grid min-w-[68rem] justify-items-center text-center">
                        @php
                            $ketua = $pimpinan->first();
                            $wakil = $pimpinan->slice(1);
                        @endphp
                        @if ($ketua)
                            <div class="flex items-center gap-3 rounded-2xl bg-primary px-5 py-3 text-on-primary shadow-card">
                                <x-avatar :anggota="$ketua->anggota" class="size-10 text-sm" rounded="rounded-full" />
                                <span class="text-left"><span class="block text-xs font-semibold opacity-80">{{ $ketua->jabatan->label() }}</span><span class="font-bold">{{ $ketua->anggota->nama }}</span></span>
                            </div>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        @if ($wakil->isNotEmpty())
                            <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[12%] before:left-[12%] before:h-0.5 before:bg-line-strong">
                                @foreach ($wakil as $w)
                                    <div class="relative flex items-center gap-2 rounded-2xl border border-line-strong bg-bg px-3 py-2 text-ink before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong">
                                        <x-avatar :anggota="$w->anggota" class="size-8 text-xs" rounded="rounded-full" />
                                        <span class="text-left"><span class="block text-[0.7rem] font-semibold text-accent-ink">{{ $w->jabatan->label() }}</span><span class="text-sm font-semibold">{{ $w->anggota->nama }}</span></span>
                                    </div>
                                @endforeach
                            </div>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[16%] before:left-[16%] before:h-0.5 before:bg-line-strong">
                            @foreach ($komisi as $k)
                                @php $kk = $perKomisi->get($k->id)?->first(); @endphp
                                <a href="#komisi-{{ $k->slug }}" class="relative min-w-40 rounded-2xl border border-line bg-bg px-4 py-2.5 no-underline before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong hover:border-primary">
                                    <x-ikon :name="$k->ikon()" class="mx-auto size-6 text-primary" />
                                    <p class="mt-1 text-sm text-ink-muted">{{ $k->judulSingkat() }}</p>
                                    @if ($kk)<p class="mt-1 text-sm font-semibold text-ink">{{ $kk->anggota->nama }}</p>@endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </x-section>
        @endif
    </div>
</div>
