<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserPasswordMigrationTest extends TestCase
{
    public function test_migration_adds_a_disabled_by_default_flag_and_can_rollback(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('password');
        });

        $migration = require database_path('migrations/2026_12_08_000001_add_wajib_ganti_password_to_users_table.php');
        $migration->up();

        $this->assertTrue(Schema::hasColumn('users', 'wajib_ganti_password'));

        DB::table('users')->insert(['password' => 'existing-hash']);
        $this->assertDatabaseHas('users', ['id' => 1, 'wajib_ganti_password' => false]);

        $migration->down();
        $this->assertFalse(Schema::hasColumn('users', 'wajib_ganti_password'));
    }
}
