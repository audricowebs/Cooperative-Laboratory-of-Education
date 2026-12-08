<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->enum('status_pengumpulan', ['menunggu_nilai', 'perlu_revisi', 'selesai', 'terlambat'])
                ->default('menunggu_nilai')
                ->after('status');
            $table->text('catatan_guru')->nullable()->after('komentar_guru');
        });

        // Sinkronkan data pengumpulan yang sudah ada sebelum kolom baru ditambahkan
        DB::table('pengumpulan')
            ->whereNotNull('nilai')
            ->where('status', 'Terlambat')
            ->update(['status_pengumpulan' => 'terlambat']);

        DB::table('pengumpulan')
            ->whereNotNull('nilai')
            ->where('status', '!=', 'Terlambat')
            ->update(['status_pengumpulan' => 'selesai']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengumpulan', function (Blueprint $table) {
            $table->dropColumn(['status_pengumpulan', 'catatan_guru']);
        });
    }
};
