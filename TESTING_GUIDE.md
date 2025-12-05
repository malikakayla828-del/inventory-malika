# 🧪 Testing Guide - Sistem Inventory

## Panduan Lengkap Testing Manual

Ikuti langkah-langkah di bawah untuk test semua fitur sistem inventory.

---

## ✅ Pre-Testing Setup

### 1. Database Preparation
```bash
# Fresh install
php artisan migrate:fresh --seed

# Atau jika belum ada seeder
php artisan migrate
```

### 2. Start Server
```bash
php artisan serve
```

### 3. Access Application
Buka browser ke: `http://127.0.0.1:8000`

---

## 🧪 Test Scenarios

### SECTION 1: KATEGORI TESTING

#### Test 1.1: Tampilkan Daftar Kategori
- **Step**: Klik menu "Kategori" atau buka `/categories`
- **Expected**: 
  - ✅ Halaman menampilkan tabel kategori
  - ✅ Tabel menampilkan: Kode, Nama, Deskripsi, Jumlah Item
  - ✅ Tombol Edit dan Hapus tersedia
  - ✅ Tombol "Tambah Kategori Baru" terlihat
- **Pass/Fail**: ___

#### Test 1.2: Tambah Kategori Baru
- **Step 1**: Klik "Tambah Kategori Baru"
- **Expected**: Form dengan field Name, Code, Description muncul
- **Step 2**: Isi form:
  ```
  Name: Peralatan Rumah Tangga
  Code: PRT001
  Description: Kategori untuk peralatan rumah tangga
  ```
- **Step 3**: Klik "Simpan"
- **Expected**:
  - ✅ Redirect ke halaman daftar kategori
  - ✅ Muncul notifikasi "Kategori berhasil ditambahkan"
  - ✅ Kategori baru muncul di tabel
- **Pass/Fail**: ___

#### Test 1.3: Validasi Duplikat Kategori
- **Step 1**: Buka form tambah kategori
- **Step 2**: Isi dengan nama/code yang sudah ada
- **Step 3**: Klik "Simpan"
- **Expected**:
  - ✅ Muncul error "Name sudah ada" atau "Code sudah ada"
  - ✅ Form tidak hilang, data ditampilkan kembali
- **Pass/Fail**: ___

#### Test 1.4: Edit Kategori
- **Step 1**: Klik tombol Edit pada kategori
- **Expected**: Form pre-filled dengan data kategori
- **Step 2**: Ubah nama menjadi "Peralatan Dapur"
- **Step 3**: Klik "Simpan Perubahan"
- **Expected**:
  - ✅ Redirect ke daftar kategori
  - ✅ Notifikasi "Kategori berhasil diperbarui"
  - ✅ Perubahan terlihat di tabel
- **Pass/Fail**: ___

#### Test 1.5: Hapus Kategori
- **Step 1**: Klik tombol Hapus pada kategori
- **Expected**: Dialog konfirmasi muncul
- **Step 2**: Klik OK
- **Expected**:
  - ✅ Kategori terhapus dari tabel
  - ✅ Notifikasi "Kategori berhasil dihapus"
- **Pass/Fail**: ___

---

### SECTION 2: INVENTORY ITEMS TESTING

#### Test 2.1: Tampilkan Daftar Inventory
- **Step**: Buka `/inventory` atau klik "Dashboard"
- **Expected**:
  - ✅ Tabel inventory menampilkan items
  - ✅ Kolom: SKU, Nama Item, Kategori, Stok, Harga Beli, Harga Jual, Status
  - ✅ Item dengan stok rendah di-highlight kuning
  - ✅ Alert di atas tabel jika ada stok menipis
  - ✅ Pagination visible jika > 10 items
- **Pass/Fail**: ___

#### Test 2.2: Tambah Item Inventory
- **Step 1**: Klik "Tambah Item Baru"
- **Expected**: Form lengkap muncul dengan fields:
  - Nama Item, SKU, Deskripsi, Kategori, Status
  - Stok, Stok Minimum, Supplier
  - Harga Beli, Harga Jual, Tanggal Kadaluarsa

