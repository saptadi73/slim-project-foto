<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'nama', 'deskripsi', 'url_foto'];
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi One-to-Many dengan Foto
    public function foto()
    {
        return $this->hasMany(Foto::class, 'id_kategori', 'id');
    }
}
