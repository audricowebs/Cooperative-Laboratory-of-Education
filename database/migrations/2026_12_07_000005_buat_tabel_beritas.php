<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Berita dan agenda sekolah disimpan di satu tabel dan dibedakan
     * lewat kolom kategori, karena strukturnya hampir sama.
     */
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->enum('kategori', ['berita', 'agenda'])->default('berita');
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->date('tanggal');
            $table->string('lokasi')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['kategori', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};
