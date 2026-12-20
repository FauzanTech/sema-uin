<?php

namespace App\Models;

use App\Models\Concerns\SlugOtomatis;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rekrutmen extends Model
{
    use HasFactory, SlugOtomatis;

    protected $table = 'rekrutmen';

    protected $fillable = [
        'periode_id', 'judul', 'slug', 'ringkasan', 'deskripsi', 'persyaratan', 'buka_at', 'tutup_at',
    ];

    protected function casts(): array
    {
        return [
            'persyaratan' => 'array',
            'buka_at' => 'datetime',
            'tutup_at' => 'datetime',
        ];
    }

    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class);
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(Pendaftar::class);
    }

    public function isBuka(): bool
    {
        return now()->between($this->buka_at, $this->tutup_at);
    }

    public function belumDibuka(): bool
    {
        return now()->lt($this->buka_at);
    }

    public function scopeBuka(Builder $query): void
    {
        $query->where('buka_at', '<=', now())->where('tutup_at', '>=', now());
    }
}
