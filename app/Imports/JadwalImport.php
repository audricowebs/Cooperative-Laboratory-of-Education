<?php

namespace App\Imports;

use App\Imports\Concerns\FormatsImportFailures;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Row;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class JadwalImport implements OnEachRow, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsEmptyRows
{
    use FormatsImportFailures;
    use Importable;
    use SkipsFailures;

    public const URUTAN_HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected array $daftarKelas;

    protected array $daftarMapel;

    protected array $jadwalAda;

    protected ?int $tahunAjaranAktifId;

    public function __construct()
    {
        $this->daftarKelas = Kelas::pluck('id', 'nama_kelas')->all();
        $this->daftarMapel = Mapel::pluck('id', 'nama_mapel')->all();
        $this->tahunAjaranAktifId = TahunAjaran::aktif()?->id;
        $this->jadwalAda = Jadwal::get(['kelas_id', 'mapel_id', 'hari', 'jam_mulai'])
            ->mapWithKeys(fn ($jadwal) => [
                $this->kunciJadwal((int) $jadwal->kelas_id, (int) $jadwal->mapel_id, $jadwal->hari, substr((string) $jadwal->jam_mulai, 0, 5)) => true,
            ])
            ->all();
    }

    public function isEmptyWhen(array $row): bool
    {
        return trim((string) ($row['nama_kelas'] ?? '')) === ''
            && trim((string) ($row['nama_mapel'] ?? '')) === ''
            && trim((string) ($row['hari'] ?? '')) === '';
    }

    public function prepareForValidation(array $data, int $index): array
    {
        $this->diproses++;

        return [
            'nama_kelas' => trim((string) ($data['nama_kelas'] ?? '')),
            'nama_mapel' => trim((string) ($data['nama_mapel'] ?? '')),
            'hari' => ucfirst(strtolower(trim((string) ($data['hari'] ?? '')))),
            'jam_mulai' => $this->normalisasiJam($data['jam_mulai'] ?? ''),
            'jam_selesai' => $this->normalisasiJam($data['jam_selesai'] ?? ''),
        ];
    }

    public function rules(): array
    {
        return [
            'nama_kelas' => ['required', 'string'],
            'nama_mapel' => ['required', 'string'],
            'hari' => ['required', 'in:' . implode(',', self::URUTAN_HARI)],
            'jam_mulai' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'jam_selesai' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nama_kelas.required' => 'nama kelas kosong',
            'nama_mapel.required' => 'nama mapel kosong',
            'hari.required' => 'hari kosong',
            'hari.in' => 'hari tidak valid (isi Senin sampai Minggu)',
            'jam_mulai.required' => 'jam mulai kosong',
            'jam_mulai.regex' => 'jam mulai tidak valid (format HH:MM, contoh 07:30)',
            'jam_selesai.required' => 'jam selesai kosong',
            'jam_selesai.regex' => 'jam selesai tidak valid (format HH:MM, contoh 09:30)',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($validator->getData() as $rowIndex => $baris) {
                $namaKelas = (string) ($baris['nama_kelas'] ?? '');
                $namaMapel = (string) ($baris['nama_mapel'] ?? '');
                $hari = (string) ($baris['hari'] ?? '');
                $jamMulai = (string) ($baris['jam_mulai'] ?? '');
                $jamSelesai = (string) ($baris['jam_selesai'] ?? '');

                $kelasId = $this->daftarKelas[$namaKelas] ?? null;
                if ($namaKelas !== '' && ! $kelasId) {
                    $validator->errors()->add("{$rowIndex}.nama_kelas", "kelas \"{$namaKelas}\" tidak ditemukan");
                }

                $mapelId = $this->daftarMapel[$namaMapel] ?? null;
                if ($namaMapel !== '' && ! $mapelId) {
                    $validator->errors()->add("{$rowIndex}.nama_mapel", "mapel \"{$namaMapel}\" tidak ditemukan");
                }

                $formatJamValid = preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $jamMulai)
                    && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $jamSelesai);

                if ($formatJamValid && $jamSelesai <= $jamMulai) {
                    $validator->errors()->add("{$rowIndex}.jam_selesai", 'jam selesai harus setelah jam mulai');
                }

                if ($kelasId && $mapelId && in_array($hari, self::URUTAN_HARI, true) && $formatJamValid && $jamSelesai > $jamMulai) {
                    $kunci = $this->kunciJadwal((int) $kelasId, (int) $mapelId, $hari, $jamMulai);
                    if (isset($this->jadwalAda[$kunci])) {
                        $validator->errors()->add("{$rowIndex}.jam_mulai", 'jadwal dengan kelas, mapel, hari, dan jam mulai yang sama sudah ada');
                    }
                }
            }
        });
    }

    public function onRow(Row $row): void
    {
        $baris = $row->toArray();
        $namaKelas = trim((string) ($baris['nama_kelas'] ?? ''));
        $namaMapel = trim((string) ($baris['nama_mapel'] ?? ''));
        $hari = ucfirst(strtolower(trim((string) ($baris['hari'] ?? ''))));
        $jamMulai = $this->normalisasiJam($baris['jam_mulai'] ?? '');
        $jamSelesai = $this->normalisasiJam($baris['jam_selesai'] ?? '');

        $kelasId = (int) $this->daftarKelas[$namaKelas];
        $mapelId = (int) $this->daftarMapel[$namaMapel];

        DB::transaction(function () use ($kelasId, $mapelId, $hari, $jamMulai, $jamSelesai) {
            Jadwal::create([
                'tahun_ajaran_id' => $this->tahunAjaranAktifId,
                'kelas_id' => $kelasId,
                'mapel_id' => $mapelId,
                'hari' => $hari,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
            ]);
        });

        $this->jadwalAda[$this->kunciJadwal($kelasId, $mapelId, $hari, $jamMulai)] = true;
        $this->berhasil++;
    }

    protected function normalisasiJam(mixed $nilai): string
    {
        if (is_numeric($nilai)) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $nilai)->format('H:i');
            } catch (\Throwable) {
                return trim((string) $nilai);
            }
        }

        $teks = trim((string) $nilai);

        // Sel waktu Excel kadang terbaca "07:30:00", cukup ambil HH:MM
        return strlen($teks) >= 5 && preg_match('/^\d{2}:\d{2}/', $teks)
            ? substr($teks, 0, 5)
            : $teks;
    }

    protected function kunciJadwal(int $kelasId, int $mapelId, string $hari, string $jamMulai): string
    {
        return "{$kelasId}|{$mapelId}|{$hari}|{$jamMulai}";
    }
}
