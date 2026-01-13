# Foto API - Complete Reference

## All Endpoints

### List Operations

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/foto` | GET | Get all active photos |
| `/foto/kategori/{id}` | GET | Get photos by category |
| `/foto/rental/available` | GET | Get available rental photos |
| `/foto/{id}` | GET | Get single photo |

### Modify Operations

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/foto` | POST | Create new photo |
| `/foto/{id}` | PUT | Update photo |
| `/foto/{id}` | DELETE | Delete photo |

### Toggle Operations

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/foto/{id}/toggle` | PATCH | Toggle active status |

---

## Detailed Endpoints

### 1. Get All Photos
```
GET /foto
```

**Response**:
```json
{
  "data": [
    {
      "id": "...",
      "judul": "Photo Title",
      "harga": 50000,
      "is_active": true,
      "kategori": { ... }
    }
  ],
  "message": "Photos retrieved"
}
```

---

### 2. Get Photos by Category ⭐
```
GET /foto/kategori/{kategori_id}
```

**Example**:
```bash
curl http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000
```

**Response**:
```json
{
  "data": [
    {
      "id": "...",
      "judul": "Mountain View",
      "harga": 50000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440000",
      "kategori": {
        "nama_kategori": "Landscape"
      }
    }
  ],
  "message": "Photos by category retrieved"
}
```

**Features**:
- ✅ Only active photos
- ✅ Filtered by category
- ✅ Includes category details
- ✅ Returns empty array if none found

---

### 3. Get Rental Photos
```
GET /foto/rental/available
```

**Response**:
```json
{
  "data": [
    {
      "id": "...",
      "judul": "Rental Photo",
      "is_rental": true,
      "harga": 100000
    }
  ],
  "message": "Rental photos retrieved"
}
```

---

### 4. Get Single Photo
```
GET /foto/{id}
```

**Response**:
```json
{
  "data": {
    "id": "550e8400-e29b-41d4-a716-446655440001",
    "judul": "Photo Title",
    "harga": 50000,
    "url_thumbnail": "/uploads/foto/thumbnail/...",
    "url_watermark": "/uploads/foto/watermark/...",
    "url_download": "/uploads/foto/download/...",
    "is_active": true,
    "is_rental": false,
    "kategori": { ... }
  },
  "message": "Photo retrieved"
}
```

---

### 5. Create Photo
```
POST /foto
Content-Type: application/json
```

**Request**:
```json
{
  "judul": "New Photo",
  "harga": 50000,
  "id_kategori": "550e8400-e29b-41d4-a716-446655440000",
  "is_rental": false
}
```

**With Files** (multipart/form-data):
```bash
curl -X POST http://localhost:8000/foto \
  -F "judul=New Photo" \
  -F "harga=50000" \
  -F "id_kategori=550e8400..." \
  -F "foto_thumbnail=@/path/to/thumb.jpg" \
  -F "foto_watermark=@/path/to/watermark.jpg" \
  -F "foto_download=@/path/to/full.jpg"
```

---

### 6. Update Photo
```
PUT /foto/{id}
Content-Type: application/json
```

**Request**:
```json
{
  "judul": "Updated Title",
  "harga": 60000
}
```

**Response**:
```json
{
  "data": { ... },
  "message": "Photo updated"
}
```

---

### 7. Delete Photo
```
DELETE /foto/{id}
```

**Response**:
```json
{
  "message": "Photo deleted"
}
```

---

### 8. Toggle Active Status
```
PATCH /foto/{id}/toggle
```

**Response**:
```json
{
  "data": {
    "is_active": false
  },
  "message": "Photo status toggled"
}
```

---

## Service Methods

### FotoService

```php
// Get methods
FotoService::getAll($active = true);
FotoService::getByKategori($id_kategori);
FotoService::getRental();
FotoService::findById($id);

// Modify methods
FotoService::create($judul, $harga, $id_kategori, ...);
FotoService::update($id, $data, ...);
FotoService::delete($id);
FotoService::toggleActive($id);
```

---

## Common Use Cases

### Display Category Photos on Website
```javascript
// 1. Get category ID
const categoryId = '550e8400-e29b-41d4-a716-446655440000';

// 2. Fetch photos
const response = await fetch(`/foto/kategori/${categoryId}`);
const { data } = await response.json();

// 3. Display
data.forEach(photo => {
  console.log(`${photo.judul} - $${photo.harga}`);
  console.log(`Thumbnail: ${photo.url_thumbnail}`);
});
```

### Get All Rental Photos
```javascript
const response = await fetch('/foto/rental/available');
const { data } = await response.json();
// Filter rental photos for display
```

### Download a Photo
```javascript
// Get single photo with download URL
const response = await fetch('/foto/550e8400-e29b-41d4-a716-446655440001');
const { data } = await response.json();

// Direct download link
window.location.href = data.url_download;
```

---

## Response Format

### Success
```json
{
  "data": { ... },
  "message": "Operation successful"
}
```

### Error (400/404/500)
```json
{
  "error": "Error message",
  "message": "Optional details"
}
```

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 404 | Not Found |
| 500 | Server Error |

---

## Testing

### cURL Examples

Get all photos:
```bash
curl http://localhost:8000/foto
```

Get photos by category:
```bash
curl http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000
```

Get rental photos:
```bash
curl http://localhost:8000/foto/rental/available
```

Get single photo:
```bash
curl http://localhost:8000/foto/550e8400-e29b-41d4-a716-446655440001
```

---

## Related Features

- [Member System](MEMBER_SYSTEM.md) - User authentication
- [Kategori API](../routes/kategori.php) - Category management
- [Download System](../routes/download.php) - Download tracking
- [Rental System](../routes/rental.php) - Rental management

---

**Last Updated**: January 13, 2026
