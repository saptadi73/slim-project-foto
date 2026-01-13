# Foto by Kategori - Quick Reference

## Endpoints

### Single Category
```
GET /foto/kategori/{kategori_id}
```

### Multiple Categories ⭐
```
POST /foto/kategoris
```

## Quick Examples

### Single Category - cURL
```bash
# Get all photos in landscape category
curl http://localhost:8000/foto/kategori/550e8400-e29b-41d4-a716-446655440000
```

### Multiple Categories - cURL
```bash
# Get photos from multiple categories
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": ["cat-id-1", "cat-id-2", "cat-id-3"],
    "active": true
  }'
```

### JavaScript - Single Category
```javascript
const categoryId = '550e8400-e29b-41d4-a716-446655440000';
const response = await fetch(`http://localhost:8000/foto/kategori/${categoryId}`);
const { data } = await response.json();
console.log(data); // Array of photos
```

### JavaScript - Multiple Categories
```javascript
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: ['cat-id-1', 'cat-id-2', 'cat-id-3'],
    active: true
  })
});
const { data } = await response.json();
```

### PHP - Single Category
```php
use App\Services\FotoService;

$photos = FotoService::getByKategori('550e8400-e29b-41d4-a716-446655440000');
foreach ($photos as $foto) {
    echo $foto->judul . "\n";
}
```

### PHP - Multiple Categories
```php
use App\Services\FotoService;

$photos = FotoService::getByMultipleKategoris([
  '550e8400-e29b-41d4-a716-446655440000',
  '550e8400-e29b-41d4-a716-446655440001'
], true);
```

## Response

**Success (200)**
```json
{
  "data": [ { photo objects } ],
  "message": "Photos by category/categories retrieved"
}
```

## What It Does

### Single Category
- ✅ Returns all photos in ONE category
- ✅ Only active photos (is_active = true)
- ✅ Includes category details
- ✅ Returns empty array if no photos

### Multiple Categories ⭐
- ✅ Returns all photos in MULTIPLE categories
- ✅ Filter by active status
- ✅ Flexible input (array or CSV)
- ✅ Includes category details for each photo

## Service Method

```php
FotoService::getByKategori($id_kategori)
```

Located in: `app/Services/FotoService.php`

## Testing

```bash
php test-foto-kategori.php
```

---

**Status**: ✅ Implemented & Ready
