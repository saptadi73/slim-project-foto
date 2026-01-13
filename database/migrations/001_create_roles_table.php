<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create roles table
 * Run: php database/migrate.php
 */

// Create roles table
Capsule::schema()->create('roles', function ($table) {
    $table->uuid('id')->primary();
    $table->string('name', 100)->unique()->comment('Role name (e.g., admin, user)');
    $table->string('label', 255)->nullable()->comment('Role display label');
    $table->timestamps();
    
    $table->index('name');
});

echo "✓ Table 'roles' created successfully\n";
