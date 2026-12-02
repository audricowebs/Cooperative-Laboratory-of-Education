<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengumpulan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kelompok_id')->nullable()->constrained('kelompok')->onDelete('set null');
            $table->string('link_tugas')->nullable();
            $table->string('berkas')->nullable();
            $table->text('catatan_siswa')->nullable();
            $table->dateTime('waktu_kumpul');
            // status: Selesai atau Terlambat
            $table->string('status');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->integer('rating_murid')->nullable();
            $table->text('komentar_guru')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumpulan');
    }
};
