<?php

namespace App\Exports;

use App\Models\AnggotaKelompok;
use App\Models\Pengumpulan;
use App\Models\Tugas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapTugasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    // penghitung nomor urut
    private $no = 0;

    // rekap satu tugas: semua siswa penerima tugas, baik yang sudah maupun belum mengumpulkan
    // kelasId = null berarti semua kelas yang dituju tugas tersebut
    public function __construct(private Tugas $tugas, private $kelasId = null)
    {
        //
    }

    public function collection(): Collection
    {
        $tugas = $this->tugas;

        // siswa yang mengumpulkan tugas ini, urut nama
        $pengumpulan = Pengumpulan::with(['siswa', 'kelas', 'kelompok'])
            ->where('tugas_id', $tugas->id)
            ->when($this->kelasId, function ($query) {
                $query->where('kelas_id', $this->kelasId);
            })
            ->get()
            ->sortBy(fn ($p) => $p->siswa->nama_lengkap)
            ->values();

        $baris = $pengumpulan->map(fn ($p) => [
            'nama' => $p->siswa->nama_lengkap,
            'kelas' => $p->kelas->nama_kelas ?? '-',
            'kelompok' => $p->kelompok ? 'Kelompok ' . $p->kelompok->nomor : '-',
            'status' => $p->status,
            'nilai' => $p->nilai !== null ? (float) $p->nilai : '-',
            'rating' => $p->rating_murid !== null ? $p->rating_murid : '-',
            'komentar' => $p->komentar_guru ?: '-',
        ]);

        // tugas kelompok: saat satu anggota mengumpulkan, semua anggota kelompoknya ikut selesai
        $lewatKelompok = collect();
        foreach ($pengumpulan->whereNotNull('kelompok_id') as $p) {
            $anggotaIds = AnggotaKelompok::where('kelompok_id', $p->kelompok_id)->pluck('user_id');
            foreach ($anggotaIds as $anggotaId) {
                $lewatKelompok->put((int) $anggotaId, [
                    'kelompok' => 'Kelompok ' . $p->kelompok->nomor,
                    'status' => $p->status . ' (lewat kelompok)',
                ]);
            }
        }

        // semua penerima tugas: murid dari tiap kelas yang dituju + murid perorangan (sesuai kelas terpilih)
        $penerima = $tugas->tugasKelas
            ->when($this->kelasId, fn ($tugasKelas) => $tugasKelas->where('kelas_id', $this->kelasId))
            ->flatMap(fn ($tugasKelas) => $tugasKelas->kelas->murid)
            ->merge($tugas->tugasMurid->map(fn ($tugasMurid) => $tugasMurid->user))
            ->when($this->kelasId, fn ($murid) => $murid->where('kelas_id', $this->kelasId))
            ->unique('id')
            ->sortBy('nama_lengkap');

        $pengumpulIds = $pengumpulan->pluck('siswa_id')->map(fn ($id) => (int) $id)->all();
        $ikutKelompok = collect();
        $belumKumpul = collect();

        foreach ($penerima as $murid) {
            if (in_array((int) $murid->id, $pengumpulIds)) {
                continue;   // sudah punya baris pengumpulan sendiri
            }

            $data = [
                'nama' => $murid->nama_lengkap,
                'kelas' => $murid->kelas->nama_kelas ?? '-',
                'nilai' => '-',
                'rating' => '-',
                'komentar' => '-',
            ];

            if ($lewatKelompok->has((int) $murid->id)) {
                // tugasnya dikumpulkan anggota kelompok lain (belum ada nilai pribadi)
                $ikutKelompok->push($data + $lewatKelompok->get((int) $murid->id));
            } else {
                $belumKumpul->push($data + ['kelompok' => '-', 'status' => 'Belum Mengumpulkan']);
            }
        }

        return $baris->concat($ikutKelompok)->concat($belumKumpul)->values();
    }

    public function headings(): array
    {
        return [
            'Nomor', 'Nama Murid', 'Rombel (Kelas)', 'Kelompok', 'Status', 'Nilai', 'Rating Murid', 'Komentar Guru',
        ];
    }

    public function map($row): array
    {
        return [
            ++$this->no,
            $row['nama'],
            $row['kelas'],
            $row['kelompok'],
            $row['status'],
            $row['nilai'],
            $row['rating'],
            $row['komentar'],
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

            // Border pada seluruh tabel, A1 sampai I{totalRows}
            "A1:I{$totalRows}" => [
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
