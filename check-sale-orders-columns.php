<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Database\Capsule\Manager as Capsule;

echo "Checking sale_orders table columns:\n";
echo str_repeat("=", 50) . "\n";

$columns = Capsule::schema()->getColumnListing('sale_orders');

foreach ($columns as $column) {
    echo "- $column\n";
}

echo "\n";
echo "Total columns: " . count($columns) . "\n";

// Check specifically for email and id_member
$hasEmail = in_array('email', $columns);
$hasIdMember = in_array('id_member', $columns);

echo "\n";
echo "Has 'email' column: " . ($hasEmail ? "✓ YES" : "✗ NO") . "\n";
echo "Has 'id_member' column: " . ($hasIdMember ? "✓ YES" : "✗ NO") . "\n";
