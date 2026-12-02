<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * kelas_id: 1 XI-1, 2 XI-2, 3 XI-3 | mapel_id: 1 Pemrograman Web, 2 Basis Data, 3 Matematika, 4 Bahasa Indonesia
     */
    public function run(): void
    {
        // ===== PPLG XI-1 =====
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 1, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '09:15']);
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 3, 'hari' => 'Senin', 'jam_mulai' => '09:30', 'jam_selesai' => '11:00']);
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 2, 'hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '09:15']);
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 4, 'hari' => 'Rabu', 'jam_mulai' => '08:00', 'jam_selesai' => '10:15']);
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 1, 'hari' => 'Kamis', 'jam_mulai' => '07:00', 'jam_selesai' => '09:15']);
        Jadwal::create(['kelas_id' => 1, 'mapel_id' => 3, 'hari' => 'Jumat', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00']);

        // ===== PPLG XI-2 =====
        Jadwal::create(['kelas_id' => 2, 'mapel_id' => 2, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '09:15']);
        Jadwal::create(['kelas_id' => 2, 'mapel_id' => 1, 'hari' => 'Selasa', 'jam_mulai' => '09:30', 'jam_selesai' => '11:45']);
        Jadwal::create(['kelas_id' => 2, 'mapel_id' => 3, 'hari' => 'Rabu', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30']);
        Jadwal::create(['kelas_id' => 2, 'mapel_id' => 4, 'hari' => 'Kamis', 'jam_mulai' => '08:00', 'jam_selesai' => '10:15']);
        Jadwal::create(['kelas_id' => 2, 'mapel_id' => 2, 'hari' => 'Jumat', 'jam_mulai' => '07:30', 'jam_selesai' => '09:00']);

        // ===== PPLG XI-3 =====
        Jadwal::create(['kelas_id' => 3, 'mapel_id' => 3, 'hari' => 'Senin', 'jam_mulai' => '07:00', 'jam_selesai' => '08:30']);
        Jadwal::create(['kelas_id' => 3, 'mapel_id' => 4, 'hari' => 'Selasa', 'jam_mulai' => '07:00', 'jam_selesai' => '09:15']);
        Jadwal::create(['kelas_id' => 3, 'mapel_id' => 1, 'hari' => 'Rabu', 'jam_mulai' => '08:00', 'jam_selesai' => '10:15']);
        Jadwal::create(['kelas_id' => 3, 'mapel_id' => 2, 'hari' => 'Kamis', 'jam_mulai' => '09:30', 'jam_selesai' => '11:45']);
    }
}
