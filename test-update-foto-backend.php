<?php
/**
 * Test Update Foto dengan File Upload
 */

$fotoId = '0d1af08e-9d21-4c91-97a4-9e2a248c643e';
$baseUrl = 'http://localhost:8000';

echo "=== TEST UPDATE FOTO WITH FILE UPLOAD ===\n\n";

// Create temporary test image
$testImagePath = sys_get_temp_dir() . '/test-foto-thumbnail.jpg';
$imageData = base64_decode('
/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCABQAFADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZ3eHl6g4SFhoeIiYqSk5SVmJmaoqOkpaanqKmqsrO0tba2uLm6wsPExcbHyMnK0tPU1dbW2Nna4uPk5ebn6Onq8vP09fb2+Pn6/8QAHwEAAwEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVmJmaoqOkpaanqKmqsrO0tba2uLm6wsPExcbHyMnK0tPU1dbW2Nna4uPk5ebn6Onq8vP09fb2+Pn6/9oADAMBAAIRAxEAPwD+/KKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigD/9k=
');
file_put_contents($testImagePath, $imageData);

echo "Test Image: {$testImagePath}\n";
echo "File Size: " . filesize($testImagePath) . " bytes\n\n";

// Test 1: Update with FormData (with file upload) - POST with _method=PUT
echo "=== TEST 1: POST + _method=PUT dengan File ===\n";

$ch = curl_init("{$baseUrl}/foto/{$fotoId}");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    '_method' => 'PUT',
    'judul' => 'Tangga - Updated via Test',
    'harga' => '550000',
    'foto_thumbnail' => curl_file_create($testImagePath, 'image/jpeg', 'test-thumbnail.jpg'),
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

$result = json_decode($response, true);

if ($httpCode === 200 && $result['status']) {
    echo "✅ TEST 1 PASSED!\n";
    echo "Thumbnail URL: " . ($result['data']['url_thumbnail'] ?? 'null') . "\n";
    
    // Check if file exists
    if (!empty($result['data']['url_thumbnail'])) {
        $filePath = __DIR__ . '/public' . $result['data']['url_thumbnail'];
        if (file_exists($filePath)) {
            echo "✅ File exists on disk: " . filesize($filePath) . " bytes\n";
        } else {
            echo "❌ File NOT found on disk\n";
        }
    }
} else {
    echo "❌ TEST 1 FAILED!\n";
    echo "Message: " . ($result['message'] ?? 'Unknown error') . "\n";
}

echo "\n";

// Test 2: Update with JSON (no file upload)
echo "=== TEST 2: PUT dengan JSON (text only) ===\n";

$ch = curl_init("{$baseUrl}/foto/{$fotoId}");
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'judul' => 'Tangga - Updated Text Only',
    'harga' => '600000',
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: {$httpCode}\n";
echo "Response: {$response}\n\n";

$result = json_decode($response, true);

if ($httpCode === 200 && $result['status']) {
    echo "✅ TEST 2 PASSED!\n";
    echo "Judul: " . ($result['data']['judul'] ?? '') . "\n";
    echo "Harga: " . ($result['data']['harga'] ?? '') . "\n";
} else {
    echo "❌ TEST 2 FAILED!\n";
    echo "Message: " . ($result['message'] ?? 'Unknown error') . "\n";
}

// Cleanup
unlink($testImagePath);

echo "\n=== TEST SELESAI ===\n";
