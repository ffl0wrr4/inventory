<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory System')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --color-primary: #561C24;
            --color-secondary: #6D2932;
            --color-light: #FAF7F3;
            --color-accent: #F0E4D3;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--color-light);
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            min-width: 250px;
            max-width: 250px;
            background-color: var(--color-primary);
            color: white;
            min-height: 100vh;
            transition: all 0.3s;
        }
        
        .sidebar-header {
            padding: 20px;
            background-color: var(--color-secondary);
            text-align: center;
        }
        
        .sidebar a, .sidebar button {
            color: white;
            text-decoration: none;
            display: block;
            width: 100%;
            text-align: left;
            padding: 12px 20px;
            border: none;
            background: none;
            transition: all 0.3s;
        }
        
        .sidebar a:hover,
        .sidebar button:hover {
            background-color: var(--color-secondary);
        }
        
        .sidebar .nav-item {
            margin-bottom: 5px;
        }
        
        .sidebar .nav-link {
            display: flex;
            align-items: center;
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .content {
            flex: 1;
            padding: 20px;
        }
        
        .page-header {
            background-color: var(--color-accent);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
        }
        
        h1 {
            color: var(--color-primary);
            font-weight: 600;
        }
        
        .alert {
            border: none;
            border-radius: 8px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        footer {
            background-color: var(--color-primary);
            color: white;
        }
        
        .btn-logout {
            color: #ff6b6b !important;
        }
        
        .btn-logout:hover {
            color: #ff3838 !important;
            background-color: rgba(255, 255, 255, 0.1) !important;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .sidebar {
                min-width: 0;
                max-width: 0;
                overflow: hidden;
            }
            
            .sidebar.active {
                min-width: 250px;
                max-width: 250px;
            }
            
            .sidebar-toggle {
                display: block !important;
                position: fixed;
                top: 10px;
                left: 10px;
                z-index: 1000;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Toggle Button (Mobile Only) -->
    <button class="btn btn-primary sidebar-toggle d-none" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>

    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-0" id="sidebar">
            <div class="sidebar-header">
                <h4 class="mb-0"><i class="bi bi-box-seam me-2"></i> Inventory System</h4>
            </div>
            
            <ul class="nav flex-column mt-3">
                {{-- Menu khusus Admin --}}
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}" class="nav-link">
                            <i class="bi bi-tag"></i> Categories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('suppliers.index') }}" class="nav-link">
                            <i class="bi bi-truck"></i> Suppliers
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('items.index') }}" class="nav-link">
                            <i class="bi bi-box"></i> Items
                        </a>
                    </li>
                @endif

                {{-- Menu Staff: hanya read-only data master --}}
                @if(auth()->check() && auth()->user()->role === 'staff')
                    <li class="nav-item">
                        <a href="{{ route('categories.index') }}" class="nav-link">
                            <i class="bi bi-tag"></i> Categories (View)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('suppliers.index') }}" class="nav-link">
                            <i class="bi bi-truck"></i> Suppliers (View)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('items.index') }}" class="nav-link">
                            <i class="bi bi-box"></i> Items (View)
                        </a>
                    </li>
                @endif

                {{-- Semua role bisa transaksi --}}
                @if(auth()->check())
                    <li class="nav-item">
                        <a href="{{ route('transactions.index') }}" class="nav-link">
                            <i class="bi bi-arrow-left-right"></i> Transactions
                        </a>
                    </li>

                    <!-- Logout -->
                    <li class="nav-item mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link btn-logout p-3">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                @endif
            </ul>
        </div>

        <!-- Main content -->
        <div class="content flex-fill">
            <div class="container-fluid">
                <div class="page-header">
                    <h1 class="mb-0">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="lead mb-0">@yield('page-subtitle')</p>
                    @endif
                </div>

                <!-- Flash Messages -->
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

                @yield('content')
            </div>
        </div>
    </div>

    <footer class="text-center py-3 mt-auto">
        &copy; {{ date('Y') }} Inventory System
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar on mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
        
        // Auto-hide sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth < 768 && 
                !sidebar.contains(event.target) && 
                !event.target.classList.contains('sidebar-toggle') &&
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });
        
        // Show sidebar toggle button on mobile
        function checkWidth() {
            if (window.innerWidth < 768) {
                document.querySelector('.sidebar-toggle').classList.remove('d-none');
                document.getElementById('sidebar').classList.remove('active');
            } else {
                document.querySelector('.sidebar-toggle').classList.add('d-none');
                document.getElementById('sidebar').classList.add('active');
            }
        }
        
        // Initial check
        checkWidth();
        
        // Listen for resize events
        window.addEventListener('resize', checkWidth);
    </script>
</body>
</html>