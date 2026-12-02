<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kelompok')]
#[Fillable(['tugas_id', 'kelas_id', 'mapel_id', 'nomor', 'deskripsi'])]
class Kelompok extends Model
{
    public function tugas(): BelongsTo{
        return $this->belongsTo(Tugas::class);
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo{
        return $this->belongsTo(Mapel::class);
    }

    public function anggotaKelompok(): HasMany{
        return $this->hasMany(AnggotaKelompok::class);
    }

    public function pengumpulan(): HasMany{
        return $this->hasMany(Pengumpulan::class);
    }
}
