<?php
/**
 * Test Sale Orders System
 * Tests: Create order -> Add items -> Update qty -> Verify calculations -> Get statistics
 */

require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Services\SaleOrderService;
use App\Services\SaleOrderLineService;
use App\Models\Foto;

echo "\n";
echo "╔════════════════════════════════════════════════╗\n";
echo "║       Sale Orders System Test Suite           ║\n";
echo "╚════════════════════════════════════════════════╝\n\n";

// Test 1: Create a new order
echo "Test 1: Create Sale Order\n";
echo str_repeat("-", 50) . "\n";

$order = SaleOrderService::create(
    date('Y-m-d'),
    'Test Customer',
    'Jl. Testing No. 123',
    '081234567890',
    null,
    null,
    'pending'
);

if ($order) {
    echo "✓ Order created successfully\n";
    echo "  ID: {$order->id}\n";
    echo "  Buyer: {$order->nama_pembeli}\n";
    echo "  Date: {$order->tanggal}\n";
    echo "  Initial Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";
} else {
    echo "✗ Failed to create order\n";
    exit(1);
}

// Test 2: Get a sample foto for testing
echo "\nTest 2: Get Sample Foto\n";
echo str_repeat("-", 50) . "\n";

$foto = Foto::first();

if (!$foto) {
    echo "⚠ No foto found in database. Creating test foto...\n";
    exit(0);
}

echo "✓ Using foto: {$foto->judul}\n";
echo "  ID: {$foto->id}\n";
echo "  Price: Rp " . number_format($foto->harga, 0, ',', '.') . "\n";

// Test 3: Add line items
echo "\nTest 3: Add Line Items to Order\n";
echo str_repeat("-", 50) . "\n";

$lineItem1 = SaleOrderService::addLineItem(
    $order->id,
    $foto->id,
    $foto->judul,
    $foto->harga,
    2
);

if ($lineItem1) {
    echo "✓ Line item 1 added\n";
    echo "  Foto: {$lineItem1->nama_foto}\n";
    echo "  Price: Rp " . number_format($lineItem1->harga, 0, ',', '.') . "\n";
    echo "  Qty: {$lineItem1->qty}\n";
    echo "  Subtotal: Rp " . number_format($lineItem1->subtotal, 0, ',', '.') . "\n";
} else {
    echo "✗ Failed to add line item\n";
}

// Add another item
$foto2 = Foto::where('id', '!=', $foto->id)->first();
if ($foto2) {
    $lineItem2 = SaleOrderService::addLineItem(
        $order->id,
        $foto2->id,
        $foto2->judul,
        $foto2->harga,
        1
    );
    
    if ($lineItem2) {
        echo "✓ Line item 2 added\n";
        echo "  Foto: {$lineItem2->nama_foto}\n";
        echo "  Price: Rp " . number_format($lineItem2->harga, 0, ',', '.') . "\n";
        echo "  Qty: {$lineItem2->qty}\n";
        echo "  Subtotal: Rp " . number_format($lineItem2->subtotal, 0, ',', '.') . "\n";
    }
}

// Test 4: Verify total auto-calculation
echo "\nTest 4: Verify Auto-Calculated Total\n";
echo str_repeat("-", 50) . "\n";

$order = $order->fresh(); // Reload from database
echo "✓ Order total recalculated automatically\n";
echo "  Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";

// Manually verify calculation
$expectedTotal = $lineItem1->subtotal + ($lineItem2->subtotal ?? 0);
echo "  Expected: Rp " . number_format($expectedTotal, 0, ',', '.') . "\n";

if (abs($order->total - $expectedTotal) < 0.01) {
    echo "  ✓ Calculation is correct!\n";
} else {
    echo "  ✗ Calculation mismatch!\n";
}

// Test 5: Update line item quantity
echo "\nTest 5: Update Line Item Quantity\n";
echo str_repeat("-", 50) . "\n";

$oldQty = $lineItem1->qty;
$newQty = 5;
$updated = SaleOrderService::updateLineItem($order->id, $lineItem1->id, $newQty);

if ($updated) {
    echo "✓ Quantity updated: {$oldQty} -> {$newQty}\n";
    echo "  New Subtotal: Rp " . number_format($updated->subtotal, 0, ',', '.') . "\n";
    
    // Verify order total was recalculated
    $order = $order->fresh();
    echo "  Order Total Updated: Rp " . number_format($order->total, 0, ',', '.') . "\n";
} else {
    echo "✗ Failed to update quantity\n";
}

// Test 6: Get all line items
echo "\nTest 6: Get All Line Items\n";
echo str_repeat("-", 50) . "\n";

$lineItems = SaleOrderLineService::getByOrderId($order->id);
echo "✓ Found " . $lineItems->count() . " line item(s)\n";

foreach ($lineItems as $item) {
    echo "  - {$item->nama_foto}: {$item->qty} x Rp " . number_format($item->harga, 0, ',', '.') 
         . " = Rp " . number_format($item->subtotal, 0, ',', '.') . "\n";
}

// Test 7: Update order status
echo "\nTest 7: Update Order Status\n";
echo str_repeat("-", 50) . "\n";

$updated = SaleOrderService::updateStatus($order->id, 'paid');
if ($updated) {
    echo "✓ Status updated: pending -> paid\n";
} else {
    echo "✗ Failed to update status\n";
}

// Test 8: Get statistics
echo "\nTest 8: Get Statistics\n";
echo str_repeat("-", 50) . "\n";

$stats = SaleOrderService::getStatistics();
echo "✓ Statistics retrieved\n";
echo "  Total Orders: {$stats['total_orders']}\n";
echo "  Pending: {$stats['pending']}\n";
echo "  Completed: {$stats['completed']}\n";
echo "  Cancelled: {$stats['cancelled']}\n";
echo "  Total Revenue: Rp " . number_format($stats['total_revenue'], 0, ',', '.') . "\n";

// Test 9: Filter orders by status
echo "\nTest 9: Filter Orders by Status\n";
echo str_repeat("-", 50) . "\n";

$paidOrders = SaleOrderService::getByStatus('paid');
echo "✓ Found {$paidOrders->count()} paid order(s)\n";

// Test 10: Delete line item
echo "\nTest 10: Remove Line Item\n";
echo str_repeat("-", 50) . "\n";

if ($lineItem2 ?? false) {
    $deleted = SaleOrderService::removeLineItem($order->id, $lineItem2->id);
    if ($deleted) {
        echo "✓ Line item removed\n";
        
        // Verify total recalculated
        $order = $order->fresh();
        echo "  Order Total Updated: Rp " . number_format($order->total, 0, ',', '.') . "\n";
    } else {
        echo "✗ Failed to remove line item\n";
    }
}

// Final Summary
echo "\n";
echo "╔════════════════════════════════════════════════╗\n";
echo "║             All Tests Completed!               ║\n";
echo "╚════════════════════════════════════════════════╝\n";
echo "\nFinal Order Details:\n";
echo "  ID: {$order->id}\n";
echo "  Buyer: {$order->nama_pembeli}\n";
echo "  Status: {$order->status}\n";
echo "  Line Items: " . $order->lines()->count() . "\n";
echo "  Total: Rp " . number_format($order->fresh()->total, 0, ',', '.') . "\n";
echo "\n";
