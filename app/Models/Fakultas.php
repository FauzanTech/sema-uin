<?php

namespace App\Models;

use App\Models\Concerns\SlugOtomatis;
use Database\Factories\FakultasFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Unit asal mahasiswa. SEMA-FSH bekerja di tingkat fakultas, jadi isinya
 * program studi (HTN, HKI, ...); di antarmuka selalu berlabel "Program studi".
 */
class Fakultas extends Model
{
    /** @use HasFactory<FakultasFactory> */
    use HasFactory, SlugOtomatis;

    public const SUMBER_SLUG = 'nama';

    protected $table = 'fakultas';

    protected $fillable = ['nama', 'singkatan', 'slug'];

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class);
    }

    public function aspirasi(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }
}
