# Foto by Kategori - Feature Documentation

## Endpoints

### 1. Single Category
```
GET /foto/kategori/{id_kategori}
```

### 2. Multiple Categories ⭐
```
POST /foto/kategoris
```

## Description
Retrieve list of photos by category ID(s). Only returns active photos. Supports single or multiple categories.

## Request

### URL Parameter
- **id_kategori** (string, required) - Category ID (UUID format)

### Example
```bash
curl http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000
```

## Response

### Success (200 OK)
```json
{
  "data": [
    {
      "id": "550e8400-e29b-41d4-a716-446655440001",
      "judul": "Mountain Landscape",
      "harga": 50000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440000",
      "url_thumbnail": "/uploads/foto/thumbnail/abc123.jpg",
      "url_watermark": "/uploads/foto/watermark/def456.jpg",
      "url_download": "/uploads/foto/download/ghi789.jpg",
      "is_active": true,
      "is_rental": false,
      "created_at": "2024-01-13T10:00:00Z",
      "updated_at": "2024-01-13T10:00:00Z",
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "nama_kategori": "Landscape",
        "deskripsi": "Beautiful landscape photos",
        "url_foto": "/uploads/kategori/landscape.jpg"
      }
    },
    {
      "id": "550e8400-e29b-41d4-a716-446655440002",
      "judul": "Forest View",
      "harga": 45000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440000",
      "url_thumbnail": "/uploads/foto/thumbnail/xyz789.jpg",
      "url_watermark": "/uploads/foto/watermark/uvw012.jpg",
      "url_download": "/uploads/foto/download/rst345.jpg",
      "is_active": true,
      "is_rental": false,
      "created_at": "2024-01-13T10:05:00Z",
      "updated_at": "2024-01-13T10:05:00Z",
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "nama_kategori": "Landscape",
        "deskripsi": "Beautiful landscape photos",
        "url_foto": "/uploads/kategori/landscape.jpg"
      }
    }
  ],
  "message": "Photos by category retrieved"
}
```

### Empty Result (200 OK)
```json
{
  "data": [],
  "message": "Photos by category retrieved"
}
```

## Service Method

### Location
`app/Services/FotoService.php`

### Method Signature
```php
public static function getByKategori($id_kategori)
```

### Implementation
```php
public static function getByKategori($id_kategori)
{
    return Foto::where('id_kategori', $id_kategori)
        ->where('is_active', true)
        ->get();
}
```

### Features
- Returns only **active photos** (is_active = true)
- Filters by category ID
- Returns Eloquent collection
- Includes category relationship (if loaded)

## Usage Examples

### JavaScript/Fetch
```javascript
// Get all photos in "Landscape" category
const categoryId = '550e8400-e29b-41d4-a716-446655440000';

fetch(`http://localhost:8000/foto/kategori/${categoryId}`)
  .then(res => res.json())
  .then(json => console.log(json.data))
  .catch(err => console.error(err));
```

### PHP
```php
use App\Services\FotoService;

// Get photos by category
$fotos = FotoService::getByKategori('550e8400-e29b-41d4-a716-446655440000');

foreach ($fotos as $foto) {
    echo $foto->judul . ' - ' . $foto->harga . "\n";
}
```

### cURL
```bash
# Get all photos in category
curl -X GET http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000

# Pretty print JSON
curl -X GET http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000 | jq
```

## Related Features

### Related Endpoints
- `GET /foto` - Get all photos
- `GET /foto/{id}` - Get single photo
- `GET /foto/rental/available` - Get rental photos
- `GET /kategori` - Get all categories
- `POST /foto/kategoris` - Get photos from multiple categories ⭐

### Related Methods
- `FotoService::getAll()` - Get all photos
- `FotoService::findById()` - Get single photo
- `FotoService::getRental()` - Get rental photos
- `FotoService::getByKategori()` - Get single category photos
- `FotoService::getByMultipleKategoris()` - Get multiple categories photos ⭐

## Notes

- Only returns **active photos** (soft delete support)
- Photos are returned with their category relationship
- No pagination in this endpoint (use application-level pagination if needed)
- Results are sorted by creation date (default Eloquent behavior)
- Multiple categories endpoint supports CSV or array format

## Status Codes

- **200** - Success (even if no photos found)
- **400** - Bad request (invalid input)
- **500** - Server error (database connection issue)

## Performance

For better performance with large datasets:
- Consider adding pagination
- Add caching for frequently accessed categories
- Use database indexes (already on id_kategori and is_active)

---

## Multiple Categories Feature ⭐

### Endpoint

```
POST /foto/kategoris
```

### Description
Retrieve photos from multiple categories in one request. Supports filtering by active status.

### Request

**Headers**
```
Content-Type: application/json
```

**Body**
```json
{
  "kategori_ids": [
    "550e8400-e29b-41d4-a716-446655440000",
    "550e8400-e29b-41d4-a716-446655440001",
    "550e8400-e29b-41d4-a716-446655440002"
  ],
  "active": true
}
```

**Parameters**
- **kategori_ids** (array, required) - Array of category IDs. Can be array of strings or comma-separated string.
- **active** (boolean, optional) - Filter by active status. Default: true

### Examples

#### cURL - Multiple Categories
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": ["cat-id-1", "cat-id-2", "cat-id-3"],
    "active": true
  }'
```

