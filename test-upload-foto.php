<?php
/**
 * Test Upload File Kategori
 * Script untuk test apakah upload file berfungsi
 */

$kategoriId = 'e595f92e-335a-4529-8056-1c483322cabc';
$baseUrl = 'http://localhost:8000';

// Test file upload menggunakan dummy image
echo "=== TEST UPLOAD FOTO KATEGORI ===\n\n";

// Create temporary test image
$testImagePath = sys_get_temp_dir() . '/test-image.jpg';
$imageData = base64_decode('
/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAARCABQAFADASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZ3eHl6g4SFhoeIiYqSk5SVmJmaoqOkpaanqKmqsrO0tba2uLm6wsPExcbHyMnK0tPU1dbW2Nna4uPk5ebn6Onq8vP09fb2+Pn6/8QAHwEAAwEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVmJmaoqOkpaanqKmqsrO0tba2uLm6wsPExcbHyMnK0tPU1dbW2Nna4uPk5ebn6Onq8vP09fb2+Pn6/9oADAMBAAIRAxEAPwD+/KKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigD/2Q==
');
file_put_contents($testImagePath, $imageData);

echo "Test Image Path: {$testImagePath}\n";
echo "Test Image Size: " . filesize($testImagePath) . " bytes\n\n";

// Test 1: Upload with cURL (like frontend would do)
echo "=== TEST 1: POST + _method=PUT dengan File Upload ===\n";

$ch = curl_init("{$baseUrl}/kategori/{$kategoriId}");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    '_method' => 'PUT',
    'nama' => 'Seascape Updated',
    'deskripsi' => 'Deskripsi setelah upload foto baru',
    'url_foto' => curl_file_create($testImagePath, 'image/jpeg', 'test-image.jpg'),
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_VERBOSE, true);

// Capture verbose output
$verboseHandle = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_STDERR, $verboseHandle);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

if ($curlError) {
    echo "❌ cURL Error: {$curlError}\n";
} else {
    echo "HTTP Code: {$httpCode}\n";
    echo "Response: {$response}\n\n";
}

curl_close($ch);

// Check if file was uploaded
if ($httpCode === 200) {
    $responseData = json_decode($response, true);
    if ($responseData['status'] && !empty($responseData['data']['url_foto'])) {
        echo "✅ File uploaded successfully!\n";
        echo "File URL: " . $responseData['data']['url_foto'] . "\n";
        
        // Check if file exists on disk
        $filePath = __DIR__ . '/public' . $responseData['data']['url_foto'];
        if (file_exists($filePath)) {
            echo "✅ File exists on disk\n";
            echo "File size: " . filesize($filePath) . " bytes\n";
        } else {
            echo "❌ File not found on disk: {$filePath}\n";
        }
    } else {
        echo "❌ Upload response indicates failure or no file URL\n";
    }
}

// Cleanup
unlink($testImagePath);

echo "\n=== TEST SELESAI ===\n";
