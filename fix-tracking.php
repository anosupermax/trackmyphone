<?php

use App\Models\DemoLocation;
use Database\Seeders\DemoLocationSeeder;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

$basePath = is_file(__DIR__.'/vendor/autoload.php') ? __DIR__ : dirname(__DIR__);

require $basePath.'/vendor/autoload.php';

$app = require $basePath.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

echo "Track My Phone - tracking setup fix\n";
echo "===================================\n\n";

try {
    echo "Database connection: ".config('database.default')."\n\n";

    echo "1. Running database migrations...\n";
    $migrateExitCode = Artisan::call('migrate', ['--force' => true]);
    echo trim(Artisan::output())."\n";

    if ($migrateExitCode !== 0) {
        echo "Migrations failed. Please check the output above.\n";
        exit(1);
    }

    if (! Schema::hasColumn('phone_reports', 'tracking_method')) {
        echo "ERROR: The tracking_method column is still missing from phone_reports.\n";
        exit(1);
    }

    echo "\n2. Checking demo locations...\n";
    $requiredStates = count(config('nigeria.states', []));
    $activeStates = DemoLocation::query()->where('is_active', true)->distinct()->count('state');
    $activeLocations = DemoLocation::query()->where('is_active', true)->count();

    echo "Active demo locations: {$activeLocations}\n";
    echo "States with active locations: {$activeStates}/{$requiredStates}\n";

    if ($activeStates < $requiredStates) {
        echo "Some states have no active demo locations. Seeding demo locations...\n";
        $seedExitCode = Artisan::call('db:seed', [
            '--class' => DemoLocationSeeder::class,
            '--force' => true,
        ]);
        echo trim(Artisan::output())."\n";

        if ($seedExitCode !== 0) {
            echo "Seeding failed. Please check the output above.\n";
            exit(1);
        }

        $activeLocations = DemoLocation::query()->where('is_active', true)->count();
        $activeStates = DemoLocation::query()->where('is_active', true)->distinct()->count('state');

        echo "Active demo locations: {$activeLocations}\n";
        echo "States with active locations: {$activeStates}/{$requiredStates}\n";
    } else {
        echo "All states already have active demo locations.\n";
    }

    echo "\n3. Clearing cached config, routes and views...\n";
    Artisan::call('optimize:clear');
    echo trim(Artisan::output())."\n";

    echo "\nDone. Tracking setup is ready.\n";
} catch (Throwable $exception) {
    echo "\nERROR: ".$exception->getMessage()."\n";
    exit(1);
}
