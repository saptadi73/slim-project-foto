<?php

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\Models\User;
use App\Models\Role;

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
echo "Debug Login Test\n";
echo "═══════════════════════════════════════════\n\n";

$email = 'admin@example.com';
$password = 'admin123';

echo "Looking for user with email: $email\n";
$user = User::where('email', $email)->with('roles')->first();

if (!$user) {
    echo "✗ User not found!\n";
    echo "\nAll users in database:\n";
    $allUsers = User::all();
    foreach ($allUsers as $u) {
        echo "  - {$u->email}\n";
    }
} else {
    echo "✓ User found! ID: {$user->id}\n";
    echo "  Name: {$user->name}\n";
    echo "  Email: {$user->email}\n";
    echo "  Password Hash: {$user->password}\n";
    echo "  Roles: " . json_encode($user->roles->pluck('name')->toArray()) . "\n\n";
    
    echo "Verifying password...\n";
    if (password_verify($password, $user->password)) {
        echo "✓ Password verification PASSED!\n";
    } else {
        echo "✗ Password verification FAILED!\n";
        echo "  Testing alternative password hasher...\n";
        
        // Try other common hashers
        if (hash_equals(hash('sha256', $password), $user->password)) {
            echo "  ✓ Password matches SHA256 hash\n";
        }
    }
}
