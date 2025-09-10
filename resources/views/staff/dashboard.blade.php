<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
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
            background-color: var(--color-accent);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            border: none;
            border-radius: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .card-title {
            color: var(--color-primary);
            font-weight: 600;
        }
        
        .btn-primary {
            background-color: var(--color-secondary);
            border-color: var(--color-secondary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }
        
        h1, h2 {
            color: var(--color-primary);
        }
        
        .icon-container {
            font-size: 2.5rem;
            color: var(--color-secondary);
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('title', 'Staff Dashboard')
    @section('page-title', 'Staff Dashboard')

    @section('content')
    <div class="container mt-4">
        <div class="page-header">
            <h1 class="mb-0"><i class="bi bi-speedometer2 me-2"></i> Staff Dashboard</h1>
            <p class="lead mb-0">Kelola inventory toko Anda dari sini</p>
        </div>

        <div class="row g-4">
            <!-- Transaksi -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <h5 class="card-title">Transaksi</h5>
                        <p class="card-text">Catat transaksi barang masuk dan keluar.</p>
                        <a href="{{ route('transactions.index') }}" class="btn btn-primary btn-sm">Lihat Transaksi</a>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-tag"></i>
                        </div>
                        <h5 class="card-title">Kategori</h5>
                        <p class="card-text">Lihat daftar kategori barang.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">Lihat Kategori</a>
                    </div>
                </div>
            </div>

            <!-- Suppliers -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5 class="card-title">Supplier</h5>
                        <p class="card-text">Lihat daftar pemasok.</p>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-sm">Lihat Supplier</a>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-box"></i>
                        </div>
                        <h5 class="card-title">Barang</h5>
                        <p class="card-text">Lihat daftar barang.</p>
                        <a href="{{ route('items.index') }}" class="btn btn-primary btn-sm">Lihat Barang</a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    @endsection

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>