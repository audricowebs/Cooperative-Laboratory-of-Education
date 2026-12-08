<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('mapel', timestamps: false)]
#[Fillable(['nama_mapel'])]
class Mapel extends Model
{
    // guru yang mengampu mapel ini (bisa lebih dari satu, lewat tabel guru_mapel)
    public function guru(): BelongsToMany{
        return $this->belongsToMany(User::class, 'guru_mapel', 'mapel_id', 'user_id');
    }

    public function jadwal(): HasMany{
        return $this->hasMany(Jadwal::class);
    }

    public function tugas(): HasMany{
        return $this->hasMany(Tugas::class);
    }

    // bank materi untuk mapel ini
    public function materi(): HasMany{
        return $this->hasMany(Materi::class);
    }

    // pertemuan (presensi) yang memakai mapel ini
    public function pertemuan(): HasMany{
        return $this->hasMany(Pertemuan::class);
    }
}
