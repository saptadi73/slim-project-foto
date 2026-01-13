<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Member;
use App\Services\SaleOrderService;

echo "Testing Get Sale Orders by Member ID...\n";
echo str_repeat("=", 70) . "\n\n";

// Get first member
$member = Member::first();

if (!$member) {
    echo "No members found. Creating test member first...\n";
    $member = Member::create([
        'nama' => 'Test Member for Orders',
        'email' => 'testmember_orders@example.com',
        'password' => password_hash('password123', PASSWORD_DEFAULT),
        'no_hp' => '081234567890',
        'is_active' => true
    ]);
    echo "✓ Member created: {$member->nama} (ID: {$member->id})\n\n";
} else {
    echo "Using existing member: {$member->nama}\n";
    echo "Member ID: {$member->id}\n";
    echo "Email: {$member->email}\n\n";
}

// Create test orders for this member
echo "Creating 2 test orders for this member...\n";

$order1 = SaleOrderService::create(
    date('Y-m-d'),
    $member->nama,
    'Jl. Test Order 1',
    $member->no_hp,
    $member->email,
    $member->id,  // Link to member
    'pending'
);
echo "✓ Order 1 created: {$order1->id}\n";

$order2 = SaleOrderService::create(
    date('Y-m-d', strtotime('-1 day')),
    $member->nama,
    'Jl. Test Order 2',
    $member->no_hp,
    $member->email,
    $member->id,  // Link to member
    'completed'
);
echo "✓ Order 2 created: {$order2->id}\n\n";

// Now test getByMember
echo str_repeat("=", 70) . "\n";
echo "Testing getByMember() method...\n";
echo str_repeat("=", 70) . "\n\n";

$memberOrders = SaleOrderService::getByMember($member->id);

echo "Found " . $memberOrders->count() . " order(s) for member {$member->nama}:\n\n";

foreach ($memberOrders as $order) {
    echo "Order ID: {$order->id}\n";
    echo "  Tanggal: {$order->tanggal}\n";
    echo "  Nama Pembeli: {$order->nama_pembeli}\n";
    echo "  Email: " . ($order->email ?? '(not set)') . "\n";
    echo "  Status: {$order->status}\n";
    echo "  Total: Rp " . number_format($order->total, 0, ',', '.') . "\n";
    echo "  Member: " . ($order->member ? $order->member->nama : '(not linked)') . "\n";
    echo "  Line Items: " . $order->lines->count() . "\n";
    echo str_repeat("-", 70) . "\n";
}

echo "\n✅ Test completed successfully!\n";
echo "\nAPI Endpoint: GET /sale-orders/member/{$member->id}\n";
