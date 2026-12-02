<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

// tabel users di ERD tidak punya created_at / updated_at
#[Table('users', timestamps: false)]
#[Fillable(['username', 'email', 'password', 'role', 'nama_lengkap', 'rayon', 'foto_profil', 'kelas_id', 'mapel_id'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    // tabel users di ERD tidak punya kolom remember_token, jadi "remember me" dimatikan
    protected $rememberTokenName = '';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }

    public function mapel(): BelongsTo{
        return $this->belongsTo(Mapel::class);
    }

    public function tugasDibuat(): HasMany{
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    public function tugasMurid(): HasMany{
        return $this->hasMany(TugasMurid::class);
    }

    public function anggotaKelompok(): HasMany{
        return $this->hasMany(AnggotaKelompok::class);
    }

    public function pengumpulan(): HasMany{
        return $this->hasMany(Pengumpulan::class, 'siswa_id');
    }

    public function karya(): HasMany{
        return $this->hasMany(Karya::class);
    }

    public function laporanDikirim(): HasMany{
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }

    public function laporanDiterima(): HasMany{
        return $this->hasMany(Laporan::class, 'guru_id');
    }

    // pengumpulan milik murid: yang dikirim sendiri ATAU pengumpulan kelompok tempat dia jadi anggota
    public function pengumpulanTugas(array $tugasIds): Collection
    {
        $kelompokIds = AnggotaKelompok::where('user_id', $this->id)->pluck('kelompok_id');

        return Pengumpulan::whereIn('tugas_id', $tugasIds)
            ->where(function ($query) use ($kelompokIds) {
                $query->where('siswa_id', $this->id)
                    ->orWhereIn('kelompok_id', $kelompokIds);
            })->get();
    }
}
