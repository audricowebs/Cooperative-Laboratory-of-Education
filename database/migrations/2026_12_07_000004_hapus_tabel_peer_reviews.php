<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * D4 — hapus fitur peer-review kelompok (skor kontribusi 1-5 tidak dipakai untuk penilaian).
     */
    public function up(): void
    {
        Schema::dropIfExists('peer_reviews');
    }

    public function down(): void
    {
        Schema::create('peer_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelompok_id')->constrained('kelompok')->onDelete('cascade');
            $table->foreignId('penilai_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('dinilai_id')->constrained('users')->onDelete('cascade');
            $table->unsignedTinyInteger('skor_kontribusi');
            $table->text('komentar')->nullable();
            $table->timestamps();

            $table->unique(['kelompok_id', 'penilai_id', 'dinilai_id']);
            $table->index(['kelompok_id', 'dinilai_id']);
        });
    }
};
