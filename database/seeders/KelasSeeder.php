<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kelas::create(['nama_kelas' => 'PPLG XI-1']);
        Kelas::create(['nama_kelas' => 'PPLG XI-2']);
        Kelas::create(['nama_kelas' => 'PPLG XI-3']);
        Kelas::create(['nama_kelas' => 'PPLG XI-4']);
        Kelas::create(['nama_kelas' => 'PPLG XI-5']);
    }
}
