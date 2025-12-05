# 📍 QUICK REFERENCE - Sistem Inventory Laravel 12

**Panduan Cepat untuk Developer**

---

## 🚀 QUICK START (5 Menit)

```bash
cd d:\inventory_malika
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
# Open: http://127.0.0.1:8000
```

---

## 📌 MENU UTAMA

| Menu | URL | Akses |
|------|-----|-------|
| Dashboard | `/inventory` | GET |
| Tambah Item | `/inventory/create` | GET/POST |
| Kategori | `/categories` | GET |
| Tambah Kategori | `/categories/create` | GET/POST |

---

## 🗂️ STRUKTUR FILE PENTING

```
app/Models/
├── Category.php ........................ Kategori model
└── InventoryItem.php ................... Inventory model

app/Http/Controllers/
├── CategoryController.php .............. Kategori CRUD
└── InventoryItemController.php ......... Inventory CRUD

routes/
└── web.php ............................. Semua routes

resources/views/
├── layout.blade.php .................... Master layout
├── categories/
│   ├── index.blade.php ................. List kategori
│   ├── create.blade.php ................ Tambah kategori
│   └── edit.blade.php .................. Edit kategori
└── inventory/
    ├── index.blade.php ................. List inventory
    ├── create.blade.php ................ Tambah item
    ├── edit.blade.php .................. Edit item
    ├── show.blade.php .................. Detail item
    └── adjust-stock.blade.php .......... Adjust stok

database/
├── migrations/
│   ├── create_categories_table.php
│   └── create_inventory_items_table.php
└── seeders/
    └── DatabaseSeeder.php .............. Sample data
```

---

## 💾 DATABASE TABLES

### `categories`
```sql
id, name (UNIQUE), code (UNIQUE), description, 
created_at, updated_at
```

### `inventory_items`
```sql
id, name, sku (UNIQUE), description, category_id (FK),
quantity, minimum_stock, purchase_price, selling_price,
supplier, expiry_date, status, created_at, updated_at
```

---

## 🔗 ROUTES REFERENCE

```
GET    /                                    Redirect to /inventory
GET    /categories                          List categories
GET    /categories/create                   Create category form
POST   /categories                          Store category
GET    /categories/{id}/edit                Edit category form
PUT    /categories/{id}                     Update category
DELETE /categories/{id}                     Delete category

GET    /inventory                           List inventory
GET    /inventory/create                    Create item form
POST   /inventory                           Store item
GET    /inventory/{id}                      Show item detail
GET    /inventory/{id}/edit                 Edit item form
PUT    /inventory/{id}                      Update item
DELETE /inventory/{id}                      Delete item
GET    /inventory/{id}/adjust-stock         Adjust stock form
POST   /inventory/{id}/adjust-stock         Update stock
```

---

## 📋 MODELS & RELATIONSHIPS

### Category Model
```php
protected $fillable = ['name', 'description', 'code'];

public function inventoryItems()
{
    return $this->hasMany(InventoryItem::class);
}
```

### InventoryItem Model
```php
protected $fillable = [
    'name', 'sku', 'description', 'category_id',
    'quantity', 'minimum_stock', 'purchase_price',
    'selling_price', 'supplier', 'expiry_date', 'status'
];

public function category()
{
    return $this->belongsTo(Category::class);
}

public function isLowStock()
{
    return $this->quantity <= $this->minimum_stock;
}
```

---

## ✅ VALIDATION RULES

### Category
```php
'name'        => 'required|unique:categories',
'code'        => 'required|unique:categories',
'description' => 'nullable|string'
```

### InventoryItem
```php
'name'              => 'required|string',
'sku'               => 'required|unique:inventory_items',
'description'       => 'nullable|string',
'category_id'       => 'required|exists:categories,id',
'quantity'          => 'required|integer|min:0',
'minimum_stock'     => 'required|integer|min:0',
'purchase_price'    => 'required|numeric|min:0',
'selling_price'     => 'required|numeric|min:0',
'supplier'          => 'nullable|string',
'expiry_date'       => 'nullable|date',
'status'            => 'required|in:active,inactive,discontinued'
```

---

## 🎨 KEY FEATURES

**✅ Categories**
- CRUD lengkap
- Unik validation
- Item counting

**✅ Inventory**
- CRUD lengkap
- Detail view
- Stock adjustment
- Price tracking
- Status monitoring

**✅ Monitoring**
- Low stock alerts
- Real-time dashboard
- Item statistics
- Pagination

**✅ UI/UX**
- Responsive Bootstrap 5
- Mobile-friendly
- Interactive forms
- Clear notifications

---

## 🔐 SECURITY FEATURES

