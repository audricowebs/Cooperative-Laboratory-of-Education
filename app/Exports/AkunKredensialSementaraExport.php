<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;

class AkunKredensialSementaraExport implements FromArray
{
    public function __construct(private readonly array $kredensial)
    {
    }

    public function array(): array
    {
        return [
            ['nama_lengkap', 'username', 'email', 'password_sementara'],
            ...array_map(fn (array $akun) => [
                $akun['nama_lengkap'],
                $akun['username'],
                $akun['email'],
                $akun['password_sementara'],
            ], $this->kredensial),
        ];
    }
}
