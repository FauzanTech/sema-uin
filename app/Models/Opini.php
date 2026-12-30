<?php

namespace App\Models;

use App\Enums\StatusOpini;
use App\Models\Concerns\SlugOtomatis;
use App\Observers\BersihkanCachePublik;
use App\Observers\KonversiGambarWebp;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Rubrik Opini: tulisan mahasiswa. Kiriman publik selalu masuk sebagai
 * "menunggu" dan baru tampil setelah diterbitkan admin.
 */
#[ObservedBy([BersihkanCachePublik::class, KonversiGambarWebp::class])]
class Opini extends Model
{
    use HasFactory, SlugOtomatis, SoftDeletes;

    public const KOLOM_GAMBAR = ['foto_path' => 'opini'];

    public const KATEGORI = [
        'Hak Asasi', 'Hukum', 'Islam', 'Kampus', 'Kebijakan Publik',
        'Mahasiswa', 'Organisasi', 'Pendidikan', 'Politik', 'Sosial',
    ];

    protected $table = 'opini';

    protected $fillable = [
        'judul', 'slug', 'penulis', 'keterangan_penulis', 'kontak_penulis', 'kategori',
        'ringkasan', 'isi', 'foto_path', 'naskah_path', 'status', 'published_at',
    ];

    protected $hidden = ['kontak_penulis', 'naskah_path'];

    protected function casts(): array
    {
        return [
            'status' => StatusOpini::class,
            'published_at' => 'datetime',
            'dibaca' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Opini $opini) {
            if ($opini->status === StatusOpini::Terbit && ! $opini->published_at) {
                $opini->published_at = now();
            }
        });
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->where('status', StatusOpini::Terbit)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeCari(Builder $query, ?string $kata): void
    {
        $kata = trim((string) $kata);

        if ($kata !== '') {
            $query->where(fn (Builder $q) => $q
                ->where('judul', 'like', "%{$kata}%")
                ->orWhere('penulis', 'like', "%{$kata}%")
                ->orWhere('ringkasan', 'like', "%{$kata}%"));
        }
    }

    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->foto_path ? Storage::disk('public')->url($this->foto_path) : null);
    }

    public function menitBaca(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->isi)) / 200));
    }

    public function ringkasanAtauPotongan(int $panjang = 160): string
    {
        return Str::limit($this->ringkasan ?: trim(strip_tags((string) $this->isi)), $panjang);
    }
}
