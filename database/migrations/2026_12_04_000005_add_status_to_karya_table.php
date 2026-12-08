<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Karya harus disetujui wali kelas dulu sebelum tampil ke semua orang.
     * status: menunggu (baru dikirim), disetujui (tampil di galeri), ditolak (dikembalikan ke murid).
     */
    public function up(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->string('status')->default('menunggu')->after('berkas');
            $table->text('catatan_wali')->nullable()->after('status');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete()->after('catatan_wali');
            $table->timestamp('disetujui_pada')->nullable()->after('disetujui_oleh');
        });

        // karya yang sudah ada sebelum fitur ini sudah tampil di galeri, jadi dianggap disetujui
        DB::table('karya')->update(['status' => 'disetujui']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->dropConstrainedForeignId('disetujui_oleh');
            $table->dropColumn(['disetujui_pada', 'catatan_wali', 'status']);
        });
    }
};