#### cURL - CSV Format
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": "cat-id-1,cat-id-2,cat-id-3",
    "active": true
  }'
```

#### JavaScript
```javascript
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: ['cat-id-1', 'cat-id-2', 'cat-id-3'],
    active: true
  })
});
const { data, message } = await response.json();
console.log(data); // Array of photos from all categories
```

#### JavaScript - CSV Format
```javascript
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: 'cat-id-1,cat-id-2,cat-id-3',
    active: true
  })
});
const { data } = await response.json();
```

#### PHP
```php
use App\Services\FotoService;

// Using array
$photos = FotoService::getByMultipleKategoris([
  '550e8400-e29b-41d4-a716-446655440000',
  '550e8400-e29b-41d4-a716-446655440001'
], true);

// Using CSV string
$photos = FotoService::getByMultipleKategoris(
  'cat-id-1,cat-id-2,cat-id-3',
  true
);

foreach ($photos as $foto) {
  echo $foto->judul . " - " . $foto->kategori->nama_kategori . "\n";
}
```

### Response

**Success (200 OK)**
```json
{
  "data": [
    {
      "id": "550e8400-e29b-41d4-a716-446655440001",
      "judul": "Mountain Landscape",
      "harga": 50000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440000",
      "url_thumbnail": "/uploads/foto/thumbnail/abc123.jpg",
      "url_watermark": "/uploads/foto/watermark/def456.jpg",
      "url_download": "/uploads/foto/download/ghi789.jpg",
      "is_active": true,
      "is_rental": false,
      "created_at": "2024-01-13T10:00:00Z",
      "updated_at": "2024-01-13T10:00:00Z",
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "nama_kategori": "Landscape",
        "deskripsi": "Beautiful landscape photos"
      }
    },
    {
      "id": "550e8400-e29b-41d4-a716-446655440003",
      "judul": "Urban Street",
      "harga": 45000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440001",
      "url_thumbnail": "/uploads/foto/thumbnail/xyz789.jpg",
      "url_watermark": "/uploads/foto/watermark/xyz789w.jpg",
      "url_download": "/uploads/foto/download/xyz789d.jpg",
      "is_active": true,
      "is_rental": false,
      "created_at": "2024-01-14T10:00:00Z",
      "updated_at": "2024-01-14T10:00:00Z",
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440001",
        "nama_kategori": "Urban",
        "deskripsi": "City and urban photos"
      }
    }
  ],
  "message": "Photos from multiple categories retrieved"
}
```

**Empty Result (200 OK)**
```json
{
  "data": [],
  "message": "Photos from multiple categories retrieved"
}
```

**Bad Request (400)**
```json
{
  "data": null,
  "message": "kategori_ids is required and must be an array or CSV string"
}
```

### Use Cases

- **Collection pages** - Display photos from multiple categories
- **Theme galleries** - Mix photos from related categories
- **Search results** - Show photos from user-selected categories
- **Curated collections** - Bundle photos from specific categories
- **Cross-category browsing** - Explore related photo categories

### Notes

- Works with both array format `["id1", "id2"]` and CSV format `"id1,id2,id3"`
- CSV strings are automatically converted to arrays
- Only returns **active photos** when `active: true` (or not specified)
- Combines results from all categories in a single array
- Each photo includes its category information
- Results maintain Eloquent relationship loading for category details
