<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Semua akun contoh memakai password: password
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException(
                'UserSeeder berisi akun demo dengan password bersama dan tidak boleh dijalankan di production.'
            );
        }

        // ===== Admin (mengelola akun guru/murid, mapel, kelas, dan jadwal) =====
        User::firstOrCreate(
            ['email' => 'admin@colab-edu.test'],
            [
                'username' => 'admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nama_lengkap' => 'Admin CoLab-Edu',
            ]
        );

        // ===== Guru (satu guru bisa mengampu lebih dari satu mapel) =====
        $guru1 = User::firstOrCreate(
            ['email' => 'guru1@colab-edu.test'],
            [
                'username' => 'guru1',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'nama_lengkap' => 'Budi Hartono',
            ]
        );
        $guru1->mapelList()->sync([1]);

        $guru2 = User::firstOrCreate(
            ['email' => 'guru2@colab-edu.test'],
            [
                'username' => 'guru2',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'nama_lengkap' => 'Siti Aminah',
            ]
        );
        $guru2->mapelList()->sync([2]);

        $guru3 = User::firstOrCreate(
            ['email' => 'guru3@colab-edu.test'],
            [
                'username' => 'guru3',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'nama_lengkap' => 'Rudi Prasetyo',
            ]
        );
        // contoh guru dengan dua mapel
        $guru3->mapelList()->sync([3, 4]);

        // ===== Murid (kelas_id: 1 = PPLG XI-1, 2 = PPLG XI-2, 3 = PPLG XI-3) =====
        User::firstOrCreate(
            ['email' => 'murid1@colab-edu.test'],
            [
                'username' => 'murid1',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Andi Saputra',
                'rayon' => 'Cicurug 1',
                'kelas_id' => 1,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid15@colab-edu.test'],
            [
                'username' => 'murid15',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Audrico Keena Setiadi',
                'rayon' => 'PPLG XI-3',
                'kelas_id' => 3,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid12@colab-edu.test'],
            [
                'username' => 'murid12',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'cndi Saputra',
                'rayon' => 'Cicurug 1',
                'kelas_id' => 1,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid13@colab-edu.test'],
            [
                'username' => 'murid13',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'dndi Saputra',
                'rayon' => 'Cicurug 1',
                'kelas_id' => 1,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid14@colab-edu.test'],
            [
                'username' => 'murid14',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'endi Saputra',
                'rayon' => 'Cicurug 1',
                'kelas_id' => 1,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid2@colab-edu.test'],
            [
                'username' => 'murid2',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Budi Santoso',
                'rayon' => 'Cicurug 2',
                'kelas_id' => 1,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid3@colab-edu.test'],
            [
                'username' => 'murid3',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Citra Wulandari',
                'rayon' => 'Ciawi 1',
                'kelas_id' => 2,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid4@colab-edu.test'],
            [
                'username' => 'murid4',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Dedi Pratama',
                'rayon' => 'Ciawi 2',
                'kelas_id' => 2,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid5@colab-edu.test'],
            [
                'username' => 'murid5',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Eka Putri',
                'rayon' => 'Tajur 1',
                'kelas_id' => 3,
            ]
        );
        User::firstOrCreate(
            ['email' => 'murid6@colab-edu.test'],
            [
                'username' => 'murid6',
                'password' => Hash::make('password'),
                'role' => 'murid',
                'nama_lengkap' => 'Fajar Nugroho',
                'rayon' => 'Tajur 2',
                'kelas_id' => 3,
            ]
        );
    }
}
