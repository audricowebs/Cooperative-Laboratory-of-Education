<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// tabel users di ERD tidak punya created_at / updated_at
#[Table('users', timestamps: false)]
#[Fillable(['username', 'email', 'password', 'wajib_ganti_password', 'role', 'nama_lengkap', 'rayon', 'foto_profil', 'kelas_id'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    use Notifiable;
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
            'wajib_ganti_password' => 'boolean',
        ];
    }

    public function kelas(): BelongsTo{
        return $this->belongsTo(Kelas::class);
    }

    // kelas yang diwalikan guru ini (untuk fitur persetujuan karya)
    public function kelasDiwalikan(): HasMany{
        return $this->hasMany(Kelas::class, 'wali_id');
    }

    // mapel yang diampu guru (bisa lebih dari satu, lewat tabel guru_mapel)
    public function mapelList(): BelongsToMany{
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'user_id', 'mapel_id');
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

    public function subTugasKelompok(): HasMany{
        return $this->hasMany(SubTugasKelompok::class, 'ditugaskan_ke');
    }

    public function pengumpulan(): HasMany{
        return $this->hasMany(Pengumpulan::class, 'siswa_id');
    }

    public function karya(): HasMany{
        return $this->hasMany(Karya::class);
    }

    // materi yang diunggah guru ini (bank materi)
    public function materiDibuat(): HasMany{
        return $this->hasMany(Materi::class, 'guru_id');
    }

    // pertemuan presensi yang dibuat guru ini
    public function pertemuanDibuat(): HasMany{
        return $this->hasMany(Pertemuan::class, 'guru_id');
    }

    // absensi kehadiran guru ini sendiri (per hari kerja)
    public function absensiGuru(): HasMany{
        return $this->hasMany(AbsensiGuru::class);
    }

    // catatan kehadiran murid ini pada pertemuan
    public function absensiMurid(): HasMany{
        return $this->hasMany(Absensi::class);
    }

    public function laporanDikirim(): HasMany{
        return $this->hasMany(Laporan::class, 'pelapor_id');
    }

    public function laporanDiterima(): HasMany{
        return $this->hasMany(Laporan::class, 'guru_id');
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(Komentar::class);
    }

    public function badges(): BelongsToMany
    {
        return $this->belongsToMany(Badge::class, 'user_badges')
            ->withPivot('diperoleh_pada')
            ->withTimestamps();
    }

    public function userBadges(): HasMany
    {
        return $this->hasMany(UserBadge::class);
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

    // cek apakah guru mengampu mapel tertentu
    public function mengampuMapel(int $mapelId): bool
    {
        return $this->role === 'guru' && $this->mapelList()->whereKey($mapelId)->exists();
    }

    // cek apakah guru mengampu mapel di kelas tertentu (berdasarkan jadwal jika jadwal mapel sudah diatur)
    public function mengampuKelasUntukMapel(int $mapelId, int $kelasId): bool
    {
        if (! $this->mengampuMapel($mapelId)) {
            return false;
        }

        if (Jadwal::where('mapel_id', $mapelId)->exists()) {
            return Jadwal::where('mapel_id', $mapelId)
                ->where('kelas_id', $kelasId)
                ->exists();
        }

        return true;
    }

    // cek apakah user merupakan anggota kelompok tertentu
    public function adalahAnggotaKelompok(int $kelompokId): bool
    {
        return AnggotaKelompok::where('kelompok_id', $kelompokId)
            ->where('user_id', $this->id)
            ->exists();
    }
}
