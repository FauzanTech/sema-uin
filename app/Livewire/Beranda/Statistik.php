<?php

namespace App\Livewire\Beranda;

use App\Models\Periode;
use App\Services\StatistikService;
use Livewire\Attributes\Lazy;
use Livewire\Component;

/**
 * Statistik beranda, dimuat lazy (saat terlihat) agar render awal beranda
 * tidak menunggu query COUNT. Hasil di-cache 10 menit di StatistikService.
 */
#[Lazy]
class Statistik extends Component
{
    public ?int $periodeId = null;

    public function placeholder()
    {
        return view('livewire.beranda.statistik-placeholder');
    }

    public function render(StatistikService $statistik)
    {
        $periode = $this->periodeId ? Periode::find($this->periodeId) : null;

        return view('livewire.beranda.statistik', [
            'periode' => $periode,
            'angka' => $statistik->beranda($periode),
        ]);
    }
}
