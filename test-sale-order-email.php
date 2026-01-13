<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Services\SaleOrderService;

echo "Testing Sale Order Creation with Email...\n";
echo str_repeat("=", 50) . "\n\n";

try {
    // Test create order dengan email
    $order = SaleOrderService::create(
        date('Y-m-d'),
        'Test Buyer with Email',
        'Jl. Test Email No. 999',
        '081234567899',
        'testbuyer@example.com',  // email
        null,  // id_member
        'pending'
    );

    echo "✓ Order created successfully!\n\n";
    echo "Order Details:\n";
    echo "- ID: {$order->id}\n";
    echo "- Nama Pembeli: {$order->nama_pembeli}\n";
    echo "- Email: " . ($order->email ?? '(null)') . "\n";
    echo "- Alamat: {$order->alamat}\n";
    echo "- No HP: {$order->no_hp}\n";
    echo "- ID Member: " . ($order->id_member ?? '(null)') . "\n";
    echo "- Status: {$order->status}\n";
    echo "- Total: {$order->total}\n";
    
    echo "\n";
    echo "Email field is " . ($order->email ? "SAVED ✓" : "NOT SAVED ✗") . "\n";

} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
