@use('App\Support\Navigasi')

@php
    $kolom = [
        'Jelajahi' => Navigasi::utama(),
        'Program' => Navigasi::program(),
        'Lainnya' => Navigasi::lainnya(),
    ];
    $kontak = config('sema.kontak');
    $ikonSosial = ['Instagram' => 'instagram', 'TikTok' => 'tiktok', 'YouTube' => 'youtube', 'X' => 'x', 'Facebook' => 'facebook'];
@endphp

<footer class="mt-14 overflow-x-clip">
    {{-- Pita teks berjalan (berhenti saat hover / reduced-motion) --}}
    <div class="bg-accent py-2.5 text-on-accent" aria-hidden="true">
        <div class="marquee">
            @for ($n = 0; $n < 2; $n++)
                <div class="marquee-isi">
                    @foreach (['Suarakan', 'Kawal', 'Buktikan', 'Transparan', 'Akuntabel', 'Senat Mahasiswa'] as $kata)
                        <span class="flex items-center gap-12 font-display text-lg font-extrabold whitespace-nowrap tracking-[-0.01em]">
                            {{ $kata }} <x-ikon name="bintang" class="size-4" />
                        </span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <div class="px-3 pt-6 pb-3 sm:px-4">
    <div class="mx-auto w-[min(1180px,100%)] overflow-hidden rounded-card border border-line bg-surface">
        <div class="grid grid-cols-2 gap-x-6 gap-y-7 p-6 sm:p-8 lg:grid-cols-[1.7fr_repeat(3,1fr)]">
            <div class="col-span-2 max-w-md lg:col-span-1 lg:max-w-sm">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-sema.webp') }}" alt="" width="44" height="44" loading="lazy" class="size-11 object-contain">
                    <span class="font-bold tracking-tight">{{ config('sema.nama') }}</span>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                    Lembaga legislatif mahasiswa tingkat fakultas: menampung aspirasi, menjalankan
                    fungsi legislasi, dan menjadi ruang advokasi mahasiswa.
                </p>
                <address class="mt-3 grid gap-1.5 text-sm not-italic text-ink-muted">
                    <span class="flex gap-2"><x-ikon name="lokasi" class="mt-0.5 size-4 shrink-0" /> {{ $kontak['alamat'] }}</span>
                    <a href="mailto:{{ $kontak['email'] }}" class="flex gap-2 text-ink-muted no-underline hover:text-primary"><x-ikon name="surat" class="mt-0.5 size-4 shrink-0" /> {{ $kontak['email'] }}</a>
                    @if ($kontak['whatsapp'])
                        <a href="https://wa.me/{{ $kontak['whatsapp'] }}" target="_blank" rel="noopener" class="flex gap-2 text-ink-muted no-underline hover:text-primary"><x-ikon name="whatsapp" class="mt-0.5 size-4 shrink-0" /> +{{ $kontak['whatsapp'] }}</a>
                    @endif
                </address>
                @if (config('sema.sosial'))
                    <ul class="mt-4 flex gap-2" aria-label="Media sosial">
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
                    <p class="mb-2.5 text-sm font-bold">{{ $judul }}</p>
                    <ul class="grid gap-1.5 text-sm">
                        @foreach ($items as $item)
                            <li><a href="{{ url($item['path']) }}" wire:navigate class="garis-meluncur text-ink-muted hover:text-ink">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
        </div>

        <div class="border-t border-line bg-bg/50">
            <div class="flex flex-wrap justify-between gap-2 px-6 py-3.5 text-[0.8125rem] text-ink-muted sm:px-8">
                <p>&copy; {{ now()->year }} {{ config('sema.nama') }}. Seluruh dokumen publik dapat diakses bebas.</p>
                <p class="flex items-center gap-1.5"><x-ikon name="gembok" class="size-4" /> Aspirasi anonim tidak menyimpan identitas pengirim.</p>
            </div>
        </div>
    </div>
    </div>
</footer>
