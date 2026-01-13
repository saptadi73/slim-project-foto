<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create rental_foto table (Many-to-Many)
 */

Capsule::schema()->create('rental_foto', function ($table) {
    $table->uuid('id')->primary();
    $table->uuid('id_rental')->comment('Rental ID');
    $table->uuid('id_foto')->comment('Photo ID');
    $table->timestamps();
    
    $table->foreign('id_rental')->references('id')->on('rental')->onDelete('cascade');
    $table->foreign('id_foto')->references('id')->on('foto')->onDelete('cascade');
    $table->unique(['id_rental', 'id_foto']);
    $table->index(['id_rental', 'id_foto']);
});

echo "✓ Table 'rental_foto' created successfully\n";
