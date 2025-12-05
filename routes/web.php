<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InventoryItemController;

Route::get('/', function () {
    return redirect()->route('inventory.index');
});

// Kategori Routes
Route::resource('categories', CategoryController::class);

// Inventory Routes
Route::resource('inventory', InventoryItemController::class);

// Sesuaikan nama param agar SAMA dengan model binding
Route::post('inventory/{inventory}/adjust-stock', [InventoryItemController::class, 'updateStock'])
    ->name('inventory.update-stock');

Route::get('inventory/{inventory}/adjust-stock', [InventoryItemController::class, 'adjustStock'])
    ->name('inventory.adjust-stock');
