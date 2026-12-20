<?php

namespace App\Models;

use App\Observers\KonversiGambarWebp;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[ObservedBy(KonversiGambarWebp::class)]
class GaleriFoto extends Model
{
    public const KOLOM_GAMBAR = ['path' => 'galeri'];

    protected $table = 'galeri_foto';

    protected $fillable = ['galeri_id', 'path', 'alt_text', 'caption', 'urutan'];

    public function galeri(): BelongsTo
    {
        return $this->belongsTo(Galeri::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk('public')->url($this->path));
    }
}
