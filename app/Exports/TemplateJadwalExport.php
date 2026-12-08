<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

// Template import jadwal: baris pertama judul kolom, dua baris contoh di bawahnya.
// nama_kelas & nama_mapel harus sama persis dengan yang ada di menu Kelas / Mata Pelajaran.
class TemplateJadwalExport implements FromArray
{
    public function array(): array
    {
        return [
            ['nama_kelas', 'nama_mapel', 'hari', 'jam_mulai', 'jam_selesai'],
            ['PPLG XI-1', 'Pemrograman Web', 'Senin', '07:30', '09:30'],
            ['PPLG XI-1', 'Basis Data', 'Selasa', '09:30', '11:30'],
        ];
    }
}
