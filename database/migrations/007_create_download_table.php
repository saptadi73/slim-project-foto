<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create download table
 */

Capsule::schema()->create('download', function ($table) {
    $table->uuid('id')->primary();
    $table->uuid('id_foto')->comment('Photo ID');
    $table->uuid('id_user')->comment('User ID');
    $table->string('status', 50)->default('completed')->comment('Download status');
    $table->timestamp('date')->nullable()->comment('Download date');
    $table->timestamps();
    
    $table->foreign('id_foto')->references('id')->on('foto')->onDelete('cascade');
    $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
    $table->index(['id_user', 'id_foto']);
});

echo "✓ Table 'download' created successfully\n";
