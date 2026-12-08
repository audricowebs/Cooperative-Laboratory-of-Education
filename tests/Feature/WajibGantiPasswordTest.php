<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WajibGantiPasswordTest extends TestCase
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
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->string('notifiable_type');
            $table->unsignedBigInteger('notifiable_id');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function test_account_is_redirected_until_initial_password_is_changed(): void
    {
        $user = User::create([
            'username' => 'murid_baru',
            'email' => 'murid@example.test',
            'password' => 'temporary-password',
            'wajib_ganti_password' => true,
            'role' => 'admin',
            'nama_lengkap' => 'Murid Baru',
        ]);

        $this->actingAs($user)
            ->get('/beranda')
            ->assertRedirect(route('akun.password-awal.form'));

        $this->actingAs($user)
            ->get(route('akun.password-awal.form'))
            ->assertOk();

        $this->actingAs($user)
            ->put(route('akun.password-awal.update'), [
                'password_baru' => 'password-pribadi-2026',
                'password_baru_confirmation' => 'password-pribadi-2026',
            ])
            ->assertRedirect(route('beranda'));

        $user->refresh();
        $this->assertFalse($user->wajib_ganti_password);
        $this->assertTrue(Hash::check('password-pribadi-2026', $user->password));
    }
}
