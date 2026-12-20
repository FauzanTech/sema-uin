{{--
    Potret besar pengurus. Dengan foto: hitam-putih lalu berwarna saat kartu
    induk (.group) di-hover. Tanpa foto: poster inisial + siluet + piksel,
    warna latar ditentukan dari nama supaya bervariasi tapi konsisten.
    Ukuran & rasio diatur dari luar lewat class (mis. aspect-[3/4] w-full).
--}}
@props([
    'anggota',
    'warnai' => true,   // false = foto selalu berwarna
    'eager' => false,
])

@php
    $palet = [
        ['#0F5132', '#5EE08F'], ['#14532D', '#F5C542'], ['#1B3A2A', '#86EFAC'],
        ['#0B3D26', '#FCD34D'], ['#183D2B', '#A7F3D0'], ['#102B1E', '#F5C542'],
    ];
    [$latar, $aksen] = $palet[crc32($anggota->slug ?? $anggota->nama) % count($palet)];
@endphp

<div {{ $attributes->class('@container relative isolate overflow-hidden bg-surface-2') }}>
    @if ($anggota->foto_url)
        <img src="{{ $anggota->foto_url }}" alt="Foto {{ $anggota->nama }}"
             loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async"
             @class([
                 'absolute inset-0 size-full object-cover object-top transition-[filter,transform] duration-700 ease-(--ease-out)',
                 'grayscale group-hover:grayscale-0 group-hover:scale-[1.04] motion-reduce:group-hover:scale-100' => $warnai,
             ])>
    @else
        <div role="img" aria-label="Foto {{ $anggota->nama }} belum tersedia" class="absolute inset-0" style="background: linear-gradient(160deg, {{ $latar }}, #050E09 85%)">
            <x-piksel :seed="$anggota->slug" :jumlah="7" area="penuh" :warna="$aksen" />
            <span aria-hidden="true" class="absolute -top-[0.12em] -left-[0.04em] font-display text-[clamp(6rem,22cqw,14rem)] leading-none font-black tracking-[-0.06em] opacity-25 transition-transform duration-700 group-hover:translate-x-2" style="color: {{ $aksen }}">{{ $anggota->inisial }}</span>
            {{-- Siluet generik kepala & bahu, menandai slot foto --}}
            <svg aria-hidden="true" viewBox="0 0 200 220" class="absolute bottom-0 left-1/2 h-[78%] -translate-x-1/2 text-white/[.13] transition-transform duration-700 ease-(--ease-out) group-hover:-translate-y-1.5 group-hover:scale-[1.03]" fill="currentColor">
                <circle cx="100" cy="72" r="44"/>
                <path d="M100 126c-50 0-84 30-92 94h184c-8-64-42-94-92-94z"/>
            </svg>
        </div>
    @endif
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/75 to-transparent"></div>
    {{ $slot }}
</div>
