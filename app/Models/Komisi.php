<?php

namespace App\Models;

use App\Models\Concerns\SlugOtomatis;
use Database\Factories\KomisiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komisi extends Model
{
    /** @use HasFactory<KomisiFactory> */
    use HasFactory, SlugOtomatis;

    public const SUMBER_SLUG = 'nama';

    protected $table = 'komisi';

    protected $fillable = ['nama', 'singkatan', 'slug', 'deskripsi', 'tugas', 'urutan'];

    protected function casts(): array
    {
        return ['tugas' => 'array'];
    }

    /** "Komisi A (Hukum & Regulasi)" → ["Komisi A", "Hukum & Regulasi"]. */
    public function namaDanBidang(): array
    {
        if (preg_match('/^(.*?)\s*\((.+)\)\s*$/', $this->nama, $m)) {
            return [$m[1], $m[2]];
        }

        return [$this->nama, null];
    }

    public function sidang(): HasMany
    {
        return $this->hasMany(Sidang::class);
    }

    public function keanggotaan(): HasMany
    {
        return $this->hasMany(Keanggotaan::class);
    }

    public function aspirasi(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }

    public function regulasi(): HasMany
    {
        return $this->hasMany(Regulasi::class);
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
