<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Users</title>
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
            justify-content: between;
            align-items: center;
            background-color: var(--color-accent);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        h1 {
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
        
        .alert-danger {
            background-color: #f8d7da;
            border: none;
            color: #721c24;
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
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .badge-staff {
            background-color: #6c757d;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    @extends('layouts.app')

    @section('title', 'Users')

    @section('content')
    <div class="container mt-4">
        <div class="page-header">
            <h1><i class="bi bi-people me-2"></i> Daftar Users</h1>
            <a href="{{ route('users.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Tambah User
            </a>
        </div>

        {{-- Flash message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px; background-color: var(--color-secondary) !important;">
                                                <span class="text-white fw-bold">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $user->name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge-admin">
                                                <i class="bi bi-shield-check me-1"></i> Admin
                                            </span>
                                        @else
                                            <span class="badge-staff">
                                                <i class="bi bi-person me-1"></i> Staff
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Yakin hapus user ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-people"></i>
                                            <h4>Belum ada data user</h4>
                                            <p>Mulai dengan menambahkan user baru</p>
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