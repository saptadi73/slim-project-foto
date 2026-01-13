<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Rental extends Model
{
    protected $table = 'rental';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'id_rental_foto', 'id_foto', 'jumlah'];
    
    protected $casts = [
        'jumlah' => 'integer',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi Many-to-One dengan RentalFoto (order header)
    public function rentalFoto()
    {
        return $this->belongsTo(RentalFoto::class, 'id_rental_foto', 'id');
    }

    // Relasi Many-to-One dengan Foto
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'id_foto', 'id');
    }
}
