<?php

namespace Database\Seeders;

use App\Models\Mapel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mapel::create(['nama_mapel' => 'Pemrograman Web']);
        Mapel::create(['nama_mapel' => 'Basis Data']);
        Mapel::create(['nama_mapel' => 'Matematika']);
        Mapel::create(['nama_mapel' => 'Bahasa Indonesia']);
    }
}
