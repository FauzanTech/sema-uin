@php
    $ketua = $pimpinan->first(fn ($k) => $k->jabatan === \App\Enums\JabatanAnggota::Ketua)?->anggota;
@endphp

<div>
    {{-- ============================================================
         HERO: judul & ajakan di atas, foto bersama utuh di bawah
         ============================================================ --}}
    <section class="relative isolate -mt-[5.25rem] overflow-hidden bg-[#232842] pt-32 text-white sm:pt-36">
        <div aria-hidden="true" class="kisi -z-10 [--kisi:rgb(151_166_227/.2)]"></div>
        <x-piksel seed="hero" :jumlah="12" warna="#97A6E3" class="-z-10" />

        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <p x-data x-reveal class="text-[0.95rem] font-semibold text-[#CED7FF]">Senat Mahasiswa {{ config('sema.fakultas') }}, {{ config('sema.kampus') }}</p>

            <div class="mt-5 grid gap-8 lg:grid-cols-[1.6fr_1fr] lg:items-end">
                <h1 x-data x-reveal="60" class="text-[clamp(2.5rem,6.6vw,5.4rem)] leading-[.98] text-white">Mewujudkan <em class="text-[#F6C94A]">aspirasi</em>, bergerak untuk <em class="text-[#F6C94A]">perubahan</em></h1>
                <div x-data x-reveal="140" class="grid gap-6 lg:pb-3">
                    <p class="text-[1.1rem] leading-relaxed text-[#E3E8FF]">Sampaikan keluhanmu, tulis gagasanmu, dan baca aturan yang berlaku di kampusmu. Semuanya di satu tempat.</p>
                    <div class="flex flex-wrap gap-3">
                        <x-button variant="accent" size="lg" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim Aspirasi</x-button>
                        <a href="{{ url('/opini/kirim') }}" wire:navigate class="tombol-cetak inline-flex min-h-14 items-center gap-2 rounded-full border border-white/45 px-7 font-semibold text-white no-underline transition-[transform,box-shadow,border-color] duration-300 hover:-translate-y-0.5 hover:border-white motion-reduce:hover:translate-y-0"><x-ikon name="pena" /> Kirim Opini</a>
                    </div>
                </div>
            </div>
        </div>

        @if ($periode?->foto_bersama_url)
            <figure x-data x-reveal="200" class="mx-auto mt-12 w-[min(1320px,100%-1.5rem)] overflow-hidden rounded-t-[clamp(1.5rem,3vw,2.5rem)]">
                <img src="{{ $periode->foto_bersama_url }}" alt="{{ $periode->foto_bersama_caption ?? 'Foto bersama pengurus Senat Mahasiswa' }}"
                     class="aspect-[4/3] w-full object-cover object-[50%_35%] sm:aspect-[16/8] lg:aspect-[21/9]" fetchpriority="high" decoding="async">
            </figure>
        @else
            <img src="{{ asset('images/gedung-fsh.webp') }}" alt="Gedung Fakultas Syariah dan Hukum" class="mx-auto mt-12 aspect-[21/9] w-[min(1320px,100%-1.5rem)] rounded-t-[clamp(1.5rem,3vw,2.5rem)] object-cover" decoding="async">
        @endif
    </section>

    {{-- Statistik (lazy) --}}
    <section class="pt-10">
        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <livewire:beranda.statistik :periode-id="$periode?->id" />
        </div>
    </section>

    {{-- ============================================================
         PROGRAM: aspirasi & opini
         ============================================================ --}}
    <x-section id="layanan" bab="Program Kami" judul="Mau *bersuara* lewat mana?" :border="false">
        <div class="grid gap-5 lg:grid-cols-2">
            <x-kartu-program judul="Aspirasi" gambar="ilustrasi-aspirasi.webp" :utama="['Kirim Aspirasi', '/aspirasi']" :kedua="['Lacak tiket', '/aspirasi/lacak']">
                Ada masalah yang perlu diselesaikan? Sampaikan saran, kritik, atau keluhan. Boleh anonim, dan bisa kamu lacak.
            </x-kartu-program>
            <x-kartu-program judul="Opini" gambar="ilustrasi-opini.webp" :gelap="true" :utama="['Kirim Opini', '/opini/kirim']" :kedua="['Baca opini', '/opini']">
                Punya pandangan tentang isu hukum, sosial, keagamaan, atau kampus? Tulis, dan kami terbitkan atas namamu.
            </x-kartu-program>
        </div>
    </x-section>

    {{-- ============================================================
         BERITA
         ============================================================ --}}
    @if ($berita->isNotEmpty())
        <x-section id="berita" bab="Berita" judul="Kabar *terbaru* dari kampus" class="border-t border-line bg-surface">
            <x-slot:aksi><x-button variant="secondary" :href="url('/berita')">Semua berita <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>
            <x-berita-card :berita="$berita->first()" :besar="true" class="!bg-bg" x-data x-reveal />
            <div class="mt-5 grid gap-5 md:grid-cols-3">
                @foreach ($berita->skip(1) as $b)<x-berita-card :berita="$b" class="!bg-bg" x-data x-reveal="{{ $loop->index * 80 }}" />@endforeach
            </div>
        </x-section>
    @endif

    {{-- ============================================================
         RUBRIK OPINI
         ============================================================ --}}
    @if ($opini->isNotEmpty())
        <x-section id="opini" bab="Rubrik Opini" judul="Ditulis oleh *mahasiswa*">
            <x-slot:aksi><x-button variant="secondary" :href="url('/opini')">Semua opini <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>
            <div class="grid gap-5 md:grid-cols-3">
                @foreach ($opini as $o)<x-opini-card :opini="$o" x-data x-reveal="{{ $loop->index * 80 }}" />@endforeach
            </div>
        </x-section>
    @endif

    {{-- ============================================================
         LAW & TRACK (+ agenda sidang bila ada)
         ============================================================ --}}
    <x-section id="law-track" bab="Law & Track" judul="Aturan yang *berlaku* di kampusmu" class="bg-surface"
               deskripsi="Undang-undang, keputusan rektor dan dekan, surat edaran, sampai pedoman akademik. Baca atau unduh langsung.">
        <x-slot:aksi><x-button variant="secondary" :href="url('/regulasi')">Semua dokumen <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>
        <div @class(['grid gap-5', 'lg:grid-cols-[1.5fr_1fr] lg:items-start' => $agenda->isNotEmpty()])>
            @if ($regulasi->isEmpty())
                <x-empty-state judul="Belum ada dokumen yang dipublikasikan" />
            @else
                <ul class="divide-y divide-line overflow-hidden rounded-card border border-line bg-bg">
                    @foreach ($regulasi as $r)
                        <li class="group relative flex items-center gap-4 p-5 transition-colors hover:bg-surface-2">
                            <span class="hidden size-12 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary sm:grid"><x-ikon name="dokumen" class="size-6" /></span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="leading-snug font-semibold text-ink no-underline after:absolute after:inset-0 group-hover:text-primary">{{ $r->judul }}</a>
                                <p class="mt-1 text-sm text-ink-muted">{{ collect([$r->jenis->label(), $r->penerbit, $r->tahun])->filter()->join(' · ') }}</p>
                            </div>
                            <x-ikon name="chevron-kanan" class="text-ink-muted transition-transform group-hover:translate-x-1" />
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($agenda->isNotEmpty())
                <div>
                    <h3 class="mb-4 font-sans text-lg font-bold tracking-normal">Agenda sidang</h3>
                    <div class="grid gap-3">
                        @foreach ($agenda as $s)
                            <a href="{{ url('/sidang/'.$s->slug) }}" wire:navigate class="flex gap-4 rounded-2xl border border-line bg-bg p-4 text-ink no-underline hover:border-line-strong">
                                <span class="w-14 shrink-0 rounded-xl bg-accent-soft py-1.5 text-center leading-tight text-accent-ink"><span class="block font-display text-2xl font-bold">{{ $s->mulai_at->format('d') }}</span><span class="block text-[0.7rem] font-bold uppercase">{{ $s->mulai_at->translatedFormat('M') }}</span></span>
                                <span class="min-w-0"><span class="block leading-snug font-semibold">{{ $s->judul }}</span><span class="mt-1 block text-sm text-ink-muted">{{ $s->mulai_at->format('H.i T') }} · {{ $s->lokasi }}</span></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </x-section>

    {{-- ============================================================
         BANK ASPIRASI
         ============================================================ --}}
    <x-section id="aspirasi" bab="Bank Aspirasi" judul="Bukan cuma *ditampung*"
               deskripsi="Aspirasi mahasiswa yang sudah kami bawa ke pimpinan, lengkap dengan tanggapannya.">
        <x-slot:aksi>
            <x-button variant="secondary" :href="url('/aspirasi/ditindaklanjuti')">Semua aspirasi <x-ikon name="panah-kanan" /></x-button>
        </x-slot:aksi>

        @if ($aspirasi->isEmpty())
            <x-empty-state judul="Belum ada aspirasi yang dipublikasikan">Aspirasi yang sudah ditindaklanjuti akan tampil di sini.</x-empty-state>
        @else
            <div @class(['grid gap-5 sm:grid-cols-2', 'lg:grid-cols-3' => $aspirasi->count() > 2])>
                @foreach ($aspirasi as $a)
                    <x-aspirasi-card :aspirasi="$a" x-data x-reveal="{{ $loop->index * 80 }}" />
                @endforeach
            </div>
        @endif
    </x-section>

    {{-- ============================================================
         PENGURUS & KOMISI
         ============================================================ --}}
    <x-section id="pengurus" bab="Pengurus" judul="Mereka yang *mewakilimu*" class="border-t border-line bg-surface"
               :deskripsi="$periode ? 'Pimpinan dan komisi periode '.$periode->nama.($periode->tema ? ', “'.$periode->tema.'”.' : '.') : null">
        <x-slot:aksi><x-button variant="secondary" :href="url('/struktur')">Semua pengurus <x-ikon name="panah-kanan" /></x-button></x-slot:aksi>

        @if ($pimpinan->isEmpty())
            <x-empty-state judul="Data pengurus belum tersedia">Susunan pengurus akan tampil setelah periode baru ditetapkan.</x-empty-state>
        @else
            @if ($ketua && $periode?->sambutan_ketua)
                <figure x-data x-reveal class="mb-8 rounded-card border border-line bg-bg p-7 sm:p-10">
                    <blockquote class="grid max-w-[70ch] gap-4 text-[1.1rem] leading-relaxed">
                        @foreach (preg_split('/\n\s*\n/', trim($periode->sambutan_ketua)) as $paragraf)<p>{{ $paragraf }}</p>@endforeach
                    </blockquote>
                    <figcaption class="mt-6 text-ink-muted"><span class="font-bold text-ink">{{ $ketua->nama }}</span>, Ketua Umum</figcaption>
                </figure>
            @endif

            <ul class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                @foreach ($pimpinan as $k)
                    <li x-data x-reveal="{{ $loop->index * 50 }}"><x-kartu-pengurus :keanggotaan="$k" class="h-full !bg-bg" /></li>
                @endforeach
            </ul>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($komisi as $kom)
                    <x-kartu-komisi :komisi="$kom" :ketua="$kom->keanggotaan->first()?->anggota" :jumlah="$kom->jumlah_anggota" class="!bg-bg" x-data x-reveal="{{ $loop->index * 70 }}" />
                @endforeach
            </div>
        @endif
    </x-section>

    {{-- ============================================================
         IKUTI KAMI
         ============================================================ --}}
    <section class="py-[clamp(4rem,9vw,7rem)]">
        <div class="mx-auto w-[min(1180px,100%-2.5rem)]">
            <div x-data x-reveal class="relative isolate grid gap-10 overflow-hidden rounded-[clamp(1.5rem,3vw,2.5rem)] bg-panel p-7 text-white sm:p-14 lg:grid-cols-[1.3fr_1fr] lg:items-center">
                <x-piksel seed="cta" :jumlah="12" warna="#97A6E3" class="-z-10" />
                <div>
                    <h2 class="text-[clamp(2.2rem,5.5vw,4rem)] text-white">Kabar kampus, langsung ke <em class="text-accent">ponselmu</em></h2>
                    <p class="mt-5 max-w-[48ch] text-[1.1rem] leading-relaxed">Pengumuman, kegiatan, dan opini baru kami bagikan di saluran WhatsApp dan media sosial.</p>
                    @if (config('sema.kontak.saluran_whatsapp'))
                        <div class="mt-8"><x-button variant="accent" size="lg" :navigate="false" :href="config('sema.kontak.saluran_whatsapp')" target="_blank" rel="noopener"><x-ikon name="whatsapp" /> Ikuti saluran WhatsApp</x-button></div>
                    @endif
                </div>
                <ul class="grid gap-3">
                    @foreach (config('sema.sosial') as $nama => $url)
                        <li><a href="{{ $url }}" target="_blank" rel="noopener" class="flex min-h-14 items-center gap-4 rounded-2xl bg-white/10 px-5 font-semibold text-white no-underline transition-colors hover:bg-white/20"><x-ikon :name="strtolower($nama)" /> {{ $nama }} <x-ikon name="eksternal" class="ml-auto size-4" /></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>
</div>
