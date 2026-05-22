<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — ShopZone</title>
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #e94560;
            --dark: #1a1a2e;
            --dark2: #16213e;
        }
        .main-sidebar { background: var(--dark) !important; }
        .brand-link { background: var(--dark2) !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
        .brand-text { color: var(--primary) !important; font-weight: 700 !important; font-size: 20px !important; }
        .nav-sidebar .nav-link { color: rgba(255,255,255,0.7) !important; border-radius: 8px !important; margin: 2px 8px !important; }
        .nav-sidebar .nav-link:hover { background: rgba(255,255,255,0.1) !important; color: white !important; }
        .nav-sidebar .nav-link.active { background: var(--primary) !important; color: white !important; }
        .nav-icon { color: rgba(255,255,255,0.5) !important; }
        .nav-link.active .nav-icon { color: white !important; }
        .main-header { background: white !important; border-bottom: 1px solid #f0f0f0 !important; box-shadow: 0 2px 10px rgba(0,0,0,0.05) !important; }
        .content-wrapper { background: #f8f9fa !important; }
        .card { border: none !important; border-radius: 16px !important; box-shadow: 0 2px 15px rgba(0,0,0,0.05) !important; }
        .card-header { border-radius: 16px 16px 0 0 !important; }
        .btn-primary { background: var(--dark) !important; border: none !important; border-radius: 25px !important; }
        .btn-primary:hover { background: var(--primary) !important; }
        .btn-danger { background: var(--primary) !important; border: none !important; border-radius: 25px !important; }
        .btn-warning { border-radius: 25px !important; }
        .btn-info { border-radius: 25px !important; }
        .btn-secondary { border-radius: 25px !important; }
        .badge { border-radius: 20px !important; padding: 5px 12px !important; }
        .table th { background: #f8f9fa; font-weight: 600; color: var(--dark); border: none !important; }
        .table td { border-color: #f0f0f0 !important; vertical-align: middle !important; }
        .alert-success { background: #d1fae5; border: none; color: #065f46; border-radius: 12px; }
        .form-control { border-radius: 10px !important; border-color: #e0e0e0 !important; padding: 10px 14px !important; }
        .form-select { border-radius: 10px !important; border-color: #e0e0e0 !important; padding: 10px 14px !important; }
        .stat-card { border-radius: 16px !important; padding: 20px; color: white; }
        .main-footer { background: white !important; border-top: 1px solid #f0f0f0 !important; color: #999 !important; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars" style="color:#1a1a2e;"></i>
                </a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="/" class="nav-link" style="color:#999; font-size:13px;">
                    <i class="fas fa-store me-1"></i> View Shop
                </a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            @if(Auth::check())
                <li class="nav-item me-2">
                <span class="nav-link" style="color:#1a1a2e; font-weight:600;">
                    <i class="fas fa-user-circle me-1" style="color:#e94560;"></i>
                    {{ Auth::user()->name }}
                </span>
                </li>
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm mt-2 me-2"
                                style="background:#e94560; color:white; border-radius:20px; padding:6px 16px; border:none;">
                            <i class="fas fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </li>
            @endif
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar elevation-1">
        <a href="/admin/product" class="brand-link text-decoration-none">
            <span class="brand-text">
                ⚡ ShopZone
            </span>
        </a>
        <div class="sidebar">
            <div class="mt-3 mb-2 px-3">
                <span style="font-size:11px; color:rgba(255,255,255,0.3); text-transform:uppercase; letter-spacing:1px;">
                    Main Menu
                </span>
            </div>
            <nav class="mt-1">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                    <li class="nav-item">
                        <a href="/admin/product"
                           class="nav-link {{ request()->is('admin/product*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box"></i>
                            <p>Products</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/categories"
                           class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tags"></i>
                            <p>Categories</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/admin/orders"
                           class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-bag"></i>
                            <p>Orders</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content -->
    <div class="content-wrapper">
        <div class="content-header" style="background:white; border-bottom:1px solid #f0f0f0; margin-bottom:24px;">
            <div class="container-fluid py-2">
                <h1 class="m-0" style="font-size:22px; font-weight:700; color:#1a1a2e;">
                    @yield('title', 'Dashboard')
                </h1>
            </div>
        </div>
        <div class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    <footer class="main-footer text-center">
        <strong style="color:#1a1a2e;">ShopZone</strong> Admin Panel © 2026
    </footer>
</div>

<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
