<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('wajib_ganti_password')->default(false);
            $table->string('role');
            $table->string('nama_lengkap');
            $table->string('rayon')->nullable();
            $table->unsignedBigInteger('kelas_id')->nullable();
        });
    }

    public function test_non_admin_cannot_open_admin_account_management(): void
    {
        $guru = User::create([
            'username' => 'guru_test',
            'email' => 'guru@example.test',
            'password' => 'test-password',
            'role' => 'guru',
            'nama_lengkap' => 'Guru Test',
        ]);

        $this->actingAs($guru)
            ->get(route('admin.akun.index'))
            ->assertRedirect(route('beranda'));
    }

    public function test_guru_and_murid_are_rejected_from_each_others_area(): void
    {
        $guru = User::create([
            'username' => 'guru_test',
            'email' => 'guru@example.test',
            'password' => 'test-password',
            'role' => 'guru',
            'nama_lengkap' => 'Guru Test',
        ]);
        $murid = User::create([
            'username' => 'murid_test',
            'email' => 'murid@example.test',
            'password' => 'test-password',
            'role' => 'murid',
            'nama_lengkap' => 'Murid Test',
        ]);

        $this->actingAs($guru)->get(route('murid.tugas.index'))->assertRedirect(route('beranda'));
        $this->actingAs($murid)->get(route('guru.tugas.index'))->assertRedirect(route('beranda'));
    }
}
