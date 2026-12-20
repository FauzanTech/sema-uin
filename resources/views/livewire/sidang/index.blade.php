@php
    use App\Enums\JenisSidang;
    $kal = $this->kalender;
    $hariIni = now()->toDateString();
    $dipilih = $tanggalDipilih ? collect($kal['hari'])->first(fn ($h) => $h['tanggal']->toDateString() === $tanggalDipilih) : null;
    $warnaJenis = ['pleno' => 'bg-primary', 'umum' => 'bg-accent', 'istimewa' => 'bg-bad', 'rapat_komisi' => 'bg-info', 'rdp' => 'bg-warn'];
@endphp

<div>
    <x-page-header
        bab="Sidang & Rapat"
        judul="Sidang terbuka, keputusan tercatat"
        deskripsi="Pantau jadwal sidang pleno, rapat komisi, dan rapat dengar pendapat. Mahasiswa boleh hadir menyaksikan, dan notulensinya kami publikasikan."
        :breadcrumb="[['label' => 'Sidang & Rapat']]">
        <x-slot:aksi>
            <div class="inline-flex rounded-full border border-line-strong bg-surface p-1" role="group" aria-label="Tampilan">
                @foreach (['kalender' => ['Kalender', 'kalender'], 'mendatang' => ['Mendatang', 'daftar'], 'arsip' => ['Arsip', 'dokumen']] as $k => [$label, $ikon])
                    <button type="button" wire:click="setTampilan('{{ $k }}')" aria-pressed="{{ $tampilan === $k ? 'true' : 'false' }}"
                            @class(['inline-flex min-h-10 items-center gap-1.5 rounded-full px-4 text-sm font-semibold transition-colors', 'bg-primary text-on-primary' => $tampilan === $k, 'text-ink-muted hover:text-ink' => $tampilan !== $k])>
                        <x-ikon :name="$ikon" class="size-4" /> {{ $label }}
                    </button>
                @endforeach
            </div>
        </x-slot:aksi>
    </x-page-header>

    <section class="py-[clamp(2.5rem,6vw,4rem)]">
        <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
            <div class="mb-6 flex flex-wrap gap-2">
                <x-tab-link :aktif="$jenis === ''" wire:click="$set('jenis', '')">Semua</x-tab-link>
                @foreach (JenisSidang::cases() as $j)
                    <x-tab-link :aktif="$jenis === $j->value" wire:click="$set('jenis', '{{ $j->value }}')">
                        <span class="size-2 rounded-full {{ $warnaJenis[$j->value] }}" aria-hidden="true"></span> {{ $j->label() }}
                    </x-tab-link>
                @endforeach
            </div>

            @if ($tampilan === 'kalender')
                <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem] lg:items-start">
                    <div class="overflow-hidden rounded-card border border-line bg-surface">
                        <div class="flex items-center justify-between gap-3 border-b border-line p-4 sm:p-5">
                            <h2 class="text-[clamp(1.5rem,3vw,2rem)]" aria-live="polite">
                                {{ $kal['bulan']->translatedFormat('F') }} <em class="font-medium text-accent-ink">{{ $kal['bulan']->year }}</em>
                            </h2>
                            <div class="flex items-center gap-1">
                                <button type="button" wire:click="geserBulan(-1)" class="inline-grid size-10 place-items-center rounded-full border border-line-strong hover:bg-surface-2"><span class="sr-only">Bulan sebelumnya</span><x-ikon name="chevron-kiri" class="size-4" /></button>
                                <button type="button" wire:click="bulanIni" class="min-h-10 rounded-full px-3 text-sm font-semibold hover:bg-surface-2">Hari ini</button>
                                <button type="button" wire:click="geserBulan(1)" class="inline-grid size-10 place-items-center rounded-full border border-line-strong hover:bg-surface-2"><span class="sr-only">Bulan berikutnya</span><x-ikon name="chevron-kanan" class="size-4" /></button>
                            </div>
                        </div>
                        <div class="grid grid-cols-7 border-b border-line bg-surface-2 text-center text-xs font-bold text-ink-muted" aria-hidden="true">
                            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)<div class="py-2">{{ $h }}</div>@endforeach
                        </div>
                        <div class="grid grid-cols-7" wire:loading.class="opacity-60" wire:target="geserBulan,bulanIni,jenis">
                            @foreach ($kal['hari'] as $h)
                                @php
                                    $tgl = $h['tanggal']->toDateString();
                                    $ada = $h['sidang']->isNotEmpty();
                                @endphp
                                <button type="button" wire:key="d-{{ $tgl }}" wire:click="pilihTanggal('{{ $tgl }}')" @disabled(! $ada)
                                        aria-label="{{ $h['tanggal']->translatedFormat('l, d F Y') }}{{ $ada ? ', '.$h['sidang']->count().' agenda' : ', tidak ada agenda' }}"
                                        aria-pressed="{{ $tanggalDipilih === $tgl ? 'true' : 'false' }}"
                                        @class([
                                            'relative flex min-h-16 flex-col items-stretch gap-1 border-r border-b border-line p-1.5 text-left transition-colors sm:min-h-24 sm:p-2 [&:nth-child(7n)]:border-r-0',
                                            'bg-bg/60 text-ink-muted/60' => ! $h['diBulanIni'],
                                            'hover:bg-primary-soft cursor-pointer' => $ada,
                                            'cursor-default' => ! $ada,
                                            '!bg-primary-soft ring-2 ring-inset ring-primary' => $tanggalDipilih === $tgl,
                                        ])>
                                    <span @class(['grid size-7 place-items-center rounded-full text-sm font-semibold', 'bg-accent text-on-accent' => $tgl === $hariIni])>{{ $h['tanggal']->day }}</span>
                                    @foreach ($h['sidang']->take(2) as $s)
                                        <span class="hidden truncate rounded-md px-1.5 py-0.5 text-[0.7rem] font-semibold text-white sm:block {{ $warnaJenis[$s->jenis->value] }}">{{ $s->mulai_at->format('H.i') }} {{ $s->judul }}</span>
                                        <span class="mx-auto size-1.5 rounded-full sm:hidden {{ $warnaJenis[$s->jenis->value] }}" aria-hidden="true"></span>
                                    @endforeach
                                    @if ($h['sidang']->count() > 2)<span class="hidden text-[0.7rem] font-semibold text-ink-muted sm:block">+{{ $h['sidang']->count() - 2 }} lagi</span>@endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-3 lg:sticky lg:top-24" aria-live="polite">
                        @if ($dipilih)
                            <p class="font-semibold">{{ $dipilih['tanggal']->translatedFormat('l, d F Y') }}</p>
                            @foreach ($dipilih['sidang'] as $s)<x-sidang-item :sidang="$s" wire:key="pil-{{ $s->id }}" />@endforeach
                        @else
                            <p class="font-semibold">Agenda {{ $kal['bulan']->translatedFormat('F Y') }}</p>
                            @forelse ($kal['semua']->filter(fn ($s) => $s->mulai_at->month === $kal['bulan']->month) as $s)
                                <x-sidang-item :sidang="$s" wire:key="bln-{{ $s->id }}" />
                            @empty
                                <div class="grid place-items-center rounded-card border border-dashed border-line-strong px-6 py-12 text-center">
                                    <x-ikon name="kalender" class="size-8 text-ink-muted" />
                                    <p class="mt-3 font-semibold">Tidak ada agenda bulan ini</p>
                                    <p class="mt-1 text-sm text-ink-muted">Geser ke bulan lain atau lihat arsip.</p>
                                </div>
                            @endforelse
                        @endif
                    </div>
                </div>
            @else
                @if ($daftar->isEmpty())
                    <x-empty-state :judul="$tampilan === 'mendatang' ? 'Belum ada agenda mendatang' : 'Arsip masih kosong'" />
                @else
                    <div class="grid gap-3">
                        @foreach ($daftar as $s)<x-sidang-item :sidang="$s" wire:key="s-{{ $s->id }}" x-data x-reveal="{{ min($loop->index, 5) * 40 }}" />@endforeach
                    </div>
                    <div class="mt-10">{{ $daftar->links('pagination.sema') }}</div>
                @endif
            @endif
        </div>
    </section>
</div>
