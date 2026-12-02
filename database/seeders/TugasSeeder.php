<?php

namespace Database\Seeders;

use App\Models\AnggotaKelompok;
use App\Models\Kelompok;
use App\Models\Tugas;
use App\Models\TugasKelas;
use App\Models\TugasMurid;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * guru_id: 1 Budi (Pemrograman Web), 2 Siti (Basis Data), 3 Rudi (Matematika)
     * murid_id: 4 sampai 9 (murid1 sampai murid6)
     */
    public function run(): void
    {
        // 1. Tugas individu Pemrograman Web untuk XI-1 dan XI-2
        $tugas1 = Tugas::create([
            'guru_id' => 1,
            'mapel_id' => 1,
            'judul' => 'Membuat Halaman Login dengan Laravel',
            'jenis' => 'Individu',
            'tenggat' => now()->addDays(7)->setTime(23, 59),
            'deskripsi' => "Buatlah halaman login sederhana menggunakan Laravel.\nPastikan ada validasi username dan password serta pesan error yang jelas.",
        ]);
        TugasKelas::create(['tugas_id' => $tugas1->id, 'kelas_id' => 1]);
        TugasKelas::create(['tugas_id' => $tugas1->id, 'kelas_id' => 2]);

        // 2. Tugas kelompok Pemrograman Web untuk XI-1
        $tugas2 = Tugas::create([
            'guru_id' => 1,
            'mapel_id' => 1,
            'judul' => 'Proyek Website Sekolah',
            'jenis' => 'Kelompok',
            'tenggat' => now()->addDays(14)->setTime(23, 59),
            'deskripsi' => "Kerjakan secara berkelompok sebuah website profil sekolah.\nMinimal ada halaman beranda, profil, dan kontak.",
        ]);
        TugasKelas::create(['tugas_id' => $tugas2->id, 'kelas_id' => 1]);

        // kelompok contoh untuk tugas kelompok di atas (anggotanya murid1 dan murid2, sama-sama kelas XI-1)
        $kelompok1 = Kelompok::create([
            'tugas_id' => $tugas2->id,
            'kelas_id' => 1,
            'mapel_id' => 1,
            'nomor' => 1,
            'deskripsi' => 'Kelompok 1 - Proyek Website Sekolah',
        ]);
        AnggotaKelompok::create(['kelompok_id' => $kelompok1->id, 'user_id' => 4]);
        AnggotaKelompok::create(['kelompok_id' => $kelompok1->id, 'user_id' => 5]);

        // 3. Tugas individu Basis Data untuk XI-2 dan XI-3
        $tugas3 = Tugas::create([
            'guru_id' => 2,
            'mapel_id' => 2,
            'judul' => 'Merancang ERD Perpustakaan',
            'jenis' => 'Individu',
            'tenggat' => now()->addDays(5)->setTime(23, 59),
            'deskripsi' => 'Rancang ERD untuk sistem perpustakaan sekolah lengkap dengan relasi antar tabelnya.',
        ]);
        TugasKelas::create(['tugas_id' => $tugas3->id, 'kelas_id' => 2]);
        TugasKelas::create(['tugas_id' => $tugas3->id, 'kelas_id' => 3]);

        // 4. Tugas individu Matematika untuk XI-1, XI-2, dan XI-3
        $tugas4 = Tugas::create([
            'guru_id' => 3,
            'mapel_id' => 3,
            'judul' => 'Latihan Soal Logika Matematika',
            'jenis' => 'Individu',
            'tenggat' => now()->addDays(3)->setTime(23, 59),
            'deskripsi' => 'Kerjakan 10 soal latihan logika matematika pada buku paket halaman 45.',
        ]);
        TugasKelas::create(['tugas_id' => $tugas4->id, 'kelas_id' => 1]);
        TugasKelas::create(['tugas_id' => $tugas4->id, 'kelas_id' => 2]);
        TugasKelas::create(['tugas_id' => $tugas4->id, 'kelas_id' => 3]);

        // 5. Tugas individu Basis Data khusus untuk murid5 (perorangan, tanpa memilih kelas)
        $tugas5 = Tugas::create([
            'guru_id' => 2,
            'mapel_id' => 2,
            'judul' => 'Latihan Tambahan Normalisasi Database',
            'jenis' => 'Individu',
            'tenggat' => now()->addDays(4)->setTime(23, 59),
            'deskripsi' => 'Tugas tambahan khusus untukmu. Normalisasikan tabel pada lembar soal sampai bentuk normal ketiga (3NF).',
        ]);
        TugasMurid::create(['tugas_id' => $tugas5->id, 'user_id' => 8]);
    }
}
