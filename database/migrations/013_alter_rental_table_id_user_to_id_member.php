<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Alter rental table - Change id_user to id_member
 * NOTE: This migration is kept for historical reference.
 * The rental table was already created with id_member in migration 008.
 */

// Check if id_member column already exists
$columns = Capsule::schema()->getColumnListing('rental');

if (in_array('id_member', $columns) && !in_array('id_user', $columns)) {
    echo "⊘ Rental table already uses id_member (skipped)\n";
} else if (in_array('id_user', $columns)) {
    // Drop foreign key constraint on id_user if it exists
    Capsule::schema()->table('rental', function ($table) {
        $table->dropForeign(['id_user']);
        $table->dropIndex(['id_user', 'status']);
    });

    // Rename column from id_user to id_member
    Capsule::schema()->table('rental', function ($table) {
        $table->renameColumn('id_user', 'id_member');
    });

    // Add new foreign key and index
    Capsule::schema()->table('rental', function ($table) {
        $table->foreign('id_member')->references('id')->on('members')->onDelete('cascade');
        $table->index(['id_member', 'status']);
    });

    echo "✓ Table 'rental' altered: id_user -> id_member\n";
}
