<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // urutan penting: kelas & mapel dulu, baru user, jadwal, tugas, lalu pengumpulan
        $this->call([
            KelasSeeder::class,
            MapelSeeder::class,
            UserSeeder::class,
            JadwalSeeder::class,
            TugasSeeder::class,
            PengumpulanSeeder::class,
        ]);
    }
}
