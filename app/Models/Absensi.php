<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel absensi tidak punya created_at / updated_at
#[Table('absensi', timestamps: false)]
#[Fillable(['pertemuan_id', 'user_id', 'status', 'keterangan'])]
class Absensi extends Model
{
    // status kehadiran yang sah
    public const STATUS = ['Hadir', 'Izin', 'Sakit', 'Alfa'];

    public function pertemuan(): BelongsTo{
        return $this->belongsTo(Pertemuan::class);
    }

    public function murid(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }
}
