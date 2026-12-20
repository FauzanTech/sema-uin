<?php

namespace App\Models;

use Database\Factories\PeriodeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Periode extends Model
{
    /** @use HasFactory<PeriodeFactory> */
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = [
        'nama', 'slug', 'tema', 'mulai', 'selesai', 'is_aktif',
        'sambutan_ketua', 'foto_bersama_path', 'foto_bersama_caption',
    ];

    protected function casts(): array
    {
        return [
            'mulai' => 'date',
            'selesai' => 'date',
            'is_aktif' => 'boolean',
        ];
    }

    public function keanggotaan(): HasMany
    {
        return $this->hasMany(Keanggotaan::class);
    }

    public function sidang(): HasMany
    {
        return $this->hasMany(Sidang::class);
    }

    public function scopeAktif(Builder $query): void
    {
        $query->where('is_aktif', true);
    }

    /** Periode aktif; bila belum ada yang ditandai, pakai periode terbaru. */
    public static function berjalan(): ?self
    {
        return static::query()->aktif()->first()
            ?? static::query()->latest('mulai')->first();
    }

    protected function fotoBersamaUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto_bersama_path
            ? Storage::disk('public')->url($this->foto_bersama_path)
            : null);
    }
}
