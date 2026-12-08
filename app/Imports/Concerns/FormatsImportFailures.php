<?php

namespace App\Imports\Concerns;

trait FormatsImportFailures
{
    protected int $berhasil = 0;

    protected int $diproses = 0;

    public function jumlahBerhasil(): int
    {
        return $this->berhasil;
    }

    public function jumlahDiproses(): int
    {
        return $this->diproses;
    }

    /**
     * Ringkasan pesan error per baris yang mudah dibaca di halaman import.
     *
     * @return array<int, string>
     */
    public function daftarError(): array
    {
        return collect($this->failures())
            ->groupBy(fn ($failure) => $failure->row())
            ->map(function ($failures, $row) {
                $pesan = $failures->flatMap(fn ($failure) => $failure->errors())->unique()->implode(', ');

                return "Baris {$row}: {$pesan}";
            })
            ->values()
            ->all();
    }
}
