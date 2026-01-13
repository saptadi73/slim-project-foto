<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Consolidate rental structure
 * - Add id_paket_rental, jumlah_foto to rental_foto
 * - Remove id_member, id_paket_rental, jenis_cetak, status from rental
 * - Keep only id_foto, jumlah, id_rental_foto in rental
 */

Capsule::schema()->table('rental_foto', function ($table) {
    $columns = Capsule::schema()->getColumnListing('rental_foto');
    
    // Add id_paket_rental if not exists
    if (!in_array('id_paket_rental', $columns)) {
        $table->uuid('id_paket_rental')->nullable()->comment('Rental package ID');
        $table->foreign('id_paket_rental')->references('id')->on('paket_rental')->onDelete('set null');
    }
    
    // Add jumlah_foto if not exists
    if (!in_array('jumlah_foto', $columns)) {
        $table->integer('jumlah_foto')->default(1)->comment('Total photos allowed');
    }
});

Capsule::schema()->table('rental', function ($table) {
    $columns = Capsule::schema()->getColumnListing('rental');
    
    // Drop foreign keys first
    if (in_array('id_member', $columns)) {
        try {
            $table->dropForeign(['id_member']);
        } catch (\Exception $e) {
            // Foreign key doesn't exist, continue
        }
    }
    
    if (in_array('id_paket_rental', $columns)) {
        try {
            $table->dropForeign(['id_paket_rental']);
        } catch (\Exception $e) {
            // Foreign key doesn't exist, continue
        }
    }
    
    // Drop unnecessary columns
    if (in_array('id_member', $columns)) {
        $table->dropColumn('id_member');
    }
    
    if (in_array('id_paket_rental', $columns)) {
        $table->dropColumn('id_paket_rental');
    }
    
    if (in_array('jenis_cetak', $columns)) {
        $table->dropColumn('jenis_cetak');
    }
    
    if (in_array('status', $columns)) {
        $table->dropColumn('status');
    }
});

echo "✓ Rental structure consolidated (id_paket_rental, jumlah_foto added to rental_foto; removed from rental)\n";
