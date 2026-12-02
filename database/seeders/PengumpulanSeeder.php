<?php

namespace Database\Seeders;

use App\Models\Pengumpulan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PengumpulanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Contoh pengumpulan supaya kartu Beranda (Tugas Selesai, Tugas Dinilai, Rating) ada isinya.
     * tugas_id: 1 Login Laravel (XI-1, XI-2), 3 ERD Perpustakaan (XI-2, XI-3)
     * siswa_id: 4 murid1 (XI-1), 5 murid2 (XI-1), 6 murid3 (XI-2)
     */
    public function run(): void
    {
        // murid1 mengumpulkan tugas 1 dan sudah dinilai guru1
        Pengumpulan::create([
            'tugas_id' => 1,
            'kelas_id' => 1,
            'siswa_id' => 4,
            'link_tugas' => 'https://drive.google.com/contoh-halaman-login',
            'catatan_siswa' => 'Sudah selesai pak, mohon dicek.',
            'waktu_kumpul' => now()->subDay(),
            'status' => 'Selesai',
            'nilai' => 85,
            'rating_murid' => 4,
            'komentar_guru' => 'Sudah bagus, validasinya tinggal dirapikan.',
        ]);

        // murid2 mengumpulkan tugas 1 tapi belum dinilai
        Pengumpulan::create([
            'tugas_id' => 1,
            'kelas_id' => 1,
            'siswa_id' => 5,
            'link_tugas' => 'https://drive.google.com/contoh-login-murid2',
            'waktu_kumpul' => now()->subHours(5),
            'status' => 'Selesai',
        ]);

        // murid3 mengumpulkan tugas 3 dan sudah dinilai guru2
        Pengumpulan::create([
            'tugas_id' => 3,
            'kelas_id' => 2,
            'siswa_id' => 6,
            'link_tugas' => 'https://drive.google.com/contoh-erd-perpustakaan',
            'waktu_kumpul' => now()->subDays(2),
            'status' => 'Selesai',
            'nilai' => 90,
            'rating_murid' => 5,
            'komentar_guru' => 'ERD sudah rapi dan relasinya tepat.',
        ]);
    }
}
