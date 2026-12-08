<?php

namespace Tests\Feature;

use App\Exports\TemplateAkunExport;
use App\Exports\AkunKredensialSementaraExport;
use App\Imports\AkunImport;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Row;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Tests\TestCase;

class AkunImportKredensialTest extends TestCase
{
    private array $headers = ['nama_lengkap', 'username', 'email', 'role', 'kelas', 'rayon', 'mapel'];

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
    }

    public function test_import_creates_unique_temporary_passwords_and_marks_accounts_for_change(): void
    {
        $import = new AkunImport();

        $this->importRow($import, ['Siswa Satu', 'siswa_satu', 'satu@example.test', 'murid', '', '', '']);
        $this->importRow($import, ['Siswa Dua', 'siswa_dua', 'dua@example.test', 'murid', '', '', '']);

        $credentials = $import->kredensialSementara();

        $this->assertCount(2, $credentials);
        $this->assertNotSame($credentials[0]['password_sementara'], $credentials[1]['password_sementara']);

        foreach ($credentials as $credential) {
            $user = User::where('username', $credential['username'])->firstOrFail();
            $this->assertSame(24, strlen($credential['password_sementara']));
            $this->assertTrue(Hash::check($credential['password_sementara'], $user->password));
            $this->assertTrue($user->wajib_ganti_password);
        }
    }

    public function test_import_template_does_not_request_or_include_a_password(): void
    {
        $headers = (new TemplateAkunExport())->array()[0];

        $this->assertNotContains('password', $headers);
    }

    public function test_temporary_credentials_export_generates_an_excel_file(): void
    {
        $contents = Excel::raw(new AkunKredensialSementaraExport([
            [
                'nama_lengkap' => 'Siswa Satu',
                'username' => 'siswa_satu',
                'email' => 'satu@example.test',
                'password_sementara' => 'H3J7K9M2P6Q8R4T5V1W0X3Z6',
            ],
        ]), \Maatwebsite\Excel\Excel::XLSX);

        $this->assertStringStartsWith('PK', $contents);
        $this->assertNotEmpty($contents);
    }

    private function importRow(AkunImport $import, array $values): void
    {
        $sheet = (new Spreadsheet())->getActiveSheet();
        $sheet->fromArray($values, null, 'A1');
        $import->onRow(new Row(
            $sheet->getRowIterator(1)->current(),
            $this->headers,
            array_fill(0, count($this->headers), false)
        ));
    }
}
