<?php

// Vercel Serverless PHP Entrypoint for Laravel
$tmpStorage = '/tmp/storage';
$dirs = [
    $tmpStorage . '/framework/views',
    $tmpStorage . '/framework/cache/data',
    $tmpStorage . '/framework/sessions',
    $tmpStorage . '/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// If running on Vercel without an external MySQL host configured, use the bundled SQLite database
$dbHost = getenv('DB_HOST');
if (empty($dbHost) || $dbHost === '127.0.0.1' || $dbHost === 'localhost') {
    $bundledSqlite = __DIR__ . '/../database/database.sqlite';
    $runtimeSqlite = '/tmp/database.sqlite';

    if (file_exists($bundledSqlite) && !file_exists($runtimeSqlite)) {
        copy($bundledSqlite, $runtimeSqlite);
    } elseif (!file_exists($runtimeSqlite)) {
        touch($runtimeSqlite);
    }

    putenv('DB_CONNECTION=sqlite');
    putenv('DB_DATABASE=' . $runtimeSqlite);
    $_ENV['DB_CONNECTION'] = 'sqlite';
    $_ENV['DB_DATABASE'] = $runtimeSqlite;
    $_SERVER['DB_CONNECTION'] = 'sqlite';
    $_SERVER['DB_DATABASE'] = $runtimeSqlite;
}

putenv('VIEW_COMPILED_PATH=' . $tmpStorage . '/framework/views');
$_ENV['VIEW_COMPILED_PATH'] = $tmpStorage . '/framework/views';
$_SERVER['VIEW_COMPILED_PATH'] = $tmpStorage . '/framework/views';

require __DIR__ . '/../public/index.php';
