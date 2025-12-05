@extends('layout')

@section('title', 'Daftar Inventory')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>📋 Daftar Inventory Items</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('inventory.create') }}" class="btn btn-primary">➕ Tambah Item Baru</a>
    </div>
</div>

@if($lowStockItems > 0)
    <div class="alert alert-warning">
        ⚠️ Ada <strong>{{ $lowStockItems }}</strong> item yang stoknya menipis!
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>SKU</th>
                    <th>Nama Item</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="@if($item->isLowStock()) low-stock @endif">
                        <td><strong>{{ $item->sku }}</strong></td>
                        <td>{{ $item->name }}</td>
                        <td><span class="badge bg-info">{{ $item->category->name }}</span></td>
                        <td>
                            {{ $item->quantity }}
                            @if($item->isLowStock())
                                <br><small class="text-danger">Min: {{ $item->minimum_stock }}</small>
                            @endif
                        </td>
                        <td>Rp {{ number_format($item->purchase_price, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->selling_price, 0, ',', '.') }}</td>
                        <td>
                            @if($item->status == 'active')
                                <span class="badge badge-active">Aktif</span>
                            @elseif($item->status == 'inactive')
                                <span class="badge badge-inactive">Tidak Aktif</span>
                            @else
                                <span class="badge badge-discontinued">Dihentikan</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('inventory.show', $item) }}" class="btn btn-sm btn-info">👁️</a>
                            <a href="{{ route('inventory.edit', $item) }}" class="btn btn-sm btn-warning">✎</a>
                            <a href="{{ route('inventory.adjust-stock', $item) }}" class="btn btn-sm btn-success">📊</a>
                            <form action="{{ route('inventory.destroy', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Tidak ada data inventory</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $items->links() }}
</div>
@endsection
