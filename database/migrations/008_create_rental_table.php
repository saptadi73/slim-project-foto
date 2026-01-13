<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create rental table
 */

Capsule::schema()->create('rental', function ($table) {
    $table->uuid('id')->primary();
    $table->uuid('id_member')->comment('Member ID');
    $table->uuid('id_paket_rental')->comment('Rental package ID');
    $table->decimal('harga', 12, 2)->comment('Rental price');
    $table->string('status', 50)->default('active')->comment('Rental status');
    $table->timestamps();
    
    $table->foreign('id_member')->references('id')->on('members')->onDelete('cascade');
    $table->foreign('id_paket_rental')->references('id')->on('paket_rental')->onDelete('cascade');
    $table->index(['id_member', 'status']);
});

echo "✓ Table 'rental' created successfully\n";
