<?php
require_once __DIR__ . '/bootstrap/app.php';

use App\Services\FotoService;
use App\Services\KategoriService;

echo "=== FOTO BY MULTIPLE KATEGORIS TEST ===\n\n";

// Get kategoris to use for testing
echo "Step 1: Get all kategoris\n";
$kategoris = KategoriService::getAll();
if (count($kategoris) < 2) {
    echo "⚠ Need at least 2 kategoris for this test. Found: " . count($kategoris) . "\n";
    echo "Test will continue with available kategoris...\n\n";
}

$kategoris = collect($kategoris)->toArray(); // Convert to array
$kategori_ids = [];
foreach (array_slice($kategoris, 0, 3) as $kat) {
    $kategori_ids[] = $kat['id'];
}

echo "✓ Using " . count($kategori_ids) . " kategoris for test\n";
foreach ($kategori_ids as $id) {
    echo "  - $id\n";
}
echo "\n";

// Test 1: Get fotos by multiple kategoris
echo "Test 1: Get fotos by multiple kategoris (active only)\n";
$fotos = FotoService::getByMultipleKategoris($kategori_ids, true);
echo "✓ Retrieved " . count($fotos) . " photos from multiple categories\n\n";

if (count($fotos) > 0) {
    echo "Photos breakdown by category:\n";
    $by_category = [];
    foreach ($fotos as $foto) {
        $cat_name = $foto->kategori ? $foto->kategori->nama_kategori : 'Unknown';
        if (!isset($by_category[$cat_name])) {
            $by_category[$cat_name] = 0;
        }
        $by_category[$cat_name]++;
    }
    
    foreach ($by_category as $cat_name => $count) {
        echo "  - $cat_name: $count photos\n";
    }
    
    echo "\nSample photos:\n";
    foreach (array_slice($fotos, 0, 3) as $foto) {
        echo "  - {$foto->judul} ({$foto->kategori->nama_kategori}) - \${$foto->harga}\n";
    }
    echo "\n";
}

// Test 2: Get with empty array (should return empty)
echo "Test 2: Get with empty array (should return empty)\n";
$fotos_empty = FotoService::getByMultipleKategoris([]);
echo "✓ Retrieved " . count($fotos_empty) . " photos (expected 0)\n\n";

// Test 3: Get including inactive
if (count($kategori_ids) > 0) {
    echo "Test 3: Get including inactive photos\n";
    $fotos_all = FotoService::getByMultipleKategoris($kategori_ids, false);
    echo "✓ Retrieved " . count($fotos_all) . " photos (active + inactive)\n";
    echo "  Total in previous query (active only): " . count($fotos) . "\n";
    echo "  Inactive count: " . (count($fotos_all) - count($fotos)) . "\n\n";
}

// Test 4: Get with single kategori
if (count($kategori_ids) > 0) {
    echo "Test 4: Get with single kategori in array\n";
    $fotos_single = FotoService::getByMultipleKategoris([$kategori_ids[0]]);
    echo "✓ Retrieved " . count($fotos_single) . " photos from single category\n\n";
}

// Test 5: Get with comma-separated string (should work)
if (count($kategori_ids) > 1) {
    echo "Test 5: Get with comma-separated string\n";
    $csv_ids = implode(',', array_slice($kategori_ids, 0, 2));
    $fotos_csv = FotoService::getByMultipleKategoris($csv_ids);
    echo "✓ Retrieved " . count($fotos_csv) . " photos using CSV format\n\n";
}

echo "✅ All tests completed!\n";
