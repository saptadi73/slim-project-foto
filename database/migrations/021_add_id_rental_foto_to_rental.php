<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Add id_rental_foto to rental table
 * Rental becomes order line item
 */

Capsule::schema()->table('rental', function ($table) {
    $columns = Capsule::schema()->getColumnListing('rental');
    
    if (!in_array('id_rental_foto', $columns)) {
        $table->uuid('id_rental_foto')->nullable()->comment('Rental order header ID');
        $table->foreign('id_rental_foto')->references('id')->on('rental_foto')->onDelete('cascade');
        $table->index('id_rental_foto');
    }
});

echo "✓ Column 'id_rental_foto' added to 'rental' table\n";
