<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Mart | @yield('title', 'Welcome')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #e94560;
            --primary-dark: #c73350;
            --navy: #1a1a2e;
            --navy-light: #16213e;
            --text: #333;
            --muted: #777;
            --border: #e0e0e0;
            --bg-light: #f5f5f5;
            --white: #ffffff;
        }

        * { box-sizing: border-box; }
        body { font-family: 'Open Sans', sans-serif; color: var(--text); margin: 0; background: #fff; }
        a { text-decoration: none; color: inherit; }
        a:hover { color: var(--primary); }

        /* ── TOP BAR ── */
        .topbar {
            background: var(--navy);
            color: #aaa;
            font-size: 12px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .topbar a { color: #aaa; margin-left: 16px; transition: color 0.2s; }
        .topbar a:hover { color: var(--primary); }
        .topbar select {
            background: transparent; border: none;
            color: #aaa; font-size: 12px;
            cursor: pointer; outline: none; margin-left: 12px;
        }
        .topbar select option { background: var(--navy); }

        /* ── MIDDLE HEADER ── */
        .site-header {
            background: var(--navy-light);
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }
        .logo-text {
            font-size: 30px; font-weight: 900;
            font-style: italic; letter-spacing: -1px;
            color: var(--white);
        }
        .logo-text span { color: var(--primary); }

        .search-form {
            display: flex;
            border: 2px solid var(--primary);
            border-radius: 4px;
            overflow: hidden;
            height: 44px;
        }
        .search-form select {
            border: none; border-right: 1px solid rgba(255,255,255,0.15);
            padding: 0 12px; font-size: 13px;
            background: rgba(255,255,255,0.07);
            color: #ccc; outline: none; cursor: pointer;
        }
        .search-form select option { background: var(--navy); color: #fff; }
        .search-form input {
            flex: 1; border: none; padding: 0 14px; font-size: 13px;
            background: rgba(255,255,255,0.05);
            color: #fff; outline: none;
        }
        .search-form input::placeholder { color: #888; }
        .search-form button {
            background: var(--primary); border: none;
            color: #fff; padding: 0 18px;
            cursor: pointer; font-size: 15px;
            transition: background 0.2s;
        }
        .search-form button:hover { background: var(--primary-dark); }

        .header-icons a {
            color: #ccc; font-size: 13px;
            display: flex; align-items: center; gap: 7px;
            transition: color 0.2s;
        }
        .header-icons a:hover { color: var(--primary); }
        .header-icons .label-small { font-size: 11px; color: #888; line-height: 1; }
        .header-icons .label-val { font-weight: 700; color: #fff; line-height: 1; }

        .cart-badge {
            position: absolute; top: -9px; right: -9px;
            background: var(--primary); color: #fff;
            border-radius: 50%; width: 18px; height: 18px;
            font-size: 10px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }

        /* ── CATEGORY NAV BAR ── */
        .cat-navbar {
            background: var(--navy);
            border-bottom: 2px solid var(--primary);
        }
        .cat-toggle {
            background: var(--primary);
            color: #fff; border: none;
            padding: 13px 20px;
            font-size: 13px; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
            display: flex; align-items: center; gap: 10px;
            cursor: pointer; min-width: 200px;
            transition: background 0.2s;
        }
        .cat-toggle:hover { background: var(--primary-dark); }

        .cat-dropdown-wrap { position: relative; }
        .cat-dropdown {
            display: none;
            position: absolute; top: 100%; left: 0;
            background: var(--navy-light);
            z-index: 9999; min-width: 210px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.4);
            border-top: 3px solid var(--primary);
        }
        .cat-dropdown-wrap:hover .cat-dropdown { display: block; }
        .cat-dropdown a {
            display: flex; justify-content: space-between; align-items: center;
            padding: 11px 18px; font-size: 13px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            color: #ccc; transition: all 0.2s;
        }
        .cat-dropdown a:hover {
            background: rgba(233,69,96,0.12);
            color: var(--primary); padding-left: 22px;
        }
        .cat-dropdown a:last-child {
            color: var(--primary); font-weight: 600;
            border-bottom: none;
        }

        .cat-nav-links { display: flex; align-items: center; }
        .cat-nav-links a {
            color: #bbb; font-size: 13px; font-weight: 600;
            padding: 13px 18px; display: inline-block;
            text-transform: uppercase; letter-spacing: 0.5px;
            transition: color 0.2s; border-bottom: 3px solid transparent;
        }
        .cat-nav-links a:hover,
        .cat-nav-links a.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        /* ── BREADCRUMB ── */
        .breadcrumb-wrap {
            background: var(--bg-light);
            padding: 10px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }
        .breadcrumb-wrap a { color: var(--muted); }
        .breadcrumb-wrap a:hover { color: var(--primary); }
        .breadcrumb-wrap .bc-sep { margin: 0 6px; color: #bbb; }
        .breadcrumb-wrap .bc-current { color: var(--primary); font-weight: 600; }

        /* ── BUTTONS ── */
        .btn-emart {
            background: var(--primary); color: #fff;
            border: none; padding: 10px 24px;
            font-size: 13px; font-weight: 700;
            cursor: pointer; transition: background 0.2s;
            display: inline-flex; align-items: center; gap: 8px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .btn-emart:hover { background: var(--primary-dark); color: #fff; }
        .btn-emart-outline {
            background: transparent; color: var(--primary);
            border: 2px solid var(--primary);
            padding: 8px 22px; font-size: 13px; font-weight: 700;
            cursor: pointer; transition: all 0.2s;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-emart-outline:hover { background: var(--primary); color: #fff; }

        /* ── PRODUCT CARD ── */
        .product-card {
            border: 1px solid var(--border);
            background: #fff; position: relative;
            transition: box-shadow 0.25s, transform 0.25s;
            overflow: hidden; height: 100%;
        }
        .product-card:hover {
            box-shadow: 0 6px 24px rgba(233,69,96,0.15);
            transform: translateY(-3px);
        }
        .product-card .prod-img-wrap {
            overflow: hidden; height: 220px;
        }
        .product-card .prod-img-wrap img {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.4s;
        }
        .product-card:hover .prod-img-wrap img { transform: scale(1.05); }
        .product-card .card-body { padding: 14px; }
        .prod-name {
            font-size: 13px; font-weight: 600; color: var(--text);
            margin-bottom: 6px; white-space: nowrap;
            overflow: hidden; text-overflow: ellipsis;
        }
        .prod-price { font-size: 16px; font-weight: 700; color: var(--primary); }
        .prod-price-old {
            font-size: 12px; color: var(--muted);
            text-decoration: line-through; margin-left: 6px;
        }
        .prod-category-tag {
            font-size: 11px; color: var(--primary);
            text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 4px; font-weight: 600;
        }
        .badge-new {
            position: absolute; top: 10px; left: 10px;
            background: var(--navy); color: #fff;
            font-size: 11px; padding: 3px 9px; font-weight: 700;
            border-radius: 2px;
        }
        .badge-sale {
            background: var(--primary); color: #fff;
            font-size: 11px; padding: 3px 9px; font-weight: 700;
            border-radius: 2px;
        }

        /* ── SECTION TITLE ── */
        .section-title {
            font-size: 22px; font-weight: 800;
            color: var(--navy); margin-bottom: 4px;
        }
        .section-underline {
            width: 50px; height: 3px;
            background: var(--primary); margin-bottom: 28px;
        }

        /* ── SIDEBAR ── */
        .widget-title {
            font-size: 13px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px;
            padding-bottom: 10px; margin-bottom: 14px;
            color: var(--navy);
            border-bottom: 2px solid var(--primary);
        }
        .cat-filter-list { list-style: none; padding: 0; margin: 0; }
        .cat-filter-list li a {
            display: flex; justify-content: space-between;
            padding: 9px 0; font-size: 13px;
            border-bottom: 1px solid var(--border); color: var(--text);
        }
        .cat-filter-list li a:hover,
        .cat-filter-list li a.active { color: var(--primary); font-weight: 600; }

        /* ── STARS ── */
        .stars { color: #f5a623; font-size: 13px; }

        /* ── FOOTER ── */
        .site-footer {
            background: var(--navy);
            color: #999; font-size: 13px;
            padding: 50px 0 0; margin-top: 60px;
        }
        .footer-logo {
            font-size: 26px; font-weight: 900;
            font-style: italic; color: #fff;
        }
        .footer-logo span { color: var(--primary); }
        .site-footer h6 {
            color: #fff; font-size: 13px; font-weight: 800;
            margin-bottom: 18px; text-transform: uppercase; letter-spacing: 1.5px;
        }
        .site-footer ul { list-style: none; padding: 0; margin: 0; }
        .site-footer ul li { margin-bottom: 9px; }
        .site-footer ul li a { color: #999; transition: all 0.2s; }
        .site-footer ul li a:hover {
            color: var(--primary); padding-left: 5px;
        }
        .footer-social a {
            display: inline-flex; align-items: center; justify-content: center;
            width: 34px; height: 34px;
            border: 1px solid rgba(255,255,255,0.15); border-radius: 50%;
            color: #999; font-size: 13px; margin-right: 6px;
            transition: all 0.2s;
        }
        .footer-social a:hover {
            background: var(--primary); border-color: var(--primary); color: #fff;
        }
        .footer-newsletter input {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            color: #fff; padding: 11px 14px; font-size: 13px;
            width: 100%; margin-bottom: 10px; outline: none;
            border-radius: 3px;
        }
        .footer-newsletter input::placeholder { color: #666; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 16px 0; margin-top: 40px;
            font-size: 12px; color: #555; text-align: center;
        }
    </style>

    @yield('styles')
</head>
<body>

{{-- ① TOP BAR --}}
<div class="topbar">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <span>Welcome to E-Mart! Your one-stop shop.</span>
            <div class="d-flex align-items-center">
                <a href="#">STORE</a>
                <a href="#">NEWSLETTER</a>
                <a href="#">FAQ</a>
                <select>
                    <option>ENG</option>
                    <option>TR</option>
                </select>
                <select>
                    <option>USD</option>
                    <option>EUR</option>
                </select>
            </div>
        </div>
    </div>
</div>

{{-- ② MIDDLE HEADER --}}
<div class="site-header">
    <div class="container">
        <div class="row align-items-center g-3">

            {{-- Logo --}}
            <div class="col-lg-3 col-md-12 text-center text-lg-start">
                <a href="{{ route('shop.home') }}" class="logo-text">
                    E-<span>Mart</span>
                </a>
            </div>

            {{-- Search --}}
            <div class="col-lg-5 col-md-8">
                <form action="{{ route('shop.index') }}" method="GET" class="search-form">
                    <select name="category">
                        <option value="">All Categories</option>
                        @foreach(\App\Models\Category::whereNull('parent_id')->get() as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" name="search"
                           placeholder="Search products..."
                           value="{{ request('search') }}">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            {{-- Account + Cart --}}
            <div class="col-lg-4 col-md-4">
                <div class="d-flex justify-content-end align-items-center gap-4 header-icons">

                    {{-- Account --}}
                    @auth
                        <div class="dropdown">
                            <a href="#" data-bs-toggle="dropdown"
                               style="color:#ccc; font-size:13px; display:flex; align-items:center; gap:7px;">
                                <i class="fas fa-user fa-lg"></i>
                                <div>
                                    <div class="label-small">WELCOME</div>
                                    <div class="label-val">{{ Auth::user()->name }}</div>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('orders.index') }}">
                                        <i class="fas fa-box me-2"></i> My Orders
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}">
                            <i class="fas fa-user fa-lg"></i>
                            <div>
                                <div class="label-small">MY ACCOUNT</div>
                                <div class="label-val">LOGIN / JOIN</div>
                            </div>
                        </a>
                    @endauth
                    </div>

                    {{-- Cart --}}
                    @php
                        $cart = session('cart', []);
                        $cartCount = count($cart);
                        $cartTotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
                    @endphp
                <div style="display:flex; align-items:center; gap:10px;">
                    <a href="{{ route('cart.index') }}" style="position:relative; font-size:22px; color:#ccc;">
                        <i class="fas fa-shopping-cart"></i>
                        @if($cartCount > 0)
                            <span class="cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                    <div>
                        <div class="label-small">MY CART</div>
                        <div class="label-val">${{ number_format($cartTotal, 2) }}</div>
                    </div>
                </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- ③ CATEGORY NAV BAR --}}
<div class="cat-navbar">
    <div class="container d-flex align-items-stretch">

        {{-- Categories Dropdown --}}
        <div class="cat-dropdown-wrap">
            <button class="cat-toggle">
                <i class="fas fa-bars"></i> CATEGORIES
            </button>
            <div class="cat-dropdown">
                @foreach(\App\Models\Category::whereNull('parent_id')->with('children')->get() as $cat)
                    <a href="{{ route('shop.index', ['category' => $cat->id]) }}"
                       style="font-weight:700; color:#fff; background:rgba(233,69,96,0.1);">
                        <span>{{ $cat->name }}</span>
                        @if($cat->children->count())
                            <i class="fas fa-chevron-right" style="font-size:10px;"></i>
                        @endif
                    </a>
                    @foreach($cat->children as $child)
                        <a href="{{ route('shop.index', ['category' => $child->id]) }}"
                           style="padding-left:32px; font-size:12px; color:#bbb; border-left:2px solid var(--primary); margin-left:18px;">
                            {{ $child->name }}
                        </a>
                    @endforeach
                @endforeach
                <a href="{{ route('shop.index') }}">VIEW ALL</a>
            </div>
        </div>

        {{-- Nav Links --}}
        <div class="cat-nav-links">
            <a href="{{ route('shop.home') }}" class="{{ request()->routeIs('shop.home') ? 'active' : '' }}">
                Home
            </a>
            <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.index') ? 'active' : '' }}">
                Shop
            </a>
        </div>

    </div>
</div>

{{-- ④ BREADCRUMB (only shown when page defines it) --}}
@hasSection('breadcrumb')
    <div class="breadcrumb-wrap">
        <div class="container">
            @yield('breadcrumb')
        </div>
    </div>
@endif

{{-- ⑤ MAIN CONTENT --}}
<main>
    @yield('content')
</main>

{{-- ⑥ FOOTER --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-3 col-md-6">
                <div class="footer-logo mb-3">E-<span>Mart</span></div>
                <p style="line-height:1.8;">
                    Your one-stop destination for the best products at unbeatable prices. Shop smart, live better.
                </p>
                <div class="footer-social mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6>My Account</h6>
                <ul>
                    @auth
                        <li><a href="#">My Profile</a></li>
                        <li><a href="#">My Orders</a></li>
                        <li><a href="{{ route('cart.index') }}">My Cart</a></li>
                        <li><a href="{{ route('checkout.index') }}">Checkout</a></li>
                        <li>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}">Login / Register</a></li>
                        <li><a href="{{ route('cart.index') }}">My Cart</a></li>
                        <li><a href="{{ route('checkout.index') }}">Checkout</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6>Customer Service</h6>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Shipping & Returns</a></li>
                    <li><a href="#">Shipping Guide</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6>Stay Connected</h6>
                <p style="line-height:1.8;">
                    Subscribe to our newsletter and get exclusive deals, new arrivals and special offers.
                </p>
                <div class="footer-newsletter">
                    <input type="email" placeholder="Enter your email address...">
                    <button class="btn-emart w-100">
                        <i class="fas fa-paper-plane"></i> JOIN NEWSLETTER
                    </button>
                </div>
            </div>

        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; {{ date('Y') }} <strong style="color:#fff;">E-Mart</strong>. All Rights Reserved.
            Designed with <i class="fas fa-heart" style="color:var(--primary);"></i>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
