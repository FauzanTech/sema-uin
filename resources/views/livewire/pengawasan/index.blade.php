@php
    use App\Enums\StatusProker;
    $warna = ['berjalan' => 'var(--info-fg)', 'sesuai' => 'var(--ok-fg)', 'terlambat' => 'var(--warn-fg)', 'tidak_terlaksana' => 'var(--bad-fg)'];
    $stop = []; $acc = 0;
    foreach (StatusProker::cases() as $s) {
        $p = $total ? $rekap[$s->value] / $total * 100 : 0;
        $stop[] = "{$warna[$s->value]} {$acc}% ".($acc + $p).'%';
        $acc += $p;
    }
    $gradien = $total ? 'conic-gradient('.implode(', ', $stop).')' : 'conic-gradient(var(--line) 0 100%)';
@endphp

<div>
    <x-page-header
        bab="Pengawasan & Akuntabilitas"
        judul="Kami mengawasi, kamu ikut memantau"
        deskripsi="Ringkasan hasil pengawasan SEMA terhadap program kerja eksekutif mahasiswa, ditambah laporan kinerja dan LPJ SEMA sendiri. Pengawas juga harus bisa diawasi."
        :breadcrumb="[['label' => 'Pengawasan']]">
        <x-slot:aksi>
            <label for="p-periode" class="sr-only">Periode</label>
            <div class="relative">
                <select id="p-periode" wire:model.live="periode" class="min-h-11 appearance-none rounded-full border border-line-strong bg-surface pr-10 pl-5 font-semibold focus:border-primary focus:outline-none">
                    @foreach ($this->daftarPeriode as $p)<option value="{{ $p->slug }}" @selected($periodeAktif?->id === $p->id)>Periode {{ $p->nama }}</option>@endforeach
                </select>
                <x-ikon name="chevron-bawah" class="pointer-events-none absolute top-1/2 right-4 size-4 -translate-y-1/2" />
            </div>
        </x-slot:aksi>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]" wire:loading.class="opacity-60" wire:target="periode">
        <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] gap-6">
            {{-- Ringkasan bento --}}
            <div class="grid gap-5 lg:grid-cols-12">
                <div x-data x-reveal class="flex flex-col gap-6 rounded-card border border-line bg-surface p-6 sm:flex-row sm:items-center sm:p-8 lg:col-span-7">
                    <div class="relative mx-auto size-44 shrink-0 rounded-full" style="background: {{ $gradien }}" role="img"
                         aria-label="Distribusi status {{ $total }} program kerja">
                        <div class="absolute inset-5 grid place-items-center rounded-full bg-surface text-center">
                            <div><p class="font-display text-4xl font-semibold leading-none">{{ $total }}</p><p class="mt-1 text-xs text-ink-muted">program kerja</p></div>
                        </div>
                    </div>
                    <div class="grid flex-1 gap-2">
                        <p class="text-sm font-semibold text-ink-muted">Status program kerja eksekutif</p>
                        @foreach (StatusProker::cases() as $s)
                            <button type="button" wire:click="setStatus('{{ $s->value }}')" aria-pressed="{{ $status === $s->value ? 'true' : 'false' }}"
                                    @class(['flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-left transition-colors', 'bg-surface-2 ring-1 ring-line-strong' => $status === $s->value, 'hover:bg-surface-2' => $status !== $s->value])>
                                <span class="flex items-center gap-2 text-[0.95rem]"><span class="size-3 rounded-full" style="background: {{ $warna[$s->value] }}"></span>{{ $s->label() }}</span>
                                <span class="font-semibold tabular-nums">{{ $rekap[$s->value] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div x-data x-reveal="80" class="flex flex-col justify-between rounded-card bg-primary p-6 text-on-primary sm:p-8 lg:col-span-5">
                    <p class="text-sm font-semibold text-accent">Rata-rata progres</p>
                    <p class="mt-2 font-display text-7xl font-semibold leading-none tabular-nums"><span x-data="counter({{ $rataProgres }})" x-intersect.once="start()" x-text="display">{{ $rataProgres }}</span><span class="text-4xl">%</span></p>
                    <div class="mt-6 grid gap-2.5">
                        @foreach ($perBidang->take(4) as $bidang => $nilai)
                            <div>
                                <div class="flex justify-between text-sm"><span class="opacity-90">{{ $bidang }}</span><span class="font-semibold">{{ $nilai }}%</span></div>
                                <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-white/15"><div class="h-full rounded-full bg-accent" style="width: {{ $nilai }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Tabel proker --}}
            <div x-data x-reveal class="overflow-hidden rounded-card border border-line bg-surface">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                    <h2 class="font-sans text-lg font-bold tracking-normal">Rincian program kerja</h2>
                    <label class="relative">
                        <span class="sr-only">Cari program</span>
                        <x-ikon name="cari" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-ink-muted" />
                        <input type="search" wire:model.live.debounce.300ms="q" placeholder="Cari program atau bidang…" class="min-h-10 w-64 max-w-full rounded-full border border-line-strong bg-bg pr-4 pl-10 text-sm focus:border-primary focus:outline-none">
                    </label>
                </div>
                @if ($proker->isEmpty())
                    <div class="p-6"><x-empty-state judul="Tidak ada program yang cocok" /></div>
                @else
                    <table class="w-full text-left text-[0.95rem]">
                        <thead class="hidden bg-surface-2 text-sm text-ink-muted md:table-header-group">
                            <tr><th scope="col" class="px-5 py-3 font-semibold">Program</th><th scope="col" class="px-5 py-3 font-semibold">Bidang</th><th scope="col" class="px-5 py-3 font-semibold">Status</th><th scope="col" class="w-48 px-5 py-3 font-semibold">Progres</th></tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($proker as $p)
                                <tr wire:key="pk-{{ $p->id }}" class="grid gap-2 p-4 md:table-row md:p-0">
                                    <td class="md:px-5 md:py-4">
                                        <p class="font-semibold">{{ $p->nama_program }}</p>
                                        @if ($p->catatan_publik)<p class="mt-1 text-sm text-ink-muted">{{ $p->catatan_publik }}</p>@endif
                                    </td>
                                    <td class="text-sm text-ink-muted md:px-5 md:py-4"><span class="md:hidden">Bidang: </span>{{ $p->bidang ?? '—' }}</td>
                                    <td class="md:px-5 md:py-4"><x-status-badge :status="$p->status" /></td>
                                    <td class="md:px-5 md:py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-2 flex-1 overflow-hidden rounded-full bg-surface-2"><div class="h-full rounded-full" style="width: {{ $p->progres }}%; background: {{ $warna[$p->status->value] }}"></div></div>
                                            <span class="w-10 text-right font-mono text-sm">{{ $p->progres }}%</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Dokumen --}}
            <div class="mt-6">
                <h2 x-data x-reveal class="text-[clamp(1.8rem,4vw,2.5rem)]">Dokumen akuntabilitas</h2>
                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @foreach ($jenisLaporan as $j)
                        <div x-data x-reveal="{{ $loop->index * 70 }}" class="rounded-card border border-line bg-surface p-6">
                            <x-status-badge :status="$j" />
                            <ul class="mt-4 grid gap-3">
                                @forelse ($laporan->get($j->value, collect()) as $l)
                                    <li class="rounded-2xl bg-surface-2 p-4">
                                        <p class="font-semibold leading-snug">{{ $l->judul }}</p>
                                        @if ($l->ringkasan)<p class="mt-1 line-clamp-3 text-sm text-ink-muted">{{ $l->ringkasan }}</p>@endif
                                        <div class="mt-3 flex items-center justify-between gap-2 text-sm">
                                            <span class="text-ink-muted">{{ $l->published_at->translatedFormat('M Y') }}</span>
                                            @if ($l->file_path)
                                                <a href="{{ route('laporan.unduh', $l->slug) }}" class="inline-flex items-center gap-1 font-semibold text-primary"><x-ikon name="unduh" class="size-4" /> PDF</a>
                                            @endif
                                        </div>
                                    </li>
                                @empty
                                    <li class="text-sm text-ink-muted">Belum ada dokumen.</li>
                                @endforelse
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
