@php
    $ketua = $pimpinan->first(fn ($k) => $k->jabatan === \App\Enums\JabatanAnggota::Ketua)?->anggota;
@endphp

<div>
    {{-- ============================================================
         HERO + FOTO BERSAMA
         ============================================================ --}}
    <section class="pt-[clamp(3rem,8vw,5.5rem)] pb-[clamp(3rem,6vw,4.5rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <div class="grid items-end gap-8 lg:grid-cols-[1.25fr_0.75fr]">
                <div>
                    <p x-data x-reveal
                       class="flex items-center gap-3 font-display italic text-accent-ink after:h-px after:w-12 after:bg-accent">
                        Senat Mahasiswa UIN @if ($periode)· {{ $periode->nama }}@endif
                    </p>

                    <h1 x-data x-reveal="60" class="mt-4 max-w-[15ch] text-[clamp(2.6rem,7vw,5rem)]">
                        Suara mahasiswa, <em class="font-medium text-primary">tercatat</em> dan terbuka.
                    </h1>

                    <p x-data x-reveal="120" class="mt-6 max-w-[54ch] text-[clamp(1.1rem,2vw,1.3rem)] text-ink-muted">
                        Lembaga legislatif mahasiswa yang menampung aspirasimu, menyusun aturan kampus,
                        dan mengawasi jalannya pemerintahan mahasiswa. Semua dokumen kami terbuka untuk dibaca.
                    </p>

                    <div x-data x-reveal="180" class="mt-8 flex flex-wrap gap-3">
                        <x-button variant="primary" :href="url('/aspirasi')">Kirim Aspirasi</x-button>
                        <x-button variant="secondary" href="#pengurus" :navigate="false">Kenali Pengurus</x-button>
                    </div>
                </div>

                @if ($periode?->tema)
                    <div x-data x-reveal="240" class="border-t-2 border-ink pt-4 lg:mb-2">
                        <p class="text-sm font-semibold text-ink-muted">Tema kepengurusan {{ $periode->nama }}</p>
                        <p class="mt-1 font-display text-2xl font-medium italic leading-snug">“{{ $periode->tema }}”</p>
                    </div>
                @endif
            </div>

            {{-- Foto bersama --}}
            <figure x-data x-reveal="120" class="mt-12">
                <div class="relative overflow-hidden rounded-[clamp(1.25rem,3vw,2rem)] border border-line bg-primary aspect-[4/3] sm:aspect-[16/9] lg:aspect-[16/7]">
                    @if ($periode?->foto_bersama_url)
                        <img src="{{ $periode->foto_bersama_url }}"
                             alt="{{ $periode->foto_bersama_caption ?? 'Foto bersama pengurus Senat Mahasiswa' }}"
                             class="size-full object-cover"
                             fetchpriority="high" decoding="async">
                    @else
                        {{-- Pengganti sementara: mozaik inisial seluruh pengurus --}}
                        <div class="absolute inset-0 grid place-content-center gap-6 p-6 text-center text-on-primary">
                            <ul class="mx-auto flex max-w-3xl flex-wrap justify-center gap-2 sm:gap-3" aria-hidden="true">
                                @foreach ($pengurus as $k)
                                    <li class="grid size-10 place-items-center rounded-full border border-white/25 bg-white/10 font-display text-sm font-semibold sm:size-14 sm:text-lg
                                               {{ $loop->index < 4 ? 'ring-2 ring-accent ring-offset-2 ring-offset-primary' : '' }}">
                                        {{ $k->anggota->inisial }}
                                    </li>
                                @endforeach
                            </ul>
                            <p class="text-sm opacity-90 sm:text-base">Foto bersama pengurus periode {{ $periode?->nama }} segera hadir.</p>
                        </div>
                    @endif
                </div>

                <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-2 text-sm text-ink-muted">
                    <span>{{ $periode?->foto_bersama_caption ?? 'Pengurus Senat Mahasiswa UIN.' }}</span>
                    @if ($pengurus->isNotEmpty())
                        <span>{{ $pengurus->count() }} pengurus · {{ $jumlahFakultas }} fakultas</span>
                    @endif
                </figcaption>
            </figure>

            {{-- Statistik (lazy) --}}
            <div class="mt-10">
                <livewire:beranda.statistik :periode-id="$periode?->id" />
            </div>
        </div>
    </section>

    {{-- ============================================================
         KENALI PENGURUS
         ============================================================ --}}
    <x-section id="pengurus" bab="Kenali Pengurus" judul="Orang-orang di balik palu sidang"
               :deskripsi="$periode ? 'Mahasiswa dari berbagai fakultas yang dipercaya mewakili suaramu pada periode '.$periode->nama.'.' : null"
               class="border-t border-line bg-surface">
        <x-slot:aksi>
            <x-button variant="ghost" :href="url('/struktur')">Struktur lengkap →</x-button>
        </x-slot:aksi>

        @if ($pimpinan->isEmpty())
            <x-empty-state judul="Data pengurus belum tersedia">Susunan pengurus akan tampil setelah periode baru ditetapkan.</x-empty-state>
        @else
            <div class="grid gap-5 lg:grid-cols-12">
                {{-- Sambutan ketua --}}
                @if ($periode?->sambutan_ketua && $ketua)
                    <figure x-data x-reveal class="flex flex-col rounded-card bg-primary p-7 text-on-primary sm:p-9 lg:col-span-5">
                        <span class="font-display text-7xl leading-none text-accent" aria-hidden="true">“</span>
                        <blockquote class="-mt-4 grid gap-4 text-[1.05rem] leading-relaxed">
                            @foreach (preg_split('/\n\s*\n/', trim($periode->sambutan_ketua)) as $paragraf)
                                <p>{{ $paragraf }}</p>
                            @endforeach
                        </blockquote>
                        <figcaption class="mt-auto flex items-center gap-4 pt-8">
                            <x-avatar :anggota="$ketua" class="size-14 text-xl !bg-white/15 !text-on-primary" rounded="rounded-full" />
                            <div class="leading-tight">
                                <p class="font-bold">{{ $ketua->nama }}</p>
                                <p class="text-sm opacity-85">Ketua Senat Mahasiswa</p>
                            </div>
                        </figcaption>
                    </figure>
                @endif

                {{-- Pimpinan inti --}}
                <ul class="grid gap-5 sm:grid-cols-2 {{ $periode?->sambutan_ketua && $ketua ? 'lg:col-span-7' : 'lg:col-span-12 lg:grid-cols-4' }}">
                    @foreach ($pimpinan as $k)
                        <li x-data x-reveal="{{ $loop->index * 70 }}"
                            class="flex flex-col rounded-card border border-line bg-bg p-5">
                            <div class="flex items-start gap-4">
                                <x-avatar :anggota="$k->anggota" class="size-16 shrink-0 text-2xl" />
                                <div class="min-w-0">
                                    <x-badge variant="gold" :dot="false">{{ $k->jabatan->label() }}</x-badge>
                                    <h3 class="mt-2 font-sans text-[1.05rem] font-bold leading-snug tracking-normal">{{ $k->anggota->nama }}</h3>
                                </div>
                            </div>
                            <p class="mt-3 text-sm text-ink-muted">
                                {{ $k->anggota->fakultas?->singkatan }}@if ($k->anggota->prodi) · {{ $k->anggota->prodi }}@endif
                                @if ($k->anggota->angkatan) · Angkatan {{ $k->anggota->angkatan }}@endif
                            </p>
                            @if ($k->anggota->bio)
                                <p class="mt-3 text-[0.95rem] leading-relaxed">{{ $k->anggota->bio }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Komisi --}}
            <h3 x-data x-reveal class="mt-14 mb-5 font-sans text-lg font-bold tracking-normal">Tiga komisi, tiga fokus kerja</h3>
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
                                    <x-avatar :anggota="$ketuaKomisi" class="size-10 text-sm" rounded="rounded-full" />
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
    <x-section id="aspirasi" bab="Suara yang Dikawal" judul="Aspirasi yang sudah ditindaklanjuti"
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
    <x-section id="produk-hukum" bab="Produk Hukum & Agenda" judul="Aturan terbaru dan jadwal sidang"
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
    <section class="py-[clamp(3.5rem,8vw,6rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <div x-data x-reveal
                 class="relative overflow-hidden rounded-[clamp(1.25rem,3vw,2rem)] bg-primary px-7 py-12 text-on-primary sm:px-12 sm:py-16">
                <div aria-hidden="true" class="pointer-events-none absolute -right-16 -bottom-16 size-64 rounded-full border-2 border-accent opacity-50"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -right-4 -bottom-28 size-64 rounded-full border border-accent opacity-30"></div>

                <div class="relative max-w-2xl">
                    <h2 class="text-[clamp(2rem,4.5vw,3rem)] text-on-primary">Punya keresahan di kampus?</h2>
                    <p class="mt-4 text-[1.1rem] opacity-90">
                        Sampaikan secara anonim. Kamu akan mendapat kode tiket untuk memantau
                        prosesnya, dari diterima sampai selesai ditindaklanjuti.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-button variant="accent" :href="url('/aspirasi')">Kirim Aspirasi</x-button>
                        <a href="{{ url('/aspirasi/lacak') }}" wire:navigate
                           class="inline-flex min-h-11 items-center rounded-full border border-current px-5 font-semibold text-on-primary no-underline transition-colors hover:bg-white/10">
                            Lacak Tiket
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
