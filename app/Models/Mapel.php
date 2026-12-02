<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('mapel', timestamps: false)]
#[Fillable(['nama_mapel'])]
class Mapel extends Model
{
    public function guru(): HasMany{
        return $this->hasMany(User::class);
    }

    public function jadwal(): HasMany{
        return $this->hasMany(Jadwal::class);
    }

    public function tugas(): HasMany{
        return $this->hasMany(Tugas::class);
    }
}
