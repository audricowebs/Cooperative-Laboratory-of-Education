<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('badges')]
#[Fillable(['kode', 'nama', 'deskripsi', 'ikon', 'warna', 'syarat_poin', 'syarat_karya'])]
class Badge extends Model
{
    protected function casts(): array
    {
        return [
            'syarat_poin' => 'integer',
            'syarat_karya' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_badges')
            ->withPivot('diperoleh_pada')
            ->withTimestamps();
    }

    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class);
    }
}
