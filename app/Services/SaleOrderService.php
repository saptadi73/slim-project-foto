<?php

namespace App\Services;

use App\Models\SaleOrder;

class SaleOrderService
{
    /**
     * Get all sale orders
     */
    public static function getAll()
    {
        return SaleOrder::with('lines', 'lines.foto')->orderBy('tanggal', 'desc')->get();
    }

    /**
     * Get sale order by ID
     */
    public static function findById($id)
    {
        return SaleOrder::with('lines', 'lines.foto')->find($id);
    }

    /**
     * Get sale orders by status
     */
    public static function getByStatus($status)
    {
        return SaleOrder::where('status', $status)
            ->with('lines', 'lines.foto')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Get sale orders by date range
     */
    public static function getByDateRange($start_date, $end_date)
    {
        return SaleOrder::whereBetween('tanggal', [$start_date, $end_date])
            ->with('lines', 'lines.foto')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Get sale orders by buyer name
     */
    public static function getByBuyerName($nama_pembeli)
    {
        return SaleOrder::where('nama_pembeli', 'like', '%' . $nama_pembeli . '%')
            ->with('lines', 'lines.foto')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Get sale orders by member ID
     */
    public static function getByMember($id_member)
    {
        return SaleOrder::where('id_member', $id_member)
            ->with('lines', 'lines.foto', 'member')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Create sale order
     */
    public static function create($tanggal, $nama_pembeli, $alamat, $no_hp, $email = null, $id_member = null, $status = 'pending')
    {
        $order = SaleOrder::create([
            'tanggal' => $tanggal,
            'nama_pembeli' => $nama_pembeli,
            'alamat' => $alamat,
            'no_hp' => $no_hp,
            'email' => $email,
            'id_member' => $id_member,
            'total' => 0,
            'status' => $status,
        ]);

        return $order->load('lines', 'member');
    }

    /**
     * Update sale order
     */
    public static function update($id, $data)
    {
        $order = SaleOrder::find($id);
        if (!$order) {
            return null;
        }

        // Don't allow updating total directly, it's calculated
        unset($data['total']);

        $order->update($data);
        return $order->load('lines', 'lines.foto');
    }

    /**
     * Update status
     */
    public static function updateStatus($id, $status)
    {
        $order = SaleOrder::find($id);
        if (!$order) {
            return null;
        }

        $order->status = $status;
        $order->save();

        return $order->load('lines', 'lines.foto');
    }

    /**
     * Calculate and update total
     */
    public static function recalculateTotal($id)
    {
        $order = SaleOrder::find($id);
        if (!$order) {
            return null;
        }

        $total = $order->calculateTotal();
        return $order->load('lines', 'lines.foto');
    }

    /**
     * Add line item to order
     */
    public static function addLineItem($order_id, $id_foto, $nama_foto, $harga, $qty = 1)
    {
        $order = SaleOrder::find($order_id);
        if (!$order) {
            return null;
        }

        $lineItem = $order->lines()->create([
            'id_foto' => $id_foto,
            'nama_foto' => $nama_foto,
            'harga' => $harga,
            'qty' => $qty,
            'subtotal' => $harga * $qty,
        ]);

        // Recalculate order total
        $order->calculateTotal();

        return $lineItem;
    }

    /**
     * Update line item
     */
    public static function updateLineItem($order_id, $line_id, $qty)
    {
        $order = SaleOrder::find($order_id);
        if (!$order) {
            return null;
        }

        $line = $order->lines()->find($line_id);
        if (!$line) {
            return null;
        }

        $line->qty = $qty;
        $line->recalculateSubtotal();

        // Recalculate order total
        $order->calculateTotal();

        return $line;
    }

    /**
     * Remove line item
     */
    public static function removeLineItem($order_id, $line_id)
    {
        $order = SaleOrder::find($order_id);
        if (!$order) {
            return false;
        }

        $line = $order->lines()->find($line_id);
        if (!$line) {
            return false;
        }

        $line->delete();

        // Recalculate order total
        $order->calculateTotal();

        return true;
    }

    /**
     * Delete sale order
     */
    public static function delete($id)
    {
        $order = SaleOrder::find($id);
        if (!$order) {
            return false;
        }

        // Delete all line items first (cascade)
        $order->lines()->delete();
        $order->delete();

        return true;
    }

    /**
     * Get order statistics
     */
    public static function getStatistics($start_date = null, $end_date = null)
    {
        $query = SaleOrder::query();

        if ($start_date && $end_date) {
            $query->whereBetween('tanggal', [$start_date, $end_date]);
        }

        return [
            'total_orders' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            'total_revenue' => (clone $query)->where('status', 'completed')->sum('total'),
        ];
    }
}
