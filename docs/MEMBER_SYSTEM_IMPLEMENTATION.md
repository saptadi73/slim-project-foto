# Member System Implementation Guide

## What Has Been Created

### 1. Database
- **Table:** `members` (PostgreSQL)
- **Fields:** id (UUID), nama, email (unique), password (hashed), no_hp, alamat, kota, provinsi, kode_pos, is_active, last_login, created_at, updated_at
- **File:** `database/migrations/011_create_members_table.php`

### 2. Model
- **File:** `app/Models/Member.php`
- **Features:** 
  - Automatic UUID generation
  - Password hashing via `setPasswordAttribute()` hook
  - `checkPassword()` method for password verification
  - Password hidden from JSON responses

### 3. Service Layer
- **File:** `app/Services/MemberService.php`
- **Methods:**
  - `create()` - Register new member
  - `login()` - Authenticate member
  - `findById()` - Get member by ID
  - `findByEmail()` - Get member by email
  - `update()` - Update member info
  - `changePassword()` - Change password with verification
  - `delete()` - Soft delete (deactivate)
  - `getAll()` - Get all active members
  - `getPaginated()` - Get members with pagination
  - `search()` - Search by name or email

### 4. Routes
- **File:** `routes/member.php`
- **Registered:** in `routes/index.php`

### 5. Documentation
- **Comprehensive Guide:** `docs/MEMBER_API_DOCUMENTATION.md`
- **Web Tester:** `public/test-member-api.html`

## API Endpoints

### Authentication
- `POST /member/register` - Register new member
- `POST /member/login` - Login member

### Profile Management
- `GET /member/{id}` - Get member profile
- `PUT /member/{id}` - Update profile
- `POST /member/{id}/change-password` - Change password

### Member Management
- `GET /member` - List all active members
- `GET /member/paginated/{page}` - List with pagination
- `GET /member/search/{query}` - Search members
- `DELETE /member/{id}` - Deactivate member

## Quick Start

### 1. Reset/Create Members Table
```bash
php reset-members-table.php
```

### 2. Test Service Layer
```bash
php test-member.php
```

Output shows all operations working:
- ✅ Registration (with duplicate email check)
- ✅ Login (with password verification)
- ✅ Profile retrieval
- ✅ Profile update
- ✅ Password change
- ✅ Search functionality
- ✅ Pagination

### 3. Test API via Web Interface
Open in browser:
```
http://localhost:8000/test-member-api.html
```

This provides interactive forms for all endpoints:
- Register new member
- Login member
- Get/Update profile
- Change password
- List/Search members

### 4. Test via cURL

**Register:**
```bash
curl -X POST http://localhost:8000/member/register \
  -H "Content-Type: application/json" \
  -d '{
    "nama": "John Doe",
    "email": "john@example.com",
    "password": "password123"
  }'
```

**Login:**
```bash
curl -X POST http://localhost:8000/member/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'
```

## Database Schema

```sql
CREATE TABLE members (
    id UUID PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    kota VARCHAR(100),
    provinsi VARCHAR(100),
    kode_pos VARCHAR(10),
    is_active BOOLEAN DEFAULT true,
    last_login TIMESTAMP,
    created_at TIMESTAMP NOT NULL,
    updated_at TIMESTAMP NOT NULL
);

CREATE INDEX idx_email ON members(email);
CREATE INDEX idx_is_active ON members(is_active);
```

## File Structure

```
slim-foto-project/
├── app/
│   ├── Models/
│   │   └── Member.php
│   └── Services/
│       └── MemberService.php
├── database/
│   └── migrations/
│       └── 011_create_members_table.php
├── routes/
│   ├── member.php
│   └── index.php (updated)
├── public/
│   └── test-member-api.html
├── docs/
│   ├── MEMBER_API_DOCUMENTATION.md (new)
│   └── MEMBER_SYSTEM_IMPLEMENTATION.md (this file)
├── test-member.php
├── create-members-table.php
└── reset-members-table.php
```

## Key Features

### 1. Password Security
- Bcrypt hashing using `password_hash()`
- Password verification using `password_verify()`
- Passwords never returned in API responses

### 2. Email Validation
- Format validation on registration
- Unique constraint in database
- Case-insensitive lookup

### 3. Soft Delete
- Members deactivated (is_active = false) on delete
- Can be reactivated
- Not permanently removed from database

### 4. Timestamps
- `created_at` - Registration timestamp
- `updated_at` - Last update timestamp
- `last_login` - Last successful login timestamp

### 5. Search Functionality
- Search by name using LIKE queries
- Search by email
- Case-insensitive

### 6. Pagination
- 15 members per page
- Standard Laravel pagination format
- Links to previous/next pages

## Validation

### Registration (POST /member/register)
- **nama**: Required
- **email**: Required, valid format, unique
- **password**: Required, minimum 6 characters
- **Other fields**: Optional

### Login (POST /member/login)
- **email**: Required, must exist
- **password**: Required, must match

### Update Profile (PUT /member/{id})
- All fields optional
- Email cannot be updated (separate concern)

### Change Password (POST /member/{id}/change-password)
- **old_password**: Required, must verify against stored hash
- **new_password**: Required, minimum 6 characters

## Response Format

### Success Response
```json
{
  "data": { ... },
  "message": "Operation successful"
}
```

### Error Response
```json
{
  "error": "Error message",
  "message": "Optional details"
}
```

## Next Steps

### Optional Enhancements

1. **JWT Tokens** - Add token-based authentication
2. **Email Verification** - Verify email before activation
3. **Password Reset** - Forgot password functionality
4. **Member Roles** - Assign roles/permissions
5. **Profile Pictures** - Store member photos
6. **Account Activation** - Email confirmation workflow

### Integration Points

- Use member ID with rental/purchase system
- Link members to download history
- Associate member with rental transactions
- Track member activity/statistics

## Troubleshooting

### Issue: "Members table does not exist"
**Solution:** Run `php reset-members-table.php` or `php create-members-table.php`

### Issue: "Email already registered"
**Solution:** Use a different email address or delete the member from database

### Issue: "Password must be at least 6 characters"
**Solution:** Ensure password is at least 6 characters long

### Issue: API returns 404
**Solution:** Check URL format is correct (no trailing slashes)
