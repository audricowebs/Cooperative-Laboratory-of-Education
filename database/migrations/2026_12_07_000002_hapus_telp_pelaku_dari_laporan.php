<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom `telp_pelaku` dari laporan: berisi nomor telepon pihak ketiga
     * (orang yang dilaporkan) yang tidak memberi consent dan tidak dipakai
     * untuk alur tindak lanjut apa pun.
     */
    public function up(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->dropColumn('telp_pelaku');
        });
    }

    /**
     * Kembalikan kolom (tanpa memulihkan data yang sudah dihapus).
     */
    public function down(): void
    {
        Schema::table('laporan', function (Blueprint $table) {
            $table->string('telp_pelaku')->nullable()->after('telp_pelapor');
        });
    }
};
