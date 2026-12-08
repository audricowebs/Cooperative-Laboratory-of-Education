<?php

namespace Tests\Feature;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PrivateReportFileTest extends TestCase
{
    private string $privateFileRoot;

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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pelapor_id');
            $table->unsignedBigInteger('guru_id');
            $table->string('jenis_masalah');
            $table->text('deskripsi');
            $table->string('telp_pelapor');
            $table->string('bukti_png')->nullable();
            $table->timestamps();
        });

        $this->privateFileRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'colab-private-test-' . bin2hex(random_bytes(8));
        mkdir($this->privateFileRoot);
        config(['filesystems.disks.local.root' => $this->privateFileRoot]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->privateFileRoot);

        parent::tearDown();
    }

    public function test_report_evidence_is_only_available_to_involved_users(): void
    {
        Storage::disk('local')->put('bukti-laporan/rahasia.txt', 'isi laporan privat');

        $pelapor = $this->makeUser('pelapor', 'pelapor@example.test');
        $guruPenerima = $this->makeUser('guru_penerima', 'guru@example.test', 'guru');
        $orangLain = $this->makeUser('orang_lain', 'orang@example.test');
        $laporan = Laporan::create([
            'pelapor_id' => $pelapor->id,
            'guru_id' => $guruPenerima->id,
            'jenis_masalah' => 'lainnya',
            'deskripsi' => 'Laporan uji',
            'telp_pelapor' => '081234567890',
            'bukti_png' => 'bukti-laporan/rahasia.txt',
        ]);

        $this->actingAs($orangLain)->get(route('laporan.bukti', $laporan))->assertNotFound();
        $this->actingAs($pelapor)->get(route('laporan.bukti', $laporan))->assertOk();
        $this->actingAs($guruPenerima)->get(route('laporan.bukti', $laporan))->assertOk();
    }

    private function makeUser(string $username, string $email, string $role = 'murid'): User
    {
        return User::create([
            'username' => $username,
            'email' => $email,
            'password' => 'test-password',
            'role' => $role,
            'nama_lengkap' => $username,
        ]);
    }
}
