<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pertemuan')]
#[Fillable(['guru_id', 'kelas_id', 'mapel_id', 'tanggal', 'topik', 'kode_sesi', 'batas_waktu_kode'])]
class Pertemuan extends Model
{
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'batas_waktu_kode' => 'datetime',
        ];
    }

    public function guru(): BelongsTo{
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo{
        return $this->belongsTo(Mapel::class);
    }

    public function absensi(): HasMany{
        return $this->hasMany(Absensi::class);
    }

    /**
     * Cek apakah sesi presensi mandiri masih aktif (kode tersedia dan belum kedaluwarsa).
     */
    public function sesiAktif(): bool
    {
        return ! empty($this->kode_sesi)
            && $this->batas_waktu_kode !== null
            && $this->batas_waktu_kode->isFuture();
    }

    /**
     * Buat kode sesi acak 6 karakter yang unik pada tabel pertemuan.
     */
    public static function buatKodeSesiUnik(): string
    {
        $karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';
            for ($i = 0; $i < 6; $i++) {
                $kode .= $karakter[random_int(0, strlen($karakter) - 1)];
            }
        } while (self::where('kode_sesi', $kode)->exists());

        return $kode;
    }
}
