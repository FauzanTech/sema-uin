<?php

namespace App\Models;

use App\Enums\JabatanAnggota;
use Database\Factories\KeanggotaanFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keanggotaan extends Model
{
    /** @use HasFactory<KeanggotaanFactory> */
    use HasFactory;

    protected $table = 'keanggotaan';

    protected $fillable = ['anggota_id', 'periode_id', 'komisi_id', 'jabatan', 'urutan'];

    protected function casts(): array
    {
        return [
            'jabatan' => JabatanAnggota::class,
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function komisi(): BelongsTo
    {
        return $this->belongsTo(Komisi::class);
    }

    public function scopePimpinan(Builder $query): void
    {
        $query->whereIn('jabatan', JabatanAnggota::pimpinan());
    }
}
