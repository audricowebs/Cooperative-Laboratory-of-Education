<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BootstrapAdminTest extends TestCase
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

    public function test_command_refuses_to_create_admin_outside_production(): void
    {
        $exitCode = Artisan::call('admin:bootstrap', [
            '--username' => 'admin_sekolah',
            '--email' => 'admin@example.test',
            '--name' => 'Admin Sekolah',
        ]);

        $this->assertSame(1, $exitCode);
        $this->assertSame(0, User::where('role', 'admin')->count());
    }

    public function test_command_creates_only_one_admin_with_a_forced_password_change(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $exitCode = Artisan::call('admin:bootstrap', [
            '--username' => 'admin_sekolah',
            '--email' => 'admin@example.test',
            '--name' => 'Admin Sekolah',
        ]);
        $output = Artisan::output();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->assertSame(0, $exitCode, $output);
        $this->assertTrue($admin->wajib_ganti_password);
        $this->assertMatchesRegularExpression('/Password sementara \(ditampilkan satu kali\): ([A-Za-z0-9]+)/', $output);
        preg_match('/Password sementara \(ditampilkan satu kali\): ([A-Za-z0-9]+)/', $output, $matches);
        $this->assertTrue(Hash::check($matches[1], $admin->password));

        $secondRun = Artisan::call('admin:bootstrap', [
            '--username' => 'admin_lain',
            '--email' => 'admin-lain@example.test',
            '--name' => 'Admin Lain',
        ]);

        $this->assertSame(1, $secondRun);
        $this->assertSame(1, User::where('role', 'admin')->count());
    }
}