```
✅ CSRF Protection (@csrf in forms)
✅ SQL Injection Prevention (Eloquent ORM)
✅ Input Validation (Server-side)
✅ XSS Prevention (Blade escaping)
✅ Foreign Key Constraints
✅ Unique Constraints
```

---

## 📊 KEY METHODS

### CategoryController
```php
index()        → List with pagination
create()       → Show create form
store()        → Save new category
edit()         → Show edit form
update()       → Update category
destroy()      → Delete category
```

### InventoryItemController
```php
index()        → List with low stock alert
create()       → Show create form
store()        → Save new item
show()         → Show detail view
edit()         → Show edit form
update()       → Update item
destroy()      → Delete item
adjustStock()  → Show stock adjust form
updateStock()  → Update stock level
```

---

## 🐛 COMMON ERRORS & FIXES

| Error | Solution |
|-------|----------|
| `autoload.php` not found | `composer install` |
| `SQLSTATE error` | `php artisan migrate` |
| View not found | `php artisan cache:clear` |
| Column not found | Check migrations ran |
| 404 on route | Check routes in `web.php` |

---

## 📝 ARTISAN COMMANDS

```bash
# Development
php artisan serve                    # Start server
php artisan tinker                   # Interactive shell

# Database
php artisan migrate                  # Run migrations
php artisan migrate:fresh            # Fresh migration
php artisan migrate:fresh --seed     # Fresh + seed
php artisan db:seed                  # Run seeders

# Cache
php artisan cache:clear              # Clear cache
php artisan view:clear               # Clear compiled views

# Others
php artisan key:generate             # Generate APP_KEY
php artisan route:list               # List all routes
php artisan make:model ModelName     # Create model
php artisan make:controller CtrlName # Create controller
```

---

## 🔍 QUICK DEBUG TIPS

### Enable Debug Mode
```env
# .env file
APP_DEBUG=true
```

### Check Routes
```bash
php artisan route:list
# or in browser: /route:list (needs web middleware)
```

### Database Query Logging
```php
// In controller
DB::enableQueryLog();
// ... your code
dd(DB::getQueryLog());
```

### Check Model Relationships
```bash
php artisan tinker
>>> $cat = Category::first();
>>> $cat->inventoryItems;
```

---

## 📚 DOCUMENTATION FILES

| File | Purpose |
|------|---------|
| `SETUP_GUIDE.md` | Quick installation guide |
| `DOKUMENTASI.md` | Complete documentation |
| `ERD.md` | Database design & flow |
| `TESTING_GUIDE.md` | QA test procedures |
| `PROJECT_SUMMARY.md` | Project overview |
| `COMPLETION_CHECKLIST.md` | Verification checklist |

---

## 🎯 WORKFLOW EXAMPLES

### Create New Category
```
GET /categories/create → Fill form → POST /categories → View list
```

### Add Item to Inventory
```
GET /inventory/create → Select category → Fill form → POST /inventory
```

### Adjust Stock
```
GET /inventory/{id}/adjust-stock → Enter quantity change 
→ POST /inventory/{id}/adjust-stock → Updated quantity
```

### View Item Details
```
GET /inventory/{id} → See full details → Edit/Delete/Adjust
```

---

## 💡 TIPS & TRICKS

✨ **Use tinker for testing**
```bash
php artisan tinker
>>> Category::create(['name' => 'Test', 'code' => 'TST001'])
>>> InventoryItem::with('category')->first()
```

✨ **Quick DB check**
```bash
# Login to DB
mysql -u root -p inventory_db

# Quick query
SELECT * FROM categories;
```

✨ **Check logs**
```bash
# Follow logs
tail -f storage/logs/laravel.log
```

---

## 🚀 PERFORMANCE TIPS

- Use `with('category')` untuk eager load
- Implement pagination untuk data besar
- Add indexes pada frequently searched fields
- Cache kategori list jika jarang berubah

---

## 📞 GETTING HELP

1. **Check Documentation**: `DOKUMENTASI.md`
2. **Follow Testing Guide**: `TESTING_GUIDE.md`
3. **Review Code**: Check controller/model comments
4. **Debug**: Enable `APP_DEBUG=true` in `.env`

---

## ✍️ QUICK NOTES

- Database: MySQL/SQLite (konfigurable di .env)
- ORM: Eloquent (built-in Laravel)
- Frontend: Bootstrap 5 (CDN)
- Form Validation: Server-side (best practice)
- Timezone: UTC (dapat diubah di config)

---

**Created: December 5, 2025**
**Last Updated: Today**

📌 **Bookmark halaman ini untuk akses cepat!**
