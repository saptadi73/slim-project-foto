# Foto Upload & Static File Access

## Upload Kategori Display Photo

### Endpoint: `POST /kategori` atau `PUT /kategori/{id}`

Upload atau update kategori dengan foto display/sample untuk ditampilkan di list kategori.

### Request Format (Multipart Form Data) - Create

```bash
POST /kategori
Content-Type: multipart/form-data

Form Fields:
- nama: "Landscape" (required)
- deskripsi: "Beautiful landscape photography" (optional)

Files:
- url_foto: [file] (optional - display photo)
```

### Example using cURL - Create:

```bash
curl -X POST http://localhost:8000/kategori \
  -F "nama=Landscape" \
  -F "deskripsi=Beautiful landscape photography" \
  -F "url_foto=@/path/to/landscape_sample.jpg"
```

### Example Response - Create:

```json
{
  "status": "success",
  "message": "Category created",
  "data": {
    "id": "uuid-kategori",
    "nama": "Landscape",
    "deskripsi": "Beautiful landscape photography",
    "url_foto": "/uploads/kategori/abc123def456.jpg",
    "created_at": "2026-01-13T10:00:00.000000Z",
    "updated_at": "2026-01-13T10:00:00.000000Z"
  }
}
```

### Request Format (Multipart Form Data) - Update

```bash
PUT /kategori/{id}
Content-Type: multipart/form-data

Form Fields:
- nama: "Updated Landscape" (optional)
- deskripsi: "Updated description" (optional)

Files:
- url_foto: [file] (optional - display photo)
```

### Example using cURL - Update:

```bash
curl -X PUT http://localhost:8000/kategori/{id} \
  -F "nama=Updated Landscape" \
  -F "deskripsi=Updated description" \
  -F "url_foto=@/path/to/new_landscape_sample.jpg"
```

> Catatan: Ketika mengupdate dengan file baru, foto lama akan dihapus otomatis dan diganti dengan yang baru.

---

## Upload Foto

### Endpoint: `POST /foto`

Upload foto dengan 3 jenis file:
- `foto_thumbnail` - Gambar thumbnail (preview kecil)
- `foto_watermark` - Gambar dengan watermark (untuk preview)
- `foto_download` - Gambar asli (untuk download setelah pembelian)

### Request Format (Multipart Form Data)

```bash
POST /foto
Content-Type: multipart/form-data

Form Fields:
- judul: "Sunset at Beach"
- harga: 50000
- id_kategori: "uuid-kategori"
- is_rental: false (optional)

Files:
- foto_thumbnail: [file]
- foto_watermark: [file]
- foto_download: [file]
```

> Catatan: backend memakai `RequestHelper` untuk membaca body + file. Jika ada file, gunakan `multipart/form-data`. Jika tanpa file (hanya metadata), Anda bisa kirim `application/json` dengan field yang sama.

### Example using cURL:

```bash
curl -X POST http://localhost:8000/foto \
  -F "judul=Sunset Beach" \
  -F "harga=50000" \
  -F "id_kategori=your-kategori-uuid" \
  -F "is_rental=false" \
  -F "foto_thumbnail=@/path/to/thumbnail.jpg" \
  -F "foto_watermark=@/path/to/watermark.jpg" \
  -F "foto_download=@/path/to/original.jpg"
```

### Example Response:

```json
{
  "success": true,
  "message": "Photo created",
  "data": {
    "id": "uuid-foto",
    "judul": "Sunset Beach",
    "harga": "50000.00",
    "id_kategori": "uuid-kategori",
    "url_thumbnail": "/uploads/foto/thumbnail/abc123.jpg",
    "url_watermark": "/uploads/foto/watermark/def456.jpg",
    "url_download": "/uploads/foto/download/ghi789.jpg",
    "is_active": true,
    "is_rental": false
  }
}
```

## Update Foto

### Endpoint: `PUT /foto/{id}`

Update foto dengan file baru (opsional). Kirim multipart jika ada file, atau JSON jika hanya metadata.

```bash
curl -X PUT http://localhost:8000/foto/{id} \
  -F "judul=Updated Title" \
  -F "harga=75000" \
  -F "foto_thumbnail=@/path/to/new-thumbnail.jpg" \
  -F "foto_watermark=@/path/to/new-watermark.jpg" \
  -F "foto_download=@/path/to/new-original.jpg"
```

## Akses Static Files (Frontend)

Setelah upload, foto dapat diakses di frontend melalui URL:

### Base URL
```
http://localhost:8000/uploads/
```

### URL Structure untuk Kategori:
```
http://localhost:8000/uploads/kategori/{filename}
```

### URL Structure untuk Foto:
```
http://localhost:8000/uploads/foto/thumbnail/{filename}
http://localhost:8000/uploads/foto/watermark/{filename}
http://localhost:8000/uploads/foto/download/{filename}
```

### Contoh Penggunaan di HTML untuk Kategori:

```html
<!-- Display kategori dengan foto sample -->
<div class="kategori-card">
  <img src="http://localhost:8000/uploads/kategori/landscape_sample.jpg" alt="Landscape">
  <h3>Landscape</h3>
  <p>Beautiful landscape photography</p>
</div>

<!-- Display kategori dengan foto thumbnail -->
<div class="foto-card">
  <img src="http://localhost:8000/uploads/foto/thumbnail/abc123.jpg" alt="Thumbnail">
</div>
```

### Contoh di React/Vue untuk Kategori:

```jsx
// React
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

```vue
<!-- Vue -->
<template>
  <div class="kategori-card">
    <img v-if="kategori.url_foto" :src="baseUrl + kategori.url_foto" :alt="kategori.nama">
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

## Akses Foto Files (Sebelumnya)

Untuk foto individual:

## Directory Structure

```
public/
└── uploads/
    ├── kategori/     # Foto display untuk kategori (sample foto)
    └── foto/
        ├── thumbnail/    # Gambar thumbnail (preview kecil)
        ├── watermark/    # Gambar dengan watermark
        └── download/     # Gambar asli untuk download
```

## Allowed File Types

- JPG/JPEG
- PNG
- GIF
- WEBP
- SVG

## Security Notes

1. **Thumbnail** - Dapat diakses publik untuk gallery
2. **Watermark** - Dapat diakses publik untuk preview detail
3. **Download** - Sebaiknya gunakan middleware untuk proteksi (cek pembelian)

## Recommended Image Sizes

- **Thumbnail**: 300x300px atau 400x400px
- **Watermark**: 1200x1200px atau original dengan watermark
- **Download**: Original resolution (full quality)
