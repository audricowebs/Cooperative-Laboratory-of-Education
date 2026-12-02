<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel pivot di ERD: primary key gabungan (tugas_id, kelas_id), tanpa id & timestamps
#[Table('tugas_kelas', timestamps: false)]
#[Fillable(['tugas_id', 'kelas_id'])]
class TugasKelas extends Model
{
    public $incrementing = false;

    public function tugas(): BelongsTo{
        return $this->belongsTo(Tugas::class);
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }
}
