<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\TestCase;

class ImportAkunDownloadTest extends TestCase
{
    private string $excelTempPath;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas')->unique();
        });
        Schema::create('mapel', function (Blueprint $table) {
            $table->id();
            $table->string('nama_mapel')->unique();
        });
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

        $this->excelTempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'colab-excel-test-' . bin2hex(random_bytes(8));
        mkdir($this->excelTempPath);
        config(['excel.temporary_files.local_path' => $this->excelTempPath]);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->excelTempPath . DIRECTORY_SEPARATOR . '*') ?: [] as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        rmdir($this->excelTempPath);

        parent::tearDown();
    }

    public function test_admin_import_downloads_private_temporary_credentials(): void
    {
        $admin = User::create([
            'username' => 'admin_test',
            'email' => 'admin@example.test',
            'password' => 'admin-password',
            'role' => 'admin',
            'nama_lengkap' => 'Admin Test',
        ]);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([
            ['nama_lengkap', 'username', 'email', 'role', 'kelas', 'rayon', 'mapel'],
            ['Siswa Impor', 'siswa_impor', 'siswa-impor@example.test', 'murid', '', '', ''],
        ]);

        $sourcePath = tempnam(sys_get_temp_dir(), 'colab-roster-') . '.xlsx';
        (new Xlsx($spreadsheet))->save($sourcePath);

        $downloadPath = null;

        try {
            $response = $this->actingAs($admin)->post(route('admin.akun.import.store'), [
                'file' => new UploadedFile(
                    $sourcePath,
                    'roster.xlsx',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    null,
                    true
                ),
            ]);

            $response->assertOk();
            $this->assertStringContainsString('no-store', $response->headers->get('cache-control'));
            $response->assertHeader('content-disposition');

            $this->assertInstanceOf(BinaryFileResponse::class, $response->baseResponse);
            $downloadPath = $response->baseResponse->getFile()->getPathname();
            $download = IOFactory::load($downloadPath)->getActiveSheet()->toArray();
            $this->assertSame('password_sementara', $download[0][3]);

            $user = User::where('username', 'siswa_impor')->firstOrFail();
            $this->assertTrue($user->wajib_ganti_password);
            $this->assertTrue(Hash::check($download[1][3], $user->password));
        } finally {
            if (is_file($sourcePath)) {
                unlink($sourcePath);
            }
            if ($downloadPath && is_file($downloadPath)) {
                unlink($downloadPath);
            }
        }
    }
}
