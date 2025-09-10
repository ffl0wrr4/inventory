<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FFFAF0; /* Floral White halaman */
        }
        .login-card {
            background-color: #64181c; /* Dark red form */
            color: #f5eada; /* Cream text */
            border-radius: 12px;
        }
        .login-card .form-control {
            border-radius: 6px;
            border: 1px solid #f5eada;
            background-color: #fff8f0; /* sedikit cream di input */
            color: #64181c;
        }
        .login-card .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(100,24,28,.25);
            border-color: #64181c;
        }
        .login-card .btn-primary {
            background-color: #f5eada; /* Cream button */
            color: #64181c;
            border: none;
            font-weight: bold;
        }
        .login-card .btn-primary:hover {
            background-color: #fff8f0;
        }
        .text-warning {
            color: #ffecd1 !important; /* agar warning terlihat di dark background */
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center" style="min-height:100vh;">

<div class="card p-4 shadow-sm login-card" style="width: 400px;">
    <h3 class="text-center mb-3">Login</h3>
    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')
                <div class="text-warning small">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password')
                <div class="text-warning small">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    @if($errors->any())
        <div class="alert alert-warning mt-3">{{ $errors->first() }}</div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