- **Step 2**: Isi form dengan data:
  ```
  Nama: Blender Philips
  SKU: BLN-PHI-001
  Kategori: Elektronik
  Quantity: 15
  Min Stock: 5
  Purchase Price: 300000
  Selling Price: 500000
  Supplier: PT Elektronik Jaya
  Status: active
  ```
- **Step 3**: Klik "Simpan"
- **Expected**:
  - ✅ Redirect ke inventory list
  - ✅ Notifikasi "Item inventory berhasil ditambahkan"
  - ✅ Item baru terlihat di tabel
- **Pass/Fail**: ___

#### Test 2.3: Validasi Input Item
- **Step 1**: Buka form tambah item
- **Step 2**: Isi hanya field Nama, skip required fields lainnya
- **Step 3**: Klik "Simpan"
- **Expected**:
  - ✅ Error messages muncul untuk field required yang kosong
  - ✅ Form tidak submit
- **Pass/Fail**: ___

#### Test 2.4: Validasi Unik SKU
- **Step 1**: Coba tambah item dengan SKU yang sudah ada
- **Step 2**: Klik "Simpan"
- **Expected**:
  - ✅ Error "SKU sudah ada"
  - ✅ Form tetap terbuka
- **Pass/Fail**: ___

#### Test 2.5: Lihat Detail Item
- **Step 1**: Klik icon 👁️ pada item di tabel
- **Expected**:
  - ✅ Halaman detail menampilkan:
    - Info dasar (SKU, Nama, Status, Kategori)
    - Info stok (stok saat ini, minimum, alert jika rendah)
    - Info harga (beli, jual, margin %)
    - Tanggal dibuat/diupdate
  - ✅ Tombol Edit, Adjust Stock, Hapus
- **Pass/Fail**: ___

#### Test 2.6: Edit Item Inventory
- **Step 1**: Dari tabel, klik icon ✎ pada item
- **Expected**: Form pre-filled dengan data item
- **Step 2**: Ubah Harga Jual menjadi 550000
- **Step 3**: Klik "Simpan Perubahan"
- **Expected**:
  - ✅ Redirect ke inventory list
  - ✅ Notifikasi "Item inventory berhasil diperbarui"
  - ✅ Harga baru terlihat di tabel
- **Pass/Fail**: ___

#### Test 2.7: Sesuaikan Stok
- **Step 1**: Klik icon 📊 pada item
- **Expected**: Form penyesuaian stok dengan:
  - Stok saat ini ditampilkan
  - Input field untuk perubahan
  - Tombol ➖ dan ➕ untuk adjust
  - Preview stok baru

- **Step 2**: Masukkan "-3" di input
- **Expected**:
  - ✅ Real-time preview: "Stok Baru: [nilai sekarang - 3]"
  - ✅ Perubahan ditampilkan sebagai "-3"

- **Step 3**: Klik "Terapkan Perubahan"
- **Expected**:
  - ✅ Redirect ke inventory list
  - ✅ Notifikasi "Stok berhasil diperbarui"
  - ✅ Stok item berkurang 3

- **Pass/Fail**: ___

#### Test 2.8: Validasi Stok Negatif
- **Step 1**: Buka form adjust stock item
- **Step 2**: Masukkan nilai negatif yang membuat stok jadi < 0
- **Step 3**: Klik "Terapkan Perubahan"
- **Expected**:
  - ✅ Error message "Stok tidak boleh negatif"
  - ✅ Stok tidak diubah
- **Pass/Fail**: ___

#### Test 2.9: Hapus Item
- **Step 1**: Di tabel, klik icon 🗑️ pada item
- **Expected**: Dialog konfirmasi "Yakin?"
- **Step 2**: Klik OK
- **Expected**:
  - ✅ Item dihapus dari tabel
  - ✅ Notifikasi "Item inventory berhasil dihapus"
- **Pass/Fail**: ___

---

### SECTION 3: PAGINATION TESTING

#### Test 3.1: Pagination Items
- **Step 1**: Jika ada > 10 items, cek pagination di bawah tabel
- **Expected**:
  - ✅ Pagination controls terlihat
  - ✅ Link ke halaman berikutnya
  - ✅ Current page highlighted

- **Step 2**: Klik halaman "2"
- **Expected**:
  - ✅ Tabel menampilkan items halaman 2
  - ✅ Pagination update (page 2 highlighted)

