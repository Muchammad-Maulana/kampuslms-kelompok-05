<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAccountProvisionCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_skips_provisioning_when_production_credentials_are_missing(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config([
            'demo.admin_password' => null,
            'demo.lecturer_password' => null,
            'demo.student_password' => null,
        ]);

        $this->artisan('demo:provision')->assertSuccessful();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_command_provisions_demo_accounts_from_configured_credentials(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config([
            'demo.admin_password' => 'Admin-secret-70a6be67',
            'demo.lecturer_password' => 'Lecturer-secret-35d672b1',
            'demo.student_password' => 'Student-secret-0e91c45d',
        ]);

        $this->artisan('demo:provision')->assertSuccessful();

        $this->assertTrue(Hash::check(
            'Admin-secret-70a6be67',
            User::where('email', 'admin@kampuslms.test')->value('password')
        ));
        $this->assertTrue(Hash::check(
            'Lecturer-secret-35d672b1',
            User::where('email', 'dosen@kampuslms.test')->value('password')
        ));
        $this->assertTrue(Hash::check(
            'Student-secret-0e91c45d',
            User::where('email', 'mahasiswa@kampuslms.test')->value('password')
        ));
    }
}
