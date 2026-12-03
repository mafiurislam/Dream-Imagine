<?php

// Safely prepare .env, SQLite database file, and writable directories on fresh deploy (e.g. Hostinger Git deploy)
$root = dirname(__DIR__);

if (! file_exists($root . '/.env') && file_exists($root . '/.env.example')) {
    @copy($root . '/.env.example', $root . '/.env');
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
        @mkdir($dir, 0755, true);
    }
}

$sqliteFile = $root . '/database/database.sqlite';
if (! file_exists($sqliteFile)) {
    @touch($sqliteFile);
}
