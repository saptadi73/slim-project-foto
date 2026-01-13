<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\SaleOrder;
use App\Models\Foto;
use App\Services\SaleOrderService;

echo "Testing Get Sale Order by ID (Complete with Lines)...\n";
echo str_repeat("=", 70) . "\n\n";

// Get an order with lines
$orderWithLines = SaleOrder::whereHas('lines')->with('lines', 'lines.foto')->first();

if (!$orderWithLines) {
    echo "No orders with line items found. Creating test data...\n\n";
    
    // Get or create a foto
    $foto = Foto::first();
    if (!$foto) {
        echo "No fotos found. Please add some fotos first.\n";
        exit(1);
    }
    
    // Create order
    $order = SaleOrderService::create(
        date('Y-m-d'),
        'Test Buyer Complete',
        'Jl. Complete Test',
        '081234567890',
        'test@example.com',
        null,
        'pending'
    );
    
    // Add line item
    SaleOrderService::addLineItem(
        $order->id,
        $foto->id,
        $foto->judul,
        500000,
        2
    );
    
    echo "✓ Test data created\n\n";
    $orderWithLines = SaleOrder::with('lines', 'lines.foto')->find($order->id);
}

echo "Testing findById() method...\n";
echo str_repeat("=", 70) . "\n\n";

$result = SaleOrderService::findById($orderWithLines->id);

echo "Sale Order Details:\n";
echo "==================\n";
echo "ID: {$result->id}\n";
echo "Tanggal: {$result->tanggal}\n";
echo "Nama Pembeli: {$result->nama_pembeli}\n";
echo "Email: " . ($result->email ?? '(not set)') . "\n";
echo "Alamat: {$result->alamat}\n";
echo "No HP: {$result->no_hp}\n";
echo "Status: {$result->status}\n";
echo "Total: Rp " . number_format($result->total, 0, ',', '.') . "\n";
echo "\n";

echo "Line Items (" . $result->lines->count() . "):\n";
echo str_repeat("-", 70) . "\n";

foreach ($result->lines as $index => $line) {
    echo ($index + 1) . ". Line ID: {$line->id}\n";
    echo "   ID Foto: {$line->id_foto}\n";
    echo "   Nama Foto: {$line->nama_foto}\n";
    echo "   Harga: Rp " . number_format($line->harga, 0, ',', '.') . "\n";
    echo "   Qty: {$line->qty}\n";
    echo "   Subtotal: Rp " . number_format($line->subtotal, 0, ',', '.') . "\n";
    
    if ($line->foto) {
        echo "   Foto Details:\n";
        echo "     - Judul: {$line->foto->judul}\n";
        echo "     - Display: " . ($line->foto->display ?? '(not set)') . "\n";
        echo "     - URL Thumbnail: " . ($line->foto->url_thumbnail ?? '(not set)') . "\n";
        echo "     - Kategori: " . ($line->foto->nama_kategori ?? '(not set)') . "\n";
    } else {
        echo "   Foto: (not loaded)\n";
    }
    
    echo str_repeat("-", 70) . "\n";
}

echo "\n";
echo "✅ Endpoint: GET /sale-orders/{$result->id}\n";
echo "\nChecking if all required data is included:\n";
echo "- Sale Order Header: " . ($result ? "✓" : "✗") . "\n";
echo "- Line Items: " . ($result->lines->count() > 0 ? "✓" : "✗") . "\n";
echo "- Judul Foto: " . ($result->lines->first() && $result->lines->first()->foto ? "✓" : "✗") . "\n";
echo "- URL Thumbnail: " . ($result->lines->first() && $result->lines->first()->foto && $result->lines->first()->foto->url_thumbnail ? "✓" : "✗") . "\n";
echo "- Harga: " . ($result->lines->first() && $result->lines->first()->harga ? "✓" : "✗") . "\n";
