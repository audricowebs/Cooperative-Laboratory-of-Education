<?php

namespace App\Policies;

use App\Models\Kelompok;
use App\Models\Tugas;
use App\Models\User;

class KelompokPolicy
{
    /**
     * Guru dan murid dapat melihat daftar kelompok sesuai perannya.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['guru', 'murid'], true);
    }

    /**
     * Guru melihat kelompok dari tugasnya sendiri; murid hanya melihat kelompok yang ia ikuti.
     */
    public function view(User $user, Kelompok $kelompok): bool
    {
        if ($user->role === 'guru') {
            $kelompok->loadMissing('tugas');

            return $kelompok->tugas !== null
                && (int) $kelompok->tugas->guru_id === (int) $user->id
                && $user->mengampuMapel((int) $kelompok->mapel_id);
        }

        if ($user->role === 'murid') {
            return $user->adalahAnggotaKelompok((int) $kelompok->id);
        }

        return false;
    }

    /**
     * Hanya guru yang dapat membentuk kelompok baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'guru';
    }

    /**
     * Guru hanya boleh mengubah kelompok milik tugasnya sendiri pada mapel & kelas yang diampunya.
     */
    public function update(User $user, Kelompok $kelompok): bool
    {
        $kelompok->loadMissing('tugas');

        return $user->role === 'guru'
            && $kelompok->tugas !== null
            && (int) $kelompok->tugas->guru_id === (int) $user->id
            && $user->mengampuKelasUntukMapel((int) $kelompok->mapel_id, (int) $kelompok->kelas_id);
    }

    /**
     * Guru hanya boleh menghapus kelompok milik tugasnya sendiri.
     */
    public function delete(User $user, Kelompok $kelompok): bool
    {
        $kelompok->loadMissing('tugas');

        return $user->role === 'guru'
            && $kelompok->tugas !== null
            && (int) $kelompok->tugas->guru_id === (int) $user->id;
    }

    /**
     * Guru hanya boleh mengacak kelompok untuk tugas kelompok miliknya pada mapel yang diampunya.
     */
    public function acak(User $user, Tugas $tugas): bool
    {
        return $user->role === 'guru'
            && (int) $tugas->guru_id === (int) $user->id
            && $tugas->jenis === 'Kelompok'
            && $user->mengampuMapel((int) $tugas->mapel_id);
    }

    /**
     * Anggota kelompok (murid) dapat mengelola sub-tugas pada mini task board kelompoknya.
     */
    public function kelolaSubTugas(User $user, Kelompok $kelompok): bool
    {
        return $user->role === 'murid'
            && $user->adalahAnggotaKelompok((int) $kelompok->id);
    }
}
