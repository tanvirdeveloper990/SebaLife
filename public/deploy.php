<?php

/**
 * One-time production installer — runs database migrations and seeds the real site
 * content, without needing SSH or a terminal. Visit this file once in the browser with
 * ?token=<DEPLOY_TOKEN from .env>, then DELETE this file immediately afterwards.
 *
 * Example: https://yourdomain.com/deploy.php?token=xxxxxxxx
 */

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain; charset=utf-8');

$expected = env('DEPLOY_TOKEN');
$given = $_GET['token'] ?? '';

if (! $expected || ! $given || ! hash_equals((string) $expected, (string) $given)) {
    http_response_code(403);
    echo "Forbidden.\n\nAdd ?token=YOUR_DEPLOY_TOKEN to the URL — the token is the DEPLOY_TOKEN value in your .env file.";
    exit;
}

try {
    if (App\Models\Customer::query()->exists()) {
        http_response_code(409);
        echo "Refusing to run: this database already has customer records. This installer is only for a brand-new, empty database.\n";
        echo "If you really want to re-run it, empty the database first.";
        exit;
    }
} catch (\Throwable $e) {
    // Table doesn't exist yet — a genuinely fresh database, safe to proceed.
}

echo "Running migrations...\n";
Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
echo Illuminate\Support\Facades\Artisan::output();

echo "\nSeeding production content...\n";
Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\ProductionSeeder', '--force' => true]);
echo Illuminate\Support\Facades\Artisan::output();

echo "\n\n=====================================================\n";
echo "DONE. Now go delete this file (public/deploy.php) — right now, before doing anything else.\n";
echo "Save the admin email + password shown above somewhere safe; it will not be shown again.\n";
echo "=====================================================\n";
