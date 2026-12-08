<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapPresensiExport implements FromArray, WithStyles, ShouldAutoSize
{
    private array $data = [];

    /**
     * Rekap presensi satu kelas.
     * Kolom: No, NIS, Nama, lalu satu kolom per pertemuan (H/I/S/A), lalu total & persentase hadir.
     *
     * @param  \Illuminate\Support\Collection  $pertemuan  daftar pertemuan pada kelas itu (sudah dengan mapel)
     * @param  \Illuminate\Support\Collection  $matriks    baris per murid dari PresensiController::susunRekap
     */
    public function __construct(private $pertemuan, private $matriks)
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
        $singkat = ['Hadir' => 'H', 'Izin' => 'I', 'Sakit' => 'S', 'Alfa' => 'A'];

        $baris = [[
            'No',
            'NIS',
            'Nama',
            ...$this->pertemuan->map(
                fn ($item) => $item->tanggal->translatedFormat('d/m') . "\n" . $item->mapel->nama_mapel
            )->all(),
            'Hadir',
            'Izin',
            'Sakit',
            'Alfa',
            '% Hadir',
        ]];

        foreach ($this->matriks as $urutan => $item) {
            $total = $item['total'];

            $baris[] = array_merge(
                [$urutan + 1, $item['murid']->username, $item['murid']->nama_lengkap],
                array_map(fn ($status) => $status ? $singkat[$status] : '-', $item['status']),
                [$total['Hadir'], $total['Izin'], $total['Sakit'], $total['Alfa'], $item['persen'] ?? '-'],
            );
        }

        return $baris;
    }

    public function styles(Worksheet $sheet): array
    {
        // huruf kolom terakhir: 3 kolom tetap + 1 kolom per pertemuan + 5 kolom ringkasan
        $kolomTerakhir = Coordinate::stringFromColumnIndex(count($this->data[0]));
        $totalRows = max(count($this->data), 1);

        return [
            // Header (baris 1): tebal, warna abu-abu, rata tengah
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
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
