<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Add id_member column to sale_orders table
 */

Capsule::schema()->table('sale_orders', function ($table) {
    if (!in_array('id_member', Capsule::schema()->getColumnListing('sale_orders'))) {
        $table->uuid('id_member')->nullable()->after('id')->comment('Member ID (optional)');
        $table->foreign('id_member')->references('id')->on('members')->onDelete('set null');
        $table->index('id_member');
    }
});

echo "✓ Column 'id_member' added to 'sale_orders' with foreign key\n";
