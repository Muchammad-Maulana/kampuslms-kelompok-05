<?php

namespace App\Console\Commands;

use Database\Seeders\DemoAccountSeeder;
use Illuminate\Console\Command;

class ProvisionDemoAccounts extends Command
{
    protected $signature = 'demo:provision';

    protected $description = 'Create or refresh the demo accounts from the configured credentials';

    public function handle(): int
    {
        $passwords = [
            config('demo.admin_password'),
            config('demo.lecturer_password'),
            config('demo.student_password'),
        ];

        $configured = collect($passwords)->every(
            fn ($password): bool => is_string($password) && $password !== ''
        );

        if (! $configured && app()->isProduction()) {
            $this->warn(
                'DEMO_ADMIN_PASSWORD, DEMO_LECTURER_PASSWORD, and DEMO_STUDENT_PASSWORD are incomplete; skipping demo account provisioning.'
            );

            return self::SUCCESS;
        }

        $this->call('db:seed', [
            '--class' => DemoAccountSeeder::class,
            '--force' => true,
        ]);

        $this->info('Demo accounts provisioned.');

        return self::SUCCESS;
    }
}
