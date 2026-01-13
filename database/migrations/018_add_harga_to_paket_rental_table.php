<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Add harga column to paket_rental table
 */

Capsule::schema()->table('paket_rental', function ($table) {
    if (!in_array('harga', Capsule::schema()->getColumnListing('paket_rental'))) {
        $table->decimal('harga', 12, 2)->nullable()->comment('Package price');
    }
});

echo "✓ Column 'harga' added to 'paket_rental'\n";
