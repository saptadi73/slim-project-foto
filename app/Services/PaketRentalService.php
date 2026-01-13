<?php

namespace App\Services;

use App\Models\PaketRental;

class PaketRentalService
{
    // Get all paket rental
    public static function getAll()
    {
        return PaketRental::all();
    }

    // Get paket rental by ID
    public static function findById($id)
    {
        return PaketRental::find($id);
    }

    // Get paket rental with rentals
    public static function findByIdWithRentals($id)
    {
        return PaketRental::with('rentals')->find($id);
    }

    // Create paket rental
    public static function create($nama, $jumlah, $harga, $deskripsi = null)
    {
        return PaketRental::create([
            'nama' => $nama,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'deskripsi' => $deskripsi,
        ]);
    }

    // Update paket rental
    public static function update($id, $nama = null, $jumlah = null, $harga = null, $deskripsi = null)
    {
        $paket = PaketRental::find($id);
        if (!$paket) {
            return null;
        }

        if ($nama !== null) $paket->nama = $nama;
        if ($jumlah !== null) $paket->jumlah = $jumlah;
        if ($harga !== null) $paket->harga = $harga;
        if ($deskripsi !== null) $paket->deskripsi = $deskripsi;
        $paket->save();

        return $paket;
    }

    // Delete paket rental
    public static function delete($id)
    {
        $paket = PaketRental::find($id);
        if (!$paket) {
            return false;
        }
        return $paket->delete();
    }
}
