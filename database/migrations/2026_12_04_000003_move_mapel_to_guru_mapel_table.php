<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Pindahkan mapel guru yang lama (users.mapel_id) ke tabel guru_mapel, lalu hapus kolomnya.
     */
    public function up(): void
    {
        // pindahkan mapel lama tiap guru ke tabel pivot
        $guruLama = DB::table('users')->whereNotNull('mapel_id')->get();
        foreach ($guruLama as $guru) {
            DB::table('guru_mapel')->insertOrIgnore([
                'user_id' => $guru->id,
                'mapel_id' => $guru->mapel_id,
            ]);
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mapel_id']);
            $table->dropColumn('mapel_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('mapel_id')->nullable()->constrained('mapel')->nullOnDelete();
        });

        // kembalikan mapel pertama tiap guru ke kolom lama (data mapel kedua dan seterusnya tidak dikembalikan)
        $guru = DB::table('guru_mapel')->orderBy('mapel_id')->get();
        foreach ($guru as $baris) {
            DB::table('users')->where('id', $baris->user_id)->update(['mapel_id' => $baris->mapel_id]);
        }
    }
};
