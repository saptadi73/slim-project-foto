<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasUuid;
use Illuminate\Support\Str;

class User extends Model
{
    use HasUuid;

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'name', 'email', 'password'];
    protected $hidden = ['password'];
    public $timestamps = true;

    /**
     * Override save to ensure UUID is set
     */
    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    // Relasi Many-to-Many dengan Role
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,      // Model terkait
            'role_users',     // Nama pivot table
            'user_id',        // Foreign key user di pivot table
            'role_id'         // Foreign key role di pivot table
        )->withTimestamps();
    }

    // Relasi One-to-Many dengan Download
    public function downloads()
    {
        return $this->hasMany(Download::class, 'id_user', 'id');
    }

    // Relasi One-to-Many dengan Rental
    public function rentals()
    {
        return $this->hasMany(Rental::class, 'id_user', 'id');
    }
}
