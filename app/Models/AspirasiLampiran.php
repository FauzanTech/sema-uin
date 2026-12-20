<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Lampiran aspirasi: hanya bisa dibuka admin, tidak pernah tampil publik. */
class AspirasiLampiran extends Model
{
    protected $table = 'aspirasi_lampiran';

    protected $fillable = ['aspirasi_id', 'file_path', 'mime', 'size'];

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }

    public function isGambar(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }
}
