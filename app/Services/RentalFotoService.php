<?php

namespace App\Services;

use App\Models\RentalFoto;

class RentalFotoService
{
    /**
     * Get all rental orders
     */
    public static function getAll()
    {
        return RentalFoto::with('rentals', 'rentals.paketRental', 'rentals.foto', 'member')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Get rental order by ID
     */
    public static function findById($id)
    {
        return RentalFoto::with('rentals', 'rentals.paketRental', 'rentals.foto', 'member')->find($id);
    }

    /**
     * Get rental orders by member
     */
    public static function getByMember($id_member)
    {
        return RentalFoto::where('id_member', $id_member)
            ->with('rentals', 'rentals.paketRental', 'rentals.foto')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Get rental orders by status
     */
    public static function getByStatus($status)
    {
        return RentalFoto::where('status', $status)
            ->with('rentals', 'rentals.paketRental', 'rentals.foto', 'member')
            ->orderBy('tanggal', 'desc')
            ->get();
    }

    /**
     * Create rental order (header)
     */
    public static function create($tanggal, $id_member, $id_paket_rental, $alamat, $no_hp, $jumlah_foto, $email = null, $status = 'pending')
    {
        // Get paket rental to get price
        $paket = \App\Models\PaketRental::find($id_paket_rental);
        if (!$paket) {
            throw new \Exception('Paket rental not found');
        }

        $rentalOrder = RentalFoto::create([
            'tanggal' => $tanggal,
            'id_member' => $id_member,
            'id_paket_rental' => $id_paket_rental,
            'alamat' => $alamat,
            'no_hp' => $no_hp,
            'email' => $email,
            'jumlah_foto' => $jumlah_foto,
            'harga' => 0,
            'status' => $status,
        ]);

        return $rentalOrder->load('rentals', 'member', 'paketRental');
    }

    /**
     * Update rental order
     */
    public static function update($id, $data)
    {
        $rentalOrder = RentalFoto::find($id);
        if (!$rentalOrder) {
            return null;
        }

        // Don't allow updating harga directly, it's calculated
        unset($data['harga']);

        $rentalOrder->update($data);
        return $rentalOrder->load('rentals', 'member');
    }

    /**
     * Add rental line item to order
     */
    public static function addLineItem($id_rental_foto, $id_foto, $jumlah = 1)
    {
        $rentalOrder = RentalFoto::with('rentals')->find($id_rental_foto);
        if (!$rentalOrder) {
            return null;
        }

        // Check if adding this jumlah exceeds jumlah_foto limit
        $currentTotal = $rentalOrder->rentals->sum('jumlah');
        if ($currentTotal + $jumlah > $rentalOrder->jumlah_foto) {
            throw new \Exception("Cannot add {$jumlah} photos. Max allowed: {$rentalOrder->jumlah_foto}, Current: {$currentTotal}");
        }

        // Create line item
        $rental = \App\Models\Rental::create([
            'id_rental_foto' => $id_rental_foto,
            'id_foto' => $id_foto,
            'jumlah' => $jumlah,
        ]);

        // Recalculate total
        static::recalculateTotal($id_rental_foto);

        return $rentalOrder->load('rentals', 'rentals.foto', 'paketRental');
    }

    /**
     * Remove rental line item from order
     */
    public static function removeLineItem($id_rental_foto, $id_rental)
    {
        $rental = \App\Models\Rental::where('id', $id_rental)
            ->where('id_rental_foto', $id_rental_foto)
            ->first();

        if (!$rental) {
            return null;
        }

        $rental->delete();

        // Recalculate total
        static::recalculateTotal($id_rental_foto);

        return RentalFoto::with('rentals', 'rentals.paketRental', 'rentals.foto')->find($id_rental_foto);
    }

    /**
     * Recalculate order total
     */
    public static function recalculateTotal($id_rental_foto)
    {
        $rentalOrder = RentalFoto::with('paketRental', 'rentals')->find($id_rental_foto);
        if (!$rentalOrder) {
            return false;
        }

        $total = 0;
        if ($rentalOrder->paketRental) {
            $totalFotos = $rentalOrder->rentals->sum('jumlah');
            $total = $rentalOrder->paketRental->harga * $totalFotos;
        }

        $rentalOrder->harga = $total;
        $rentalOrder->save();

        return true;
    }

    /**
     * Update rental order status
     */
    public static function updateStatus($id, $status)
    {
        $rentalOrder = RentalFoto::find($id);
        if (!$rentalOrder) {
            return null;
        }

        $rentalOrder->status = $status;
        $rentalOrder->save();

        return $rentalOrder->load('rentals', 'rentals.foto', 'member', 'paketRental');
    }

    /**
     * Delete rental order
     */
    public static function delete($id)
    {
        $rentalOrder = RentalFoto::find($id);
        if (!$rentalOrder) {
            return false;
        }

        // Cascade delete will remove line items
        return $rentalOrder->delete();
    }

    /**
     * Get rental statistics
     */
    public static function getStatistics()
    {
        return [
            'total_orders' => RentalFoto::count(),
            'pending_orders' => RentalFoto::where('status', 'pending')->count(),
            'completed_orders' => RentalFoto::where('status', 'completed')->count(),
            'total_revenue' => RentalFoto::where('status', 'completed')->sum('harga'),
        ];
    }
}
