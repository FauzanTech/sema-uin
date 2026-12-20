@php
    use App\Enums\JabatanAnggota;
    $ikonSosial = ['Instagram' => 'instagram', 'TikTok' => 'tiktok', 'LinkedIn' => 'tautan'];
@endphp

<div>
    <x-page-header
        bab="Panggung Pengurus"
        judul="Kenalan sama *wakilmu*"
        :deskripsi="$periodeAktif ? 'Mereka yang dipercaya mewakili suara mahasiswa pada periode '.$periodeAktif->nama.($periodeAktif->tema ? ' — “'.$periodeAktif->tema.'”.' : '.').' Klik siapa pun untuk melihat panggungnya.' : null"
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
                <div class="flex items-baseline gap-2"><dd class="font-display text-5xl font-black tabular-nums">{{ $n }}</dd><dt class="text-ink-muted">{{ $label }}</dt></div>
            @endforeach
        </dl>
    </x-page-header>

    {{-- Navigasi cepat antarbagian --}}
    <nav aria-label="Lompat ke bagian" class="sticky top-[5.25rem] z-30 border-b border-line bg-bg/85 backdrop-blur-md">
        <ul class="mx-auto flex w-[min(1180px,100%-2.5rem)] gap-2 overflow-x-auto py-3 [scrollbar-width:none]">
            <li><a href="#pimpinan" class="kilau inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-accent hover:text-accent-ink">Pimpinan</a></li>
            @foreach ($komisi as $k)
                <li><a href="#komisi-{{ $k->singkatan }}" class="kilau inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-accent hover:text-accent-ink">{{ $k->namaDanBidang()[0] }}</a></li>
            @endforeach
            <li><a href="#bagan" class="kilau inline-flex min-h-10 items-center rounded-full border border-line-strong px-4 text-sm font-semibold whitespace-nowrap text-ink no-underline hover:border-accent hover:text-accent-ink">Bagan</a></li>
        </ul>
    </nav>

    <div wire:loading.class="opacity-50" wire:target="periode" class="transition-opacity">
        @if ($pimpinan->isEmpty() && $perKomisi->isEmpty())
            <section class="py-16"><div class="mx-auto w-[min(1180px,100%-2.5rem)]"><x-empty-state judul="Data pengurus periode ini belum tersedia" /></div></section>
        @else
            {{-- ======================================================
                 PANGGUNG PIMPINAN: satu "panggung" penuh per orang
                 ====================================================== --}}
            <section id="pimpinan" aria-label="Pimpinan" class="scroll-mt-40">
                @foreach ($pimpinan as $i => $k)
                    @php
                        $a = $k->anggota;
                        $kanan = $i % 2 === 1;
                    @endphp
                    <article wire:key="pim-{{ $k->id }}" class="group relative isolate overflow-hidden border-b border-line py-[clamp(3.5rem,8vw,6.5rem)] {{ $kanan ? 'bg-surface/40' : '' }}">
                        {{-- Nama raksasa bergaris di latar --}}
                        <p aria-hidden="true" class="pointer-events-none absolute top-1/2 -z-10 -translate-y-1/2 font-display text-[clamp(6rem,20vw,18rem)] leading-none font-black tracking-[-0.06em] whitespace-nowrap uppercase opacity-[.07] transition-transform duration-[1.2s] ease-(--ease-out) group-hover:translate-x-6 {{ $kanan ? 'right-0' : 'left-0' }}">{{ $a->namaPanggilan() }}</p>
                        <x-piksel :seed="'pim'.$a->slug" :jumlah="8" :area="$kanan ? 'kiri' : 'kanan'" />

                        <div class="relative mx-auto grid w-[min(1180px,100%-2.5rem)] items-center gap-10 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:gap-16">
                            {{-- Foto --}}
                            <a href="{{ route('pengurus.tampil', $a->slug) }}" wire:navigate x-data x-reveal
                               class="relative block {{ $kanan ? 'lg:order-2' : '' }}">
                                <span aria-hidden="true" class="absolute -inset-3 -z-10 rounded-[2.5rem] border border-accent/40 transition-transform duration-700 ease-(--ease-out) group-hover:rotate-2"></span>
                                <x-potret :anggota="$a" :eager="$i === 0" class="aspect-[4/5] w-full rounded-[2rem] shadow-card">
                                    <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-3 p-5 sm:p-6">
                                        <span class="rounded-full bg-accent px-4 py-1.5 text-sm font-bold text-on-accent">{{ $k->jabatan->label() }}</span>
                                        <span class="font-mono text-sm text-white/80">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}/{{ str_pad($pimpinan->count(), 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </x-potret>
                            </a>

                            {{-- Perkenalan --}}
                            <div x-data x-reveal="120">
                                <p class="text-sm font-bold tracking-[0.2em] text-accent-ink uppercase">{{ $k->jabatan->label() }} Senat Mahasiswa</p>
                                <p class="mt-3 text-lg text-ink-muted">Halo, aku <span class="serif-aksen text-ink">{{ $a->namaPanggilan() }}</span></p>
                                <h2 class="mt-1 text-[clamp(2.4rem,5.5vw,4.5rem)] leading-[.95]">{{ \App\Support\Gaya::judul($a->nama) }}</h2>
                                <p class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-ink-muted">
                                    @if ($a->fakultas)<span class="inline-flex items-center gap-1.5"><x-ikon name="gedung" class="size-4" />{{ $a->fakultas->nama }}</span>@endif
                                    @if ($a->prodi)<span>{{ $a->prodi }}</span>@endif
                                    @if ($a->angkatan)<span>Angkatan {{ $a->angkatan }}</span>@endif
                                </p>

                                @if ($a->kutipan)
                                    <blockquote class="relative mt-8 border-l-4 border-accent pl-6">
                                        <p class="font-serif text-[clamp(1.4rem,2.6vw,2rem)] leading-snug italic">“{{ $a->kutipan }}”</p>
                                    </blockquote>
                                @endif

                                @if ($a->bio)<p class="mt-6 max-w-[58ch] text-[1.05rem] leading-relaxed">{{ $a->bio }}</p>@endif

                                <div class="mt-7 grid gap-4 sm:grid-cols-[1fr_auto] sm:items-end">
                                    <div>
                                        @if ($a->fokus)
                                            <p class="text-xs font-bold tracking-[0.18em] text-ink-muted uppercase">Isu yang dikawal</p>
                                            <ul class="mt-2 flex flex-wrap gap-2">
                                                @foreach ($a->fokus as $f)
                                                    <li class="rounded-full border border-line-strong px-3 py-1 text-sm font-semibold transition-colors hover:border-accent hover:bg-accent-soft">#{{ $f }}</li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                    <div class="flex gap-2">
                                        @foreach ($a->tautanSosial() as $label => $url)
                                            <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-grid size-11 place-items-center rounded-full border border-line-strong text-ink transition-[transform,border-color,color] hover:-translate-y-0.5 hover:border-accent hover:text-accent-ink">
                                                <span class="sr-only">{{ $label }} {{ $a->nama }}</span><x-ikon :name="$ikonSosial[$label]" class="size-[18px]" />
                                            </a>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mt-8 flex flex-wrap items-center gap-4">
                                    <x-button variant="primary" :href="route('pengurus.tampil', $a->slug)">Masuk panggung {{ $a->namaPanggilan() }} <x-ikon name="panah-kanan" /></x-button>
                                    @if ($a->fakta_unik)
                                        <p class="flex max-w-[40ch] items-start gap-2 text-sm text-ink-muted"><x-ikon name="kilat" class="mt-0.5 size-4 text-accent-ink" /> <span><strong class="text-ink">Fun fact:</strong> {{ $a->fakta_unik }}</span></p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            {{-- ======================================================
                 KOMISI: ketua komisi disorot, anggota dalam galeri foto besar
                 ====================================================== --}}
            @foreach ($komisi as $kom)
                @php
                    $daftar = $perKomisi->get($kom->id, collect());
                    [$nama, $bidang] = $kom->namaDanBidang();
                    $ketuaK = $daftar->first(fn ($m) => $m->jabatan === JabatanAnggota::KetuaKomisi);
                    $lainnya = $daftar->reject(fn ($m) => $m->id === $ketuaK?->id)->values();
                @endphp
                <section id="komisi-{{ $kom->singkatan }}" aria-labelledby="judul-komisi-{{ $kom->singkatan }}" class="relative scroll-mt-40 overflow-hidden border-b border-line py-[clamp(4rem,9vw,7rem)]">
                    <p aria-hidden="true" class="pointer-events-none absolute -top-10 right-0 font-display text-[clamp(10rem,30vw,26rem)] leading-none font-black text-ink/[.04]">{{ $kom->singkatan }}</p>

                    <div class="relative mx-auto w-[min(1180px,100%-2.5rem)]">
                        <div x-data x-reveal class="mb-12 flex flex-wrap items-end justify-between gap-6">
                            <div class="max-w-[64ch]">
                                <p class="inline-flex items-center gap-2 rounded-full border border-line px-3 py-1 text-xs font-bold tracking-[0.18em] text-accent-ink uppercase"><span class="size-1.5 rounded-full bg-accent"></span>{{ $nama }}</p>
                                <h2 id="judul-komisi-{{ $kom->singkatan }}" class="mt-4 text-[clamp(2.4rem,6vw,4.5rem)]">{{ \App\Support\Gaya::judul($bidang ?? $nama) }}</h2>
                                <p class="mt-3 text-[1.05rem] text-ink-muted">{{ $kom->deskripsi }}</p>
                            </div>
                            <x-button variant="secondary" :href="url('/komisi/'.$kom->slug)">Profil komisi <x-ikon name="panah-kanan" /></x-button>
                        </div>

                        @if ($daftar->isEmpty())
                            <x-empty-state judul="Belum ada anggota" />
                        @else
                            <div class="grid gap-5 lg:grid-cols-12">
                                {{-- Ketua komisi --}}
                                @if ($ketuaK)
                                    <a href="{{ route('pengurus.tampil', $ketuaK->anggota->slug) }}" wire:navigate x-data x-reveal
                                       class="group relative block overflow-hidden rounded-[2rem] lg:col-span-5 lg:row-span-2">
                                        <x-potret :anggota="$ketuaK->anggota" class="aspect-[4/5] h-full w-full lg:aspect-auto lg:min-h-[34rem]">
                                            <div class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8">
                                                <span class="rounded-full bg-accent px-3 py-1 text-xs font-bold text-on-accent">Ketua {{ $nama }}</span>
                                                <p class="mt-3 font-display text-[clamp(1.8rem,3.5vw,2.8rem)] leading-none font-black tracking-[-0.04em]">{{ $ketuaK->anggota->nama }}</p>
                                                @if ($ketuaK->anggota->kutipan)
                                                    <p class="mt-3 max-w-[40ch] font-serif text-lg italic text-white/85">“{{ $ketuaK->anggota->kutipan }}”</p>
                                                @endif
                                                <span class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-accent">Lihat panggung <x-ikon name="panah-kanan" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                                            </div>
                                        </x-potret>
                                    </a>
                                @endif

                                {{-- Anggota lain --}}
                                <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:col-span-7">
                                    @foreach ($lainnya as $m)
                                        <li wire:key="m-{{ $m->id }}" x-data x-reveal="{{ ($loop->index % 3) * 70 }}">
                                            <a href="{{ route('pengurus.tampil', $m->anggota->slug) }}" wire:navigate class="group block overflow-hidden rounded-3xl focus-visible:outline-offset-4">
                                                <x-potret :anggota="$m->anggota" class="aspect-[3/4] w-full">
                                                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                                                        <p class="text-[0.7rem] font-bold tracking-[0.14em] text-accent uppercase">{{ $m->jabatan->label() }}</p>
                                                        <p class="mt-1 font-display text-lg leading-tight font-extrabold tracking-[-0.02em]">{{ $m->anggota->nama }}</p>
                                                        <p class="text-xs text-white/70">{{ $m->anggota->fakultas?->singkatan }}{{ $m->anggota->angkatan ? " · '".substr($m->anggota->angkatan, -2) : '' }}</p>
                                                        @if ($m->anggota->kutipan)
                                                            <p class="mt-0 max-h-0 overflow-hidden font-serif text-sm italic text-white/85 opacity-0 transition-all duration-500 ease-(--ease-out) group-hover:mt-2 group-hover:max-h-24 group-hover:opacity-100 group-focus-visible:mt-2 group-focus-visible:max-h-24 group-focus-visible:opacity-100">“{{ $m->anggota->kutipan }}”</p>
                                                        @endif
                                                    </div>
                                                </x-potret>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </section>
            @endforeach

            {{-- ======================================================
                 BAGAN
                 ====================================================== --}}
            <x-section id="bagan" bab="Hierarki" judul="Bagan *organisasi*" class="scroll-mt-40 bg-surface/40">
                <div class="overflow-x-auto pb-2">
                    <div class="mx-auto grid min-w-[44rem] justify-items-center text-center">
                        @php
                            $ketua = $pimpinan->first();
                            $wakil = $pimpinan->slice(1);
                        @endphp
                        @if ($ketua)
                            <a href="{{ route('pengurus.tampil', $ketua->anggota->slug) }}" wire:navigate class="flex items-center gap-3 rounded-2xl bg-primary px-5 py-3 text-on-primary no-underline shadow-card transition-transform hover:-translate-y-0.5">
                                <x-avatar :anggota="$ketua->anggota" class="size-10 text-sm" rounded="rounded-full" />
                                <span class="text-left"><span class="block text-xs font-semibold opacity-80">{{ $ketua->jabatan->label() }}</span><span class="font-bold">{{ $ketua->anggota->nama }}</span></span>
                            </a>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        @if ($wakil->isNotEmpty())
                            <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[12%] before:left-[12%] before:h-0.5 before:bg-line-strong">
                                @foreach ($wakil as $w)
                                    <a href="{{ route('pengurus.tampil', $w->anggota->slug) }}" wire:navigate class="relative flex items-center gap-2 rounded-2xl border border-line-strong bg-bg px-3 py-2 text-ink no-underline transition-colors before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong hover:border-accent">
                                        <x-avatar :anggota="$w->anggota" class="size-8 text-xs" rounded="rounded-full" />
                                        <span class="text-left"><span class="block text-[0.7rem] font-semibold text-accent-ink">{{ $w->jabatan->label() }}</span><span class="text-sm font-semibold">{{ $w->anggota->nama }}</span></span>
                                    </a>
                                @endforeach
                            </div>
                            <span class="h-6 w-0.5 bg-line-strong" aria-hidden="true"></span>
                        @endif
                        <div class="relative flex gap-4 pt-6 before:absolute before:top-0 before:right-[16%] before:left-[16%] before:h-0.5 before:bg-line-strong">
                            @foreach ($komisi as $k)
                                @php $kk = $perKomisi->get($k->id)?->first(); @endphp
                                <a href="#komisi-{{ $k->singkatan }}" class="relative min-w-40 rounded-2xl border border-line bg-surface px-4 py-2.5 no-underline before:absolute before:-top-6 before:left-1/2 before:h-6 before:w-0.5 before:bg-line-strong hover:border-primary">
                                    <p class="font-display text-3xl font-black text-primary">{{ $k->singkatan }}</p>
                                    <p class="text-xs text-ink-muted">{{ $k->namaDanBidang()[1] }}</p>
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
