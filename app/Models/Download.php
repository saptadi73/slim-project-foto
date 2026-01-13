<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Download extends Model
{
    protected $table = 'download';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'id_foto', 'id_user', 'status', 'date'];
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi Many-to-One dengan Foto
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'id_foto', 'id');
    }

    // Relasi Many-to-One dengan User
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
