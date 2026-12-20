<?php

namespace App\Actions\Aspirasi;

use App\Enums\StatusAspirasi;
use App\Models\Aspirasi;
use App\Models\AspirasiRiwayatStatus;
use App\Models\Periode;
use App\Models\User;
use App\Services\StatistikService;
use Illuminate\Support\Facades\DB;

/**
 * Mengubah status aspirasi. Dalam satu transaksi:
 *  - kolom status di tabel aspirasi (otomatis tercatat di activity_log beserta pelakunya),
 *  - satu baris riwayat_status (sumber timeline publik, tanpa nama admin).
 */
class UbahStatusAspirasi
{
    public function __construct(private StatistikService $statistik) {}

    public function handle(Aspirasi $aspirasi, StatusAspirasi $status, ?string $keteranganPublik = null, ?User $oleh = null): Aspirasi
    {
        if ($aspirasi->status === $status && blank($keteranganPublik)) {
            return $aspirasi;
        }

        DB::transaction(function () use ($aspirasi, $status, $keteranganPublik, $oleh) {
            $dari = $aspirasi->status;

            $aspirasi->forceFill([
                'status' => $status,
                'status_changed_at' => now(),
            ])->save();

            AspirasiRiwayatStatus::create([
                'aspirasi_id' => $aspirasi->id,
                'status_dari' => $dari,
                'status_ke' => $status,
                'keterangan_publik' => filled($keteranganPublik) ? trim(strip_tags($keteranganPublik)) : self::keteranganBawaan($status),
                'user_id' => $oleh?->id,
                'created_at' => now(),
            ]);
        });

        if ($periode = Periode::berjalan()) {
            $this->statistik->lupakan($periode);
        }

        return $aspirasi;
    }

    public static function keteranganBawaan(StatusAspirasi $status): string
    {
        return match ($status) {
            StatusAspirasi::Diterima => 'Aspirasi diterima dan diteruskan ke komisi terkait.',
            StatusAspirasi::Dikaji => 'Komisi sedang mengkaji aspirasi dan menghimpun data pendukung.',
            StatusAspirasi::Ditindaklanjuti => 'Aspirasi telah disampaikan kepada pihak terkait dan sedang dikawal.',
            StatusAspirasi::Selesai => 'Tindak lanjut telah terealisasi. Terima kasih telah bersuara.',
            StatusAspirasi::Ditolak => 'Aspirasi berada di luar kewenangan SEMA dan diarahkan ke unit yang berwenang.',
        };
    }
}
