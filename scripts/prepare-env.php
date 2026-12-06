<?php

// Safely prepare .env, SQLite database file, and writable directories on fresh deploy (e.g. Hostinger Git deploy)
$root = dirname(__DIR__);

$envFile = $root . '/.env';
if (! file_exists($envFile) && file_exists($root . '/.env.example')) {
    @copy($root . '/.env.example', $envFile);
}

if (is_file($envFile) && is_writable($envFile)) {
    $envContent = (string) file_get_contents($envFile);
    if (preg_match('/^APP_KEY=\s*$/m', $envContent)) {
        try {
            $generatedKey = 'base64:' . base64_encode(random_bytes(32));
            $updated = preg_replace('/^APP_KEY=\s*$/m', 'APP_KEY=' . $generatedKey, $envContent, 1);
            if (is_string($updated)) {
                @file_put_contents($envFile, $updated);
            }
        } catch (Throwable) {
            // Ignore if random_bytes fails
        }
    }
}

$directories = [
    $root . '/database',
    $root . '/public/uploads',
    $root . '/storage/framework/cache/data',
    $root . '/storage/framework/sessions',
    $root . '/storage/framework/views',
    $root . '/storage/logs',
    $root . '/bootstrap/cache',
];

foreach ($directories as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
}

$sqliteFile = $root . '/database/database.sqlite';
if (! file_exists($sqliteFile)) {
    @touch($sqliteFile);
    @chmod($sqliteFile, 0664);
}
