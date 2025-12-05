@extends('layout')

@section('content')
<div class="container">
    <h1>Detail Inventory</h1>

    <p><strong>ID:</strong> {{ $inventory->id }}</p>
    <p><strong>Nama:</strong> {{ $inventory->name }}</p>
    <p><strong>Jumlah:</strong> {{ $inventory->quantity }}</p>
    <p><strong>Deskripsi:</strong> {{ $inventory->description }}</p>

    <a href="{{ route('inventory.edit', $inventory->id) }}" class="btn btn-primary">
        Edit
    </a>

    <form action="{{ route('inventory.destroy', $inventory->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
            Hapus
        </button>
    </form>

    <a href="{{ route('inventory.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
