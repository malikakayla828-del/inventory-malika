# Sistem Inventory Laravel 12 - Setup Guide

## 🚀 Mulai Cepat

### 1. Setup Lingkungan
```bash
# Buka folder project
cd d:\inventory_malika

# Install dependencies
composer install

# Generate APP key
php artisan key:generate
```

### 2. Konfigurasi Database
Edit file `.env` dan sesuaikan:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_db
DB_USERNAME=root
DB_PASSWORD=password_anda
```

### 3. Jalankan Migrasi
```bash
php artisan migrate
```

### 4. (Optional) Seed Database
```bash
php artisan db:seed
```

### 5. Jalankan Server
```bash
php artisan serve
```

Server akan jalan di `http://127.0.0.1:8000`

---

## 📋 Menu Utama

| Menu | URL | Deskripsi |
|------|-----|-----------|
| Dashboard | `/inventory` | Daftar semua inventory items |
| Kategori | `/categories` | Manajemen kategori produk |
| Tambah Item | `/inventory/create` | Form tambah item baru |
| Tambah Kategori | `/categories/create` | Form tambah kategori |

---

## 🎯 Fitur Utama

✅ **CRUD Kategori** - Tambah, Edit, Hapus kategori
✅ **CRUD Inventory** - Kelola semua inventory item
✅ **Alert Stok** - Notifikasi stok yang menipis
✅ **Penyesuaian Stok** - Update stok real-time
✅ **Detail Item** - Lihat informasi lengkap produk
✅ **Pagination** - Navigasi data besar dengan mudah
✅ **Responsive Design** - Tampil baik di desktop dan mobile

---

## 📊 Struktur Database

### Categories Table
- id, name, code, description, timestamps

### Inventory Items Table
- id, name, sku, description, category_id, quantity, minimum_stock
- purchase_price, selling_price, supplier, expiry_date, status, timestamps

---

## 🔧 Commands Penting

```bash
# Migrasi fresh (hapus semua table dan buat ulang)
php artisan migrate:fresh

# Migrasi + seed
php artisan migrate:fresh --seed

# Clear cache
php artisan cache:clear

# Lihat routes
php artisan route:list
```

---

## 📝 File Penting

- `app/Models/Category.php` - Model kategori
- `app/Models/InventoryItem.php` - Model inventory
- `app/Http/Controllers/CategoryController.php` - Controller kategori
- `app/Http/Controllers/InventoryItemController.php` - Controller inventory
- `routes/web.php` - Konfigurasi routes
- `resources/views/` - Semua view files

---

## ✨ Tips

1. **Untuk Development**: Gunakan `php artisan tinker` untuk test query
2. **Database GUI**: Gunakan MySQL Workbench atau Adminer untuk manage DB
3. **Debugging**: Enable APP_DEBUG=true di .env untuk melihat error detail

---

**Untuk dokumentasi lengkap, buka file: `DOKUMENTASI.md`**
