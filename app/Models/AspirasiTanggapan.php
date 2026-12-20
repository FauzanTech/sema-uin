<?php

namespace App\Models;

use App\Enums\TipeTanggapan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AspirasiTanggapan extends Model
{
    use HasFactory;

    protected $table = 'aspirasi_tanggapan';

    protected $fillable = ['aspirasi_id', 'user_id', 'tipe', 'isi'];

    protected $hidden = ['user_id'];

    protected function casts(): array
    {
        return ['tipe' => TipeTanggapan::class];
    }

    public function aspirasi(): BelongsTo
    {
        return $this->belongsTo(Aspirasi::class);
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Satu-satunya pintu untuk menampilkan tanggapan ke publik. */
    public function scopePublik(Builder $query): void
    {
        $query->where('tipe', TipeTanggapan::Publik);
    }
}
