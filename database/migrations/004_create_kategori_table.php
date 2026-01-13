<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create kategori table
 */

Capsule::schema()->create('kategori', function ($table) {
    $table->uuid('id')->primary();
    $table->string('nama', 100)->comment('Category name');
    $table->text('deskripsi')->nullable()->comment('Category description');
    $table->timestamps();
    
    $table->index('nama');
});

echo "✓ Table 'kategori' created successfully\n";
