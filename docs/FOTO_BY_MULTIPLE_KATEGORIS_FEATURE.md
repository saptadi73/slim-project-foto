# Foto by Multiple Categories - Feature Documentation

## Endpoint

```
POST /foto/kategoris
```

## Description
Retrieve list of photos from multiple categories. Only returns active photos by default.

## Request

### Request Body (JSON)
```json
{
  "kategori_ids": ["550e8400-e29b-41d4-a716-446655440000", "550e8400-e29b-41d4-a716-446655440001"],
  "active": true
}
```

### Parameters
- **kategori_ids** (array, required) - Array of category IDs (UUID format)
- **active** (boolean, optional) - Filter by active status (default: true)

### Example cURL
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": [
      "550e8400-e29b-41d4-a716-446655440000",
      "550e8400-e29b-41d4-a716-446655440001",
      "550e8400-e29b-41d4-a716-446655440002"
    ],
    "active": true
  }'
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
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440000",
        "nama_kategori": "Landscape",
        "deskripsi": "Beautiful landscape photos"
      }
    },
    {
      "id": "550e8400-e29b-41d4-a716-446655440002",
      "judul": "Forest View",
      "harga": 45000,
      "id_kategori": "550e8400-e29b-41d4-a716-446655440001",
      "url_thumbnail": "/uploads/foto/thumbnail/xyz789.jpg",
      "url_watermark": "/uploads/foto/watermark/uvw012.jpg",
      "url_download": "/uploads/foto/download/rst345.jpg",
      "is_active": true,
      "is_rental": false,
      "kategori": {
        "id": "550e8400-e29b-41d4-a716-446655440001",
        "nama_kategori": "Nature",
        "deskripsi": "Nature and wildlife"
      }
    }
  ],
  "message": "Photos by multiple categories retrieved"
}
```

### Empty Result (200 OK)
```json
{
  "data": [],
  "message": "Photos by multiple categories retrieved"
}
```

### Error (400 Bad Request)
```json
{
  "error": "kategori_ids array is required",
  "message": "Missing or empty kategori_ids parameter"
}
```

## Service Method

### Location
`app/Services/FotoService.php`

### Method Signature
```php
public static function getByMultipleKategoris($kategori_ids = [], $active = true)
```

### Implementation
```php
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
```

### Features
- Returns photos from **multiple categories**
- Filters by **active status** (optional)
- Handles both array and comma-separated string input
- **Eliminates duplicates** automatically
- Includes category relationship
- Returns empty array if no matches

## Usage Examples

### JavaScript/Fetch
```javascript
// Get photos from multiple categories
const categoryIds = [
  '550e8400-e29b-41d4-a716-446655440000',
  '550e8400-e29b-41d4-a716-446655440001'
];

const response = await fetch('http://localhost:8000/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: categoryIds,
    active: true
  })
});

const { data } = await response.json();
console.log(`Found ${data.length} photos`);
```

### PHP Service Layer
```php
use App\Services\FotoService;

// Get photos from multiple categories
$kategoriIds = [
  '550e8400-e29b-41d4-a716-446655440000',
  '550e8400-e29b-41d4-a716-446655440001'
];

$fotos = FotoService::getByMultipleKategoris($kategoriIds, true);

foreach ($fotos as $foto) {
    echo $foto->judul . ' (' . $foto->kategori->nama_kategori . ')\n';
}
```

### cURL with Multiple Categories
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": [
      "550e8400-e29b-41d4-a716-446655440000",
      "550e8400-e29b-41d4-a716-446655440001",
      "550e8400-e29b-41d4-a716-446655440002"
    ]
  }' | jq
```

### Get All Photos Including Inactive
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": ["550e8400-e29b-41d4-a716-446655440000"],
    "active": false
  }'
```

## Use Cases

### 1. Display Featured Categories on Homepage
```javascript
// Show photos from "Featured" and "Popular" categories
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: [featuredCatId, popularCatId]
  })
});
```

### 2. Multi-Category Search
```javascript
// Show all photos matching user's selected categories
const selectedCategories = [catA, catB, catC];
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  body: JSON.stringify({ kategori_ids: selectedCategories })
});
```

### 3. Dashboard Display
```javascript
// Display photos from multiple departments
const departmentCategories = await getDepartmentCategories();
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  body: JSON.stringify({ kategori_ids: departmentCategories })
});
```

## Related Features

### Related Endpoints
- `GET /foto` - Get all photos
- `GET /foto/{id}` - Get single photo
- `GET /foto/kategori/{id}` - Get photos by single category
- `GET /foto/rental/available` - Get rental photos
- `GET /kategori` - Get all categories

### Related Methods
- `FotoService::getAll()` - Get all photos
- `FotoService::findById()` - Get single photo
- `FotoService::getByKategori()` - Get photos by single category
- `FotoService::getRental()` - Get rental photos

## Notes

- Returns photos from **all specified categories** (UNION operation)
- Only returns **active photos** by default
- Photos can appear in response **only once** (no duplicates)
- If a category has no photos, it's silently ignored
- Empty kategori_ids array returns error
- Method handles string or array input flexibly

## Performance

For better performance with large datasets:
- Consider adding pagination
- Add caching for frequently accessed category combinations
- Use database indexes (already on id_kategori and is_active)

## Status Codes

- **200** - Success (even if no photos found)
- **400** - Bad Request (missing or invalid kategori_ids)
- **500** - Server error (database connection issue)
