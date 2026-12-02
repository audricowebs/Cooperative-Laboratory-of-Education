<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('pengumpulan')]
#[Fillable(['tugas_id', 'kelas_id', 'siswa_id', 'kelompok_id', 'link_tugas', 'berkas', 'catatan_siswa',
'waktu_kumpul', 'status', 'nilai', 'rating_murid', 'komentar_guru'])]
class Pengumpulan extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'waktu_kumpul' => 'datetime',
            'nilai' => 'decimal:2',
        ];
    }

    public function tugas(): BelongsTo{
        return $this->belongsTo(Tugas::class);
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }

    public function siswa(): BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function kelompok(): BelongsTo{
        return $this->belongsTo(Kelompok::class);
    }
}
