{{--
    Kotak-kotak dekoratif ala referensi (pixel blocks), posisi acak tetapi
    deterministik (seed) supaya tidak berubah tiap render/morph Livewire.
--}}
@props(['seed' => 1, 'jumlah' => 14, 'area' => 'kanan', 'warna' => null])

@php
    mt_srand(crc32((string) $seed));
    $kotak = [];
    for ($i = 0; $i < $jumlah; $i++) {
        $x = match ($area) {
            'kiri' => mt_rand(0, 40),
            'penuh' => mt_rand(0, 95),
            default => mt_rand(45, 98),
        };
        $kotak[] = [
            's' => [18, 28, 40, 56, 72][mt_rand(0, 4)],
            'x' => $x,
            'y' => mt_rand(0, 92),
            'o' => mt_rand(4, 16) / 100,
        ];
    }
    mt_srand();
@endphp

<div aria-hidden="true" {{ $attributes->class('piksel') }} @if ($warna) style="--warna: {{ $warna }}" @endif>
    @foreach ($kotak as $k)
        <span style="--s: {{ $k['s'] }}px; --x: {{ $k['x'] }}%; --y: {{ $k['y'] }}%; --o: {{ $k['o'] }}"></span>
    @endforeach
</div>
