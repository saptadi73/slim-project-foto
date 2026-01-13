<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Member extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['nama', 'email', 'password', 'no_hp', 'alamat', 'kota', 'provinsi', 'kode_pos', 'is_active', 'last_login'];
    
    protected $hidden = ['password'];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    /**
     * Hash password sebelum disimpan
     */
    public function setPasswordAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['password'] = password_hash($value, PASSWORD_BCRYPT);
        }
    }

    /**
     * Check password
     */
    public function checkPassword($password)
    {
        return password_verify($password, $this->password);
    }

    // Relasi One-to-Many dengan Order/Pembelian (untuk nanti)
    // public function orders()
    // {
    //     return $this->hasMany(Order::class, 'id_member', 'id');
    // }

    // Relasi One-to-Many dengan Rental
    // public function rentals()
    // {
    //     return $this->hasMany(Rental::class, 'id_member', 'id');
    // }
}
