<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$capsule = new Illuminate\Database\Capsule\Manager;
$capsule->addConnection([
    'driver' => 'pgsql',
    'host' => $_ENV['DB_HOST'],
    'database' => $_ENV['DB_NAME'],
    'username' => $_ENV['DB_USERNAME'],
    'password' => $_ENV['DB_PASSWORD'],
    'port' => 5432,
    'schema' => 'public'
]);
$capsule->setAsGlobal();
$capsule->bootEloquent();

$k = App\Models\Kategori::find('e595f92e-335a-4529-8056-1c483322cabc');
echo "Nama: " . $k->nama . "\n";
echo "Deskripsi: " . $k->deskripsi . "\n";
