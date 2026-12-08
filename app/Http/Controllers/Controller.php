<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;

abstract class Controller
{
    use AuthorizesRequests;

    /**
     * Sajikan berkas privat dari disk `local` untuk pengguna yang sudah lolos otorisasi.
     * Mengembalikan 404 bila berkas tidak ada supaya keberadaannya tidak bocor.
     */
    protected function berkasPrivat(?string $path)
    {
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return response()->file(Storage::disk('local')->path($path));
    }
}
