<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mart Admin | @yield('title', 'Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #e94560;
            --primary-dark: #c73350;
            --navy: #1a1a2e;
            --navy-light: #16213e;
            --sidebar-width: 250px;
            --topbar-height: 60px;
            --border: #e0e0e0;
            --bg: #f4f6f9;
            --text: #333;
            --muted: #777;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Open Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* ── SIDEBAR ── */
        .admin-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.3s;
        }

        .sidebar-logo {
            padding: 20px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-logo .logo-text {
            font-size: 22px;
            font-weight: 900;
            font-style: italic;
            color: #fff;
        }
        .sidebar-logo .logo-text span { color: var(--primary); }
        .sidebar-logo .badge-admin {
            font-size: 10px;
            background: var(--primary);
            color: #fff;
            padding: 2px 8px;
            border-radius: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 0;
            flex: 1;
            overflow-y: auto;
        }
        .sidebar-menu .menu-label {
            font-size: 10px;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 8px 24px;
            margin-bottom: 4px;
        }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            text-decoration: none;
        }
        .sidebar-menu a:hover {
            color: #fff;
            background: rgba(255,255,255,0.05);
            border-left-color: var(--primary);
        }
        .sidebar-menu a.active {
            color: #fff;
            background: rgba(233,69,96,0.15);
            border-left-color: var(--primary);
        }
        .sidebar-menu a i {
            width: 18px;
            text-align: center;
            font-size: 15px;
        }
        .sidebar-menu a.active i { color: var(--primary); }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,0.5);
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s;
        }
        .sidebar-footer a:hover { color: var(--primary); }

        /* ── TOPBAR ── */
        .admin-topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            z-index: 999;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-left h5 {
            font-size: 16px;
            font-weight: 800;
            color: var(--navy);
            margin: 0;
        }
        .topbar-breadcrumb {
            font-size: 12px;
            color: var(--muted);
        }
        .topbar-breadcrumb span { color: var(--primary); }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topbar-view-shop {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
            padding: 7px 16px;
            border: 2px solid var(--border);
            border-radius: 4px;
            transition: all 0.2s;
        }
        .topbar-view-shop:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-avatar {
            width: 36px;
            height: 36px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
        }
        .topbar-user-info .name {
            font-size: 13px;
            font-weight: 700;
            color: var(--navy);
            line-height: 1;
        }
        .topbar-user-info .role {
            font-size: 11px;
            color: var(--muted);
            line-height: 1;
            margin-top: 2px;
        }

        .btn-logout {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: var(--primary-dark); color: #fff; }

        /* ── MAIN CONTENT ── */
        .admin-main {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 28px;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .page-header h4 {
            font-size: 20px;
            font-weight: 800;
            color: var(--navy);
            margin: 0;
        }
        .page-header-line {
            width: 40px;
            height: 3px;
            background: var(--primary);
            margin-top: 6px;
        }

        /* ── CARDS ── */
        .admin-card {
            background: #fff;
            border-radius: 6px;
            border: 1px solid var(--border);
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .admin-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-card-header h6 {
            font-size: 14px;
            font-weight: 800;
            color: var(--navy);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .admin-card-body { padding: 20px; }

        /* ── STATS ── */
        .stat-card {
            background: #fff;
            border-radius: 6px;
            border: 1px solid var(--border);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .stat-icon.red { background: rgba(233,69,96,0.1); color: var(--primary); }
        .stat-icon.blue { background: rgba(52,152,219,0.1); color: #3498db; }
        .stat-icon.green { background: rgba(46,204,113,0.1); color: #2ecc71; }
        .stat-icon.orange { background: rgba(243,156,18,0.1); color: #f39c12; }
        .stat-value {
            font-size: 24px;
            font-weight: 900;
            color: var(--navy);
            line-height: 1;
        }
        .stat-label {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── TABLE ── */
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .admin-table thead th {
            background: var(--navy);
            color: #fff;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .admin-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        .admin-table tbody tr:hover { background: #fafafa; }
        .admin-table tbody td {
            padding: 14px 16px;
            color: var(--text);
            vertical-align: middle;
        }

        /* ── BADGES ── */
        .badge-active {
            background: rgba(46,204,113,0.1);
            color: #2ecc71;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(46,204,113,0.3);
        }
        .badge-inactive {
            background: rgba(231,76,60,0.1);
            color: #e74c3c;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(231,76,60,0.3);
        }
        .badge-pending {
            background: rgba(243,156,18,0.1);
            color: #f39c12;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(243,156,18,0.3);
        }
        .badge-completed {
            background: rgba(46,204,113,0.1);
            color: #2ecc71;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid rgba(46,204,113,0.3);
        }

        /* ── BUTTONS ── */
        .btn-emart {
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 9px 18px;
            font-size: 12px;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            transition: background 0.2s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-emart:hover { background: var(--primary-dark); color: #fff; }

        .btn-show {
            background: rgba(52,152,219,0.1);
            color: #3498db;
            border: 1px solid rgba(52,152,219,0.3);
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-show:hover { background: #3498db; color: #fff; }

        .btn-edit {
            background: rgba(243,156,18,0.1);
            color: #f39c12;
            border: 1px solid rgba(243,156,18,0.3);
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-edit:hover { background: #f39c12; color: #fff; }

        .btn-delete {
            background: rgba(231,76,60,0.1);
            color: #e74c3c;
            border: 1px solid rgba(231,76,60,0.3);
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-delete:hover { background: #e74c3c; color: #fff; }

        /* ── FORMS ── */
        .form-label-admin {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            display: block;
        }
        .form-control-admin {
            width: 100%;
            border: 2px solid var(--border);
            padding: 10px 14px;
            font-size: 13px;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s;
            font-family: 'Open Sans', sans-serif;
        }
        .form-control-admin:focus { border-color: var(--primary); }

        /* ── ALERTS ── */
        .alert-success-admin {
            background: rgba(46,204,113,0.1);
            border: 1px solid rgba(46,204,113,0.3);
            color: #27ae60;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .alert-error-admin {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.3);
            color: #e74c3c;
            padding: 12px 16px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 20px;
        }
    </style>

    @yield('styles')
</head>
<body>

{{-- ── SIDEBAR ── --}}
<div class="admin-sidebar">
    <div class="sidebar-logo">
        <div>
            <a href="{{ route('admin.product.index') }}" style="text-decoration:none;">
                <div class="logo-text">E-<span>Mart</span></div>
            </a>        </div>
        <span class="badge-admin">ADMIN</span>
    </div>

    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>

        <a href="{{ route('admin.product.index') }}"
           class="{{ request()->routeIs('admin.product.*') ? 'active' : '' }}">
            <i class="fas fa-box"></i> Products
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="fas fa-tags"></i> Categories
        </a>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="fas fa-shopping-bag"></i> Orders
        </a>
    </div>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout w-100" style="border-radius:4px;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>
</div>

{{-- ── TOPBAR ── --}}
<div class="admin-topbar">
    <div class="topbar-left">
        <div>
            <h5>@yield('title', 'Dashboard')</h5>
        </div>
    </div>
    <div class="topbar-right">
        <a href="{{ route('shop.home') }}" class="topbar-view-shop">
            <i class="fas fa-store"></i> View Shop
        </a>
        <div class="topbar-user">
            <div class="topbar-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="topbar-user-info">
                <div class="name">{{ Auth::user()->name }}</div>
                <div class="role">Administrator</div>
            </div>
        </div>
    </div>
</div>

{{-- ── MAIN CONTENT ── --}}
<div class="admin-main">

    @if(session('success'))
        <div class="alert-success-admin">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error-admin">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
