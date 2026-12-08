<?php

namespace App\Policies;

use App\Models\Pengumpulan;
use App\Models\Tugas;
use App\Models\User;

class TugasPolicy
{
    /**
     * Guru dan murid dapat melihat daftar tugas sesuai cakupan masing-masing.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['guru', 'murid'], true);
    }

    /**
     * Guru hanya melihat tugas buatannya sendiri pada mapel yang diampunya;
     * Murid hanya melihat tugas yang ditujukan ke kelasnya atau langsung ke dirinya.
     */
    public function view(User $user, Tugas $tugas): bool
    {
        if ($user->role === 'guru') {
            return (int) $tugas->guru_id === (int) $user->id
                && $user->mengampuMapel((int) $tugas->mapel_id);
        }

        if ($user->role === 'murid') {
            return Tugas::untukMurid($user)->whereKey($tugas->id)->exists();
        }

        return false;
    }

    /**
     * Hanya guru yang dapat membuat tugas baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'guru';
    }

    /**
     * Pastikan guru hanya dapat mengelola tugas pada mapel dan kelas yang diampunya.
     */
    public function kelolaPadaMapelDanKelas(User $user, int $mapelId, array $kelasIds = []): bool
    {
        if (! $user->mengampuMapel($mapelId)) {
            return false;
        }

        foreach ($kelasIds as $kelasId) {
            if (! $user->mengampuKelasUntukMapel($mapelId, (int) $kelasId)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Hanya guru pembuat tugas yang masih mengampu mapel terkait yang boleh mengubahnya.
     */
    public function update(User $user, Tugas $tugas): bool
    {
        return $user->role === 'guru'
            && (int) $tugas->guru_id === (int) $user->id
            && $user->mengampuMapel((int) $tugas->mapel_id);
    }

    /**
     * Hanya guru pembuat tugas yang boleh menghapusnya.
     */
    public function delete(User $user, Tugas $tugas): bool
    {
        return $user->role === 'guru'
            && (int) $tugas->guru_id === (int) $user->id;
    }

    /**
     * Guru hanya boleh menyalin tugas miliknya pada mapel yang diampunya.
     */
    public function salin(User $user, Tugas $tugas): bool
    {
        return $this->update($user, $tugas);
    }

    /**
     * Murid hanya boleh mengumpulkan tugas yang ditujukan untuk dirinya/kelasnya.
     */
    public function kumpul(User $user, Tugas $tugas): bool
    {
        return $user->role === 'murid'
            && Tugas::untukMurid($user)->whereKey($tugas->id)->exists();
    }

    /**
     * Murid hanya boleh mengubah pengumpulan miliknya sendiri atau kelompok tempat ia bergabung.
     */
    public function revisiPengumpulan(User $user, Tugas $tugas, Pengumpulan $pengumpulan): bool
    {
        if ($user->role !== 'murid' || (int) $pengumpulan->tugas_id !== (int) $tugas->id) {
            return false;
        }

        if ((int) $pengumpulan->siswa_id === (int) $user->id) {
            return true;
        }

        return $pengumpulan->kelompok_id !== null
            && $user->adalahAnggotaKelompok((int) $pengumpulan->kelompok_id);
    }

    /**
     * Guru hanya boleh menilai pengumpulan dari tugas miliknya pada mapel dan kelas yang diampunya.
     */
    public function nilai(User $user, Tugas $tugas, ?Pengumpulan $pengumpulan = null): bool
    {
        if (! $this->update($user, $tugas)) {
            return false;
        }

        if ($pengumpulan === null) {
            return true;
        }

        if ((int) $pengumpulan->tugas_id !== (int) $tugas->id) {
            return false;
        }

        if (! $pengumpulan->kelas_id) {
            return true;
        }

        return $tugas->tugasMurid()->where('user_id', $pengumpulan->siswa_id)->exists()
            || $user->mengampuKelasUntukMapel((int) $tugas->mapel_id, (int) $pengumpulan->kelas_id);
    }
}
