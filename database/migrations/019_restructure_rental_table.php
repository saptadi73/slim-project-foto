<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Restructure rental table
 * - Remove: harga
 * - Add: id_foto, jenis_cetak, jumlah
 */

Capsule::schema()->table('rental', function ($table) {
    $columns = Capsule::schema()->getColumnListing('rental');
    
    // Drop harga column if exists
    if (in_array('harga', $columns)) {
        $table->dropColumn('harga');
    }
    
    // Add new columns if not exist
    if (!in_array('id_foto', $columns)) {
        $table->uuid('id_foto')->nullable()->comment('Photo ID');
        $table->foreign('id_foto')->references('id')->on('foto')->onDelete('set null');
    }
    
    if (!in_array('jenis_cetak', $columns)) {
        $table->enum('jenis_cetak', ['landscape', 'portrait'])->nullable()->comment('Print type');
    }
    
    if (!in_array('jumlah', $columns)) {
        $table->integer('jumlah')->default(1)->comment('Quantity');
    }
});

echo "✓ Table 'rental' restructured (removed harga, added id_foto, jenis_cetak, jumlah)\n";
