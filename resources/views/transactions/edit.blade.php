@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
<div class="container mt-4">
    <h1 class="mb-3">Edit Transaksi</h1>

    <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label for="item_id" class="form-label">Barang</label>
            <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" required>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ $transaction->item_id == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                @endforeach
            </select>
            @error('item_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Jenis Transaksi</label>
            <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                <option value="in" {{ $transaction->type == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="out" {{ $transaction->type == 'out' ? 'selected' : '' }}>Barang Keluar</option>
            </select>
            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Jumlah</label>
            <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                   value="{{ old('quantity', $transaction->quantity) }}" required>
            @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Tanggal</label>
            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                   value="{{ old('date', $transaction->date) }}" required>
            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Keterangan</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror">{{ old('description', $transaction->description) }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
