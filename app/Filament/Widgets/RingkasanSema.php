<?php

namespace App\Filament\Widgets;

use App\Enums\StatusAspirasi;
use App\Enums\StatusRegulasi;
use App\Filament\Resources\Aspirasi\AspirasiResource;
use App\Models\Regulasi;
use App\Models\Sidang;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanSema extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Mengikuti cakupan resource: Admin Komisi hanya menghitung komisinya.
        $aspirasi = fn () => AspirasiResource::getEloquentQuery();

        $tren = collect(range(6, 0))->map(fn ($i) => $aspirasi()->whereDate('created_at', now()->subDays($i))->count())->all();

        return [
            Stat::make('Aspirasi baru', $aspirasi()->where('status', StatusAspirasi::Diterima)->count())
                ->description('Menunggu dikaji')->color('warning')->chart($tren)
                ->url(AspirasiResource::getUrl('index', ['tab' => StatusAspirasi::Diterima->value])),
            Stat::make('Sedang dikaji / dikawal', $aspirasi()->whereIn('status', [StatusAspirasi::Dikaji, StatusAspirasi::Ditindaklanjuti])->count())
                ->color('info'),
            Stat::make('Regulasi berlaku', Regulasi::query()->where('status', StatusRegulasi::Berlaku)->count())
                ->description(Regulasi::query()->whereDoesntHave('versi')->whereNotNull('tanggal_ditetapkan')->count().' belum punya PDF')
                ->color('success'),
            Stat::make('Sidang 30 hari ke depan', Sidang::query()->whereBetween('mulai_at', [now(), now()->addDays(30)])->count())
                ->color('primary'),
        ];
    }
}
