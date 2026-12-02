<?php

namespace App\Exports;

use App\Models\Pengumpulan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapNilaiExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    // penghitung nomor urut
    private $no = 0;

    // rekap semua tugas milik guru, diurutkan per tugas lalu per murid
    public function __construct(private $guruId, private $kelasId = null, private $hanyaDinilai = true)
    {
        //
    }

    public function collection(): Collection
    {
        return Pengumpulan::with(['tugas.mapel', 'siswa', 'kelas', 'kelompok'])
            ->whereHas('tugas', function ($query) {
                $query->where('guru_id', $this->guruId);
            })
            ->when($this->kelasId, function ($query) {
                $query->where('kelas_id', $this->kelasId);
            })
            // sesuai dokumen: hanya pengumpulan yang sudah dinilai
            ->when($this->hanyaDinilai, function ($query) {
                $query->whereNotNull('nilai');
            })
            ->orderBy('tugas_id')
            ->orderBy('siswa_id')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nomor',
            'Tugas',
            'Mata Pelajaran',
            'Rombel (Kelas)',
            'Nama Murid',
            'Kelompok',
            'Status',
            'Nilai',
        ];
    }

    public function map($item): array
    {
        return [
            ++$this->no,
            $item->tugas->judul,
            $item->tugas->mapel->nama_mapel,
            $item->kelas->nama_kelas ?? '-',
            $item->siswa->nama_lengkap,
            $item->kelompok ? 'Kelompok ' . $item->kelompok->nomor : '-',
            $item->status,
            $item->nilai !== null ? (float) $item->nilai : '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $totalRows = $this->collection()->count() + 1;

        return [
            // Header (baris 1): tebal dan warna abu-abu
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9D9D9'],
                ],
            ],

            // Border pada seluruh tabel, A1 sampai H{totalRows}
            "A1:H{$totalRows}" => [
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
