# 📐 Entity Relationship Diagram (ERD)

## Database Schema

```
┌─────────────────────────────────┐
│       CATEGORIES TABLE          │
├─────────────────────────────────┤
│ PK  id (INT)                    │
│ UQ  name (VARCHAR)              │
│ UQ  code (VARCHAR)              │
│     description (TEXT)          │
│     created_at (TIMESTAMP)      │
│     updated_at (TIMESTAMP)      │
└─────────────────────────────────┘
           │
           │ 1 (one-to-many)
           │
           │ FK: category_id
           │
┌─────────────────────────────────────────────────┐
│      INVENTORY_ITEMS TABLE                      │
├─────────────────────────────────────────────────┤
│ PK  id (INT)                                    │
│     name (VARCHAR)                              │
│ UQ  sku (VARCHAR)                               │
│     description (TEXT)                          │
│ FK  category_id (INT)                           │
│     quantity (INT)                              │
│     minimum_stock (INT)                         │
│     purchase_price (DECIMAL 10,2)               │
│     selling_price (DECIMAL 10,2)                │
│     supplier (VARCHAR)                          │
│     expiry_date (DATE)                          │
│     status (ENUM: active/inactive/discontinued) │
│     created_at (TIMESTAMP)                      │
│     updated_at (TIMESTAMP)                      │
└─────────────────────────────────────────────────┘
```

## Relationships

### Category ← → InventoryItem

```
One Category has Many InventoryItems
belongsTo(Category)   // InventoryItem model
hasMany(InventoryItem) // Category model
```

## Table Details

### CATEGORIES
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| id | INT | PRIMARY KEY | Unique ID |
| name | VARCHAR | UNIQUE, NOT NULL | Nama kategori |
| code | VARCHAR | UNIQUE, NOT NULL | Kode kategori (CAT001, etc) |
| description | TEXT | NULL | Deskripsi kategori |
| created_at | TIMESTAMP | AUTO | Waktu dibuat |
| updated_at | TIMESTAMP | AUTO | Waktu update terakhir |

### INVENTORY_ITEMS
| Column | Type | Constraint | Description |
|--------|------|-----------|-------------|
| id | INT | PRIMARY KEY | Unique ID |
| name | VARCHAR | NOT NULL | Nama produk |
| sku | VARCHAR | UNIQUE, NOT NULL | Stock Keeping Unit |
| description | TEXT | NULL | Detail produk |
| category_id | INT | FK→categories.id | Referensi kategori |
| quantity | INT | NOT NULL | Stok saat ini |
| minimum_stock | INT | NOT NULL | Stok minimum untuk alert |
| purchase_price | DECIMAL | NOT NULL | Harga pembelian |
| selling_price | DECIMAL | NOT NULL | Harga penjualan |
| supplier | VARCHAR | NULL | Nama supplier |
| expiry_date | DATE | NULL | Tanggal kadaluarsa |
| status | ENUM | NOT NULL | Status item (active/inactive/discontinued) |
| created_at | TIMESTAMP | AUTO | Waktu dibuat |
| updated_at | TIMESTAMP | AUTO | Waktu update terakhir |

---

## Data Flow Diagram

