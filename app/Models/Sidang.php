<?php

namespace App\Models;

use App\Enums\JenisSidang;
use App\Enums\StatusSidang;
use App\Models\Concerns\SlugOtomatis;
use App\Observers\BersihkanCachePublik;
use Database\Factories\SidangFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy(BersihkanCachePublik::class)]
class Sidang extends Model
{
    /** @use HasFactory<SidangFactory> */
    use HasFactory, SlugOtomatis;

    protected $table = 'sidang';

    protected $fillable = [
        'judul', 'slug', 'jenis', 'periode_id', 'komisi_id', 'mulai_at', 'selesai_at',
        'lokasi', 'agenda', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'jenis' => JenisSidang::class,
            'status' => StatusSidang::class,
            'mulai_at' => 'datetime',
            'selesai_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function komisi(): BelongsTo
    {
        return $this->belongsTo(Komisi::class);
    }

    public function regulasi(): HasMany
    {
        return $this->hasMany(Regulasi::class);
    }

    public function notulensi(): HasOne
    {
        return $this->hasOne(Notulensi::class);
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class);
    }

    public function scopeArsip(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('status', StatusSidang::Selesai)
            ->orWhere('mulai_at', '<', now()->startOfDay()))
            ->orderByDesc('mulai_at');
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    /** Agenda yang belum lewat dan tidak dibatalkan/ditunda. */
    public function scopeMendatang(Builder $query): void
    {
        $query->whereIn('status', [StatusSidang::Dijadwalkan, StatusSidang::Berlangsung])
            ->where('mulai_at', '>=', now()->startOfDay())
            ->orderBy('mulai_at');
    }
}
