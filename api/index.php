<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$storageDir = __DIR__ . '/../storage';
$isServerless = (bool) (
    getenv('VERCEL')
    || getenv('VERCEL_ENV')
    || getenv('VERCEL_RUNTIME')
    || isset($_SERVER['VERCEL'])
    || isset($_ENV['VERCEL'])
    || (DIRECTORY_SEPARATOR === '/' && ! is_writable($storageDir))
);

if ($isServerless) {
    foreach ([
        '/tmp/views',
        '/tmp/storage/app/public',
        '/tmp/storage/framework/cache/data',
        '/tmp/storage/framework/sessions',
        '/tmp/storage/framework/testing',
        '/tmp/storage/framework/views',
        '/tmp/storage/logs',
    ] as $dir) {
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    $dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? 'sqlite');
    $hasExternalDb = (bool) (getenv('DB_URL') || getenv('DB_HOST') || ($_ENV['DB_URL'] ?? null) || ($_ENV['DB_HOST'] ?? null));

    if ($dbConnection === 'sqlite' && ! $hasExternalDb) {
        $sqlitePath = '/tmp/database.sqlite';
        putenv('DB_DATABASE=' . $sqlitePath);
        $_ENV['DB_DATABASE'] = $sqlitePath;
        $_SERVER['DB_DATABASE'] = $sqlitePath;
    }
}

if (file_exists($maintenance = __DIR__ . '/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__ . '/../vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__ . '/../bootstrap/app.php';

if ($isServerless) {
    $app->useStoragePath('/tmp/storage');

    $dbConnection = getenv('DB_CONNECTION') ?: ($_ENV['DB_CONNECTION'] ?? 'sqlite');
    $hasExternalDb = (bool) (getenv('DB_URL') || getenv('DB_HOST') || ($_ENV['DB_URL'] ?? null) || ($_ENV['DB_HOST'] ?? null));
    $sqlitePath = '/tmp/database.sqlite';
    $readyMarker = '/tmp/.db_seeded_v1';

    if ($dbConnection === 'sqlite' && ! $hasExternalDb && ! file_exists($readyMarker)) {
        if (! file_exists($sqlitePath)) {
            touch($sqlitePath);
        }
        /** @var Kernel $console */
        $console = $app->make(Kernel::class);
        $console->call('migrate', ['--force' => true]);
        $console->call('db:seed', ['--class' => 'Database\\Seeders\\ArabianStarSeeder', '--force' => true]);
        @file_put_contents($readyMarker, (string) time());
    }
}

$app->handleRequest(Request::capture());
