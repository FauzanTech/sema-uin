<?php

namespace App\Models;

use Database\Factories\KomisiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komisi extends Model
{
    /** @use HasFactory<KomisiFactory> */
    use HasFactory;

    protected $table = 'komisi';

    protected $fillable = ['nama', 'singkatan', 'slug', 'deskripsi', 'urutan'];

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
