<?php

namespace App\Models;

use App\Models\Concerns\SlugOtomatis;
use App\Observers\KonversiGambarWebp;
use Database\Factories\AnggotaFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[ObservedBy(KonversiGambarWebp::class)]
class Anggota extends Model
{
    /** @use HasFactory<AnggotaFactory> */
    use HasFactory, SlugOtomatis;

    public const SUMBER_SLUG = 'nama';

    public const KOLOM_GAMBAR = ['foto_path' => 'anggota'];

    protected $table = 'anggota';

    protected $fillable = [
        'nama', 'slug', 'fakultas_id', 'prodi', 'angkatan', 'foto_path', 'bio', 'instagram',
    ];

    public function fakultas(): BelongsTo
    {
        return $this->belongsTo(Fakultas::class);
    }

    public function keanggotaan(): HasMany
    {
        return $this->hasMany(Keanggotaan::class);
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto_path
            ? Storage::disk('public')->url($this->foto_path)
            : null);
    }

    /** Dua huruf inisial untuk avatar pengganti foto. */
    protected function inisial(): Attribute
    {
        return Attribute::get(function () {
            $kata = collect(explode(' ', Str::squish($this->nama)))
                ->reject(fn ($k) => in_array(Str::lower($k), ['muhammad', 'muh.', 'moh.', 'm.']))
                ->values();

            if ($kata->isEmpty()) {
                $kata = collect(explode(' ', $this->nama));
            }

            return Str::upper(Str::substr($kata->first(), 0, 1).Str::substr($kata->count() > 1 ? $kata->last() : '', 0, 1));
        });
    }
}
