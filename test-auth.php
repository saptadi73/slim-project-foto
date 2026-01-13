<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\Services\AuthService;

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/');
    $dotenv->load();
}

// Setup database connection
try {
    $capsule = new Capsule;
    $capsule->addConnection([
        'driver'    => $_ENV['DB_DRIVER'] ?? 'pgsql',
        'host'      => $_ENV['DB_HOST'] ?? 'localhost',
        'database'  => $_ENV['DB_NAME'] ?? 'foto_project',
        'username'  => $_ENV['DB_USERNAME'] ?? 'openpg',
        'password'  => $_ENV['DB_PASSWORD'] ?? 'openpgpwd',
        'charset'   => $_ENV['DB_CHARSET'] ?? 'utf8',
        'prefix'    => $_ENV['DB_PREFIX'] ?? '',
        'schema'    => $_ENV['DB_SCHEMA'] ?? 'public',
        'port'      => (int)($_ENV['DB_PORT'] ?? 5432),
    ]);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();
} catch (\Exception $e) {
    echo "Database connection error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "═══════════════════════════════════════════\n";
echo "Test Auth Service Login\n";
echo "═══════════════════════════════════════════\n\n";

$result = AuthService::login('admin@example.com', 'admin123');

echo "Result:\n";
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";

if ($result['success']) {
    echo "✓ Login successful!\n";
    echo "Token (first 50 chars): " . substr($result['token'], 0, 50) . "...\n";
} else {
    echo "✗ Login failed: " . $result['message'] . "\n";
}
