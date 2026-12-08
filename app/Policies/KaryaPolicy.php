<?php

namespace App\Policies;

use App\Models\Karya;
use App\Models\User;

class KaryaPolicy
{
    /**
     * Galeri karya dapat dilihat semua pengguna (termasuk publik untuk karya disetujui).
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Karya disetujui terbuka untuk umum; karya belum disetujui hanya untuk pemilik dan wali kelasnya.
     */
    public function view(?User $user, Karya $karya): bool
    {
        return $karya->bisaDibukaOleh($user);
    }

    /**
     * Hanya murid yang dapat mengunggah karya baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'murid';
    }

    /**
     * Murid hanya dapat mengubah karya miliknya sendiri.
     */
    public function update(User $user, Karya $karya): bool
    {
        return $user->role === 'murid'
            && (int) $karya->user_id === (int) $user->id;
    }

    /**
     * Murid hanya dapat mengirim ulang karya miliknya sendiri yang ditolak.
     */
    public function kirimUlang(User $user, Karya $karya): bool
    {
        return $this->update($user, $karya);
    }

    /**
     * Hanya guru atau admin yang dapat menghapus karya.
     */
    public function delete(User $user, Karya $karya): bool
    {
        return in_array($user->role, ['guru', 'admin'], true);
    }

    /**
     * Hanya wali kelas dari pembuat karya yang berhak menyetujui atau menolak karya.
     */
    public function approve(User $user, Karya $karya): bool
    {
        return $karya->penyetujuBoleh($user);
    }

    /**
     * Pengguna yang login hanya dapat mengapresiasi karya disetujui milik orang lain.
     */
    public function apresiasi(User $user, Karya $karya): bool
    {
        return $karya->status === 'disetujui'
            && (int) $karya->user_id !== (int) $user->id;
    }
}
