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

    /** Bidang bila ada di dalam kurung, selain itu nama komisi apa adanya. */
    public function judulSingkat(): string
    {
        [$nama, $bidang] = $this->namaDanBidang();

        return $bidang ?? $nama;
    }

    /** Ikon <x-ikon> berdasarkan bidang kerja komisi. */
    public function ikon(): string
    {
        $nama = mb_strtolower($this->nama);

        return match (true) {
            str_contains($nama, 'disiplin') => 'perisai',
            str_contains($nama, 'aspirasi') => 'megafon',
            str_contains($nama, 'kebijakan'), str_contains($nama, 'hukum') => 'timbangan',
            str_contains($nama, 'pengawasan') => 'mata',
            default => 'grup',
        };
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