- **Pass/Fail**: ___

---

### SECTION 4: ALERT TESTING

#### Test 4.1: Low Stock Alert
- **Step 1**: Edit item sehingga quantity <= minimum_stock
- **Step 2**: Buka halaman inventory
- **Expected**:
  - ✅ Alert muncul: "Ada X item yang stoknya menipis!"
  - ✅ Item tersebut di-highlight kuning di tabel
  - ✅ Di detail item muncul warning ⚠️
- **Pass/Fail**: ___

---

### SECTION 5: UI/UX TESTING

#### Test 5.1: Responsive Design
- **Step 1**: Buka aplikasi di desktop (1920x1080)
- **Expected**: Layout normal, semua visible
- **Step 2**: Resize ke mobile (375x667)
- **Expected**:
  - ✅ Layout tetap readable
  - ✅ Tabel scrollable
  - ✅ Buttons tetap clickable
- **Pass/Fail**: ___

#### Test 5.2: Navigation
- **Step 1**: Cek navbar di top
- **Expected**:
  - ✅ Brand/logo visible
  - ✅ Menu links: Dashboard, Inventory, Kategori

- **Step 2**: Cek sidebar
- **Expected**:
  - ✅ Quick links visible
  - ✅ Current page highlighted
- **Pass/Fail**: ___

#### Test 5.3: Error Display
- **Step 1**: Submit form kosong
- **Expected**:
  - ✅ Error messages muncul di atas/di field
  - ✅ Invalid fields di-highlight merah
- **Pass/Fail**: ___

#### Test 5.4: Success Notification
- **Step 1**: Setiap kali berhasil create/update/delete
- **Expected**:
  - ✅ Notifikasi hijau muncul
  - ✅ Auto-dismiss setelah 5 detik
  - ✅ Bisa di-close manual dengan tombol X
- **Pass/Fail**: ___

---

### SECTION 6: EDGE CASES

#### Test 6.1: Delete Category dengan Items
- **Step 1**: Buat kategori baru
- **Step 2**: Tambah item dengan kategori tersebut
- **Step 3**: Hapus kategori
- **Expected**:
  - ✅ Kategori dihapus (cascade)
  - ✅ Item juga ikut terhapus (atau cascade delete)
- **Pass/Fail**: ___

#### Test 6.2: Long Text Input
- **Step 1**: Isi field dengan text panjang (> 255 chars)
- **Step 2**: Simpan
- **Expected**:
  - ✅ Text tersimpan dengan benar
  - ✅ Tidak ada truncation di display
- **Pass/Fail**: ___

#### Test 6.3: Special Characters
- **Step 1**: Isi nama item dengan karakter spesial: "Pisau Cutter S&M - Rp 50%"
- **Step 2**: Simpan
- **Expected**:
  - ✅ Tersimpan dan ditampilkan benar
  - ✅ Tidak ada SQL injection
- **Pass/Fail**: ___

---

## 📊 Test Summary

| Section | Test Cases | Pass | Fail | Notes |
|---------|-----------|------|------|-------|
| Kategori | 1.1-1.5 | ___ | ___ | |
| Inventory | 2.1-2.9 | ___ | ___ | |
| Pagination | 3.1 | ___ | ___ | |
| Alerts | 4.1 | ___ | ___ | |
| UI/UX | 5.1-5.4 | ___ | ___ | |
| Edge Cases | 6.1-6.3 | ___ | ___ | |
| **TOTAL** | **20** | **___** | **___** | |

---

## 🐛 Bug Report Template

Jika menemukan bug, gunakan format ini:

```
Title: [Deskripsi singkat bug]

Severity: [Critical/High/Medium/Low]

Steps to Reproduce:
1. ...
2. ...
3. ...

Expected Result:
...

Actual Result:
...

Browser/Device: [Chrome, Firefox, Safari, Mobile, dll]
```

---

## ✅ Sign Off

Testing dilakukan oleh: ________________
Tanggal: ________________
Status: [ ] Passed [ ] Failed

Catatan:
_________________________________________________________________

---

**Dokumentasi Testing dibuat untuk memastikan kualitas Sistem Inventory**
