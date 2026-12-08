<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('riwayat_pengumpulan')]
#[Fillable(['pengumpulan_id', 'user_id', 'versi', 'link_tugas', 'berkas', 'catatan_siswa', 'waktu_unggah'])]
class RiwayatPengumpulan extends Model
{
    protected function casts(): array
    {
        return [
            'versi' => 'integer',
            'waktu_unggah' => 'datetime',
        ];
    }

    public function pengumpulan(): BelongsTo
    {
        return $this->belongsTo(Pengumpulan::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // URL berkas versi pengumpulan: lewat route ber-otorisasi yang sama dengan pengumpulannya
    public function berkasUrl(): ?string
    {
        return $this->berkas ? route('riwayat-pengumpulan.berkas', $this) : null;
    }
}
