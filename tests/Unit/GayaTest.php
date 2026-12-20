<?php

use App\Support\Gaya;

it('memiringkan huruf awal kata pertama dan terakhir', function () {
    expect((string) Gaya::judul('Kalender Kegiatan'))->toBe('<em>K</em>alender <em>K</em>egiatan');
});

it('mendukung penanda bintang dan tetap meng-escape HTML', function () {
    expect((string) Gaya::judul('Arsip *regulasi* <script>'))->toBe('Arsip <em>regulasi</em> &lt;script&gt;');
});
