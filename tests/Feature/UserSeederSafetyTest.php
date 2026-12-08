<?php

namespace Tests\Feature;

use Database\Seeders\UserSeeder;
use RuntimeException;
use Tests\TestCase;

class UserSeederSafetyTest extends TestCase
{
    public function test_demo_user_seeder_is_blocked_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);

        (new UserSeeder())->run();
    }
}
