<?php

namespace App\Imports;

use App\Imports\Concerns\FormatsImportFailures;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;

class AkunImport implements OnEachRow, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsEmptyRows
{
    use FormatsImportFailures;
    use Importable;
    use SkipsFailures;

    protected array $daftarKelas;

    protected array $daftarMapel;

    protected array $usernameTerpakai;

    protected array $emailTerpakai;

    protected array $kredensial = [];

    public function __construct()
    {
        $this->daftarKelas = Kelas::pluck('id', 'nama_kelas')->all();
        $this->daftarMapel = Mapel::pluck('id', 'nama_mapel')->all();
        $this->usernameTerpakai = User::pluck('id', 'username')
            ->mapWithKeys(fn ($id, $username) => [strtolower((string) $username) => true])
            ->all();
        $this->emailTerpakai = User::pluck('id', 'email')
            ->mapWithKeys(fn ($id, $email) => [strtolower((string) $email) => true])
            ->all();
    }

    public function isEmptyWhen(array $row): bool
    {
        return trim((string) ($row['nama_lengkap'] ?? '')) === ''
            && trim((string) ($row['username'] ?? '')) === ''
            && trim((string) ($row['email'] ?? '')) === '';
    }

    public function prepareForValidation(array $data, int $index): array
    {
        $this->diproses++;

        return [
            'nama_lengkap' => trim((string) ($data['nama_lengkap'] ?? '')),
            'username' => strtolower(trim((string) ($data['username'] ?? ''))),
            'email' => strtolower(trim((string) ($data['email'] ?? ''))),
            'role' => strtolower(trim((string) ($data['role'] ?? ''))),
            'kelas' => trim((string) ($data['kelas'] ?? '')),
            'rayon' => trim((string) ($data['rayon'] ?? '')),
            'mapel' => trim((string) ($data['mapel'] ?? '')),
        ];
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_-]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', 'in:guru,murid'],
            'kelas' => ['nullable', 'string'],
            'rayon' => ['nullable', 'string', 'max:50'],
            'mapel' => ['nullable', 'string'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama_lengkap.required' => 'nama lengkap kosong',
            'nama_lengkap.max' => 'nama lengkap maksimal 255 karakter',
            'username.required' => 'username kosong',
            'username.max' => 'username maksimal 50 karakter',
            'username.regex' => 'username hanya boleh huruf, angka, tanda hubung, dan garis bawah',
            'email.required' => 'email kosong',
            'email.email' => 'email tidak valid',
            'email.max' => 'email maksimal 255 karakter',
            'role.required' => 'role wajib diisi',
            'role.in' => 'role harus guru atau murid',
            'rayon.max' => 'rayon maksimal 50 karakter',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($validator->getData() as $rowIndex => $baris) {
                $username = (string) ($baris['username'] ?? '');
                $email = (string) ($baris['email'] ?? '');
                $role = (string) ($baris['role'] ?? '');
                $namaKelas = (string) ($baris['kelas'] ?? '');
                $namaMapel = (string) ($baris['mapel'] ?? '');

                if ($username !== '' && isset($this->usernameTerpakai[$username])) {
                    $validator->errors()->add("{$rowIndex}.username", 'username sudah dipakai');
                }

                if ($email !== '' && isset($this->emailTerpakai[$email])) {
                    $validator->errors()->add("{$rowIndex}.email", 'email sudah dipakai');
                }

                if ($namaKelas !== '' && ! isset($this->daftarKelas[$namaKelas])) {
                    $validator->errors()->add("{$rowIndex}.kelas", "kelas \"{$namaKelas}\" tidak ditemukan");
                }

                if ($role === 'guru' && $namaMapel !== '' && ! isset($this->daftarMapel[$namaMapel])) {
                    $validator->errors()->add("{$rowIndex}.mapel", "mapel \"{$namaMapel}\" tidak ditemukan");
                }
            }
        });
    }

    public function onRow(Row $row): void
    {
        $baris = $row->toArray();
        $nama = trim((string) ($baris['nama_lengkap'] ?? ''));
        $username = strtolower(trim((string) ($baris['username'] ?? '')));
        $email = strtolower(trim((string) ($baris['email'] ?? '')));
        $role = strtolower(trim((string) ($baris['role'] ?? '')));
        $namaKelas = trim((string) ($baris['kelas'] ?? ''));
        $rayon = trim((string) ($baris['rayon'] ?? ''));
        $namaMapel = trim((string) ($baris['mapel'] ?? ''));

        $kelasId = $namaKelas !== '' ? ($this->daftarKelas[$namaKelas] ?? null) : null;
        $mapelId = ($role === 'guru' && $namaMapel !== '') ? ($this->daftarMapel[$namaMapel] ?? null) : null;
        $passwordSementara = Str::password(24, true, true, false, false);

        DB::transaction(function () use ($nama, $username, $email, $passwordSementara, $role, $rayon, $kelasId, $mapelId) {
            $akun = User::create([
                'nama_lengkap' => $nama,
                'username' => $username,
                'email' => $email,
                'password' => $passwordSementara,
                'wajib_ganti_password' => true,
                'role' => $role,
                'rayon' => $role === 'murid' && $rayon !== '' ? $rayon : null,
                'kelas_id' => $role === 'murid' ? $kelasId : null,
            ]);

            if ($role === 'guru' && $mapelId) {
                $akun->mapelList()->sync([$mapelId]);
            }
        });

        $this->usernameTerpakai[$username] = true;
        $this->emailTerpakai[$email] = true;
        $this->kredensial[] = [
            'nama_lengkap' => $nama,
            'username' => $username,
            'email' => $email,
            'password_sementara' => $passwordSementara,
        ];
        $this->berhasil++;
    }

    public function kredensialSementara(): array
    {
        return $this->kredensial;
    }
}
