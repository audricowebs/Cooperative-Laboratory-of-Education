<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('tahun_ajarans')]
#[Fillable(['nama', 'semester', 'is_active'])]
class TahunAjaran extends Model
{
    public const SEMESTER = ['Ganjil', 'Genap'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class);
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public static function aktif(): ?self
    {
        return self::aktif()->first();
    }

    public function labelLengkap(): string
    {
        return "{$this->nama} ({$this->semester})";
    }
}
