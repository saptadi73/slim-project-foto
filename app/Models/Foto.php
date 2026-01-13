<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Foto extends Model
{
    protected $table = 'foto';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'id',
        'judul',
        'harga',
        'id_kategori',
        'url_thumbnail',
        'url_watermark',
        'url_download',
        'is_active',
        'is_rental'
    ];
    
    protected $casts = [
        'harga' => 'decimal:2',
        'is_active' => 'boolean',
        'is_rental' => 'boolean',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi Many-to-One dengan Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id');
    }

    // Relasi One-to-Many dengan Download
    public function downloads()
    {
        return $this->hasMany(Download::class, 'id_foto', 'id');
    }

    // Relasi Many-to-Many dengan Rental
    public function rentals()
    {
        return $this->belongsToMany(
            Rental::class,
            'rental_foto',
            'id_foto',
            'id_rental'
        )->withTimestamps();
    }
}
