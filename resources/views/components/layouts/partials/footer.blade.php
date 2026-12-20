@use('App\Support\Navigasi')

@php
    $kolom = [
        'Jelajahi' => Navigasi::utama(),
        'Aspirasi' => Navigasi::aspirasi(),
        'Lainnya' => Navigasi::lainnya(),
    ];
    $kontak = config('sema.kontak');
    $ikonSosial = ['Instagram' => 'instagram', 'TikTok' => 'tiktok', 'YouTube' => 'youtube', 'X' => 'x'];
@endphp

<footer class="mt-16">
    {{-- Pita teks berjalan (berhenti saat hover / reduced-motion) --}}
    <div class="-rotate-1 bg-accent py-4 text-on-accent shadow-[0_20px_60px_-20px_var(--accent)]" aria-hidden="true">
        <div class="marquee">
            @for ($n = 0; $n < 2; $n++)
                <div class="marquee-isi">
                    @foreach (['Suarakan', 'Kawal', 'Buktikan', 'Transparan', 'Akuntabel', 'Senat Mahasiswa'] as $kata)
                        <span class="flex items-center gap-12 font-display text-[clamp(1.8rem,4vw,3rem)] font-black whitespace-nowrap tracking-[-0.03em] uppercase">
                            {{ $kata }} <x-ikon name="bintang" class="size-7" />
                        </span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <div class="px-3 pt-12 pb-3 sm:px-4">
    <div class="mx-auto w-[min(1180px,100%)] overflow-hidden rounded-[2rem] border border-line bg-surface">
        <div class="grid gap-10 p-8 sm:p-10 md:grid-cols-[1.4fr_repeat(3,1fr)]">
            <div class="max-w-sm">
                <div class="flex items-center gap-3">
                    <span aria-hidden="true"
                          class="grid size-10 place-items-center rounded-full bg-primary font-display text-lg font-bold text-on-primary shadow-[inset_0_-3px_0_var(--accent)]">S</span>
                    <span class="font-bold tracking-tight">{{ config('sema.nama') }}</span>
                </div>
                <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-muted">
                    Lembaga legislatif mahasiswa: menyerap aspirasi, menyusun regulasi,
                    dan mengawasi jalannya pemerintahan mahasiswa secara terbuka.
                </p>
                <address class="mt-5 grid gap-2 text-[0.95rem] not-italic text-ink-muted">
                    <span class="flex gap-2"><x-ikon name="lokasi" class="mt-1 size-4" /> {{ $kontak['alamat'] }}</span>
                    <a href="mailto:{{ $kontak['email'] }}" class="flex gap-2 text-ink-muted no-underline hover:text-primary"><x-ikon name="surat" class="mt-1 size-4" /> {{ $kontak['email'] }}</a>
                </address>
                @if (config('sema.sosial'))
                    <ul class="mt-5 flex gap-2" aria-label="Media sosial">
                        @foreach (config('sema.sosial') as $nama => $url)
                            <li>
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-grid size-10 place-items-center rounded-full border border-line-strong text-ink hover:border-primary hover:bg-primary-soft hover:text-primary">
                                    <span class="sr-only">{{ $nama }}</span><x-ikon :name="$ikonSosial[$nama] ?? 'tautan'" class="size-[18px]" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @foreach ($kolom as $judul => $items)
                <nav aria-label="{{ $judul }}">
                    <p class="mb-3 text-sm font-bold">{{ $judul }}</p>
                    <ul class="grid gap-2 text-[0.95rem]">
                        @foreach ($items as $item)
                            <li><a href="{{ url($item['path']) }}" wire:navigate class="garis-meluncur text-ink-muted hover:text-ink">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
        </div>

        <p aria-hidden="true" class="pointer-events-none -mb-[0.18em] overflow-hidden px-6 text-center font-display text-[clamp(4rem,17vw,15rem)] leading-none font-black tracking-[-0.06em] text-ink/[.06] select-none">SEMA<em class="serif-aksen">u</em>in</p>
        <div class="border-t border-line bg-bg/50">
            <div class="flex flex-wrap justify-between gap-2 px-8 py-5 text-sm text-ink-muted sm:px-10">
                <p>&copy; {{ now()->year }} {{ config('sema.nama') }}. Seluruh dokumen publik dapat diakses bebas.</p>
                <p class="flex items-center gap-1.5"><x-ikon name="gembok" class="size-4" /> Aspirasi anonim tidak menyimpan identitas pengirim.</p>
            </div>
        </div>
    </div>
    </div>
</footer>
