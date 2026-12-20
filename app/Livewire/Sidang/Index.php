<?php

namespace App\Livewire\Sidang;

use App\Enums\JenisSidang;
use App\Models\Sidang;
use Carbon\CarbonImmutable;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Jadwal sidang & rapat: tampilan kalender bulanan (seperti referensi
 * "Kalender Kegiatan") dan daftar (mendatang / arsip).
 */
#[Layout('components.layouts.app')]
class Index extends Component
{
    use WithPagination;

    #[Url(except: 'kalender')]
    public string $tampilan = 'kalender';

    #[Url(except: '')]
    public string $jenis = '';

    #[Url(except: '')]
    public string $bulan = '';

    public ?string $tanggalDipilih = null;

    public function mount(): void
    {
        if (! preg_match('/^\d{4}-\d{2}$/', $this->bulan)) {
            $this->bulan = '';
        }
    }

    public function setTampilan(string $t): void
    {
        $this->tampilan = in_array($t, ['kalender', 'mendatang', 'arsip'], true) ? $t : 'kalender';
        $this->resetPage();
    }

    public function updatedJenis(): void
    {
        $this->resetPage();
    }

    public function geserBulan(int $arah): void
    {
        $this->bulan = $this->bulanAktif()->addMonths($arah)->format('Y-m');
        $this->tanggalDipilih = null;
    }

    public function bulanIni(): void
    {
        $this->bulan = '';
        $this->tanggalDipilih = now()->toDateString();
    }

    public function pilihTanggal(string $tanggal): void
    {
        $this->tanggalDipilih = $this->tanggalDipilih === $tanggal ? null : $tanggal;
    }

    public function bulanAktif(): CarbonImmutable
    {
        return $this->bulan
            ? CarbonImmutable::createFromFormat('Y-m-d', $this->bulan.'-01')->startOfMonth()
            : CarbonImmutable::now()->startOfMonth();
    }

    #[Computed]
    public function kalender(): array
    {
        $awal = $this->bulanAktif();
        $mulaiGrid = $awal->startOfWeek(CarbonImmutable::MONDAY);
        $akhirGrid = $awal->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);

        $sidang = $this->query()
            ->whereBetween('mulai_at', [$mulaiGrid->startOfDay(), $akhirGrid->endOfDay()])
            ->orderBy('mulai_at')
            ->get()
            ->groupBy(fn (Sidang $s) => $s->mulai_at->toDateString());

        $hari = [];
        for ($d = $mulaiGrid; $d->lte($akhirGrid); $d = $d->addDay()) {
            $hari[] = [
                'tanggal' => $d,
                'diBulanIni' => $d->month === $awal->month,
                'sidang' => $sidang->get($d->toDateString(), collect()),
            ];
        }

        return ['bulan' => $awal, 'hari' => $hari, 'semua' => $sidang->flatten()];
    }

    private function query()
    {
        return Sidang::query()
            ->terbit()
            ->with(['komisi:id,singkatan', 'notulensi' => fn ($q) => $q->terbit()->select('id', 'sidang_id', 'published_at')])
            ->when(JenisSidang::tryFrom($this->jenis), fn ($q, $j) => $q->where('jenis', $j));
    }

    public function render()
    {
        $daftar = match ($this->tampilan) {
            'mendatang' => $this->query()->mendatang()->paginate(10),
            'arsip' => $this->query()->arsip()->paginate(10),
            default => null,
        };

        return view('livewire.sidang.index', ['daftar' => $daftar])->layoutData([
            'title' => 'Sidang & Rapat',
            'description' => 'Kalender sidang pleno, sidang umum, rapat komisi, dan rapat dengar pendapat Senat Mahasiswa, lengkap dengan agenda dan notulensi.',
        ]);
    }
}
