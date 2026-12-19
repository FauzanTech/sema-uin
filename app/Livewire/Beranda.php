<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

/**
 * Halaman beranda. Tahap 3: kerangka hero saja untuk menguji layout.
 * Statistik, aspirasi, regulasi, dan agenda dibangun di Tahap 4a.
 */
#[Layout('components.layouts.app')]
class Beranda extends Component
{
    public function render()
    {
        return view('livewire.beranda');
    }
}
