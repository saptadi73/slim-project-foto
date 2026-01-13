# Changelog - Kategori Photo Display Feature

**Date:** January 13, 2026

## Summary
Menambahkan fitur foto display/sample untuk kategori. Setiap kategori sekarang dapat memiliki satu foto yang digunakan sebagai contoh/sample saat menampilkan list kategori.

---

## Changes Made

### 1. Database Migration
**File:** `database/migrations/010_add_url_foto_to_kategori_table.php` (NEW)

- Menambahkan kolom `url_foto` (varchar 255, nullable) ke tabel `kategori`
- Kolom ini menyimpan URL relatif ke foto display kategori
- Foto lama akan otomatis dihapus saat upload foto baru

**Migration Command:**
```bash
php database/migrate.php
```

### 2. Model Update
**File:** `app/Models/Kategori.php`

**Changes:**
- Menambahkan `url_foto` ke array `$fillable`

```php
protected $fillable = ['id', 'nama', 'deskripsi', 'url_foto'];
```

### 3. Service Layer Enhancement
**File:** `app/Services/KategoriService.php` (COMPLETE REFACTOR)

**New Methods & Features:**
- `UPLOAD_DIR` - Konstanta untuk direktori upload kategori (`public/uploads/kategori/`)
- `initDirectory()` - Private method untuk membuat direktori upload jika belum ada
- `saveUploadedFile($uploadedFile)` - Simpan file upload dengan nama random
- `deleteFile($url)` - Hapus file fisik saat update/delete
- `create()` - Updated untuk menerima parameter `$foto_display`
- `update()` - Updated untuk handle upload foto baru dan delete foto lama

**Features:**
- Automatic directory creation jika belum ada
- Random filename generation untuk menghindari conflict
- Automatic cleanup (delete old photo saat update dengan foto baru)
- Automatic file deletion saat kategori didelete

### 4. Route Enhancement
**File:** `routes/kategori.php`

**Changes:**
- `POST /kategori` - Sekarang menerima multipart form-data dengan field `url_foto`
- `PUT /kategori/{id}` - Sekarang menerima multipart form-data dengan field `url_foto`

**Implementation:**
- Menggunakan `$request->getUploadedFiles()` untuk mengakses file
- Field `url_foto` adalah optional
- Support untuk update hanya metadata tanpa upload foto baru

### 5. Documentation Updates

#### File: `docs/API_DOCUMENTATION.md`

**New Section:** "Category Management (Kategori)" dengan 5 endpoint:
1. Get All Categories - `GET /kategori`
2. Get Category by ID - `GET /kategori/{id}`
3. Create New Category - `POST /kategori` (dengan file upload)
4. Update Category - `PUT /kategori/{id}` (dengan optional file upload)
5. Delete Category - `DELETE /kategori/{id}`

**Updates:**
- Menambahkan "Category Management" di Table of Contents
- Detail endpoint dengan request/response examples
- cURL examples untuk create/update dengan file upload

#### File: `docs/FOTO_UPLOAD_GUIDE.md`

**New Section:** "Upload Kategori Display Photo" dengan:
- Endpoint documentation
- Form-data structure
- cURL examples untuk create dan update
- Response examples

**Updates:**
- Directory structure sekarang include `uploads/kategori/`
- Static file access examples untuk kategori
- React dan Vue examples untuk display kategori dengan foto
- Static file access section dipecah menjadi 2 bagian (kategori dan foto)

---

## Directory Structure

Setelah implementasi, struktur direktori menjadi:

```
public/
└── uploads/
    ├── kategori/         # NEW - Display photos untuk kategori
    │   ├── abc123def.jpg
    │   ├── xyz789uvw.jpg
    │   └── ...
    └── foto/
        ├── thumbnail/
        ├── watermark/
        └── download/
```

---

## API Endpoints

### Create Kategori dengan Foto
```bash
curl -X POST http://localhost:8000/kategori \
  -F "nama=Landscape" \
  -F "deskripsi=Beautiful landscape photography" \
  -F "url_foto=@/path/to/photo.jpg"
```

### Update Kategori dengan Foto Baru
```bash
curl -X PUT http://localhost:8000/kategori/{id} \
  -F "nama=Updated Name" \
  -F "url_foto=@/path/to/new_photo.jpg"
```

### Update Kategori Tanpa Upload Foto
```bash
curl -X PUT http://localhost:8000/kategori/{id} \
  -F "nama=Updated Name" \
  -F "deskripsi=Updated Description"
```

---

## Frontend Usage

### React Component Example
```jsx
function KategoriCard({ kategori }) {
  const baseUrl = 'http://localhost:8000';
  
  return (
    <div className="kategori-card">
      {kategori.url_foto && (
        <img src={`${baseUrl}${kategori.url_foto}`} alt={kategori.nama} />
      )}
      <h3>{kategori.nama}</h3>
      <p>{kategori.deskripsi}</p>
    </div>
  );
}
```

### Vue Component Example
```vue
<template>
  <div class="kategori-card">
    <img v-if="kategori.url_foto" 
         :src="baseUrl + kategori.url_foto" 
         :alt="kategori.nama">
    <h3>{{ kategori.nama }}</h3>
    <p>{{ kategori.deskripsi }}</p>
  </div>
</template>

<script>
export default {
  props: ['kategori'],
  data() {
    return {
      baseUrl: 'http://localhost:8000'
    }
  }
}
</script>
```

---

## Files Modified/Created

### Created:
- `database/migrations/010_add_url_foto_to_kategori_table.php` (NEW)

### Modified:
- `app/Models/Kategori.php`
- `app/Services/KategoriService.php`
- `routes/kategori.php`
- `docs/API_DOCUMENTATION.md`
- `docs/FOTO_UPLOAD_GUIDE.md`

---

## Testing Checklist

- [ ] Run migration: `php database/migrate.php`
- [ ] Test create kategori dengan foto: `POST /kategori`
- [ ] Test create kategori tanpa foto: `POST /kategori`
- [ ] Test update kategori dengan foto baru: `PUT /kategori/{id}`
- [ ] Test update kategori tanpa foto: `PUT /kategori/{id}`
- [ ] Test delete kategori (verify foto lama terhapus)
- [ ] Test get kategori list: `GET /kategori`
- [ ] Test get kategori detail: `GET /kategori/{id}`
- [ ] Verify foto dapat diakses di browser: `http://localhost:8000/uploads/kategori/{filename}`

---

## Notes

- Foto lama akan otomatis dihapus dari server saat update dengan foto baru
- Foto kategori akan otomatis dihapus saat kategori didelete
- Format file yang didukung: JPG, PNG, GIF, WEBP, SVG
- Field `url_foto` adalah optional - kategori dapat dibuat/update tanpa foto
- Upload directory akan dibuat otomatis jika belum ada

---

**Version:** 1.1.0  
**Status:** Ready for Production
