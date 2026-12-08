<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CleanDatabaseMigrationTest extends TestCase
{
    public function test_full_migration_history_runs_and_rolls_back_on_isolated_sqlite(): void
    {
        $migrateExitCode = Artisan::call('migrate:fresh', [
            '--database' => 'sqlite',
            '--force' => true,
        ]);

        $this->assertSame(0, $migrateExitCode, Artisan::output());
        $this->assertTrue(Schema::connection('sqlite')->hasTable('users'));
        $this->assertTrue(Schema::connection('sqlite')->hasTable('karya'));
        $this->assertTrue(Schema::connection('sqlite')->hasTable('notifications'));
        $this->assertTrue(Schema::connection('sqlite')->hasColumn('users', 'wajib_ganti_password'));

        $rollbackExitCode = Artisan::call('migrate:rollback', [
            '--database' => 'sqlite',
            '--force' => true,
        ]);

        $this->assertSame(0, $rollbackExitCode, Artisan::output());
        $this->assertFalse(Schema::connection('sqlite')->hasTable('users'));
    }
}
