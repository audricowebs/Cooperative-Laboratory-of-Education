<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pengumpulan')]
#[Fillable(['tugas_id', 'kelas_id', 'siswa_id', 'kelompok_id', 'link_tugas', 'berkas', 'catatan_siswa',
'waktu_kumpul', 'status', 'status_pengumpulan', 'nilai', 'rating_murid', 'komentar_guru', 'catatan_guru'])]
class Pengumpulan extends Model
{
    public const STATUS_MENUNGGU_NILAI = 'menunggu_nilai';
    public const STATUS_PERLU_REVISI = 'perlu_revisi';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_TERLAMBAT = 'terlambat';

    public const STATUS_PENGUMPULAN = [
        self::STATUS_MENUNGGU_NILAI,
        self::STATUS_PERLU_REVISI,
        self::STATUS_SELESAI,
        self::STATUS_TERLAMBAT,
    ];

    public const LABEL_STATUS_PENGUMPULAN = [
        self::STATUS_MENUNGGU_NILAI => 'Menunggu Nilai',
        self::STATUS_PERLU_REVISI => 'Perlu Revisi',
        self::STATUS_SELESAI => 'Selesai',
        self::STATUS_TERLAMBAT => 'Terlambat',
    ];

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

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatPengumpulan::class)->orderByDesc('versi');
    }

    /**
     * Murid dapat merevisi pengumpulan saat masih menunggu nilai atau diminta revisi oleh guru.
     */
    public function bisaDirevisiMurid(): bool
    {
        if ($this->status_pengumpulan === self::STATUS_PERLU_REVISI) {
            return true;
        }

        return $this->nilai === null
            && ! in_array($this->status_pengumpulan, [self::STATUS_SELESAI, self::STATUS_TERLAMBAT], true);
    }

    public function labelStatusPengumpulan(): string
    {
        return self::LABEL_STATUS_PENGUMPULAN[$this->status_pengumpulan ?? self::STATUS_MENUNGGU_NILAI]
            ?? 'Menunggu Nilai';
    }

    // URL berkas tugas: lewat route ber-otorisasi (pemilik/anggota kelompok, guru pengampu, admin)
    public function berkasUrl(): ?string
    {
        return $this->berkas ? route('pengumpulan.berkas', $this) : null;
    }
}
