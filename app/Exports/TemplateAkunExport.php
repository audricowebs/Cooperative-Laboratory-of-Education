<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

// Template import akun: baris pertama judul kolom, dua baris contoh di bawahnya.
// Password dibuat otomatis setelah import dan hanya ditampilkan pada file kredensial sekali unduh.
class TemplateAkunExport implements FromArray
{
    public function array(): array
    {
        return [
            ['nama_lengkap', 'username', 'email', 'role', 'kelas', 'rayon', 'mapel'],
            ['Budi Hartono', 'guru1', 'guru1@contoh.com', 'guru', '', '', 'Pemrograman Web'],
            ['Andi Saputra', 'murid1', 'murid1@contoh.com', 'murid', 'PPLG XI-1', 'Cicurug 1', ''],
        ];
    }
}
