<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kelas', timestamps: false)]
#[Fillable(['nama_kelas'])]
class Kelas extends Model
{
    public function murid(): HasMany{
        return $this->hasMany(User::class);
    }

    public function jadwal(): HasMany{
        return $this->hasMany(Jadwal::class);
    }

    public function tugasKelas(): HasMany{
        return $this->hasMany(TugasKelas::class);
    }
}
