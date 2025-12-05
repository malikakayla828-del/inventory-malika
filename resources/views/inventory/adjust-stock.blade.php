@extends('layout')

@section('title', 'Sesuaikan Stok')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2>📊 Sesuaikan Stok Inventory</h2>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">{{ $inventoryItem->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>SKU:</strong> <code>{{ $inventoryItem->sku }}</code>
                    </div>
                    <div class="col-md-6">
                        <strong>Kategori:</strong> {{ $inventoryItem->category->name }}
                    </div>
                </div>

                <div class="alert alert-primary">
                    <h5>Stok Saat Ini: <span class="text-info">{{ $inventoryItem->quantity }}</span></h5>
                    <small>Stok Minimum: {{ $inventoryItem->minimum_stock }}</small>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">📝 Form Penyesuaian Stok</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('inventory.update-stock', $inventoryItem) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="quantity_change" class="form-label">Perubahan Kuantitas <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" type="button" id="decreaseBtn">➖</button>
                            <input type="number" class="form-control text-center @error('quantity_change') is-invalid @enderror" 
                                   id="quantity_change" name="quantity_change" value="{{ old('quantity_change', 0) }}" 
                                   required step="1">
                            <button class="btn btn-outline-secondary" type="button" id="increaseBtn">➕</button>
                        </div>
                        <small class="form-text text-muted">
                            Masukkan angka positif untuk menambah stok atau negatif untuk mengurangi stok
                        </small>
                        @error('quantity_change') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control @error('note') is-invalid @enderror" id="note" name="note" rows="3" placeholder="Contoh: Restock dari supplier, penyesuaian karena kesalahan, dll">{{ old('note') }}</textarea>
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-warning">
                        <strong>⚠️ Perhatian:</strong>
                        <p class="mb-0">
                            Stok baru akan menjadi: 
                            <strong id="newStock">{{ $inventoryItem->quantity }}</strong>
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">💾 Terapkan Perubahan</button>
                        <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Info Cepat</h5>
            </div>
            <div class="card-body">
                <p><strong>Stok Sekarang:</strong> <span id="currentStock">{{ $inventoryItem->quantity }}</span></p>
                <p><strong>Stok Minimum:</strong> {{ $inventoryItem->minimum_stock }}</p>
                <p><strong>Perubahan:</strong> <span id="change" class="text-primary">0</span></p>
                <p><strong>Stok Baru:</strong> <span id="newStockSmall" class="text-info font-weight-bold">{{ $inventoryItem->quantity }}</span></p>
            </div>
        </div>
    </div>
</div>

<script>
    const inputField = document.getElementById('quantity_change');
    const currentStockValue = {{ $inventoryItem->quantity }};
    const changeDisplay = document.getElementById('change');
    const newStockDisplay = document.getElementById('newStock');
    const newStockSmallDisplay = document.getElementById('newStockSmall');
    const decreaseBtn = document.getElementById('decreaseBtn');
    const increaseBtn = document.getElementById('increaseBtn');

    function updateDisplay() {
        const change = parseInt(inputField.value) || 0;
        const newStock = currentStockValue + change;
        
        changeDisplay.textContent = (change >= 0 ? '+' : '') + change;
        newStockDisplay.textContent = newStock;
        newStockSmallDisplay.textContent = newStock;

        if (newStock < 0) {
            newStockDisplay.style.color = 'red';
            newStockSmallDisplay.style.color = 'red';
        } else if (newStock <= {{ $inventoryItem->minimum_stock }}) {
            newStockDisplay.style.color = 'orange';
            newStockSmallDisplay.style.color = 'orange';
        } else {
            newStockDisplay.style.color = 'green';
            newStockSmallDisplay.style.color = 'green';
        }
    }

    inputField.addEventListener('input', updateDisplay);

    decreaseBtn.addEventListener('click', function() {
        inputField.value = (parseInt(inputField.value) || 0) - 1;
        updateDisplay();
    });

    increaseBtn.addEventListener('click', function() {
        inputField.value = (parseInt(inputField.value) || 0) + 1;
        updateDisplay();
    });

    updateDisplay();
</script>
@endsection
