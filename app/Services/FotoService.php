<?php

namespace App\Services;

use App\Models\Foto;
use Psr\Http\Message\UploadedFileInterface;

class FotoService
{
    const UPLOAD_DIR = __DIR__ . '/../../public/uploads/foto/';
    const THUMBNAIL_DIR = 'thumbnail/';
    const WATERMARK_DIR = 'watermark/';
    const DOWNLOAD_DIR = 'download/';

    /**
     * Initialize upload directories
     */
    private static function initDirectories()
    {
        $dirs = [
            self::UPLOAD_DIR . self::THUMBNAIL_DIR,
            self::UPLOAD_DIR . self::WATERMARK_DIR,
            self::UPLOAD_DIR . self::DOWNLOAD_DIR,
        ];

        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
        }
    }

    /**
     * Save uploaded file
     * 
     * @param \Psr\Http\Message\UploadedFileInterface $uploadedFile
     * @param string $type - 'thumbnail', 'watermark', or 'download'
     * @return string|null - relative URL path
     */
    public static function saveUploadedFile($uploadedFile, $type = 'thumbnail')
    {
        if (!$uploadedFile || $uploadedFile->getError() !== UPLOAD_ERR_OK) {
            return null;
        }

        self::initDirectories();

        $extension = pathinfo($uploadedFile->getClientFilename(), PATHINFO_EXTENSION);
        $basename = bin2hex(random_bytes(16));
        $filename = sprintf('%s.%s', $basename, $extension);

        $subDir = match($type) {
            'watermark' => self::WATERMARK_DIR,
            'download' => self::DOWNLOAD_DIR,
            default => self::THUMBNAIL_DIR,
        };

        $uploadedFile->moveTo(self::UPLOAD_DIR . $subDir . $filename);

        return '/uploads/foto/' . $subDir . $filename;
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

    // Get all foto
    public static function getAll($active = true)
    {
        $query = Foto::query();
        if ($active) {
            $query->where('is_active', true);
        }
        return $query->with('kategori')->get();
    }

    // Get foto by ID
    public static function findById($id)
    {
        return Foto::with('kategori')->find($id);
    }

    // Get foto by kategori
    public static function getByKategori($id_kategori)
    {
        return Foto::where('id_kategori', $id_kategori)
            ->where('is_active', true)
            ->get();
    }

    // Get foto by multiple kategoris
    public static function getByMultipleKategoris($kategori_ids = [], $active = true)
    {
        if (empty($kategori_ids)) {
            return [];
        }

        // Ensure $kategori_ids is an array
        if (is_string($kategori_ids)) {
            $kategori_ids = explode(',', $kategori_ids);
        }
        
        $kategori_ids = array_map('trim', $kategori_ids);
        $kategori_ids = array_filter($kategori_ids); // Remove empty values

        if (empty($kategori_ids)) {
            return [];
        }

        $query = Foto::whereIn('id_kategori', $kategori_ids);
        
        if ($active) {
            $query->where('is_active', true);
        }

        return $query->with('kategori')->get();
    }

    // Get foto rental
    public static function getRental()
    {
        return Foto::where('is_rental', true)
            ->where('is_active', true)
            ->with('kategori')
            ->get();
    }

    // Create foto with file uploads
    public static function create($judul, $harga, $id_kategori, $foto_thumbnail = null, $foto_watermark = null, $foto_download = null, $is_rental = false)
    {
        $url_thumbnail = $foto_thumbnail ? self::saveUploadedFile($foto_thumbnail, 'thumbnail') : null;
        $url_watermark = $foto_watermark ? self::saveUploadedFile($foto_watermark, 'watermark') : null;
        $url_download = $foto_download ? self::saveUploadedFile($foto_download, 'download') : null;

        return Foto::create([
            'judul' => $judul,
            'harga' => $harga,
            'id_kategori' => $id_kategori,
            'url_thumbnail' => $url_thumbnail,
            'url_watermark' => $url_watermark,
            'url_download' => $url_download,
            'is_active' => true,
            'is_rental' => $is_rental,
        ]);
    }

    // Update foto with optional file uploads
    public static function update($id, $data, $foto_thumbnail = null, $foto_watermark = null, $foto_download = null)
    {
        $foto = Foto::find($id);
        if (!$foto) {
            return null;
        }

        // Handle thumbnail upload
        if ($foto_thumbnail) {
            self::deleteFile($foto->url_thumbnail);
            $data['url_thumbnail'] = self::saveUploadedFile($foto_thumbnail, 'thumbnail');
        }

        // Handle watermark upload
        if ($foto_watermark) {
            self::deleteFile($foto->url_watermark);
            $data['url_watermark'] = self::saveUploadedFile($foto_watermark, 'watermark');
        }

        // Handle download upload
        if ($foto_download) {
            self::deleteFile($foto->url_download);
            $data['url_download'] = self::saveUploadedFile($foto_download, 'download');
        }

        $foto->fill($data);
        $foto->save();

        return $foto->load('kategori');
    }

    // Toggle active status
    public static function toggleActive($id)
    {
        $foto = Foto::find($id);
        if (!$foto) {
            return null;
        }

        $foto->is_active = !$foto->is_active;
        $foto->save();

        return $foto;
    }

    // Delete foto and its files
    public static function delete($id)
    {
        $foto = Foto::find($id);
        if (!$foto) {
            return false;
        }

        // Delete physical files
        self::deleteFile($foto->url_thumbnail);
        self::deleteFile($foto->url_watermark);
        self::deleteFile($foto->url_download);

        return $foto->delete();
    }
}
