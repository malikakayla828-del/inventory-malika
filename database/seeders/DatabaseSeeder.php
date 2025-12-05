<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat kategori
        $elektronik = Category::create([
            'name' => 'Elektronik',
            'code' => 'ELK001',
            'description' => 'Kategori untuk produk elektronik'
        ]);

        $makanan = Category::create([
            'name' => 'Makanan & Minuman',
            'code' => 'MKN001',
            'description' => 'Kategori untuk produk makanan dan minuman'
        ]);

        $pakaian = Category::create([
            'name' => 'Pakaian',
            'code' => 'PKN001',
            'description' => 'Kategori untuk produk pakaian'
        ]);

        // Buat inventory items
        InventoryItem::create([
            'name' => 'Smartphone Samsung A12',
            'sku' => 'SAM-A12-001',
            'description' => 'Smartphone dengan layar 6.5 inch',
            'category_id' => $elektronik->id,
            'quantity' => 25,
            'minimum_stock' => 5,
            'purchase_price' => 1500000,
            'selling_price' => 2000000,
            'supplier' => 'PT Elektronik Jaya',
            'status' => 'active'
        ]);

        InventoryItem::create([
            'name' => 'Laptop Lenovo ThinkPad',
            'sku' => 'LNV-TP-001',
            'description' => 'Laptop bisnis dengan prosesor Intel i5',
            'category_id' => $elektronik->id,
            'quantity' => 3,
            'minimum_stock' => 5,
            'purchase_price' => 6000000,
            'selling_price' => 7500000,
            'supplier' => 'PT Lenovo Indonesia',
            'status' => 'active'
        ]);

        InventoryItem::create([
            'name' => 'Kopi Arabika Premium',
            'sku' => 'KPI-ARB-001',
            'description' => 'Biji kopi arabika pilihan dari Sumatera',
            'category_id' => $makanan->id,
            'quantity' => 150,
            'minimum_stock' => 20,
            'purchase_price' => 50000,
            'selling_price' => 80000,
            'supplier' => 'Perkebunan Kopi Sumatera',
            'expiry_date' => now()->addMonths(12),
            'status' => 'active'
        ]);

        InventoryItem::create([
            'name' => 'Teh Hijau Organik',
            'sku' => 'TEH-ORG-001',
            'description' => 'Teh hijau organik dari pegunungan',
            'category_id' => $makanan->id,
            'quantity' => 8,
            'minimum_stock' => 10,
            'purchase_price' => 25000,
            'selling_price' => 40000,
            'supplier' => 'Perkebunan Teh Organik',
            'expiry_date' => now()->addMonths(8),
            'status' => 'active'
        ]);

        InventoryItem::create([
            'name' => 'Kaos Katun Putih',
            'sku' => 'KS-PUT-001',
            'description' => 'Kaos katun 100% polos putih',
            'category_id' => $pakaian->id,
            'quantity' => 200,
            'minimum_stock' => 30,
            'purchase_price' => 35000,
            'selling_price' => 75000,
            'supplier' => 'PT Garmen Tekstil',
            'status' => 'active'
        ]);

        InventoryItem::create([
            'name' => 'Celana Jeans Biru',
            'sku' => 'CL-BIR-001',
            'description' => 'Celana jeans biru standar',
            'category_id' => $pakaian->id,
            'quantity' => 0,
            'minimum_stock' => 20,
            'purchase_price' => 120000,
            'selling_price' => 250000,
            'supplier' => 'PT Garmen Tekstil',
            'status' => 'active'
        ]);
    }
}
