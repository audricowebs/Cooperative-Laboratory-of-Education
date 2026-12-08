<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel absensi_guru tidak punya created_at / updated_at
#[Table('absensi_guru', timestamps: false)]
#[Fillable(['user_id', 'tanggal', 'status', 'keterangan', 'waktu_isi'])]
class AbsensiGuru extends Model
{
    // status kehadiran guru yang sah
    public const STATUS = ['Hadir', 'Terlambat', 'Izin', 'Sakit'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_isi' => 'datetime',
        ];
    }

    public function guru(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }
}
