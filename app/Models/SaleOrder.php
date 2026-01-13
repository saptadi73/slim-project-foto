<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SaleOrder extends Model
{
    protected $table = 'sale_orders';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'id_member', 'tanggal', 'nama_pembeli', 'alamat', 'no_hp', 'email', 'total', 'status'];
    
    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        return parent::save($options);
    }

    /**
     * Relasi Many-to-One dengan Member
     */
    public function member()
    {
        return $this->belongsTo(Member::class, 'id_member', 'id');
    }

    /**
     * Relasi One-to-Many dengan SaleOrderLine
     */
    public function lines()
    {
        return $this->hasMany(SaleOrderLine::class, 'sale_order_id', 'id');
    }

    /**
     * Calculate total dari sum line subtotals
     */
    public function calculateTotal()
    {
        $total = $this->lines()->sum('subtotal');
        $this->total = $total;
        $this->save();
        return $total;
    }

    /**
     * Get formatted data dengan lines
     */
    public function getWithLines()
    {
        return $this->load('lines');
    }
}
