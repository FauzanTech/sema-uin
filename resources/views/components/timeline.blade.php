{{--
    Timeline status aspirasi (Tahap 1, animasi 3).
    Tahap alur normal: Diterima → Dikaji → Ditindaklanjuti → Selesai. Bila ditolak,
    timeline berhenti dengan penanda merah. Garis progres mengisi bertahap saat terlihat.
--}}
@props([
    'aspirasi',   // App\Models\Aspirasi dengan relasi riwayatStatus ter-load
])

@php
    use App\Enums\StatusAspirasi;

    $riwayat = $aspirasi->riwayatStatus->keyBy(fn ($r) => $r->status_ke->value);
    $ditolak = $aspirasi->status === StatusAspirasi::Ditolak;
    $alur = $ditolak
        ? collect(StatusAspirasi::alur())->filter(fn ($s) => $riwayat->has($s->value))->push(StatusAspirasi::Ditolak)->values()
        : collect(StatusAspirasi::alur());
    $posisi = $alur->search($aspirasi->status);
    $persen = $alur->count() > 1 ? round($posisi / ($alur->count() - 1) * 100) : 100;
@endphp

<ol x-data="{ tampil: false }" x-intersect.once="tampil = true"
    {{ $attributes->class('relative grid gap-0') }}
    style="--progres: {{ $persen }}%">
    {{-- Garis dasar + garis progres --}}
    <span aria-hidden="true" class="absolute top-3 bottom-3 left-[15px] w-0.5 rounded-full bg-line"></span>
    <span aria-hidden="true"
          class="absolute top-3 left-[15px] w-0.5 origin-top rounded-full {{ $ditolak ? 'bg-bad' : 'bg-primary' }} transition-[height] duration-700 ease-(--ease-out) motion-reduce:transition-none"
          x-bind:style="tampil ? 'height: calc((100% - 1.5rem) * {{ $persen / 100 }})' : 'height: 0'"
          style="height: calc((100% - 1.5rem) * {{ $persen / 100 }})"></span>

    @foreach ($alur as $i => $tahap)
        @php
            $catatan = $riwayat->get($tahap->value);
            $selesai = $i < $posisi;
            $aktif = $i === $posisi;
            $warna = $tahap === StatusAspirasi::Ditolak ? 'bad' : 'primary';
        @endphp
        <li class="relative flex gap-4 pb-7 last:pb-0" @if ($aktif) aria-current="step" @endif>
            <span @class([
                'relative z-10 grid size-8 shrink-0 place-items-center rounded-full border-2 text-sm font-bold transition-colors duration-500',
                'border-primary bg-primary text-on-primary' => $selesai && $warna === 'primary',
                'border-primary bg-surface text-primary ring-4 ring-primary-soft' => $aktif && $warna === 'primary',
                'border-bad bg-bad text-white ring-4 ring-bad-soft' => $warna === 'bad',
                'border-line-strong bg-surface text-ink-muted' => ! $selesai && ! $aktif,
            ])>
                @if ($selesai)
                    <x-ikon name="centang" class="size-4" />
                @elseif ($warna === 'bad')
                    <x-ikon name="silang" class="size-4" />
                @else
                    {{ $i + 1 }}
                @endif
            </span>
            <div class="min-w-0 pt-0.5">
                <p @class(['font-semibold leading-snug', 'text-ink-muted' => ! $selesai && ! $aktif])>
                    {{ $tahap->label() }}
                    @if ($aktif)
                        <span class="sr-only">(status saat ini)</span>
                    @endif
                </p>
                @if ($catatan)
                    <p class="mt-0.5 text-sm text-ink-muted">
                        <time datetime="{{ $catatan->created_at?->toIso8601String() }}">{{ $catatan->created_at?->translatedFormat('d F Y, H.i') }}</time>
                    </p>
                    @if ($catatan->keterangan_publik)
                        <p class="mt-2 rounded-2xl bg-surface-2 px-4 py-3 text-[0.95rem] leading-relaxed">{{ $catatan->keterangan_publik }}</p>
                    @endif
                @else
                    <p class="mt-0.5 text-sm text-ink-muted">Menunggu</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
