<?php

namespace App\Models;

use App\Enums\JenisRegulasi;
use App\Enums\StatusRegulasi;
use Database\Factories\RegulasiFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Regulasi extends Model
{
    /** @use HasFactory<RegulasiFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'regulasi';

    protected $fillable = [
        'jenis', 'nomor', 'tahun', 'judul', 'slug', 'ringkasan', 'status',
        'tanggal_ditetapkan', 'komisi_id', 'sidang_id', 'published_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisRegulasi::class,
            'status' => StatusRegulasi::class,
            'tanggal_ditetapkan' => 'date',
            'published_at' => 'datetime',
            'tahun' => 'integer',
            'jumlah_unduh' => 'integer',
        ];
    }

    public function komisi(): BelongsTo
    {
        return $this->belongsTo(Komisi::class);
    }

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }

    /** Hanya yang sudah dipublikasikan dan bukan draf internal. */
    public function scopePublik(Builder $query): void
    {
        $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('status', '!=', StatusRegulasi::Draf);
    }

    /**
     * Pencarian judul & ringkasan. FULLTEXT di MySQL/MariaDB, LIKE di SQLite (test).
     */
    public function scopeCari(Builder $query, ?string $kata): void
    {
        $kata = trim((string) $kata);

        if ($kata === '') {
            return;
        }

        if ($query->getConnection()->getDriverName() === 'sqlite') {
            $query->where(fn (Builder $q) => $q
                ->where('judul', 'like', "%{$kata}%")
                ->orWhere('ringkasan', 'like', "%{$kata}%"));

            return;
        }

        $query->whereFullText(['judul', 'ringkasan'], $kata);
    }
}
