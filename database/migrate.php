<?php

/**
 * Database Migration Runner
 * 
 * Usage: php database/migrate.php
 * 
 * This script runs all migration files in the migrations folder
 * in alphabetical order (001, 002, 003, etc.)
 */

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

// Load environment variables
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

// Setup database connection
$capsule = new Capsule;
$capsule->addConnection([
    'driver'    => $_ENV['DB_DRIVER'] ?? 'pgsql',
    'host'      => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'database'  => $_ENV['DB_NAME'] ?? 'erpmini',
    'username'  => $_ENV['DB_USERNAME'] ?? 'openpg',
    'password'  => $_ENV['DB_PASSWORD'] ?? 'openpgpwd',
    'charset'   => $_ENV['DB_CHARSET'] ?? 'utf8',
    'prefix'    => $_ENV['DB_PREFIX'] ?? '',
    'schema'    => $_ENV['DB_SCHEMA'] ?? 'public',
    'port'      => (int)($_ENV['DB_PORT'] ?? 5432),
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

date_default_timezone_set($_ENV['APP_TZ'] ?? 'Asia/Jakarta');

echo "\n╔══════════════════════════════════════════╗\n";
echo "║      Database Migration Runner           ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

echo "Database: " . ($_ENV['DB_NAME'] ?? 'erpmini') . "\n";
echo "Host: " . ($_ENV['DB_HOST'] ?? '127.0.0.1') . "\n\n";

// Get all migration files
$migrationPath = __DIR__ . '/migrations';
$files = glob($migrationPath . '/*.php');
sort($files);

if (empty($files)) {
    echo "⚠ No migration files found in: $migrationPath\n";
    exit(1);
}

echo "Found " . count($files) . " migration file(s)\n\n";

// Run each migration
foreach ($files as $file) {
    $filename = basename($file);
    echo "Running: $filename\n";
    
    try {
        require $file;
    } catch (\Exception $e) {
        $errorMsg = $e->getMessage();
        // Skip if table already exists
        if (strpos($errorMsg, 'already exists') !== false) {
            echo "⊘ Table already exists (skipped)\n";
        } else {
            echo "✗ Error running $filename: " . $errorMsg . "\n";
            echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
            exit(1);
        }
    }
}

echo "\n╔══════════════════════════════════════════╗\n";
echo "║   All migrations completed successfully! ║\n";
echo "╚══════════════════════════════════════════╝\n\n";
