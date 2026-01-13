<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Restructure rental_foto to be order header
 * Remove old pivot fields, add order header fields
 */

Capsule::schema()->table('rental_foto', function ($table) {
    $columns = Capsule::schema()->getColumnListing('rental_foto');
    
    // Drop old foreign keys and unique constraint first
    if (in_array('id_rental', $columns)) {
        $table->dropForeign(['id_rental']);
    }
    if (in_array('id_foto', $columns)) {
        $table->dropForeign(['id_foto']);
    }
    
    // Drop old pivot columns
    if (in_array('id_rental', $columns)) {
        $table->dropColumn('id_rental');
    }
    if (in_array('id_foto', $columns)) {
        $table->dropColumn('id_foto');
    }
    
    // Add order header fields
    if (!in_array('id_member', $columns)) {
        $table->uuid('id_member')->nullable()->comment('Member ID');
        $table->foreign('id_member')->references('id')->on('members')->onDelete('set null');
    }
    
    if (!in_array('alamat', $columns)) {
        $table->text('alamat')->comment('Delivery address');
    }
    
    if (!in_array('no_hp', $columns)) {
        $table->string('no_hp', 20)->comment('Phone number');
    }
    
    if (!in_array('harga', $columns)) {
        $table->decimal('harga', 12, 2)->default(0)->comment('Total price');
    }
    
    if (!in_array('email', $columns)) {
        $table->string('email', 255)->nullable()->comment('Customer email');
    }
    
    if (!in_array('status', $columns)) {
        $table->string('status', 50)->default('pending')->comment('Order status');
    }
    
    if (!in_array('tanggal', $columns)) {
        $table->date('tanggal')->comment('Order date');
    }
});

echo "✓ Table 'rental_foto' restructured to order header\n";
