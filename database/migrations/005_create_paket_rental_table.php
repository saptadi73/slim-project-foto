<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create paket_rental table
 */

Capsule::schema()->create('paket_rental', function ($table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100)->comment('Package name');
    $table->integer('jumlah')->comment('Number of items/duration');
    $table->text('deskripsi')->nullable()->comment('Package description');
    $table->timestamps();
    
    $table->index('nama');
});

echo "✓ Table 'paket_rental' created successfully\n";
