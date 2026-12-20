@php
    $a = $anggota;
    $ikonSosial = ['Instagram' => 'instagram', 'TikTok' => 'tiktok', 'LinkedIn' => 'tautan'];
    $komisiSekarang = $sekarang->komisi;
@endphp

<div>
    {{-- ==========================================================
         PANGGUNG: nama raksasa, foto besar, perkenalan
         ========================================================== --}}
    <section class="group relative isolate overflow-hidden border-b border-line">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute -top-40 -left-40 size-[40rem] rounded-full bg-[radial-gradient(circle,color-mix(in_oklab,var(--primary)_25%,transparent),transparent_65%)]"></div>
            <div class="absolute inset-x-0 bottom-0 flex flex-col gap-0 leading-[.8] opacity-[.06]">
                @for ($b = 0; $b < 3; $b++)
                    <p class="font-display text-[clamp(6rem,18vw,16rem)] font-black tracking-[-0.06em] whitespace-nowrap uppercase {{ $b % 2 ? 'teks-garis translate-x-[-12%]' : '' }}">{{ $a->namaPanggilan() }} {{ $a->namaPanggilan() }} {{ $a->namaPanggilan() }}</p>
                @endfor
            </div>
            <x-piksel :seed="'panggung'.$a->slug" :jumlah="14" />
        </div>

        <div class="mx-auto w-[min(1180px,100%-2.5rem)] pt-8 pb-[clamp(3rem,7vw,5rem)]">
            <x-breadcrumb :items="[['label' => 'Struktur', 'url' => url('/struktur')], ['label' => $a->nama]]" class="mb-10" />

            <div class="grid items-center gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)] lg:gap-16">
                <div class="order-2 lg:order-1">
                    <p x-data x-reveal class="inline-flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-accent px-4 py-1.5 text-sm font-bold text-on-accent">{{ $sekarang->jabatan->label() }}</span>
                        @if ($komisiSekarang)
                            <a href="{{ url('/komisi/'.$komisiSekarang->slug) }}" wire:navigate class="rounded-full border border-line-strong px-4 py-1.5 text-sm font-semibold text-ink no-underline hover:border-accent">{{ $komisiSekarang->nama }}</a>
                        @endif
                        <span class="rounded-full border border-line px-4 py-1.5 text-sm text-ink-muted">Periode {{ $sekarang->periode->nama }}</span>
                    </p>

                    <p x-data x-reveal="60" class="mt-8 text-[clamp(1.2rem,2vw,1.5rem)] text-ink-muted">Halo, aku <span class="serif-aksen text-accent-ink">{{ $a->namaPanggilan() }}</span> 👋</p>
                    <h1 x-data x-reveal="100" class="mt-2 text-[clamp(2.8rem,7.5vw,6.25rem)] leading-[.9]">{{ \App\Support\Gaya::judul($a->nama) }}</h1>

                    <dl x-data x-reveal="160" class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-ink-muted">
                        @if ($a->fakultas)<div class="flex items-center gap-1.5"><x-ikon name="gedung" class="size-4" /><dt class="sr-only">Fakultas</dt><dd>{{ $a->fakultas->nama }}</dd></div>@endif
                        @if ($a->prodi)<div><dt class="sr-only">Program studi</dt><dd>{{ $a->prodi }}</dd></div>@endif
                        @if ($a->angkatan)<div><dt class="sr-only">Angkatan</dt><dd>Angkatan {{ $a->angkatan }}</dd></div>@endif
                    </dl>

                    @if ($a->kutipan)
                        <blockquote x-data x-reveal="220" class="relative mt-10">
                            <span aria-hidden="true" class="absolute -top-10 -left-2 font-serif text-[7rem] leading-none text-accent/40">“</span>
                            <p class="relative font-serif text-[clamp(1.6rem,3.2vw,2.5rem)] leading-tight italic">{{ $a->kutipan }}</p>
                        </blockquote>
                    @endif

                    <div x-data x-reveal="280" class="mt-10 flex flex-wrap items-center gap-3">
                        @foreach ($a->tautanSosial() as $label => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="kilau inline-flex min-h-11 items-center gap-2 rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline transition-[transform,border-color] hover:-translate-y-0.5 hover:border-accent">
                                <x-ikon :name="$ikonSosial[$label]" class="size-4" /> {{ $label === 'Instagram' ? '@'.ltrim($a->instagram, '@') : $label }}
                            </a>
                        @endforeach
                        <x-button variant="accent" :href="url('/aspirasi')"><x-ikon name="megafon" /> Titip aspirasi</x-button>
                    </div>
                </div>

                <div x-data x-reveal="120" class="order-1 lg:order-2">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <span aria-hidden="true" class="absolute -inset-4 -z-10 rounded-[2.75rem] border-2 border-accent/50 transition-transform duration-700 ease-(--ease-out) group-hover:rotate-3"></span>
                        <span aria-hidden="true" class="absolute -inset-4 -z-10 rounded-[2.75rem] border border-primary/40 transition-transform duration-700 ease-(--ease-out) group-hover:-rotate-2"></span>
                        <x-potret :anggota="$a" :warnai="false" :eager="true" class="aspect-[4/5] w-full rounded-[2.25rem] shadow-card">
                            @if ($nomor)
                                <span class="absolute top-5 right-5 rounded-full bg-black/50 px-3 py-1 font-mono text-xs text-white backdrop-blur">{{ str_pad($nomor, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($total, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </x-potret>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==========================================================
         BENTO: tentang, isu, fun fact, jejak
         ========================================================== --}}
    <section class="py-[clamp(3.5rem,8vw,6rem)]">
        <div class="mx-auto grid w-[min(1180px,100%-2.5rem)] gap-5 lg:grid-cols-12">
            <div x-data x-reveal class="kartu-hidup rounded-card border border-line bg-surface p-7 sm:p-9 lg:col-span-7">
                <p class="text-xs font-bold tracking-[0.18em] text-accent-ink uppercase">Tentang aku</p>
                <p class="mt-4 text-[clamp(1.1rem,1.8vw,1.3rem)] leading-relaxed">{{ $a->bio ?: $a->nama.' adalah pengurus Senat Mahasiswa periode '.$sekarang->periode->nama.'.' }}</p>
            </div>

            @if ($a->fakta_unik)
                <div x-data x-reveal="80" class="relative overflow-hidden rounded-card bg-accent p-7 text-on-accent sm:p-9 lg:col-span-5">
                    <x-piksel :seed="'fakta'.$a->slug" :jumlah="6" warna="#0B0F0C" />
                    <x-ikon name="kilat" class="relative size-8" />
                    <p class="relative mt-4 text-xs font-bold tracking-[0.18em] uppercase opacity-70">Fun fact</p>
                    <p class="relative mt-2 font-display text-[clamp(1.4rem,2.4vw,1.9rem)] leading-tight font-extrabold tracking-[-0.02em]">{{ $a->fakta_unik }}</p>
                </div>
            @endif

            @if ($a->fokus)
                <div x-data x-reveal class="rounded-card border border-line bg-surface p-7 sm:p-9 lg:col-span-7">
                    <p class="text-xs font-bold tracking-[0.18em] text-accent-ink uppercase">Isu yang aku kawal</p>
                    <ul class="mt-5 flex flex-wrap gap-3">
                        @foreach ($a->fokus as $f)
                            <li class="rounded-2xl border border-line-strong bg-bg px-5 py-3 font-display text-xl font-extrabold tracking-[-0.02em] transition-[transform,border-color,background-color] duration-300 hover:-translate-y-1 hover:-rotate-1 hover:border-accent hover:bg-accent-soft">#{{ $f }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div x-data x-reveal="80" class="rounded-card border border-line bg-surface p-7 sm:p-9 lg:col-span-5">
                <p class="text-xs font-bold tracking-[0.18em] text-accent-ink uppercase">Jejak di SEMA</p>
                <ol class="relative mt-5 grid gap-5 border-l-2 border-line pl-6">
                    @foreach ($jejak as $j)
                        <li class="relative">
                            <span aria-hidden="true" class="absolute top-1.5 -left-[31px] size-3.5 rounded-full border-2 border-surface {{ $j->periode->is_aktif ? 'bg-accent ring-4 ring-accent/25' : 'bg-line-strong' }}"></span>
                            <p class="font-mono text-sm text-ink-muted">{{ $j->periode->nama }}</p>
                            <p class="font-semibold">{{ $j->jabatan->label() }}{{ $j->komisi ? ' · '.$j->komisi->namaDanBidang()[0] : '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ==========================================================
         SATU TIM (gulir horizontal)
         ========================================================== --}}
    @if ($tim->isNotEmpty())
        <section class="border-t border-line py-[clamp(3.5rem,8vw,6rem)]">
            <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
                <div class="mb-8 flex items-end justify-between gap-4">
                    <h2 class="text-[clamp(2rem,4.5vw,3.25rem)]">{{ \App\Support\Gaya::judul($komisiSekarang ? 'Satu tim di '.$komisiSekarang->namaDanBidang()[0] : 'Rekan *pimpinan*') }}</h2>
                </div>
                <ul class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-4 [scrollbar-width:thin]">
                    @foreach ($tim as $t)
                        <li class="w-56 shrink-0 snap-start sm:w-64">
                            <a href="{{ route('pengurus.tampil', $t->anggota->slug) }}" wire:navigate class="group block overflow-hidden rounded-3xl">
                                <x-potret :anggota="$t->anggota" class="aspect-[3/4] w-full">
                                    <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                                        <p class="text-[0.7rem] font-bold tracking-[0.14em] text-accent uppercase">{{ $t->jabatan->label() }}</p>
                                        <p class="mt-1 font-display text-lg leading-tight font-extrabold">{{ $t->anggota->nama }}</p>
                                    </div>
                                </x-potret>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Navigasi antarpanggung --}}
    @if ($sebelumnya && $berikutnya && $total > 1)
        <nav aria-label="Pengurus lain" class="border-t border-line">
            <div class="mx-auto grid w-[min(1180px,100%-2.5rem)] sm:grid-cols-2">
                @foreach ([['Sebelumnya', $sebelumnya, 'panah-kiri', 'justify-start text-left'], ['Berikutnya', $berikutnya, 'panah-kanan', 'justify-end text-right sm:border-l sm:border-line']] as [$label, $k, $ikon, $posisi])
                    <a href="{{ route('pengurus.tampil', $k->anggota->slug) }}" wire:navigate class="group flex items-center gap-4 py-8 no-underline {{ $posisi }} {{ $label === 'Berikutnya' ? 'flex-row-reverse sm:pl-8' : 'sm:pr-8' }}">
                        <span class="grid size-12 shrink-0 place-items-center rounded-full border border-line-strong text-ink transition-[transform,border-color] group-hover:border-accent {{ $label === 'Berikutnya' ? 'group-hover:translate-x-1' : 'group-hover:-translate-x-1' }}"><x-ikon :name="$ikon" /></span>
                        <span>
                            <span class="block text-sm text-ink-muted">{{ $label }}</span>
                            <span class="font-display text-xl font-extrabold tracking-[-0.02em] text-ink group-hover:text-accent-ink">{{ $k->anggota->nama }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </nav>
    @endif
</div>
