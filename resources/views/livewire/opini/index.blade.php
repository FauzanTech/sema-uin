<div>
    <x-page-header
        bab="Rubrik Opini"
        judul="Pikiran mahasiswa, *dibaca* semua"
        deskripsi="Pandangan kritis tentang isu hukum, sosial, keagamaan, dan kehidupan kampus."
        :breadcrumb="[['label' => 'Program', 'url' => url('/program')], ['label' => 'Rubrik Opini']]">
        <x-slot:aksi>
            <x-button variant="accent" :href="route('opini.kirim')"><x-ikon name="pena" /> Kirim opini</x-button>
        </x-slot:aksi>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <div class="mb-8 grid gap-4">
                <label class="relative block">
                    <span class="sr-only">Cari opini</span>
                    <x-ikon name="cari" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-ink-muted" />
                    <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari judul atau nama penulis…"
                           class="min-h-12 w-full rounded-full border border-line-strong bg-surface pr-4 pl-12 focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none">
                </label>
                @if ($opsiKategori->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2">
                        <x-tab-link :aktif="$kategori === ''" wire:click="$set('kategori', '')">Semua</x-tab-link>
                        @foreach ($opsiKategori as $k)
                            <x-tab-link wire:key="kat-{{ $k }}" :aktif="$kategori === $k" wire:click="$set('kategori', '{{ $k }}')">{{ $k }}</x-tab-link>
                        @endforeach
                    </div>
                @endif
                <p class="text-sm text-ink-muted" aria-live="polite">{{ $daftar->total() }} tulisan dari {{ $jumlahPenulis }} penulis</p>
            </div>

            <div wire:loading.class="opacity-50" wire:target="q,kategori,gotoPage,nextPage,previousPage" class="transition-opacity">
                @if ($daftar->isEmpty())
                    <x-empty-state judul="Belum ada opini yang cocok">Coba kata kunci lain, atau jadilah yang pertama menulis tentang ini.</x-empty-state>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftar as $o)
                            <x-opini-card :opini="$o" wire:key="o-{{ $o->id }}" x-data x-reveal="{{ ($loop->index % 3) * 70 }}" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
                @endif
            </div>
        </div>
    </section>
</div>
