# Quick Reference: Upload Foto Fix

## 🔴 Problem
Frontend tidak bisa upload foto kategori baru

## 🟢 Solution
Backend sudah 100% working. Frontend perlu di-fix.

---

## ⚡ Quick Test

### 1️⃣ Web Tool (Easiest)
Buka: http://localhost:8000/test-upload.html
- Fill form
- Upload
- Check console log

### 2️⃣ Jika Test Tool Berhasil
- Frontend code perlu disesuaikan dengan contoh
- Lihat: [UPDATE_KATEGORI_FRONTEND_GUIDE.md](docs/UPDATE_KATEGORI_FRONTEND_GUIDE.md)

### 3️⃣ Jika Test Tool Gagal
Backend ada masalah (very unlikely)
- Jalankan: `php test-upload-foto.php`
- Harus output: `✅ File uploaded successfully`

---

## 🔧 Frontend Code (Copy-Paste Ready)

**Minimal Working Example:**

```javascript
async function updateKategoriWithFile(kategoriId, nama, deskripsi, fileElement) {
  const formData = new FormData();
  
  // ⚠️ REQUIRED!
  formData.append('_method', 'PUT');
  formData.append('nama', nama);
  formData.append('deskripsi', deskripsi);
  
  // Optional: File upload
  if (fileElement?.files?.[0]) {
    formData.append('url_foto', fileElement.files[0]);
  }

  try {
    const response = await fetch(
      `http://localhost:8000/kategori/${kategoriId}`,
      {
        method: 'POST',  // ← MUST BE POST!
        body: formData
        // ⚠️ DON'T SET Content-Type!
      }
    );

    const result = await response.json();
    
    if (result.status) {
      console.log('✅ Success!', result.data);
      alert('Kategori berhasil diupdate!');
      return result.data;
    } else {
      console.error('❌ Failed:', result.message);
      alert('Gagal: ' + result.message);
      return null;
    }
  } catch (error) {
    console.error('❌ Error:', error);
    alert('Error: ' + error.message);
    return null;
  }
}

// Usage:
const kategoriId = 'e595f92e-335a-4529-8056-1c483322cabc';
const nama = document.querySelector('#nama').value;
const deskripsi = document.querySelector('#deskripsi').value;
const fileInput = document.querySelector('#foto');

updateKategoriWithFile(kategoriId, nama, deskripsi, fileInput);
```

---

## 🚫 Common Mistakes (DON'T DO THIS!)

❌ **WRONG 1:** Using PUT with FormData
```javascript
// WRONG!
fetch(url, {
  method: 'PUT',  // ← Should be POST!
  body: formData
});
```

❌ **WRONG 2:** Forgetting _method field
```javascript
// WRONG!
formData.append('nama', 'test');
// Missing: formData.append('_method', 'PUT');
```

❌ **WRONG 3:** Setting Content-Type manually
```javascript
// WRONG!
fetch(url, {
  method: 'POST',
  headers: {
    'Content-Type': 'multipart/form-data'  // ← DON'T!
  },
  body: formData
});
```

❌ **WRONG 4:** Wrong field names
```javascript
// WRONG!
formData.append('name', 'test');           // Should be 'nama'
formData.append('description', 'test');    // Should be 'deskripsi'
formData.append('photo', file);            // Should be 'url_foto'
```

---

## 📋 Field Names (Exact!)

| Frontend | Backend | Type | Required |
|----------|---------|------|----------|
| `_method` | - | String: "PUT" | ⚠️ YES |
| `nama` | nama | String | ❌ Optional |
| `deskripsi` | deskripsi | String | ❌ Optional |
| `url_foto` | url_foto | File | ❌ Optional |

---

## 📞 Troubleshooting

### Problem: 404 Not Found
- ✅ Kategori ID valid?
- ✅ Kategori ada di DB?

### Problem: Server Error (500)
- ✅ Jalankan: `php test-upload-foto.php`
- ✅ Harus working (jika backend OK)

### Problem: File tidak terupload
- ✅ Method POST? (bukan PUT)
- ✅ `_method=PUT`? 
- ✅ Field name `url_foto`?
- ✅ Content-Type tidak di-set?

---

## 🎯 Action Items

**Frontend Team:**
1. Test dengan: http://localhost:8000/test-upload.html
2. Compare kode dengan: [UPDATE_KATEGORI_FRONTEND_GUIDE.md](docs/UPDATE_KATEGORI_FRONTEND_GUIDE.md)
3. Update frontend code
4. Test upload
5. Verify foto terupload

**Backend Team:**
- ✅ Sudah done, standby aja

---

## 📄 Full Documentation

Detailed guides available:
- [UPDATE_KATEGORI_FRONTEND_GUIDE.md](docs/UPDATE_KATEGORI_FRONTEND_GUIDE.md) - Lengkap
- [UPLOAD_FOTO_TROUBLESHOOTING.md](docs/UPLOAD_FOTO_TROUBLESHOOTING.md) - Debug guide
- [BACKEND_SUMMARY.md](docs/BACKEND_SUMMARY.md) - Status & summary

---

**Backend Status: ✅ 100% WORKING**  
**Frontend Status: ⚠️ NEEDS FIX**

Test tool: http://localhost:8000/test-upload.html
