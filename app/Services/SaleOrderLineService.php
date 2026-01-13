<?php

namespace App\Services;

use App\Models\SaleOrderLine;

class SaleOrderLineService
{
    /**
     * Get line item by ID
     */
    public static function findById($id)
    {
        return SaleOrderLine::with('saleOrder', 'foto')->find($id);
    }

    /**
     * Get all lines for an order
     */
    public static function getByOrderId($order_id)
    {
        return SaleOrderLine::where('sale_order_id', $order_id)
            ->with('foto')
            ->get();
    }

    /**
     * Create line item (prefer using SaleOrderService::addLineItem)
     */
    public static function create($sale_order_id, $id_foto, $nama_foto, $harga, $qty = 1)
    {
        $line = SaleOrderLine::create([
            'sale_order_id' => $sale_order_id,
            'id_foto' => $id_foto,
            'nama_foto' => $nama_foto,
            'harga' => $harga,
            'qty' => $qty,
            'subtotal' => $harga * $qty,
        ]);

        return $line->load('foto', 'saleOrder');
    }

    /**
     * Update line item
     */
    public static function update($id, $qty)
    {
        $line = SaleOrderLine::find($id);
        if (!$line) {
            return null;
        }

        $line->qty = $qty;
        $line->recalculateSubtotal();

        return $line->load('foto', 'saleOrder');
    }

    /**
     * Delete line item
     */
    public static function delete($id)
    {
        $line = SaleOrderLine::find($id);
        if (!$line) {
            return false;
        }

        $line->delete();
        return true;
    }

    /**
     * Get lines by photo ID
     */
    public static function getByFotoId($id_foto)
    {
        return SaleOrderLine::where('id_foto', $id_foto)
            ->with('saleOrder')
            ->get();
    }
}
