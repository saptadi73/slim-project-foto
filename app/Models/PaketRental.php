<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PaketRental extends Model
{
    protected $table = 'paket_rental';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'nama', 'jumlah', 'deskripsi', 'harga'];
    
    protected $casts = [
        'harga' => 'decimal:2',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi One-to-Many dengan Rental
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'id_paket_rental', 'id');
    }
}
