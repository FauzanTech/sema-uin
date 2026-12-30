@php
    use App\Enums\JenisRegulasi;
    use App\Enums\StatusRegulasi;
    $pipa = [StatusRegulasi::Pembahasan, StatusRegulasi::Berlaku, StatusRegulasi::Diubah, StatusRegulasi::Dicabut];
    $adaFilter = $q || $jenis || $tahun || $status;
@endphp

<div>
    <x-page-header
        bab="Law & Track"
        judul="Aturan kampus, *terbuka* untuk semua"
        deskripsi="Undang-undang, keputusan rektor dan dekan, surat edaran, pedoman, dan produk hukum SEMA. Baca langsung atau unduh PDF-nya."
        :breadcrumb="[['label' => 'Law & Track']]">
        @if (count($this->hitungStatus) > 1)
        <ol class="mt-10 grid gap-3 sm:grid-cols-4" aria-label="Jumlah regulasi per status">
            @foreach ($pipa as $i => $s)
                <li>
                    <button type="button" wire:click="$set('status', '{{ $status === $s->value ? '' : $s->value }}')"
                            aria-pressed="{{ $status === $s->value ? 'true' : 'false' }}"
                            @class(['group relative flex w-full items-center justify-between gap-3 rounded-2xl border p-4 text-left transition-colors',
                                    'border-primary bg-primary-soft' => $status === $s->value, 'border-line bg-surface hover:border-line-strong' => $status !== $s->value])>
                        <span>
                            <span class="block text-sm text-ink-muted">{{ $s->label() }}</span>
                            <span class="mt-0.5 block font-display text-3xl font-semibold tabular-nums">{{ $this->hitungStatus[$s->value] ?? 0 }}</span>
                        </span>
                        <x-badge :variant="$s->color()" :dot="true" class="!px-1.5"><span class="sr-only">{{ $s->label() }}</span></x-badge>
                        @if (! $loop->last)
                            <x-ikon name="chevron-kanan" class="absolute top-1/2 -right-3 z-10 hidden size-5 -translate-y-1/2 rounded-full bg-bg text-ink-muted sm:block" />
                        @endif
                    </button>
                </li>
            @endforeach
        </ol>
        @endif
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            {{-- Pencarian & filter --}}
            <div class="sticky top-[5.5rem] z-20 mb-6 grid gap-3 rounded-card border border-line bg-surface/95 p-3 shadow-card backdrop-blur sm:p-4 lg:grid-cols-[1fr_auto]">
                <label class="relative block">
                    <span class="sr-only">Cari dokumen</span>
                    <x-ikon name="cari" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-ink-muted" />
                    <input type="search" wire:model.live.debounce.350ms="q" placeholder="Cari judul atau isi ringkasan, mis. “skripsi”, “UKT”…"
                           class="min-h-12 w-full rounded-full border border-line-strong bg-bg pr-4 pl-12 focus:border-primary focus:ring-4 focus:ring-primary-soft focus:outline-none">
                    <span wire:loading wire:target="q" class="absolute top-1/2 right-4 -translate-y-1/2 text-xs text-ink-muted">mencari…</span>
                </label>
                <div class="flex flex-wrap gap-2">
                    <label for="f-tahun" class="sr-only">Tahun</label>
                    <select id="f-tahun" wire:model.live="tahun" class="min-h-12 rounded-full border border-line-strong bg-bg px-4 focus:border-primary focus:outline-none">
                        <option value="">Semua tahun</option>
                        @foreach ($this->daftarTahun as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach
                    </select>
                    <label for="f-status" class="sr-only">Status</label>
                    <select id="f-status" wire:model.live="status" class="min-h-12 rounded-full border border-line-strong bg-bg px-4 focus:border-primary focus:outline-none">
                        <option value="">Semua status</option>
                        @foreach ($pipa as $s)<option value="{{ $s->value }}">{{ $s->label() }}</option>@endforeach
                    </select>
                    <label for="f-urut" class="sr-only">Urutkan</label>
                    <select id="f-urut" wire:model.live="urut" class="min-h-12 rounded-full border border-line-strong bg-bg px-4 focus:border-primary focus:outline-none">
                        <option value="terbaru">Terbaru</option>
                        <option value="judul">Judul A–Z</option>
                    </select>
                </div>
            </div>

            <div class="mb-6 flex flex-wrap items-center gap-2">
                @foreach (array_filter(JenisRegulasi::cases(), fn ($j) => ($this->hitungJenis[$j->value] ?? 0) > 0 || $jenis === $j->value) as $j)
                    <x-tab-link :aktif="$jenis === $j->value" wire:click="setJenis('{{ $j->value }}')">
                        {{ $j->label() }} <span class="font-mono text-xs opacity-70">{{ $this->hitungJenis[$j->value] ?? 0 }}</span>
                    </x-tab-link>
                @endforeach
                @if ($adaFilter)
                    <button type="button" wire:click="bersihkan" class="ml-1 inline-flex min-h-10 items-center gap-1 rounded-full px-3 text-sm font-semibold text-bad hover:bg-bad-soft">
                        <x-ikon name="silang" class="size-4" /> Reset
                    </button>
                @endif
                <p class="ml-auto text-sm text-ink-muted" aria-live="polite">{{ $daftar->total() }} dokumen</p>
            </div>

            {{-- Daftar --}}
            <div wire:loading.remove wire:target="q,jenis,tahun,status,urut,setJenis,bersihkan,gotoPage,nextPage,previousPage">
                @if ($daftar->isEmpty())
                    <x-empty-state judul="Tidak ada dokumen yang cocok">Coba kata kunci lain atau hapus beberapa filter.</x-empty-state>
                @else
                    <ul class="grid gap-3">
                        @foreach ($daftar as $r)
                            <li wire:key="reg-{{ $r->id }}" x-data x-reveal="{{ min($loop->index, 5) * 40 }}"
                                class="group relative grid gap-4 rounded-card border border-line bg-surface p-5 kartu-cetak sm:grid-cols-[auto_1fr_auto] sm:items-center sm:p-6">
                                <span class="hidden size-14 shrink-0 place-items-center rounded-2xl bg-primary-soft text-primary sm:grid">
                                    <span class="text-center leading-none"><x-ikon name="dokumen" class="mx-auto size-5" /><span class="mt-1 block font-mono text-[0.65rem] font-medium">{{ $r->jenis->kode() }}</span></span>
                                </span>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-status-badge :status="$r->status" />
                                        <x-badge variant="outline" :dot="false">{{ $r->jenis->label() }}</x-badge>
                                        @if ($r->komisi)<span class="text-sm text-ink-muted">Komisi {{ $r->komisi->singkatan }}</span>@endif
                                    </div>
                                    <h2 class="mt-2 font-sans text-[1.08rem] font-bold leading-snug tracking-normal">
                                        <a href="{{ url('/regulasi/'.$r->slug) }}" wire:navigate class="text-ink no-underline after:absolute after:inset-0 hover:text-primary">{{ $r->judul }}</a>
                                    </h2>
                                    @if ($r->ringkasan)<p class="mt-1 line-clamp-2 text-[0.95rem] text-ink-muted">{{ $r->ringkasan }}</p>@endif
                                    <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-ink-muted">
                                        @if ($r->nomor)<span class="font-mono text-[0.8rem]">{{ $r->nomor }}</span>@endif
                                        @if ($r->penerbit)<span>{{ $r->penerbit }}</span>@endif
                                        <span>{{ $r->tahun }}</span>
                                        @if ($r->tanggal_ditetapkan)<span>Ditetapkan {{ $r->tanggal_ditetapkan->translatedFormat('d M Y') }}</span>@endif
                                        @if ($r->versiTerkini)<span>PDF · {{ $r->versiTerkini->ukuranTerbaca() }}{{ $r->versiTerkini->jumlah_halaman ? ' · '.$r->versiTerkini->jumlah_halaman.' hlm' : '' }}</span>@endif
                                    </p>
                                </div>
                                @if ($r->versiTerkini)
                                    <a href="{{ route('regulasi.unduh', $r->slug) }}" class="relative z-10 inline-flex min-h-10 items-center gap-2 self-start rounded-full border border-line-strong px-4 text-sm font-semibold text-ink no-underline hover:border-primary hover:bg-primary-soft hover:text-primary sm:self-center">
                                        <x-ikon name="unduh" class="size-4" /> Unduh
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
                @endif
            </div>

            <div wire:loading.grid wire:target="q,jenis,tahun,status,urut,setJenis,bersihkan,gotoPage,nextPage,previousPage" class="hidden gap-3" aria-busy="true">
                @for ($i = 0; $i < 4; $i++)
                    <div class="rounded-card border border-line bg-surface p-6">
                        <x-skeleton class="h-5 w-32" /><x-skeleton class="mt-3 h-5 w-3/4" /><x-skeleton class="mt-2 h-4 w-1/2" />
                    </div>
                @endfor
            </div>
        </div>
    </section>
</div>
