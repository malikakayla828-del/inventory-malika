<?php

namespace App\Http\Controllers;

use App\Models\InventoryItem;
use App\Models\Category;
use Illuminate\Http\Request;

class InventoryItemController extends Controller
{
    public function index()
    {
        $items = InventoryItem::with('category')->paginate(10);
        $lowStockItems = InventoryItem::whereColumn('quantity', '<=', 'minimum_stock')->count();
        return view('inventory.index', compact('items', 'lowStockItems'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('inventory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'sku' => 'required|unique:inventory_items',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string',
            'expiry_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,discontinued'
        ]);

        InventoryItem::create($validated);
        return redirect()->route('inventory.index')
            ->with('success', 'Item inventory berhasil ditambahkan');
    }

    public function show(InventoryItem $inventory)
    {
        return view('inventory.show', compact('inventory'));
    }

    public function edit(InventoryItem $inventory)
    {
        $categories = Category::all();
        return view('inventory.edit', compact('inventory', 'categories'));
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'sku' => 'required|unique:inventory_items,sku,' . $inventory->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'supplier' => 'nullable|string',
            'expiry_date' => 'nullable|date',
            'status' => 'required|in:active,inactive,discontinued'
        ]);

        $inventory->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Item inventory berhasil diperbarui');
    }

    public function destroy(InventoryItem $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')
            ->with('success', 'Item inventory berhasil dihapus');
    }

    public function adjustStock(InventoryItem $inventory)
    {
        return view('inventory.adjust-stock', compact('inventory'));
    }

    public function updateStock(Request $request, InventoryItem $inventory)
    {
        $validated = $request->validate([
            'quantity_change' => 'required|integer',
            'note' => 'nullable|string'
        ]);

        $newQuantity = $inventory->quantity + $validated['quantity_change'];

        if ($newQuantity < 0) {
            return back()->with('error', 'Stok tidak boleh negatif');
        }

        $inventory->update(['quantity' => $newQuantity]);

        return redirect()->route('inventory.index')
            ->with('success', 'Stok berhasil diperbarui');
    }
}
