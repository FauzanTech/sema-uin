<?php

use App\Support\Html;

it('membuang skrip, atribut event, dan tautan javascript', function () {
    $hasil = Html::bersihkan('<p onclick="x()">Halo <script>alert(1)</script><a href="javascript:alert(1)">a</a> <iframe src="//x"></iframe><img src="https://x.id/a.png" onerror="y"></p>');

    expect($hasil)->not->toContain('script')->not->toContain('onclick')->not->toContain('javascript:')
        ->not->toContain('iframe')->not->toContain('onerror')
        ->toContain('Halo')->toContain('loading="lazy"');
});

it('mempertahankan format aman', function () {
    expect(Html::bersihkan('<h3>Judul</h3><ul><li><strong>Satu</strong></li></ul><a href="https://kampus.ac.id">tautan</a>'))
        ->toContain('<h3>Judul</h3>')->toContain('<strong>Satu</strong>')->toContain('rel="noopener noreferrer"');
});
