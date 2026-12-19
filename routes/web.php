<?php

use App\Livewire\Beranda;
use Illuminate\Support\Facades\Route;

/*
| Route publik. Daftar lengkap & rencana: docs/routes-components.md
| Panel admin (/admin) didaftarkan oleh Filament (AdminPanelProvider).
*/

Route::get('/', Beranda::class)->name('beranda');
