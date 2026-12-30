<?php

namespace App\Models;

use App\Observers\KonversiGambarWebp;
use Database\Factories\PeriodeFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[ObservedBy(KonversiGambarWebp::class)]
class Periode extends Model
{
    /** @use HasFactory<PeriodeFactory> */
    use HasFactory;

    public const KOLOM_GAMBAR = ['foto_bersama_path' => 'periode'];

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

    protected static function booted(): void
    {
        // Hanya satu periode aktif.
        static::saved(function (Periode $periode) {
            if ($periode->is_aktif && ($periode->wasRecentlyCreated || $periode->wasChanged('is_aktif'))) {
                static::query()->whereKeyNot($periode->id)->where('is_aktif', true)->update(['is_aktif' => false]);
            }
        });
    }

    public function keanggotaan(): HasMany
    {
        return $this->hasMany(Keanggotaan::class);
    }

    public function sidang(): HasMany
    {
        return $this->hasMany(Sidang::class);
    }

    public function laporanKinerja(): HasMany
    {
        return $this->hasMany(LaporanKinerja::class);
    }

    public function pengawasanProker(): HasMany
    {
        return $this->hasMany(PengawasanProker::class);
    }

    public function rekrutmen(): HasMany
    {
        return $this->hasMany(Rekrutmen::class);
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
