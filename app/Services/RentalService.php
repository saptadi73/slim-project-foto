<?php

namespace App\Services;

use App\Models\Rental;

class RentalService
{
    // Get all rentals
    public static function getAll()
    {
        return Rental::with('rentalFoto', 'foto')->get();
    }

    // Get rental by ID
    public static function findById($id)
    {
        return Rental::with('rentalFoto', 'foto')->find($id);
    }

    // Get rentals by rental order (rental_foto)
    public static function getByRentalOrder($id_rental_foto)
    {
        return Rental::where('id_rental_foto', $id_rental_foto)
            ->with('foto')
            ->get();
    }

    // Add foto to rental
    public static function addFoto($id_rental, $id_foto)
    {
        $rental = Rental::find($id_rental);
        if (!$rental) {
            return null;
        }

        $rental->id_foto = $id_foto;
        $rental->save();
        
        return $rental->load('foto', 'rentalFoto');
    }

    // Update rental
    public static function update($id, $data)
    {
        $rental = Rental::find($id);
        if (!$rental) {
            return null;
        }

        $rental->update($data);
        return $rental->load('rentalFoto', 'foto');
    }

    // Update rental quantity with validation
    public static function updateJumlah($id, $jumlah)
    {
        $rental = Rental::find($id);
        if (!$rental) {
            return null;
        }

        $rentalFoto = $rental->rentalFoto;
        if (!$rentalFoto) {
            return null;
        }

        // Check if new jumlah exceeds limit
        $otherTotal = $rentalFoto->rentals()
            ->where('id', '!=', $id)
            ->sum('jumlah');

        if ($otherTotal + $jumlah > $rentalFoto->jumlah_foto) {
            throw new \Exception("Cannot set jumlah to {$jumlah}. Max allowed: {$rentalFoto->jumlah_foto}, Current by others: {$otherTotal}");
        }

        $rental->jumlah = $jumlah;
        $rental->save();

        // Recalculate parent order total
        \App\Services\RentalFotoService::recalculateTotal($rentalFoto->id);

        return $rental->load('rentalFoto', 'foto');
    }

    // Delete rental
    public static function delete($id)
    {
        $rental = Rental::find($id);
        if (!$rental) {
            return false;
        }

        $rentalFotoId = $rental->id_rental_foto;
        $rental->delete();

        // Recalculate parent order total
        if ($rentalFotoId) {
            \App\Services\RentalFotoService::recalculateTotal($rentalFotoId);
        }

        return true;
    }
}