```
┌─────────────────────────────────────────────────────┐
│            USER INTERFACE (BLADE VIEWS)             │
├─────────────────────────────────────────────────────┤
│                                                     │
│  • Categories Index/Create/Edit                    │
│  • Inventory Index/Create/Edit/Show/Adjust-Stock  │
│  • Dashboard dengan Alerts                         │
│                                                     │
└────────────────────┬────────────────────────────────┘
                     │ HTTP Request
                     │
┌────────────────────▼────────────────────────────────┐
│           CONTROLLERS (Route Handler)               │
├─────────────────────────────────────────────────────┤
│                                                     │
│  • CategoryController (CRUD)                       │
│  • InventoryItemController (CRUD + Adjust Stock)   │
│                                                     │
│  Validasi Input → Process → Return Response        │
│                                                     │
└────────────────────┬────────────────────────────────┘
                     │ Query Builder / Eloquent ORM
                     │
┌────────────────────▼────────────────────────────────┐
│           MODELS (Business Logic)                   │
├─────────────────────────────────────────────────────┤
│                                                     │
│  • Category Model                                  │
│    - hasMany(InventoryItem)                        │
│    - Fillable: name, code, description            │
│                                                    │
│  • InventoryItem Model                             │
│    - belongsTo(Category)                           │
│    - isLowStock() method                           │
│    - Fillable: name, sku, quantity, etc           │
│                                                     │
└────────────────────┬────────────────────────────────┘
                     │ SQL Queries
                     │
┌────────────────────▼────────────────────────────────┐
│         DATABASE (MySQL/SQLite)                     │
├─────────────────────────────────────────────────────┤
│                                                     │
│  ┌──────────────┐          ┌──────────────────┐   │
│  │ CATEGORIES   │◀────────▶│ INVENTORY_ITEMS  │   │
│  │              │ FK/PK    │                  │   │
│  └──────────────┘          └──────────────────┘   │
│                                                     │
└─────────────────────────────────────────────────────┘
```

---

## API Endpoint Mapping

```
CATEGORIES
├── GET    /categories              → index()
├── GET    /categories/create       → create() + form
├── POST   /categories              → store()
├── GET    /categories/{id}/edit    → edit() + form
├── PUT    /categories/{id}         → update()
└── DELETE /categories/{id}         → destroy()

INVENTORY_ITEMS
├── GET    /inventory               → index()
├── GET    /inventory/create        → create() + form
├── POST   /inventory               → store()
├── GET    /inventory/{id}          → show()
├── GET    /inventory/{id}/edit     → edit() + form
├── PUT    /inventory/{id}          → update()
├── DELETE /inventory/{id}          → destroy()
├── GET    /inventory/{id}/adjust-stock       → adjustStock() + form
└── POST   /inventory/{id}/adjust-stock       → updateStock()

ROOT
└── GET    /                        → redirect('inventory.index')
```

---

## Example Data Flow: Create Inventory Item

```
1. User clicks "Tambah Item" button
   ↓
2. Browser sends: GET /inventory/create
   ↓
3. InventoryItemController::create()
   - Fetch all categories
   - Return view with categories
   ↓
4. User fills form and submits
   ↓
5. Browser sends: POST /inventory with form data
   ↓
6. InventoryItemController::store()
   - Validate input (CategoryController::validate)
   - Call InventoryItem::create($validated)
   ↓
7. Model creates new record in database
   ↓
8. Redirect to inventory.index with success message
   ↓
9. New item appears in inventory list
```

---

## Data Validation Rules

### Categories
```
name      : required | unique:categories | string
code      : required | unique:categories | string
description : nullable | string
```

### Inventory Items
```
name              : required | string
sku               : required | unique:inventory_items | string
description       : nullable | string
category_id       : required | exists:categories,id
quantity          : required | integer | min:0
minimum_stock     : required | integer | min:0
purchase_price    : required | numeric | min:0
selling_price     : required | numeric | min:0
supplier          : nullable | string
expiry_date       : nullable | date
status            : required | in:active,inactive,discontinued
```

---

## Features per Table

### CATEGORIES
- ✅ Full CRUD operations
- ✅ Unique validation on name & code
- ✅ Count inventory items per category
- ✅ Cascade delete with inventory items

### INVENTORY_ITEMS
- ✅ Full CRUD operations
- ✅ Unique SKU constraint
- ✅ Low stock detection
- ✅ Foreign key relationship
- ✅ Stock adjustment capability
- ✅ Price margin calculation
- ✅ Status tracking (active/inactive/discontinued)
- ✅ Expiry date tracking
- ✅ Supplier information

---

**Diagram dibuat untuk mendokumentasikan struktur Sistem Inventory**
