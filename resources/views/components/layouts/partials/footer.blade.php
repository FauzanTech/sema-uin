@use('App\Support\Navigasi')

@php
    $kolom = [
        'Jelajahi' => Navigasi::utama(),
        'Aspirasi' => Navigasi::aspirasi(),
        'Lainnya' => Navigasi::lainnya(),
    ];
@endphp

<footer class="mt-16 border-t border-line bg-surface">
    <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-10 py-12 md:grid-cols-[1.4fr_repeat(3,1fr)]">
        <div class="max-w-sm">
            <div class="flex items-center gap-3">
                <span aria-hidden="true"
                      class="grid size-9 place-items-center rounded-[10px] bg-primary font-display text-lg font-bold text-on-primary shadow-[inset_0_-3px_0_var(--accent)]">S</span>
                <span class="font-bold tracking-tight">Senat Mahasiswa UIN</span>
            </div>
            <p class="mt-4 text-[0.95rem] leading-relaxed text-ink-muted">
                Lembaga legislatif mahasiswa: menyerap aspirasi, menyusun regulasi,
                dan mengawasi jalannya pemerintahan mahasiswa secara terbuka.
            </p>
        </div>

        @foreach ($kolom as $judul => $items)
            <nav aria-label="{{ $judul }}">
                <p class="mb-3 text-sm font-bold">{{ $judul }}</p>
                <ul class="grid gap-2 text-[0.95rem]">
                    @foreach ($items as $item)
                        <li><a href="{{ url($item['path']) }}" wire:navigate class="text-ink-muted no-underline hover:text-primary hover:underline">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>

    <div class="border-t border-line">
        <div class="mx-auto flex w-[min(1120px,100%-2.5rem)] flex-wrap justify-between gap-2 py-5 text-sm text-ink-muted">
            <p>&copy; {{ now()->year }} Senat Mahasiswa UIN. Seluruh dokumen publik dapat diakses bebas.</p>
            <p>Aspirasi anonim tidak menyimpan identitas pengirim.</p>
        </div>
    </div>
</footer>
