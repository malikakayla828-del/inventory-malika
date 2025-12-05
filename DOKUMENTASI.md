# 📦 DOKUMENTASI SISTEM INVENTORY LARAVEL 12

## 📋 Daftar Isi
1. [Fitur Utama](#fitur-utama)
2. [Struktur Database](#struktur-database)
3. [Cara Menjalankan](#cara-menjalankan)
4. [Fitur-Fitur Lengkap](#fitur-fitur-lengkap)
5. [API Routes](#api-routes)

---

## ✨ Fitur Utama

### 1. **Manajemen Kategori**
   - ✅ Tambah kategori produk baru
   - ✅ Edit kategori yang ada
   - ✅ Hapus kategori
   - ✅ Lihat jumlah item per kategori

### 2. **Manajemen Inventory Item**
   - ✅ Tambah item inventory dengan detail lengkap
   - ✅ Edit informasi item
   - ✅ Hapus item dari inventory
   - ✅ Lihat detail item individual
   - ✅ Penyesuaian stok real-time

### 3. **Monitoring Stok**
   - ✅ Alert otomatis untuk stok yang menipis
   - ✅ Tracking stok minimum
   - ✅ Visualisasi item dengan stok rendah
   - ✅ Perhitungan margin keuntungan otomatis

### 4. **Dashboard**
   - ✅ Daftar semua item inventory
   - ✅ Status stok real-time
   - ✅ Informasi kategori
   - ✅ Pagination untuk data besar

---

## 🗂️ Struktur Database

### Tabel: `categories`
```sql
- id: Primary Key
- name: Nama kategori (unique)
- code: Kode kategori (unique)
- description: Deskripsi kategori
- created_at
- updated_at
```

### Tabel: `inventory_items`
```sql
- id: Primary Key
- name: Nama item
- sku: Stock Keeping Unit (unique)
- description: Deskripsi item
- category_id: Foreign Key ke categories
- quantity: Jumlah stok saat ini
- minimum_stock: Stok minimum
- purchase_price: Harga pembelian
- selling_price: Harga penjualan
- supplier: Nama supplier
- expiry_date: Tanggal kadaluarsa (opsional)
- status: active/inactive/discontinued
- created_at
- updated_at
```

---

## 🚀 Cara Menjalankan

### Prerequisites
- PHP 8.2+
- MySQL/MariaDB
- Composer
- Laravel 12

### Langkah Instalasi

1. **Clone atau buka folder project**
```bash
cd d:\inventory_malika
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database di .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=
```

5. **Jalankan Migration**
```bash
php artisan migrate
```

6. **Jalankan Seeder (Opsional)**
```bash
php artisan db:seed
```

7. **Jalankan Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://127.0.0.1:8000`

---

## 🎯 Fitur-Fitur Lengkap

### A. Halaman Kategori

#### 1. Daftar Kategori (`/categories`)
- Menampilkan semua kategori dalam tabel
- Kolom: Kode, Nama, Deskripsi, Jumlah Item
- Tombol Edit dan Hapus
- Tombol Tambah Kategori Baru

#### 2. Tambah Kategori (`/categories/create`)
- Form input:
  - Nama Kategori (required, unique)
  - Kode Kategori (required, unique)
  - Deskripsi (optional)
- Validasi input
- Redirect ke daftar kategori setelah berhasil

#### 3. Edit Kategori (`/categories/{id}/edit`)
- Form pre-filled dengan data kategori
- Update nama, kode, dan deskripsi
- Validasi unikeness (kecuali untuk data sendiri)

#### 4. Hapus Kategori
- Konfirmasi sebelum menghapus
- Cascade delete inventory items

---

### B. Halaman Inventory Items

#### 1. Daftar Inventory (`/inventory`)
- Tabel dengan kolom: SKU, Nama, Kategori, Stok, Harga Beli, Harga Jual, Status
- **Alert Stok Menipis**: Menampilkan jumlah item dengan stok rendah
- **Highlight Baris**: Item dengan stok menipis di-highlight kuning
- **Pagination**: 10 item per halaman
- **Action Buttons**:
  - 👁️ Lihat Detail
  - ✎ Edit
  - 📊 Sesuaikan Stok
  - 🗑️ Hapus

#### 2. Tambah Inventory Item (`/inventory/create`)
Form lengkap dengan field:
- Nama Item (required)
- SKU (required, unique)
- Deskripsi (optional)
- Kategori (required, dropdown)
- Stok (required, integer ≥ 0)
- Stok Minimum (required)
- Harga Beli (required, numeric)
- Harga Jual (required, numeric)
- Supplier (optional)
- Tanggal Kadaluarsa (optional)
- Status (active/inactive/discontinued)

#### 3. Detail Inventory Item (`/inventory/{id}`)
Menampilkan informasi lengkap:
- **Info Dasar**: SKU, Nama, Status, Kategori, Supplier, Deskripsi
- **Info Stok**: Stok saat ini, stok minimum, alert jika menipis
- **Info Harga**: Harga beli, harga jual, margin keuntungan (%)
- **Tanggal**: Dibuat, diperbarui
- **Action Buttons**: Edit, Sesuaikan Stok, Hapus

#### 4. Edit Inventory Item (`/inventory/{id}/edit`)
- Form pre-filled dengan semua data item
- Update semua field kecuali SKU (unique check)
- Validasi lengkap

#### 5. Sesuaikan Stok (`/inventory/{id}/adjust-stock`)
**Fitur Spesial**:
- Input dengan tombol ➖ dan ➕ untuk adjust
- Real-time preview stok baru
- Validasi stok tidak boleh negatif
- Catatan perubahan (optional)
- Sidebar info yang update otomatis dengan JavaScript

#### 6. Hapus Inventory Item
- Konfirmasi sebelum menghapus
- Redirect ke daftar inventory

---

## 🛣️ API Routes

### Category Routes (RESTful)
```
GET    /categories              # Daftar kategori
GET    /categories/create       # Form tambah
POST   /categories              # Store kategori baru
GET    /categories/{id}/edit    # Form edit
PUT    /categories/{id}         # Update kategori
DELETE /categories/{id}         # Hapus kategori
```

### Inventory Routes (RESTful)
```
GET    /inventory               # Daftar inventory
GET    /inventory/create        # Form tambah item
POST   /inventory               # Store item baru
GET    /inventory/{id}          # Detail item
GET    /inventory/{id}/edit     # Form edit item
PUT    /inventory/{id}          # Update item
DELETE /inventory/{id}          # Hapus item
GET    /inventory/{id}/adjust-stock        # Form penyesuaian stok
POST   /inventory/{id}/adjust-stock        # Update stok
```

### Redirect Route
```
GET    /                        # Redirect ke /inventory
```

---

## 📁 Struktur File Penting

```
project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CategoryController.php
│   │       └── InventoryItemController.php
│   └── Models/
│       ├── Category.php
│       └── InventoryItem.php
├── database/
│   ├── migrations/
│   │   ├── 2025_12_05_000001_create_categories_table.php
│   │   └── 2025_12_05_000002_create_inventory_items_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layout.blade.php
│       ├── categories/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       └── inventory/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           ├── show.blade.php
│           └── adjust-stock.blade.php
└── routes/
    └── web.php
```

---

## 💡 Fitur Validasi

### Kategori
- ✅ Nama unik
- ✅ Kode unik
- ✅ Validasi update (kecuali data sendiri)

### Inventory Item
- ✅ SKU unik
- ✅ Category_id harus exist
- ✅ Quantity dan minimum_stock >= 0
- ✅ Purchase & selling price >= 0
- ✅ Status hanya: active, inactive, discontinued
- ✅ Tanggal kadaluarsa format date
- ✅ Validasi stok tidak boleh negatif saat adjust

---

## 🎨 UI/UX Features

### Layout
- 📌 Navigation Bar: Brand, Menu links
- 📍 Sidebar: Quick menu dengan link ke halaman utama
- 📊 Main Content Area: Responsive bootstrap 5

### Visual Indicators
- 🟢 Badge Status (Active, Inactive, Discontinued)
- 🟡 Highlight baris kuning untuk stok menipis
- 🔴 Alert merah untuk error
- 🔵 Info cards dengan styling berbeda per section

### Interactive Elements
- 📱 Mobile responsive dengan Bootstrap 5
- ⏱️ Real-time calculation di adjust-stock page
- 🔘 Confirm dialog sebelum hapus
- 📄 Pagination untuk data besar

---

## 📊 Contoh Data Seeder

Aplikasi include seeder dengan data contoh:
- **3 Kategori**: Elektronik, Makanan & Minuman, Pakaian
- **6 Item**: Smartphone, Laptop, Kopi, Teh, Kaos, Celana

Untuk menjalankan seeder:
```bash
php artisan db:seed
```

---

## 🔐 Keamanan

- ✅ CSRF Protection via @csrf token
- ✅ Input validation di controller
- ✅ SQL injection prevention dengan Eloquent ORM
- ✅ Foreign key constraints

---

## 📝 Notes

- Database menggunakan SQLite sebagai default (bisa diubah ke MySQL di .env)
- Semua field numeric mendukung decimal untuk harga
- Tanggal otomatis menggunakan Carbon untuk formatting
- Method `isLowStock()` di InventoryItem model untuk check stok minimum

---

## 🎓 Model Relationships

### Category Model
```php
hasMany(InventoryItem)  // Satu kategori banyak item
```

### InventoryItem Model
```php
belongsTo(Category)     // Banyak item ke satu kategori
isLowStock()            // Helper method check stok minimum
```

---

## 🐛 Troubleshooting

### Jika mendapat error "SQLSTATE error"
- Pastikan database sudah dibuat
- Jalankan: `php artisan migrate`

### Jika view tidak tampil
- Clear cache: `php artisan cache:clear`
- Compile view: `php artisan view:clear`

### Jika composer masih error
- Delete vendor folder dan composer.lock
- Jalankan: `composer install`

---

**Selamat menggunakan Sistem Inventory Laravel 12! 🎉**

Dibuat dengan ❤️ untuk Malika
