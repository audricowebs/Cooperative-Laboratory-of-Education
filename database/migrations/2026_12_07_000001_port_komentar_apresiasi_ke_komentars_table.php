<?php

use App\Models\Karya;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pindahkan komentar pada apresiasi (kolom apresiasi.komentar) ke forum diskusi
     * (tabel komentars), lalu hapus kolomnya — supaya karya punya satu kanal komentar.
     * Urutan: port data dulu, baru drop kolom (dijalankan dalam satu migrasi).
     */
    public function up(): void
    {
        // 1) port data: setiap komentar apresiasi yang tidak kosong jadi satu komentar forum
        $data = DB::table('apresiasi')
            ->whereNotNull('komentar')
            ->whereRaw("TRIM(komentar) <> ''")
            ->orderBy('id')
            ->get(['karya_id', 'user_id', 'komentar', 'created_at', 'updated_at'])
            ->map(fn ($row) => [
                'user_id' => $row->user_id,
                // morph type memakai nama kelas penuh (tanpa morphMap), sama seperti KomentarController
                'komentarable_type' => Karya::class,
                'komentarable_id' => $row->karya_id,
                'isi_komentar' => trim($row->komentar),
                'created_at' => $row->created_at,
                'updated_at' => $row->updated_at,
            ])
            ->all();

        foreach (array_chunk($data, 500) as $chunk) {
            DB::table('komentars')->insert($chunk);
        }

        // 2) hapus kolom komentar dari apresiasi (apresiasi kini hanya menyimpan rating)
        Schema::table('apresiasi', function (Blueprint $table) {
            $table->dropColumn('komentar');
        });
    }

    /**
     * Kembalikan kolom komentar (tanpa memulihkan data yang sudah dipindah).
     */
    public function down(): void
    {
        Schema::table('apresiasi', function (Blueprint $table) {
            $table->text('komentar')->nullable()->after('rating');
        });
    }
};
