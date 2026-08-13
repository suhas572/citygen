<?php

namespace App\Console\Commands;

use App\Models\Role;
use Database\Seeders\DemoReportsSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class BootstrapDataCommand extends Command
{
    protected $signature = 'citygen:bootstrap-data {--force : Run seeders even if admin roles exist}';

    protected $description = 'Seed baseline CityGen data once (roles, categories, admin)';

    public function handle(): int
    {
        $hasRoles = Role::query()->where('guard_name', 'admin')->exists();

        if ($hasRoles && ! $this->option('force')) {
            $this->info('Baseline data already present — skipping full seed.');
        } else {
            Artisan::call('db:seed', ['--force' => true]);
            $this->output->write(Artisan::output());
        }

        Artisan::call('db:seed', [
            '--class' => DemoReportsSeeder::class,
            '--force' => true,
        ]);
        $this->output->write(Artisan::output());

        return self::SUCCESS;
    }
}
