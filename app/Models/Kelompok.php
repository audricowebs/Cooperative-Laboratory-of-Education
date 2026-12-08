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

    public function subTugas(): HasMany{
        return $this->hasMany(SubTugasKelompok::class);
    }

    /**
     * Cek apakah tugas untuk kelompok ini sudah pernah dikumpulkan.
     */
    public function sudahMengumpulkan(): bool
    {
        if ($this->relationLoaded('pengumpulan')) {
            return $this->pengumpulan->isNotEmpty();
        }

        return $this->pengumpulan()->exists();
    }

    /**
     * Hitung rasio penyelesaian sub-tugas kelompok (total, selesai, persen).
     *
     * @return array{total: int, selesai: int, persen: float|null}
     */
    public function rasioPenyelesaianSubTugas(): array
    {
        $daftar = $this->relationLoaded('subTugas') ? $this->subTugas : $this->subTugas()->get();
        $total = $daftar->count();
        $selesai = $daftar->where('status', 'done')->count();

        return [
            'total' => $total,
            'selesai' => $selesai,
            'persen' => $total > 0 ? round(($selesai / $total) * 100, 1) : null,
        ];
    }
}
