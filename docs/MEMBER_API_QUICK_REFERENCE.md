# Member API - Quick Reference

## Endpoints Summary

| Method | Endpoint | Purpose |
|--------|----------|---------|
| POST | `/member/register` | Register new member |
| POST | `/member/login` | Login member |
| GET | `/member/{id}` | Get member profile |
| PUT | `/member/{id}` | Update profile |
| POST | `/member/{id}/change-password` | Change password |
| GET | `/member` | List all members |
| GET | `/member/paginated/{page}` | List paginated |
| GET | `/member/search/{query}` | Search members |
| DELETE | `/member/{id}` | Delete/deactivate member |

## Common Requests

### Register
```bash
curl -X POST http://localhost:8000/member/register \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "John Doe",
    "email": "john@example.com",
    "password": "pass123",
    "no_hp": "081234567890",
    "alamat": "Jl. Test",
    "kota": "Jakarta",
    "provinsi": "DKI Jakarta",
    "kode_pos": "12345"
  }'
```

### Login
```bash
curl -X POST http://localhost:8000/member/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "pass123"
  }'
```

### Get Profile
```bash
curl http://localhost:8000/member/550e8400-e29b-41d4-a716-446655440000
```

### Update Profile
```bash
curl -X PUT http://localhost:8000/member/550e8400-e29b-41d4-a716-446655440000 \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "John Updated",
    "no_hp": "081987654321"
  }'
```

### Change Password
```bash
curl -X POST http://localhost:8000/member/550e8400-e29b-41d4-a716-446655440000/change-password \
  -H "Content-Type: application/json" \
  -d '{
    "old_password": "pass123",
    "new_password": "newpass456"
  }'
```

### List Members (Paginated)
```bash
curl http://localhost:8000/member/paginated/1
```

### Search Members
```bash
curl http://localhost:8000/member/search/john
```

### Delete Member
```bash
curl -X DELETE http://localhost:8000/member/550e8400-e29b-41d4-a716-446655440000
```

## Field Specifications

### Registration Fields
- **nama** (required, string, max 255)
- **email** (required, string, unique)
- **password** (required, string, min 6 chars)
- **no_hp** (optional, string, max 20)
- **alamat** (optional, text)
- **kota** (optional, string, max 100)
- **provinsi** (optional, string, max 100)
- **kode_pos** (optional, string, max 10)

### Response Fields
- **id** (UUID)
- **nama** (string)
- **email** (string)
- **no_hp** (string)
- **alamat** (text)
- **kota** (string)
- **provinsi** (string)
- **kode_pos** (string)
- **is_active** (boolean)
- **last_login** (timestamp)
- **created_at** (timestamp)
- **updated_at** (timestamp)

## Error Codes

| Status | Error | Meaning |
|--------|-------|---------|
| 400 | "Email sudah terdaftar" | Email already exists |
| 400 | "Nama, email, and password are required" | Missing required field |
| 400 | "Email format is invalid" | Invalid email format |
| 400 | "Password must be at least 6 characters" | Password too short |
| 401 | "Email atau password salah" | Invalid credentials |
| 404 | "Member not found" | Member ID doesn't exist |

## Testing

### Web UI
```
http://localhost:8000/test-member-api.html
```

### Command Line Test
```bash
php test-member.php
```

### Create Table
```bash
php reset-members-table.php
```

## Database

### Table: members
- UUID primary key
- Email unique index
- Active status index
- Soft delete via is_active
- Timestamps for audit trail

## Key Points

✅ Passwords are bcrypt hashed  
✅ Emails are case-insensitive for login  
✅ All IDs are UUIDs  
✅ Timestamps in ISO 8601 format  
✅ Soft delete (not permanent removal)  
✅ Last login tracked automatically  
✅ Pagination with 15 items per page  

## Integration Example

```php
// In your controller or service
use App\Services\MemberService;

// Register
$member = MemberService::create(
    'John Doe',
    'john@example.com',
    'password123'
);

// Login
$member = MemberService::login('john@example.com', 'password123');

// Get profile
$member = MemberService::findById($member_id);

// Update
$updated = MemberService::update($member_id, ['nama' => 'New Name']);

// Search
$results = MemberService::search('john');
```

## Response Format

### Success (200 OK)
```json
{
  "data": {
    "id": "...",
    "nama": "...",
    ...
  },
  "message": "Operation successful"
}
```

### Error (400/401/404)
```json
{
  "error": "Error message",
  "message": "Optional details"
}
```

## Notes

- Password field is never returned in responses
- Emails are unique per member
- Member is active by default
- Search is case-insensitive
- Use soft delete (is_active = false), not permanent delete
- Last login updates automatically on successful login
