<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Add email column to sale_orders table
 */

Capsule::schema()->table('sale_orders', function ($table) {
    if (!in_array('email', Capsule::schema()->getColumnListing('sale_orders'))) {
        $table->string('email', 255)->nullable()->comment('Buyer email');
    }
});

echo "✓ Column 'email' added to 'sale_orders' (nullable)\n";
