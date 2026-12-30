<?php

it('menampilkan beranda dengan layout utama', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<html lang="id">', false)
        ->assertSee('Lewati ke konten utama')
        ->assertSee('id="konten"', false)
        ->assertSee('aria-label="Menu utama"', false)
        ->assertSee('id="menu-mobile"', false)
        ->assertSee(config('sema.nama'))
        ->assertSee('https://wa.me/'.config('sema.kontak.whatsapp'), false);
});

it('memasang skrip dark mode sebelum stylesheet agar tidak berkedip', function () {
    $html = $this->get('/')->getContent();

    $skrip = strpos($html, "localStorage.getItem('theme')");
    $font = strpos($html, 'fonts.bunny.net/css');

    expect($skrip)->not->toBeFalse()
        ->and($font)->not->toBeFalse()
        ->and($skrip)->toBeLessThan($font);
});

it('memuat Livewire lewat bundel Vite, bukan auto-inject', function () {
    $this->get('/')
        ->assertSee('livewireScriptConfig', false)
        ->assertDontSee('livewire.min.js', false);
});

it('menulis meta SEO dan Open Graph', function () {
    $this->get('/')
        ->assertSee('<meta name="description"', false)
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('property="og:title"', false);
});

it('menandai menu aktif dengan aria-current', function () {
    $this->get('/')
        ->assertSee('aria-current="page"', false);
});

it('memasang splash sekali per sesi dan melewatinya untuk reduced-motion', function () {
    $html = $this->get('/')->getContent();

    expect($html)->toContain('class="splash-layar"')
        ->toContain("sessionStorage.getItem('sema-splash')")
        ->toContain('prefers-reduced-motion: reduce');
});
