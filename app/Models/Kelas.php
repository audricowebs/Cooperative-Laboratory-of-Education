<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kelas', timestamps: false)]
#[Fillable(['tahun_ajaran_id', 'nama_kelas', 'wali_id'])]
class Kelas extends Model
{
    public function tahunAjaran(): BelongsTo{
        return $this->belongsTo(TahunAjaran::class);
    }
    public function murid(): HasMany{
        return $this->hasMany(User::class);
    }

    public function jadwal(): HasMany{
        return $this->hasMany(Jadwal::class);
    }

    public function tugasKelas(): HasMany{
        return $this->hasMany(TugasKelas::class);
    }

    // pertemuan (presensi) kelas ini
    public function pertemuan(): HasMany{
        return $this->hasMany(Pertemuan::class);
    }

    // guru pembina / wali kelas (boleh kosong)
    public function wali(): BelongsTo{
        return $this->belongsTo(User::class, 'wali_id');
    }
}
