# Panduan Upload Foto Kategori - Troubleshooting

## ✅ Verifikasi Backend (SUDAH BEKERJA)

Backend sudah ditest dan **BERFUNGSI 100%** untuk upload foto:

```
HTTP Code: 200 ✅
File uploaded successfully ✅
File exists on disk ✅
File size: 641 bytes ✅
```

**Kesimpulan:** Jika upload tidak berfungsi dari frontend, masalahnya ada di frontend, bukan backend.

---

## 🔍 Debugging Checklist

Lakukan pengecekan ini untuk isolasi masalah:

### 1️⃣ Buka Browser Developer Tools (F12)

#### Network Tab
- Kirim request upload dari frontend
- Cari request ke `/kategori/{id}`
- Lihat **Request Headers**:
  ```
  Request Method: POST ✓
  Content-Type: multipart/form-data ✓
  ```

#### Request Payload
- Expand "Form Data" section
- Harus ada field ini:
  ```
  _method: PUT
  nama: (value)
  deskripsi: (value)
  url_foto: (File)
  ```

**❌ Jika tidak ada `_method=PUT`:** Upload tidak akan diproses sebagai PUT

#### Response
- Status Code: Harus 200 OK
- Response Body: Lihat JSON, ada field `url_foto` tidak?

### 2️⃣ Console Tab
- Lihat ada error message tidak?
- Contoh error:
  ```javascript
  TypeError: Cannot read property 'files' of null
  ```

### 3️⃣ Gunakan Debug Endpoint

Gunakan endpoint debug khusus untuk melihat apa yang diterima backend:

```bash
# Dari frontend, POST ke endpoint ini DENGAN FILE
POST http://localhost:8000/debug/upload/test-id
Content-Type: multipart/form-data

_method=PUT
nama=Test
deskripsi=Test Description
url_foto=(file)
```

Response akan menunjukkan:
- Content-Type yang diterima
- Fields yang diparse
- Uploaded files yang terdeteksi
- Error jika ada

---

## 🚨 Common Frontend Issues

### ❌ Issue 1: FormData tidak mengirim file

```javascript
// ❌ SALAH - File tidak diappend
const formData = new FormData();
formData.append('nama', 'Seascape');
formData.append('deskripsi', 'Deskripsi');
// LUPA: formData.append('url_foto', fileInput.files[0]);

fetch(url, { method: 'POST', body: formData });
```

**Fix:**
```javascript
const fileInput = document.querySelector('#foto');
if (fileInput && fileInput.files[0]) {
  formData.append('url_foto', fileInput.files[0]);
}
```

---

### ❌ Issue 2: File input value tidak di-reset

```javascript
// Ini bisa menyebabkan file tidak terambil saat kedua kali dipilih
const fileInput = document.querySelector('#foto');
// JANGAN: fileInput.value = ''; (sebelum append)
```

**Fix:**
```javascript
// Hanya reset setelah upload berhasil
if (result.status) {
  fileInput.value = '';  // Reset untuk upload berikutnya
}
```

---

### ❌ Issue 3: Lupa tambahkan `_method=PUT`

```javascript
// ❌ SALAH
const formData = new FormData();
// LUPA: formData.append('_method', 'PUT');
formData.append('nama', 'Seascape');
formData.append('url_foto', file);

fetch(url, { method: 'POST', body: formData });
```

**Fix:**
```javascript
const formData = new FormData();
formData.append('_method', 'PUT');  // ← WAJIB!
formData.append('nama', 'Seascape');
formData.append('url_foto', file);
```

---

### ❌ Issue 4: File input tidak valid

```html
<!-- ❌ SALAH - type salah atau tanpa name -->
<input type="file">

<!-- ❌ SALAH - getAttribute bukan getAttribute -->
const file = document.querySelector('#foto').getAttribute('files');
```

**Fix:**
```html
<!-- ✅ BENAR -->
<input type="file" id="foto" accept="image/*">

<!-- ✅ BENAR - Gunakan .files property, bukan getAttribute -->
<script>
const fileInput = document.querySelector('#foto');
const file = fileInput.files[0];  // Array, ambil index 0

if (!file) {
  console.error('Pilih file terlebih dahulu');
  return;
}
</script>
```

---

### ❌ Issue 5: Tidak cek apakah file ada sebelum append

```javascript
// ❌ SALAH - Bisa error jika tidak ada file
const formData = new FormData();
formData.append('url_foto', fileInput.files[0]);  // Bisa undefined!
```

**Fix:**
```javascript
// ✅ BENAR - Cek dulu
const fileInput = document.querySelector('#foto');

if (fileInput.files && fileInput.files.length > 0) {
  formData.append('url_foto', fileInput.files[0]);
} else {
  console.warn('Tidak ada file yang dipilih');
  // Bisa update tanpa file juga
}
```

---

## ✅ Contoh Kode Lengkap yang Bekerja

### HTML Form
```html
<form id="kategoriForm">
  <div>
    <label for="nama">Nama Kategori:</label>
    <input type="text" id="nama" name="nama" required>
  </div>

  <div>
    <label for="deskripsi">Deskripsi:</label>
    <textarea id="deskripsi" name="deskripsi"></textarea>
  </div>

  <div>
    <label for="foto">Foto Display:</label>
    <input type="file" id="foto" name="foto" accept="image/*">
  </div>

  <button type="submit">Update Kategori</button>
</form>

<div id="message"></div>
```

