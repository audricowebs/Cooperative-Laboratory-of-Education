<?php

namespace App\Exports;

use App\Models\Pengumpulan;
use App\Models\Tugas;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapNilaiExport implements FromArray, WithStyles, ShouldAutoSize
{
    /**
     * Rekap semua tugas dalam format matriks: 1 murid = 1 baris.
     * Kolom: NIS, Nama, Rayon, lalu satu kolom per tugas (urut dibuat) berisi nilainya.
     * Murid tidak terduplikat per tugas — semua nilai berjajar horizontal di barisnya.
     * Tugas kelompok: nilai pengumpulan kelompok dianggap milik semua anggotanya.
     */
    private array $data = [];

    public function __construct(private $guruId, private $kelasId = null, private $hanyaDinilai = true)
    {
        $this->data = $this->susunData();
    }

    public function array(): array
    {
        return $this->data;
    }

    // susun seluruh isi file (baris judul + baris murid)
    protected function susunData(): array
    {
        // tugas milik guru, urut dari yang pertama dibuat (kolom 4 = tugas ke-1, dst)
        $daftarTugas = Tugas::where('guru_id', $this->guruId)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $pengumpulan = Pengumpulan::with(['kelompok.anggotaKelompok'])
            ->whereHas('tugas', function ($query) {
                $query->where('guru_id', $this->guruId);
            })
            ->when($this->kelasId, function ($query) {
                $query->where('kelas_id', $this->kelasId);
            })
            ->when($this->hanyaDinilai, function ($query) {
                $query->whereNotNull('nilai');
            })
            ->get();

        // nilai per murid per tugas: milik sendiri + nilai kelompok yang dibagikan ke semua anggota
        $nilaiPerMurid = [];
        $muridIds = collect();

        foreach ($pengumpulan as $pengumpulanItem) {
            $nilai = $pengumpulanItem->nilai !== null ? (float) $pengumpulanItem->nilai : '-';

            if ($pengumpulanItem->kelompok_id && $pengumpulanItem->kelompok) {
                foreach ($pengumpulanItem->kelompok->anggotaKelompok as $anggota) {
                    $nilaiPerMurid[(int) $anggota->user_id][(int) $pengumpulanItem->tugas_id] = $nilai;
                    $muridIds->push((int) $anggota->user_id);
                }
            } else {
                $nilaiPerMurid[(int) $pengumpulanItem->siswa_id][(int) $pengumpulanItem->tugas_id] = $nilai;
                $muridIds->push((int) $pengumpulanItem->siswa_id);
            }
        }

        $daftarMurid = User::with('kelas')
            ->whereIn('id', $muridIds->unique()->values())
            ->orderBy('nama_lengkap')
            ->orderBy('id')
            ->get();

        // baris judul: kolom 1-3 tetap, kolom 4 dst = judul tugas berurutan
        $baris = [['NIS', 'Nama', 'Rayon', ...$daftarTugas->pluck('judul')->all()]];

        foreach ($daftarMurid as $murid) {
            $baris[] = array_merge([
                $murid->username,
                $murid->nama_lengkap,
                $murid->rayon ?: '-',
            ], $daftarTugas->map(
                fn ($tugas) => $nilaiPerMurid[(int) $murid->id][(int) $tugas->id] ?? '-'
            )->all());
        }

        return $baris;
    }

    public function styles(Worksheet $sheet): array
    {
        // huruf kolom terakhir: 3 kolom tetap + 1 kolom per tugas
        $kolomTerakhir = Coordinate::stringFromColumnIndex(max(4, count($this->data[0] ?? [])));
        $totalRows = count($this->data);

        return [
            // Header (baris 1): tebal dan warna abu-abu
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9'],
                ],
            ],

            // Border pada seluruh tabel
            "A1:{$kolomTerakhir}{$totalRows}" => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }
}
