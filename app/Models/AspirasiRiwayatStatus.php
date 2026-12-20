<?php

namespace App\Models;

use App\Enums\StatusAspirasi;
use Database\Factories\AspirasiRiwayatStatusFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sumber timeline publik. user_id hanya untuk internal, tidak ditampilkan publik.
 */
class AspirasiRiwayatStatus extends Model
{
    /** @use HasFactory<AspirasiRiwayatStatusFactory> */
    use HasFactory;

    protected $table = 'aspirasi_riwayat_status';

    public const UPDATED_AT = null;

    protected $fillable = ['aspirasi_id', 'status_dari', 'status_ke', 'keterangan_publik', 'user_id', 'created_at'];

    protected $hidden = ['user_id'];

    protected function casts(): array
    {
        return [
            'status_dari' => StatusAspirasi::class,
            'status_ke' => StatusAspirasi::class,
            'created_at' => 'datetime',
        ];
    }

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }
}
