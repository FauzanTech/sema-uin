<div>
    <x-page-header
        bab="Kabar SEMA"
        judul="Berita & siaran pers"
        deskripsi="Hasil sidang, pengumuman resmi, siaran pers, dan tulisan opini dari Senat Mahasiswa."
        :breadcrumb="[['label' => 'Berita']]" />

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <div class="mb-8 grid gap-4 lg:grid-cols-[1fr_auto] lg:items-center">
                <label class="relative block">
                    <span class="sr-only">Cari berita</span>
                    <x-ikon name="cari" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-ink-muted" />
                    <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari berita…"
                           class="min-h-12 w-full rounded-full border border-line-strong bg-surface pr-4 pl-12 focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none">
                </label>
                <div class="flex flex-wrap gap-2">
                    <x-tab-link :aktif="$kategori === ''" wire:click="$set('kategori', '')">Semua</x-tab-link>
                    @foreach (\App\Enums\KategoriBerita::cases() as $k)
                        <x-tab-link :aktif="$kategori === $k->value" wire:click="setKategori('{{ $k->value }}')">{{ $k->label() }}</x-tab-link>
                    @endforeach
                </div>
            </div>

            <div wire:loading.class="opacity-50" wire:target="q,kategori,setKategori,gotoPage,nextPage,previousPage" class="transition-opacity">
                @if ($utama)
                    <x-berita-card :berita="$utama" :besar="true" class="mb-6" x-data x-reveal />
                @endif

                @if ($daftar->isEmpty() && ! $utama)
                    <x-empty-state judul="Belum ada berita yang cocok">Coba kata kunci lain.</x-empty-state>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftar as $b)
                            <x-berita-card :berita="$b" wire:key="b-{{ $b->id }}" x-data x-reveal="{{ ($loop->index % 3) * 70 }}" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
                @endif
            </div>
        </div>
    </section>
</div>
