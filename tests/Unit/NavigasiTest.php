<?php

use App\Support\Navigasi;
use Illuminate\Http\Request;

function bukaPath(string $path): void
{
    app()->instance('request', Request::create($path));
}

it('menandai beranda hanya di root', function () {
    bukaPath('/');
    expect(Navigasi::aktif(['path' => '/']))->toBeTrue();

    bukaPath('/regulasi');
    expect(Navigasi::aktif(['path' => '/']))->toBeFalse();
});

it('menandai menu induk untuk halaman turunannya', function () {
    bukaPath('/regulasi/peraturan-tata-tertib');

    expect(Navigasi::aktif(['path' => '/regulasi']))->toBeTrue()
        ->and(Navigasi::aktif(['path' => '/sidang']))->toBeFalse();
});

it('memakai pencocokan persis untuk item exact', function () {
    bukaPath('/aspirasi/lacak');

    expect(Navigasi::aktif(['path' => '/aspirasi', 'exact' => true]))->toBeFalse()
        ->and(Navigasi::aktif(['path' => '/aspirasi/lacak']))->toBeTrue();
});
