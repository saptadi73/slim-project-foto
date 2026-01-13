<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create users table
 * Run: php database/migrate.php
 */

// Create users table
Capsule::schema()->create('users', function ($table) {
    $table->uuid('id')->primary();
    $table->string('name', 255);
    $table->string('email', 255)->unique();
    $table->string('password', 255);
    $table->timestamps();
    
    $table->index('email');
});

echo "✓ Table 'users' created successfully\n";
