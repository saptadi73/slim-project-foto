# Foto by Multiple Categories - Quick Reference

## Endpoint

```
POST /foto/kategoris
```

## Quick Usage

### Request
```bash
curl -X POST http://localhost:8000/foto/kategoris \
  -H "Content-Type: application/json" \
  -d '{
    "kategori_ids": [
      "550e8400-e29b-41d4-a716-446655440000",
      "550e8400-e29b-41d4-a716-446655440001"
    ],
    "active": true
  }'
```

### JavaScript
```javascript
const response = await fetch('/foto/kategoris', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    kategori_ids: [catId1, catId2, catId3],
    active: true
  })
});
const { data } = await response.json();
```

### PHP
```php
use App\Services\FotoService;

$fotos = FotoService::getByMultipleKategoris([
  '550e8400-e29b-41d4-a716-446655440000',
  '550e8400-e29b-41d4-a716-446655440001'
], true);
```

## Response

```json
{
  "data": [
    { photo from category 1 },
    { photo from category 2 },
    { photo from category 3 }
  ],
  "message": "Photos by multiple categories retrieved"
}
```

## Request Parameters

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| kategori_ids | array | Yes | Array of category IDs (UUID) |
| active | boolean | No | Filter by active status (default: true) |

## What It Does

✅ Get photos from **multiple categories**  
✅ Filter by active status  
✅ Handles array or CSV string input  
✅ Returns empty array if no matches  
✅ Includes category details  

## Service Method

```php
FotoService::getByMultipleKategoris($kategori_ids, $active = true)
```

## Testing

```bash
php test-foto-multiple-kategoris.php
```

---

**Status**: ✅ Implemented & Ready
