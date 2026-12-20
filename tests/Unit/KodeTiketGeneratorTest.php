<?php

use App\Services\KodeTiketGenerator;

it('membuat kode dengan format ASP-YY-XXXXXX tanpa huruf yang mudah tertukar', function () {
    $generator = new KodeTiketGenerator;

    foreach (range(1, 200) as $_) {
        expect($generator->acak())->toMatch('/^ASP-\d{2}-[0-9A-HJKMNP-TV-Z]{6}$/');
    }
});

it('menormalisasi input pengguna', function () {
    expect(KodeTiketGenerator::normalisasi(' asp-26-7k4q o i '))->toBe('ASP-26-7K4Q01')
        ->and(KodeTiketGenerator::normalisasi('ASP-26-L0O9AB'))->toBe('ASP-26-1009AB');
});
