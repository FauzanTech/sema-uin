<div>
    <x-page-header
        bab="Bank Aspirasi"
        judul="Aspirasi yang ditindaklanjuti"
        deskripsi="Bukan sekadar ditampung. Ini daftar terbuka aspirasi mahasiswa yang sudah dikawal SEMA sampai ke meja pengambil keputusan."
        :breadcrumb="[['label' => 'Aspirasi', 'url' => url('/aspirasi')], ['label' => 'Bank Aspirasi']]">
        <x-slot:aksi>
            <x-button variant="accent" :href="url('/aspirasi')"><x-ikon name="megafon" /> Kirim aspirasi</x-button>
        </x-slot:aksi>

        <dl class="mt-10 grid max-w-2xl grid-cols-3 divide-x divide-line overflow-hidden rounded-card border border-line bg-surface">
            @foreach ([['total', 'Dipublikasikan'], ['dikawal', 'Sedang dikawal'], ['selesai', 'Tuntas']] as [$k, $label])
                <div class="p-4 sm:p-5">
                    <dt class="text-sm text-ink-muted">{{ $label }}</dt>
                    <dd class="mt-1 font-display text-3xl font-semibold tabular-nums">{{ number_format($this->ringkasan[$k], 0, ',', '.') }}</dd>
                </div>
            @endforeach
        </dl>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            {{-- Filter --}}
            <div class="mb-8 grid gap-4 rounded-card border border-line bg-surface p-4 sm:p-5 lg:grid-cols-[1fr_auto] lg:items-center">
                <label class="relative block lg:col-span-2">
                    <span class="sr-only">Cari aspirasi</span>
                    <x-ikon name="cari" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-ink-muted" />
                    <input type="search" wire:model.live.debounce.400ms="q" placeholder="Cari judul atau hasil tindak lanjut…"
                           class="min-h-12 w-full rounded-full border border-line-strong bg-bg pr-4 pl-12 focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none">
                </label>
                <div class="flex flex-wrap gap-3">
                    <label class="sr-only" for="filter-kategori">Kategori</label>
                    <select id="filter-kategori" wire:model.live="kategori" class="min-h-12 rounded-full border border-line-strong bg-bg px-4 focus:border-primary focus:outline-none">
                        <option value="">Semua kategori</option>
                        @foreach ($this->opsiKategori as $slug => $nama)<option value="{{ $slug }}">{{ $nama }}</option>@endforeach
                    </select>
                    <label class="sr-only" for="filter-fakultas">Program studi</label>
                    <select id="filter-fakultas" wire:model.live="fakultas" class="min-h-12 rounded-full border border-line-strong bg-bg px-4 focus:border-primary focus:outline-none">
                        <option value="">Semua program studi</option>
                        @foreach ($this->opsiFakultas as $slug => $nama)<option value="{{ $slug }}">{{ $nama }}</option>@endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-tab-link :aktif="$status === 'ditindaklanjuti'" wire:click="setStatus('ditindaklanjuti')">Dikawal</x-tab-link>
                    <x-tab-link :aktif="$status === 'selesai'" wire:click="setStatus('selesai')">Selesai</x-tab-link>
                </div>
            </div>

            <div class="relative">
                <div wire:loading.flex wire:target="q,kategori,fakultas,status,setStatus,gotoPage,nextPage,previousPage" class="absolute inset-0 z-10 hidden items-start justify-center rounded-card bg-bg/60 pt-20 backdrop-blur-[1px]">
                    <span class="rounded-full bg-surface px-4 py-2 text-sm font-semibold shadow-card">Memuat…</span>
                </div>

                @if ($daftar->isEmpty())
                    <x-empty-state judul="Tidak ada aspirasi yang cocok">
                        Coba ubah kata kunci atau filter. <button type="button" wire:click="bersihkan" class="font-semibold text-primary underline">Reset filter</button>
                    </x-empty-state>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($daftar as $a)
                            <x-aspirasi-card :aspirasi="$a" wire:key="asp-{{ $a->id }}" x-data x-reveal="{{ ($loop->index % 3) * 70 }}" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
                @endif
            </div>
        </div>
    </section>
</div>
