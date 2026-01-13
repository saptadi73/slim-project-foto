<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Create foto table
 */

Capsule::schema()->create('foto', function ($table) {
    $table->uuid('id')->primary();
    $table->string('judul', 255)->comment('Photo title');
    $table->decimal('harga', 12, 2)->comment('Photo price');
    $table->uuid('id_kategori')->comment('Category ID');
    $table->text('url_thumbnail')->nullable()->comment('Thumbnail URL');
    $table->text('url_watermark')->nullable()->comment('Watermark URL');
    $table->text('url_download')->nullable()->comment('Download URL');
    $table->boolean('is_active')->default(true)->comment('Active status');
    $table->boolean('is_rental')->default(false)->comment('Available for rental');
    $table->timestamps();
    
    $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
    $table->index('judul');
    $table->index('is_active');
});

echo "✓ Table 'foto' created successfully\n";
