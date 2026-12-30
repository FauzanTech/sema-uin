@php
    $b = fn (string $k, $d = []) => $halaman?->blok($k, $d) ?? $d;
    $fungsi = $b('fungsi');
    $misi = $b('misi');
    $sejarah = $b('sejarah');
    $logo = $b('filosofi_logo');
    $warna = $b('filosofi_warna');
    $capaian = $b('capaian') ?: [
        ['angka' => $jumlahAnggota, 'label' => 'Anggota periode ini'], ['angka' => $komisi->count(), 'label' => 'Komisi kerja'],
        ['angka' => $angka['regulasi_terbit'], 'label' => 'Dokumen Law & Track'], ['angka' => $angka['aspirasi_masuk'], 'label' => 'Aspirasi diterima'],
    ];
@endphp

<div>
    <x-page-header
        bab="Tentang Kami"
        judul="Rumah *aspirasi* mahasiswa"
        :deskripsi="$halaman?->ringkasan ?? 'Senat Mahasiswa adalah lembaga legislatif mahasiswa di tingkat fakultas.'"
        :breadcrumb="[['label' => 'Tentang SEMA']]">
        <dl class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line sm:grid-cols-4">
            @foreach ($capaian as $c)
                <div class="flex flex-col-reverse justify-end bg-surface p-5 sm:p-6">
                    <dt class="mt-1 text-sm text-ink-muted">{{ $c['label'] }}</dt>
                    <dd class="font-display text-4xl font-extrabold tabular-nums"><span x-data="counter({{ (int) $c['angka'] }})" x-intersect.once="start()" x-text="display">{{ number_format((int) $c['angka'], 0, ',', '.') }}</span>@if ($b('capaian'))<span class="text-accent-ink">+</span>@endif</dd>
                </div>
            @endforeach
        </dl>
    </x-page-header>

    {{-- PROFIL --}}
    @if ($halaman?->isi)
        <section class="border-b border-line py-[clamp(3.5rem,8vw,6rem)]">
            <div class="mx-auto grid w-[min(1180px,100%-2.5rem)] gap-10 lg:grid-cols-2 lg:items-center">
                <img x-data x-reveal src="{{ asset('images/gedung-fsh.webp') }}" alt="Gedung Fakultas Syariah dan Hukum UIN Alauddin Makassar" loading="lazy" decoding="async" class="aspect-[4/3] w-full rounded-card object-cover">
                <div x-data x-reveal="80" class="prose-sema">{!! \App\Support\Html::bersihkan($halaman->isi) !!}</div>
            </div>
        </section>
    @endif

    {{-- FUNGSI --}}
    <x-section id="fungsi" bab="Fungsi" judul="Tiga fungsi, satu tujuan"
               deskripsi="Kami bekerja seperti parlemen kampus: membuat aturan, mengawasi pelaksanaannya, dan memastikan suara mahasiswa sampai ke pengambil keputusan.">
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($fungsi as $i => $f)
                <article x-data x-reveal="{{ $i * 80 }}" @class([
                    'relative flex flex-col overflow-hidden rounded-card p-7',
                    'bg-panel text-white' => $i === 0,
                    'border border-line bg-surface' => $i !== 0,
                ])>
                    <span class="font-mono text-sm {{ $i === 0 ? 'text-accent' : 'text-accent-ink' }}">0{{ $i + 1 }}</span>
                    <x-ikon :name="$f['ikon'] ?? 'palu'" class="mt-6 size-8 {{ $i === 0 ? 'text-accent' : 'text-primary' }}" />
                    <h3 class="mt-4 font-sans text-xl font-bold tracking-normal {{ $i === 0 ? 'text-white' : '' }}">{{ $f['judul'] }}</h3>
                    <p class="mt-2 leading-relaxed {{ $i === 0 ? 'opacity-90' : 'text-ink-muted' }}">{{ $f['deskripsi'] }}</p>
                </article>
            @endforeach
        </div>
    </x-section>

    {{-- TUGAS & WEWENANG --}}
    @if ($b('tugas') || $b('wewenang'))
    <x-section id="tugas" bab="Tugas & Wewenang" judul="Apa yang boleh dan wajib kami lakukan" class="bg-surface">
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach (array_filter([['Tugas', $b('tugas'), 'daftar'], ['Wewenang', $b('wewenang'), 'timbangan']], fn ($x) => $x[1]) as [$judul, $poin, $ikon])
                <div x-data x-reveal class="rounded-card border border-line bg-bg p-6 sm:p-8">
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 place-items-center rounded-2xl bg-primary-soft text-primary"><x-ikon :name="$ikon" /></span>
                        <h3 class="font-sans text-xl font-bold tracking-normal">{{ $judul }}</h3>
                    </div>
                    <ol class="mt-6 grid gap-3">
                        @foreach ($poin as $n => $p)
                            <li class="flex gap-4 rounded-2xl bg-surface p-4">
                                <span class="font-mono text-sm font-medium text-accent-ink">{{ str_pad($n + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="leading-relaxed">{{ $p }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>
    </x-section>
    @endif

    {{-- VISI MISI --}}
    <x-section id="visi-misi" bab="Visi & Misi" judul="Arah perjuangan kami">
        <div class="grid gap-5 lg:grid-cols-12">
            <figure x-data x-reveal class="relative overflow-hidden rounded-card bg-panel p-8 text-white sm:p-10 lg:col-span-5">
                <span aria-hidden="true" class="pointer-events-none absolute -right-14 -bottom-14 size-56 rounded-full border-2 border-accent/50"></span>
                <p class="text-sm font-bold tracking-wide text-accent">VISI</p>
                <blockquote class="mt-4 font-serif text-[clamp(1.3rem,2.2vw,1.65rem)] leading-snug font-medium italic">“{{ $b('visi', 'Senat Mahasiswa yang aspiratif, kredibel, dan transparan.') }}”</blockquote>
            </figure>
            <ol class="grid content-start gap-4 lg:col-span-7">
                @foreach ($misi as $i => $m)
                    <li x-data x-reveal="{{ $i * 60 }}" class="flex items-center gap-5 rounded-card border border-line bg-surface p-5 text-[1.1rem] sm:p-7">
                        <span class="font-display text-3xl font-semibold leading-none text-primary">{{ $i + 1 }}</span>
                        <span class="leading-relaxed">{{ $m }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </x-section>

    {{-- SEJARAH --}}
    @if ($sejarah)
        <x-section id="sejarah" bab="Sejarah" judul="Perjalanan Senat Mahasiswa" class="bg-surface">
                <ol class="relative grid gap-6 border-l-2 border-line pl-8">
                    @foreach ($sejarah as $i => $s)
                        <li x-data x-reveal="{{ $i * 60 }}" class="relative">
                            <span aria-hidden="true" class="absolute top-1.5 -left-[41px] size-4 rounded-full border-4 border-surface bg-accent ring-2 ring-accent"></span>
                            <p class="font-mono text-sm font-medium text-accent-ink">{{ $s['tahun'] }}</p>
                            <p class="mt-1 font-semibold">{{ $s['judul'] }}</p>
                            <p class="mt-1 text-[0.95rem] text-ink-muted">{{ $s['deskripsi'] }}</p>
                        </li>
                    @endforeach
                </ol>
        </x-section>
    @endif

    {{-- FILOSOFI LOGO --}}
    @if ($logo)
        <x-section id="filosofi-logo" bab="Identitas" judul="Makna filosofi logo"
                   deskripsi="Setiap elemen logo menyimpan nilai yang kami pegang dalam bekerja.">
            <div x-data="{ aktif: 0 }" class="grid items-center gap-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                <div x-data x-reveal class="relative grid aspect-square place-items-center overflow-hidden rounded-card border border-line bg-surface">
                    <div aria-hidden="true" class="kisi"></div>
                    <img src="{{ asset('images/logo-sema.webp') }}" alt="Logo Senat Mahasiswa Fakultas Syariah dan Hukum" class="relative w-3/5">
                </div>
                <div>
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Elemen logo">
                        @foreach ($logo as $i => $el)
                            <button type="button" role="tab" x-on:click="aktif = {{ $i }}"
                                    x-bind:aria-selected="(aktif === {{ $i }}).toString()" aria-controls="logo-{{ $i }}"
                                    x-bind:class="aktif === {{ $i }} ? 'border-primary bg-primary text-on-primary' : 'border-line-strong bg-surface text-ink-muted hover:text-ink'"
                                    class="min-h-10 rounded-full border px-4 text-sm font-semibold transition-colors">{{ $el['elemen'] }}</button>
                        @endforeach
                    </div>
                    @foreach ($logo as $i => $el)
                        <div id="logo-{{ $i }}" role="tabpanel" x-show="aktif === {{ $i }}" @if ($i > 0) x-cloak @endif
                             x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                             class="mt-6 rounded-card border border-line bg-surface p-6 sm:p-8">
                            <p class="font-mono text-sm text-accent-ink">Elemen {{ $i + 1 }} / {{ count($logo) }}</p>
                            <h3 class="mt-2 text-3xl">{{ $el['elemen'] }}</h3>
                            <p class="mt-3 text-[1.05rem] leading-relaxed text-ink-muted">{{ $el['makna'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-section>
    @endif

    {{-- FILOSOFI WARNA --}}
    @if ($warna)
        <x-section id="filosofi-warna" bab="Warna" judul="Filosofi warna" class="bg-surface">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($warna as $i => $w)
                    <div x-data x-reveal="{{ $i * 70 }}" class="overflow-hidden rounded-card border border-line bg-bg">
                        <div class="h-32" style="background: {{ preg_match('/^#[0-9a-fA-F]{3,8}$/', $w['hex'] ?? '') ? $w['hex'] : '#ccc' }}"></div>
                        <div class="p-5">
                            <div class="flex items-baseline justify-between gap-2">
                                <p class="font-semibold">{{ $w['nama'] }}</p>
                                <p class="font-mono text-sm text-ink-muted">{{ strtoupper($w['hex'] ?? '') }}</p>
                            </div>
                            <p class="mt-2 text-[0.95rem] text-ink-muted">{{ $w['makna'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </x-section>
    @endif

    {{-- KOMISI --}}
    <x-section bab="Alat kelengkapan" judul="Komisi-komisi SEMA" :border="false">
        <x-slot:aksi><x-button variant="secondary" :href="url('/struktur')">Lihat pengurus</x-button></x-slot:aksi>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($komisi as $k)
                <x-kartu-komisi :komisi="$k" x-data x-reveal="{{ $loop->index * 70 }}" />
            @endforeach
        </div>
    </x-section>
</div>
