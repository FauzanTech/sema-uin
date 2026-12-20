<?php

namespace App\Models;

use App\Models\Concerns\SlugOtomatis;
use App\Observers\BersihkanCachePublik;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy(BersihkanCachePublik::class)]
class Galeri extends Model
{
    use HasFactory, SlugOtomatis;

    protected $table = 'galeri';

    protected $fillable = ['judul', 'slug', 'tanggal', 'deskripsi', 'sidang_id', 'published_at'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function foto(): HasMany
    {
        return $this->hasMany(GaleriFoto::class)->orderBy('urutan');
    }

    public function sampul(): HasOne
    {
        return $this->hasOne(GaleriFoto::class)->ofMany(['urutan' => 'min', 'id' => 'min']);
    }

    public function sidang(): BelongsTo
    {
        return $this->belongsTo(Sidang::class);
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }
}
