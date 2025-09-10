<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
        
        h1 {
            color: var(--color-primary);
            font-weight: 600;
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
        
        .icon-container {
            font-size: 2.5rem;
            color: var(--color-secondary);
            margin-bottom: 15px;
        }
        
        .stats-container {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            flex: 1;
            margin: 0 10px;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    {{-- resources/views/admin/dashboard.blade.php --}}
    @extends('layouts.app') {{-- pastikan layouts.app ada --}}

    @section('title', 'Admin Dashboard')

    @section('content')
    <div class="container mt-4">
        <div class="page-header">
            <h1 class="mb-0"><i class="bi bi-speedometer2 me-2"></i> Admin Dashboard</h1>
            <p class="lead mb-0">Kelola sistem inventory secara lengkap</p>
        </div>

        <div class="row g-4">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5 class="card-title">Users</h5>
                        <p class="card-text">Kelola data pengguna.</p>
                        <a href="{{ route('users.index') }}" class="btn btn-primary btn-sm">Lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-tags"></i>
                        </div>
                        <h5 class="card-title">Categories</h5>
                        <p class="card-text">Kelola kategori barang.</p>
                        <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">Lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h5 class="card-title">Suppliers</h5>
                        <p class="card-text">Kelola pemasok.</p>
                        <a href="{{ route('suppliers.index') }}" class="btn btn-primary btn-sm">Lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="icon-container">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <h5 class="card-title">Transactions</h5>
                        <p class="card-text">Kelola transaksi.</p>
                        <a href="{{ route('transactions.index') }}" class="btn btn-primary btn-sm">Lihat</a>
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