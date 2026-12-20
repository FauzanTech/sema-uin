<?php

namespace App\Models;

use App\Enums\JenisLaporan;
use App\Models\Concerns\SlugOtomatis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanKinerja extends Model
{
    use HasFactory, SlugOtomatis;

    protected $table = 'laporan_kinerja';

    protected $fillable = [
        'periode_id', 'jenis', 'judul', 'slug', 'semester', 'ringkasan', 'file_path', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisLaporan::class,
            'published_at' => 'datetime',
            'semester' => 'integer',
            'jumlah_unduh' => 'integer',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function proker(): HasMany
    {
        return $this->hasMany(PengawasanProker::class);
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
