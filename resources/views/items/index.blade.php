<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --color-primary: #561C24;
            --color-secondary: #6D2932;
            --color-light: #FAF7F3;
            --color-accent: #F0E4D3;
        }
        
        body {
            background-color: var(--color-light);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .container {
            padding: 20px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--color-accent);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        h2 {
            color: var(--color-primary);
            margin: 0;
            font-weight: 600;
        }
        
        .btn-success {
            background-color: var(--color-secondary);
            border-color: var(--color-secondary);
        }
        
        .btn-success:hover {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }
        
        .btn-warning {
            background-color: #E9B824;
            border-color: #E9B824;
            color: white;
        }
        
        .btn-danger {
            background-color: #DC3545;
            border-color: #DC3545;
        }
        
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .card-body {
            padding: 0;
        }
        
        .table {
            margin: 0;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .table thead {
            background-color: var(--color-primary);
            color: white;
        }
        
        .table th {
            border: none;
            padding: 15px;
            font-weight: 600;
            vertical-align: middle;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .alert-success {
            background-color: #d4edda;
            border: none;
            color: #155724;
            border-radius: 8px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        
        .empty-state {
            padding: 40px 0;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        .badge-admin {
            background-color: var(--color-secondary);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            margin-left: 8px;
        }
        
        .stock-low {
            color: #dc3545;
            font-weight: 600;
        }
        
        .stock-medium {
            color: #fd7e14;
            font-weight: 600;
        }
        
        .stock-high {
            color: #28a745;
            font-weight: 600;
        }
        
        .price {
            font-weight: 600;
            color: var(--color-primary);
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('title', 'Daftar Barang')
    @section('page-title', 'Daftar Barang')

    @section('content')
    <div class="container mt-4">
        <div class="page-header">
            <h2><i class="bi bi-box-seam me-2"></i> Daftar Barang</h2>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('items.create') }}" class="btn btn-success">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                </a>
            @endif
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Supplier</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                @if(auth()->user()->role === 'admin')
                                    <th style="width: 180px;">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $item->name }}
                                        @if(auth()->user()->role === 'admin')
                                            <span class="badge-admin">Admin</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->category)
                                            <span class="badge bg-secondary">{{ $item->category->name }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->supplier)
                                            <span class="badge bg-info text-dark">{{ $item->supplier->name }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $stockClass = 'stock-high';
                                            if ($item->stock < 10) {
                                                $stockClass = 'stock-low';
                                            } elseif ($item->stock < 20) {
                                                $stockClass = 'stock-medium';
                                            }
                                        @endphp
                                        <span class="{{ $stockClass }}">
                                            {{ $item->stock }}
                                        </span>
                                    </td>
                                    <td class="price">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    @if(auth()->user()->role === 'admin')
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin hapus barang ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'admin' ? '7' : '6' }}">
                                        <div class="empty-state">
                                            <i class="bi bi-box"></i>
                                            <h4>Belum ada barang</h4>
                                            <p>Mulai dengan menambahkan barang baru</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>