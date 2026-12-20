@php
    $ketua = $pimpinan->first(fn ($k) => $k->jabatan === \App\Enums\JabatanAnggota::Ketua)?->anggota;
@endphp

<div>
    {{-- ============================================================
         HERO POSTER (gaya referensi BEM UNS: foto duotone, judul raksasa,
         huruf serif miring bercampur grotesk, slogan di kanan)
         ============================================================ --}}
    <section class="relative isolate -mt-[5.25rem] flex min-h-[100svh] flex-col justify-end overflow-hidden pt-28 pb-10 text-white">
        {{-- Latar --}}
        <div aria-hidden="true" class="absolute inset-0 -z-10 bg-[#050E09]">
            @if ($periode?->foto_bersama_url)
                <img src="{{ $periode->foto_bersama_url }}" alt="{{ $periode->foto_bersama_caption ?? 'Foto bersama pengurus Senat Mahasiswa' }}" class="duotone size-full object-cover opacity-70" fetchpriority="high" decoding="async">
            @else
                {{-- Pengganti foto: mozaik inisial seluruh pengurus, diperbesar & diburamkan --}}
                <div class="absolute inset-0 grid grid-cols-6 gap-3 p-6 opacity-[.22] blur-[1px] sm:grid-cols-9 lg:grid-cols-11">
                    @foreach ($pengurus->concat($pengurus)->take(44) as $k)
                        <div class="grid aspect-square place-items-center rounded-2xl bg-white/10 font-display text-2xl font-black text-white/70 sm:text-3xl">{{ $k->anggota->inisial }}</div>
                    @endforeach
                </div>
            @endif
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_70%_20%,rgb(94_224_143/.28),transparent_55%)]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#050E09] via-[#050E09]/70 to-[#0F5132]/40"></div>
            <x-piksel seed="hero" :jumlah="14" warna="#F5C542" class="opacity-70" />
        </div>

        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <p x-data x-reveal class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-3 py-1 text-xs font-bold tracking-[0.2em] uppercase backdrop-blur">
                    <span class="size-1.5 rounded-full bg-[#F5C542]"></span>{{ config('sema.nama_pendek') }} @if ($periode) · {{ $periode->nama }} @endif
                </p>
                <ul x-data x-reveal="200" class="hidden gap-1 text-right text-sm tracking-[0.12em] uppercase md:grid" aria-label="Slogan">
                    <li><strong class="serif-aksen text-base tracking-normal text-[#F5C542] normal-case">Suarakan</strong> aspirasimu</li>
                    <li><strong class="serif-aksen text-base tracking-normal text-[#F5C542] normal-case">Kawal</strong> kebijakan kampus</li>
                    <li><strong class="serif-aksen text-base tracking-normal text-[#F5C542] normal-case">Buktikan</strong> lewat dokumen terbuka</li>
                </ul>
            </div>

            <h1 class="mt-6 leading-[.82] text-white">
                <span x-data x-reveal="60" class="block text-[clamp(2.6rem,8vw,6.5rem)] font-light tracking-[-0.04em]">Senat <em class="font-medium text-[#F5C542]">M</em>ahasiswa</span>
                <span x-data x-reveal="140" class="block text-[clamp(3.8rem,13.5vw,12.5rem)] font-black tracking-[-0.06em] uppercase">Su<em class="normal-case font-semibold text-[#F5C542]">a</em>ra <span class="teks-garis [--warna-garis:#fff]">Kita</span></span>
            </h1>

            <div class="mt-8 grid gap-8 border-t border-white/15 pt-8 lg:grid-cols-[1fr_auto] lg:items-end">
                <p x-data x-reveal="220" class="max-w-[56ch] text-[clamp(1.05rem,1.8vw,1.25rem)] text-white/80">
                    Lembaga legislatif mahasiswa yang menampung aspirasimu, menyusun aturan kampus,
                    dan mengawasi pemerintahan mahasiswa. @if ($periode?->tema) Periode ini: <span class="serif-aksen text-white">“{{ $periode->tema }}”</span> @endif
                </p>
                <div x-data x-reveal="280" class="flex flex-wrap gap-3">
                    <x-button variant="accent" size="lg" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim Aspirasi</x-button>
                    <a href="#layanan" class="kilau inline-flex min-h-14 items-center gap-2 rounded-full border border-white/30 px-7 font-semibold text-white no-underline backdrop-blur hover:border-white">
                        Jelajahi <x-ikon name="chevron-bawah" class="size-5" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik (lazy) --}}
    <section class="relative z-10 -mt-1 bg-bg pt-10">
        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <livewire:beranda.statistik :periode-id="$periode?->id" />
        </div>
    </section>

    {{-- ============================================================
         LAYANAN CEPAT: panel akordeon yang melebar saat hover
         ============================================================ --}}
    <x-section id="layanan" bab="Akses Cepat" judul="Mau ngapain hari ini?" :border="false">
        @php
            $layanan = [
                ['Kirim Aspirasi', 'Sampaikan keresahan secara anonim, dapat kode tiket untuk dipantau.', '/aspirasi', 'megafon', 'bg-accent text-on-accent', '01'],
                ['Lacak Tiket', 'Lihat aspirasimu sudah sampai mana: diterima, dikaji, dikawal, selesai.', '/aspirasi/lacak', 'tiket', 'bg-primary text-on-primary', '02'],
                ['Produk Hukum', 'Baca dan unduh peraturan, keputusan, dan ketetapan SEMA.', '/regulasi', 'timbangan', 'bg-surface-2 text-ink', '03'],
                ['Kalender Sidang', 'Jadwal sidang & rapat yang terbuka untuk disaksikan.', '/sidang', 'kalender', 'bg-surface-2 text-ink', '04'],
            ];
        @endphp
        <div class="akordeon md:h-[22rem]">
            @foreach ($layanan as $i => [$judul, $ket, $url, $ikon, $warna, $no])
                <a href="{{ url($url) }}" wire:navigate x-data x-reveal="{{ $i * 80 }}"
                   class="group relative flex min-h-44 flex-col justify-between overflow-hidden rounded-card border border-line p-6 no-underline {{ $warna }}">
                    <x-piksel :seed="'l'.$i" :jumlah="6" area="penuh" class="opacity-60" />
                    <div class="relative flex items-start justify-between">
                        <span class="font-mono text-sm opacity-70">{{ $no }}</span>
                        <span class="grid size-12 place-items-center rounded-full border border-current/20 transition-transform duration-500 group-hover:rotate-[-45deg]">
                            <x-ikon name="panah-kanan" class="size-5" />
                        </span>
                    </div>
                    <div class="relative">
                        <x-ikon :name="$ikon" class="mb-4 size-8 opacity-90" />
                        <p class="font-display text-[clamp(1.6rem,2.6vw,2.4rem)] leading-none font-black tracking-[-0.04em]">{{ \App\Support\Gaya::judul($judul) }}</p>
                        <p class="tampil-saat-lebar mt-3 max-w-[32ch] text-[0.95rem] opacity-85">{{ $ket }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </x-section>

    {{-- ============================================================
         KENALI PENGURUS
         ============================================================ --}}
    <x-section id="pengurus" bab="Kenali Pengurus" judul="Orang-orang di balik *palu sidang*" :piksel="true"
               :deskripsi="$periode ? 'Mahasiswa dari berbagai fakultas yang dipercaya mewakili suaramu pada periode '.$periode->nama.'.' : null"
               class="border-t border-line bg-surface">
        <x-slot:aksi>
            <x-button variant="ghost" :href="url('/struktur')">Struktur lengkap →</x-button>
        </x-slot:aksi>

        @if ($pimpinan->isEmpty())
            <x-empty-state judul="Data pengurus belum tersedia">Susunan pengurus akan tampil setelah periode baru ditetapkan.</x-empty-state>
        @else
            {{-- Sambutan ketua + foto besar --}}
            @if ($ketua)
                <div class="grid gap-5 lg:grid-cols-12">
                    <a href="{{ route('pengurus.tampil', $ketua->slug) }}" wire:navigate x-data x-reveal class="group relative block overflow-hidden rounded-[2rem] lg:col-span-5">
                        <x-potret :anggota="$ketua" class="aspect-[4/5] h-full w-full">
                            <div class="absolute inset-x-0 bottom-0 p-6 text-white sm:p-8">
                                <span class="rounded-full bg-accent px-3 py-1 text-xs font-bold text-on-accent">Ketua Senat Mahasiswa</span>
                                <p class="mt-3 font-display text-[clamp(1.8rem,3.4vw,2.8rem)] leading-none font-black tracking-[-0.04em]">{{ $ketua->nama }}</p>
                                <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-accent">Lihat panggung <x-ikon name="panah-kanan" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                            </div>
                        </x-potret>
                    </a>
                    @if ($periode?->sambutan_ketua)
                        <figure x-data x-reveal="100" class="relative flex flex-col overflow-hidden rounded-[2rem] border border-line bg-surface p-7 sm:p-10 lg:col-span-7">
                            <x-piksel seed="sambutan" :jumlah="8" />
                            <span class="relative font-serif text-8xl leading-none text-accent" aria-hidden="true">“</span>
                            <blockquote class="relative -mt-6 grid gap-5 text-[clamp(1.1rem,1.7vw,1.3rem)] leading-relaxed">
                                @foreach (preg_split('/\n\s*\n/', trim($periode->sambutan_ketua)) as $paragraf)
                                    <p>{{ $paragraf }}</p>
                                @endforeach
                            </blockquote>
                            <figcaption class="relative mt-auto pt-8">
                                <p class="font-serif text-2xl italic">{{ $ketua->namaPanggilan() }}</p>
                                <p class="text-sm text-ink-muted">Ketua Senat Mahasiswa · {{ $periode->nama }}</p>
                            </figcaption>
                        </figure>
                    @endif
                </div>
            @endif

            {{-- Pimpinan: potret besar --}}
            <ul class="mt-5 grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-5">
                @foreach ($pimpinan as $k)
                    <li x-data x-reveal="{{ $loop->index * 70 }}">
                        <a href="{{ route('pengurus.tampil', $k->anggota->slug) }}" wire:navigate class="group block overflow-hidden rounded-3xl">
                            <x-potret :anggota="$k->anggota" class="aspect-[3/4] w-full">
                                <div class="absolute inset-x-0 bottom-0 p-4 text-white sm:p-5">
                                    <p class="text-[0.7rem] font-bold tracking-[0.14em] text-accent uppercase">{{ $k->jabatan->label() }}</p>
                                    <p class="mt-1 font-display text-[clamp(1.05rem,1.8vw,1.4rem)] leading-tight font-extrabold tracking-[-0.02em]">{{ $k->anggota->nama }}</p>
                                    <p class="text-xs text-white/70">{{ $k->anggota->fakultas?->singkatan }}{{ $k->anggota->prodi ? ' · '.$k->anggota->prodi : '' }}</p>
                                    @if ($k->anggota->kutipan)
                                        <p class="max-h-0 overflow-hidden font-serif text-sm italic text-white/85 opacity-0 transition-all duration-500 group-hover:mt-2 group-hover:max-h-24 group-hover:opacity-100">“{{ $k->anggota->kutipan }}”</p>
                                    @endif
                                </div>
                            </x-potret>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Semua pengurus: pita gulir horizontal --}}
            <div class="mt-14">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <h3 x-data x-reveal class="text-[clamp(1.6rem,3vw,2.25rem)]">{{ \App\Support\Gaya::judul('Kenalan sama *semua* pengurus') }}</h3>
                    <span class="hidden text-sm text-ink-muted sm:block">Geser →</span>
                </div>
                <ul class="-mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto px-5 pb-4 [scrollbar-width:thin]">
                    @foreach ($pengurus->reject(fn ($k) => in_array($k->jabatan, \App\Enums\JabatanAnggota::pimpinan(), true)) as $k)
                        <li class="w-44 shrink-0 snap-start sm:w-52">
                            <a href="{{ route('pengurus.tampil', $k->anggota->slug) }}" wire:navigate class="group block overflow-hidden rounded-3xl">
                                <x-potret :anggota="$k->anggota" class="aspect-[3/4] w-full">
                                    <div class="absolute inset-x-0 bottom-0 p-3.5 text-white">
                                        <p class="text-[0.65rem] font-bold tracking-[0.12em] text-accent uppercase">{{ $k->jabatan->label() }}</p>
                                        <p class="mt-0.5 font-display text-base leading-tight font-extrabold">{{ $k->anggota->nama }}</p>
                                    </div>
                                </x-potret>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Komisi --}}
            <h3 x-data x-reveal class="mt-14 mb-5 text-[clamp(1.6rem,3vw,2.25rem)]">{{ \App\Support\Gaya::judul('Tiga komisi, tiga *fokus* kerja') }}</h3>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($komisi as $kom)
                    @php
                        $ketuaKomisi = $kom->keanggotaan->first()?->anggota;
                        [$namaKomisi, $bidang] = array_pad(preg_split('/\s*\(|\)\s*$/', $kom->nama, -1, PREG_SPLIT_NO_EMPTY), 2, null);
                    @endphp
                    <x-card :href="url('/komisi/'.$kom->slug)" x-data x-reveal="{{ $loop->index * 80 }}" class="flex flex-col">
                        <div class="flex items-baseline justify-between gap-3">
                            <span class="font-display text-5xl font-semibold leading-none text-primary">{{ $kom->singkatan }}</span>
                            <span class="text-sm text-ink-muted">{{ $kom->jumlah_anggota }} anggota</span>
                        </div>
                        <p class="mt-4 font-bold">{{ $bidang ?? $namaKomisi }}</p>
                        <p class="mt-2 text-[0.95rem] leading-relaxed text-ink-muted">{{ $kom->deskripsi }}</p>

                        @if ($ketuaKomisi)
                            <div class="mt-auto pt-5">
                                <div class="flex items-center gap-3 border-t border-line pt-4">
                                    <x-avatar :anggota="$ketuaKomisi" class="size-14 text-base" rounded="rounded-2xl" />
                                    <div class="leading-tight">
                                        <p class="text-sm font-semibold">{{ $ketuaKomisi->nama }}</p>
                                        <p class="text-xs text-ink-muted">Ketua {{ $namaKomisi }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </x-card>
                @endforeach
            </div>
        @endif
    </x-section>

    {{-- ============================================================
         ASPIRASI YANG DITINDAKLANJUTI
         ============================================================ --}}
    <x-section id="aspirasi" bab="Suara yang Dikawal" judul="Bukan cuma *ditampung*"
               deskripsi="Bukan sekadar ditampung. Ini beberapa aspirasi mahasiswa yang sudah sampai ke meja pengambil keputusan.">
        <x-slot:aksi>
            <x-button variant="ghost" :href="url('/aspirasi/ditindaklanjuti')">Semua aspirasi →</x-button>
        </x-slot:aksi>

        @if ($aspirasi->isEmpty())
            <x-empty-state judul="Belum ada aspirasi yang dipublikasikan">Aspirasi yang sudah ditindaklanjuti akan tampil di sini.</x-empty-state>
        @else
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($aspirasi as $a)
                    <x-card :href="url('/aspirasi/ditindaklanjuti/'.$a->public_id)" x-data x-reveal="{{ $loop->index * 80 }}" class="flex flex-col">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$a->status" />
                            <x-badge variant="outline" :dot="false">{{ $a->kategori->nama }}</x-badge>
                        </div>
                        <h3 class="mt-4 font-sans text-[1.1rem] font-bold leading-snug tracking-normal">{{ $a->judul }}</h3>
                        <p class="mt-2 line-clamp-4 text-[0.95rem] leading-relaxed text-ink-muted">{{ $a->ringkasan_publik }}</p>
                        <p class="mt-auto pt-5 text-sm text-ink-muted">
                            {{ $a->komisi?->singkatan ? 'Komisi '.$a->komisi->singkatan.' · ' : '' }}{{ $a->fakultas?->singkatan ? $a->fakultas->singkatan.' · ' : '' }}diperbarui {{ $a->status_changed_at?->diffForHumans() }}
                        </p>
                    </x-card>
                @endforeach
            </div>
        @endif
    </x-section>

    {{-- ============================================================
         REGULASI TERBARU + AGENDA SIDANG
         ============================================================ --}}
    <x-section id="produk-hukum" bab="Produk Hukum & Agenda" judul="Aturan *terbaru* & jadwal sidang" :piksel="true"
               deskripsi="Setiap produk hukum bisa dibaca dan diunduh. Sidang SEMA terbuka untuk disaksikan mahasiswa.">
        <div class="grid gap-5 lg:grid-cols-12">
            <x-card x-data x-reveal class="lg:col-span-7">
                <div class="flex items-center justify-between gap-3">
                    <x-badge variant="gold" :dot="false">Regulasi terbaru</x-badge>
                    <a href="{{ url('/regulasi') }}" wire:navigate class="text-sm font-semibold text-primary">Arsip lengkap →</a>
                </div>

                @if ($regulasi->isEmpty())
                    <x-empty-state judul="Belum ada regulasi yang dipublikasikan" class="mt-5" />
                @else
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($regulasi as $r)
                            <li class="flex flex-col gap-2 py-4 first:pt-2 last:pb-0 sm:flex-row sm:items-start sm:justify-between sm:gap-4">
                                <div class="min-w-0">
                                    <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="font-semibold leading-snug text-ink hover:text-primary hover:underline">{{ $r->judul }}</a>
                                    <p class="mt-1 text-sm text-ink-muted">
                                        <span class="font-mono text-[0.8rem]">{{ $r->nomor ?? 'Belum bernomor' }}</span>
                                        @if ($r->komisi) · Komisi {{ $r->komisi->singkatan }}@endif
                                    </p>
                                </div>
                                <x-status-badge :status="$r->status" class="self-start" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>

            <x-card x-data x-reveal="100" class="lg:col-span-5">
                <div class="flex items-center justify-between gap-3">
                    <x-badge variant="info" :dot="false">Agenda sidang</x-badge>
                    <a href="{{ url('/sidang') }}" wire:navigate class="text-sm font-semibold text-primary">Semua agenda →</a>
                </div>

                @if ($agenda->isEmpty())
                    <x-empty-state judul="Belum ada agenda terdekat" class="mt-5">Jadwal sidang berikutnya akan diumumkan di sini.</x-empty-state>
                @else
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($agenda as $s)
                            <li class="flex gap-4 py-4 first:pt-2 last:pb-0">
                                <div class="w-14 shrink-0 rounded-xl bg-accent-soft py-1.5 text-center leading-tight text-accent-ink">
                                    <span class="block font-display text-2xl font-semibold">{{ $s->mulai_at->format('d') }}</span>
                                    <span class="block text-[0.7rem] font-bold uppercase">{{ $s->mulai_at->translatedFormat('M') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ url('/sidang/'.$s->slug) }}" wire:navigate class="font-semibold leading-snug text-ink hover:text-primary hover:underline">{{ $s->judul }}</a>
                                    <p class="mt-1 text-sm text-ink-muted">
                                        {{ $s->mulai_at->translatedFormat('l') }}, {{ $s->mulai_at->format('H.i T') }} · {{ $s->lokasi }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-card>
        </div>
    </x-section>

    {{-- ============================================================
         CTA ASPIRASI
         ============================================================ --}}
    <section class="py-[clamp(4rem,9vw,7rem)]">
        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <div x-data x-reveal class="group piksel-hidup relative isolate overflow-hidden rounded-[clamp(1.5rem,3vw,2.5rem)] bg-[#0F5132] px-7 py-14 text-white sm:px-14 sm:py-20">
                <x-piksel seed="cta" :jumlah="16" warna="#F5C542" />
                <div aria-hidden="true" class="absolute -right-24 -bottom-24 -z-10 size-96 rounded-full bg-[radial-gradient(circle,rgb(245_197_66/.35),transparent_65%)] transition-transform duration-700 group-hover:scale-125"></div>
                <div class="relative max-w-3xl">
                    <h2 class="text-[clamp(2.6rem,7vw,5.5rem)] leading-[.9] text-white">Punya <em class="text-[#F5C542]">keresahan</em> di kampus?</h2>
                    <p class="mt-6 max-w-[52ch] text-[1.15rem] text-white/85">
                        Sampaikan secara anonim. Kamu dapat kode tiket untuk memantau prosesnya,
                        dari diterima sampai selesai ditindaklanjuti.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-3">
                        <x-button variant="accent" size="lg" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim Aspirasi</x-button>
                        <a href="{{ url('/aspirasi/lacak') }}" wire:navigate
                           class="kilau inline-flex min-h-14 items-center gap-2 rounded-full border border-white/40 px-7 font-semibold text-white no-underline hover:border-white">
                            <x-ikon name="tiket" /> Lacak Tiket
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
