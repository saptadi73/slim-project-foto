<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\SaleOrder;

echo "Checking existing Sale Orders in database...\n";
echo str_repeat("=", 80) . "\n\n";

$orders = SaleOrder::orderBy('created_at', 'desc')->limit(10)->get();

if ($orders->isEmpty()) {
    echo "No sale orders found in database.\n";
} else {
    echo "Found " . $orders->count() . " recent sale orders:\n\n";
    
    foreach ($orders as $order) {
        echo "Order ID: {$order->id}\n";
        echo "  Nama Pembeli: {$order->nama_pembeli}\n";
        echo "  Email: " . ($order->email ?? '(not set)') . "\n";
        echo "  No HP: {$order->no_hp}\n";
        echo "  ID Member: " . ($order->id_member ?? '(not linked)') . "\n";
        echo "  Created: {$order->created_at}\n";
        echo str_repeat("-", 80) . "\n";
    }
}

// Count orders with and without email
$totalOrders = SaleOrder::count();
$ordersWithEmail = SaleOrder::whereNotNull('email')->where('email', '!=', '')->count();
$ordersWithoutEmail = $totalOrders - $ordersWithEmail;

echo "\nSummary:\n";
echo "- Total Orders: $totalOrders\n";
echo "- Orders with Email: $ordersWithEmail\n";
echo "- Orders without Email: $ordersWithoutEmail\n";
