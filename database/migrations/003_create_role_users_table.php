<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create role_users pivot table (Many-to-Many relationship)
 * Run: php database/migrate.php
 */

// Create role_users pivot table
Capsule::schema()->create('role_users', function ($table) {
    $table->id();
    $table->uuid('user_id');
    $table->uuid('role_id');
    $table->timestamps();
    
    // Foreign key constraints
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
    
    // Prevent duplicate user-role assignments
    $table->unique(['user_id', 'role_id']);
    
    $table->index('user_id');
    $table->index('role_id');
});

echo "✓ Table 'role_users' created successfully\n";
