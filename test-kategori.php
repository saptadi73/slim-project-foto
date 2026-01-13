<?php
/**
 * Test Script untuk Kategori dengan Photo Display
 * 
 * Usage:
 * - Jalankan di browser atau terminal dengan: php test-kategori.php
 * - Pastikan server sudah running di http://localhost:8000
 */

// Suppress headers warning
error_reporting(E_ALL & ~E_WARNING);

$baseUrl = 'http://localhost:8000';

echo "=== Kategori API Test Script ===\n\n";

// Test 1: Get All Kategori
echo "Test 1: GET /kategori (Get All Categories)\n";
echo "---\n";
$response = file_get_contents("$baseUrl/kategori");
$data = json_decode($response, true);
echo "Response: " . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n\n";

// Test 2: Create Kategori dengan Foto (Menggunakan cURL untuk file upload)
echo "Test 2: POST /kategori (Create New Category with Photo)\n";
echo "---\n";
echo "cURL Command:\n";
echo 'curl -X POST http://localhost:8000/kategori \' . "\n";
echo '  -F "nama=Landscape" \' . "\n";
echo '  -F "deskripsi=Beautiful landscape photography" \' . "\n";
echo '  -F "url_foto=@/path/to/photo.jpg"' . "\n\n";

echo "Note: Ganti /path/to/photo.jpg dengan path file foto yang valid\n\n";

// Test 3: Get Kategori by ID (menggunakan ID dari test sebelumnya)
echo "Test 3: GET /kategori/{id} (Get Category by ID)\n";
echo "---\n";
echo "Setelah berhasil create kategori, gunakan ID dari response untuk test:\n";
echo "curl -X GET http://localhost:8000/kategori/{category_uuid}\n\n";

// Test 4: Update Kategori dengan Foto Baru
echo "Test 4: PUT /kategori/{id} (Update Category with New Photo)\n";
echo "---\n";
echo 'curl -X PUT http://localhost:8000/kategori/{category_uuid} \' . "\n";
echo '  -F "nama=Updated Landscape" \' . "\n";
echo '  -F "deskripsi=Updated description" \' . "\n";
echo '  -F "url_foto=@/path/to/new_photo.jpg"' . "\n\n";

// Test 5: Update Kategori Tanpa Foto
echo "Test 5: PUT /kategori/{id} (Update Category without Photo)\n";
echo "---\n";
echo 'curl -X PUT http://localhost:8000/kategori/{category_uuid} \' . "\n";
echo '  -F "nama=New Name" \' . "\n";
echo '  -F "deskripsi=New description"' . "\n\n";

// Test 6: Delete Kategori
echo "Test 6: DELETE /kategori/{id} (Delete Category)\n";
echo "---\n";
echo "curl -X DELETE http://localhost:8000/kategori/{category_uuid}\n\n";

// Directory Check
echo "=== Directory Check ===\n";
$kategoriDir = __DIR__ . '/public/uploads/kategori';
if (is_dir($kategoriDir)) {
    echo "✓ Directory /uploads/kategori/ exists\n";
    $files = glob($kategoriDir . '/*');
    echo "  Files: " . count($files) . " file(s)\n";
    foreach ($files as $file) {
        echo "  - " . basename($file) . " (" . filesize($file) . " bytes)\n";
    }
} else {
    echo "✗ Directory /uploads/kategori/ does not exist (will be created on first upload)\n";
}

echo "\n=== Test Complete ===\n";
echo "\nTip: Untuk testing lebih mudah, gunakan tools seperti Postman atau Insomnia\n";
echo "     dengan melakukan request multipart/form-data ke endpoint di atas.\n";
