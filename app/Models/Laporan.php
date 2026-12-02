<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('laporan')]
#[Fillable(['pelapor_id', 'guru_id', 'jenis_masalah', 'deskripsi', 'telp_pelapor', 'telp_pelaku', 'bukti_png'])]
class Laporan extends Model
{
    public function pelapor(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function guru(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
