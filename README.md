<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# 📦 Sistem Inventory Laravel 12

Aplikasi inventory management yang lengkap dan production-ready dibuat dengan Laravel 12.

## ✨ Fitur Utama

- 📂 **Manajemen Kategori** - CRUD lengkap untuk kategori produk
- 📋 **Manajemen Inventory** - CRUD lengkap untuk item inventory
- 🚨 **Alert Stok Menipis** - Notifikasi otomatis untuk stok rendah
- 📊 **Penyesuaian Stok** - Update stok real-time dengan preview
- 💰 **Tracking Harga** - Monitor harga beli & jual, hitung margin
- 📱 **Responsive Design** - Bootstrap 5 dengan mobile support
- ✅ **Validasi Lengkap** - Input validation & constraints
- 🔒 **Security** - CSRF, SQL injection prevention

## 🚀 Quick Start

```bash
cd d:\inventory_malika
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka: `http://127.0.0.1:8000`

## 📚 Dokumentasi

Dokumentasi lengkap tersedia dalam folder ini:

| File | Deskripsi |
|------|-----------|
| **INDEX.md** | 📍 **MULAI DARI SINI** - Navigasi dokumentasi |
| **SETUP_GUIDE.md** | Setup & instalasi cepat |
| **QUICK_REFERENCE.md** | Akses cepat info penting |
| **DOKUMENTASI.md** | Referensi lengkap fitur |
| **ERD.md** | Database design & structure |
| **TESTING_GUIDE.md** | QA testing procedures |
| **PROJECT_SUMMARY.md** | Project overview & status |
| **COMPLETION_CHECKLIST.md** | Verification checklist |

👉 **Baca `INDEX.md` untuk navigasi lengkap!**

## 📋 Persyaratan

- PHP 8.2+
- MySQL/MariaDB
- Composer
- Laravel 12

## 🎯 Fitur CRUD

### Kategori
- ✅ Create - Tambah kategori baru
- ✅ Read - Daftar kategori dengan pagination
- ✅ Update - Edit kategori
- ✅ Delete - Hapus kategori

### Inventory Items
- ✅ Create - Tambah item inventory
- ✅ Read - Daftar items dengan alerts
- ✅ Update - Edit item
- ✅ Delete - Hapus item
- ✅ Show - Detail item
- ✅ Adjust - Update stok

## 📊 Fitur Monitoring

- 🚨 Alert untuk stok menipis
- 📈 Tracking quantity vs minimum_stock
- 💵 Kalkulasi margin keuntungan otomatis
- 🏷️ Status tracking (active/inactive/discontinued)
- 📅 Tanggal kadaluarsa tracking

## 🔧 Teknologi

- **Framework**: Laravel 12
- **Database**: MySQL/SQLite
- **Frontend**: Bootstrap 5
- **ORM**: Eloquent
- **Validation**: Server-side

## 📁 Struktur Project

```
app/
├── Http/Controllers/
│   ├── CategoryController.php
│   └── InventoryItemController.php
└── Models/
    ├── Category.php
    └── InventoryItem.php

database/
├── migrations/
│   ├── create_categories_table.php
│   └── create_inventory_items_table.php
└── seeders/
    └── DatabaseSeeder.php

resources/views/
├── layout.blade.php
├── categories/
│   ├── index.blade.php
│   ├── create.blade.php
│   └── edit.blade.php
└── inventory/
    ├── index.blade.php
    ├── create.blade.php
    ├── edit.blade.php
    ├── show.blade.php
    └── adjust-stock.blade.php

routes/
└── web.php
```

## 🔐 Security

✅ CSRF Protection  
✅ Input Validation  
✅ SQL Injection Prevention  
✅ XSS Prevention  
✅ Foreign Key Constraints  
✅ Unique Constraints  

## 🧪 Testing

Lengkap dengan testing guide yang mencakup:
- 20+ test cases
- Pre-testing setup
- Edge case testing
- Bug report template

Lihat `TESTING_GUIDE.md` untuk detail.

## 📞 Command Penting

```bash
# Setup
php artisan migrate              # Run migrations
php artisan db:seed             # Seed database
php artisan serve               # Start server

# Development
php artisan tinker              # Interactive shell
php artisan route:list          # List all routes

# Cache
php artisan cache:clear         # Clear cache
php artisan view:clear          # Clear views
```

## 🎓 Skill yang Ditunjukkan

✅ Laravel MVC Architecture  
✅ Eloquent ORM & Relationships  
✅ Blade Templating  
✅ Form Validation  
✅ Database Design & Migrations  
✅ RESTful API Design  
✅ Bootstrap Responsive Design  
✅ JavaScript Interactivity  

## 📝 Status

✅ **Project Status**: COMPLETE & READY TO USE

- ✅ All features implemented
- ✅ All documentation created
- ✅ Ready for testing
- ✅ Production-ready code quality
- ✅ Comprehensive testing guide

## 🤝 Support

Untuk bantuan:
1. Baca dokumentasi di folder ini
2. Cek `QUICK_REFERENCE.md` untuk akses cepat
3. Ikuti `TESTING_GUIDE.md` untuk verifikasi
4. Review `DOKUMENTASI.md` untuk detail lengkap

## 📧 Info Tambahan

- **Created**: December 5, 2025
- **Version**: 1.0
- **Status**: ✅ Complete
- **Documentation Pages**: 8
- **Test Cases**: 20+

---

**Dibuat dengan ❤️ untuk Malika**

👉 **Mulai dari sini**: Buka `INDEX.md` atau `SETUP_GUIDE.md`

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
