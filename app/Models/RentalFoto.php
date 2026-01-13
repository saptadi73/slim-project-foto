<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class RentalFoto extends Model
{
    protected $table = 'rental_foto';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'id_member', 'id_paket_rental', 'tanggal', 'alamat', 'no_hp', 'email', 'harga', 'jumlah_foto', 'status'];
    
    protected $casts = [
        'harga' => 'decimal:2',
        'tanggal' => 'date',
        'jumlah_foto' => 'integer',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi One-to-Many dengan Rental (order lines)
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'id_rental_foto', 'id');
    }

    // Relasi Many-to-One dengan Member
    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member', 'id');
    }

    // Relasi Many-to-One dengan PaketRental
    public function paketRental()
    {
        return $this->belongsTo(PaketRental::class, 'id_paket_rental', 'id');
    }
}
