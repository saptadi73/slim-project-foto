<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create sale_orders table
 */

Capsule::schema()->create('sale_orders', function ($table) {
    $table->uuid('id')->primary();
    $table->date('tanggal')->comment('Order date');
    $table->string('nama_pembeli', 255)->comment('Buyer name');
    $table->text('alamat')->comment('Buyer address');
    $table->string('no_hp', 20)->comment('Buyer phone');
    $table->decimal('total', 15, 2)->default(0)->comment('Order total');
    $table->string('status', 50)->default('pending')->comment('Order status: pending, completed, cancelled');
    $table->timestamps();
    
    $table->index(['tanggal', 'status']);
    $table->index('status');
});

echo "✓ Table 'sale_orders' created successfully\n";
