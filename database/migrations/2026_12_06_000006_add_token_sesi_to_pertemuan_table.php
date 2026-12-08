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
        Schema::table('pertemuan', function (Blueprint $table) {
            $table->string('kode_sesi', 16)->nullable()->unique()->after('topik');
            $table->timestamp('batas_waktu_kode')->nullable()->after('kode_sesi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pertemuan', function (Blueprint $table) {
            $table->dropUnique(['kode_sesi']);
            $table->dropColumn(['kode_sesi', 'batas_waktu_kode']);
        });
    }
};
