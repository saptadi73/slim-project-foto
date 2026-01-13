<?php

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Migration: Add url_foto to kategori table
 */

Capsule::schema()->table('kategori', function ($table) {
    $table->string('url_foto', 255)->nullable()->comment('URL of category display photo');
});

echo "✓ Column 'url_foto' added to 'kategori' table successfully\n";
