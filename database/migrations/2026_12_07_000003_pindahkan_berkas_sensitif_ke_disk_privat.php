<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration
{
    // daftar [tabel, kolom] yang dipindah ke disk privat
    protected array $peta = [
        ['karya', 'berkas'],
        ['pengumpulan', 'berkas'],
        ['riwayat_pengumpulan', 'berkas'],
        ['materi', 'berkas'],
        ['laporan', 'bukti_png'],
    ];

    /**
     * Pindahkan berkas sensitif dari disk `public` (storage/app/public) ke disk `local`
     * (storage/app/private), lalu ubah nilai kolom dari URL publik (`/storage/...`)
     * menjadi path relatif pada disk privat (mis. `karya/xxx.jpg`).
     *
     * Berkas yang sengaja tetap publik: foto profil (users.foto_profil) — tidak ikut dipindah.
     */
    public function up(): void
    {
        foreach ($this->peta as [$tabel, $kolom]) {
            $rows = DB::table($tabel)->whereNotNull($kolom)->get(['id', $kolom]);

            foreach ($rows as $row) {
                // ambil path relatif dari nilai lama apa pun yang mengandung "/storage/"
                $path = ltrim(
                    Str::contains($row->{$kolom}, '/storage/')
                        ? Str::after($row->{$kolom}, '/storage/')
                        : $row->{$kolom},
                    '/'
                );

                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('local')->writeStream($path, Storage::disk('public')->readStream($path));
                    Storage::disk('public')->delete($path);
                }

                DB::table($tabel)->where('id', $row->id)->update([$kolom => $path]);
            }
        }
    }

    /**
     * Kembalikan berkas ke disk `public` dan pulihkan format URL lama.
     */
    public function down(): void
    {
        foreach ($this->peta as [$tabel, $kolom]) {
            $rows = DB::table($tabel)->whereNotNull($kolom)->get(['id', $kolom]);

            foreach ($rows as $row) {
                $path = ltrim(Str::after($row->{$kolom}, '/storage/'), '/');

                if (Storage::disk('local')->exists($path)) {
                    Storage::disk('public')->writeStream($path, Storage::disk('local')->readStream($path));
                    Storage::disk('local')->delete($path);
                }

                DB::table($tabel)->where('id', $row->id)->update([$kolom => '/storage/' . $path]);
            }
        }
    }
};
