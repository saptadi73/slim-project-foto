<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SaleOrderLine extends Model
{
    protected $table = 'sale_order_lines';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = ['id', 'sale_order_id', 'id_foto', 'nama_foto', 'harga', 'qty', 'subtotal'];
    
    protected $casts = [
        'harga' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];
    
    public $timestamps = true;

    public function save(array $options = [])
    {
        if (empty($this->{$this->getKeyName()})) {
            $this->{$this->getKeyName()} = (string) Str::uuid();
        }
        
        // Auto calculate subtotal
        if ($this->harga && $this->qty) {
            $this->subtotal = $this->harga * $this->qty;
        }
        
        return parent::save($options);
    }

    /**
     * Relasi Many-to-One dengan SaleOrder
     */
    public function saleOrder()
    {
        return $this->belongsTo(SaleOrder::class, 'sale_order_id', 'id');
    }

    /**
     * Relasi Many-to-One dengan Foto
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'id_foto', 'id');
    }

    /**
     * Recalculate subtotal
     */
    public function recalculateSubtotal()
    {
        $this->subtotal = $this->harga * $this->qty;
        $this->save();
        return $this->subtotal;
    }
}
