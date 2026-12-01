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
    $rawKey = (string) (getenv('APP_KEY') ?: ($_ENV['APP_KEY'] ?? $_SERVER['APP_KEY'] ?? ''));
    $cleanKey = trim($rawKey, " \t\n\r\0\x0B\"'");

    if ($cleanKey !== $rawKey && $cleanKey !== '') {
        putenv('APP_KEY=' . $cleanKey);
        $_ENV['APP_KEY'] = $cleanKey;
        $_SERVER['APP_KEY'] = $cleanKey;
    }

    if ($cleanKey === '' || (! str_starts_with($cleanKey, 'base64:') && strlen($cleanKey) !== 32)) {
        http_response_code(503);
        header('Content-Type: text/html; charset=utf-8');
        $reason = $cleanKey === ''
            ? 'APP_KEY belum terisi di Vercel Environment Variables (atau belum di-Redeploy setelah disimpan).'
            : 'Format APP_KEY di Vercel Environment Variables tidak valid (harus diawali base64:...).';
        echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Configuration Required</title></head><body style="font-family:system-ui,sans-serif;max-width:600px;margin:64px auto;padding:24px;line-height:1.6;color:#1f2937"><h2>Vercel Environment Configuration Needed</h2><p>' . htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') . '</p><p>Buka <strong>Vercel Settings &rarr; Environment Variables</strong>, isi <code>APP_KEY</code> (contoh format: <code>base64:...</code>), centang <strong>Production</strong>, klik <strong>Save</strong>, lalu <strong>Redeploy</strong>.</p></body></html>';
        exit;
    }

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