### JavaScript
```javascript
document.getElementById('kategoriForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const kategoriId = 'e595f92e-335a-4529-8056-1c483322cabc';
  const formData = new FormData();

  // ✅ PENTING: Tambahkan _method
  formData.append('_method', 'PUT');

  // ✅ Ambil values
  const nama = document.querySelector('#nama').value;
  const deskripsi = document.querySelector('#deskripsi').value;
  const fileInput = document.querySelector('#foto');

  formData.append('nama', nama);
  formData.append('deskripsi', deskripsi);

  // ✅ Cek file dulu
  if (fileInput.files && fileInput.files[0]) {
    console.log('File yang dipilih:', fileInput.files[0].name);
    formData.append('url_foto', fileInput.files[0]);
  } else {
    console.log('Tidak ada file yang dipilih - update text saja');
  }

  try {
    // Debug: Lihat apa yang akan dikirim
    console.log('Uploading...');
    for (let pair of formData.entries()) {
      console.log(pair[0] + ': ' + 
        (pair[1] instanceof File ? pair[1].name : pair[1]));
    }

    const response = await fetch(
      `http://localhost:8000/kategori/${kategoriId}`,
      {
        method: 'POST',  // ← POST, bukan PUT!
        body: formData
        // ⚠️ JANGAN set Content-Type!
      }
    );

    const result = await response.json();

    if (result.status) {
      console.log('✅ Upload berhasil!', result.data);
      document.getElementById('message').innerHTML = 
        `<p style="color: green;">✅ ${result.message}</p>`;
      
      // Reset form
      document.getElementById('kategoriForm').reset();
      
      // Tampilkan foto baru
      if (result.data.url_foto) {
        console.log('Foto baru:', result.data.url_foto);
      }
    } else {
      console.error('❌ Upload gagal!', result.message);
      document.getElementById('message').innerHTML = 
        `<p style="color: red;">❌ ${result.message}</p>`;
    }
  } catch (error) {
    console.error('❌ Error:', error);
    document.getElementById('message').innerHTML = 
      `<p style="color: red;">❌ Error: ${error.message}</p>`;
  }
});
```

### Console Output (Expected)
```
Uploading...
_method: PUT
nama: Seascape
deskripsi: Deskripsi panjang...
url_foto: test-image.jpg

✅ Upload berhasil! 
{
  id: "e595f92e-335a-4529-8056-1c483322cabc",
  nama: "Seascape",
  deskripsi: "Deskripsi panjang...",
  url_foto: "/uploads/kategori/67635761f1e2877b08ed3b9aa916851f.jpg"
}
Foto baru: /uploads/kategori/67635761f1e2877b08ed3b9aa916851f.jpg
```

---

## 📋 Validation Rules

**File Upload Constraints:**
- Max size: 10MB
- Allowed types: JPG, JPEG, PNG
- Recommended size: < 5MB

**Frontend Validation:**
```javascript
function validateFile(file) {
  if (!file) return { valid: false, error: 'No file selected' };

  // Cek ukuran
  const maxSize = 10 * 1024 * 1024; // 10MB
  if (file.size > maxSize) {
    return { 
      valid: false, 
      error: `File terlalu besar. Max: 10MB, Got: ${(file.size / 1024 / 1024).toFixed(2)}MB` 
    };
  }

  // Cek tipe
  const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
  if (!allowedTypes.includes(file.type)) {
    return { 
      valid: false, 
      error: `Format tidak didukung. Gunakan: JPG, JPEG, PNG` 
    };
  }

  return { valid: true };
}

// Gunakan:
const fileInput = document.querySelector('#foto');
if (fileInput.files[0]) {
  const validation = validateFile(fileInput.files[0]);
  if (!validation.valid) {
    alert(validation.error);
    return;
  }
}
```

---

## 🧪 Test Steps

1. **Buka developer tools (F12)**
2. **Buka tab Console**
3. **Pilih file foto di form**
4. **Click tombol submit/update**
5. **Lihat di console:**
   - Ada log "Uploading..."?
   - Ada log untuk setiap field FormData?
   - Ada error?
6. **Lihat di Network tab:**
   - Ada request POST?
   - Status 200 OK?
   - Response ada `url_foto`?
7. **Verifikasi di browser:**
   - Foto berubah di UI?
   - Page berhasil refresh?

---

## 🚀 Debug Endpoint

Test upload langsung ke backend debug endpoint:

```bash
# Terminal/Command Prompt
curl -X POST http://localhost:8000/debug/upload/test-id \
  -F "_method=PUT" \
  -F "nama=Seascape" \
  -F "deskripsi=Test Description" \
  -F "url_foto=@C:/path/to/image.jpg"
```

Response akan menunjukkan:
```json
{
  "timestamp": "2026-01-13 02:54:00",
  "request_id": "test-id",
  "method": "POST",
  "content_type": "multipart/form-data; boundary=...",
  "parsed_body": {
    "_method": "PUT",
    "nama": "Seascape",
    "deskripsi": "Test Description"
  },
  "uploaded_files": {
    "url_foto": {
      "client_filename": "image.jpg",
      "client_media_type": "image/jpeg",
      "size": 641,
      "error": 0,
      "error_message": "OK"
    }
  }
}
```

Jika ada masalah, response akan menunjukkan error details di sini.

---

## 📞 Jika Masih Error

Kirim ke backend team:
1. **Screenshot dari Console** (error message)
2. **Screenshot dari Network tab** (request/response)
3. **Kode JavaScript** yang Anda gunakan
4. **Error message lengkap** dari browser

Backend sudah 100% siap, jadi dengan info ini backend team bisa langsung tahu masalahnya di frontend.
