<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class StateChangingRouteSecurityTest extends TestCase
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

    public function test_logout_and_marking_notification_read_require_post(): void
    {
        $user = User::create([
            'username' => 'murid_test',
            'email' => 'murid@example.test',
            'password' => 'test-password',
            'role' => 'murid',
            'nama_lengkap' => 'Murid Test',
        ]);
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\TugasBaruNotification',
            'data' => ['url' => 'https://attacker.example/phishing'],
        ]);

        $this->actingAs($user)
            ->get('/logout')
            ->assertMethodNotAllowed();

        $this->actingAs($user)
            ->get('/notifikasi/' . $notification->id . '/baca')
            ->assertMethodNotAllowed();

        $this->actingAs($user)
            ->post(route('notifikasi.baca', $notification->id))
            ->assertRedirect('/phishing');

        $this->assertNotNull($notification->fresh()->read_at);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
