<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// tabel pivot di ERD: primary key gabungan (kelompok_id, user_id), tanpa id & timestamps
#[Table('anggota_kelompok', timestamps: false)]
#[Fillable(['kelompok_id', 'user_id'])]
class AnggotaKelompok extends Model
{
    public $incrementing = false;

    public function kelompok(): BelongsTo{
        return $this->belongsTo(Kelompok::class);
    }

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
