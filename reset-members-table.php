<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/');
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

echo "Resetting members table...\n";

try {
    $schema = $capsule::schema();
    
    // Drop table if exists
    if ($schema->hasTable('members')) {
        echo "Dropping existing 'members' table...\n";
        $schema->drop('members');
    }
    
    // Create fresh table
    $schema->create('members', function ($table) {
        $table->uuid('id')->primary();
        $table->string('nama', 255);
        $table->string('email', 255)->unique();
        $table->string('password', 255);
        $table->string('no_hp', 20)->nullable();
        $table->text('alamat')->nullable();
        $table->string('kota', 100)->nullable();
        $table->string('provinsi', 100)->nullable();
        $table->string('kode_pos', 10)->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamp('last_login')->nullable();
        $table->timestamps();
        
        // Index untuk pencarian
        $table->index('email');
        $table->index('is_active');
    });
    
    echo "✓ Members table reset successfully (clean slate)\n";
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
