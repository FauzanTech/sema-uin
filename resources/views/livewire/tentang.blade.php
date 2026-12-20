@php
    $b = fn (string $k, $d = []) => $halaman?->blok($k, $d) ?? $d;
    $fungsi = $b('fungsi');
    $misi = $b('misi');
    $sejarah = $b('sejarah');
    $logo = $b('filosofi_logo');
    $warna = $b('filosofi_warna');
@endphp

<div>
    <x-page-header
        bab="Tentang Kami"
        judul="Rumah legislatif mahasiswa."
        :deskripsi="$halaman?->ringkasan ?? 'Senat Mahasiswa adalah lembaga legislatif mahasiswa tingkat universitas: menyerap aspirasi, membuat regulasi, dan mengawasi kinerja eksekutif.'"
        :breadcrumb="[['label' => 'Tentang SEMA']]">
        <dl class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-card border border-line bg-line sm:grid-cols-4">
            @foreach ([[$jumlahAnggota, 'Anggota periode ini'], [$komisi->count(), 'Komisi kerja'], [$angka['regulasi_terbit'], 'Regulasi ditetapkan'], [$angka['aspirasi_masuk'], 'Aspirasi diterima']] as [$n, $label])
                <div class="bg-surface p-5">
                    <dt class="text-sm text-ink-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-display text-3xl font-semibold tabular-nums" x-data="counter({{ (int) $n }})" x-intersect.once="start()" x-text="display">{{ number_format($n, 0, ',', '.') }}</dd>
                </div>
            @endforeach
        </dl>
    </x-page-header>

    {{-- FUNGSI --}}
    <x-section id="fungsi" bab="Bab I · Fungsi" judul="Tiga fungsi, satu tujuan"
               deskripsi="Kami bekerja seperti parlemen kampus: membuat aturan, mengawasi pelaksanaannya, dan memastikan suara mahasiswa sampai ke pengambil keputusan.">
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($fungsi as $i => $f)
                <article x-data x-reveal="{{ $i * 80 }}" @class([
                    'relative flex flex-col overflow-hidden rounded-card p-7',
                    'bg-primary text-on-primary' => $i === 0,
                    'border border-line bg-surface' => $i !== 0,
                ])>
                    <span class="font-mono text-sm {{ $i === 0 ? 'text-accent' : 'text-accent-ink' }}">0{{ $i + 1 }}</span>
                    <x-ikon :name="$f['ikon'] ?? 'palu'" class="mt-6 size-8 {{ $i === 0 ? 'text-accent' : 'text-primary' }}" />
                    <h3 class="mt-4 font-sans text-xl font-bold tracking-normal {{ $i === 0 ? 'text-on-primary' : '' }}">{{ $f['judul'] }}</h3>
                    <p class="mt-2 leading-relaxed {{ $i === 0 ? 'opacity-90' : 'text-ink-muted' }}">{{ $f['deskripsi'] }}</p>
                </article>
            @endforeach
        </div>
    </x-section>

    {{-- TUGAS & WEWENANG --}}
    <x-section id="tugas" bab="Bab II · Tugas & Wewenang" judul="Apa yang boleh dan wajib kami lakukan" class="bg-surface">
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ([['Tugas', $b('tugas'), 'daftar'], ['Wewenang', $b('wewenang'), 'timbangan']] as [$judul, $poin, $ikon])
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

    {{-- VISI MISI --}}
    <x-section id="visi-misi" bab="Bab III · Visi & Misi" judul="Arah perjuangan kami">
        <div class="grid gap-5 lg:grid-cols-12">
            <figure x-data x-reveal class="relative overflow-hidden rounded-card bg-primary p-8 text-on-primary sm:p-10 lg:col-span-5">
                <span aria-hidden="true" class="pointer-events-none absolute -right-14 -bottom-14 size-56 rounded-full border-2 border-accent/50"></span>
                <p class="text-sm font-bold tracking-wide text-accent">VISI</p>
                <blockquote class="mt-4 font-display text-[clamp(1.6rem,3vw,2.2rem)] leading-snug font-medium italic">“{{ $b('visi', 'Senat Mahasiswa yang aspiratif, kredibel, dan transparan.') }}”</blockquote>
            </figure>
            <ol class="grid gap-4 lg:col-span-7">
                @foreach ($misi as $i => $m)
                    <li x-data x-reveal="{{ $i * 60 }}" class="flex gap-5 rounded-card border border-line bg-surface p-5 sm:p-6">
                        <span class="font-display text-3xl font-semibold leading-none text-primary">{{ $i + 1 }}</span>
                        <span class="leading-relaxed">{{ $m }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </x-section>

    {{-- SEJARAH --}}
    @if ($sejarah || $halaman?->isi)
        <x-section id="sejarah" bab="Bab IV · Sejarah" judul="Perjalanan Senat Mahasiswa" class="bg-surface">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.2fr]">
                @if ($halaman?->isi)
                    <div x-data x-reveal class="prose-sema">{!! \App\Support\Html::bersihkan($halaman->isi) !!}</div>
                @endif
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
            </div>
        </x-section>
    @endif

    {{-- FILOSOFI LOGO --}}
    @if ($logo)
        <x-section id="filosofi-logo" bab="Bab V · Identitas" judul="Makna filosofi logo"
                   deskripsi="Setiap elemen logo menyimpan nilai yang kami pegang dalam bekerja.">
            <div x-data="{ aktif: 0 }" class="grid items-center gap-8 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
                <div x-data x-reveal class="relative grid aspect-square place-items-center overflow-hidden rounded-card border border-line bg-surface">
                    <div aria-hidden="true" class="absolute inset-0 bg-[radial-gradient(circle_at_center,var(--primary-soft),transparent_70%)]"></div>
                    @if (file_exists(public_path('images/logo-sema.webp')))
                        <img src="{{ asset('images/logo-sema.webp') }}" alt="Logo Senat Mahasiswa" class="relative w-3/5">
                    @else
                        <div class="relative grid size-48 place-items-center rounded-[2.5rem] bg-primary font-display text-[7rem] font-bold leading-none text-on-primary shadow-[inset_0_-14px_0_var(--accent)] sm:size-60" role="img" aria-label="Logo sementara Senat Mahasiswa">S</div>
                    @endif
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
        <x-section id="filosofi-warna" bab="Bab VI · Warna" judul="Filosofi warna" class="bg-surface">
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
        <x-slot:aksi><x-button variant="ghost" :href="url('/struktur')">Lihat struktur lengkap →</x-button></x-slot:aksi>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach ($komisi as $k)
                @php [$nama, $bidang] = $k->namaDanBidang(); @endphp
                <x-card :href="url('/komisi/'.$k->slug)" x-data x-reveal="{{ $loop->index * 70 }}">
                    <span class="font-display text-5xl font-semibold leading-none text-primary">{{ $k->singkatan }}</span>
                    <p class="mt-4 font-bold">{{ $bidang ?? $nama }}</p>
                    <p class="mt-2 text-[0.95rem] text-ink-muted">{{ $k->deskripsi }}</p>
                    <p class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary">Profil komisi <x-ikon name="panah-kanan" class="size-4" /></p>
                </x-card>
            @endforeach
        </div>
    </x-section>
</div>
