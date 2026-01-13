<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create sale_order_lines table
 */

Capsule::schema()->create('sale_order_lines', function ($table) {
    $table->uuid('id')->primary();
    $table->uuid('sale_order_id')->comment('Sale Order ID');
    $table->uuid('id_foto')->comment('Photo ID');
    $table->string('nama_foto', 255)->comment('Photo name');
    $table->decimal('harga', 12, 2)->comment('Price per item');
    $table->integer('qty')->default(1)->comment('Quantity');
    $table->decimal('subtotal', 15, 2)->comment('Qty * Price');
    $table->timestamps();
    
    $table->foreign('sale_order_id')->references('id')->on('sale_orders')->onDelete('cascade');
    $table->foreign('id_foto')->references('id')->on('foto')->onDelete('restrict');
    $table->index(['sale_order_id']);
    $table->index('id_foto');
});

echo "✓ Table 'sale_order_lines' created successfully\n";
