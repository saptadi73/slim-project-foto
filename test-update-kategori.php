<?php
/**
 * Test Update Kategori
 * 
 * Cara menggunakan:
 * 1. Ganti $kategoriId dengan ID kategori yang ingin diupdate
 * 2. Jalankan: php test-update-kategori.php
 * 
 * CATATAN PENTING:
 * Untuk update dengan file upload via API, gunakan POST dengan _method=PUT
 * 
 * Contoh dengan cURL:
 * curl -X POST http://localhost:8000/kategori/{id} \
 *   -F "_method=PUT" \
 *   -F "nama=Kategori Updated" \
 *   -F "deskripsi=Deskripsi yang sudah diupdate" \
 *   -F "url_foto=@path/to/image.jpg"
 * 
 * Contoh dengan Postman/Insomnia:
 * - Method: POST
 * - URL: http://localhost:8000/kategori/{id}
 * - Body: form-data
 *   - _method: PUT
 *   - nama: Kategori Updated
 *   - deskripsi: Deskripsi yang sudah diupdate
 *   - url_foto: (pilih file gambar)
 */

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;
use App\Models\Kategori;

// Load env
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
}

// Setup database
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

echo "=== TEST UPDATE KATEGORI ===\n\n";

// Ambil kategori pertama untuk test
$kategori = Kategori::first();

if (!$kategori) {
    echo "❌ Tidak ada kategori di database. Buat kategori terlebih dahulu.\n";
    exit(1);
}

echo "Kategori sebelum update:\n";
echo "ID: {$kategori->id}\n";
echo "Nama: {$kategori->nama}\n";
echo "Deskripsi: " . ($kategori->deskripsi ?? '(kosong)') . "\n";
echo "URL Foto: " . ($kategori->url_foto ?? '(kosong)') . "\n";
echo "\n";

// Update deskripsi
$kategori->deskripsi = "Deskripsi yang sudah diupdate pada " . date('Y-m-d H:i:s');
$kategori->save();

echo "Kategori setelah update:\n";
echo "ID: {$kategori->id}\n";
echo "Nama: {$kategori->nama}\n";
echo "Deskripsi: " . ($kategori->deskripsi ?? '(kosong)') . "\n";
echo "URL Foto: " . ($kategori->url_foto ?? '(kosong)') . "\n";
echo "\n";

echo "✅ Update berhasil!\n\n";

echo "=== CARA UPDATE VIA API ===\n";
echo "Method: POST (bukan PUT!)\n";
echo "URL: http://localhost:8000/kategori/{$kategori->id}\n";
echo "Content-Type: multipart/form-data\n";
echo "Body:\n";
echo "  _method: PUT\n";
echo "  nama: {$kategori->nama}\n";
echo "  deskripsi: Deskripsi baru\n";
echo "  url_foto: (opsional, pilih file gambar)\n";
echo "\n";

echo "Contoh cURL:\n";
echo "curl -X POST http://localhost:8000/kategori/{$kategori->id} \\\n";
echo "  -F \"_method=PUT\" \\\n";
echo "  -F \"nama={$kategori->nama}\" \\\n";
echo "  -F \"deskripsi=Deskripsi yang sudah diupdate\"\n";
