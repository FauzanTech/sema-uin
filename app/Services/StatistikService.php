<?php

namespace App\Services;

use App\Enums\StatusAspirasi;
use App\Enums\StatusRegulasi;
use App\Enums\StatusSidang;
use App\Models\Aspirasi;
use App\Models\Periode;
use App\Models\Regulasi;
use App\Models\Sidang;
use Illuminate\Support\Facades\Cache;

/**
 * Angka statistik beranda, dihitung per periode kepengurusan.
 * Di-cache 10 menit: angka publik tidak perlu real-time dan query COUNT
 * tidak perlu dijalankan di setiap kunjungan.
 */
class StatistikService
{
    public const TTL = 600;

    /**
     * @return array{aspirasi_masuk:int, aspirasi_ditindaklanjuti:int, regulasi_terbit:int, sidang_digelar:int}
     */
    public function beranda(?Periode $periode): array
    {
        if (! $periode) {
            return ['aspirasi_masuk' => 0, 'aspirasi_ditindaklanjuti' => 0, 'regulasi_terbit' => 0, 'sidang_digelar' => 0];
        }

        return Cache::remember($this->kunci($periode), self::TTL, function () use ($periode) {
            $rentang = [$periode->mulai->copy()->startOfDay(), $periode->selesai->copy()->endOfDay()];

            return [
                'aspirasi_masuk' => Aspirasi::query()
                    ->whereBetween('created_at', $rentang)
                    ->count(),

                'aspirasi_ditindaklanjuti' => Aspirasi::query()
                    ->whereBetween('created_at', $rentang)
                    ->whereIn('status', StatusAspirasi::sudahDitindaklanjuti())
                    ->count(),

                'regulasi_terbit' => Regulasi::query()
                    ->publik()
                    ->whereIn('status', StatusRegulasi::ditetapkan())
                    ->whereBetween('tanggal_ditetapkan', $rentang)
                    ->count(),

                'sidang_digelar' => Sidang::query()
                    ->where('periode_id', $periode->id)
                    ->where('status', StatusSidang::Selesai)
                    ->count(),
            ];
        });
    }

    public function lupakan(Periode $periode): void
    {
        Cache::forget($this->kunci($periode));
    }

    private function kunci(Periode $periode): string
    {
        return "statistik.beranda.periode.{$periode->id}";
    }
}
