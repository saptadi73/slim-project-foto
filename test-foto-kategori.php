<?php
require_once __DIR__ . '/bootstrap/app.php';

use App\Services\FotoService;
use App\Services\KategoriService;

echo "=== FOTO BY KATEGORI TEST ===\n\n";

// Get first kategori to use for testing
echo "Step 1: Get all kategoris\n";
$kategoris = KategoriService::getAll();
if (empty($kategoris)) {
    echo "❌ No kategoris found. Please create kategoris first.\n";
    exit(1);
}

$first_kategori = $kategoris[0];
$kategori_id = $first_kategori['id'];
echo "✓ Found kategori: {$first_kategori['nama_kategori']} (ID: {$kategori_id})\n\n";

// Test: Get fotos by kategori
echo "Step 2: Get fotos by kategori\n";
$fotos = FotoService::getByKategori($kategori_id);
echo "✓ Retrieved " . count($fotos) . " photos\n";

if (count($fotos) > 0) {
    echo "\nPhotos in kategori '{$first_kategori['nama_kategori']}':\n";
    foreach ($fotos as $foto) {
        echo "  - ID: {$foto->id}\n";
        echo "    Title: {$foto->judul}\n";
        echo "    Price: {$foto->harga}\n";
        echo "    Rental: " . ($foto->is_rental ? 'Yes' : 'No') . "\n";
        echo "    Active: " . ($foto->is_active ? 'Yes' : 'No') . "\n";
        if ($foto->kategori) {
            echo "    Category: {$foto->kategori->nama_kategori}\n";
        }
        echo "\n";
    }
} else {
    echo "ℹ No photos in this category\n";
}

// Test 2: Get fotos from another kategori if available
if (count($kategoris) > 1) {
    echo "\nStep 3: Test with another kategori\n";
    $second_kategori = $kategoris[1];
    $second_kategori_id = $second_kategori['id'];
    
    $fotos2 = FotoService::getByKategori($second_kategori_id);
    echo "✓ Retrieved " . count($fotos2) . " photos from '{$second_kategori['nama_kategori']}'\n";
}

// Test 3: Test with non-existent kategori
echo "\nStep 4: Test with non-existent kategori ID\n";
$fake_id = '00000000-0000-0000-0000-000000000000';
$fotos_fake = FotoService::getByKategori($fake_id);
echo "✓ Retrieved " . count($fotos_fake) . " photos (should be 0)\n";

echo "\n✅ All tests completed!\n";
