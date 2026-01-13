<?php

namespace App\Services;

use App\Models\Kategori;
use Psr\Http\Message\UploadedFileInterface;

class KategoriService
{
    const UPLOAD_DIR = __DIR__ . '/../../public/uploads/kategori/';

    /**
     * Initialize upload directory
     */
    private static function initDirectory()
    {
        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0755, true);
        }
    }

    /**
     * Save uploaded display photo
     */
    private static function saveUploadedFile($uploadedFile)
    {
        if (!$uploadedFile || $uploadedFile->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        self::initDirectory();

        $extension = pathinfo($uploadedFile->getClientFilename(), PATHINFO_EXTENSION);
        $basename = bin2hex(random_bytes(16));
        $filename = sprintf('%s.%s', $basename, $extension);

        $uploadedFile->moveTo(self::UPLOAD_DIR . $filename);

        return '/uploads/kategori/' . $filename;
    }

    /**
     * Delete physical file
     */
    private static function deleteFile($url)
    {
        if (!$url) return;
        
        $filePath = __DIR__ . '/../../public' . $url;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Get all kategori
    public static function getAll()
    {
        return Kategori::all();
    }

    // Get kategori by ID
    public static function findById($id)
    {
        return Kategori::find($id);
    }

    // Get kategori with foto
    public static function findByIdWithFoto($id)
    {
        return Kategori::with('foto')->find($id);
    }

    // Create kategori
    public static function create($nama, $deskripsi = null, $foto_display = null)
    {
        $url_foto = $foto_display ? self::saveUploadedFile($foto_display) : null;

        return Kategori::create([
            'nama' => $nama,
            'deskripsi' => $deskripsi,
            'url_foto' => $url_foto,
        ]);
    }

    // Update kategori
    public static function update($id, $nama = null, $deskripsi = null, $foto_display = null)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return null;
        }

        if ($nama !== null) $kategori->nama = $nama;
        if ($deskripsi !== null) $kategori->deskripsi = $deskripsi;

        // Handle foto display upload
        if ($foto_display) {
            self::deleteFile($kategori->url_foto);
            $kategori->url_foto = self::saveUploadedFile($foto_display);
        }

        $kategori->save();

        return $kategori;
    }

    // Delete kategori
    public static function delete($id)
    {
        $kategori = Kategori::find($id);
        if (!$kategori) {
            return false;
        }

        // Delete physical file
        self::deleteFile($kategori->url_foto);

        return $kategori->delete();
    }
}
