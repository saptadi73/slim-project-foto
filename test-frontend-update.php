<?php
/**
 * Test Frontend Update Request
 * Simulasi request dari frontend dengan data yang Anda berikan
 */

// Cari kategori Seascape terlebih dahulu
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

echo "=== MENCARI KATEGORI SEASCAPE ===\n\n";

$kategori = Kategori::where('nama', 'LIKE', '%Seascape%')->first();

if (!$kategori) {
    echo "❌ Kategori Seascape tidak ditemukan. Membuat kategori baru...\n";
    $kategori = Kategori::create([
        'nama' => 'Seascape',
        'deskripsi' => 'Kategori untuk foto laut',
    ]);
    echo "✅ Kategori Seascape dibuat dengan ID: {$kategori->id}\n\n";
}

$kategoriId = $kategori->id;
$baseUrl = 'http://localhost:8000';

echo "ID Kategori: {$kategoriId}\n";
echo "Nama saat ini: {$kategori->nama}\n";
echo "Deskripsi saat ini: " . ($kategori->deskripsi ?? '(kosong)') . "\n\n";

$newData = [
    'nama' => 'Seascape',
    'deskripsi' => 'Ada sebuah tempat di mana dunia berhenti bicara. Di sana, laut bukan lagi deburan, melainkan hamparan sutra yang membisikkan rahasia kepada gunung-gunung purba. Dalam balutan hitam dan putih, alam melepaskan jubah warnanya, hanya untuk menunjukkan bahwa keagungan yang paling murni ada dalam kesederhanaan'
];

echo "=== TEST 1: PUT dengan JSON (tanpa file) ===\n";
$ch = curl_init("{$baseUrl}/kategori/{$kategoriId}");
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($newData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

// Refresh data dari database
$kategori->refresh();
echo "Deskripsi setelah update: " . substr($kategori->deskripsi ?? '(kosong)', 0, 100) . "...\n\n";

echo "=== TEST 2: POST dengan _method=PUT (multipart/form-data) ===\n";
$ch = curl_init("{$baseUrl}/kategori/{$kategoriId}");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    '_method' => 'PUT',
    'nama' => $newData['nama'],
    'deskripsi' => $newData['deskripsi'],
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

// Refresh data dari database
$kategori->refresh();
echo "Deskripsi setelah update: " . substr($kategori->deskripsi ?? '(kosong)', 0, 100) . "...\n\n";

echo "=== KESIMPULAN ===\n";
if (strpos($kategori->deskripsi, 'dunia berhenti bicara') !== false) {
    echo "✅ UPDATE BERHASIL! Deskripsi sudah terupdate.\n";
} else {
    echo "❌ UPDATE GAGAL! Deskripsi belum terupdate.\n";
    echo "\n=== PANDUAN UNTUK FRONTEND ===\n";
    echo "Jika menggunakan fetch/axios dengan FormData:\n\n";
    echo "const formData = new FormData();\n";
    echo "formData.append('_method', 'PUT');\n";
    echo "formData.append('nama', 'Seascape');\n";
    echo "formData.append('deskripsi', 'Deskripsi panjang...');\n";
    echo "// Jika ada file:\n";
    echo "// formData.append('url_foto', fileInput.files[0]);\n\n";
    echo "fetch('http://localhost:8000/kategori/{$kategoriId}', {\n";
    echo "  method: 'POST',  // <-- Penting: POST bukan PUT!\n";
    echo "  body: formData\n";
    echo "});\n\n";
    echo "ATAU jika tidak ada file upload:\n\n";
    echo "fetch('http://localhost:8000/kategori/{$kategoriId}', {\n";
    echo "  method: 'PUT',  // <-- PUT langsung\n";
    echo "  headers: { 'Content-Type': 'application/json' },\n";
    echo "  body: JSON.stringify({\n";
    echo "    nama: 'Seascape',\n";
    echo "    deskripsi: 'Deskripsi panjang...'\n";
    echo "  })\n";
    echo "});\n";
}
