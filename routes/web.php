<?php

use App\Http\Controllers\AdminDokumenController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\SitemapController;
use App\Livewire;
use Illuminate\Support\Facades\Route;

/*
| Route publik. Daftar lengkap & alasannya: docs/routes-components.md
| Panel admin (/admin) didaftarkan oleh Filament (AdminPanelProvider).
| Form Livewire dibatasi di dalam komponen (RateLimiter + HMAC IP), bukan di sini.
*/

Route::get('/', Livewire\Beranda::class)->name('beranda');

// Profil
Route::get('/tentang', Livewire\Tentang::class)->name('tentang');
Route::get('/struktur', Livewire\Struktur\Index::class)->name('struktur');
Route::get('/komisi/{komisi:slug}', Livewire\Komisi\Tampil::class)->name('komisi.tampil');
Route::get('/pengurus/{anggota:slug}', Livewire\Pengurus\Tampil::class)->name('pengurus.tampil');

// Aspirasi
Route::get('/aspirasi', Livewire\Aspirasi\Kirim::class)->name('aspirasi.kirim');
Route::get('/aspirasi/lacak', Livewire\Aspirasi\Lacak::class)->name('aspirasi.lacak');
Route::get('/aspirasi/ditindaklanjuti', Livewire\Aspirasi\Ditindaklanjuti::class)->name('aspirasi.publik');
Route::get('/aspirasi/ditindaklanjuti/{publicId}', Livewire\Aspirasi\TampilPublik::class)
    ->where('publicId', '[0-9A-HJKMNP-TV-Za-hjkmnp-tv-z]{26}')
    ->name('aspirasi.publik.tampil');

// Regulasi & dokumen
Route::get('/regulasi', Livewire\Regulasi\Arsip::class)->name('regulasi.index');
Route::get('/regulasi/{regulasi:slug}', Livewire\Regulasi\Tampil::class)->name('regulasi.tampil');

Route::middleware('throttle:unduh')->controller(DokumenController::class)->group(function () {
    Route::get('/regulasi/{regulasi:slug}/pratinjau/{versi?}', 'pratinjau')->whereNumber('versi')->name('regulasi.pratinjau');
    Route::get('/regulasi/{regulasi:slug}/unduh/{versi?}', 'unduh')->whereNumber('versi')->name('regulasi.unduh');
    Route::get('/laporan/{laporan:slug}/unduh', 'laporan')->name('laporan.unduh');
    Route::get('/sidang/{sidang:slug}/notulensi.pdf', 'notulensi')->name('notulensi.unduh');
});

// Sidang, pengawasan, berita
Route::get('/sidang', Livewire\Sidang\Index::class)->name('sidang.index');
Route::get('/sidang/{sidang:slug}', Livewire\Sidang\Tampil::class)->name('sidang.tampil');
Route::get('/pengawasan', Livewire\Pengawasan\Index::class)->name('pengawasan');
Route::get('/berita', Livewire\Berita\Index::class)->name('berita.index');
Route::get('/berita/{berita:slug}', Livewire\Berita\Tampil::class)->name('berita.tampil');

// Lainnya
Route::get('/rekrutmen', Livewire\Rekrutmen\Index::class)->name('rekrutmen.index');
Route::get('/rekrutmen/{rekrutmen:slug}/daftar', Livewire\Rekrutmen\Daftar::class)->name('rekrutmen.daftar');
Route::get('/galeri', Livewire\Galeri\Index::class)->name('galeri.index');
Route::get('/galeri/{galeri:slug}', Livewire\Galeri\Tampil::class)->name('galeri.tampil');
Route::get('/kontak', Livewire\Kontak::class)->name('kontak');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Berkas privat untuk admin (di luar panel Filament, tetap memakai sesi login yang sama).
Route::middleware('auth')->prefix('admin/berkas')->controller(AdminDokumenController::class)->group(function () {
    Route::get('/lampiran/{lampiran}', 'lampiran')->name('admin.lampiran');
    Route::get('/cv/{pendaftar}', 'cv')->name('admin.cv');
    Route::get('/regulasi-versi/{versi}', 'versi')->name('admin.versi');
});
