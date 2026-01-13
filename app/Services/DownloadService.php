<?php

namespace App\Services;

use App\Models\Download;
use Carbon\Carbon;

class DownloadService
{
    // Get all downloads
    public static function getAll()
    {
        return Download::with('foto', 'user')->get();
    }

    // Get download by ID
    public static function findById($id)
    {
        return Download::with('foto', 'user')->find($id);
    }

    // Get downloads by user
    public static function getByUser($id_user)
    {
        return Download::where('id_user', $id_user)
            ->with('foto')
            ->orderBy('date', 'desc')
            ->get();
    }

    // Get downloads by foto
    public static function getByFoto($id_foto)
    {
        return Download::where('id_foto', $id_foto)
            ->with('user')
            ->get();
    }

    // Create download
    public static function create($id_foto, $id_user, $status = 'completed')
    {
        return Download::create([
            'id_foto' => $id_foto,
            'id_user' => $id_user,
            'status' => $status,
            'date' => Carbon::now(),
        ]);
    }

    // Update download status
    public static function updateStatus($id, $status)
    {
        $download = Download::find($id);
        if (!$download) {
            return null;
        }

        $download->status = $status;
        $download->save();

        return $download;
    }

    // Delete download
    public static function delete($id)
    {
        $download = Download::find($id);
        if (!$download) {
            return false;
        }
        return $download->delete();
    }
}
