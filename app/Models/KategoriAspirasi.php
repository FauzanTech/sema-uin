<?php

namespace App\Models;

use Database\Factories\KategoriAspirasiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriAspirasi extends Model
{
    /** @use HasFactory<KategoriAspirasiFactory> */
    use HasFactory;

    protected $table = 'kategori_aspirasi';

    protected $fillable = ['nama', 'slug', 'komisi_default_id', 'is_aktif'];

    protected function casts(): array
    {
        return ['is_aktif' => 'boolean'];
    }

    public function komisiDefault(): BelongsTo
    {
        return $this->belongsTo(Komisi::class, 'komisi_default_id');
    }

    public function aspirasi(): HasMany
    {
        return $this->hasMany(Aspirasi::class, 'kategori_id');
    }
}
