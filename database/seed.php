<?php

/**
 * Database Seeder
 * 
 * Usage: php database/seed.php
 * 
 * This script seeds initial data for roles and admin user
 */

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;
use App\Models\Role;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Foto;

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
echo "║         Database Seeder                  ║\n";
echo "╚══════════════════════════════════════════╝\n\n";

try {
    // Create roles
    echo "Creating roles...\n";
    
    $adminRole = Role::where('name', 'admin')->first();
    if (!$adminRole) {
        $adminRole = new Role();
        $adminRole->name = 'admin';
        $adminRole->label = 'Administrator';
        $adminRole->save();
        echo "✓ Role 'admin' created (ID: {$adminRole->id})\n";
    } else {
        echo "✓ Role 'admin' already exists (ID: {$adminRole->id})\n";
    }
    
    $userRole = Role::where('name', 'user')->first();
    if (!$userRole) {
        $userRole = new Role();
        $userRole->name = 'user';
        $userRole->label = 'Regular User';
        $userRole->save();
        echo "✓ Role 'user' created (ID: {$userRole->id})\n";
    } else {
        echo "✓ Role 'user' already exists (ID: {$userRole->id})\n";
    }
    
    echo "\n";
    
    // Create admin user
    echo "Creating admin user...\n";
    
    $adminUser = User::where('email', 'admin@example.com')->first();
    if (!$adminUser) {
        $adminUser = new User();
        $adminUser->name = 'Admin';
        $adminUser->email = 'admin@example.com';
        $adminUser->password = password_hash('admin123', PASSWORD_BCRYPT);
        $adminUser->save();
        echo "✓ User 'admin@example.com' created (ID: {$adminUser->id})\n";
    } else {
        echo "✓ User 'admin@example.com' already exists (ID: {$adminUser->id})\n";
    }
    
    // Assign admin role
    if (!$adminUser->roles()->where('role_id', $adminRole->id)->exists()) {
        $adminUser->roles()->attach($adminRole->id);
        echo "✓ Admin role assigned to user\n";
    } else {
        echo "✓ Admin role already assigned\n";
    }
    
    echo "\n";
    
    // Create kategori
    echo "Creating categories...\n";
    
    $categories = [
        [
            'nama' => 'Landscape',
            'deskripsi' => 'Pemandangan alam yang indah'
        ],
        [
            'nama' => 'Portrait',
            'deskripsi' => 'Fotografi potret orang'
        ],
        [
            'nama' => 'Wildlife',
            'deskripsi' => 'Fotografi satwa liar'
        ],
        [
            'nama' => 'Architecture',
            'deskripsi' => 'Fotografi arsitektur dan bangunan'
        ],
        [
            'nama' => 'Street Photography',
            'deskripsi' => 'Fotografi jalanan candid'
        ]
    ];
    
    $categoryIds = [];
    foreach ($categories as $cat) {
        $existing = Kategori::where('nama', $cat['nama'])->first();
        if (!$existing) {
            $kategori = new Kategori();
            $kategori->nama = $cat['nama'];
            $kategori->deskripsi = $cat['deskripsi'];
            $kategori->save();
            $categoryIds[] = $kategori->id;
            echo "✓ Category '{$cat['nama']}' created (ID: {$kategori->id})\n";
        } else {
            $categoryIds[] = $existing->id;
            echo "✓ Category '{$cat['nama']}' already exists (ID: {$existing->id})\n";
        }
    }
    
    echo "\n";
    
    // Create foto
    echo "Creating photos...\n";
    
    $photos = [
        [
            'judul' => 'Sunset di Bali',
            'harga' => 150000.00,
            'kategori_index' => 0,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Pantai Lombok',
            'harga' => 120000.00,
            'kategori_index' => 0,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Portrait Wanita Modern',
            'harga' => 200000.00,
            'kategori_index' => 1,
            'is_active' => true,
            'is_rental' => false
        ],
        [
            'judul' => 'Portrait Pria Profesional',
            'harga' => 180000.00,
            'kategori_index' => 1,
            'is_active' => true,
            'is_rental' => false
        ],
        [
            'judul' => 'Elang Jawa',
            'harga' => 250000.00,
            'kategori_index' => 2,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Harimau Sumatera',
            'harga' => 300000.00,
            'kategori_index' => 2,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Candi Borobudur',
            'harga' => 175000.00,
            'kategori_index' => 3,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Masjid Istiqlal Jakarta',
            'harga' => 160000.00,
            'kategori_index' => 3,
            'is_active' => true,
            'is_rental' => false
        ],
        [
            'judul' => 'Pasar Tradisional',
            'harga' => 95000.00,
            'kategori_index' => 4,
            'is_active' => true,
            'is_rental' => true
        ],
        [
            'judul' => 'Kehidupan Jalanan Jakarta',
            'harga' => 110000.00,
            'kategori_index' => 4,
            'is_active' => true,
            'is_rental' => false
        ]
    ];
    
    foreach ($photos as $photoData) {
        $existing = Foto::where('judul', $photoData['judul'])->first();
        if (!$existing) {
            $foto = new Foto();
            $foto->judul = $photoData['judul'];
            $foto->harga = $photoData['harga'];
            $foto->id_kategori = $categoryIds[$photoData['kategori_index']];
            $foto->url_thumbnail = 'https://via.placeholder.com/300x300?text=' . urlencode($photoData['judul']);
            $foto->url_watermark = 'https://via.placeholder.com/800x600?text=' . urlencode($photoData['judul']);
            $foto->url_download = 'https://via.placeholder.com/1920x1440?text=' . urlencode($photoData['judul']);
            $foto->is_active = $photoData['is_active'];
            $foto->is_rental = $photoData['is_rental'];
            $foto->save();
            echo "✓ Photo '{$photoData['judul']}' created (ID: {$foto->id})\n";
        } else {
            echo "✓ Photo '{$photoData['judul']}' already exists (ID: {$existing->id})\n";
        }
    }
    
    echo "\n╔══════════════════════════════════════════╗\n";
    echo "║      Seeding completed successfully!     ║\n";
    echo "╚══════════════════════════════════════════╝\n\n";
    
    echo "Admin credentials:\n";
    echo "Email: admin@example.com\n";
    echo "Password: admin123\n\n";
    
} catch (\Exception $e) {
    echo "✗ Error during seeding: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
